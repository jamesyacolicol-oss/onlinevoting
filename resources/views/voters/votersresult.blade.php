@extends('layouts.voter')

@section('title', 'Election Results')

@section('content')

    @push('styles')
    <style>
        .results-hero {
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 24px;
            padding: 28px 32px;
            border: 1px solid var(--border-soft);
            border-radius: 24px;
            background: linear-gradient(135deg, rgba(59, 130, 246, .2), rgba(34, 197, 94, .13));
        }
        .results-hero::after {
            content: '';
            position: absolute;
            width: 180px;
            height: 180px;
            right: -65px;
            bottom: -90px;
            border-radius: 50%;
            background: rgba(34, 197, 94, .16);
        }
        .results-hero h1 { margin: 0 0 7px; font-size: clamp(26px, 4vw, 36px); }
        .results-hero p { margin: 0; color: var(--text-soft); }
        .results-hero-icon {
            position: relative;
            z-index: 1;
            width: 58px;
            height: 58px;
            display: grid;
            place-items: center;
            flex: 0 0 auto;
            border-radius: 18px;
            color: #06110a;
            background: linear-gradient(135deg, #86efac, #22c55e);
            font-size: 25px;
            box-shadow: 0 12px 28px rgba(34, 197, 94, .24);
        }
        .results-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 18px;
        }
        .result-card {
            position: relative;
            overflow: hidden;
            min-height: 245px;
            padding: 25px;
            border: 1px solid color-mix(in srgb, var(--accent) 45%, transparent);
            border-radius: 22px;
            background: linear-gradient(145deg, color-mix(in srgb, var(--accent) 14%, var(--surface-2)), var(--surface-2) 58%);
            box-shadow: 0 18px 38px rgba(0, 0, 0, .17);
            transition: transform .22s ease, box-shadow .22s ease;
        }
        .result-card:hover { transform: translateY(-4px); box-shadow: 0 24px 48px rgba(0, 0, 0, .27); }
        .result-card::after {
            content: '';
            position: absolute;
            width: 160px;
            height: 160px;
            right: -75px;
            top: -75px;
            border-radius: 50%;
            background: color-mix(in srgb, var(--accent) 17%, transparent);
        }
        .result-card-title { position: relative; z-index: 1; margin: 0 0 7px; font-size: 22px; }
        .result-card-subtitle { margin: 0; color: var(--text-soft); font-size: 14px; }
        .result-rating {
            position: relative;
            z-index: 1;
            display: flex;
            align-items: center;
            gap: 18px;
            margin-top: 25px;
        }
        .rating-ring {
            width: 112px;
            height: 112px;
            display: grid;
            place-items: center;
            flex: 0 0 auto;
            border-radius: 50%;
            background: conic-gradient(var(--accent) var(--pct), rgba(255,255,255,.1) 0);
            box-shadow: 0 0 0 7px rgba(255,255,255,.035);
        }
        .rating-ring::before {
            content: '';
            width: 88px;
            height: 88px;
            border-radius: 50%;
            background: var(--surface-2);
        }
        .rating-ring strong {
            position: absolute;
            color: var(--text-main);
            font-size: 19px;
        }
        .result-count { font-size: 18px; line-height: 1.25; }
        .result-count strong { display: block; color: var(--accent); font-size: 31px; }
        .result-count span { color: var(--text-soft); font-size: 14px; }
        .result-footnote { position: relative; z-index: 1; margin: 19px 0 0; color: var(--text-soft); font-size: 12px; }
        @media (max-width: 600px) {
            .results-hero { padding: 23px 20px; border-radius: 19px; }
            .results-hero-icon { width: 48px; height: 48px; border-radius: 14px; }
            .result-card { min-height: 0; padding: 21px; }
            .rating-ring { width: 96px; height: 96px; }
            .rating-ring::before { width: 75px; height: 75px; }
        }
    </style>
    @endpush

    <div class="results-hero">
        <div>
            <h1>Election Results</h1>
            <p>Live participation ratings across every election group.</p>
        </div>
        <div class="results-hero-icon"><i class="fas fa-chart-line"></i></div>
    </div>

    @if (!empty($vote_success))
        <!-- SUCCESS DIALOG -->
        <div class="modal-overlay" id="successModal">
            <div class="modal-box">
                <div class="modal-icon modal-icon-success">
                    <i class="fas fa-check-circle"></i>
                </div>
                <h2 class="modal-title">Vote Submitted!</h2>
                <p class="modal-text">
                    Student ID <strong>{{ e($vote_success) }}</strong> has done voting.
                    You can now see the result.
                </p>
                <button type="button" class="btn btn-add" onclick="closeSuccessModal()">
                    <i class="fas fa-chart-pie"></i> View Result
                </button>
            </div>
        </div>

        <style>
        .modal-overlay {
            position: fixed;
            top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(0, 0, 0, 0.5);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 9999;
        }
        .modal-box {
            background: var(--surface-2);
            border: 1px solid var(--border-soft);
            border-radius: 14px;
            padding: 32px 38px;
            width: 90%;
            max-width: 420px;
            text-align: center;
            box-shadow: var(--shadow-lg);
        }
        .modal-icon-success {
            width: 70px;
            height: 70px;
            margin: 0 auto 15px;
            border-radius: 50%;
            background: rgba(0, 200, 83, 0.15);
            color: var(--green);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 34px;
        }
        .modal-title {
            color: var(--text-main);
            margin: 0 0 8px;
            font-size: 22px;
        }
        .modal-text {
            color: var(--text-soft);
            margin: 0 0 20px;
            font-size: 15px;
        }
        </style>

        <script>
        function closeSuccessModal() {
            var modal = document.getElementById("successModal");
            if (modal) {
                modal.style.display = "none";
            }
        }
        document.addEventListener("DOMContentLoaded", function () {
            var modal = document.getElementById("successModal");
            if (modal) {
                modal.addEventListener("click", function (e) {
                    if (e.target === modal) closeSuccessModal();
                });
            }
        });
        </script>
    @endif

    @if (!empty($elections))
        <div class="results-grid">
        @foreach ($elections as $election)
            @php
                $eId = $election->election_id;
                $electionVoterCount = $election_voter_totals[$eId] ?? 0;
                $turnoutPct = $total_voters > 0 ? round(($electionVoterCount / $total_voters) * 100, 1) : 0;
                $accent = $loop->odd ? '#38bdf8' : '#4ade80';
            @endphp

            <article class="result-card" style="--accent: {{ $accent }}; --pct: {{ min(100, max(0, $turnoutPct)) }}%;">
                <h2 class="result-card-title"><i class="fas fa-square-poll-vertical"></i> {{ e($election->election_name) }}</h2>
                <p class="result-card-subtitle">Voter participation rating</p>
                <div class="result-rating">
                    <div class="rating-ring"><strong>{{ $turnoutPct }}%</strong></div>
                    <div class="result-count">
                        <strong>{{ (int) $electionVoterCount }}</strong>
                        <span>of {{ (int) $total_voters }} registered voters</span>
                    </div>
                </div>
                <p class="result-footnote">Updates automatically as voters submit their ballots.</p>
            </article>
        @endforeach
        </div>

    @else
        <div class="admin-card">
            <p class="empty">No elections found.</p>
        </div>
    @endif

@endsection
