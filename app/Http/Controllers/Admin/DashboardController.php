<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | ADMIN AUTHORIZATION
    |--------------------------------------------------------------------------
    */

    protected function authorizeAdmin()
    {
        if (session('role') !== 'admin') {

            return redirect()
                ->route('login')
                ->withErrors([
                    'code' =>
                        'Please login as administrator.'
                ]);
        }

        return null;
    }

    /*
    |--------------------------------------------------------------------------
    | DASHBOARD
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $guard = $this->authorizeAdmin();

        if ($guard) {
            return $guard;
        }

        $totalVoters =
            (int) DB::table('users')
                ->where('role', 'voter')
                ->count();

        $totalCandidates =
            (int) DB::table('candidates')
                ->count();

        $totalElections =
            (int) DB::table('elections')
                ->count();

        $hasVotesTable =
            DB::getSchemaBuilder()
                ->hasTable('votes');

        $totalVotes = 0;

        if ($hasVotesTable) {

            $totalVotes =
                (int) DB::table('votes')
                    ->count();
        }

        $dashLabels = [];
        $dashData = [];

        if ($hasVotesTable) {

            $dashChart =
                DB::table('elections as e')
                    ->leftJoin(
                        'votes as v',
                        'v.election_id',
                        '=',
                        'e.election_id'
                    )
                    ->select(
                        'e.election_name',
                        'e.school_year',
                        DB::raw(
                            'COUNT(v.vote_id) AS vote_count'
                        )
                    )
                    ->groupBy(
                        'e.election_id',
                        'e.election_name',
                        'e.school_year'
                    )
                    ->orderBy(
                        'e.election_name'
                    )
                    ->get();

            foreach ($dashChart as $dc) {

                $dashLabels[] =
                    $dc->election_name .
                    ' (' .
                    $dc->school_year .
                    ')';

                $dashData[] =
                    (int) $dc->vote_count;
            }
        }

        return view(
            'admin.dashboard',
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

                'total_voters' =>
                    $totalVoters,

                'total_candidates' =>
                    $totalCandidates,

                'total_elections' =>
                    $totalElections,

                'total_votes' =>
                    $totalVotes,

                'dash_labels' =>
                    $dashLabels,

                'dash_data' =>
                    $dashData,
            ]
        );
    }
}
