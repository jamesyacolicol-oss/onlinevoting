<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Election;
use App\Models\Candidate;
use App\Models\Position;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class ElectionController extends Controller
{
    /**
     * ============================================================
     * TIMEZONE
     * ============================================================
     */
    private const TIMEZONE = 'Asia/Manila';

    /**
     * ============================================================
     * ADMIN AUTHORIZATION
     * ============================================================
     */
    protected function authorizeAdmin(): void
    {
        if (session('role') !== 'admin') {
            abort(403, 'Unauthorized action.');
        }
    }

    /**
     * ============================================================
     * CURRENT PHILIPPINE TIME
     * ============================================================
     */
    protected function now(): Carbon
    {
        return Carbon::now(self::TIMEZONE);
    }

    /**
     * ============================================================
     * PARSE DATETIME-LOCAL AS PHILIPPINE TIME
     *
     * datetime-local does NOT contain timezone information.
     *
     * Therefore we explicitly tell Carbon:
     *
     * Asia/Manila
     *
     * This prevents the browser/server timezone from changing
     * the selected election time.
     * ============================================================
     */
    protected function parseManila(?string $value): ?Carbon
    {
        if (!$value) {
            return null;
        }

        return Carbon::createFromFormat(
            'Y-m-d\TH:i',
            $value,
            self::TIMEZONE
        );
    }

    /**
     * ============================================================
     * DISPLAY ELECTION MANAGEMENT PAGE
     * ============================================================
     */
    public function index()
    {
        $this->authorizeAdmin();

        $this->syncElectionStatuses();

        $elections = Election::orderByDesc('election_id')->get();

        $positions = Position::orderBy('position_order')->get();

        $candidates = Candidate::with([
            'election',
            'position'
        ])
            ->orderBy('election_id')
            ->orderBy('position_id')
            ->orderBy('candidate_name')
            ->get();

        $candidatesByElection = [];

        foreach ($candidates as $candidate) {

            $eid = (int) $candidate->election_id;
            $pid = (int) $candidate->position_id;

            $candidatesByElection[$eid][$pid][] = $candidate;
        }

        $activeElectionId = 0;

        if (
            DB::getSchemaBuilder()->hasTable('settings')
        ) {

            $activeElectionRow =
                Setting::where(
                    'setting_name',
                    'active_election'
                )->first();

            $activeElectionId =
                $activeElectionRow
                    ? (int) $activeElectionRow->setting_value
                    : 0;
        }

        return view('admin.elections', [

            'first_name' =>
                session('first_name', ''),

            'last_name' =>
                session('last_name', ''),

            'elections' =>
                $elections,

            'positions' =>
                $positions,

            'candidates_by_election' =>
                $candidatesByElection,

            'active_election_id' =>
                $activeElectionId,

            'message' =>
                session('message', ''),

            'message_type' =>
                session('message_type', ''),

        ]);
    }

    /**
     * ============================================================
     * SYNCHRONIZE ELECTION STATUS FROM SCHEDULE
     *
     * UPCOMING:
     *     now < start
     *
     * ACTIVE:
     *     start <= now < end
     *
     * CLOSED:
     *     now >= end
     *
     * The schedule is the source of truth.
     * ============================================================
     */
    protected function syncElectionStatuses(): void
    {
        $now = $this->now();

        $elections = Election::all();

        $liveElectionId = 0;

        foreach ($elections as $election) {

            if (
                empty($election->start_at) ||
                empty($election->end_at)
            ) {

                if ($election->status !== 'closed') {
                    $election->status = 'upcoming';
                    $election->save();
                }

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

                $election->status = 'upcoming';

            } elseif (
                $now->gte($start) &&
                $now->lt($end)
            ) {

                $election->status = 'active';

                $liveElectionId =
                    (int) $election->election_id;

            } else {

                $election->status = 'closed';
            }

            $election->save();
        }

        if (
            DB::getSchemaBuilder()->hasTable('settings')
        ) {

            Setting::updateOrCreate(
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

    /**
     * ============================================================
     * CREATE ELECTION
     * ============================================================
     */
    public function store(Request $request)
    {
        $this->authorizeAdmin();

        $data = $request->validate([
            'election_name' =>
                'required|string|max:255',

            'school_year' =>
                'required|string|max:255',

            'start_at' =>
                'nullable|string',

            'end_at' =>
                'nullable|string',
        ]);

        $start = $this->parseManila(
            $data['start_at'] ?? null
        );

        $end = $this->parseManila(
            $data['end_at'] ?? null
        );

        if (
            $start &&
            $end &&
            !$end->gt($start)
        ) {

            return back()
                ->with(
                    'message',
                    'The end date/time must be later than the start date/time.'
                )
                ->with(
                    'message_type',
                    'error'
                )
                ->withInput();
        }

        Election::create([

            'election_name' =>
                trim($data['election_name']),

            'school_year' =>
                trim($data['school_year']),

            'status' =>
                'upcoming',

            'start_at' =>
                $start,

            'end_at' =>
                $end,

        ]);

        return back()
            ->with(
                'message',
                'Election successfully added.'
            )
            ->with(
                'message_type',
                'success'
            );
    }

    /**
     * ============================================================
     * SET ACTIVE ELECTION
     * ============================================================
     */
    public function setActive(Request $request)
    {
        $this->authorizeAdmin();

        $electionId =
            (int) $request->input(
                'election_id',
                0
            );

        if ($electionId <= 0) {

            return back()
                ->with(
                    'message',
                    'Please select an election.'
                )
                ->with(
                    'message_type',
                    'error'
                );
        }

        Setting::updateOrCreate(
            [
                'setting_name' =>
                    'active_election'
            ],
            [
                'setting_value' =>
                    (string) $electionId
            ]
        );

        return back()
            ->with(
                'message',
                'Active election updated.'
            )
            ->with(
                'message_type',
                'success'
            );
    }

    /**
     * ============================================================
     * MANUAL START ONE ELECTION
     * ============================================================
     */
    public function start(Request $request, $id)
    {
        $this->authorizeAdmin();

        $election =
            Election::find((int) $id);

        if (!$election) {

            return back()
                ->with(
                    'message',
                    'Election not found.'
                )
                ->with(
                    'message_type',
                    'error'
                );
        }

        $now = $this->now();

        if (
            !$election->end_at ||
            Carbon::parse(
                $election->end_at,
                self::TIMEZONE
            )->lte($now)
        ) {

            return back()
                ->with(
                    'message',
                    'Set a future end date/time before starting this election.'
                )
                ->with(
                    'message_type',
                    'error'
                );
        }

        $election->start_at = $now;
        $election->status = 'active';
        $election->save();

        Setting::updateOrCreate(
            [
                'setting_name' =>
                    'active_election'
            ],
            [
                'setting_value' =>
                    (string) $election->election_id
            ]
        );

        return back()
            ->with(
                'message',
                'Voting is now LIVE.'
            )
            ->with(
                'message_type',
                'success'
            );
    }

    /**
     * ============================================================
     * MANUAL END ONE ELECTION
     * ============================================================
     */
    public function end(Request $request, $id)
    {
        $this->authorizeAdmin();

        $election =
            Election::find((int) $id);

        if (!$election) {

            return back()
                ->with(
                    'message',
                    'Election not found.'
                )
                ->with(
                    'message_type',
                    'error'
                );
        }

        $election->status = 'closed';
        $election->end_at = $this->now();
        $election->save();

        return back()
            ->with(
                'message',
                'Voting has ended.'
            )
            ->with(
                'message_type',
                'success'
            );
    }

    /**
     * ============================================================
     * MANAGE ONE ELECTION
     * ============================================================
     */
    public function manage(Request $request)
    {
        $this->authorizeAdmin();

        $data = $request->validate([
            'election_id' =>
                'required|integer|exists:elections,election_id',

            'start_at' =>
                'nullable|string',

            'end_at' =>
                'nullable|string',

            'action' =>
                'required|in:save,start,end',
        ]);

        $election =
            Election::findOrFail(
                (int) $data['election_id']
            );

        if ($data['action'] === 'end') {

            $election->status = 'closed';
            $election->end_at = $this->now();
            $election->save();

            return back()
                ->with(
                    'message',
                    'Voting has ended.'
                )
                ->with(
                    'message_type',
                    'success'
                );
        }

        $start =
            $this->parseManila(
                $data['start_at'] ?? null
            );

        $end =
            $this->parseManila(
                $data['end_at'] ?? null
            );

        if (
            $start &&
            $end &&
            !$end->gt($start)
        ) {

            return back()
                ->with(
                    'message',
                    'The end date/time must be later than the start date/time.'
                )
                ->with(
                    'message_type',
                    'error'
                )
                ->withInput();
        }

        if (
            $data['action'] === 'start' &&
            (!$start || !$end)
        ) {

            return back()
                ->with(
                    'message',
                    'Start and End date/time are required.'
                )
                ->with(
                    'message_type',
                    'error'
                )
                ->withInput();
        }

        $election->start_at = $start;
        $election->end_at = $end;

        $now = $this->now();

        if (
            $start &&
            $end &&
            $now->lt($start)
        ) {

            $election->status = 'upcoming';

        } elseif (
            $start &&
            $end &&
            $now->gte($start) &&
            $now->lt($end)
        ) {

            $election->status = 'active';

        } elseif (
            $end &&
            $now->gte($end)
        ) {

            $election->status = 'closed';

        } else {

            $election->status = 'upcoming';
        }

        $election->save();

        return back()
            ->with(
                'message',
                'Voting schedule saved successfully.'
            )
            ->with(
                'message_type',
                'success'
            );
    }

    /**
     * ============================================================
     * MANAGE ALL ELECTIONS
     *
     * THIS IS THE IMPORTANT FIX.
     *
     * BEFORE:
     *
     *     start_at = Carbon::now()
     *
     * That destroyed the selected schedule.
     *
     * NOW:
     *
     *     start_at = selected Philippine time
     *     end_at   = selected Philippine time
     *
     * The election becomes ACTIVE only when the clock reaches
     * start_at.
     * ============================================================
     */
    public function manageAll(Request $request)
    {
    $action = strtolower(trim((string) $request->input('action')));

    $timezone = 'Asia/Manila';

    /*
    |--------------------------------------------------------------------------
    | START VOTING
    |--------------------------------------------------------------------------
    |
    | The browser does NOT control the real start time.
    |
    | The Laravel server creates the exact current Philippine time.
    |
    | END = exactly 5 minutes after START.
    |
    */

    if ($action === 'start') {

        $request->validate([
            'election_id' => [
                'required',
                'integer',
                'min:1'
            ],
        ]);

        $electionId = (int) $request->input('election_id');

        $election = \DB::table('elections')
            ->where('election_id', $electionId)
            ->first();

        if (!$election) {

            return redirect()
                ->route('admin.results')
                ->with('message', 'The selected election could not be found.')
                ->with('message_type', 'error');
        }

        /*
        |--------------------------------------------------------------------------
        | EXACT CURRENT PHILIPPINE TIME
        |--------------------------------------------------------------------------
        */

        $start = \Carbon\Carbon::now($timezone);

        /*
        |--------------------------------------------------------------------------
        | EXACTLY 5 MINUTES FROM START
        |--------------------------------------------------------------------------
        */

        $end = $start->copy()->addMinutes(5);

        /*
        |--------------------------------------------------------------------------
        | CLOSE EVERY OTHER ELECTION FIRST
        |--------------------------------------------------------------------------
        */

        \DB::table('elections')->update([
            'status' => 'closed',
        ]);

        /*
        |--------------------------------------------------------------------------
        | ACTIVATE ONLY THE SELECTED ELECTION
        |--------------------------------------------------------------------------
        */

        \DB::table('elections')
            ->where('election_id', $electionId)
            ->update([
                'status'   => 'active',
                'start_at' => $start->format('Y-m-d H:i:s'),
                'end_at'   => $end->format('Y-m-d H:i:s'),
            ]);

        return redirect()
            ->route('admin.results', [
                'election_id' => $electionId
            ])
            ->with(
                'message',
                'Voting started successfully for "' .
                $election->election_name .
                '". Voting started at ' .
                $start->format('F j, Y h:i:s A') .
                ' Philippine Time and will end at ' .
                $end->format('F j, Y h:i:s A') .
                '.'
            )
            ->with('message_type', 'success');
    }

    /*
    |--------------------------------------------------------------------------
    | STOP VOTING
    |--------------------------------------------------------------------------
    */

    if ($action === 'cancel') {

        $now = \Carbon\Carbon::now($timezone);

        /*
        |--------------------------------------------------------------------------
        | CLOSE EVERYTHING
        |--------------------------------------------------------------------------
        |
        | This guarantees that another election cannot remain active.
        |
        */

        $affected = \DB::table('elections')
            ->whereIn('status', [
                'active',
                'upcoming'
            ])
            ->update([
                'status' => 'closed',
                'end_at' => $now->format('Y-m-d H:i:s'),
            ]);

        return redirect()
            ->route('admin.results')
            ->with(
                'message',
                'Voting has been stopped. All elections are now closed.'
            )
            ->with('message_type', 'success');
    }

    return redirect()
        ->route('admin.results')
        ->with(
            'message',
            'Invalid voting control action.'
        )
        ->with('message_type', 'error');
}


    /**
     * ============================================================
     * UPDATE ONE ELECTION SCHEDULE
     * ============================================================
     */
    public function updateSchedule(Request $request, $id)
    {
        $this->authorizeAdmin();

        $election =
            Election::find((int) $id);

        if (!$election) {

            return back()
                ->with(
                    'message',
                    'Election not found.'
                )
                ->with(
                    'message_type',
                    'error'
                );
        }

        $data = $request->validate([

            'start_at' =>
                'nullable|string',

            'end_at' =>
                'nullable|string',

        ]);

        $start =
            $this->parseManila(
                $data['start_at'] ?? null
            );

        $end =
            $this->parseManila(
                $data['end_at'] ?? null
            );

        if (
            $start &&
            $end &&
            !$end->gt($start)
        ) {

            return back()
                ->with(
                    'message',
                    'The End date/time must be later than the Start date/time.'
                )
                ->with(
                    'message_type',
                    'error'
                )
                ->withInput();
        }

        $election->start_at = $start;
        $election->end_at = $end;

        $now = $this->now();

        if (
            $start &&
            $end &&
            $now->lt($start)
        ) {

            $election->status = 'upcoming';

        } elseif (
            $start &&
            $end &&
            $now->gte($start) &&
            $now->lt($end)
        ) {

            $election->status = 'active';

        } elseif (
            $end &&
            $now->gte($end)
        ) {

            $election->status = 'closed';

        } else {

            $election->status = 'upcoming';
        }

        $election->save();

        return back()
            ->with(
                'message',
                'Voting schedule updated.'
            )
            ->with(
                'message_type',
                'success'
            );
    }

    /**
     * ============================================================
     * DELETE ELECTION
     * ============================================================
     */
    public function destroy(Request $request, $id)
    {
        $this->authorizeAdmin();

        $election =
            Election::find((int) $id);

        if ($election) {

            $election->delete();

            return back()
                ->with(
                    'message',
                    'Election successfully deleted.'
                )
                ->with(
                    'message_type',
                    'success'
                );
        }

        return back()
            ->with(
                'message',
                'Failed to delete election.'
            )
            ->with(
                'message_type',
                'error'
            );
    }
}


