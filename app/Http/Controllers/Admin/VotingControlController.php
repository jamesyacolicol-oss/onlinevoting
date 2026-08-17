<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class VotingControlController extends Controller
{
    /**
     * Shared voting control for ALL elections.
     *
     * IMPORTANT:
     *
     * The elections table is the single source of truth.
     *
     * VoterController reads:
     *
     *     elections.start_at
     *     elections.end_at
     *     elections.status
     *
     * Therefore this controller must always update those fields.
     */
    public function manageAll(Request $request)
    {
        $action = strtolower(
            trim(
                (string) $request->input('action', '')
            )
        );

        /*
        |--------------------------------------------------------------------------
        | START VOTING
        |--------------------------------------------------------------------------
        */

        if ($action === 'start') {

            $request->validate([
                'start_at' => ['required', 'date'],
                'end_at'   => ['required', 'date'],
            ]);

            try {

                $startAt = Carbon::parse(
                    $request->input('start_at'),
                    'Asia/Manila'
                )->setTimezone('Asia/Manila');

                $endAt = Carbon::parse(
                    $request->input('end_at'),
                    'Asia/Manila'
                )->setTimezone('Asia/Manila');

            } catch (\Throwable $e) {

                return redirect()
                    ->route('admin.results')
                    ->with(
                        'message',
                        'Invalid voting schedule: ' . $e->getMessage()
                    )
                    ->with(
                        'message_type',
                        'error'
                    );
            }

            /*
            |--------------------------------------------------------------------------
            | END MUST BE AFTER START
            |--------------------------------------------------------------------------
            */

            if ($endAt->lte($startAt)) {

                return redirect()
                    ->route('admin.results')
                    ->with(
                        'message',
                        'End date/time must be later than Start date/time.'
                    )
                    ->with(
                        'message_type',
                        'error'
                    );
            }

            DB::beginTransaction();

            try {

                /*
                |--------------------------------------------------------------------------
                | UPDATE EVERY ELECTION
                |--------------------------------------------------------------------------
                */

                $affected = DB::table('elections')->update([
                    'status' => 'active',

                    'start_at' => $startAt->format(
                        'Y-m-d H:i:s'
                    ),

                    'end_at' => $endAt->format(
                        'Y-m-d H:i:s'
                    ),
                ]);

                DB::commit();

                return redirect()
                    ->route('admin.results')
                    ->with(
                        'message',
                        'Voting schedule saved successfully. ' .
                        $affected .
                        ' election(s) use the shared schedule.'
                    )
                    ->with(
                        'message_type',
                        'success'
                    );

            } catch (\Throwable $e) {

                DB::rollBack();

                return redirect()
                    ->route('admin.results')
                    ->with(
                        'message',
                        'Unable to start voting: ' .
                        $e->getMessage()
                    )
                    ->with(
                        'message_type',
                        'error'
                    );
            }
        }

        /*
        |--------------------------------------------------------------------------
        | STOP / CANCEL VOTING
        |--------------------------------------------------------------------------
        */

        if ($action === 'cancel') {

            DB::beginTransaction();

            try {

                $affected = DB::table('elections')->update([
                    'status'   => 'closed',
                    'start_at' => null,
                    'end_at'   => null,
                ]);

                DB::commit();

                return redirect()
                    ->route('admin.results')
                    ->with(
                        'message',
                        'Voting has been stopped. ' .
                        $affected .
                        ' election(s) are now closed.'
                    )
                    ->with(
                        'message_type',
                        'success'
                    );

            } catch (\Throwable $e) {

                DB::rollBack();

                return redirect()
                    ->route('admin.results')
                    ->with(
                        'message',
                        'Unable to stop voting: ' .
                        $e->getMessage()
                    )
                    ->with(
                        'message_type',
                        'error'
                    );
            }
        }

        /*
        |--------------------------------------------------------------------------
        | INVALID ACTION
        |--------------------------------------------------------------------------
        */

        return redirect()
            ->route('admin.results')
            ->with(
                'message',
                'Invalid voting control action.'
            )
            ->with(
                'message_type',
                'error'
            );
    }
}
