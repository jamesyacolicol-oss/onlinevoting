@extends('layouts.voter')

@section('title', 'My Profile')

@section('content')

    <div class="page-header">
        <div>
            <h1>My Profile</h1>
            <p class="welcome">View your voter account details.</p>
        </div>
    </div>

    <div class="admin-card">
        <div class="profile-head" style="display: flex; align-items: center; gap: 18px; flex-wrap: wrap;">
            <div class="candidate-avatar"
                 style="width: 72px; height: 72px; font-size: 2rem; flex-shrink: 0;">
                {{ strtoupper(substr(e($full_name ?: ($first_name . ' ' . $last_name)), 0, 1)) }}
            </div>
            <div style="flex: 1; min-width: 200px;">
                <h2 style="margin: 0;">{{ e($full_name ?: 'Student Voter') }}</h2>
                <p class="welcome" style="margin: 4px 0 0;">
                    <i class="fas fa-id-card"></i> Student ID: <strong>{{ e($student_id) }}</strong>
                </p>
            </div>
            @if ($has_voted)
                <span class="badge badge-green"><i class="fas fa-check-circle"></i> Voted</span>
            @else
                <span class="badge" style="background: rgba(217, 156, 0, 0.15); color: var(--yellow);">
                    <i class="fas fa-clock"></i> {{ ucfirst(e($status ?: 'pending')) }}
                </span>
            @endif
        </div>
    </div>

    <div class="admin-card">
        <h3><i class="fas fa-address-card"></i> Account Information</h3>

        <div class="admin-table">
            <table>
                <tbody>
<tr>
                        <th style="width: 220px;">Student ID</th>
                        <td><strong>{{ e($student_id) }}</strong></td>
                    </tr>
                    <tr>
                        <th>Department</th>
                        <td>{{ e($department) }}</td>
                    </tr>
                    <tr>
                        <th>Voter Code</th>
                        <td>{{ e($code ?: 'N/A') }}</td>
                    </tr>
                    <tr>
                        <th>Voting Status</th>
                        <td>
                            @if ($has_voted)
                                <span class="badge badge-green"><i class="fas fa-check-circle"></i> Voted</span>
                            @else
                                <span class="badge" style="background: rgba(217, 156, 0, 0.15); color: var(--yellow);">
                                    <i class="fas fa-clock"></i> {{ ucfirst(e($status ?: 'pending')) }}
                                </span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>Last Login</th>
                        <td>
                            @if (!empty($last_login))
                                {{ e(date('M d, Y h:i A', strtotime($last_login))) }}
                            @else
                                Never
                            @endif
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <div class="admin-card">
        <div class="flex" style="gap: 10px; flex-wrap: wrap;">
            @if ($has_voted)
                <a href="{{ route('voter.result') }}" class="btn btn-add">
                    <i class="fas fa-chart-pie"></i> View Results
                </a>
            @else
                <a href="{{ route('voter.voting') }}" class="btn btn-add">
                    <i class="fas fa-vote-yea"></i> Go to Voting
                </a>
            @endif
        </div>
    </div>

@endsection
