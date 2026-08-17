<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <meta
        name="csrf-token"
        content="{{ csrf_token() }}"
    >

    <title>Cast Your Vote - Online Voting System</title>

    <link
        rel="stylesheet"
        href="{{ asset('css/style.css') }}"
    >

    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"
    >

    <style>

        /* ============================================================
           PAGE
        ============================================================ */

        body.voter-voting-body {
            margin: 0;
        }

        .voting-page {
            align-items: center;
            min-height: 100vh;
            padding: 30px 15px;
            box-sizing: border-box;
        }

        .voting-card {
            width: 100%;
            max-width: 820px;
            margin: 0 auto;
            border: 2px solid var(--green);
            animation: voting-card-border 3s ease-in-out infinite;
        }

        @keyframes voting-card-border {

            0%,
            100% {
                border-color: var(--green);
                box-shadow:
                    0 14px 40px rgba(0, 200, 83, .30);
            }

            50% {
                border-color: var(--yellow);
                box-shadow:
                    0 14px 40px rgba(255, 215, 0, .32);
            }

        }


        /* ============================================================
           HEADER
        ============================================================ */

        .voting-title {
            text-align: center;
            margin-bottom: 30px;
        }

        .voting-title h1 {
            margin: 0 0 6px;
            font-size: 1.55rem;
        }

        .voting-title p {
            margin: 0;
            color: var(--gray);
        }


        /* ============================================================
           ANNOUNCEMENT
        ============================================================ */

        .announcement {
            text-align: center;
            padding: 24px;
            border-radius: var(--radius);
            background: var(--surface-3);
            border: 1px solid var(--border-soft);
        }

        .announcement.live {
            background: rgba(0, 200, 83, .08);
            border-color: rgba(0, 200, 83, .40);
        }

        .announcement.upcoming {
            background: rgba(255, 215, 0, .08);
            border-color: rgba(255, 215, 0, .40);
        }

        .announcement.ended {
            background: rgba(255, 82, 82, .08);
            border-color: rgba(255, 82, 82, .35);
        }

        .announcement h2 {
            margin-top: 0;
        }


        /* ============================================================
           SCHEDULE
        ============================================================ */

        .schedule {
            margin-top: 18px;
            font-size: 14px;
            color: var(--text-soft);
        }

        .schedule strong {
            color: var(--green-light);
        }


        /* ============================================================
           COUNTDOWN
        ============================================================ */

        .countdown-title {
            margin-top: 25px;
            font-weight: bold;
            font-size: 18px;
        }

        .countdown {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 10px;
            margin: 18px 0;
        }

        .count-box {
            background: var(--surface-2);
            border-radius: var(--radius);
            padding: 15px 8px;
            border: 1px solid var(--border-soft);
        }

        .count-number {
            display: block;
            font-size: 30px;
            font-weight: bold;
        }

        .count-label {
            display: block;
            margin-top: 5px;
            font-size: 12px;
            color: var(--gray);
        }


        /* ============================================================
           ERRORS / SUCCESS
        ============================================================ */

        .error-box {
            margin-bottom: 20px;
            padding: 14px;
            border-radius: 10px;
            background: rgba(255, 82, 82, .12);
            color: #ff8a80;
            border-left: 5px solid #ff5252;
            text-align: left;
        }

        .success-box {
            margin-bottom: 20px;
            padding: 14px;
            border-radius: 10px;
            background: rgba(0, 200, 83, .12);
            color: var(--green-light);
            border-left: 5px solid var(--green);
        }


        /* ============================================================
           BALLOT
        ============================================================ */

        .ballot {
            margin-top: 28px;
            text-align: left;
        }


        /*
        |--------------------------------------------------------------------------
        | POSITION CARD
        |--------------------------------------------------------------------------
        |
        | IMPORTANT:
        |
        | The position is now the main section.
        |
        | Example:
        |
        | PRESIDENT
        | Select your candidate
        | Choose 1
        |
        | Edrian Panteras
        | Party List: CONNECT PARTYLIST
        | #15
        |
        | Christian Dave V. Ceda
        | Party List: BYTE PARTYLIST
        |
        */

        .position-section {
            margin: 0 0 22px;
            padding: 0;
            border: 1px solid var(--border-soft);
            border-radius: 16px;
            background: var(--surface-3);
            overflow: hidden;
            box-shadow: var(--shadow-sm);
        }


        /* ============================================================
           POSITION HEADER
        ============================================================ */

        .position-header {
            padding: 20px 22px;
            background: var(--surface-2);
            border-bottom: 1px solid var(--border-soft);
        }

        .position-name {
            margin: 0;
            color: var(--text-main);
            font-size: 1.35rem;
            font-weight: 800;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .position-name i {
            color: var(--green-light);
        }

        .position-instruction {
            margin: 8px 0 0;
            color: var(--text-soft);
            font-size: 14px;
        }

        .position-limit {
            display: inline-block;
            margin-top: 12px;
            padding: 6px 12px;
            border-radius: 999px;
            background: rgba(250, 204, 21, .12);
            border: 1px solid rgba(250, 204, 21, .30);
            color: #facc15;
            font-size: 12px;
            font-weight: 700;
        }


        /* ============================================================
           CANDIDATE LIST
        ============================================================ */

        .candidate-list {
            padding: 8px 18px 18px;
        }


        /* ============================================================
           CANDIDATE OPTION
        ============================================================ */

        .candidate-option {
            position: relative;

            display: flex;
            align-items: center;

            gap: 14px;

            margin-top: 10px;
            padding: 16px;

            border: 1px solid var(--border-soft);
            border-radius: 12px;

            background: var(--surface-2);

            cursor: pointer;

            transition:
                background .20s ease,
                border-color .20s ease,
                transform .20s ease,
                box-shadow .20s ease;
        }

        .candidate-option:hover {
            background: rgba(34, 197, 94, .07);
            border-color: rgba(34, 197, 94, .55);
            transform: translateY(-1px);
        }

        .candidate-option:has(input:checked) {
            background: rgba(0, 200, 83, .10);
            border-color: var(--green);
            box-shadow:
                0 0 0 2px rgba(0, 200, 83, .10);
        }


        /* ============================================================
           RADIO / CHECKBOX
        ============================================================ */

        .candidate-option input {
            width: 20px;
            height: 20px;
            flex: 0 0 auto;
            accent-color: var(--green);
            cursor: pointer;
        }


        /* ============================================================
           CANDIDATE INFORMATION
        ============================================================ */

        .candidate-information {
            min-width: 0;
            flex: 1;
        }

        .candidate-name {
            display: block;
            color: var(--text-main);
            font-size: 16px;
            font-weight: 800;
            line-height: 1.3;
        }

        .candidate-party {
            display: block;
            margin-top: 5px;
            color: var(--gray);
            font-size: 13px;
        }

        .candidate-party strong {
            color: var(--text-soft);
        }


        /* ============================================================
           CANDIDATE NUMBER
        ============================================================ */

        .candidate-number {
            flex: 0 0 auto;

            min-width: 48px;

            padding: 7px 10px;

            text-align: center;

            border-radius: 9px;

            background: rgba(255, 215, 0, .10);
            border: 1px solid rgba(255, 215, 0, .30);

            color: #facc15;

            font-size: 13px;
            font-weight: 800;
        }


        /* ============================================================
           EMPTY BALLOT
        ============================================================ */

        .empty-ballot {
            padding: 25px;
            text-align: center;
            color: var(--gray);
        }


        /* ============================================================
           SUBMIT BUTTON
        ============================================================ */

        .ballot .button-vote {
            display: flex;

            width: min(100%, 320px);

            margin: 28px auto 0;

            padding: 15px 22px;

            font-size: 15px;
        }


        /* ============================================================
           BUTTONS
        ============================================================ */

        .button {
            display: inline-flex;
            align-items: center;
            justify-content: center;

            gap: 8px;

            margin-top: 20px;

            padding: 13px 20px;

            border-radius: var(--radius);

            text-decoration: none;

            border: 0;

            cursor: pointer;

            font-weight: 700;

            font-family: var(--font);

            transition: all .25s ease;
        }

        .button:hover {
            transform: translateY(-2px);
        }

        .button-login {
            background: var(--surface-3);
            color: var(--text-main);
            border: 1px solid var(--green);
        }

        .button-vote {
            background: var(--gradient-main);
            color: var(--black);
            box-shadow: var(--shadow-sm);
        }


        /* ============================================================
           MODAL
        ============================================================ */

        .selection-modal {
            position: fixed;
            inset: 0;

            z-index: 9999;

            display: none;

            align-items: center;
            justify-content: center;

            padding: 20px;

            background: rgba(5, 10, 20, .72);

            backdrop-filter: blur(6px);
        }

        .selection-modal.is-open {
            display: flex;
        }

        .selection-modal-card {
            width: min(100%, 400px);

            padding: 28px;

            text-align: center;

            border: 1px solid var(--border-soft);
            border-radius: var(--radius-lg);

            background: var(--surface-2);

            box-shadow:
                0 14px 40px rgba(0, 0, 0, .6);
        }

        .selection-modal-icon {
            width: 62px;
            height: 62px;

            margin: 0 auto 14px;

            display: grid;
            place-items: center;

            border-radius: 50%;

            color: #facc15;

            background: rgba(250, 204, 21, .14);

            font-size: 27px;
        }

        .selection-modal-card h2 {
            margin: 0 0 8px;
            font-size: 22px;
        }

        .selection-modal-card p {
            margin: 0 0 20px;
            color: var(--text-soft);
            line-height: 1.55;
        }


        /* ============================================================
           MOBILE
        ============================================================ */

        @media (max-width: 600px) {

            .voting-page {
                padding: 15px;
            }

            .voting-card {
                padding: 22px;
            }

            .countdown {
                grid-template-columns: repeat(2, 1fr);
            }

            .announcement {
                padding: 20px 14px;
            }

            .count-number {
                font-size: 25px;
            }

            .position-header {
                padding: 18px 16px;
            }

            .candidate-list {
                padding: 8px 12px 14px;
            }

            .candidate-option {
                padding: 14px 12px;
                gap: 10px;
            }

            .candidate-name {
                font-size: 15px;
            }

            .candidate-number {
                min-width: 42px;
                padding: 6px 7px;
            }

        }

    </style>

</head>


<body class="auth-body voter-voting-body">


<div class="auth-wrapper voting-page">

    <div class="auth-card voting-card animate-in">


        <!-- =========================================================
             HEADER
        ========================================================== -->

        <div class="voting-title">

            <div class="auth-logo">
                <i class="fas fa-vote-yea"></i>
            </div>

            <h1>Online Voting</h1>

            <p>
                Welcome,
                {{ trim(($first_name ?? '') . ' ' . ($last_name ?? '')) ?: 'Voter' }}
            </p>

        </div>


        <!-- =========================================================
             SERVER STATE
        ========================================================== -->

        @php

            $votingStatus = $voting_status ?? 'unscheduled';

            $votingOpen = (bool) ($voting_open ?? false);

            $hasVoted = (bool) ($has_voted ?? false);

            $startIso = $voting_start ?? null;

            $endIso = $voting_end ?? null;

            $oldCandidates = old('candidate_id', []);

            if (!is_array($oldCandidates)) {
                $oldCandidates = [];
            }

        @endphp


        <!-- =========================================================
             ERRORS
        ========================================================== -->

        @if ($errors->any())

            <div class="error-box">

                @foreach ($errors->all() as $error)

                    <div>
                        {{ $error }}
                    </div>

                @endforeach

            </div>

        @endif


        <!-- =========================================================
             ALREADY VOTED
        ========================================================== -->

        @if ($hasVoted)

            <div class="announcement">

                <h2>
                    <i class="fas fa-circle-check"></i>
                    Vote Already Submitted
                </h2>

                <p>
                    You have already submitted your ballot.
                </p>

                <a
                    href="{{ route('voter.result') }}"
                    class="button button-vote"
                >
                    <i class="fas fa-chart-column"></i>
                    View Results
                </a>

            </div>


        <!-- =========================================================
             LIVE VOTING
        ========================================================== -->

        @elseif ($votingOpen)

            <div
                id="votingAnnouncement"
                class="announcement live"
            >

                <h2>
                    <i class="fas fa-circle-check"></i>
                    Voting is LIVE
                </h2>

                <p>
                    Select your candidate for each position.
                </p>


                @if ($startIso)

                    <div class="schedule">

                        <strong>Started:</strong>

                        <span>
                            {{ $voting_start_label ?? '' }}
                        </span>

                    </div>

                @endif


                @if ($endIso)

                    <div class="schedule">

                        <strong>Ends:</strong>

                        <span>
                            {{ $voting_end_label ?? '' }}
                        </span>

                    </div>

                @endif


                <!-- =================================================
                     BALLOT
                ================================================== -->

                @if (!empty($candidates))

                    <form
                        method="POST"
                        action="{{ route('voter.vote') }}"
                        class="ballot"
                        id="ballotForm"
                    >

                        @csrf


                        <!-- =================================================
                             POSITION-FIRST BALLOT
                        ==================================================

                        IMPORTANT:

                        We loop through POSITIONS first.

                        This means:

                        President
                            Edrian Panteras
                            CONNECT PARTYLIST
                            #15

                            Christian Dave V. Ceda
                            BYTE PARTYLIST

                        Vice President
                            Candidate A
                            Candidate B

                        etc.

                        The election name is displayed with each candidate
                        instead of creating a separate election section.
                        ================================================== -->


                        @foreach ($positions as $position)

                            @php

                                $positionId = $position->position_id;

                                $maxVotes = max(
                                    1,
                                    (int) ($position->max_votes ?? 1)
                                );

                                $positionCandidates = [];

                                /*
                                 * Collect every candidate belonging to
                                 * this position from every election.
                                 */
                                foreach ($elections as $ballotElection) {

                                    $electionId = $ballotElection->election_id;

                                    $electionCandidates =
                                        $candidates[$electionId] ?? [];

                                    $theseCandidates =
                                        $electionCandidates[$positionId] ?? [];

                                    foreach ($theseCandidates as $candidate) {

                                        /*
                                         * Attach the election name so
                                         * the voter knows which election
                                         * the candidate belongs to.
                                         */
                                        $candidate->display_election_name =
                                            $ballotElection->election_name;

                                        $positionCandidates[] = $candidate;

                                    }

                                }

                            @endphp


                            @if (!empty($positionCandidates))

                                <section
                                    class="position-section"
                                    data-max="{{ $maxVotes }}"
                                    data-position="{{ $positionId }}"
                                >


                                    <!-- =====================================
                                         POSITION HEADER
                                    ====================================== -->

                                    <div class="position-header">

                                        <h2 class="position-name">

                                            <i class="fas fa-landmark"></i>

                                            {{ $position->position_name }}

                                        </h2>

                                        <p class="position-instruction">
                                            Select your candidate
                                        </p>

                                        <span class="position-limit">

                                            <i class="fas fa-check"></i>

                                            Choose
                                            {{ $maxVotes }}

                                        </span>

                                    </div>


                                    <!-- =====================================
                                         CANDIDATES
                                    ====================================== -->

                                    <div class="candidate-list">


                                        @foreach ($positionCandidates as $candidate)

                                            <label class="candidate-option">


                                                <!--
                                                Keep checkbox because your
                                                backend currently expects:

                                                candidate_id[]

                                                The JavaScript will enforce
                                                max_votes.
                                                -->

                                                <input
                                                    type="checkbox"
                                                    name="candidate_id[]"
                                                    value="{{ $candidate->candidate_id }}"

                                                    data-position="{{ $positionId }}"

                                                    {{ in_array(
                                                        (string) $candidate->candidate_id,
                                                        array_map('strval', $oldCandidates),
                                                        true
                                                    ) ? 'checked' : '' }}
                                                >


                                                <!-- =================================
                                                     CANDIDATE INFORMATION
                                                ================================== -->

                                                <span class="candidate-information">


                                                    <span class="candidate-name">

                                                        {{ $candidate->candidate_name }}

                                                    </span>


                                                    <span class="candidate-party">

                                                        <strong>Party List:</strong>

                                                        {{ $candidate->party_list ?: 'Independent' }}

                                                    </span>


                                                    @if (!empty($candidate->display_election_name))

                                                        <span class="candidate-party">

                                                            <strong>Election:</strong>

                                                            {{ $candidate->display_election_name }}

                                                        </span>

                                                    @endif


                                                </span>


                                                <!-- =================================
                                                     CANDIDATE NUMBER
                                                ================================== -->

                                                @if (
                                                    isset($candidate->candidate_number)
                                                    && $candidate->candidate_number !== null
                                                    && $candidate->candidate_number !== ''
                                                )

                                                    <span class="candidate-number">

                                                        #{{ $candidate->candidate_number }}

                                                    </span>

                                                @elseif (
                                                    isset($candidate->number)
                                                    && $candidate->number !== null
                                                    && $candidate->number !== ''
                                                )

                                                    <span class="candidate-number">

                                                        #{{ $candidate->number }}

                                                    </span>

                                                @endif


                                            </label>

                                        @endforeach


                                    </div>

                                </section>

                            @endif

                        @endforeach


                        <!-- =================================================
                             NO CANDIDATES
                        ================================================== -->

                        @if (
                            empty($positions) ||
                            collect($positions)->every(function ($position) use ($elections, $candidates) {

                                foreach ($elections as $ballotElection) {

                                    $electionCandidates =
                                        $candidates[$ballotElection->election_id] ?? [];

                                    if (
                                        !empty(
                                            $electionCandidates[$position->position_id]
                                            ?? []
                                        )
                                    ) {
                                        return false;
                                    }

                                }

                                return true;

                            })
                        )

                            <div class="empty-ballot">

                                <i class="fas fa-box-open"></i>

                                <p>
                                    No candidates are available on the ballot yet.
                                </p>

                            </div>

                        @endif


                        <!-- =================================================
                             SUBMIT
                        ================================================== -->

                        @if (!empty($candidates))

                            <button
                                type="submit"
                                class="button button-vote"
                            >

                                <i class="fas fa-paper-plane"></i>

                                Submit My Vote

                            </button>

                        @endif


                    </form>

                @else

                    <div class="empty-ballot">

                        <i class="fas fa-box-open"></i>

                        <p>
                            No candidates are available on the ballot yet.
                        </p>

                    </div>

                @endif

            </div>


        <!-- =========================================================
             UPCOMING
        ========================================================== -->

        @elseif ($votingStatus === 'upcoming')

            <div
                id="votingAnnouncement"
                class="announcement upcoming"
            >

                <h2>
                    Voting Announcement
                </h2>

                <p>
                    Voting has not started yet.
                    Please wait for the announcement and be ready
                    to vote when the election opens.
                </p>


                <div class="countdown-title">
                    Voting starts in
                </div>


                <div
                    id="countdown"
                    class="countdown"
                    data-start="{{ $startIso ?? '' }}"
                    data-end="{{ $endIso ?? '' }}"
                >

                    <div class="count-box">

                        <span
                            id="days"
                            class="count-number"
                        >
                            00
                        </span>

                        <span class="count-label">
                            Days
                        </span>

                    </div>


                    <div class="count-box">

                        <span
                            id="hours"
                            class="count-number"
                        >
                            00
                        </span>

                        <span class="count-label">
                            Hours
                        </span>

                    </div>


                    <div class="count-box">

                        <span
                            id="minutes"
                            class="count-number"
                        >
                            00
                        </span>

                        <span class="count-label">
                            Minutes
                        </span>

                    </div>


                    <div class="count-box">

                        <span
                            id="seconds"
                            class="count-number"
                        >
                            00
                        </span>

                        <span class="count-label">
                            Seconds
                        </span>

                    </div>

                </div>


                @if ($startIso)

                    <div class="schedule">

                        <strong>Voting starts:</strong>

                        <span>
                            {{ $voting_start_label ?? '' }}
                        </span>

                    </div>

                @endif

            </div>


        <!-- =========================================================
             ENDED
        ========================================================== -->

        @elseif ($votingStatus === 'ended')

            <div
                id="votingAnnouncement"
                class="announcement ended"
            >

                <h2>
                    Voting has ended
                </h2>

                <p>
                    Voting has already ended.
                    Thank you for your participation.
                </p>

            </div>


        <!-- =========================================================
             UNSCHEDULED
        ========================================================== -->

        @else

            <div
                id="votingAnnouncement"
                class="announcement"
            >

                <h2>
                    Voting has not started yet
                </h2>

                <p>
                    Please wait for the administrator to schedule
                    the election.
                </p>

            </div>

        @endif


        <!-- =========================================================
             LOGOUT
        ========================================================== -->

        <div style="text-align:center;">

            <form
                method="POST"
                action="{{ route('logout') }}"
            >

                @csrf

                <button
                    type="submit"
                    class="button button-login"
                >

                    <i class="fas fa-right-from-bracket"></i>

                    Logout

                </button>

            </form>

        </div>


    </div>

</div>


<!-- ================================================================
     SELECTION MODAL
================================================================ -->

<div
    id="selectionModal"
    class="selection-modal"
    role="dialog"
    aria-modal="true"
    aria-labelledby="selectionModalTitle"
>

    <div class="selection-modal-card">

        <div class="selection-modal-icon">

            <i class="fas fa-hand-pointer"></i>

        </div>

        <h2 id="selectionModalTitle">
            Choose a candidate
        </h2>

        <p id="selectionModalMessage">
            Please choose at least one candidate before submitting your vote.
        </p>

        <button
            type="button"
            id="selectionModalClose"
            class="button button-vote"
        >
            Continue Voting
        </button>

    </div>

</div>


<script>

(function () {

    'use strict';


    /* ================================================================
       COUNTDOWN
    ================================================================ */

    const countdown =
        document.getElementById('countdown');

    const days =
        document.getElementById('days');

    const hours =
        document.getElementById('hours');

    const minutes =
        document.getElementById('minutes');

    const seconds =
        document.getElementById('seconds');


    if (countdown) {

        const startString =
            countdown.dataset.start || '';

        const endString =
            countdown.dataset.end || '';


        if (startString) {

            const startTime =
                new Date(startString).getTime();

            const endTime =
                endString
                    ? new Date(endString).getTime()
                    : null;


            if (!Number.isNaN(startTime)) {


                function pad(value) {

                    return String(value).padStart(2, '0');

                }


                function updateCountdown() {

                    const now =
                        Date.now();

                    const distance =
                        startTime - now;


                    /*
                    |--------------------------------------------------------------------------
                    | START TIME REACHED
                    |--------------------------------------------------------------------------
                    */

                    if (distance <= 0) {

                        days.textContent = '00';
                        hours.textContent = '00';
                        minutes.textContent = '00';
                        seconds.textContent = '00';


                        setTimeout(function () {

                            window.location.reload();

                        }, 500);


                        return;

                    }


                    const totalSeconds =
                        Math.floor(distance / 1000);

                    const totalMinutes =
                        Math.floor(totalSeconds / 60);

                    const totalHours =
                        Math.floor(totalMinutes / 60);

                    const totalDays =
                        Math.floor(totalHours / 24);


                    const remainingHours =
                        totalHours % 24;

                    const remainingMinutes =
                        totalMinutes % 60;

                    const remainingSeconds =
                        totalSeconds % 60;


                    days.textContent =
                        pad(totalDays);

                    hours.textContent =
                        pad(remainingHours);

                    minutes.textContent =
                        pad(remainingMinutes);

                    seconds.textContent =
                        pad(remainingSeconds);

                }


                updateCountdown();


                const timer =
                    setInterval(
                        updateCountdown,
                        1000
                    );


                /*
                |--------------------------------------------------------------------------
                | RELOAD WHEN VOTING ENDS
                |--------------------------------------------------------------------------
                */

                if (
                    endTime &&
                    !Number.isNaN(endTime)
                ) {

                    const untilEnd =
                        endTime - Date.now();


                    if (untilEnd > 0) {

                        setTimeout(function () {

                            clearInterval(timer);

                            window.location.reload();

                        }, untilEnd + 1000);

                    }

                }

            }

        }

    }


    /* ================================================================
       SELECTION MODAL
    ================================================================ */

    const selectionModal =
        document.getElementById('selectionModal');

    const selectionModalTitle =
        document.getElementById('selectionModalTitle');

    const selectionModalMessage =
        document.getElementById('selectionModalMessage');

    const selectionModalClose =
        document.getElementById('selectionModalClose');


    function showSelectionModal(
        title,
        message
    ) {

        if (!selectionModal) {
            return;
        }


        selectionModalTitle.textContent =
            title;

        selectionModalMessage.textContent =
            message;

        selectionModal.classList.add(
            'is-open'
        );


        if (selectionModalClose) {

            selectionModalClose.focus();

        }

    }


    function closeSelectionModal() {

        if (selectionModal) {

            selectionModal.classList.remove(
                'is-open'
            );

        }

    }


    if (selectionModalClose) {

        selectionModalClose.addEventListener(
            'click',
            closeSelectionModal
        );

    }


    if (selectionModal) {

        selectionModal.addEventListener(
            'click',
            function (event) {

                if (
                    event.target ===
                    selectionModal
                ) {

                    closeSelectionModal();

                }

            }
        );

    }


    /* ================================================================
       POSITION VOTE LIMIT
    ================================================================ */

    document
        .querySelectorAll('.position-section')
        .forEach(function (positionSection) {


            const limit =
                Number(
                    positionSection.dataset.max || 1
                );


            const options =
                positionSection.querySelectorAll(
                    'input[type="checkbox"]'
                );


            options.forEach(function (option) {


                option.addEventListener(
                    'change',
                    function () {


                        const selected =
                            positionSection.querySelectorAll(
                                'input[type="checkbox"]:checked'
                            );


                        if (
                            selected.length >
                            limit
                        ) {

                            option.checked =
                                false;


                            showSelectionModal(
                                'Selection limit reached',
                                'You may choose up to ' +
                                limit +
                                ' candidate(s) for ' +
                                positionSection
                                    .querySelector('.position-name')
                                    .textContent
                                    .trim() +
                                '.'
                            );

                        }

                    }
                );

            });

        });


    /* ================================================================
       BALLOT SUBMISSION VALIDATION
    ================================================================ */

    const ballotForm =
        document.getElementById('ballotForm');


    if (ballotForm) {


        ballotForm.addEventListener(
            'submit',
            function (event) {


                /*
                |--------------------------------------------------------------------------
                | Check whether at least one candidate
                | has been selected.
                |--------------------------------------------------------------------------
                */

                const selectedCandidates =
                    ballotForm.querySelectorAll(
                        'input[name="candidate_id[]"]:checked'
                    );


                if (
                    selectedCandidates.length === 0
                ) {

                    event.preventDefault();


                    showSelectionModal(
                        'Choose a candidate',
                        'Please choose at least one candidate before submitting your vote.'
                    );


                    return;

                }


                /*
                |--------------------------------------------------------------------------
                | Validate each position.
                |
                | This prevents selecting more candidates
                | than the configured max_votes.
                |--------------------------------------------------------------------------
                */

                let invalidPosition = null;


                document
                    .querySelectorAll('.position-section')
                    .forEach(function (positionSection) {


                        if (invalidPosition) {
                            return;
                        }


                        const limit =
                            Number(
                                positionSection.dataset.max || 1
                            );


                        const selected =
                            positionSection.querySelectorAll(
                                'input[type="checkbox"]:checked'
                            );


                        if (
                            selected.length >
                            limit
                        ) {

                            invalidPosition =
                                positionSection;

                        }

                    });


                if (invalidPosition) {

                    event.preventDefault();


                    const positionName =
                        invalidPosition
                            .querySelector('.position-name')
                            .textContent
                            .trim();


                    const limit =
                        Number(
                            invalidPosition.dataset.max || 1
                        );


                    showSelectionModal(
                        'Selection limit reached',
                        'You may choose up to ' +
                        limit +
                        ' candidate(s) for ' +
                        positionName +
                        '.'
                    );


                    return;

                }

            }
        );

    }


})();

</script>


</body>

</html>