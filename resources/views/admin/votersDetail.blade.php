@extends('layouts.admin')

@section('title', 'Voter Vote Details')

@section('content')

<div class="page-header">

    <div>

        <h1>
            <i class="fas fa-ballot-check"></i>
            Voter Vote Details
        </h1>

        <p class="welcome">
            View the exact votes submitted by this student.
        </p>

    </div>

    <div>

        <a
            href="{{ route('admin.voters.index') }}"
            class="btn btn-reset"
        >
            <i class="fas fa-arrow-left"></i>
            Back to Voters
        </a>

    </div>

</div>


{{-- ================================================================ --}}
{{-- STUDENT HEADER                                                   --}}
{{-- ================================================================ --}}

<div class="admin-card">

    <div
        style="
            display:flex;
            align-items:center;
            justify-content:space-between;
            gap:20px;
            flex-wrap:wrap;
        "
    >

        <div
            style="
                display:flex;
                align-items:center;
                gap:15px;
            "
        >

            <div
                style="
                    width:58px;
                    height:58px;
                    border-radius:50%;
                    display:flex;
                    align-items:center;
                    justify-content:center;
                    background:rgba(0,168,79,.12);
                    color:var(--green);
                    font-size:24px;
                    flex-shrink:0;
                "
            >

                <i class="fas fa-user-graduate"></i>

            </div>


            <div>

                <h2 style="margin:0 0 5px;">

                    {{ $voter->student_id }}

                </h2>

                <p
                    class="welcome"
                    style="margin:0;"
                >

                    Student Voter

                </p>

            </div>

        </div>


        @php

            $status =
                strtolower(
                    trim(
                        (string)($voter->status ?? 'pending')
                    )
                );

            $isDone =
                in_array(
                    $status,
                    ['done', 'voted']
                );

        @endphp


        @if($isDone)

            <span class="badge badge-green">

                <i class="fas fa-check-circle"></i>

                VOTED

            </span>

        @else

            <span
                class="badge"
                style="
                    background:rgba(217,156,0,.15);
                    color:var(--yellow);
                "
            >

                <i class="fas fa-clock"></i>

                {{ strtoupper($voter->status ?? 'PENDING') }}

            </span>

        @endif

    </div>

</div>


{{-- ================================================================ --}}
{{-- STUDENT INFORMATION                                              --}}
{{-- ================================================================ --}}

<div class="admin-card">

    <h3>

        <i class="fas fa-id-card"></i>

        Student Information

    </h3>


    <div class="admin-table">

        <table>

            <tbody>

                <tr>

                    <th style="width:240px;">
                        Student ID
                    </th>

                    <td>

                        <strong>
                            {{ $voter->student_id }}
                        </strong>

                    </td>

                </tr>


                <tr>

                    <th>
                        Department
                    </th>

                    <td>
                        {{ $voter->department ?? 'Student Voter' }}
                    </td>

                </tr>


                <tr>

                    <th>
                        Voter Code
                    </th>

                    <td>

                        <span
                            class="badge"
                            style="
                                background:rgba(0,168,79,.12);
                                color:var(--green);
                                letter-spacing:1px;
                            "
                        >

                            {{ $voter->code ?? 'N/A' }}

                        </span>

                    </td>

                </tr>


                <tr>

                    <th>
                        Voting Status
                    </th>

                    <td>

                        @if($isDone)

                            <span class="badge badge-green">

                                <i class="fas fa-check-circle"></i>

                                Voted

                            </span>

                        @else

                            <span
                                class="badge"
                                style="
                                    background:rgba(217,156,0,.15);
                                    color:var(--yellow);
                                "
                            >

                                {{ ucfirst($voter->status ?? 'pending') }}

                            </span>

                        @endif

                    </td>

                </tr>

            </tbody>

        </table>

    </div>

</div>


{{-- ================================================================ --}}
{{-- VOTES                                                            --}}
{{-- ================================================================ --}}

<div class="admin-card">

    <div
        style="
            display:flex;
            justify-content:space-between;
            align-items:center;
            gap:15px;
            flex-wrap:wrap;
            margin-bottom:18px;
        "
    >

        <h3 style="margin:0;">

            <i class="fas fa-ballot-check"></i>

            Votes Cast

        </h3>


        <div style="display:flex; align-items:center; gap:10px;">
            <span class="badge badge-green">

                {{ $votes->count() }}

                vote{{ $votes->count() === 1 ? '' : 's' }}

            </span>

            @if(!$votes->isEmpty())
                <button
                    type="button"
                    id="toggleVoteDetails"
                    class="btn btn-reset"
                    aria-expanded="false"
                    aria-controls="voteDetailsTable"
                >
                    <i class="fas fa-eye"></i>
                    Show Details
                </button>
            @endif
        </div>

    </div>


    @if($votes->isEmpty())

        <div
            style="
                padding:40px 20px;
                text-align:center;
                border:1px dashed var(--border-soft);
                border-radius:12px;
            "
        >

            <i
                class="fas fa-inbox"
                style="
                    font-size:42px;
                    color:var(--gray);
                    margin-bottom:15px;
                "
            ></i>

            <h3>
                No Votes Found
            </h3>

            <p class="welcome">

                This student has not submitted a vote yet.

            </p>

        </div>

    @else

        <div class="admin-table" id="voteDetailsTable" style="display:none;">

            <table>

                <thead>

                    <tr>

                        <th>
                            #
                        </th>

                        <th>
                            Election
                        </th>

                        <th>
                            Position
                        </th>

                        <th>
                            Candidate Voted For
                        </th>

                        <th>
                            Party List
                        </th>

                        <th>
                            Date / Time
                        </th>

                    </tr>

                </thead>


                <tbody>

                    @foreach($votes as $index => $vote)

                        <tr>

                            <td>

                                <span class="badge badge-green">

                                    {{ $index + 1 }}

                                </span>

                            </td>


                            <td>

                                <strong>

                                    {{ $vote->election_name ?? 'N/A' }}

                                </strong>


                                @if(!empty($vote->school_year))

                                    <div
                                        style="
                                            font-size:.8rem;
                                            color:var(--gray);
                                            margin-top:3px;
                                        "
                                    >

                                        SY {{ $vote->school_year }}

                                    </div>

                                @endif

                            </td>


                            <td>

                                <strong>

                                    {{ $vote->position_name ?? 'N/A' }}

                                </strong>

                            </td>


                            <td>

                                <div
                                    style="
                                        display:flex;
                                        align-items:center;
                                        gap:9px;
                                    "
                                >

                                    <div
                                        style="
                                            width:38px;
                                            height:38px;
                                            border-radius:50%;
                                            display:flex;
                                            align-items:center;
                                            justify-content:center;
                                            background:rgba(0,168,79,.12);
                                            color:var(--green);
                                        "
                                    >

                                        <i class="fas fa-user"></i>

                                    </div>


                                    <strong>

                                        {{ $vote->candidate_name ?? 'Unknown Candidate' }}

                                    </strong>

                                </div>

                            </td>


                            <td>

                                @if(!empty($vote->party_list))

                                    <span
                                        class="badge"
                                        style="
                                            background:rgba(217,156,0,.12);
                                            color:var(--yellow);
                                        "
                                    >

                                        <i class="fas fa-flag"></i>

                                        {{ $vote->party_list }}

                                    </span>

                                @else

                                    <span class="welcome">

                                        Independent / None

                                    </span>

                                @endif

                            </td>


                            <td>

                                @if(!empty($vote->created_at))

                                    {{ \Carbon\Carbon::parse($vote->created_at)->timezone('Asia/Manila')->format('M d, Y h:i:s A') }}

                                @else

                                    N/A

                                @endif

                            </td>

                        </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

    @endif

</div>


{{-- ================================================================ --}}
{{-- SUMMARY                                                          --}}
{{-- ================================================================ --}}

@if(!$votes->isEmpty())

<div class="admin-card">

    <h3>

        <i class="fas fa-circle-info"></i>

        Voting Summary

    </h3>


    <div
        style="
            display:grid;
            grid-template-columns:repeat(
                auto-fit,
                minmax(180px,1fr)
            );
            gap:15px;
            margin-top:15px;
        "
    >

        <div
            style="
                padding:18px;
                border-radius:12px;
                background:rgba(0,168,79,.08);
                border:1px solid rgba(0,168,79,.2);
            "
        >

            <div
                style="
                    font-size:28px;
                    font-weight:800;
                    color:var(--green);
                "
            >

                {{ $votes->count() }}

            </div>

            <div class="welcome">

                Total Votes Cast

            </div>

        </div>


        <div
            style="
                padding:18px;
                border-radius:12px;
                background:rgba(217,156,0,.08);
                border:1px solid rgba(217,156,0,.2);
            "
        >

            <div
                style="
                    font-size:28px;
                    font-weight:800;
                    color:var(--yellow);
                "
            >

                {{ $votes->pluck('position_id')->unique()->count() }}

            </div>

            <div class="welcome">

                Positions Voted

            </div>

        </div>


        <div
            style="
                padding:18px;
                border-radius:12px;
                background:rgba(0,168,79,.08);
                border:1px solid rgba(0,168,79,.2);
            "
        >

            <div
                style="
                    font-size:28px;
                    font-weight:800;
                    color:var(--green);
                "
            >

                {{ $votes->pluck('election_id')->unique()->count() }}

            </div>

            <div class="welcome">

                Elections

            </div>

        </div>

    </div>

</div>

@endif

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const toggle = document.getElementById('toggleVoteDetails');
    const table = document.getElementById('voteDetailsTable');

    if (!toggle || !table) return;

    toggle.addEventListener('click', function () {
        const hidden = table.style.display === 'none';
        table.style.display = hidden ? '' : 'none';
        toggle.setAttribute('aria-expanded', hidden ? 'true' : 'false');
        toggle.innerHTML = hidden
            ? '<i class="fas fa-eye-slash"></i> Hide Details'
            : '<i class="fas fa-eye"></i> Show Details';
    });
});
</script>
@endpush

@endsection
