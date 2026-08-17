<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller as BaseController;

abstract class Controller extends BaseController
{
    /**
     * Enforce that the current session belongs to an admin.
     * Uses the same session keys produced by LoginController
     * (user_id, role, first_name, last_name).
     *
     * @return \Illuminate\Http\RedirectResponse|void
     */
    protected function authorizeAdmin()
    {
        if (! session()->has('user_id') || session('role') !== 'admin') {
            return redirect()->route('login')->withErrors('Please login as an admin.');
        }
    }
}
