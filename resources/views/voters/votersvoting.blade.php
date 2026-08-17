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

        body.voter-voting-body {
            margin: 0;
        }

        .voting-page {
            align-items: center;
        }

        .voting-card {
            max-width: 760px;
            margin: 0;
            border: 2px solid var(--green);
            animation: voting-card-border 3s ease-in-out infinite;
        }

        @keyframes voting-card-border {
            0%, 100% {
                border-color: var(--green);
                box-shadow: 0 14px 40px rgba(0, 200, 83, .35);
            }
            50% {
                border-color: var(--yellow);
                box-shadow: 0 14px 40px rgba(255, 215, 0, .38);
            }
        }

        .voting-title {
            text-align: center;
            margin-bottom: 28px;
        }

        .voting-title h1 {
            margin: 0 0 6px;
            font-size: 1.5rem;
        }

        .voting-title p {
            margin: 0;
            color: var(--gray);
        }

        .announcement {
            text-align: center;
            padding: 24px;
            border-radius: var(--radius);
            background: var(--surface-3);
            border: 1px solid var(--border-soft);
        }

        .announcement.live {
            background: rgba(0, 200, 83, .10);
            border-color: rgba(0, 200, 83, .45);
        }

        .announcement.upcoming {
            background: rgba(255, 215, 0, .10);
            border-color: rgba(255, 215, 0, .45);
        }

        .announcement.ended {
            background: rgba(255, 82, 82, .08);
            border-color: rgba(255, 82, 82, .35);
        }

        .announcement h2 {
            margin-top: 0;
        }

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

        .schedule {
            margin-top: 20px;
            font-size: 15px;
            color: var(--text-soft);
        }

        .schedule strong {
            color: var(--green-light);
        }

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

        .button:hover { transform: translateY(-2px); }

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

        .error-box {
            margin-bottom: 20px;
            padding: 14px;
            border-radius: 10px;
            background: rgba(255, 82, 82, .12);
            color: #ff8a80;
            border-left: 5px solid #ff5252;
        }

        .ballot {
            margin-top: 22px;
            text-align: left;
            display: block;
        }

        .ballot-election {
            margin-top: 18px;
            padding-top: 18px;
            border-top: 1px solid var(--border-soft);
        }

        .ballot-election-title {
            margin: 0 0 12px;
            color: var(--green-light);
            font-size: 1rem;
        }

        .ballot-election-positions {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
        }

        .ballot-position {
            min-width: 0;
            margin: 0;
            padding: 16px;
            background: var(--surface-3);
            border: 1px solid var(--border-soft);
            border-radius: var(--radius);
            transition: border-color .2s ease, box-shadow .2s ease;
        }

        .ballot-position:hover {
            border-color: rgba(34, 197, 94, .55);
            box-shadow: var(--shadow-sm);
        }

        .ballot-position legend {
            width: 100%;
            padding: 0 0 10px;
            color: var(--text-main);
            border-bottom: 1px solid var(--border-soft);
        }

        .candidate-option {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 6px;
            border-top: 1px solid var(--border-soft);
            cursor: pointer;
            border-radius: 10px;
            transition: background .2s ease;
        }

        .candidate-option:hover { background: rgba(34, 197, 94, .08); }

        .candidate-option:first-of-type {
            border-top: 0;
        }

        .candidate-option input {
            width: 18px;
            height: 18px;
        }

        .candidate-party {
            color: var(--gray);
            font-size: 13px;
            display: block;
            margin-top: 2px;
        }

        .limit-note {
            color: var(--yellow);
            font-size: 13px;
        }

        .success-box {
            margin-bottom: 20px;
            padding: 14px;
            border-radius: 10px;
            background: rgba(0, 200, 83, .12);
            color: var(--green-light);
            border-left: 5px solid var(--green);
        }

        .ballot .button-vote {
            display: flex;
            margin-right: auto;
            margin-left: auto;
            min-width: min(100%, 280px);
            margin-top: 22px;
        }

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

        .selection-modal.is-open { display: flex; }

        .selection-modal-card {
            width: min(100%, 400px);
            padding: 28px;
            text-align: center;
            border: 1px solid var(--border-soft);
            border-radius: var(--radius-lg);
            background: var(--surface-2);
            box-shadow: 0 14px 40px rgba(0, 0, 0, .6);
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

        .selection-modal-card h2 { margin: 0 0 8px; font-size: 22px; }
        .selection-modal-card p { margin: 0 0 20px; color: var(--text-soft); line-height: 1.55; }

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

            .ballot-election-positions { grid-template-columns: 1fr; }

            .announcement { padding: 20px 14px; }

            .count-number {
                font-size: 25px;
            }

        }

    </style>

</head>

<body class="auth-body voter-voting-body">

<div class="auth-wrapper voting-page">

    <div class="auth-card voting-card animate-in">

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


        {{-- =====================================================
             SERVER STATE
             ===================================================== --}}

        @php

            $votingStatus = $voting_status ?? 'unscheduled';

            $votingOpen = (bool) ($voting_open ?? false);

            $hasVoted = (bool) ($has_voted ?? false);

            $startIso = $voting_start ?? null;

            $endIso = $voting_end ?? null;

        @endphp


        {{-- =====================================================
             ERRORS
             ===================================================== --}}

        @if ($errors->any())

            <div class="error-box">

                @foreach ($errors->all() as $error)

                    <div>
                        {{ $error }}
                    </div>

                @endforeach

            </div>

        @endif


        {{-- =====================================================
             ALREADY VOTED
             ===================================================== --}}

        @if ($hasVoted)

            <div class="announcement">

                <h2>Vote Already Submitted</h2>

                <p>
                    You have already submitted your ballot.
                </p>

                <a
                    href="{{ route('voter.result') }}"
                    class="button button-vote"
                >
                    View Results
                </a>

            </div>


        {{-- =====================================================
             LIVE
             ===================================================== --}}

        @elseif ($votingOpen)

            <div
                id="votingAnnouncement"
                class="announcement live"
            >

                <h2>Voting is LIVE</h2>

                <p>
                    The election is currently open.
                    You may cast your vote now.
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


                @if (!empty($candidates))

                    <form method="POST" action="{{ route('voter.vote') }}" class="ballot">

                        @csrf

                        @foreach ($elections as $ballotElection)

                            @php
                                $electionCandidates = $candidates[$ballotElection->election_id] ?? [];
                            @endphp

                            @if (!empty($electionCandidates))

                                <section class="ballot-election">

                                    <h3 class="ballot-election-title">
                                        <i class="fas fa-square-poll-vertical"></i>
                                        {{ $ballotElection->election_name }}
                                    </h3>

                                    <div class="ballot-election-positions">

                                        @foreach ($positions as $position)

                                            @php
                                                $positionCandidates = $electionCandidates[$position->position_id] ?? [];
                                                $maxVotes = max(1, (int) ($position->max_votes ?? 1));
                                            @endphp

                                            @if (!empty($positionCandidates))

                                                <fieldset class="ballot-position" data-max="{{ $maxVotes }}">

                                                    <legend>
                                                        <strong>{{ $position->position_name }}</strong>
                                                        <span class="limit-note">(choose up to {{ $maxVotes }})</span>
                                                    </legend>

                                                    @foreach ($positionCandidates as $candidate)

                                                        <label class="candidate-option">

                                                            <input
                                                                type="checkbox"
                                                                name="candidate_id[]"
                                                                value="{{ $candidate->candidate_id }}"
                                                                {{ in_array((string) $candidate->candidate_id, old('candidate_id', []), true) ? 'checked' : '' }}
                                                            >

                                                            <span>
                                                                <strong>{{ $candidate->candidate_name }}</strong>
                                                                <span class="candidate-party">
                                                                    {{ $candidate->party_list ?: 'Independent' }}
                                                                </span>
                                                            </span>

                                                        </label>

                                                    @endforeach

                                                </fieldset>

                                            @endif

                                        @endforeach

                                    </div>

                                </section>

                            @endif

                        @endforeach

                        <button type="submit" class="button button-vote">
                            Submit My Vote
                        </button>

                    </form>

                @else

                    <p class="schedule">No candidates are available on the ballot yet.</p>

                @endif

            </div>


        {{-- =====================================================
             UPCOMING
             ===================================================== --}}

        @elseif ($votingStatus === 'upcoming')

            <div
                id="votingAnnouncement"
                class="announcement upcoming"
            >

                <h2>Voting Announcement</h2>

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


        {{-- =====================================================
             ENDED
             ===================================================== --}}

        @elseif ($votingStatus === 'ended')

            <div
                id="votingAnnouncement"
                class="announcement ended"
            >

                <h2>Voting has ended</h2>

                <p>
                    Voting has already ended.
                    Thank you for your participation.
                </p>

            </div>


        {{-- =====================================================
             UNSCHEDULED
             ===================================================== --}}

        @else

            <div
                id="votingAnnouncement"
                class="announcement"
            >

                <h2>Voting has not started yet</h2>

                <p>
                    Please wait for the administrator to schedule
                    the election.
                </p>

            </div>

        @endif


        <div style="text-align:center;">

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="button button-login">
                    <i class="fas fa-right-from-bracket"></i> Logout
                </button>
            </form>

        </div>

    </div>

</div>


<div id="selectionModal" class="selection-modal" role="dialog" aria-modal="true" aria-labelledby="selectionModalTitle">
    <div class="selection-modal-card">
        <div class="selection-modal-icon"><i class="fas fa-hand-pointer"></i></div>
        <h2 id="selectionModalTitle">Choose a candidate</h2>
        <p id="selectionModalMessage">Please choose at least one candidate before submitting your vote.</p>
        <button type="button" id="selectionModalClose" class="button button-vote">Continue Voting</button>
    </div>
</div>


<script>

(function () {

    'use strict';


    /*
    |--------------------------------------------------------------------------
    | ELEMENTS
    |--------------------------------------------------------------------------
    */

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


    if (!countdown) {
        return;
    }


    /*
    |--------------------------------------------------------------------------
    | GET SERVER-PROVIDED START TIME
    |--------------------------------------------------------------------------
    |
    | The PHP controller sends an ISO-8601 value such as:
    |
    | 2026-08-14T08:15:00+08:00
    |
    | JavaScript Date understands the timezone offset.
    |
    */

    const startString =
        countdown.dataset.start || '';

    const endString =
        countdown.dataset.end || '';


    if (!startString) {

        return;

    }


    const startTime =
        new Date(startString).getTime();

    const endTime =
        endString
            ? new Date(endString).getTime()
            : null;


    if (Number.isNaN(startTime)) {

        console.error(
            'Invalid voting start time:',
            startString
        );

        return;

    }


    /*
    |--------------------------------------------------------------------------
    | FORMAT NUMBER
    |--------------------------------------------------------------------------
    */

    function pad(value) {

        return String(value).padStart(2, '0');

    }


    /*
    |--------------------------------------------------------------------------
    | UPDATE COUNTDOWN
    |--------------------------------------------------------------------------
    */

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

            /*
            |--------------------------------------------------------------------------
            | RELOAD PAGE
            |--------------------------------------------------------------------------
            |
            | PHP will now calculate:
            |
            | upcoming -> open
            |
            | and the voting controls will appear.
            |
            */

            setTimeout(function () {

                window.location.reload();

            }, 500);

            return;

        }


        /*
        |--------------------------------------------------------------------------
        | CALCULATE
        |--------------------------------------------------------------------------
        */

        const totalSeconds =
            Math.floor(
                distance / 1000
            );

        const totalMinutes =
            Math.floor(
                totalSeconds / 60
            );

        const totalHours =
            Math.floor(
                totalMinutes / 60
            );

        const totalDays =
            Math.floor(
                totalHours / 24
            );


        const remainingHours =
            totalHours % 24;

        const remainingMinutes =
            totalMinutes % 60;

        const remainingSeconds =
            totalSeconds % 60;


        /*
        |--------------------------------------------------------------------------
        | DISPLAY
        |--------------------------------------------------------------------------
        */

        days.textContent =
            pad(totalDays);

        hours.textContent =
            pad(remainingHours);

        minutes.textContent =
            pad(remainingMinutes);

        seconds.textContent =
            pad(remainingSeconds);

    }


    /*
    |--------------------------------------------------------------------------
    | FIRST UPDATE
    |--------------------------------------------------------------------------
    */

    updateCountdown();


    /*
    |--------------------------------------------------------------------------
    | LIVE UPDATE
    |--------------------------------------------------------------------------
    */

    const timer =
        setInterval(
            updateCountdown,
            1000
        );


    /*
    |--------------------------------------------------------------------------
    | SAFETY RELOAD AFTER END
    |--------------------------------------------------------------------------
    */

    if (endTime && !Number.isNaN(endTime)) {

        const untilEnd =
            endTime - Date.now();

        if (untilEnd > 0) {

            setTimeout(function () {

                clearInterval(timer);

                window.location.reload();

            }, untilEnd + 1000);

        }

    }

})();

document.querySelectorAll('.ballot-position').forEach(function (position) {
    const limit = Number(position.dataset.max || 1);
    const options = position.querySelectorAll('input[type="checkbox"]');

    options.forEach(function (option) {
        option.addEventListener('change', function () {
            const selected = position.querySelectorAll('input[type="checkbox"]:checked');

            if (selected.length > limit) {
                option.checked = false;
                showSelectionModal(
                    'Selection limit reached',
                    'You may choose up to ' + limit + ' candidate(s) for this position.'
                );
            }
        });
    });
});

const selectionModal = document.getElementById('selectionModal');
const selectionModalTitle = document.getElementById('selectionModalTitle');
const selectionModalMessage = document.getElementById('selectionModalMessage');
const selectionModalClose = document.getElementById('selectionModalClose');

function showSelectionModal(title, message) {
    if (!selectionModal) return;
    selectionModalTitle.textContent = title;
    selectionModalMessage.textContent = message;
    selectionModal.classList.add('is-open');
    selectionModalClose.focus();
}

function closeSelectionModal() {
    if (selectionModal) selectionModal.classList.remove('is-open');
}

if (selectionModalClose) {
    selectionModalClose.addEventListener('click', closeSelectionModal);
}

if (selectionModal) {
    selectionModal.addEventListener('click', function (event) {
        if (event.target === selectionModal) closeSelectionModal();
    });
}

const ballotForm = document.querySelector('form.ballot');

if (ballotForm) {
    ballotForm.addEventListener('submit', function (event) {
        if (!ballotForm.querySelector('input[name="candidate_id[]"]:checked')) {
            event.preventDefault();
            showSelectionModal(
                'Choose a candidate',
                'Please choose at least one candidate before submitting your vote.'
            );
        }
    });
}

</script>

</body>

</html>
