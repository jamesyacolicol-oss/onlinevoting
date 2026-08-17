<?php

namespace App\Http\Controllers\Admin;

use App\Models\Candidate;
use App\Models\Election;
use App\Models\Position;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CandidateController extends Controller
{
    /**
     * Display the candidates management page.
     */
    public function index(Request $request)
    {
        $guard = $this->authorizeAdmin();
        if ($guard) {
            return $guard;
        }

        $data = $this->candidatesIndexData($request);

        return view('admin.candidates', $data);
    }

    /**
     * Show the edit form for a candidate.
     */
    public function edit(Request $request, $id)
    {
        $guard = $this->authorizeAdmin();
        if ($guard) {
            return $guard;
        }

        $candidate = Candidate::find((int) $id);

        if (! $candidate) {
            return redirect()
                ->route('admin.candidates.index', ['election_id' => $request->query('election_id')])
                ->with('message', 'The candidate could not be found.')
                ->with('message_type', 'error');
        }

        $data = $this->candidatesIndexData($request);
        $data['editing_candidate'] = $candidate;

        return view('admin.candidates', $data);
    }

    /**
     * Update the specified candidate.
     */
    public function update(Request $request, $id)
    {
        $guard = $this->authorizeAdmin();
        if ($guard) {
            return $guard;
        }

        $request->validate([
            'election_id'    => 'required|integer',
            'position_id'    => 'required|integer',
            'student_id'     => 'required|string',
            'candidate_name' => 'required|string',
            'party_list'     => 'nullable|string',
        ], [
            'election_id.required'    => 'Please complete all required fields.',
            'position_id.required'    => 'Please complete all required fields.',
            'student_id.required'     => 'Please complete all required fields.',
            'candidate_name.required' => 'Please complete all required fields.',
        ]);

        $candidate = Candidate::find((int) $id);

        if (! $candidate) {
            return back()
                ->with('message', 'The candidate could not be found.')
                ->with('message_type', 'error');
        }

        $electionId = (int) $request->input('election_id');
        $studentId  = trim($request->input('student_id'));

        $duplicate = Candidate::where('student_id', $studentId)
            ->where('election_id', $electionId)
            ->where('candidate_id', '!=', (int) $id)
            ->exists();

        if ($duplicate) {
            return back()
                ->with('message', 'This student is already registered as a candidate for this election.')
                ->with('message_type', 'error');
        }

        $candidate->update([
            'election_id'    => $electionId,
            'position_id'    => (int) $request->input('position_id'),
            'student_id'     => $studentId,
            'candidate_name' => trim($request->input('candidate_name')),
            'party_list'     => $request->filled('party_list')
                ? trim($request->input('party_list'))
                : $candidate->party_list,
        ]);

        return redirect()
            ->route('admin.candidates.index', ['election_id' => $electionId])
            ->with('message', 'Candidate successfully updated.')
            ->with('message_type', 'success');
    }

    /**
     * Set the active voting choice.
     */
    public function setActiveChoice(Request $request)
    {
        $guard = $this->authorizeAdmin();
        if ($guard) {
            return $guard;
        }

        $electionId  = (int) $request->input('active_election_id', 0);
        $positionId  = (int) $request->input('active_position_id', 0);
        $candidateId = (int) $request->input('active_candidate_id', 0);

        if ($electionId <= 0 || $positionId <= 0 || $candidateId <= 0) {
            return back()->with('message', 'Please complete all fields to set the active voting choice.')
                         ->with('message_type', 'error');
        }

        $check = Candidate::where('candidate_id', $candidateId)
            ->where('election_id', $electionId)
            ->where('position_id', $positionId)
            ->exists();

        if (! $check) {
            return back()->with('message', 'The selected candidate does not belong to that election and position.')
                         ->with('message_type', 'error');
        }

        Setting::updateOrCreate(
            ['setting_name' => 'active_voting_choice'],
            ['setting_value' => $electionId . ':' . $positionId . ':' . $candidateId]
        );

        return back()->with('message', 'Active voting choice has been set.')
                     ->with('message_type', 'success');
    }

    /**
     * Store a newly created candidate.
     */
    public function store(Request $request)
    {
        $guard = $this->authorizeAdmin();
        if ($guard) {
            return $guard;
        }

        $request->validate([
            'election_id'    => 'required|integer',
            'position_id'    => 'required|integer',
            'student_id'     => 'required|string',
            'candidate_name' => 'required|string',
            'party_list'     => 'nullable|string',
        ], [
            'election_id.required'    => 'Please complete all required fields.',
            'position_id.required'    => 'Please complete all required fields.',
            'student_id.required'     => 'Please complete all required fields.',
            'candidate_name.required' => 'Please complete all required fields.',
        ]);

        $electionId = (int) $request->input('election_id');
        $studentId  = trim($request->input('student_id'));

        $duplicate = Candidate::where('student_id', $studentId)
            ->where('election_id', $electionId)
            ->exists();

        if ($duplicate) {
            return back()->with('message', 'This student is already registered as a candidate for this election.')
                         ->with('message_type', 'error');
        }

        Candidate::create([
            'election_id'    => $electionId,
            'position_id'    => (int) $request->input('position_id'),
            'student_id'     => $studentId,
            'candidate_name' => trim($request->input('candidate_name')),
            'party_list'     => trim($request->input('party_list', '')),
            'status'         => 'active',
        ]);

        return back()->with('message', 'Candidate successfully added.')
                     ->with('message_type', 'success');
    }

    /**
     * Remove the specified candidate.
     */
    public function destroy(Request $request, $id)
    {
        $guard = $this->authorizeAdmin();
        if ($guard) {
            return $guard;
        }

        $candidate = Candidate::find((int) $id);

        if ($candidate) {
            $candidate->delete();
            return back()->with('message', 'Candidate successfully deleted.')
                         ->with('message_type', 'success');
        }

        return back()->with('message', 'Failed to delete candidate.')
                     ->with('message_type', 'error');
    }

    /**
     * Build the shared data required by the candidates management page.
     */
    private function candidatesIndexData(Request $request): array
    {
        $elections = Election::orderBy('election_id')->get();
        $positions = Position::orderBy('position_order')->get();

        $filterElection = (int) $request->query('election_id', 0);

        $hasVotesTable    = DB::getSchemaBuilder()->hasTable('votes');
        $hasSettingsTable = DB::getSchemaBuilder()->hasTable('settings');

        // Active voting choice from settings
        $activeChoiceValue  = $hasSettingsTable ? Setting::value('active_voting_choice', '') : '';
        $parts = $activeChoiceValue !== '' ? explode(':', $activeChoiceValue) : [];
        $activeElectionId  = isset($parts[0]) ? (int) $parts[0] : 0;
        $activePositionId  = isset($parts[1]) ? (int) $parts[1] : 0;
        $activeCandidateId = isset($parts[2]) ? (int) $parts[2] : 0;

        $candidatesQuery = Candidate::with(['election', 'position']);

        if ($hasVotesTable) {
            $candidatesQuery->withCount('votes as vote_count');
        }

        if ($filterElection > 0) {
            $candidatesQuery->where('election_id', $filterElection);
        }

        $candidates = $candidatesQuery
            ->orderBy('election_id')
            ->orderBy('position_id')
            ->orderBy('candidate_name')
            ->get();

        // Attach vote_count = 0 if the votes table is not present
        if (! $hasVotesTable) {
            $candidates->each(function (Candidate $candidate) {
                $candidate->setAttribute('vote_count', 0);
            });
        }

        $electionTotalVotes = 0;
        if ($filterElection > 0 && $hasVotesTable) {
            $electionTotalVotes = (int) DB::table('votes')
                ->where('election_id', $filterElection)
                ->count();
        }

        // Per-election total votes map (so the view does not re-query the DB)
        $electionTotals = [];
        if ($hasVotesTable) {
            $totals = DB::table('votes')
                ->select('election_id', DB::raw('COUNT(*) AS total'))
                ->groupBy('election_id')
                ->get();

            foreach ($totals as $t) {
                $electionTotals[(int) $t->election_id] = (int) $t->total;
            }
        }

        return [
            'first_name'           => session('first_name', ''),
            'last_name'            => session('last_name', ''),
            'elections'            => $elections,
            'positions'            => $positions,
            'candidates'           => $candidates,
            'filter_election'      => $filterElection,
            'election_total_votes' => $electionTotalVotes,
            'election_totals'      => $electionTotals,
            'active_election_id'   => $activeElectionId,
            'active_position_id'   => $activePositionId,
            'active_candidate_id'  => $activeCandidateId,
            'editing_candidate'    => null,
            'message'              => session('message', ''),
            'message_type'         => session('message_type', ''),
        ];
    }
}
