@extends('layouts.admin')

@section('title', 'Candidates Management')

@section('content')

    <div class="page-header">
        <div>
            <h1>Candidates Management</h1>
            <p class="welcome">Manage candidates for each election position.</p>
        </div>
    </div>

    @if (!empty($message))
        <div class="alert {{ $message_type === 'error' ? 'alert-error' : 'alert-success' }}">
            <i class="fas fa-{{ $message_type === 'error' ? 'times-circle' : 'check-circle' }}"></i>
            {{ e($message) }}
        </div>
    @endif

<!-- ADD / EDIT CANDIDATE -->
    <div class="admin-card">
        @if (!empty($editing_candidate))
            <h3><i class="fas fa-pen"></i> Edit Candidate</h3>
        @else
            <h3><i class="fas fa-plus-circle"></i> Add New Candidate</h3>
        @endif

        @if ($errors->any())
            <div class="alert alert-error" style="margin-bottom: 16px;">
                <i class="fas fa-exclamation-circle"></i>
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form method="POST"
              action="{{ !empty($editing_candidate) ? route('admin.candidates.update', $editing_candidate->candidate_id) : route('admin.candidates.store') }}"
              id="candidateForm">
            @csrf
            @if (!empty($editing_candidate))
                @method('PUT')
            @endif
            <div class="form-grid">
                <div class="form-group">
                    <label>Election <span class="required">*</span></label>
                    <select name="election_id" class="form-control" required>
                        <option value="">-- Select Election --</option>
                        @foreach ($elections as $election)
                            <option value="{{ $election->election_id }}"
                                {{ (string) old('election_id', $editing_candidate->election_id ?? '') === (string) $election->election_id ? 'selected' : '' }}>
                                {{ e($election->election_name) }} -
                                {{ e($election->school_year) }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label>Position Applying For (Select one) <span class="required">*</span></label>
                    <select name="position_id" class="form-control" required>
                        <option value="">-- Select Position --</option>
                        @foreach ($positions as $pos)
                            <option value="{{ $pos->position_id }}"
                                {{ (string) old('position_id', $editing_candidate->position_id ?? '') === (string) $pos->position_id ? 'selected' : '' }}>
                                {{ e($pos->position_name) }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label>Student ID <span class="required">*</span></label>
                    <input type="text" name="student_id" class="form-control" placeholder="e.g. 2026-0001"
                           value="{{ old('student_id', $editing_candidate->student_id ?? '') }}" required>
                </div>
                <div class="form-group">
                    <label>Candidate Name <span class="required">*</span></label>
                    <input type="text" name="candidate_name" class="form-control" placeholder="e.g. Juan Dela Cruz"
                           value="{{ old('candidate_name', $editing_candidate->candidate_name ?? '') }}" required>
                </div>
                <div class="form-group">
                    <label>Party List <span style="color: var(--gray); font-weight: 400;">(optional)</span></label>
                    <input type="text" name="party_list" class="form-control" placeholder="e.g. CONNECT PARTYLIST"
                           value="{{ old('party_list', $editing_candidate->party_list ?? '') }}">
                </div>
            </div>
            <div class="flex" style="gap: 10px; flex-wrap: wrap;">
                @if (!empty($editing_candidate))
                    <button type="submit" class="btn btn-add">
                        <i class="fas fa-save"></i> Update Candidate
                    </button>
                    <a href="{{ route('admin.candidates.index', ['election_id' => $filter_election > 0 ? $filter_election : null]) }}" class="btn btn-reset">
                        <i class="fas fa-times"></i> Cancel
                    </a>
                @else
                    <button type="submit" class="btn btn-add">
                        <i class="fas fa-plus"></i> Add Candidate
                    </button>
                @endif
            </div>
        </form>
    </div>

    <!-- CANDIDATE LIST -->
    <div class="admin-card">
        <h3><i class="fas fa-list"></i> Candidate List</h3>

        <!-- FILTER BY ELECTION -->
        <form method="GET" action="{{ route('admin.candidates.index') }}" class="search-form flex" style="margin-bottom: 15px;">
            <select name="election_id" class="form-control" onchange="this.form.submit()">
                <option value="">-- All Elections --</option>
                @foreach ($elections as $election)
                    <option value="{{ $election->election_id }}" {{ $filter_election === (int) $election->election_id ? 'selected' : '' }}>
                        {{ e($election->election_name) }} -
                        {{ e($election->school_year) }}
                    </option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-search">
                <i class="fas fa-filter"></i> Filter
            </button>
            @if ($filter_election > 0)
                <a href="{{ route('admin.candidates.index') }}" class="btn btn-reset">
                    <i class="fas fa-rotate-left"></i> Reset
                </a>
            @endif
        </form>

        <div class="admin-table">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Election</th>
                        <th>Student ID</th>
                        <th>Candidate</th>
                        <th>Position</th>
                        <th>Votes</th>
                        <th>Vote Percentage</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($candidates as $row)
                        @php
                            $totalForCalc = $filter_election > 0 ? $election_total_votes : ($election_totals[$row->election_id] ?? 0);
                            $pct = $totalForCalc > 0 ? round(($row->vote_count / $totalForCalc) * 100, 1) : 0;
                        @endphp
                        <tr>
                            <td>{{ $row->candidate_id }}</td>
                            <td>
                                {{ e($row->election->election_name) }}
                                <br>
                                <small>{{ e($row->election->school_year) }}</small>
                            </td>
                            <td>{{ e($row->student_id) }}</td>
                            <td><strong>{{ e($row->candidate_name) }}</strong></td>
                            <td>{{ e($row->position->position_name) }}</td>
                            <td><span class="badge badge-green">{{ (int) $row->vote_count }}</span></td>
                            <td style="min-width: 200px;">
                                <div class="vote-pct">
                                    <div class="progress" style="flex: 1;">
                                        <div class="progress-bar" style="width: {{ $pct }}%;"></div>
                                    </div>
                                    <span class="vote-pct-label">{{ $pct }}%</span>
                                </div>
                            </td>
                            <td>
                                <div class="actions" style="flex-wrap: nowrap;">
                                    <a href="{{ route('admin.candidates.edit', ['candidate' => $row->candidate_id, 'election_id' => $filter_election > 0 ? $filter_election : null]) }}"
                                       class="btn btn-sm btn-edit">
                                        <i class="fas fa-pen"></i> Edit
                                    </a>
                                    <form method="POST" action="{{ route('admin.candidates.destroy', $row->candidate_id) }}"
                                          onsubmit="return confirm('Are you sure you want to delete this candidate?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-delete">
                                            <i class="fas fa-trash"></i> Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="empty">No candidates found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

@endsection

@section('scripts')
    @if (!empty($message) && $message_type === 'success')
    <!-- SUCCESS MODAL -->
    <div class="modal-overlay" id="successModal">
        <div class="modal-box">
            <div class="modal-icon modal-icon-success">
                <i class="fas fa-check-circle"></i>
            </div>
            <h2 class="modal-title">Success!</h2>
            <p class="modal-text">{{ e($message) }}</p>
            <button type="button" class="btn btn-add" onclick="closeModal()">
                <i class="fas fa-check"></i> OK
            </button>
        </div>
    </div>

    <style>
    .modal-overlay {
        position: fixed;
        top: 0; left: 0; right: 0; bottom: 0;
        background: rgba(0, 0, 0, 0.6);
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 9999;
    }
    .modal-box {
        background: #1e2330;
        border: 1px solid #2c3345;
        border-radius: 12px;
        padding: 30px 35px;
        width: 90%;
        max-width: 380px;
        text-align: center;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.5);
    }
    .modal-icon-success {
        width: 70px;
        height: 70px;
        margin: 0 auto 15px;
        border-radius: 50%;
        background: rgba(40, 167, 69, 0.15);
        color: #2ecc71;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 34px;
    }
    .modal-title {
        color: #fdfbf5;
        margin: 0 0 8px;
        font-size: 22px;
    }
    .modal-text {
        color: #b8c0d0;
        margin: 0 0 20px;
        font-size: 15px;
    }
    </style>

    <script>
    function closeModal() {
        var modal = document.getElementById("successModal");
        if (modal) {
            modal.style.display = "none";
            // Auto refresh to show the newly added candidate
            window.location.href = "{{ route('admin.candidates.index') }}";
        }
    }
    // Close modal when clicking outside
    document.addEventListener("DOMContentLoaded", function () {
        var modal = document.getElementById("successModal");
        if (modal) {
            modal.addEventListener("click", function (e) {
                if (e.target === modal) {
                    closeModal();
                }
            });
            // Auto-refresh after 1.5 seconds even without clicking OK
            setTimeout(function () {
                closeModal();
            }, 1500);
        }
    });
    </script>
    @endif
@endsection
