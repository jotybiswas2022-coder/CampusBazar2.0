@extends('frontend.auth.layout')

@section('title', 'Confirm Password')
@section('kicker-icon', 'bi-shield-check')
@section('kicker', 'Security check')
@section('heading')
    Confirm it is <span>you.</span>
@endsection
@section('lead', 'For your safety, please confirm your password before you continue.')

@section('card')
    <div class="cb-al-card-head">
        <span class="cb-al-card-ico"><i class="bi bi-shield-check"></i></span>
        <h2 class="cb-al-card-title">Confirm password</h2>
        <p class="cb-al-card-sub">Please confirm your password before continuing.</p>
    </div>

    <form method="POST" action="{{ route('password.confirm') }}" data-cb-loading data-loading="Confirming...">
        @csrf

        <div class="cb-al-field">
            <label class="cb-al-label" for="password">Password</label>
            <div class="cb-al-input-wrap">
                <i class="bi bi-lock cb-al-input-ico"></i>
                <input type="password" id="password" name="password"
                       class="cb-al-input @error('password') is-error @enderror"
                       placeholder="Enter your password"
                       autocomplete="current-password" required autofocus>
                <button type="button" class="cb-al-pw-toggle" data-target="password" aria-label="Show password">
                    <i class="bi bi-eye"></i>
                </button>
            </div>
            @error('password')
                <span class="cb-al-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</span>
            @enderror
        </div>

        <button type="submit" class="cb-al-submit">
            <i class="bi bi-shield-check"></i>
            <span class="cb-al-submit-text">Confirm password</span>
            <i class="bi bi-arrow-right cb-al-submit-arrow"></i>
        </button>
    </form>

    @if (Route::has('password.request'))
        <a href="{{ route('password.request') }}" class="cb-al-back-link">
            <i class="bi bi-key"></i>
            Forgot your password?
        </a>
    @endif

    <div class="cb-al-secure">
        <i class="bi bi-lock"></i>
        <span>This step keeps your account safe.</span>
    </div>
@endsection
