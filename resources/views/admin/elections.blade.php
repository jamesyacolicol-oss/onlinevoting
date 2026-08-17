@extends('layouts.admin')

@section('title', 'Elections Management')

@section('content')

    <div class="page-header">
        <div>
            <h1>Elections Management</h1>
            <p class="welcome">Create and manage school elections with voting schedules and candidates.</p>
        </div>
    </div>

    @if (!empty($message))
        <div class="alert {{ $message_type === 'error' ? 'alert-error' : 'alert-success' }}">
            <i class="fas fa-{{ $message_type === 'error' ? 'times-circle' : 'check-circle' }}"></i>
            {{ e($message) }}
        </div>
    @endif

    <!-- ADD ELECTION -->
    <div class="admin-card">
        <h3><i class="fas fa-plus-circle"></i> Add New Election</h3>

        @if ($errors->any())
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i>
                {{ $errors->first() }}
            </div>
        @endif

<form method="POST" action="{{ route('admin.elections.store') }}">
            @csrf
            <div class="form-grid">
                <div class="form-group">
                    <label>Election Name <span class="required">*</span></label>
                    <input type="text" name="election_name" class="form-control" placeholder="e.g. SSG Election" required>
                </div>
                <div class="form-group">
                    <label>School Year <span class="required">*</span></label>
                    <input type="text" name="school_year" class="form-control" value="2026-2027" required>
                </div>
            </div>
            <button type="submit" class="btn btn-add">
                <i class="fas fa-plus"></i> Add Election
            </button>
        </form>
    </div>

    <!-- ELECTION CONTAINERS -->
    <h3 class="election-section-title"><i class="fas fa-landmark"></i> Elections</h3>

    @forelse ($elections as $row)
        @php
            $eid = (int) $row->election_id;
            $isActive = $active_election_id === $eid;
            $candMap = $candidates_by_election[$eid] ?? [];
        @endphp
        <div class="admin-card election-container election-orbit-border {{ $isActive ? 'election-active' : '' }}">
            <div class="election-header">
                <div class="election-title-wrap">
                    <span class="election-badge-icon">
                        <i class="fas {{ $isActive ? 'fa-door-open' : 'fa-vote-yea' }}"></i>
                    </span>
                    <div>
                        <h3 class="election-name">{{ e($row->election_name) }}</h3>
                        <p class="welcome election-meta">
                            School Year: <strong>{{ e($row->school_year) }}</strong>
                            &nbsp;&middot;&nbsp;
                            Voting:
                            <strong class="text-green">{{ $row->start_at ? $row->start_at->format('M d, Y h:i A') : 'Not set' }}</strong>
                            &rarr;
                            <strong class="text-yellow">{{ $row->end_at ? $row->end_at->format('M d, Y h:i A') : 'Not set' }}</strong>
                        </p>
                    </div>
                </div>
                <div class="election-actions">
                    <span class="badge badge-{{ $row->status === 'active' ? 'green' : ($row->status === 'upcoming' ? 'yellow' : 'red') }}">
                        {{ ucfirst($row->status) }}
                    </span>

                    @if (!$isActive)
                        <form method="POST" action="{{ route('admin.elections.setActive') }}">
                            @csrf
                            <input type="hidden" name="election_id" value="{{ $eid }}">
                            <button type="submit" class="btn btn-sm btn-activate" title="Set as active election">
                                <i class="fas fa-check"></i> Set Active
                            </button>
                        </form>
                    @else
                        <span class="badge badge-green"><i class="fas fa-check-circle"></i> Active Now</span>
                    @endif

                    <form method="POST" action="{{ route('admin.elections.destroy', $eid) }}" onsubmit="return confirm('Are you sure you want to delete this election?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-delete">
                            <i class="fas fa-trash"></i> Delete
                        </button>
                    </form>
                </div>
            </div>

            <!-- Positions & Candidates -->
            <div class="election-positions">
                @if ($positions && $positions->count() > 0)
                    <div class="positions-grid">
                        @foreach ($positions as $position)
                            @php
                                $pid = (int) $position->position_id;
                                $cands = $candMap[$pid] ?? [];
                            @endphp
                            <div class="position-card">
                                <div class="position-card-head">
                                    <i class="fas fa-user-tie"></i>
                                    {{ e($position->position_name) }}
                                    <span class="position-count">{{ count($cands) }}</span>
                                </div>
                                <div class="position-candidates">
                                    @forelse ($cands as $candidate)
                                        <div class="candidate-row">
                                            <div class="candidate-avatar">
                                                {{ strtoupper(substr($candidate->candidate_name, 0, 1)) }}
                                            </div>
                                            <span class="candidate-name">{{ e($candidate->candidate_name) }}</span>
                                        </div>
                                    @empty
                                        <span class="no-candidate"><i class="fas fa-user-slash"></i> No candidates</span>
                                    @endforelse
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="empty">No positions available yet.</p>
                @endif
            </div>
        </div>
    @empty
        <div class="admin-card">
            <p class="empty">No elections found. Create one above.</p>
        </div>
    @endforelse

@endsection
