@extends('frontend.auth.layout')

@section('title', 'Create Account')
@section('kicker-icon', 'bi-person-plus')
@section('kicker', 'Join Campus Bazar')
@section('heading')
    Start buying &amp; selling on <span>campus.</span>
@endsection
@section('lead', 'Create a free account to list items, chat with buyers and sellers, and track your orders.')

@section('card')
    <div class="cb-al-card-head">
        <span class="cb-al-card-ico"><i class="bi bi-person-plus"></i></span>
        <h2 class="cb-al-card-title">Create account</h2>
        <p class="cb-al-card-sub">It is free and takes less than a minute.</p>
    </div>

    <form method="POST" action="{{ route('register') }}" data-cb-loading data-loading="Creating account...">
        @csrf

        <div class="cb-al-field">
            <label class="cb-al-label" for="name">Full name</label>
            <div class="cb-al-input-wrap">
                <i class="bi bi-person cb-al-input-ico"></i>
                <input type="text" id="name" name="name"
                       class="cb-al-input @error('name') is-error @enderror"
                       value="{{ old('name') }}"
                       placeholder="Your full name"
                       maxlength="255" autocomplete="name" required autofocus>
            </div>
            @error('name')
                <span class="cb-al-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</span>
            @enderror
        </div>

        <div class="cb-al-field">
            <label class="cb-al-label" for="email">Email address</label>
            <div class="cb-al-input-wrap">
                <i class="bi bi-envelope cb-al-input-ico"></i>
                <input type="email" id="email" name="email"
                       class="cb-al-input @error('email') is-error @enderror"
                       value="{{ old('email') }}"
                       placeholder="you@example.com"
                       maxlength="255" autocomplete="email" inputmode="email" required>
            </div>
            @error('email')
                <span class="cb-al-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</span>
            @enderror
        </div>

        <div class="cb-al-field">
            <label class="cb-al-label" for="password">Password</label>
            <div class="cb-al-input-wrap">
                <i class="bi bi-lock cb-al-input-ico"></i>
                <input type="password" id="password" name="password"
                       class="cb-al-input @error('password') is-error @enderror"
                       placeholder="Create a password"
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
            <label class="cb-al-label" for="password_confirmation">Confirm password</label>
            <div class="cb-al-input-wrap">
                <i class="bi bi-shield-check cb-al-input-ico"></i>
                <input type="password" id="password_confirmation" name="password_confirmation"
                       class="cb-al-input"
                       placeholder="Re-enter your password"
                       autocomplete="new-password" required>
                <button type="button" class="cb-al-pw-toggle" data-target="password_confirmation" aria-label="Show password">
                    <i class="bi bi-eye"></i>
                </button>
            </div>
        </div>

        <button type="submit" class="cb-al-submit">
            <i class="bi bi-person-plus"></i>
            <span class="cb-al-submit-text">Create account</span>
            <i class="bi bi-arrow-right cb-al-submit-arrow"></i>
        </button>
    </form>

    <div class="cb-al-divider">Already have an account?</div>

    <a href="{{ route('login') }}" class="cb-al-register">
        <i class="bi bi-box-arrow-in-right"></i>
        Sign in to your account
        <i class="bi bi-arrow-right"></i>
    </a>

    <div class="cb-al-secure">
        <i class="bi bi-shield-lock"></i>
        <span>Your details are private and safe with us.</span>
    </div>
@endsection
