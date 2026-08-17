<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;

class PositionController extends Controller
{
    /**
     * Display the positions management page.
     */
    public function index()
    {
        $guard = $this->authorizeAdmin();
        if ($guard) {
            return $guard;
        }

        $positions = \App\Models\Position::orderBy('position_order')->get();

        return view('admin.positions', [
            'first_name'   => session('first_name', ''),
            'last_name'    => session('last_name', ''),
            'positions'    => $positions,
            'message'      => session('message', ''),
            'message_type' => session('message_type', ''),
        ]);
    }

    /**
     * Store a newly created position.
     */
    public function store(Request $request)
    {
        $guard = $this->authorizeAdmin();
        if ($guard) {
            return $guard;
        }

        $request->validate([
            'position_name'  => 'required|string',
            'max_votes'      => 'required|integer|min:1',
            'position_order' => 'required|integer|min:1',
        ], [
            'position_name.required'  => 'Please complete all fields correctly.',
            'max_votes.required'      => 'Please complete all fields correctly.',
            'position_order.required' => 'Please complete all fields correctly.',
        ]);

        \App\Models\Position::create([
            'position_name'  => trim($request->input('position_name')),
            'max_votes'      => (int) $request->input('max_votes'),
            'position_order' => (int) $request->input('position_order'),
        ]);

        return back()->with('message', 'Position successfully added.')
                     ->with('message_type', 'success');
    }

    /**
     * Remove the specified position.
     */
    public function destroy(Request $request, $id)
    {
        $guard = $this->authorizeAdmin();
        if ($guard) {
            return $guard;
        }

        $position = \App\Models\Position::find((int) $id);

        if ($position) {
            $position->delete();
            return back()->with('message', 'Position successfully deleted.')
                         ->with('message_type', 'success');
        }

        return back()->with('message', 'Failed to delete position.')
                     ->with('message_type', 'error');
    }
}
