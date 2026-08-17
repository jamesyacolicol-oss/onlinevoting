<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Candidate;
use App\Models\Election;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ResultController extends Controller
{
    private const TIMEZONE = 'Asia/Manila';


    /*
    |--------------------------------------------------------------------------
    | ADMIN AUTHORIZATION
    |--------------------------------------------------------------------------
    */

    protected function authorizeAdmin(): void
    {
        if (session('role') !== 'admin') {
            abort(403, 'Unauthorized action.');
        }
    }


    /*
    |--------------------------------------------------------------------------
    | SYNCHRONIZE SCHEDULE STATUS
    |--------------------------------------------------------------------------
    |
    | upcoming -> active automatically when Start time is reached
    | active   -> closed automatically when End time is reached
    |
    |--------------------------------------------------------------------------
    */

    protected function synchronizeVotingStatus(): void
    {
        $now =
            Carbon::now(
                self::TIMEZONE
            );


        $elections =
            Election::all();


        foreach ($elections as $election) {

            if (
                empty($election->start_at) ||
                empty($election->end_at)
            ) {
                continue;
            }


            $start =
                Carbon::parse(
                    $election->start_at,
                    self::TIMEZONE
                )->setTimezone(
                    self::TIMEZONE
                );


            $end =
                Carbon::parse(
                    $election->end_at,
                    self::TIMEZONE
                )->setTimezone(
                    self::TIMEZONE
                );


            if ($end->lte($now)) {

                if ($election->status !== 'closed') {

                    $election->status =
                        'closed';

                    $election->save();
                }

                continue;
            }


            if ($start->lte($now)) {

                if ($election->status !== 'active') {

                    $election->status =
                        'active';

                    $election->save();
                }

                continue;
            }


            if ($election->status !== 'upcoming') {

                $election->status =
                    'upcoming';

                $election->save();
            }
        }
    }


    /*
    |--------------------------------------------------------------------------
    | RESULTS
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        $this->authorizeAdmin();


        /*
        |--------------------------------------------------------------------------
        | ALWAYS SYNCHRONIZE BEFORE DISPLAYING
        |--------------------------------------------------------------------------
        */

        $this->synchronizeVotingStatus();


        $timezone =
            self::TIMEZONE;


        $now =
            Carbon::now(
                $timezone
            );


        /*
        |--------------------------------------------------------------------------
        | ELECTIONS
        |--------------------------------------------------------------------------
        */

        $elections =
            Election::orderByDesc(
                'election_id'
            )->get();


        /*
        |--------------------------------------------------------------------------
        | SELECTED ELECTION
        |--------------------------------------------------------------------------
        */

        $selectedElectionParam =
            $request->query(
                'election_id',
                'all'
            );


        $selectedElection =
            $selectedElectionParam === 'all' ||
            $selectedElectionParam === ''
                ? 'all'
                : (int) $selectedElectionParam;


        /*
        |--------------------------------------------------------------------------
        | TOTAL VOTES
        |--------------------------------------------------------------------------
        */

        $hasVotesTable =
            DB::getSchemaBuilder()
                ->hasTable('votes');


        $totalVotes =
            $hasVotesTable
                ? (int) DB::table('votes')->count()
                : 0;


        /*
        |--------------------------------------------------------------------------
        | TOTAL CANDIDATES
        |--------------------------------------------------------------------------
        */

        $totalCandidates =
            (int) Candidate::count();


        /*
        |--------------------------------------------------------------------------
        | GLOBAL VOTING SCHEDULE
        |--------------------------------------------------------------------------
        */

        $scheduleElection =
            $elections
                ->filter(function ($election) {

                    return
                        !empty($election->start_at) &&
                        !empty($election->end_at);

                })
                ->sortByDesc(function ($election) {

                    return Carbon::parse(
                        $election->start_at,
                        self::TIMEZONE
                    )->timestamp;

                })
                ->first();


        $votingStartAt =
            $scheduleElection
                ? Carbon::parse(
                    $scheduleElection->start_at,
                    $timezone
                )->setTimezone($timezone)
                : null;


        $votingEndAt =
            $scheduleElection
                ? Carbon::parse(
                    $scheduleElection->end_at,
                    $timezone
                )->setTimezone($timezone)
                : null;


        /*
        |--------------------------------------------------------------------------
        | GLOBAL STATE
        |--------------------------------------------------------------------------
        */

        $votingState =
            'none';


        if (
            $votingStartAt &&
            $votingEndAt
        ) {

            if ($now->lt($votingStartAt)) {

                $votingState =
                    'upcoming';

            } elseif ($now->gte($votingStartAt) &&
                      $now->lt($votingEndAt)) {

                $votingState =
                    'live';

            } else {

                $votingState =
                    'ended';
            }
        }


        /*
        |--------------------------------------------------------------------------
        | SELECTED ELECTION VARIABLES
        |--------------------------------------------------------------------------
        */

        $grouped = [];

        $winners = [];

        $electionInfo = null;

        $electionVotes = 0;


        /*
        |--------------------------------------------------------------------------
        | ALL ELECTION CANDIDATES
        |--------------------------------------------------------------------------
        */

        $allElectionCandidates = [];


        $candidateRows =
            Candidate::select(
                'election_id',
                'candidate_name'
            )
            ->orderBy('election_id')
            ->orderBy('candidate_name')
            ->get();


        foreach ($candidateRows as $candidate) {

            $allElectionCandidates[
                (int) $candidate->election_id
            ][] =
                $candidate->candidate_name;
        }


        /*
        |--------------------------------------------------------------------------
        | ALL ELECTION VOTE TOTALS
        |--------------------------------------------------------------------------
        */

        $allElectionVoteTotals = [];


        if ($hasVotesTable) {

            $voteRows =
                DB::table('votes')
                    ->select(
                        'election_id',
                        DB::raw(
                            'COUNT(*) AS total'
                        )
                    )
                    ->groupBy(
                        'election_id'
                    )
                    ->get();


            foreach ($voteRows as $row) {

                $allElectionVoteTotals[
                    (int) $row->election_id
                ] =
                    (int) $row->total;
            }
        }


        /*
        |--------------------------------------------------------------------------
        | SINGLE ELECTION RESULTS
        |--------------------------------------------------------------------------
        */

        if (
            is_numeric($selectedElection) &&
            (int) $selectedElection > 0
        ) {

            $selectedId =
                (int) $selectedElection;


            $electionInfo =
                Election::find(
                    $selectedId
                );


            if (!$electionInfo) {

                return redirect()
                    ->route('admin.results')
                    ->with(
                        'message',
                        'The selected election could not be found.'
                    )
                    ->with(
                        'message_type',
                        'error'
                    );
            }


            /*
            |--------------------------------------------------------------------------
            | VOTES
            |--------------------------------------------------------------------------
            */

            if ($hasVotesTable) {

                $electionVotes =
                    (int) DB::table('votes')
                        ->where(
                            'election_id',
                            $selectedId
                        )
                        ->count();
            }


            /*
            |--------------------------------------------------------------------------
            | CANDIDATE RESULTS
            |--------------------------------------------------------------------------
            */

            $results =
                DB::table('positions as p')

                    ->join(
                        'candidates as c',
                        'c.position_id',
                        '=',
                        'p.position_id'
                    )

                    ->leftJoin(
                        'votes as v',
                        function ($join) use ($selectedId) {

                            $join->on(
                                'v.candidate_id',
                                '=',
                                'c.candidate_id'
                            );

                            $join->where(
                                'v.election_id',
                                '=',
                                $selectedId
                            );
                        }
                    )

                    ->select(

                        'p.position_id',

                        'p.position_name',

                        'p.max_votes',

                        'p.position_order',

                        'c.candidate_id',

                        'c.candidate_name',

                        'c.party_list',

                        DB::raw(
                            'COUNT(v.vote_id) AS vote_count'
                        )
                    )

                    ->where(
                        'c.election_id',
                        $selectedId
                    )

                    ->groupBy(

                        'p.position_id',

                        'p.position_name',

                        'p.max_votes',

                        'p.position_order',

                        'c.candidate_id',

                        'c.candidate_name',

                        'c.party_list'
                    )

                    ->orderBy(
                        'p.position_order'
                    )

                    ->orderByDesc(
                        'vote_count'
                    )

                    ->get();


            /*
            |--------------------------------------------------------------------------
            | GROUP BY POSITION
            |--------------------------------------------------------------------------
            */

            foreach ($results as $row) {

                if (
                    !isset(
                        $grouped[
                            $row->position_id
                        ]
                    )
                ) {

                    $grouped[
                        $row->position_id
                    ] = [

                        'position_name' =>
                            $row->position_name,

                        'max_votes' =>
                            $row->max_votes,

                        'candidates' =>
                            [],
                    ];
                }


                $grouped[
                    $row->position_id
                ]['candidates'][] =
                    $row;
            }


            /*
            |--------------------------------------------------------------------------
            | WINNERS
            |--------------------------------------------------------------------------
            */

            foreach (
                $grouped
                as $positionId => $group
            ) {

                $top =
                    null;


                foreach (
                    $group['candidates']
                    as $candidate
                ) {

                    if (
                        $top === null ||
                        (int) $candidate->vote_count >
                        (int) $top->vote_count
                    ) {

                        $top =
                            $candidate;
                    }
                }


                if (
                    $top !== null &&
                    (int) $top->vote_count > 0
                ) {

                    $winners[
                        $positionId
                    ] =
                        $top;
                }
            }
        }


        /*
        |--------------------------------------------------------------------------
        | CHART
        |--------------------------------------------------------------------------
        |
        | Only show chart when ONE election is selected.
        | "Votes by Election" is intentionally removed.
        |
        |--------------------------------------------------------------------------
        */

        $chartLabels = [];

        $chartData = [];

        $chartTitle =
            'Winning Candidates by Position';


        if (
            !empty($grouped)
        ) {

            foreach (
                $grouped
                as $positionId => $group
            ) {

                $winner =
                    $winners[
                        $positionId
                    ] ?? null;


                if ($winner) {

                    $chartLabels[] =
                        $winner->candidate_name .
                        ' (' .
                        $group['position_name'] .
                        ')';


                    $chartData[] =
                        (int) $winner->vote_count;
                }
            }
        }


        /*
        |--------------------------------------------------------------------------
        | RETURN
        |--------------------------------------------------------------------------
        */

        return view(
            'admin.results',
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

                'elections' =>
                    $elections,

                'selected_election' =>
                    $selectedElection,

                'total_votes' =>
                    $totalVotes,

                'total_candidates' =>
                    $totalCandidates,

                'voting_start_at' =>
                    $votingStartAt,

                'voting_end_at' =>
                    $votingEndAt,

                'voting_state' =>
                    $votingState,

                'grouped' =>
                    $grouped,

                'winners' =>
                    $winners,

                'election_info' =>
                    $electionInfo,

                'election_votes' =>
                    $electionVotes,

                'all_election_candidates' =>
                    $allElectionCandidates,

                'all_election_vote_totals' =>
                    $allElectionVoteTotals,

                'chart_labels' =>
                    $chartLabels,

                'chart_data' =>
                    $chartData,

                'chart_title' =>
                    $chartTitle,
            ]
        );
    }
}