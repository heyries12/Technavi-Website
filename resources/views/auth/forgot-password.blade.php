@extends('layouts.app')

@php $hideNavbar = true; @endphp
@section('title', 'Forgot password | Technavi')
@section('body-class', 'signup-page')
@section('wrapper-class', 'signup-page min-h-screen')
@section('main-class', 'signup-main')

@section('content')
<x-signup-shell
    title="Reset your password"
    description="Enter your account email and we'll send you a secure reset link."
    :show-progress="false"
    status-label="Account recovery"
    :back-url="route('login')"
    back-label="Back to login"
>
    @if(session('status'))
        <div class="mb-5 flex items-start gap-3 rounded-lg border border-lime-300/20 bg-lime-300/5 px-4 py-3 text-xs leading-5 text-lime-100" role="status">
            <i class="fa-solid fa-paper-plane mt-1 text-[10px] text-lime-300"></i>
            <span>{{ session('status') }}</span>
        </div>
    @endif

    <form action="{{ route('password.email') }}" method="POST" class="signup-form">
        @csrf
        <div class="field-group">
            <label for="email" class="field-label">Account email</label>
            <div class="field-control">
                <i class="fa-regular fa-envelope"></i>
                <input type="email" id="email" name="email" value="{{ old('email') }}" class="field-input"
                       placeholder="you@example.com" autocomplete="email" required autofocus>
            </div>
            @error('email')<p class="field-error">{{ $message }}</p>@enderror
        </div>
        <button type="submit" class="signup-submit">Email reset link <i class="fa-solid fa-arrow-right text-[10px]"></i></button>
    </form>

    <p class="signup-meta-link">Remembered your password? <a href="{{ route('login') }}">Return to login</a></p>
    <div class="mt-8 flex justify-center"><x-copyright /></div>
</x-signup-shell>
@endsection
