<!-- ADMIN-DASHBOARD-AUTO-FIX-START -->
@php
    /*
    |--------------------------------------------------------------------------
    | ADMIN USER
    |--------------------------------------------------------------------------
    | The admin is already authenticated when this page is reached.
    */

    $adminUser = auth()->user();

    /*
    |--------------------------------------------------------------------------
    | ADMIN NAME
    |--------------------------------------------------------------------------
    */

    $first_name = $adminUser?->first_name
        ?? '';

    $last_name = $adminUser?->last_name
        ?? '';

    $full_name = trim($first_name . ' ' . $last_name);

    if ($full_name === '') {
        $full_name = $adminUser?->name ?? 'Administrator';
    }

    /*
    |--------------------------------------------------------------------------
    | DATABASE STATISTICS
    |--------------------------------------------------------------------------
    | Use DB directly so the dashboard does not depend on controller
    | variables being passed into the view.
    */

    try {
        $total_elections = \Illuminate\Support\Facades\DB::table('elections')->count();
    } catch (\Throwable $e) {
        $total_elections = 0;
    }

    try {
        $total_voters = \Illuminate\Support\Facades\DB::table('voters')->count();
    } catch (\Throwable $e) {
        $total_voters = 0;
    }

    try {
        $total_candidates = \Illuminate\Support\Facades\DB::table('candidates')->count();
    } catch (\Throwable $e) {
        $total_candidates = 0;
    }

    try {
        $total_votes = \Illuminate\Support\Facades\DB::table('votes')->count();
    } catch (\Throwable $e) {
        $total_votes = 0;
    }

    /*
    |--------------------------------------------------------------------------
    | OPTIONAL COMMON VARIABLES
    |--------------------------------------------------------------------------
    */

    $active_elections = 0;

    try {
        $active_elections = \Illuminate\Support\Facades\DB::table('elections')
            ->where(function ($query) {
                $query->where('status', 'active')
                      ->orWhere('status', 'ongoing')
                      ->orWhere('status', 'live');
            })
            ->count();
    } catch (\Throwable $e) {
        $active_elections = 0;
    }

    /*
    |--------------------------------------------------------------------------
    | CURRENT ADMIN STATUS
    |--------------------------------------------------------------------------
    */

    $admin_status = $adminUser?->status ?? 'active';

@endphp
<!-- ADMIN-DASHBOARD-AUTO-FIX-END -->
@extends('layouts.admin')

@section('title', 'Admin Dashboard')

@section('content')

    <div class="page-header">
        <div>
            <h1>Admin Dashboard</h1>
            <p class="welcome">
                Welcome back,
                <strong>{{ e($first_name . ' ' . $last_name) }}</strong>
            </p>
        </div>
    </div>

    <div class="admin-stats">

        <div class="card stat-card dashboard-stat-card">
            <div class="stat-icon"><i class="fas fa-square-poll-vertical"></i></div>
            <div class="stat-value">{{ $total_elections }}</div>
            <div class="stat-label">Elections</div>
        </div>

        <div class="card stat-card dashboard-stat-card">
            <div class="stat-icon"><i class="fas fa-users"></i></div>
            <div class="stat-value">{{ $total_voters }}</div>
            <div class="stat-label">Voters</div>
        </div>

        <div class="card stat-card dashboard-stat-card">
            <div class="stat-icon"><i class="fas fa-user-tie"></i></div>
            <div class="stat-value">{{ $total_candidates }}</div>
            <div class="stat-label">Candidates</div>
        </div>

        <div class="card stat-card dashboard-stat-card">
            <div class="stat-icon"><i class="fas fa-check-circle"></i></div>
            <div class="stat-value">{{ $total_votes }}</div>
            <div class="stat-label">Votes Cast</div>
        </div>

    </div>

    <div class="admin-card">
        <h3><i class="fas fa-bolt"></i> Quick Actions</h3>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.elections.index') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> New Election
            </a>
            <a href="{{ route('admin.candidates.index') }}" class="btn btn-yellow">
                <i class="fas fa-user-plus"></i> Add Candidate
            </a>
            <a href="{{ route('admin.voters.index') }}" class="btn btn-dark">
                <i class="fas fa-user-pen"></i> Manage Voters
            </a>
        </div>
    </div>

    <!-- VOTES PER ELECTION BAR CHART -->
    <div class="admin-card">
        <h3><i class="fas fa-chart-bar"></i> Votes per Election</h3>
        <p class="welcome" style="margin-bottom: 15px;">Bar chart showing votes cast per election.</p>
        @if (!empty($dash_labels))
            <canvas id="dashChart" style="max-height: 320px;"></canvas>
        @else
            <p class="empty">No vote data available yet.</p>
        @endif
    </div>

@endsection

@section('scripts')
    @if (!empty($dash_labels))
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <script>
    document.addEventListener("DOMContentLoaded", function () {
        var ctx = document.getElementById("dashChart");
        if (!ctx) return;

        var labels = @json($dash_labels);
        var data = @json($dash_data);

        new Chart(ctx, {
            type: "bar",
            data: {
                labels: labels,
                datasets: [{
                    label: "Votes Cast",
                    data: data,
                    backgroundColor: [
                        "rgba(0, 168, 79, 0.75)",
                        "rgba(217, 156, 0, 0.75)",
                        "rgba(31, 191, 138, 0.75)",
                        "rgba(122, 147, 54, 0.75)"
                    ],
                    borderColor: [
                        "#00a84f",
                        "#d99c00",
                        "#1fbf8a",
                        "#7a9336"
                    ],
                    borderWidth: 2,
                    borderRadius: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: function (context) {
                                return " " + context.parsed.y + " vote(s)";
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { precision: 0 }
                    }
                }
            }
        });
    });
    </script>
    @endif
@endsection

