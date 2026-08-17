<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Candidate;
use App\Models\Election;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ResultController extends Controller
{
    private const TIMEZONE = 'Asia/Manila';

    protected function authorizeAdmin(): void
    {
        if (session('role') !== 'admin') {
            abort(403, 'Unauthorized action.');
        }
    }

    protected function now(): Carbon
    {
        return Carbon::now(self::TIMEZONE);
    }

    /**
     * Synchronize database status with the saved schedule.
     */
    protected function syncStatuses(): void
    {
        $now = $this->now();

        $elections = Election::all();

        $liveElectionId = 0;

        foreach ($elections as $election) {

            if (
                empty($election->start_at) ||
                empty($election->end_at)
            ) {
                continue;
            }

            try {

                $start = Carbon::parse(
                    $election->start_at,
                    self::TIMEZONE
                )->timezone(self::TIMEZONE);

                $end = Carbon::parse(
                    $election->end_at,
                    self::TIMEZONE
                )->timezone(self::TIMEZONE);

            } catch (\Throwable $e) {

                continue;
            }

            if ($now->lt($start)) {

                $newStatus = 'upcoming';

            } elseif (
                $now->gte($start) &&
                $now->lt($end)
            ) {

                $newStatus = 'active';

                if ($liveElectionId === 0) {
                    $liveElectionId =
                        (int) $election->election_id;
                }

            } else {

                $newStatus = 'closed';
            }

            if ($election->status !== $newStatus) {

                $election->status =
                    $newStatus;

                $election->save();
            }
        }

        if (
            DB::getSchemaBuilder()->hasTable('settings')
        ) {

            DB::table('settings')->updateOrInsert(

                [
                    'setting_name' =>
                        'active_election'
                ],

                [
                    'setting_value' =>
                        (string) $liveElectionId
                ]
            );
        }
    }

    public function index(Request $request)
    {
        $this->authorizeAdmin();

        $this->syncStatuses();

        $timezone = self::TIMEZONE;

        $now = $this->now();

        /**
         * --------------------------------------------------------
         * ELECTIONS
         * --------------------------------------------------------
         */
        $elections =
            Election::orderByDesc(
                'election_id'
            )->get();

        /**
         * --------------------------------------------------------
         * SELECTED ELECTION
         * --------------------------------------------------------
         */
        $selectedElectionParam =
            $request->query(
                'election_id',
                'all'
            );

        $selectedElection =
            (
                $selectedElectionParam === 'all' ||
                $selectedElectionParam === ''
            )
                ? 'all'
                : (int) $selectedElectionParam;

        /**
         * --------------------------------------------------------
         * VOTES
         * --------------------------------------------------------
         */
        $hasVotesTable =
            DB::getSchemaBuilder()
                ->hasTable('votes');

        $totalVotes =
            $hasVotesTable
                ? (int) DB::table('votes')->count()
                : 0;

        $totalCandidates =
            (int) Candidate::count();

        /**
         * --------------------------------------------------------
         * ELECTION VOTE COUNTS
         * --------------------------------------------------------
         *
         * ALWAYS CREATE THIS VARIABLE.
         *
         * This fixes:
         *
         * Undefined variable $all_election_results
         * --------------------------------------------------------
         */
        $allElectionResults =
            collect();

        if ($hasVotesTable) {

            $allElectionResults =
                DB::table('elections as e')
                    ->leftJoin(
                        'votes as v',
                        function ($join) {

                            $join->on(
                                'v.election_id',
                                '=',
                                'e.election_id'
                            );
                        }
                    )
                    ->select(
                        'e.election_id',
                        'e.election_name',
                        'e.school_year',
                        'e.status',
                        'e.start_at',
                        'e.end_at',
                        DB::raw(
                            'COUNT(v.vote_id) AS vote_count'
                        )
                    )
                    ->groupBy(
                        'e.election_id',
                        'e.election_name',
                        'e.school_year',
                        'e.status',
                        'e.start_at',
                        'e.end_at'
                    )
                    ->orderBy(
                        'e.election_name'
                    )
                    ->get();
        }

        /**
         * --------------------------------------------------------
         * ALL CANDIDATES
         * --------------------------------------------------------
         */
        $candidateRows =
            Candidate::select(
                'election_id',
                'candidate_name'
            )
            ->orderBy('election_id')
            ->orderBy('candidate_name')
            ->get();

        $allElectionCandidates = [];

        foreach ($candidateRows as $candidate) {

            $allElectionCandidates[
                (int) $candidate->election_id
            ][] =
                $candidate->candidate_name;
        }

        /**
         * --------------------------------------------------------
         * CHART
         * --------------------------------------------------------
         */
        $chartLabels = [];
        $chartData = [];
        $chartTitle = 'Votes by Election';

        foreach ($allElectionResults as $item) {

            $chartLabels[] =
                $item->election_name .
                ' (' .
                $item->school_year .
                ')';

            $chartData[] =
                (int) $item->vote_count;
        }

        /**
         * --------------------------------------------------------
         * ALL-ELECTION POSITION WINNERS
         * --------------------------------------------------------
         */
        $allElectionPositionResults = [];

        if ($hasVotesTable) {

            $positionRows = DB::table('candidates as c')
                ->join(
                    'positions as p',
                    'p.position_id',
                    '=',
                    'c.position_id'
                )
                ->leftJoin(
                    'votes as v',
                    'v.candidate_id',
                    '=',
                    'c.candidate_id'
                )
                ->select(
                    'c.election_id',
                    'p.position_id',
                    'p.position_name',
                    'p.position_order',
                    'c.candidate_id',
                    'c.candidate_name',
                    DB::raw('COUNT(v.vote_id) AS vote_count')
                )
                ->groupBy(
                    'c.election_id',
                    'p.position_id',
                    'p.position_name',
                    'p.position_order',
                    'c.candidate_id',
                    'c.candidate_name'
                )
                ->orderBy('c.election_id')
                ->orderBy('p.position_order')
                ->orderByDesc('vote_count')
                ->get();

            $positionGroups = [];

            foreach ($positionRows as $row) {
                $positionGroups[(int) $row->election_id][(int) $row->position_id]['name'] = $row->position_name;
                $positionGroups[(int) $row->election_id][(int) $row->position_id]['candidates'][] = $row;
            }

            foreach ($positionGroups as $electionId => $positions) {
                foreach ($positions as $position) {
                    $candidates = $position['candidates'];
                    $winner = $candidates[0] ?? null;
                    $positionVotes = array_sum(array_map(
                        fn ($candidate) => (int) $candidate->vote_count,
                        $candidates
                    ));

                    $allElectionPositionResults[$electionId][] = [
                        'position_name' => $position['name'],
                        'winner_name' => $winner?->candidate_name,
                        'winner_votes' => (int) ($winner->vote_count ?? 0),
                        'winner_rate' => $positionVotes > 0
                            ? round(((int) $winner->vote_count / $positionVotes) * 100, 1)
                            : 0,
                    ];
                }
            }
        }

        /**
         * --------------------------------------------------------
         * SHARED SCHEDULE
         * --------------------------------------------------------
         */
        $scheduledElection =
            $elections
                ->filter(function ($election) {

                    return
                        !empty($election->start_at) &&
                        !empty($election->end_at);
                })
                ->sortByDesc(function ($election) {

                    try {

                        return Carbon::parse(
                            $election->start_at,
                            self::TIMEZONE
                        )->timestamp;

                    } catch (\Throwable $e) {

                        return 0;
                    }
                })
                ->first();

        $controlStart = null;
        $controlEnd = null;

        if ($scheduledElection) {

            try {

                $controlStart =
                    Carbon::parse(
                        $scheduledElection->start_at,
                        self::TIMEZONE
                    )->timezone(
                        self::TIMEZONE
                    );

                $controlEnd =
                    Carbon::parse(
                        $scheduledElection->end_at,
                        self::TIMEZONE
                    )->timezone(
                        self::TIMEZONE
                    );

            } catch (\Throwable $e) {

                $controlStart = null;
                $controlEnd = null;
            }
        }

        /**
         * --------------------------------------------------------
         * DEFAULT DISPLAY SCHEDULE
         * --------------------------------------------------------
         *
         * ONLY used when database has no schedule.
         *
         * It is NOT saved.
         */
        if (
            !$controlStart ||
            !$controlEnd
        ) {

            $controlStart =
                $now->copy()->addMinutes(5);

            $controlEnd =
                $controlStart
                    ->copy()
                    ->addMinutes(5);
        }

        /**
         * --------------------------------------------------------
         * SCHEDULE STATE
         * --------------------------------------------------------
         */
        if ($now->lt($controlStart)) {

            $scheduleState =
                'upcoming';

        } elseif (
            $now->gte($controlStart) &&
            $now->lt($controlEnd)
        ) {

            $scheduleState =
                'live';

        } else {

            $scheduleState =
                'ended';
        }

        /**
         * --------------------------------------------------------
         * SINGLE ELECTION RESULTS
         * --------------------------------------------------------
         */
        $grouped = [];
        $winners = [];
        $electionInfo = null;
        $electionVotes = 0;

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
                    ->route(
                        'admin.results'
                    )
                    ->with(
                        'message',
                        'The selected election could not be found.'
                    )
                    ->with(
                        'message_type',
                        'error'
                    );
            }

            if ($hasVotesTable) {

                $electionVotes =
                    (int) DB::table('votes')
                        ->where(
                            'election_id',
                            $selectedId
                        )
                        ->count();
            }

            $results =
                DB::table(
                    'positions as p'
                )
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
                        )
                        ->where(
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

            foreach (
                $grouped
                as $positionId => $group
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

            if (!empty($grouped)) {

                $chartLabels = [];
                $chartData = [];

                $chartTitle =
                    'Winning Candidates by Position';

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
                            (int)
                            $winner->vote_count;
                    }
                }
            }
        }

        /**
         * --------------------------------------------------------
         * VIEW
         * --------------------------------------------------------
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

                'selected_election_value' =>
                    $selectedElection,

                'total_votes' =>
                    $totalVotes,

                'total_candidates' =>
                    $totalCandidates,

                'control_start' =>
                    $controlStart,

                'control_end' =>
                    $controlEnd,

                'voting_start_at' =>
                    $controlStart,

                'voting_end_at' =>
                    $controlEnd,

                'schedule_state' =>
                    $scheduleState,

                'now' =>
                    $now,

                'active_election' =>
                    $elections->first(
                        fn ($election) =>
                            $election->status === 'active'
                    ),

                'chart_labels' =>
                    $chartLabels,

                'chart_data' =>
                    $chartData,

                'chart_title' =>
                    $chartTitle,

                'grouped' =>
                    $grouped,

                'winners' =>
                    $winners,

                'election_info' =>
                    $electionInfo,

                'election_votes' =>
                    $electionVotes,

                /**
                 * IMPORTANT:
                 * Always pass this.
                 */
                'all_election_results' =>
                    $allElectionResults,

                'all_election_candidates' =>
                    $allElectionCandidates,

                'all_election_position_results' =>
                    $allElectionPositionResults,

            ]
        );
    }
}
