@extends('frontend.auth.layout')

@section('title', 'Verify Email')
@section('kicker-icon', 'bi-envelope-check')
@section('kicker', 'Email verification')
@section('heading')
    Check your <span>email.</span>
@endsection
@section('lead', 'One last step. Open the verification link we sent to your email address to continue.')

@section('card')
    <div class="cb-al-card-head">
        <span class="cb-al-card-ico"><i class="bi bi-envelope-check"></i></span>
        <h2 class="cb-al-card-title">Verify your email</h2>
        <p class="cb-al-card-sub">Before proceeding, please check your email for a verification link.</p>
    </div>

    @if (session('resent'))
        <div class="cb-al-alert is-success" role="status">
            <i class="bi bi-check-circle-fill"></i>
            <span>{{ __('A fresh verification link has been sent to your email address.') }}</span>
        </div>
    @endif

    @if (Route::has('verification.resend'))
        <form method="POST" action="{{ route('verification.resend') }}" data-cb-loading data-loading="Sending...">
            @csrf
            <button type="submit" class="cb-al-submit">
                <i class="bi bi-send"></i>
                <span class="cb-al-submit-text">Resend verification email</span>
                <i class="bi bi-arrow-right cb-al-submit-arrow"></i>
            </button>
        </form>
    @endif

    <p class="cb-al-card-sub" style="text-align:center; margin-top:1rem;">
        {{ __('If you did not receive the email, check your spam folder or request another link.') }}
    </p>

    <a href="{{ url('/') }}" class="cb-al-back-link">
        <i class="bi bi-arrow-left"></i>
        Back to home
    </a>
@endsection
