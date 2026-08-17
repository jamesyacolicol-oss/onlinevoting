<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Route;

class LoginController extends Controller
{
    /**
     * Show login page.
     */
    public function showLoginForm()
    {
        return view('login');
    }


    /**
     * Process administrator / voter login.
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
                'max:100',
            ],
        ]);

        /*
        |--------------------------------------------------------------------------
        | CLEAN INPUT
        |--------------------------------------------------------------------------
        */

        $code = trim((string) $request->input('code'));

        if ($code === '') {

            return back()
                ->withInput()
                ->withErrors([
                    'code' => 'Please enter your code.',
                ]);
        }

        /*
        |--------------------------------------------------------------------------
        | NORMALIZE CODE
        |--------------------------------------------------------------------------
        */

        $normalizedCode = strtoupper($code);

        Log::info('LOGIN ATTEMPT', [
            'code' => $normalizedCode,
        ]);


        /*
        |--------------------------------------------------------------------------
        | STEP 1
        | CHECK ADMINISTRATOR
        |--------------------------------------------------------------------------
        */

        $admin = DB::table('users')
            ->whereRaw(
                'UPPER(TRIM(code)) = ?',
                [$normalizedCode]
            )
            ->where(function ($query) {
                $query->whereRaw('LOWER(TRIM(role)) = ?', ['admin'])
                    ->orWhereRaw('LOWER(TRIM(role)) = ?', ['administrator']);
            })
            ->first();

        if ($admin) {

            /*
            |--------------------------------------------------------------------------
            | ADMIN SESSION
            |--------------------------------------------------------------------------
            */

            $request->session()->invalidate();

            $request->session()->regenerate();

            $request->session()->put([
                'user_id'    => $admin->id,
                'role'       => 'admin',
                'student_id' => $admin->student_id ?? null,
                'first_name' => $admin->first_name ?? '',
                'last_name'  => $admin->last_name ?? '',
                'name'       => $admin->name ?? 'System Administrator',
                'login_code' => $normalizedCode,
            ]);

            Log::info('ADMIN LOGIN SUCCESS', [
                'user_id' => $admin->id,
                'role'    => $admin->role,
            ]);

            /*
            |--------------------------------------------------------------------------
            | OPTIONAL last_login UPDATE
            |--------------------------------------------------------------------------
            */

            try {

                if (
                    \Illuminate\Support\Facades\Schema::hasColumn(
                        'users',
                        'last_login'
                    )
                ) {

                    DB::table('users')
                        ->where('id', $admin->id)
                        ->update([
                            'last_login' => now(),
                            'updated_at' => now(),
                        ]);
                }

            } catch (\Throwable $e) {

                Log::warning(
                    'Admin last_login update failed.',
                    [
                        'error' => $e->getMessage(),
                    ]
                );
            }

            /*
            |--------------------------------------------------------------------------
            | ADMIN REDIRECT
            |--------------------------------------------------------------------------
            */

            if (Route::has('admin.dashboard')) {

                return redirect()
                    ->route('admin.dashboard');
            }

            return redirect('/admin/dashboard');
        }


        /*
        |--------------------------------------------------------------------------
        | STEP 2
        | CHECK VOTER DIRECTLY IN voters TABLE
        |
        | IMPORTANT:
        | We DO NOT require a matching users record anymore.
        |
        | This fixes voter codes such as:
        |
        | 7T9-ELQF
        |
        |--------------------------------------------------------------------------
        */

        $voter = DB::table('voters')
            ->whereRaw(
                'UPPER(TRIM(code)) = ?',
                [$normalizedCode]
            )
            ->first();

        if ($voter) {

            /*
            |--------------------------------------------------------------------------
            | OPTIONAL USER LOOKUP
            |
            | We look for the user account if it exists,
            | but it is NOT required for voter login.
            |--------------------------------------------------------------------------
            */

            $user = null;

            try {

                if (
                    \Illuminate\Support\Facades\Schema::hasColumn(
                        'users',
                        'student_id'
                    )
                ) {

                    $user = DB::table('users')
                        ->where(
                            'student_id',
                            $voter->student_id
                        )
                        ->first();
                }

            } catch (\Throwable $e) {

                Log::warning(
                    'Optional voter users lookup failed.',
                    [
                        'student_id' => $voter->student_id ?? null,
                        'error'      => $e->getMessage(),
                    ]
                );
            }


            /*
            |--------------------------------------------------------------------------
            | VOTER SESSION
            |--------------------------------------------------------------------------
            */

            $request->session()->invalidate();

            $request->session()->regenerate();

            $request->session()->put([
                'user_id'    => $user->id ?? null,
                'voter_id'   => $voter->voter_id ?? null,
                'role'       => 'voter',
                'student_id' => $voter->student_id ?? null,
                'first_name' => $user->first_name ?? '',
                'last_name'  => $user->last_name ?? '',
                'name'       => trim(
                    ($user->first_name ?? '') . ' ' .
                    ($user->last_name ?? '')
                ),
                'voter_code' => $normalizedCode,
                'login_code' => $normalizedCode,
            ]);


            /*
            |--------------------------------------------------------------------------
            | LOG SUCCESS
            |--------------------------------------------------------------------------
            */

            Log::info('VOTER LOGIN SUCCESS', [
                'voter_id'   => $voter->voter_id ?? null,
                'student_id' => $voter->student_id ?? null,
                'code'       => $normalizedCode,
                'user_id'    => $user->id ?? null,
                'role'       => 'voter',
            ]);


            /*
            |--------------------------------------------------------------------------
            | OPTIONAL last_login UPDATE
            |--------------------------------------------------------------------------
            */

            if ($user) {

                try {

                    if (
                        \Illuminate\Support\Facades\Schema::hasColumn(
                            'users',
                            'last_login'
                        )
                    ) {

                        DB::table('users')
                            ->where('id', $user->id)
                            ->update([
                                'last_login' => now(),
                                'updated_at' => now(),
                            ]);
                    }

                } catch (\Throwable $e) {

                    Log::warning(
                        'Voter last_login update failed.',
                        [
                            'error' => $e->getMessage(),
                        ]
                    );
                }
            }


            /*
            |--------------------------------------------------------------------------
            | VOTER REDIRECT
            |--------------------------------------------------------------------------
            */

            if (Route::has('voter.voting')) {

                return redirect()
                    ->route('voter.voting');
            }

            return redirect('/voter/voting');
        }


        /*
        |--------------------------------------------------------------------------
        | NO ADMIN AND NO VOTER FOUND
        |--------------------------------------------------------------------------
        */

        Log::warning('LOGIN FAILED - CODE NOT FOUND', [
            'code' => $normalizedCode,
        ]);

        return back()
            ->withInput()
            ->withErrors([
                'code' => 'Invalid voter or administrator code.',
            ]);
    }


    /**
     * Logout.
     */
    public function logout(Request $request)
    {
        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
