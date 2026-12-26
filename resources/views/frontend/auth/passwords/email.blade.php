@extends('frontend.auth.layout')

@section('title', 'Forgot Password')
@section('kicker-icon', 'bi-key')
@section('kicker', 'Password help')
@section('heading')
    Forgot your <span>password?</span>
@endsection
@section('lead', 'No problem. Enter your email address and we will send you a link to reset your password.')

@section('card')
    <div class="cb-al-card-head">
        <span class="cb-al-card-ico"><i class="bi bi-key"></i></span>
        <h2 class="cb-al-card-title">Forgot password?</h2>
        <p class="cb-al-card-sub">Enter your email and we will send you a password reset link.</p>
    </div>

    @if (session('status'))
        <div class="cb-al-alert is-success" role="status">
            <i class="bi bi-check-circle-fill"></i>
            <span>{{ session('status') }}</span>
        </div>
    @endif

    <form method="POST" action="{{ route('password.email') }}" data-cb-loading data-loading="Sending...">
        @csrf

        <div class="cb-al-field">
            <label class="cb-al-label" for="email">Email address</label>
            <div class="cb-al-input-wrap">
                <i class="bi bi-envelope cb-al-input-ico"></i>
                <input type="email" id="email" name="email"
                       class="cb-al-input @error('email') is-error @enderror"
                       value="{{ old('email') }}"
                       placeholder="you@example.com"
                       maxlength="255" autocomplete="email" inputmode="email" required autofocus>
            </div>
            @error('email')
                <span class="cb-al-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</span>
            @enderror
        </div>

        <button type="submit" class="cb-al-submit">
            <i class="bi bi-send"></i>
            <span class="cb-al-submit-text">Send reset link</span>
            <i class="bi bi-arrow-right cb-al-submit-arrow"></i>
        </button>
    </form>

    <a href="{{ route('login') }}" class="cb-al-back-link">
        <i class="bi bi-arrow-left"></i>
        Back to sign in
    </a>

    <div class="cb-al-secure">
        <i class="bi bi-shield-lock"></i>
        <span>We never share your email with anyone.</span>
    </div>
@endsection
