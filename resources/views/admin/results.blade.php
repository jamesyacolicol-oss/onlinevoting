@extends('layouts.admin')

@section('title', 'Election Results')

@section('content')

@php

    /*
    |--------------------------------------------------------------------------
    | PHILIPPINE TIME
    |--------------------------------------------------------------------------
    */

    $timezone = 'Asia/Manila';

    $now = \Carbon\Carbon::now($timezone);


    /*
    |--------------------------------------------------------------------------
    | FIND THE CURRENT SHARED ELECTION SCHEDULE
    |--------------------------------------------------------------------------
    |
    | We intentionally do NOT depend only on the "active" status.
    |
    | The schedule itself determines:
    |
    | BEFORE START
    | LIVE
    | ENDED
    |
    */

    $controlElection = collect($elections)
        ->filter(function ($election) {

            return
                !empty($election->start_at)
                ||
                !empty($election->end_at);

        })
        ->sortByDesc(function ($election) {

            return $election->start_at ?? '0000-00-00 00:00:00';

        })
        ->first();


    $controlStart = null;
    $controlEnd = null;


    if ($controlElection) {

        try {

            if (!empty($controlElection->start_at)) {

                $controlStart = \Carbon\Carbon::parse(
                    $controlElection->start_at,
                    $timezone
                )->setTimezone($timezone);

            }

            if (!empty($controlElection->end_at)) {

                $controlEnd = \Carbon\Carbon::parse(
                    $controlElection->end_at,
                    $timezone
                )->setTimezone($timezone);

            }

        } catch (\Throwable $e) {

            $controlStart = null;
            $controlEnd = null;

        }

    }


    /*
    |--------------------------------------------------------------------------
    | DEFAULT SCHEDULE
    |--------------------------------------------------------------------------
    */

    if (!$controlStart) {

        $controlStart = $now->copy()->addMinute();

    }


    if (!$controlEnd) {

        $controlEnd = $controlStart->copy()->addHours(2);

    }


    /*
    |--------------------------------------------------------------------------
    | SERVER-SIDE STATE
    |--------------------------------------------------------------------------
    */

    $isBeforeStart =
        $now->lt($controlStart);

    $isLive =
        $now->gte($controlStart)
        &&
        $now->lt($controlEnd);

    $isEnded =
        $now->gte($controlEnd);


    /*
    |--------------------------------------------------------------------------
    | ABSOLUTE UNIX TIMESTAMPS
    |--------------------------------------------------------------------------
    */

    $serverNowMs =
        $now->timestamp * 1000;

    $controlStartMs =
        $controlStart->timestamp * 1000;

    $controlEndMs =
        $controlEnd->timestamp * 1000;

@endphp


{{-- ========================================================= --}}
{{-- PAGE HEADER                                               --}}
{{-- ========================================================= --}}

<div class="page-header">

    <div>

        <h1>
            Election Results
        </h1>

        <p class="welcome">
            View vote tallies per election and position.
        </p>

    </div>

</div>


{{-- ========================================================= --}}
{{-- SESSION MESSAGE                                           --}}
{{-- ========================================================= --}}

@if (session('message'))

    <div class="alert {{
        session('message_type') === 'error'
            ? 'alert-error'
            : 'alert-success'
    }}">

        <i class="fas fa-{{
            session('message_type') === 'error'
                ? 'times-circle'
                : 'check-circle'
        }}"></i>

        {{ session('message') }}

    </div>

@endif


{{-- ========================================================= --}}
{{-- STATISTICS                                                --}}
{{-- ========================================================= --}}

<div class="admin-stats">

    <div class="card stat-card orbit-stat-card">

        <div class="stat-icon">
            <i class="fas fa-square-poll-vertical"></i>
        </div>

        <div class="stat-value">
            {{ $elections->count() }}
        </div>

        <div class="stat-label">
            Elections
        </div>

    </div>


    <div class="card stat-card orbit-stat-card">

        <div class="stat-icon">
            <i class="fas fa-check-circle"></i>
        </div>

        <div class="stat-value">
            {{ $total_votes }}
        </div>

        <div class="stat-label">
            Total Votes
        </div>

    </div>


    <div class="card stat-card orbit-stat-card">

        <div class="stat-icon">
            <i class="fas fa-user-tie"></i>
        </div>

        <div class="stat-value">
            {{ $total_candidates }}
        </div>

        <div class="stat-label">
            Candidates
        </div>

    </div>

</div>


{{-- ========================================================= --}}
{{-- SELECT ELECTION                                          --}}
{{-- ========================================================= --}}

<div class="admin-card">

    <h3>
        <i class="fas fa-filter"></i>
        Select Election
    </h3>


    <form
        method="GET"
        action="{{ route('admin.results') }}"
        class="search-form flex"
    >

        <select
            name="election_id"
            class="form-control"
        >

            <option
                value="all"
                {{ $selected_election === 'all' ? 'selected' : '' }}
            >
                -- All Elections --
            </option>


            @foreach ($elections as $election)

                <option
                    value="{{ $election->election_id }}"
                    {{
                        $selected_election === (int) $election->election_id
                            ? 'selected'
                            : ''
                    }}
                >

                    {{ $election->election_name }}
                    -
                    {{ $election->school_year }}

                </option>

            @endforeach

        </select>


        <button
            type="submit"
            class="btn btn-search"
        >

            <i class="fas fa-search"></i>

            View Results

        </button>

    </form>


    <div
        style="
            margin-top:16px;
            padding:14px 16px;
            border:1px solid var(--border-soft);
            border-left:4px solid var(--yellow);
            border-radius:10px;
            background:rgba(217,156,0,.08);
        "
    >

        <div
            class="welcome"
            style="margin:0;"
        >

            @if ($selected_election === 'all')

                <strong>
                    All Elections
                </strong>

                <br>

                Showing results for every election in the system.

            @elseif (
                is_numeric($selected_election)
                && (int) $selected_election > 0
                && !empty($election_info)
            )

                <strong>
                    {{ $election_info->election_name }}
                </strong>

                <br>

                <strong>
                    Start:
                </strong>

                {{
                    $election_info->start_at
                        ? \Carbon\Carbon::parse(
                            $election_info->start_at,
                            $timezone
                        )->setTimezone($timezone)->format('F j, Y h:i A')
                        : 'Not set'
                }}

                &nbsp;&nbsp;|&nbsp;&nbsp;

                <strong>
                    End:
                </strong>

                {{
                    $election_info->end_at
                        ? \Carbon\Carbon::parse(
                            $election_info->end_at,
                            $timezone
                        )->setTimezone($timezone)->format('F j, Y h:i A')
                        : 'Not set'
                }}

            @else

                Please select an election to view its results.

            @endif

        </div>

    </div>

</div>


{{-- ========================================================= --}}
{{-- VOTING CONTROL                                           --}}
{{-- ========================================================= --}}

<div class="admin-card">

    <h3>

        <i class="fas fa-calendar-check"></i>

        Voting Control

    </h3>


    <p
        class="welcome"
        style="margin-bottom:18px;"
    >

        Set one shared date and time, then control voting for all elections.

    </p>


    {{-- ===================================================== --}}
    {{-- UNIVERSAL COUNTDOWN PANEL                             --}}
    {{-- ===================================================== --}}

    <div
        id="votingStatusPanel"
        data-server-now="{{ $serverNowMs }}"
        data-start="{{ $controlStartMs }}"
        data-end="{{ $controlEndMs }}"
        data-status-live="{{ $isLive ? '1' : '0' }}"
        style="
            padding:18px;
            border-radius:12px;
            margin-bottom:18px;
            border:1px solid var(--border-soft);
            background:rgba(255,255,255,.02);
        "
    >

        <div
            style="
                display:flex;
                align-items:center;
                gap:12px;
            "
        >

            <div
                id="votingStatusIconBox"
                style="
                    width:44px;
                    height:44px;
                    min-width:44px;
                    border-radius:50%;
                    display:flex;
                    align-items:center;
                    justify-content:center;
                    background:rgba(217,156,0,.15);
                    color:var(--yellow);
                "
            >

                <i
                    id="votingStatusIcon"
                    class="fas fa-clock"
                ></i>

            </div>


            <div>

                <strong
                    id="votingStatusTitle"
                    style="
                        display:block;
                        font-size:18px;
                    "
                >

                    @if ($isLive)

                        Voting is LIVE

                    @elseif ($isBeforeStart)

                        Voting is SCHEDULED

                    @else

                        Voting is CLOSED

                    @endif

                </strong>


                <span
                    id="votingStatusDescription"
                    style="
                        color:#b8c0d0;
                        font-size:13px;
                    "
                >

                    @if ($isLive)

                        All elections are currently open for voting.

                    @elseif ($isBeforeStart)

                        Voting will automatically open at the scheduled time.

                    @else

                        The voting schedule has ended.

                    @endif

                </span>

            </div>

        </div>


        <div
            style="
                display:grid;
                grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
                gap:12px;
                margin-top:18px;
            "
        >

            <div
                style="
                    padding:13px;
                    border-radius:8px;
                    background:rgba(0,0,0,.15);
                "
            >

                <div
                    style="
                        color:#8f98aa;
                        font-size:11px;
                        margin-bottom:5px;
                    "
                >
                    START
                </div>

                <strong>
                    {{ $controlStart->format('F j, Y h:i A') }}
                </strong>

            </div>


            <div
                style="
                    padding:13px;
                    border-radius:8px;
                    background:rgba(0,0,0,.15);
                "
            >

                <div
                    style="
                        color:#8f98aa;
                        font-size:11px;
                        margin-bottom:5px;
                    "
                >
                    END
                </div>

                <strong>
                    {{ $controlEnd->format('F j, Y h:i A') }}
                </strong>

            </div>

        </div>


        {{-- ================================================= --}}
        {{-- REAL COUNTDOWN                                    --}}
        {{-- ================================================= --}}

        <div
            id="votingCountdownBox"
            style="
                margin-top:16px;
                padding:14px;
                border-radius:8px;
                background:rgba(0,0,0,.15);
            "
        >

            <i
                id="votingCountdownIcon"
                class="fas fa-clock"
            ></i>


            <span
                id="votingCountdown"
                style="
                    margin-left:8px;
                    color:var(--yellow);
                    font-weight:bold;
                "
            >

                @if ($isLive)

                    {{ $controlEnd->diffForHumans($now, [
                        'parts' => 3,
                        'short' => true,
                        'syntax' => \Carbon\Constants\DiffOptions::DIFF_ABSOLUTE
                    ]) }}
                    remaining

                @elseif ($isBeforeStart)

                    {{ $controlStart->diffForHumans($now, [
                        'parts' => 3,
                        'short' => true,
                        'syntax' => \Carbon\Constants\DiffOptions::DIFF_ABSOLUTE
                    ]) }}
                    until voting starts

                @else

                    Voting has ended.

                @endif

            </span>

        </div>

    </div>


    {{-- ===================================================== --}}
    {{-- LIVE STATE                                            --}}
    {{-- ===================================================== --}}

    <div
        id="liveVotingControls"
        style="{{ $isLive ? '' : 'display:none;' }}"
    >

        <div
            style="
                padding:14px;
                margin-bottom:16px;
                border-radius:10px;
                border:1px solid rgba(0,168,79,.35);
                background:rgba(0,168,79,.08);
                color:#00a84f;
            "
        >

            <strong>
                <i class="fas fa-circle-check"></i>
                Voting is currently open.
            </strong>

        </div>


        <form id="cancelVotingForm" style="position:relative; z-index:99998; pointer-events:auto;"
            method="POST"
            action="{{ route('admin.voting-control.manageAll') }}"
        >

            @csrf

            <input
                type="hidden"
                name="action"
                value="cancel"
            >


            <button
    type="submit"
    id="openCancelModalBtn"
    class="btn btn-delete"
    style="
        cursor:pointer !important;
        position:relative !important;
        z-index:99999 !important;
        pointer-events:auto !important;
    "
>
    <i class="fas fa-stop-circle"></i>
    Stop Voting
</button>

        </form>

    </div>


    {{-- ===================================================== --}}
    {{-- CLOSED / SCHEDULED CONTROLS                           --}}
    {{-- ===================================================== --}}

    <div
        id="closedVotingControls"
        style="{{ $isLive ? 'display:none;' : '' }}"
    >

        <div
            style="
                padding:16px;
                margin-bottom:18px;
                border-radius:10px;
                border:1px solid var(--border-soft);
                background:rgba(255,255,255,.02);
            "
        >

            <div
                style="
                    display:flex;
                    align-items:center;
                    gap:9px;
                "
            >

                <span
                    id="closedStatusDot"
                    style="
                        width:9px;
                        height:9px;
                        border-radius:50%;
                        background:#ef4444;
                        display:inline-block;
                    "
                ></span>


                <strong id="closedStatusText">

                    @if ($isBeforeStart)

                        Voting is currently SCHEDULED

                    @else

                        Voting is currently CLOSED

                    @endif

                </strong>

            </div>


            <div
                id="closedStatusDescription"
                style="
                    margin-top:6px;
                    margin-left:18px;
                    color:#8f98aa;
                    font-size:13px;
                "
            >

                @if ($isBeforeStart)

                    The page will automatically update when voting starts.

                @else

                    Set the schedule below and start voting when ready.

                @endif

            </div>

        </div>


        @if ($isBeforeStart)
            <form
                method="POST"
                action="{{ route('admin.voting-control.manageAll') }}"
                style="margin:0 0 18px;"
            >
                @csrf
                <input type="hidden" name="action" value="cancel">
                <button type="submit" class="btn btn-delete">
                    <i class="fas fa-stop-circle"></i>
                    Cancel Scheduled Voting
                </button>
            </form>
        @endif


        {{-- ================================================= --}}
        {{-- START FORM                                        --}}
        {{-- ================================================= --}}

        <form id="startVotingForm" style="position:relative; z-index:99998; pointer-events:auto;"
            method="POST"
            action="{{ route('admin.voting-control.manageAll') }}"
            class="form-grid"
        >

            @csrf

            <input
                type="hidden"
                name="action"
                value="start"
            >


            <div class="form-group">

                <label for="control_start_at">
                    Start date &amp; time
                </label>


                <input
                    id="control_start_at"
                    type="datetime-local"
                    name="start_at"
                    class="form-control"
                    value="{{ $controlStart->format('Y-m-d\TH:i') }}"
                    required
                >


                <small
                    style="
                        display:block;
                        margin-top:5px;
                        color:#8f98aa;
                    "
                >

                    Philippine Time (Asia/Manila)

                </small>

            </div>


            <div class="form-group">

                <label for="control_end_at">
                    End date &amp; time
                </label>


                <input
                    id="control_end_at"
                    type="datetime-local"
                    name="end_at"
                    class="form-control"
                    value="{{ $controlEnd->format('Y-m-d\TH:i') }}"
                    required
                >


                <small
                    style="
                        display:block;
                        margin-top:5px;
                        color:#8f98aa;
                    "
                >

                    Philippine Time (Asia/Manila)

                </small>

            </div>


            <div
                class="form-group"
                style="
                    display:flex;
                    align-items:end;
                "
            >

                <button type="submit" id="openStartModalBtn" class="btn btn-add" style="cursor:pointer !important; position:relative !important; z-index:99999 !important; pointer-events:auto !important;"
                >

                    <i class="fas fa-play"></i>

                    Start Voting

                </button>

            </div>

        </form>

    </div>

</div>


{{-- ========================================================= --}}
{{-- CONFIRMATION MODAL                                       --}}
{{-- ========================================================= --}}

<div
    id="customConfirmModal"
    style="
        display:none;
        position:fixed;
        inset:0;
        width:100%;
        height:100%;
        background:rgba(0,0,0,.75);
        z-index:999999;
        align-items:center;
        justify-content:center;
        padding:20px;
        box-sizing:border-box;
    "
>

    <div
        style="
            width:100%;
            max-width:450px;
            background:#1e222d;
            border:1px solid #343a49;
            border-radius:14px;
            padding:25px;
            box-shadow:0 20px 60px rgba(0,0,0,.6);
            box-sizing:border-box;
        "
    >

        <div
            style="
                display:flex;
                align-items:center;
                gap:13px;
                margin-bottom:15px;
            "
        >

            <div
                id="modalIconContainer"
                style="
                    width:46px;
                    height:46px;
                    min-width:46px;
                    border-radius:50%;
                    display:flex;
                    align-items:center;
                    justify-content:center;
                "
            >

                <i
                    id="modalIconClass"
                    class="fas fa-question"
                ></i>

            </div>


            <h3
                id="modalTitle"
                style="
                    margin:0;
                    font-size:18px;
                    font-weight:600;
                    color:#fff;
                "
            >
                Confirm Action
            </h3>

        </div>


        <p
            id="modalMessage"
            style="
                margin:0 0 24px 0;
                color:#b8c0d0;
                line-height:1.6;
                font-size:14px;
            "
        >
            Are you sure?
        </p>


        <div
            style="
                display:flex;
                justify-content:flex-end;
                gap:10px;
            "
        >

            <button
                type="button"
                id="modalCancelBtn"
                class="btn"
                style="
                    background:transparent;
                    border:1px solid #444b5c;
                    color:#fff;
                    cursor:pointer;
                "
            >
                No, Go Back
            </button>


            <button
                type="button"
                id="modalConfirmBtn"
                class="btn"
                style="
                    cursor:pointer;
                    font-weight:600;
                "
            >
                Confirm
            </button>

        </div>

    </div>

</div>


{{-- ========================================================= --}}
{{-- RESULTS                                                  --}}
{{-- ========================================================= --}}

<style>
    .election-summary-panel {
        padding: 0;
        overflow: hidden;
        border-radius: 20px;
    }
    .election-summary-heading {
        display: flex;
        align-items: center;
        gap: 10px;
        margin: 0;
        padding: 22px 24px;
        border-bottom: 1px solid var(--border-soft);
        background: linear-gradient(120deg, rgba(59, 130, 246, .16), rgba(34, 197, 94, .1));
    }
    .election-summary-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(340px, 1fr));
        gap: 16px;
        padding: 18px;
    }
    .election-summary-card {
        overflow: hidden;
        border: 1px solid var(--border-soft);
        border-radius: 16px;
        background: var(--surface-3);
        box-shadow: 0 10px 24px rgba(0, 0, 0, .14);
    }
    .election-summary-card-head {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 14px;
        padding: 18px;
        border-bottom: 1px solid var(--border-soft);
    }
    .election-summary-card h4 { margin: 0 0 4px; font-size: 18px; }
    .election-summary-meta { color: var(--text-soft); font-size: 13px; }
    .election-summary-badges { display: flex; flex-wrap: wrap; justify-content: flex-end; gap: 6px; }
    .election-winners { padding: 14px; }
    .election-winners-title { margin: 0 0 10px; color: var(--text-soft); font-size: 12px; font-weight: 700; letter-spacing: .07em; text-transform: uppercase; }
    .winner-summary-row {
        display: grid;
        grid-template-columns: minmax(105px, .85fr) minmax(125px, 1.25fr) auto;
        align-items: center;
        gap: 10px;
        padding: 10px 8px;
        border-top: 1px solid var(--border-soft);
    }
    .winner-summary-row:first-of-type { border-top: 0; }
    .winner-summary-position { color: var(--text-soft); font-size: 12px; font-weight: 600; }
    .winner-summary-name { min-width: 0; font-size: 13px; font-weight: 700; }
    .winner-summary-name i { margin-right: 4px; color: var(--yellow); }
    .winner-summary-score { text-align: right; white-space: nowrap; }
    .winner-summary-score strong { color: var(--green-light); font-size: 14px; }
    .winner-summary-score span { display: block; color: var(--text-soft); font-size: 11px; }
    @media (max-width: 600px) {
        .election-summary-grid { grid-template-columns: 1fr; padding: 12px; }
        .election-summary-card-head { padding: 15px; }
        .winner-summary-row { grid-template-columns: 1fr auto; gap: 5px 10px; }
        .winner-summary-position { grid-column: 1 / -1; }
        .winner-summary-name { font-size: 12px; }
        .election-summary-heading { padding: 18px; }
    }
</style>

@if ($selected_election === 'all')

    @if (!empty($all_election_results))

        <div class="admin-card election-summary-panel">

            <h3 class="election-summary-heading">
                <i class="fas fa-list-alt"></i>
                All Elections Summary
            </h3>

            <div class="election-summary-grid">

                @foreach ($all_election_results as $item)

                    <article class="election-summary-card">
                        <div class="election-summary-card-head">
                            <div>
                                <h4>{{ $item->election_name }}</h4>
                                <div class="election-summary-meta">School Year {{ $item->school_year ?: 'Not set' }}</div>
                            </div>
                            <div class="election-summary-badges">
                                <span class="badge badge-green">{{ (int) $item->vote_count }} votes</span>
                                <span class="badge badge-{{ strtolower($item->status) === 'active' ? 'green' : (strtolower($item->status) === 'closed' ? 'red' : 'yellow') }}">{{ ucfirst($item->status) }}</span>
                            </div>
                        </div>

                        <div class="election-winners">
                            <p class="election-winners-title"><i class="fas fa-trophy"></i> Winners by position</p>
                            @forelse (($all_election_position_results[(int) $item->election_id] ?? []) as $positionResult)
                                <div class="winner-summary-row">
                                    <div class="winner-summary-position">{{ $positionResult['position_name'] }}</div>
                                    <div class="winner-summary-name">
                                        @if ($positionResult['winner_name'])
                                            <i class="fas fa-trophy"></i>{{ $positionResult['winner_name'] }}
                                        @else
                                            No votes yet
                                        @endif
                                    </div>
                                    <div class="winner-summary-score">
                                        @if ($positionResult['winner_name'])
                                            <strong>{{ $positionResult['winner_rate'] }}%</strong>
                                            <span>{{ $positionResult['winner_votes'] }} votes</span>
                                        @else
                                            <span>&mdash;</span>
                                        @endif
                                    </div>
                                </div>
                            @empty
                                <p class="empty">No candidates added yet.</p>
                            @endforelse
                        </div>
                    </article>

                @endforeach

            </div>

        </div>

    @endif


@elseif (
    is_numeric($selected_election)
    && (int) $selected_election > 0
)

    @if (!empty($election_info))

        <div class="admin-card">

            <h3>

                <i class="fas fa-square-poll-vertical"></i>

                {{ $election_info->election_name }}

                ({{ $election_info->school_year }})

            </h3>


            <p
                class="welcome"
                style="margin-bottom:8px;"
            >

                Total votes cast:

                <strong>
                    {{ $election_votes }}
                </strong>

            </p>

        </div>

    @endif


    @if (!empty($grouped))

        @foreach ($grouped as $position_id => $group)

            @php

                $winner =
                    $winners[$position_id] ?? null;

            @endphp


            <div class="admin-card">

                <h3>

                    <i class="fas fa-list-ol"></i>

                    {{ $group['position_name'] }}

                </h3>

                @php
                    $positionVotes = collect($group['candidates'])->sum(
                        fn ($candidate) => (int) $candidate->vote_count
                    );
                    $winnerRate = $winner && $positionVotes > 0
                        ? round(((int) $winner->vote_count / $positionVotes) * 100, 1)
                        : 0;
                @endphp

                @if ($winner)
                    <p class="welcome" style="margin:0 0 12px;">
                        <i class="fas fa-trophy" style="color:var(--yellow);"></i>
                        Winner: <strong>{{ $winner->candidate_name }}</strong>
                        &mdash; {{ (int) $winner->vote_count }} vote(s) ({{ $winnerRate }}%)
                    </p>
                @else
                    <p class="welcome" style="margin:0 0 12px;">No votes have been cast for this position yet.</p>
                @endif


                <div class="admin-table">

                    <table>

                        <thead>

                            <tr>

                                <th>
                                    Candidate
                                </th>

                                <th>
                                    Votes
                                </th>

                                <th>
                                    Vote Percentage
                                </th>

                            </tr>

                        </thead>


                        <tbody>

                            @foreach ($group['candidates'] as $candidate)

                                @php

                                    $pct =
                                        $positionVotes > 0
                                            ? round(
                                                (
                                                    $candidate->vote_count
                                                    /
                                                    $positionVotes
                                                ) * 100,
                                                1
                                            )
                                            : 0;


                                    $isWinner =
                                        $winner
                                        &&
                                        (int) $winner->candidate_id
                                        ===
                                        (int) $candidate->candidate_id;

                                @endphp


                                <tr>

                                    <td>

                                        @if ($isWinner)

                                            <i
                                                class="fas fa-trophy"
                                                style="
                                                    color:var(--yellow);
                                                    margin-right:4px;
                                                "
                                            ></i>

                                        @endif


                                        <strong>
                                            {{ $candidate->candidate_name }}
                                        </strong>


                                        @if ($isWinner)

                                            <span class="badge badge-yellow">
                                                WINNER
                                            </span>

                                        @endif

                                    </td>


                                    <td>

                                        <span class="badge badge-green">
                                            {{ $candidate->vote_count }}
                                        </span>

                                    </td>


                                    <td style="min-width:200px;">

                                        <div class="vote-pct">

                                            <div
                                                class="progress"
                                                style="flex:1;"
                                            >

                                                <div
                                                    class="progress-bar"
                                                    style="
                                                        width:{{ min(100, max(0, $pct)) }}%;
                                                    "
                                                ></div>

                                            </div>


                                            <span class="vote-pct-label">
                                                {{ $pct }}%
                                            </span>

                                        </div>

                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

            </div>

        @endforeach


    @else

        <div class="admin-card">

            <p class="empty">
                No candidates found for this election.
            </p>

        </div>

    @endif


@else

    <div class="admin-card">

        <p class="welcome">
            Please select an election to view its specific results.
        </p>

    </div>

@endif



<script>
(function () {

    console.log("================================");
    console.log("LIVE COUNTDOWN INITIALIZING");
    console.log("================================");

    function startLiveCountdown() {

        const panel =
            document.getElementById("votingStatusPanel");

        const countdown =
            document.getElementById("votingCountdown");

        if (!panel || !countdown) {

            console.error(
                "LIVE COUNTDOWN: voting elements not found."
            );

            return;

        }

        const startMs =
            Number(
                panel.getAttribute("data-start")
            );

        const endMs =
            Number(
                panel.getAttribute("data-end")
            );

        const serverNowMs =
            Number(
                panel.getAttribute("data-server-now")
            );


        console.log(
            "Start:",
            new Date(startMs)
        );

        console.log(
            "End:",
            new Date(endMs)
        );

        console.log(
            "Server:",
            new Date(serverNowMs)
        );


        if (
            !Number.isFinite(startMs) ||
            !Number.isFinite(endMs) ||
            !Number.isFinite(serverNowMs)
        ) {

            countdown.textContent =
                "Schedule unavailable";

            console.error(
                "LIVE COUNTDOWN: invalid timestamp."
            );

            return;

        }


        /*
        |--------------------------------------------------------------------------
        | SERVER CLOCK OFFSET
        |--------------------------------------------------------------------------
        */

        const serverOffset =
            serverNowMs - Date.now();


        function getCurrentServerTime() {

            return Date.now() + serverOffset;

        }


        /*
        |--------------------------------------------------------------------------
        | FORMAT
        |--------------------------------------------------------------------------
        */

        function formatTime(milliseconds) {

            let totalSeconds =
                Math.max(
                    0,
                    Math.ceil(
                        milliseconds / 1000
                    )
                );


            const hours =
                Math.floor(
                    totalSeconds / 3600
                );


            totalSeconds =
                totalSeconds % 3600;


            const minutes =
                Math.floor(
                    totalSeconds / 60
                );


            const seconds =
                totalSeconds % 60;


            const h =
                String(hours)
                    .padStart(2, "0");


            const m =
                String(minutes)
                    .padStart(2, "0");


            const s =
                String(seconds)
                    .padStart(2, "0");


            return (
                h +
                "h " +
                m +
                "m " +
                s +
                "s"
            );

        }


        /*
        |--------------------------------------------------------------------------
        | OTHER ELEMENTS
        |--------------------------------------------------------------------------
        */

        const title =
            document.getElementById(
                "votingStatusTitle"
            );


        const description =
            document.getElementById(
                "votingStatusDescription"
            );


        const icon =
            document.getElementById(
                "votingStatusIcon"
            );


        const iconBox =
            document.getElementById(
                "votingStatusIconBox"
            );


        const countdownIcon =
            document.getElementById(
                "votingCountdownIcon"
            );


        const liveControls =
            document.getElementById(
                "liveVotingControls"
            );


        const closedControls =
            document.getElementById(
                "closedVotingControls"
            );


        const closedText =
            document.getElementById(
                "closedStatusText"
            );


        const closedDescription =
            document.getElementById(
                "closedStatusDescription"
            );


        const closedDot =
            document.getElementById(
                "closedStatusDot"
            );


        /*
        |--------------------------------------------------------------------------
        | UPDATE
        |--------------------------------------------------------------------------
        */

        function updateCountdown() {

            const current =
                getCurrentServerTime();


            /*
            |--------------------------------------------------------------
            | BEFORE START
            |--------------------------------------------------------------
            */

            if (current < startMs) {

                const remaining =
                    startMs - current;


                countdown.textContent =
                    formatTime(remaining) +
                    " until voting starts";


                countdown.style.color =
                    "var(--yellow)";


                if (title) {

                    title.textContent =
                        "Voting is SCHEDULED";

                }


                if (description) {

                    description.textContent =
                        "Voting will automatically open at the scheduled time.";

                }


                if (icon) {

                    icon.className =
                        "fas fa-clock";

                }


                if (iconBox) {

                    iconBox.style.background =
                        "rgba(217,156,0,.15)";

                    iconBox.style.color =
                        "var(--yellow)";

                }


                if (countdownIcon) {

                    countdownIcon.className =
                        "fas fa-clock";

                }


                if (liveControls) {

                    liveControls.style.display =
                        "none";

                }


                if (closedControls) {

                    closedControls.style.display =
                        "";

                }


                if (closedText) {

                    closedText.textContent =
                        "Voting is currently SCHEDULED";

                }


                if (closedDescription) {

                    closedDescription.textContent =
                        "Voting will automatically open at the scheduled time.";

                }


                if (closedDot) {

                    closedDot.style.background =
                        "var(--yellow)";

                }


                return;

            }


            /*
            |--------------------------------------------------------------
            | LIVE
            |--------------------------------------------------------------
            */

            if (
                current >= startMs &&
                current < endMs
            ) {

                const remaining =
                    endMs - current;


                countdown.textContent =
                    formatTime(remaining) +
                    " remaining";


                countdown.style.color =
                    "#00a84f";


                if (title) {

                    title.textContent =
                        "Voting is LIVE";

                }


                if (description) {

                    description.textContent =
                        "All elections are currently open for voting.";

                }


                if (icon) {

                    icon.className =
                        "fas fa-play";

                }


                if (iconBox) {

                    iconBox.style.background =
                        "rgba(0,168,79,.15)";

                    iconBox.style.color =
                        "#00a84f";

                }


                if (countdownIcon) {

                    countdownIcon.className =
                        "fas fa-hourglass-half";

                }


                if (liveControls) {

                    liveControls.style.display =
                        "";

                }


                if (closedControls) {

                    closedControls.style.display =
                        "none";

                }


                return;

            }


            /*
            |--------------------------------------------------------------
            | ENDED
            |--------------------------------------------------------------
            */

            countdown.textContent =
                "Voting has ended.";


            countdown.style.color =
                "#ef4444";


            if (title) {

                title.textContent =
                    "Voting is CLOSED";

            }


            if (description) {

                description.textContent =
                    "The voting schedule has ended.";

            }


            if (icon) {

                icon.className =
                    "fas fa-stop-circle";

            }


            if (iconBox) {

                iconBox.style.background =
                    "rgba(239,68,68,.15)";

                iconBox.style.color =
                    "#ef4444";

            }


            if (countdownIcon) {

                countdownIcon.className =
                    "fas fa-stop-circle";

            }


            if (liveControls) {

                liveControls.style.display =
                    "none";

            }


            if (closedControls) {

                closedControls.style.display =
                    "";

            }


            if (closedText) {

                closedText.textContent =
                    "Voting is currently CLOSED";

            }


            if (closedDescription) {

                closedDescription.textContent =
                    "The voting schedule has ended.";

            }


            if (closedDot) {

                closedDot.style.background =
                    "#ef4444";

            }

        }


        /*
        |--------------------------------------------------------------------------
        | RUN IMMEDIATELY
        |--------------------------------------------------------------------------
        */

        updateCountdown();


        /*
        |--------------------------------------------------------------------------
        | REAL LIVE TIMER
        |--------------------------------------------------------------------------
        |
        | Updates every 250 milliseconds.
        |
        | NO REFRESH.
        | NO CTRL+R.
        | NO AJAX.
        | NO PAGE RELOAD.
        |
        */

        window.setInterval(
            updateCountdown,
            250
        );


        console.log(
            "================================"
        );

        console.log(
            "LIVE COUNTDOWN IS RUNNING"
        );

        console.log(
            "NO PAGE REFRESH"
        );

        console.log(
            "================================"
        );

    }


    /*
    |--------------------------------------------------------------------------
    | WAIT UNTIL DOM EXISTS
    |--------------------------------------------------------------------------
    */

    if (
        document.readyState ===
        "loading"
    ) {

        document.addEventListener(
            "DOMContentLoaded",
            startLiveCountdown
        );

    } else {

        startLiveCountdown();

    }

})();
</script>

@endsection


{{-- ========================================================= --}}
{{-- JAVASCRIPT                                                --}}
{{-- ========================================================= --}}


