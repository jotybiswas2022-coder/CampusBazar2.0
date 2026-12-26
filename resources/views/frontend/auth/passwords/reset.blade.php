@extends('frontend.auth.layout')

@section('title', 'Reset Password')
@section('kicker-icon', 'bi-shield-lock')
@section('kicker', 'Password help')
@section('heading')
    Set a <span>new password.</span>
@endsection
@section('lead', 'Choose a strong password for your Campus Bazar account and sign in again.')

@section('card')
    <div class="cb-al-card-head">
        <span class="cb-al-card-ico"><i class="bi bi-shield-lock"></i></span>
        <h2 class="cb-al-card-title">Reset password</h2>
        <p class="cb-al-card-sub">Enter your email and choose a new password.</p>
    </div>

    <form method="POST" action="{{ route('password.update') }}" data-cb-loading data-loading="Saving...">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">

        <div class="cb-al-field">
            <label class="cb-al-label" for="email">Email address</label>
            <div class="cb-al-input-wrap">
                <i class="bi bi-envelope cb-al-input-ico"></i>
                <input type="email" id="email" name="email"
                       class="cb-al-input @error('email') is-error @enderror"
                       value="{{ $email ?? old('email') }}"
                       placeholder="you@example.com"
                       maxlength="255" autocomplete="email" inputmode="email" required autofocus>
            </div>
            @error('email')
                <span class="cb-al-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</span>
            @enderror
        </div>

        <div class="cb-al-field">
            <label class="cb-al-label" for="password">New password</label>
            <div class="cb-al-input-wrap">
                <i class="bi bi-lock cb-al-input-ico"></i>
                <input type="password" id="password" name="password"
                       class="cb-al-input @error('password') is-error @enderror"
                       placeholder="Create a new password"
                       autocomplete="new-password" required>
                <button type="button" class="cb-al-pw-toggle" data-target="password" aria-label="Show password">
                    <i class="bi bi-eye"></i>
                </button>
            </div>
            @error('password')
                <span class="cb-al-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</span>
            @else
                <span class="cb-al-hint"><i class="bi bi-info-circle"></i> Use at least 8 characters.</span>
            @enderror
        </div>

        <div class="cb-al-field">
            <label class="cb-al-label" for="password_confirmation">Confirm new password</label>
            <div class="cb-al-input-wrap">
                <i class="bi bi-shield-check cb-al-input-ico"></i>
                <input type="password" id="password_confirmation" name="password_confirmation"
                       class="cb-al-input"
                       placeholder="Re-enter the new password"
                       autocomplete="new-password" required>
                <button type="button" class="cb-al-pw-toggle" data-target="password_confirmation" aria-label="Show password">
                    <i class="bi bi-eye"></i>
                </button>
            </div>
        </div>

        <button type="submit" class="cb-al-submit">
            <i class="bi bi-check2-circle"></i>
            <span class="cb-al-submit-text">Reset password</span>
            <i class="bi bi-arrow-right cb-al-submit-arrow"></i>
        </button>
    </form>

    <a href="{{ route('login') }}" class="cb-al-back-link">
        <i class="bi bi-arrow-left"></i>
        Back to sign in
    </a>

    <div class="cb-al-secure">
        <i class="bi bi-shield-lock"></i>
        <span>Your new password will be stored safely.</span>
    </div>
@endsection
