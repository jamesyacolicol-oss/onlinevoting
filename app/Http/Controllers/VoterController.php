<?php

namespace App\Http\Controllers;

use App\Models\Candidate;
use App\Models\Election;
use App\Models\Position;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VoterController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | TIMEZONE
    |--------------------------------------------------------------------------
    */

    protected string $timezone = 'Asia/Manila';


    /*
    |--------------------------------------------------------------------------
    | VOTER AUTHORIZATION
    |--------------------------------------------------------------------------
    */

    protected function authorizeVoter()
    {
        if (session('role') !== 'voter' || !session()->has('voter_id')) {
            return redirect()
                ->route('login')
                ->withErrors('Please login as a voter.');
        }

        $voter = DB::table('voters')
            ->where('voter_id', session('voter_id'))
            ->first();

        $status = strtolower((string) ($voter->status ?? 'pending'));

        // A pending voter may enter the voting page whenever the administrator
        // has scheduled voting. This lets the voter see the countdown for the
        // exact start time set in Voting Control. Access is also allowed while
        // voting is live. At every other time, invalidate the session.
        $schedule = $this->sharedVotingSchedule();

        $countdownAvailable = $schedule['status'] === 'upcoming';

        if (
            !$voter ||
            (
                !in_array($status, ['voted', 'done'], true) &&
                !$schedule['open'] &&
                !$countdownAvailable
            )
        ) {
            session()->invalidate();
            session()->regenerateToken();

            return redirect()
                ->route('login')
                ->with(
                    'voting_notice',
                    'Voting has not been scheduled yet. Your student code is valid; please wait for the administrator to set the voting schedule.'
                );
        }

        return null;
    }


    /*
    |--------------------------------------------------------------------------
    | GET SHARED VOTING SCHEDULE
    |--------------------------------------------------------------------------
    |
    | The administrator's Voting Control uses one shared START and END
    | time for all elections.
    |
    | Therefore the voter side must use the same schedule.
    |
    */

    protected function sharedVotingSchedule(): array
    {
        /*
        |--------------------------------------------------------------------------
        | SINGLE SOURCE OF TRUTH
        |--------------------------------------------------------------------------
        |
        | The administrator's Voting Control writes:
        |
        |   elections.start_at
        |   elections.end_at
        |   elections.status
        |
        | Therefore the voter side MUST read the elections table.
        |
        | DO NOT read the settings table for the voting schedule.
        |
        */

        $timezone = 'Asia/Manila';

        $now = \Carbon\Carbon::now($timezone);

        $startCarbon = null;
        $endCarbon = null;

        /*
        |--------------------------------------------------------------------------
        | GET SHARED START TIME
        |--------------------------------------------------------------------------
        |
        | The admin controller applies the same schedule to every election.
        |
        | MIN(start_at) protects us if old rows are inconsistent.
        |
        */

        $startValue = DB::table('elections')
            ->whereNotNull('start_at')
            ->where('start_at', '!=', '')
            ->min('start_at');

        /*
        |--------------------------------------------------------------------------
        | GET SHARED END TIME
        |--------------------------------------------------------------------------
        */

        $endValue = DB::table('elections')
            ->whereNotNull('end_at')
            ->where('end_at', '!=', '')
            ->max('end_at');

        /*
        |--------------------------------------------------------------------------
        | PARSE START
        |--------------------------------------------------------------------------
        */

        if (!empty($startValue)) {
            try {
                $startCarbon = \Carbon\Carbon::parse(
                    $startValue,
                    $timezone
                )->setTimezone($timezone);
            } catch (\Throwable $e) {
                $startCarbon = null;
            }
        }

        /*
        |--------------------------------------------------------------------------
        | PARSE END
        |--------------------------------------------------------------------------
        */

        if (!empty($endValue)) {
            try {
                $endCarbon = \Carbon\Carbon::parse(
                    $endValue,
                    $timezone
                )->setTimezone($timezone);
            } catch (\Throwable $e) {
                $endCarbon = null;
            }
        }

        /*
        |--------------------------------------------------------------------------
        | DETERMINE STATUS
        |--------------------------------------------------------------------------
        */

        $status = 'unscheduled';

        /*
        |--------------------------------------------------------------------------
        | NO SCHEDULE
        |--------------------------------------------------------------------------
        */

        if (!$startCarbon) {
            $status = 'unscheduled';
        }

        /*
        |--------------------------------------------------------------------------
        | UPCOMING
        |--------------------------------------------------------------------------
        */

        elseif ($now->lt($startCarbon)) {
            $status = 'upcoming';
        }

        /*
        |--------------------------------------------------------------------------
        | LIVE
        |--------------------------------------------------------------------------
        */

        elseif (
            $now->gte($startCarbon) &&
            (
                !$endCarbon ||
                $now->lt($endCarbon)
            )
        ) {
            $status = 'open';
        }

        /*
        |--------------------------------------------------------------------------
        | ENDED
        |--------------------------------------------------------------------------
        */

        elseif (
            $endCarbon &&
            $now->gte($endCarbon)
        ) {
            $status = 'ended';
        }

        /*
        |--------------------------------------------------------------------------
        | RETURN NORMALIZED DATA
        |--------------------------------------------------------------------------
        */

        return [
            'start'  => $startCarbon,
            'end'    => $endCarbon,
            'now'    => $now,
            'status' => $status,
            'open'   => $status === 'open',
        ];
    }

    protected function votingElections()
    {
        $schedule = $this->sharedVotingSchedule();

        if (!$schedule['open']) {
            return collect();
        }

        /*
        |--------------------------------------------------------------------------
        | ALL ELECTIONS ARE OPEN DURING THE SHARED VOTING WINDOW
        |--------------------------------------------------------------------------
        */

        return Election::orderBy('election_id')->get();
    }

    protected function activeElectionId(): int
    {
        /*
        |--------------------------------------------------------------------------
        | ACTIVE ELECTION
        |--------------------------------------------------------------------------
        |
        | The shared schedule controls all elections.
        | Prefer an election whose status is active.
        |
        */

        $schedule = $this->sharedVotingSchedule();

        if (!$schedule['open']) {
            return 0;
        }

        $activeElection = Election::where('status', 'active')
            ->orderBy('election_id')
            ->first();

        if ($activeElection) {
            return (int) $activeElection->election_id;
        }

        /*
        |--------------------------------------------------------------------------
        | FALLBACK
        |--------------------------------------------------------------------------
        */

        $election = Election::orderBy('election_id')->first();

        return $election
            ? (int) $election->election_id
            : 0;
    }

    protected function currentVoter()
    {
        $studentId = session('student_id', '');

        if ($studentId === '') {
            return null;
        }

        return DB::table('voters')
            ->where('student_id', $studentId)
            ->first();
    }


    /*
    |--------------------------------------------------------------------------
    | VOTING PAGE
    |--------------------------------------------------------------------------
    */

    public function voting()
    {
        $guard = $this->authorizeVoter();

        if ($guard) {
            return $guard;
        }


        $studentId = session(
            'student_id',
            ''
        );


        $voter = DB::table('voters')
            ->where('student_id', $studentId)
            ->first();


        if (!$voter) {

            return redirect()
                ->route('login')
                ->withErrors('Voter record not found.');
        }


        /*
        |--------------------------------------------------------------------------
        | CHECK IF ALREADY VOTED
        |--------------------------------------------------------------------------
        */

        // The vote records are the source of truth. A status value can be
        // stale if an older version of the application did not update it.
        $hasVoted = in_array(
            strtolower((string) $voter->status),
            ['voted', 'done']
        ) || DB::table('votes')
            ->where('voter_id', $voter->voter_id)
            ->exists();


        /*
        |--------------------------------------------------------------------------
        | SHARED VOTING SCHEDULE
        |--------------------------------------------------------------------------
        */

        $schedule = $this->sharedVotingSchedule();

        $votingOpen = $schedule['open'];


        /*
        |--------------------------------------------------------------------------
        | GET ALL ELECTIONS
        |--------------------------------------------------------------------------
        */

        $allElections = Election::orderBy(
            'election_id'
        )->get();


        /*
        |--------------------------------------------------------------------------
        | SELECT AN ELECTION FOR DISPLAY
        |--------------------------------------------------------------------------
        */

        $electionId = $this->activeElectionId();

        $election = null;

        if ($electionId > 0) {

            $election = Election::find(
                $electionId
            );
        }

        if (!$election) {

            $election = $allElections->first();
        }


        /*
        |--------------------------------------------------------------------------
        | VOTING MESSAGE
        |--------------------------------------------------------------------------
        */

        $votingMessage = null;


        if (!$votingOpen) {

            if ($schedule['status'] === 'upcoming') {

                if ($schedule['start']) {

                    $votingMessage =
                        'Voting has not started yet. Please wait for the announcement and be ready to vote when the election opens.';

                } else {

                    $votingMessage =
                        'Voting has not started yet. Please wait for the administrator to schedule the election.';
                }

            } elseif ($schedule['status'] === 'ended') {

                $votingMessage =
                    'Voting has already ended. Thank you for your participation.';

            } else {

                $votingMessage =
                    'Voting has not started yet. Please wait for the administrator to schedule the election.';
            }
        }


        /*
        |--------------------------------------------------------------------------
        | LOAD POSITIONS
        |--------------------------------------------------------------------------
        */

        $positions = Position::orderBy(
            'position_order'
        )->get();


        /*
        |--------------------------------------------------------------------------
        | LOAD CANDIDATES
        |--------------------------------------------------------------------------
        |
        | IMPORTANT:
        |
        | When shared voting is LIVE, candidates from ALL elections
        | are available.
        |
        */

        $candidates = [];


        if ($votingOpen && $allElections->isNotEmpty()) {

            $electionIds = $allElections
                ->pluck('election_id')
                ->map(fn ($id) => (int) $id)
                ->values();


            $candidateRows = Candidate::with([
                    'position',
                    'election'
                ])
                ->whereIn(
                    'election_id',
                    $electionIds
                )
                ->orderBy('position_id')
                ->orderBy('election_id')
                ->orderBy('candidate_name')
                ->get();


            foreach ($candidateRows as $candidate) {

                // Keep each election's ballot separate. Positions such as
                // President may exist in multiple elections, but candidates
                // must not appear together in the same voting card.
                $candidates[
                    $candidate->election_id
                ][
                    $candidate->position_id
                ][] = $candidate;
            }
        }


        /*
        |--------------------------------------------------------------------------
        | VIEW
        |--------------------------------------------------------------------------
        */

        return response()->view(
            'voters.votersvoting',
            [
                'first_name' =>
                    session('first_name', ''),

                'last_name' =>
                    session('last_name', ''),

                'department' =>
                    $voter->department ??
                    'Student Voter',

                'student_id' =>
                    $studentId,

                'election' =>
                    $election,

                'elections' =>
                    $allElections,

                'positions' =>
                    $positions,

                'candidates' =>
                    $candidates,

                'has_voted' =>
                    $hasVoted,

                'voting_open' =>
                    $votingOpen,

                'voting_message' =>
                    $votingMessage,

                /*
                |--------------------------------------------------------------------------
                | COUNTDOWN DATA
                |--------------------------------------------------------------------------
                */

                'voting_start' =>
                    $schedule['start']
                        ? $schedule['start']->toIso8601String()
                        : null,

                'voting_end' =>
                    $schedule['end']
                        ? $schedule['end']->toIso8601String()
                        : null,

                // The schedule is stored and evaluated in Philippine time.
                // Pass the display labels directly so Blade never applies a
                // second timezone conversion.
                'voting_start_label' =>
                    $schedule['start']
                        ? $schedule['start']->copy()->timezone($this->timezone)
                            ->format('F d, Y \a\t h:i A') . ' Asia/Manila'
                        : null,

                'voting_end_label' =>
                    $schedule['end']
                        ? $schedule['end']->copy()->timezone($this->timezone)
                            ->format('F d, Y \a\t h:i A') . ' Asia/Manila'
                        : null,

                'voting_status' =>
                    $schedule['status'],
            ]
        )->header(
            'Cache-Control',
            'no-store, no-cache, must-revalidate, max-age=0'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | SUBMIT VOTE
    |--------------------------------------------------------------------------
    */

    public function vote(Request $request)
    {
        $guard = $this->authorizeVoter();

        if ($guard) {
            return $guard;
        }


        $studentId = session(
            'student_id',
            ''
        );


        $voter = DB::table('voters')
            ->where('student_id', $studentId)
            ->first();


        if (!$voter) {

            return back()
                ->withErrors('Voter record not found.');
        }


        /*
        |--------------------------------------------------------------------------
        | ONE BALLOT ONLY
        |--------------------------------------------------------------------------
        */

        if (in_array(
            strtolower((string) $voter->status),
            ['voted', 'done']
        ) || DB::table('votes')
            ->where('voter_id', $voter->voter_id)
            ->exists()) {

            return redirect()
                ->route('voter.result');
        }


        /*
        |--------------------------------------------------------------------------
        | SHARED VOTING CONTROL
        |--------------------------------------------------------------------------
        */

        $schedule = $this->sharedVotingSchedule();


        if (!$schedule['open']) {

            return back()
                ->withErrors(
                    'Voting is currently closed. Please wait for the administrator to officially start the election.'
                );
        }


        /*
        |--------------------------------------------------------------------------
        | ALL ELECTIONS ARE OPEN DURING SHARED VOTING
        |--------------------------------------------------------------------------
        */

        $activeElectionIds = Election::orderBy(
                'election_id'
            )
            ->pluck('election_id')
            ->map(fn ($id) => (int) $id)
            ->values();


        if ($activeElectionIds->isEmpty()) {

            return back()
                ->withErrors(
                    'No elections are currently available for voting.'
                );
        }


        /*
        |--------------------------------------------------------------------------
        | CANDIDATE SELECTIONS
        |--------------------------------------------------------------------------
        */

        $selections = $request->input(
            'candidate_id',
            []
        );


        if (
            !is_array($selections) ||
            empty($selections)
        ) {

            return back()
                ->withErrors(
                    'Please select at least one candidate before submitting your vote.'
                );
        }


        /*
        |--------------------------------------------------------------------------
        | NORMALIZE IDS
        |--------------------------------------------------------------------------
        */

        $candidateIds = array_values(
            array_filter(
                array_map(
                    'intval',
                    $selections
                ),
                fn ($id) => $id > 0
            )
        );


        if (empty($candidateIds)) {

            return back()
                ->withErrors(
                    'Please select at least one valid candidate.'
                );
        }


        /*
        |--------------------------------------------------------------------------
        | VALIDATE CANDIDATES
        |--------------------------------------------------------------------------
        */

        $validCandidates = Candidate::whereIn(
                'election_id',
                $activeElectionIds
            )
            ->whereIn(
                'candidate_id',
                $candidateIds
            )
            ->get()
            ->keyBy('candidate_id');


        if (
            $validCandidates->count() !==
            count($candidateIds)
        ) {

            return back()
                ->withErrors(
                    'One or more selected candidates are not on the active election ballot.'
                );
        }


        /*
        |--------------------------------------------------------------------------
        | CHECK DUPLICATES
        |--------------------------------------------------------------------------
        */

        if (
            count($candidateIds) !==
            count(array_unique($candidateIds))
        ) {

            return back()
                ->withErrors(
                'Duplicate candidate selections are not allowed.'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | ENFORCE THE POSITION VOTE LIMITS
        |--------------------------------------------------------------------------
        */

        $positionLimits = Position::whereIn(
                'position_id',
                $validCandidates->pluck('position_id')->unique()
            )
            ->pluck('max_votes', 'position_id');

        foreach ($validCandidates->groupBy('position_id') as $group) {
            $positionId = (int) $group->first()->position_id;
            $maxVotes = max(1, (int) ($positionLimits[$positionId] ?? 1));

            if ($group->count() > $maxVotes) {
                return back()
                    ->withInput()
                    ->withErrors(
                        'You may select only ' . $maxVotes .
                        ' candidate(s) for ' .
                        ($group->first()->position->position_name ?? 'this position') .
                        '.'
                    );
            }
        }


        /*
        |--------------------------------------------------------------------------
        | VOTER ID
        |--------------------------------------------------------------------------
        */

        $voterId = (int) $voter->voter_id;


        /*
        |--------------------------------------------------------------------------
        | TRANSACTION
        |--------------------------------------------------------------------------
        */

        $ballotSaved = DB::transaction(function () use (
            $candidateIds,
            $validCandidates,
            $voterId,
            $studentId
        ) {

            // Lock this voter while checking again. This prevents two rapid
            // requests (for example, a double-click) from saving two ballots.
            $lockedVoter = DB::table('voters')
                ->where('voter_id', $voterId)
                ->lockForUpdate()
                ->first();

            if (
                !$lockedVoter ||
                in_array(
                    strtolower((string) $lockedVoter->status),
                    ['voted', 'done']
                ) ||
                DB::table('votes')
                    ->where('voter_id', $voterId)
                    ->exists()
            ) {
                return false;
            }

            /*
            ------------------------------------------------------------
            INSERT VOTES
            ------------------------------------------------------------
            */

            foreach ($candidateIds as $candidateId) {

                $candidateId = (int) $candidateId;

                if ($candidateId <= 0) {
                    continue;
                }


                $candidate =
                    $validCandidates->get(
                        $candidateId
                    );


                if (!$candidate) {
                    continue;
                }


                DB::table('votes')->insert([

                    'election_id' =>
                        (int) $candidate->election_id,

                    'candidate_id' =>
                        $candidateId,

                    'voter_id' =>
                        $voterId,

                    'created_at' =>
                        now(),

                    'updated_at' =>
                        now(),

                ]);
            }


            /*
            ------------------------------------------------------------
            MARK VOTER AS VOTED
            ------------------------------------------------------------
            */

            DB::table('voters')
                ->where(
                    'voter_id',
                    $voterId
                )
                ->update([
                    'status' => 'voted',
                ]);


            /*
            ------------------------------------------------------------
            MARK USER AS VOTED
            ------------------------------------------------------------
            */

            DB::table('users')
                ->where(
                    'student_id',
                    $studentId
                )
                ->where(
                    'role',
                    'voter'
                )
                ->update([
                    'status' => 'voted',
                ]);

            return true;
        });

        if (!$ballotSaved) {
            return redirect()
                ->route('voter.result');
        }


        /*
        |--------------------------------------------------------------------------
        | SUCCESS
        |--------------------------------------------------------------------------
        */

        return redirect()
            ->route('voter.result')
            ->with(
                'vote_success',
                $studentId
            );
    }


    /*
    |--------------------------------------------------------------------------
    | PROFILE
    |--------------------------------------------------------------------------
    */

    public function profile()
    {
        $guard = $this->authorizeVoter();

        if ($guard) {
            return $guard;
        }


        $studentId = session(
            'student_id',
            ''
        );


        $voter = $studentId !== ''
            ? DB::table('voters')
                ->where(
                    'student_id',
                    $studentId
                )
                ->first()
            : null;


        $user = $studentId !== ''
            ? DB::table('users')
                ->where(
                    'student_id',
                    $studentId
                )
                ->first()
            : null;


        $firstName =
            session('first_name', '');


        if (
            empty($firstName) &&
            $user
        ) {

            $firstName =
                (string) (
                    $user->first_name ?? ''
                );
        }


        $lastName =
            session('last_name', '');


        if (
            empty($lastName) &&
            $user
        ) {

            $lastName =
                (string) (
                    $user->last_name ?? ''
                );
        }


        $status = strtolower(
            (string) (
                $voter->status ??
                ($user->status ?? 'pending')
            )
        );


        return view(
            'voters.voterprofile',
            [

                'first_name' =>
                    $firstName,

                'last_name' =>
                    $lastName,

                'full_name' =>
                    trim(
                        $firstName .
                        ' ' .
                        $lastName
                    ),

                'department' =>
                    $voter->department ??
                    ($user->department ??
                    'Student Voter'),

                'student_id' =>
                    $studentId,

                'code' =>
                    $voter->code ??
                    ($user->code ?? ''),

                'status' =>
                    $status,

                'email' =>
                    $user->email ?? '',

                'last_login' =>
                    $user->last_login ?? null,

                'has_voted' =>
                    in_array(
                        $status,
                        ['voted', 'done']
                    ),
            ]
        );
    }


    /*
    |--------------------------------------------------------------------------
    | RESULTS
    |--------------------------------------------------------------------------
    */

    public function result()
    {
        $guard = $this->authorizeVoter();

        if ($guard) {
            return $guard;
        }


        $studentId = session(
            'student_id',
            ''
        );


        $voter = DB::table('voters')
            ->where(
                'student_id',
                $studentId
            )
            ->first();


        // Results are available only after this voter has submitted a ballot.
        // Do not use the login session or a status value alone here: a pending
        // voter must not be able to view results by typing the URL or clicking
        // the sidebar link.
        $hasVotesTable = DB::getSchemaBuilder()->hasTable('votes');

        $hasSubmittedBallot = $voter && $hasVotesTable &&
            DB::table('votes')
                ->where('voter_id', $voter->voter_id)
                ->exists();

        if (!$hasSubmittedBallot) {
            return redirect()
                ->route('voter.voting')
                ->withErrors(
                    'You must submit your ballot before viewing election results.'
                );
        }


        $electionId =
            $this->activeElectionId();


        $election =
            $electionId > 0
                ? Election::find($electionId)
                : null;


        /*
        |--------------------------------------------------------------------------
        | ALL ELECTIONS
        |--------------------------------------------------------------------------
        */

        $allElections =
            Election::orderBy(
                'election_id'
            )->get();


        // Percentages on the voter-facing page are based on the real voter
        // registry, not on the votes cast for a single position. This keeps an
        // unopposed candidate with one vote from incorrectly showing as 100%.
        //
        // A login is never participation. Count a voter only after the ballot
        // submission transaction has saved a vote for the election and marked
        // that voter as voted (or the legacy done status).
        $totalVoters = DB::table('voters')->count();

        $electionVoterTotals = [];

        $electionVoteTotals = [];


        $grouped = [];

        $partyLists = [];

        $winners = [];


        if ($hasVotesTable) {

            $electionVoterTotals = DB::table('votes as vote')
                ->join(
                    'voters as voter',
                    'voter.voter_id',
                    '=',
                    'vote.voter_id'
                )
                ->whereIn('voter.status', ['voted', 'done'])
                ->select(
                    'vote.election_id',
                    DB::raw('COUNT(DISTINCT vote.voter_id) AS voter_count')
                )
                ->groupBy('vote.election_id')
                ->pluck('voter_count', 'election_id')
                ->map(fn ($count) => (int) $count)
                ->all();

            $electionVoteTotals = DB::table('votes')
                ->select(
                    'election_id',
                    DB::raw('COUNT(*) AS vote_count')
                )
                ->groupBy('election_id')
                ->pluck('vote_count', 'election_id')
                ->map(fn ($count) => (int) $count)
                ->all();

            /*
            |--------------------------------------------------------------------------
            | RESULTS QUERY
            |--------------------------------------------------------------------------
            */

            $results = DB::table(
                    'positions as p'
                )
                ->join(
                    'candidates as c',
                    'c.position_id',
                    '=',
                    'p.position_id'
                )
                ->select(

                    'p.position_id',

                    'p.position_name',

                    'p.max_votes',

                    'c.candidate_id',

                    'c.candidate_name',

                    'c.party_list',

                    'c.election_id',

                    DB::raw(
                        '(SELECT COUNT(*) FROM votes v WHERE v.candidate_id = c.candidate_id) AS vote_count'
                    )
                )
                ->orderBy(
                    'c.election_id'
                )
                ->orderBy(
                    'p.position_order'
                )
                ->orderByDesc(
                    'vote_count'
                )
                ->get();


            foreach ($results as $row) {

                $eId =
                    $row->election_id;


                $grouped[$eId][
                    $row->position_id
                ]['position_name'] =
                    $row->position_name;


                $grouped[$eId][
                    $row->position_id
                ]['max_votes'] =
                    $row->max_votes;


                $grouped[$eId][
                    $row->position_id
                ]['candidates'][] =
                    $row;


                $party =
                    trim(
                        (string) (
                            $row->party_list ?? ''
                        )
                    );


                if ($party !== '') {

                    $partyLists[$eId][$party][] =
                        $row;
                }
            }


            /*
            |--------------------------------------------------------------------------
            | DETERMINE WINNERS
            |--------------------------------------------------------------------------
            */

            foreach (
                $grouped as
                $eId => $positions
            ) {

                foreach (
                    $positions as
                    $positionId => $group
                ) {

                    $top = null;


                    foreach (
                        $group['candidates']
                        as $candidate
                    ) {

                        if (
                            $top === null ||
                            (int) $candidate->vote_count >
                            (int) $top->vote_count
                        ) {

                            $top = $candidate;
                        }
                    }


                    if (
                        $top !== null &&
                        (int) $top->vote_count > 0
                    ) {

                        $winners[$eId][
                            $positionId
                        ] = $top;
                    }
                }
            }
        }


        $voteSuccess =
            session(
                'vote_success',
                ''
            );


        /*
        |--------------------------------------------------------------------------
        | RESULTS VIEW
        |--------------------------------------------------------------------------
        */

        return view(
            'voters.votersresult',
            [

                'first_name' =>
                    session(
                        'first_name',
                        ''
                    ),

                'last_name' =>
                    session(
                        'last_name',
                        ''
                    ),

                'department' =>
                    $voter->department ??
                    'Student Voter',

                'student_id' =>
                    $studentId,

                'election' =>
                    $election,

                'elections' =>
                    $allElections,

                'total_voters' =>
                    $totalVoters,

                'election_voter_totals' =>
                    $electionVoterTotals,

                'election_vote_totals' =>
                    $electionVoteTotals,

                'all_election_votes' =>
                    array_sum($electionVoteTotals),

                'grouped' =>
                    $grouped,

                'party_lists' =>
                    $partyLists,

                'winners' =>
                    $winners,

                'vote_success' =>
                    $voteSuccess,
            ]
        );
    }

    /*
    |--------------------------------------------------------------------------
    | LOGIN
    |--------------------------------------------------------------------------
    |
    | Code-based login.
    |
    | The existing voting system expects these session values:
    |
    |   user_id
    |   role
    |   student_id
    |   first_name
    |   last_name
    |
    */

    public function login(Request $request)
    {
        /*
        |--------------------------------------------------------------------------
        | VALIDATE CODE
        |--------------------------------------------------------------------------
        */

        $request->validate([
            'code' => [
                'required',
                'string',
                'max:255',
            ],
        ]);

        $code = trim(
            (string) $request->input('code')
        );

        /*
        |--------------------------------------------------------------------------
        | SEARCH USERS TABLE FIRST
        |--------------------------------------------------------------------------
        */

        $user = DB::table('users')
            ->where('code', $code)
            ->first();

        /*
        |--------------------------------------------------------------------------
        | FALLBACK TO VOTERS TABLE
        |--------------------------------------------------------------------------
        */

        $voter = null;

        if (!$user) {

            $voter = DB::table('voters')
                ->where('code', $code)
                ->first();

            if ($voter && !empty($voter->student_id)) {

                $user = DB::table('users')
                    ->where(
                        'student_id',
                        $voter->student_id
                    )
                    ->first();
            }
        }

        /*
        |--------------------------------------------------------------------------
        | INVALID CODE
        |--------------------------------------------------------------------------
        */

        if (!$user && !$voter) {

            return back()
                ->withInput(
                    $request->only('code')
                )
                ->withErrors([
                    'code' =>
                        'Invalid voting code. Please check your code and try again.',
                ]);
        }

        /*
        |--------------------------------------------------------------------------
        | IF USER EXISTS, GET VOTER RECORD
        |--------------------------------------------------------------------------
        */

        if (
            !$voter &&
            $user &&
            !empty($user->student_id)
        ) {

            $voter = DB::table('voters')
                ->where(
                    'student_id',
                    $user->student_id
                )
                ->first();
        }

        /*
        |--------------------------------------------------------------------------
        | DETERMINE ROLE
        |--------------------------------------------------------------------------
        */

        $role = strtolower(
            trim(
                (string) (
                    $user->role ??
                    'voter'
                )
            )
        );

        /*
        |--------------------------------------------------------------------------
        | DEFAULT ROLE FOR VOTER RECORD
        |--------------------------------------------------------------------------
        */

        if (
            $role === '' &&
            $voter
        ) {
            $role = 'voter';
        }

        /*
        |--------------------------------------------------------------------------
        | STUDENT ID
        |--------------------------------------------------------------------------
        */

        $studentId = '';

        if ($user && isset($user->student_id)) {

            $studentId =
                (string) $user->student_id;

        } elseif ($voter && isset($voter->student_id)) {

            $studentId =
                (string) $voter->student_id;
        }

        /*
        |--------------------------------------------------------------------------
        | FIRST NAME
        |--------------------------------------------------------------------------
        */

        $firstName = '';

        if ($user && isset($user->first_name)) {

            $firstName =
                (string) $user->first_name;

        } elseif ($voter && isset($voter->first_name)) {

            $firstName =
                (string) $voter->first_name;
        }

        /*
        |--------------------------------------------------------------------------
        | LAST NAME
        |--------------------------------------------------------------------------
        */

        $lastName = '';

        if ($user && isset($user->last_name)) {

            $lastName =
                (string) $user->last_name;

        } elseif ($voter && isset($voter->last_name)) {

            $lastName =
                (string) $voter->last_name;
        }

        /*
        |--------------------------------------------------------------------------
        | USER ID
        |--------------------------------------------------------------------------
        */

        $userId = null;

        if ($user && isset($user->id)) {

            $userId =
                (int) $user->id;

        } elseif (
            $user &&
            isset($user->user_id)
        ) {

            $userId =
                (int) $user->user_id;
        } elseif (
            $voter &&
            isset($voter->voter_id)
        ) {

            $userId =
                (int) $voter->voter_id;
        }

        /*
        |--------------------------------------------------------------------------
        | SESSION
        |--------------------------------------------------------------------------
        */

        $request->session()->regenerate();

        $request->session()->put([
            'user_id' =>
                $userId,

            'role' =>
                $role,

            'student_id' =>
                $studentId,

            'first_name' =>
                $firstName,

            'last_name' =>
                $lastName,
        ]);

        /*
        |--------------------------------------------------------------------------
        | LAST LOGIN
        |--------------------------------------------------------------------------
        */

        if (
            $user &&
            isset($user->id)
        ) {

            try {

                DB::table('users')
                    ->where(
                        'id',
                        $user->id
                    )
                    ->update([
                        'last_login' =>
                            now(),
                    ]);

            } catch (\Throwable $e) {

                /*
                |--------------------------------------------------------------
                | Do not block login if last_login does not exist.
                |--------------------------------------------------------------
                */

            }
        }

        /*
        |--------------------------------------------------------------------------
        | REDIRECT BY ROLE
        |--------------------------------------------------------------------------
        */

        if ($role === 'admin') {

            return redirect()
                ->route('admin.dashboard');

        }

        /*
        |--------------------------------------------------------------------------
        | VOTER
        |--------------------------------------------------------------------------
        */

        return redirect()
            ->route('voter.voting');
    }
}


