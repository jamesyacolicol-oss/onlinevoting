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

    <title>
        Login - Online Voting System
    </title>

    <link
        rel="stylesheet"
        href="{{ asset('css/style.css') }}"
    >

    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"
    >

</head>

<body class="auth-body">

<div class="auth-wrapper">

    <div class="auth-card animate-in">

        <div class="auth-logo">
            <i class="fas fa-vote-yea"></i>
        </div>

        <h2>
            Online Voting System
        </h2>

        <p class="auth-sub">
            IT &middot; Information Technology
        </p>

        @if (session('voting_notice'))

            <div
                class="alert"
                style="background: rgba(250, 204, 21, .12); border-left: 5px solid #facc15; color: #fef3c7;"
            >

                <i class="fas fa-bullhorn"></i>

                {{ session('voting_notice') }}

            </div>

        @endif

        @if ($errors->any())

            <div class="alert alert-error">

                <i class="fas fa-exclamation-circle"></i>

                {{ $errors->first() }}

            </div>

        @endif

        @if (session('status'))

            <div class="alert alert-error">

                <i class="fas fa-exclamation-circle"></i>

                {{ session('status') }}

            </div>

        @endif

        <form
            method="POST"
            action="{{ route('login.submit') }}"
        >

            @csrf

            <p
                class="welcome"
                style="margin-bottom: 12px; text-align: center;"
            >
                Enter your code. The system will detect whether
                you are a student (voter) or administrator.
            </p>

            <div class="form-group">

                <label for="code">

                    Your Code

                    <span class="required">
                        *
                    </span>

                </label>

                <div class="input-icon">

                    <i class="fas fa-key"></i>

                    <input
                        type="text"
                        id="code"
                        name="code"
                        class="form-control"
                        placeholder="Enter your code"
                        value="{{ old('code') }}"
                        required
                        autofocus
                        autocomplete="off"
                    >

                </div>

            </div>

            <button
                type="submit"
                class="btn btn-primary btn-block btn-lg"
            >

                <i class="fas fa-sign-in-alt"></i>

                Login

            </button>

        </form>

        <div class="auth-footer">

            <p>
                &copy; {{ date('Y') }}
                Online Voting System
            </p>

            <p class="mt-1">

                <span class="text-green">
                    IT
                </span>

                &middot;

                <span class="text-yellow">
                    Information Technology
                </span>

            </p>

        </div>

    </div>

</div>

</body>

</html>
