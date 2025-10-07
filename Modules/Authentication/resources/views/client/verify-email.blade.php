@extends('client.layout.app')

@section('title', __('Verify Your Email'))

@section('content')
<div class="container d-flex justify-content-center align-items-center" style="min-height: 80vh;">
    <div class="card shadow-lg p-4" style="max-width: 500px; width: 100%; border-radius: 15px;">
        <div class="text-center mb-3">
            <img src="{{ asset('images/email-verification.png') }}" alt="Verify Email" style="width: 120px;">
        </div>

        <h3 class="text-center mb-3">{{ __('Verify Your Email Address') }}</h3>

        <p class="text-muted text-center">
            {{ __("We’ve sent a verification link to your email address. Please check your inbox and click the link to activate your account.") }}
        </p>

        @if (session('message'))
            <div class="alert alert-success text-center">
                {{ session('message') }}
            </div>
        @endif

        <form method="POST" action="{{ route('verification.resend') }}" class="text-center mt-3">
            @csrf
            <button type="submit" class="btn btn-primary px-4">
                {{ __('Resend Verification Email') }}
            </button>
        </form>

        <div class="text-center mt-4">
            <a href="{{ route('client.login') }}" class="text-decoration-none">
                ← {{ __('Back to Login') }}
            </a>
        </div>
    </div>
</div>
@endsection
