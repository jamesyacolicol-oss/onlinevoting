<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Candidate;
use App\Models\Election;
use App\Models\Position;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class ElectionController extends Controller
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
    | MANILA NOW
    |--------------------------------------------------------------------------
    */

    protected function nowManila(): Carbon
    {
        return Carbon::now(self::TIMEZONE);
    }


    /*
    |--------------------------------------------------------------------------
    | PARSE DATETIME-LOCAL AS PHILIPPINE TIME
    |--------------------------------------------------------------------------
    */

    protected function parseManilaDateTime(?string $value): ?Carbon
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


    /*
    |--------------------------------------------------------------------------
    | ACTIVE ELECTION SETTING
    |--------------------------------------------------------------------------
    */

    protected function setActiveElection(int $electionId): void
    {
        if (!DB::getSchemaBuilder()->hasTable('settings')) {
            return;
        }

        Setting::updateOrCreate(
            [
                'setting_name' => 'active_election'
            ],
            [
                'setting_value' => (string) $electionId
            ]
        );
    }


    /*
    |--------------------------------------------------------------------------
    | CLEAR ACTIVE ELECTION
    |--------------------------------------------------------------------------
    */

    protected function clearActiveElection(): void
    {
        $this->setActiveElection(0);
    }


    /*
    |--------------------------------------------------------------------------
    | ELECTIONS INDEX
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $this->authorizeAdmin();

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

            $electionId = (int) $candidate->election_id;
            $positionId = (int) $candidate->position_id;

            $candidatesByElection[
                $electionId
            ][
                $positionId
            ][] = $candidate;
        }


        $activeElectionId = 0;

        if (DB::getSchemaBuilder()->hasTable('settings')) {

            $activeElectionRow = Setting::where(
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


    /*
    |--------------------------------------------------------------------------
    | CREATE ELECTION
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        $this->authorizeAdmin();

        $request->validate([
            'election_name' => 'required|string',
            'school_year'   => 'required|string',
            'start_at'      => 'nullable|date',
            'end_at'        => 'nullable|date',
        ]);


        $startAt = $this->parseManilaDateTime(
            $request->input('start_at')
        );

        $endAt = $this->parseManilaDateTime(
            $request->input('end_at')
        );


        if ($startAt && $endAt && $endAt->lte($startAt)) {

            return back()
                ->with('message', 'The end date/time must be after the start date/time.')
                ->with('message_type', 'error')
                ->withInput();
        }


        Election::create([

            'election_name' =>
                trim($request->input('election_name')),

            'school_year' =>
                trim($request->input('school_year')),

            'status' =>
                'upcoming',

            'start_at' =>
                $startAt,

            'end_at' =>
                $endAt,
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


    /*
    |--------------------------------------------------------------------------
    | SET ACTIVE ELECTION
    |--------------------------------------------------------------------------
    */

    public function setActive(Request $request)
    {
        $this->authorizeAdmin();

        $electionId = (int) $request->input(
            'election_id',
            0
        );


        if ($electionId <= 0) {

            return back()
                ->with(
                    'message',
                    'Please select an election to activate.'
                )
                ->with(
                    'message_type',
                    'error'
                );
        }


        $election = Election::find($electionId);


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


        $this->setActiveElection(
            $electionId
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


    /*
    |--------------------------------------------------------------------------
    | START ONE ELECTION IMMEDIATELY
    |--------------------------------------------------------------------------
    */

    public function start(
        Request $request,
        $id
    ) {
        $this->authorizeAdmin();

        $election = Election::find(
            (int) $id
        );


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


        $now = $this->nowManila();


        if (
            $election->end_at &&
            Carbon::parse(
                $election->end_at,
                self::TIMEZONE
            )->lte($now)
        ) {

            return back()
                ->with(
                    'message',
                    'The end date/time must be in the future.'
                )
                ->with(
                    'message_type',
                    'error'
                );
        }


        $election->status =
            'active';

        $election->start_at =
            $now;

        $election->save();


        $this->setActiveElection(
            (int) $election->election_id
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


    /*
    |--------------------------------------------------------------------------
    | END ONE ELECTION IMMEDIATELY
    |--------------------------------------------------------------------------
    */

    public function end(
        Request $request,
        $id
    ) {
        $this->authorizeAdmin();

        $election = Election::find(
            (int) $id
        );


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


        $election->status =
            'closed';

        $election->end_at =
            $this->nowManila();

        $election->save();


        $this->clearActiveElection();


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


    /*
    |--------------------------------------------------------------------------
    | MANAGE ONE ELECTION
    |--------------------------------------------------------------------------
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


        $election = Election::findOrFail(
            (int) $data['election_id']
        );


        if ($data['action'] === 'end') {

            $election->status =
                'closed';

            $election->end_at =
                $this->nowManila();

            $election->save();

            $this->clearActiveElection();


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


        $startAt =
            $this->parseManilaDateTime(
                $request->input('start_at')
            );

        $endAt =
            $this->parseManilaDateTime(
                $request->input('end_at')
            );


        if (!$startAt || !$endAt) {

            return back()
                ->with(
                    'message',
                    'Please select both start and end date/time.'
                )
                ->with(
                    'message_type',
                    'error'
                )
                ->withInput();
        }


        if ($endAt->lte($startAt)) {

            return back()
                ->with(
                    'message',
                    'The end date/time must be after the start date/time.'
                )
                ->with(
                    'message_type',
                    'error'
                )
                ->withInput();
        }


        $now =
            $this->nowManila();


        if (
            $data['action'] === 'start' &&
            $endAt->lte($now)
        ) {

            return back()
                ->with(
                    'message',
                    'The end date/time must be in the future.'
                )
                ->with(
                    'message_type',
                    'error'
                )
                ->withInput();
        }


        $election->start_at =
            $startAt;

        $election->end_at =
            $endAt;


        if ($data['action'] === 'start') {

            if ($startAt->lte($now)) {

                $election->status =
                    'active';

                $this->setActiveElection(
                    (int) $election->election_id
                );

            } else {

                $election->status =
                    'upcoming';

                $this->clearActiveElection();
            }

        } else {

            $election->status =
                'upcoming';
        }


        $election->save();


        return back()
            ->with(
                'message',
                $startAt->lte($now)
                    ? 'Voting is now LIVE.'
                    : 'Voting schedule saved successfully.'
            )
            ->with(
                'message_type',
                'success'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | MANAGE ALL ELECTIONS
    |--------------------------------------------------------------------------
    |
    | THIS IS THE IMPORTANT FIX.
    |
    | The selected Start date/time is NOT replaced with Carbon::now().
    |
    | Example:
    |
    | Start = 2026-08-13 19:05 Asia/Manila
    | End   = 2026-08-13 19:10 Asia/Manila
    |
    | Those exact times are saved.
    |
    |--------------------------------------------------------------------------
    */

    public function manageAll(Request $request)
    {
        $this->authorizeAdmin();


        $data = $request->validate([

            'start_at' =>
                'nullable|string',

            'end_at' =>
                'nullable|string',

            'action' =>
                'required|in:start,cancel',
        ]);


        $elections =
            Election::orderBy('election_id')
                ->get();


        if ($elections->isEmpty()) {

            return back()
                ->with(
                    'message',
                    'Create an election before setting voting controls.'
                )
                ->with(
                    'message_type',
                    'error'
                );
        }


        /*
        |--------------------------------------------------------------------------
        | STOP / CANCEL
        |--------------------------------------------------------------------------
        */

        if ($data['action'] === 'cancel') {

            foreach ($elections as $election) {

                $election->status =
                    'closed';

                /*
                | Clear the old schedule.
                | This prevents stale times from appearing next time.
                */

                $election->start_at =
                    null;

                $election->end_at =
                    null;

                $election->save();
            }


            $this->clearActiveElection();


            return back()
                ->with(
                    'message',
                    'Voting has been stopped and the old schedule has been cleared.'
                )
                ->with(
                    'message_type',
                    'success'
                );
        }


        /*
        |--------------------------------------------------------------------------
        | START / SCHEDULE
        |--------------------------------------------------------------------------
        */

        $startAt =
            $this->parseManilaDateTime(
                $request->input('start_at')
            );

        $endAt =
            $this->parseManilaDateTime(
                $request->input('end_at')
            );


        if (!$startAt || !$endAt) {

            return back()
                ->with(
                    'message',
                    'Please select both the Start date & time and End date & time.'
                )
                ->with(
                    'message_type',
                    'error'
                )
                ->withInput();
        }


        if ($endAt->lte($startAt)) {

            return back()
                ->with(
                    'message',
                    'The End date & time must be later than the Start date & time.'
                )
                ->with(
                    'message_type',
                    'error'
                )
                ->withInput();
        }


        $now =
            $this->nowManila();


        if ($endAt->lte($now)) {

            return back()
                ->with(
                    'message',
                    'The End date & time must be in the future.'
                )
                ->with(
                    'message_type',
                    'error'
                )
                ->withInput();
        }


        /*
        |--------------------------------------------------------------------------
        | SAVE EXACT SCHEDULE
        |--------------------------------------------------------------------------
        */

        $isLive =
            $startAt->lte($now) &&
            $endAt->gt($now);


        foreach ($elections as $election) {

            $election->start_at =
                $startAt->copy();

            $election->end_at =
                $endAt->copy();

            $election->status =
                $isLive
                    ? 'active'
                    : 'upcoming';

            $election->save();
        }


        /*
        |--------------------------------------------------------------------------
        | ACTIVE ELECTION SETTING
        |--------------------------------------------------------------------------
        */

        if ($isLive) {

            $this->setActiveElection(
                (int) $elections->first()->election_id
            );

        } else {

            $this->clearActiveElection();
        }


        /*
        |--------------------------------------------------------------------------
        | MESSAGE
        |--------------------------------------------------------------------------
        */

        if ($isLive) {

            $message =
                'Voting is now LIVE for all elections.';

        } else {

            $message =
                'Voting scheduled successfully. Voting will start automatically at ' .
                $startAt->format('F j, Y h:i A') .
                ' Philippine Time.';
        }


        return back()
            ->with(
                'message',
                $message
            )
            ->with(
                'message_type',
                'success'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | UPDATE ONE ELECTION SCHEDULE
    |--------------------------------------------------------------------------
    */

    public function updateSchedule(
        Request $request,
        $id
    ) {
        $this->authorizeAdmin();


        $election =
            Election::find(
                (int) $id
            );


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


        $startAt =
            $this->parseManilaDateTime(
                $request->input('start_at')
            );

        $endAt =
            $this->parseManilaDateTime(
                $request->input('end_at')
            );


        if ($startAt && $endAt && $endAt->lte($startAt)) {

            return back()
                ->with(
                    'message',
                    'The End date & time must be later than the Start date & time.'
                )
                ->with(
                    'message_type',
                    'error'
                )
                ->withInput();
        }


        $election->start_at =
            $startAt;

        $election->end_at =
            $endAt;

        $election->status =
            'upcoming';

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


    /*
    |--------------------------------------------------------------------------
    | DELETE ELECTION
    |--------------------------------------------------------------------------
    */

    public function destroy(
        Request $request,
        $id
    ) {
        $this->authorizeAdmin();


        $election =
            Election::find(
                (int) $id
            );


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


        $election->delete();


        $remaining =
            Election::count();


        if ($remaining === 0) {
            $this->clearActiveElection();
        }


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
}