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
    | FIND THE SHARED VOTING SCHEDULE
    |--------------------------------------------------------------------------
    |
    | The schedule is stored on the elections.
    | We use the latest valid start/end pair.
    |
    */

    $controlStart = null;
    $controlEnd   = null;

    $scheduledElection = collect($elections ?? [])
        ->filter(function ($election) {
            return !empty($election->start_at)
                && !empty($election->end_at);
        })
        ->sortByDesc(function ($election) {
            try {
                return \Carbon\Carbon::parse($election->start_at)
                    ->timestamp;
            } catch (\Throwable $e) {
                return 0;
            }
        })
        ->first();


    if ($scheduledElection) {
        try {

            $controlStart = \Carbon\Carbon::parse(
                $scheduledElection->start_at
            )->setTimezone($timezone);

            $controlEnd = \Carbon\Carbon::parse(
                $scheduledElection->end_at
            )->setTimezone($timezone);

        } catch (\Throwable $e) {

            $controlStart = null;
            $controlEnd   = null;

        }
    }


    /*
    |--------------------------------------------------------------------------
    | NO SAVED SCHEDULE
    |--------------------------------------------------------------------------
    |
    | IMPORTANT:
    | Do NOT create a fake schedule and pretend that it is the real schedule.
    |
    | We only use a temporary display value for the inputs.
    |
    */

    $hasSchedule =
        $controlStart !== null &&
        $controlEnd !== null;


    if (!$hasSchedule) {

        $displayStart = $now->copy()->addMinutes(5);

        $displayEnd = $displayStart->copy()->addMinutes(5);

    } else {

        $displayStart = $controlStart->copy();

        $displayEnd = $controlEnd->copy();

    }


    /*
    |--------------------------------------------------------------------------
    | SERVER SIDE STATUS
    |--------------------------------------------------------------------------
    */

    if (!$hasSchedule) {

        $scheduleState = 'not_set';

    } elseif ($now->lt($controlStart)) {

        $scheduleState = 'upcoming';

    } elseif (
        $now->gte($controlStart) &&
        $now->lt($controlEnd)
    ) {

        $scheduleState = 'live';

    } else {

        $scheduleState = 'ended';

    }


    /*
    |--------------------------------------------------------------------------
    | SELECTED ELECTION
    |--------------------------------------------------------------------------
    */

    $selectedElectionValue =
        $selected_election ?? 'all';


    /*
    |--------------------------------------------------------------------------
    | SAFE COLLECTIONS
    |--------------------------------------------------------------------------
    */

    $elections =
        collect($elections ?? []);

    $allElectionCandidates =
        $all_election_candidates ?? [];

    $allElectionResults =
        collect($all_election_results ?? []);


    /*
    |--------------------------------------------------------------------------
    | BUILD VOTE COUNT LOOKUP
    |--------------------------------------------------------------------------
    |
    | This prevents Undefined variable errors.
    |
    */

    $voteCountByElection = [];

    foreach ($allElectionResults as $result) {

        $electionId =
            $result->election_id
            ?? null;

        if ($electionId !== null) {

            $voteCountByElection[(int)$electionId] =
                $result->vote_count
                ?? $result->total
                ?? 0;

        }

    }

@endphp



{{-- ========================================================================
     PAGE HEADER
========================================================================= --}}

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



{{-- ========================================================================
     SESSION MESSAGE
========================================================================= --}}

@if(session('message'))

    <div
        class="alert {{
            session('message_type') === 'error'
                ? 'alert-error'
                : 'alert-success'
        }}"
    >

        <i class="fas {{
            session('message_type') === 'error'
                ? 'fa-times-circle'
                : 'fa-check-circle'
        }}"></i>

        {{ session('message') }}

    </div>

@endif



{{-- ========================================================================
     VALIDATION ERRORS
========================================================================= --}}

@if($errors->any())

    <div
        class="alert alert-error"
        style="margin-bottom:20px;"
    >

        <i class="fas fa-exclamation-circle"></i>

        <div>

            <strong>
                Please correct the following:
            </strong>

            <ul style="margin:8px 0 0 20px;">

                @foreach($errors->all() as $error)

                    <li>
                        {{ $error }}
                    </li>

                @endforeach

            </ul>

        </div>

    </div>

@endif



{{-- ========================================================================
     VOTING STATUS
========================================================================= --}}

@if($scheduleState === 'not_set')

    <div
        id="globalVotingNotice"
        style="
            margin-bottom:22px;
            padding:18px 20px;
            border-radius:14px;
            border:1px solid rgba(217,156,0,.35);
            background:rgba(217,156,0,.08);
            display:flex;
            align-items:center;
            gap:14px;
        "
    >

        <div
            style="
                width:46px;
                height:46px;
                min-width:46px;
                border-radius:50%;
                display:flex;
                align-items:center;
                justify-content:center;
                background:rgba(217,156,0,.15);
                color:#d99c00;
                font-size:18px;
            "
        >

            <i class="fas fa-calendar-plus"></i>

        </div>


        <div>

            <strong
                style="
                    display:block;
                    font-size:17px;
                    color:#d99c00;
                "
            >

                Voting schedule is not set

            </strong>


            <span
                style="
                    display:block;
                    margin-top:4px;
                    color:#8f98aa;
                    font-size:13px;
                "
            >

                Select the exact Philippine start and end time below.

            </span>

        </div>

    </div>


@elseif($scheduleState === 'upcoming')

    <div
        id="globalVotingNotice"
        style="
            margin-bottom:22px;
            padding:18px 20px;
            border-radius:14px;
            border:1px solid rgba(217,156,0,.35);
            background:rgba(217,156,0,.08);
            display:flex;
            align-items:center;
            gap:14px;
        "
    >

        <div
            style="
                width:46px;
                height:46px;
                min-width:46px;
                border-radius:50%;
                display:flex;
                align-items:center;
                justify-content:center;
                background:rgba(217,156,0,.15);
                color:#d99c00;
                font-size:18px;
            "
        >

            <i class="fas fa-clock"></i>

        </div>


        <div>

            <strong
                style="
                    display:block;
                    font-size:17px;
                    color:#d99c00;
                "
            >

                Voting will start in
                <span id="headerStartCountdown">
                    calculating...
                </span>

            </strong>


            <span
                style="
                    display:block;
                    margin-top:4px;
                    color:#8f98aa;
                    font-size:13px;
                "
            >

                Scheduled to open on

                {{ $controlStart->format('F j, Y h:i A') }}

                Philippine Time.

            </span>

        </div>

    </div>


@elseif($scheduleState === 'live')

    <div
        id="globalVotingNotice"
        style="
            margin-bottom:22px;
            padding:18px 20px;
            border-radius:14px;
            border:1px solid rgba(0,168,79,.35);
            background:rgba(0,168,79,.08);
            display:flex;
            align-items:center;
            gap:14px;
        "
    >

        <div
            style="
                width:46px;
                height:46px;
                min-width:46px;
                border-radius:50%;
                display:flex;
                align-items:center;
                justify-content:center;
                background:rgba(0,168,79,.15);
                color:#00a84f;
                font-size:18px;
            "
        >

            <i class="fas fa-play"></i>

        </div>


        <div>

            <strong
                style="
                    display:block;
                    font-size:17px;
                    color:#00a84f;
                "
            >

                Voting is LIVE

            </strong>


            <span
                style="
                    display:block;
                    margin-top:4px;
                    color:#8f98aa;
                    font-size:13px;
                "
            >

                Voting is currently open.

                Time remaining:

                <strong
                    id="headerEndCountdown"
                    style="color:var(--yellow);"
                >
                    calculating...
                </strong>

            </span>

        </div>

    </div>


@else

    <div
        id="globalVotingNotice"
        style="
            margin-bottom:22px;
            padding:18px 20px;
            border-radius:14px;
            border:1px solid rgba(239,68,68,.30);
            background:rgba(239,68,68,.06);
            display:flex;
            align-items:center;
            gap:14px;
        "
    >

        <div
            style="
                width:46px;
                height:46px;
                min-width:46px;
                border-radius:50%;
                display:flex;
                align-items:center;
                justify-content:center;
                background:rgba(239,68,68,.12);
                color:#ef4444;
                font-size:18px;
            "
        >

            <i class="fas fa-stop-circle"></i>

        </div>


        <div>

            <strong
                style="
                    display:block;
                    font-size:17px;
                    color:#ef4444;
                "
            >

                Voting has ended

            </strong>


            <span
                style="
                    display:block;
                    margin-top:4px;
                    color:#8f98aa;
                    font-size:13px;
                "
            >

                The scheduled voting period has ended.

                Set a new schedule below for another voting session.

            </span>

        </div>

    </div>

@endif



{{-- ========================================================================
     STATISTICS
========================================================================= --}}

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
            {{ $total_votes ?? 0 }}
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
            {{ $total_candidates ?? 0 }}
        </div>

        <div class="stat-label">
            Candidates
        </div>

    </div>

</div>



{{-- ========================================================================
     SELECT ELECTION
========================================================================= --}}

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
                {{ $selectedElectionValue === 'all' ? 'selected' : '' }}
            >

                -- All Elections --

            </option>


            @foreach($elections as $election)

                <option
                    value="{{ $election->election_id }}"
                    {{
                        (string)$selectedElectionValue ===
                        (string)$election->election_id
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

        @if($selectedElectionValue === 'all')

            <strong>
                All Elections
            </strong>

            <br>

            Showing results for every election in the system.

        @elseif(
            is_numeric($selectedElectionValue)
            && (int)$selectedElectionValue > 0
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
                        $election_info->start_at
                    )
                    ->setTimezone($timezone)
                    ->format('F j, Y h:i A')
                    : 'Not set'
            }}

            &nbsp; | &nbsp;

            <strong>
                End:
            </strong>

            {{
                $election_info->end_at
                    ? \Carbon\Carbon::parse(
                        $election_info->end_at
                    )
                    ->setTimezone($timezone)
                    ->format('F j, Y h:i A')
                    : 'Not set'
            }}

        @else

            Please select an election.

        @endif

    </div>

</div>



{{-- ========================================================================
     VOTING CONTROL
========================================================================= --}}

<div class="admin-card">

    <h3>

        <i class="fas fa-calendar-check"></i>

        Voting Control

    </h3>


    <p
        class="welcome"
        style="margin-bottom:20px;"
    >

        Set the exact Philippine date and time when voting should open
        and close.

    </p>



    <form
        method="POST"
        action="{{ route('admin.elections.manageAll') }}"
        id="startVotingForm"
    >

        @csrf

        <input
            type="hidden"
            name="action"
            value="start"
        >


        <div
            style="
                display:grid;
                grid-template-columns:
                    repeat(auto-fit,minmax(250px,1fr));
                gap:20px;
            "
        >

            {{-- START --}}

            <div>

                <label
                    for="control_start_at"
                    style="
                        display:block;
                        font-weight:600;
                        margin-bottom:7px;
                    "
                >

                    Start date &amp; time

                </label>


                <input
                    id="control_start_at"
                    type="datetime-local"
                    name="start_at"
                    class="form-control"
                    value="{{
                        old(
                            'start_at',
                            $displayStart->format('Y-m-d\TH:i')
                        )
                    }}"
                    required
                >


                <small
                    style="
                        display:block;
                        margin-top:6px;
                        color:#8f98aa;
                    "
                >

                    Philippine Time (Asia/Manila)

                </small>

            </div>



            {{-- END --}}

            <div>

                <label
                    for="control_end_at"
                    style="
                        display:block;
                        font-weight:600;
                        margin-bottom:7px;
                    "
                >

                    End date &amp; time

                </label>


                <input
                    id="control_end_at"
                    type="datetime-local"
                    name="end_at"
                    class="form-control"
                    value="{{
                        old(
                            'end_at',
                            $displayEnd->format('Y-m-d\TH:i')
                        )
                    }}"
                    required
                >


                <small
                    style="
                        display:block;
                        margin-top:6px;
                        color:#8f98aa;
                    "
                >

                    Philippine Time (Asia/Manila)

                </small>

            </div>

        </div>



        {{-- =================================================================
             QUICK TEST
        ================================================================== --}}

        <div
            style="
                margin-top:20px;
                padding:16px;
                border-radius:12px;
                border:1px solid var(--border-soft);
                background:rgba(255,255,255,.025);
            "
        >

            <div
                style="
                    display:flex;
                    align-items:center;
                    gap:8px;
                    margin-bottom:12px;
                "
            >

                <i
                    class="fas fa-flask"
                    style="color:var(--yellow);"
                ></i>

                <strong>
                    Quick Test Schedule
                </strong>

            </div>


            <div
                style="
                    display:flex;
                    flex-wrap:wrap;
                    gap:10px;
                "
            >

                <button
                    type="button"
                    class="btn btn-search quick-test-btn"
                    data-minutes="5"
                >

                    <i class="fas fa-play"></i>

                    Start Now / 5 Minutes

                </button>


                <button
                    type="button"
                    class="btn btn-search quick-test-btn"
                    data-minutes="10"
                >

                    <i class="fas fa-play"></i>

                    Start Now / 10 Minutes

                </button>

            </div>

        </div>



        {{-- =================================================================
             PREVIEW
        ================================================================== --}}

        <div
            style="
                margin-top:20px;
                padding:18px;
                border-radius:12px;
                border:1px solid var(--border-soft);
                background:rgba(255,255,255,.025);
            "
        >

            <div
                style="
                    display:flex;
                    align-items:center;
                    gap:8px;
                    margin-bottom:15px;
                "
            >

                <i
                    class="fas fa-calendar-days"
                    style="color:var(--yellow);"
                ></i>

                <strong>
                    Voting Schedule Preview
                </strong>

            </div>


            <div
                style="
                    display:grid;
                    grid-template-columns:
                        repeat(auto-fit,minmax(180px,1fr));
                    gap:12px;
                "
            >

                <div
                    style="
                        padding:14px;
                        border-radius:10px;
                        background:rgba(0,0,0,.12);
                    "
                >

                    <div
                        style="
                            color:#8f98aa;
                            font-size:11px;
                            font-weight:700;
                            margin-bottom:5px;
                        "
                    >

                        START

                    </div>


                    <strong id="previewStart">
                        Loading...
                    </strong>

                </div>


                <div
                    style="
                        padding:14px;
                        border-radius:10px;
                        background:rgba(0,0,0,.12);
                    "
                >

                    <div
                        style="
                            color:#8f98aa;
                            font-size:11px;
                            font-weight:700;
                            margin-bottom:5px;
                        "
                    >

                        END

                    </div>


                    <strong id="previewEnd">
                        Loading...
                    </strong>

                </div>


                <div
                    style="
                        padding:14px;
                        border-radius:10px;
                        background:rgba(0,0,0,.12);
                    "
                >

                    <div
                        style="
                            color:#8f98aa;
                            font-size:11px;
                            font-weight:700;
                            margin-bottom:5px;
                        "
                    >

                        STATUS

                    </div>


                    <strong
                        id="previewStatus"
                        style="color:var(--yellow);"
                    >

                        Loading...

                    </strong>

                </div>

            </div>


            <div
                id="scheduleCountdown"
                style="
                    margin-top:14px;
                    padding:13px;
                    border-radius:9px;
                    background:rgba(217,156,0,.08);
                    color:#d99c00;
                    font-weight:600;
                "
            >

                <i class="fas fa-hourglass-half"></i>

                <span id="scheduleCountdownText">
                    Loading schedule...
                </span>

            </div>

        </div>



        {{-- =================================================================
             START BUTTON
        ================================================================== --}}

        <div style="margin-top:20px;">

            <button
                type="submit"
                class="btn btn-add"
                id="startVotingBtn"
                style="
                    cursor:pointer;
                    position:relative;
                    z-index:9999;
                    pointer-events:auto;
                "
            >

                <i class="fas fa-calendar-check"></i>

                Start Voting

            </button>


            <span
                style="
                    margin-left:10px;
                    color:#8f98aa;
                    font-size:13px;
                "
            >

                Voting will open automatically at the selected
                Philippine time.

            </span>

        </div>

    </form>



    {{-- ====================================================================
         STOP VOTING
    ===================================================================== --}}

    @if($scheduleState === 'live')

        <form
            method="POST"
            action="{{ route('admin.elections.manageAll') }}"
            id="stopVotingForm"
            style="margin-top:15px;"
        >

            @csrf

            <input
                type="hidden"
                name="action"
                value="cancel"
            >


            <button
                type="submit"
                class="btn btn-delete"
                id="stopVotingBtn"
            >

                <i class="fas fa-stop-circle"></i>

                Stop Voting

            </button>

        </form>

    @endif

</div>



{{-- ========================================================================
     ALL ELECTIONS
========================================================================= --}}

<div class="admin-card">

    <div
        style="
            display:flex;
            align-items:center;
            justify-content:space-between;
            gap:15px;
            margin-bottom:18px;
            flex-wrap:wrap;
        "
    >

        <div>

            <h3 style="margin-bottom:4px;">

                <i class="fas fa-layer-group"></i>

                All Elections

            </h3>


            <p
                class="welcome"
                style="margin:0;"
            >

                Overview of all elections and their current status.

            </p>

        </div>

    </div>



    <div
        style="
            display:grid;
            grid-template-columns:
                repeat(auto-fit,minmax(300px,1fr));
            gap:18px;
        "
    >

        @foreach($elections as $election)

            @php

                $electionStart = null;
                $electionEnd   = null;

                try {

                    if (!empty($election->start_at)) {

                        $electionStart =
                            \Carbon\Carbon::parse(
                                $election->start_at
                            )->setTimezone($timezone);

                    }

                    if (!empty($election->end_at)) {

                        $electionEnd =
                            \Carbon\Carbon::parse(
                                $election->end_at
                            )->setTimezone($timezone);

                    }

                } catch (\Throwable $e) {

                    $electionStart = null;
                    $electionEnd   = null;

                }


                if (
                    $electionStart &&
                    $electionEnd &&
                    $now->lt($electionStart)
                ) {

                    $displayStatus = 'UPCOMING';

                } elseif (
                    $electionStart &&
                    $electionEnd &&
                    $now->gte($electionStart) &&
                    $now->lt($electionEnd)
                ) {

                    $displayStatus = 'LIVE';

                } elseif (
                    $electionEnd &&
                    $now->gte($electionEnd)
                ) {

                    $displayStatus = 'ENDED';

                } else {

                    $displayStatus = 'UPCOMING';

                }


                $candidateList =
                    $allElectionCandidates[
                        (int)$election->election_id
                    ] ?? [];


                $electionVoteCount =
                    $voteCountByElection[
                        (int)$election->election_id
                    ] ?? 0;

            @endphp


            <div
                style="
                    padding:20px;
                    border-radius:14px;
                    border:1px solid var(--border-soft);
                    background:rgba(255,255,255,.025);
                    box-shadow:0 8px 25px rgba(0,0,0,.08);
                "
            >

                <div
                    style="
                        display:flex;
                        align-items:flex-start;
                        justify-content:space-between;
                        gap:12px;
                        margin-bottom:14px;
                    "
                >

                    <div>

                        <h3
                            style="
                                margin:0 0 5px 0;
                                font-size:18px;
                            "
                        >

                            {{ $election->election_name }}

                        </h3>


                        <div
                            style="
                                color:#8f98aa;
                                font-size:13px;
                            "
                        >

                            School Year
                            {{ $election->school_year }}

                        </div>

                    </div>


                    @if($displayStatus === 'LIVE')

                        <span
                            class="badge badge-green"
                            style="white-space:nowrap;"
                        >

                            <i class="fas fa-circle"></i>

                            LIVE

                        </span>

                    @elseif($displayStatus === 'UPCOMING')

                        <span
                            class="badge badge-yellow"
                            style="white-space:nowrap;"
                        >

                            UPCOMING

                        </span>

                    @else

                        <span
                            class="badge badge-red"
                            style="white-space:nowrap;"
                        >

                            ENDED

                        </span>

                    @endif

                </div>



                <div
                    style="
                        display:grid;
                        grid-template-columns:
                            repeat(2,minmax(0,1fr));
                        gap:10px;
                        margin-bottom:16px;
                    "
                >

                    <div
                        style="
                            padding:12px;
                            border-radius:9px;
                            background:rgba(0,0,0,.12);
                        "
                    >

                        <div
                            style="
                                color:#8f98aa;
                                font-size:10px;
                                text-transform:uppercase;
                                margin-bottom:4px;
                            "
                        >

                            Total Votes

                        </div>


                        <strong style="font-size:20px;">

                            {{ $electionVoteCount }}

                        </strong>

                    </div>


                    <div
                        style="
                            padding:12px;
                            border-radius:9px;
                            background:rgba(0,0,0,.12);
                        "
                    >

                        <div
                            style="
                                color:#8f98aa;
                                font-size:10px;
                                text-transform:uppercase;
                                margin-bottom:4px;
                            "
                        >

                            Candidates

                        </div>


                        <strong style="font-size:20px;">

                            {{ count($candidateList) }}

                        </strong>

                    </div>

                </div>



                {{-- CANDIDATES --}}

                <div>

                    <div
                        style="
                            display:flex;
                            align-items:center;
                            gap:7px;
                            margin-bottom:9px;
                            font-weight:600;
                        "
                    >

                        <i class="fas fa-users"></i>

                        Candidates

                    </div>


                    @if(count($candidateList) > 0)

                        <div
                            style="
                                display:flex;
                                flex-wrap:wrap;
                                gap:7px;
                            "
                        >

                            @foreach($candidateList as $candidateName)

                                <span class="badge badge-yellow">

                                    {{ $candidateName }}

                                </span>

                            @endforeach

                        </div>

                    @else

                        <span
                            style="
                                color:#8f98aa;
                                font-size:13px;
                            "
                        >

                            No candidates added.

                        </span>

                    @endif

                </div>

            </div>

        @endforeach

    </div>

</div>



{{-- ========================================================================
     SINGLE ELECTION RESULTS
========================================================================= --}}

@if(
    is_numeric($selectedElectionValue)
    && (int)$selectedElectionValue > 0
)

    @if(!empty($election_info))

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
                    {{ $election_votes ?? 0 }}
                </strong>

            </p>

        </div>

    @endif


    @if(!empty($grouped))

        @foreach($grouped as $position_id => $group)

            @php

                $winner =
                    $winners[$position_id] ?? null;

            @endphp


            <div class="admin-card">

                <h3>

                    <i class="fas fa-list-ol"></i>

                    {{ $group['position_name'] }}

                </h3>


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

                            @foreach($group['candidates'] as $candidate)

                                @php

                                    $totalForElection =
                                        $election_votes ?? 0;

                                    $pct =
                                        $totalForElection > 0
                                            ? round(
                                                (
                                                    $candidate->vote_count /
                                                    $totalForElection
                                                ) * 100,
                                                1
                                            )
                                            : 0;


                                    $isWinner =
                                        $winner &&
                                        $winner->candidate_id ===
                                        $candidate->candidate_id;

                                @endphp


                                <tr>

                                    <td>

                                        @if($isWinner)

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


                                        @if($isWinner)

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
                                                        width:{{
                                                            min(
                                                                100,
                                                                max(
                                                                    0,
                                                                    $pct
                                                                )
                                                            )
                                                        }}%;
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

@endif



{{-- ========================================================================
     CHART
========================================================================= --}}

@if(!empty($chart_labels))

    <div class="admin-card">

        <h3>

            <i class="fas fa-chart-bar"></i>

            {{ $chart_title ?? 'Election Results' }}

        </h3>


        <div
            style="
                position:relative;
                width:100%;
                height:350px;
            "
        >

            <canvas id="electionChart"></canvas>

        </div>

    </div>

@endif

@endsection



{{-- ========================================================================
     SCRIPTS
========================================================================= --}}

@section('scripts')

<script>

document.addEventListener('DOMContentLoaded', function () {

    /*
    |--------------------------------------------------------------------------
    | PHILIPPINE TIME CONFIGURATION
    |--------------------------------------------------------------------------
    */

    const TIMEZONE = 'Asia/Manila';


    /*
    |--------------------------------------------------------------------------
    | SERVER SCHEDULE
    |--------------------------------------------------------------------------
    |
    | These are Unix timestamps.
    |
    | Unix timestamps are timezone-independent.
    |
    */

    const hasServerSchedule =
        @json($hasSchedule);

    const serverStartTimestamp =
        @json(
            $hasSchedule
                ? $controlStart->timestamp * 1000
                : null
        );

    const serverEndTimestamp =
        @json(
            $hasSchedule
                ? $controlEnd->timestamp * 1000
                : null
        );


    /*
    |--------------------------------------------------------------------------
    | ELEMENTS
    |--------------------------------------------------------------------------
    */

    const startInput =
        document.getElementById('control_start_at');

    const endInput =
        document.getElementById('control_end_at');

    const previewStart =
        document.getElementById('previewStart');

    const previewEnd =
        document.getElementById('previewEnd');

    const previewStatus =
        document.getElementById('previewStatus');

    const scheduleCountdownText =
        document.getElementById('scheduleCountdownText');

    const headerStartCountdown =
        document.getElementById('headerStartCountdown');

    const headerEndCountdown =
        document.getElementById('headerEndCountdown');

    const globalVotingNotice =
        document.getElementById('globalVotingNotice');



    /*
    |--------------------------------------------------------------------------
    | FORMAT PHILIPPINE DATE
    |--------------------------------------------------------------------------
    */

    function formatManilaDate(timestamp) {

        if (!timestamp) {

            return 'Not set';

        }


        return new Intl.DateTimeFormat(
            'en-US',
            {
                timeZone: TIMEZONE,
                year: 'numeric',
                month: 'long',
                day: 'numeric',
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit',
                hour12: true
            }
        ).format(
            new Date(timestamp)
        );

    }



    /*
    |--------------------------------------------------------------------------
    | FORMAT INPUT DATE
    |--------------------------------------------------------------------------
    |
    | datetime-local does NOT contain timezone information.
    |
    | We explicitly tell JavaScript that the entered value is Philippine
    | Time (+08:00).
    |
    */

    function manilaInputToTimestamp(value) {

        if (!value) {

            return NaN;

        }


        /*
        | Example:
        |
        | 2026-08-14T19:05
        |
        | becomes:
        |
        | 2026-08-14T19:05:00+08:00
        */

        const normalized =
            value.length === 16
                ? value + ':00'
                : value;


        const iso =
            normalized + '+08:00';


        return new Date(iso).getTime();

    }



    /*
    |--------------------------------------------------------------------------
    | FORMAT COUNTDOWN
    |--------------------------------------------------------------------------
    */

    function formatRemaining(milliseconds) {

        if (
            !Number.isFinite(milliseconds) ||
            milliseconds <= 0
        ) {

            return '00m 00s';

        }


        let totalSeconds =
            Math.floor(
                milliseconds / 1000
            );


        const days =
            Math.floor(
                totalSeconds / 86400
            );


        totalSeconds %= 86400;


        const hours =
            Math.floor(
                totalSeconds / 3600
            );


        totalSeconds %= 3600;


        const minutes =
            Math.floor(
                totalSeconds / 60
            );


        const seconds =
            totalSeconds % 60;


        let result = '';


        if (days > 0) {

            result +=
                days +
                'd ';

        }


        if (
            hours > 0 ||
            days > 0
        ) {

            result +=
                String(hours).padStart(2, '0') +
                'h ';

        }


        result +=
            String(minutes).padStart(2, '0') +
            'm ';


        result +=
            String(seconds).padStart(2, '0') +
            's';


        return result;

    }



    /*
    |--------------------------------------------------------------------------
    | SET STATUS
    |--------------------------------------------------------------------------
    */

    function setPreviewStatus(
        status,
        color
    ) {

        if (!previewStatus) {

            return;

        }


        previewStatus.textContent =
            status;


        previewStatus.style.color =
            color;

    }



    /*
    |--------------------------------------------------------------------------
    | UPDATE PREVIEW FROM INPUTS
    |--------------------------------------------------------------------------
    */

    function updateSchedulePreview() {

        if (
            !startInput ||
            !endInput
        ) {

            return;

        }


        const start =
            manilaInputToTimestamp(
                startInput.value
            );


        const end =
            manilaInputToTimestamp(
                endInput.value
            );


        if (
            !Number.isFinite(start) ||
            !Number.isFinite(end)
        ) {

            if (previewStart) {

                previewStart.textContent =
                    'Not set';

            }


            if (previewEnd) {

                previewEnd.textContent =
                    'Not set';

            }


            setPreviewStatus(
                'NOT SET',
                '#d99c00'
            );

            return;

        }


        if (previewStart) {

            previewStart.textContent =
                formatManilaDate(start);

        }


        if (previewEnd) {

            previewEnd.textContent =
                formatManilaDate(end);

        }


        const now =
            Date.now();


        if (end <= start) {

            setPreviewStatus(
                'INVALID',
                '#ef4444'
            );

            return;

        }


        if (now < start) {

            setPreviewStatus(
                'UPCOMING',
                '#d99c00'
            );

        } else if (
            now >= start &&
            now < end
        ) {

            setPreviewStatus(
                'LIVE',
                '#00a84f'
            );

        } else {

            setPreviewStatus(
                'ENDED',
                '#ef4444'
            );

        }

    }



    /*
    |--------------------------------------------------------------------------
    | INPUT EVENTS
    |--------------------------------------------------------------------------
    */

    if (startInput) {

        startInput.addEventListener(
            'input',
            updateSchedulePreview
        );

        startInput.addEventListener(
            'change',
            updateSchedulePreview
        );

    }


    if (endInput) {

        endInput.addEventListener(
            'input',
            updateSchedulePreview
        );

        endInput.addEventListener(
            'change',
            updateSchedulePreview
        );

    }


    updateSchedulePreview();



    /*
    |--------------------------------------------------------------------------
    | QUICK TEST
    |--------------------------------------------------------------------------
    |
    | IMPORTANT:
    |
    | We calculate NOW using the actual instant and then convert it to
    | Philippine Time before placing it inside datetime-local.
    |
    */

    function timestampToManilaInput(timestamp) {

        const date =
            new Date(timestamp);


        const parts =
            new Intl.DateTimeFormat(
                'en-CA',
                {
                    timeZone: TIMEZONE,
                    year: 'numeric',
                    month: '2-digit',
                    day: '2-digit',
                    hour: '2-digit',
                    minute: '2-digit',
                    hour12: false
                }
            ).formatToParts(date);


        const values = {};


        parts.forEach(function(part) {

            if (part.type !== 'literal') {

                values[part.type] =
                    part.value;

            }

        });


        return (
            values.year +
            '-' +
            values.month +
            '-' +
            values.day +
            'T' +
            values.hour +
            ':' +
            values.minute
        );

    }



    document
        .querySelectorAll('.quick-test-btn')
        .forEach(function(button) {

            button.addEventListener(
                'click',
                function() {

                    const minutes =
                        parseInt(
                            button.dataset.minutes,
                            10
                        );


                    const now =
                        Date.now();


                    const end =
                        now +
                        (
                            minutes *
                            60 *
                            1000
                        );


                    if (startInput) {

                        startInput.value =
                            timestampToManilaInput(
                                now
                            );

                    }


                    if (endInput) {

                        endInput.value =
                            timestampToManilaInput(
                                end
                            );

                    }


                    updateSchedulePreview();

                }
            );

        });



    /*
    |--------------------------------------------------------------------------
    | MAIN COUNTDOWN
    |--------------------------------------------------------------------------
    */

    function updateCountdown() {

        /*
        | No saved schedule
        */

        if (
            !hasServerSchedule ||
            !serverStartTimestamp ||
            !serverEndTimestamp
        ) {

            if (scheduleCountdownText) {

                scheduleCountdownText.innerHTML =
                    '<i class="fas fa-calendar-plus"></i> ' +
                    'Set a voting schedule above.';

                scheduleCountdownText.style.color =
                    '#d99c00';

            }


            return;

        }


        const now =
            Date.now();


        /*
        |--------------------------------------------------------------------------
        | UPCOMING
        |--------------------------------------------------------------------------
        */

        if (
            now <
            serverStartTimestamp
        ) {

            const remaining =
                serverStartTimestamp -
                now;


            const text =
                formatRemaining(
                    remaining
                );


            if (scheduleCountdownText) {

                scheduleCountdownText.innerHTML =
                    '<i class="fas fa-clock"></i> ' +
                    'Voting will start in ' +
                    '<strong>' +
                    text +
                    '</strong>';

                scheduleCountdownText.style.color =
                    '#d99c00';

            }


            if (headerStartCountdown) {

                headerStartCountdown.textContent =
                    text;

            }


            setPreviewStatus(
                'UPCOMING',
                '#d99c00'
            );


            return;

        }



        /*
        |--------------------------------------------------------------------------
        | LIVE
        |--------------------------------------------------------------------------
        */

        if (
            now >= serverStartTimestamp &&
            now < serverEndTimestamp
        ) {

            const remaining =
                serverEndTimestamp -
                now;


            const text =
                formatRemaining(
                    remaining
                );


            if (scheduleCountdownText) {

                scheduleCountdownText.innerHTML =
                    '<i class="fas fa-play-circle"></i> ' +
                    'Voting is <strong>LIVE</strong>. ' +
                    '<strong>' +
                    text +
                    '</strong> remaining.';

                scheduleCountdownText.style.color =
                    '#00a84f';

            }


            if (headerEndCountdown) {

                headerEndCountdown.textContent =
                    text;

            }


            setPreviewStatus(
                'LIVE',
                '#00a84f'
            );


            return;

        }



        /*
        |--------------------------------------------------------------------------
        | ENDED
        |--------------------------------------------------------------------------
        */

        if (
            now >= serverEndTimestamp
        ) {

            if (scheduleCountdownText) {

                scheduleCountdownText.innerHTML =
                    '<i class="fas fa-stop-circle"></i> ' +
                    'Voting has ended.';

                scheduleCountdownText.style.color =
                    '#ef4444';

            }


            setPreviewStatus(
                'ENDED',
                '#ef4444'
            );

        }

    }


    updateCountdown();


    setInterval(
        updateCountdown,
        1000
    );



    /*
    |--------------------------------------------------------------------------
    | START VOTING FORM
    |--------------------------------------------------------------------------
    */

    const startForm =
        document.getElementById(
            'startVotingForm'
        );


    const startButton =
        document.getElementById(
            'startVotingBtn'
        );


    if (startForm) {

        startForm.addEventListener(
            'submit',
            function(event) {

                if (
                    !startInput ||
                    !endInput
                ) {

                    return;

                }


                if (
                    !startInput.value ||
                    !endInput.value
                ) {

                    event.preventDefault();

                    alert(
                        'Please select both the Start date & time and End date & time.'
                    );

                    return;

                }


                /*
                |--------------------------------------------------------------------------
                | EXPLICIT PHILIPPINE TIME
                |--------------------------------------------------------------------------
                */

                const start =
                    manilaInputToTimestamp(
                        startInput.value
                    );


                const end =
                    manilaInputToTimestamp(
                        endInput.value
                    );


                if (
                    !Number.isFinite(start) ||
                    !Number.isFinite(end)
                ) {

                    event.preventDefault();

                    alert(
                        'Please enter valid Philippine date and time values.'
                    );

                    return;

                }


                if (end <= start) {

                    event.preventDefault();

                    alert(
                        'The End date & time must be later than the Start date & time.'
                    );

                    return;

                }


                /*
                |--------------------------------------------------------------------------
                | ALLOW A VERY SMALL CLOCK DIFFERENCE
                |--------------------------------------------------------------------------
                |
                | Do not reject a schedule merely because the seconds changed
                | while the administrator was clicking Start Voting.
                |
                */

                const now =
                    Date.now();


                const fiveSecondTolerance =
                    5000;


                if (
                    start <
                    now - fiveSecondTolerance
                ) {

                    event.preventDefault();

                    alert(
                        'The Start date & time is already in the past.\n\n' +
                        'Please select a future Philippine time or use the Quick Test Schedule.'
                    );

                    return;

                }


                const confirmed =
                    window.confirm(
                        'Schedule voting for ALL elections?\n\n' +
                        'Start: ' +
                        formatManilaDate(start) +
                        '\n' +
                        'End: ' +
                        formatManilaDate(end) +
                        '\n\n' +
                        'Philippine Time (Asia/Manila)'
                    );


                if (!confirmed) {

                    event.preventDefault();

                    return;

                }


                if (startButton) {

                    startButton.disabled =
                        true;

                    startButton.innerHTML =
                        '<i class="fas fa-spinner fa-spin"></i> Scheduling Voting...';

                }

            }
        );

    }



    /*
    |--------------------------------------------------------------------------
    | STOP VOTING
    |--------------------------------------------------------------------------
    */

    const stopForm =
        document.getElementById(
            'stopVotingForm'
        );


    const stopButton =
        document.getElementById(
            'stopVotingBtn'
        );


    if (stopForm) {

        stopForm.addEventListener(
            'submit',
            function(event) {

                const confirmed =
                    window.confirm(
                        'Are you sure you want to stop voting?\n\n' +
                        'This will immediately close voting for ALL elections.'
                    );


                if (!confirmed) {

                    event.preventDefault();

                    return;

                }


                if (stopButton) {

                    stopButton.disabled =
                        true;

                    stopButton.innerHTML =
                        '<i class="fas fa-spinner fa-spin"></i> Stopping Voting...';

                }

            }
        );

    }

});

</script>



{{-- ========================================================================
     CHART.JS
========================================================================= --}}

@if(!empty($chart_labels))

<script
    src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"
></script>

<script>

document.addEventListener(
    'DOMContentLoaded',
    function () {

        const canvas =
            document.getElementById(
                'electionChart'
            );


        if (!canvas) {

            return;

        }


        const labels =
            @json($chart_labels);


        const data =
            @json($chart_data);


        new Chart(
            canvas,
            {

                type: 'bar',

                data: {

                    labels: labels,

                    datasets: [

                        {

                            label: 'Votes',

                            data: data,

                            backgroundColor: [
                                'rgba(0,168,79,.75)',
                                'rgba(217,156,0,.75)',
                                'rgba(31,191,138,.75)',
                                'rgba(122,147,54,.75)'
                            ],

                            borderColor: [
                                '#00a84f',
                                '#d99c00',
                                '#1fbf8a',
                                '#7a9336'
                            ],

                            borderWidth: 2,

                            borderRadius: 6

                        }

                    ]

                },


                options: {

                    responsive: true,

                    maintainAspectRatio: false,


                    plugins: {

                        legend: {

                            display: false

                        },


                        tooltip: {

                            callbacks: {

                                label:
                                    function (context) {

                                        return (
                                            ' ' +
                                            context.parsed.y +
                                            ' vote(s)'
                                        );

                                    }

                            }

                        }

                    },


                    scales: {

                        y: {

                            beginAtZero: true,

                            ticks: {

                                precision: 0

                            }

                        }

                    }

                }

            }
        );

    }
);

</script>

@endif

@endsection