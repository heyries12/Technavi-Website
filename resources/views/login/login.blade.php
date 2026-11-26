@extends('layouts.app')

@php $hideNavbar = true; @endphp
@section('title', 'Log in | Technavi')
@section('body-class', 'signup-page')
@section('wrapper-class', 'signup-page min-h-screen')
@section('main-class', 'signup-main')

@section('content')
<x-signup-shell
    title="Welcome back"
    description="Enter the email and password connected to your Technavi account."
    :show-progress="false"
    status-label="Secure member access"
>
    @if(session('status'))
        <div class="mb-5 flex items-start gap-3 rounded-lg border border-lime-300/20 bg-lime-300/5 px-4 py-3 text-xs leading-5 text-lime-100" role="status">
            <i class="fa-solid fa-check mt-1 text-[10px] text-lime-300"></i>
            <span>{{ session('status') }}</span>
        </div>
    @endif

    @error('google')
        <div class="mb-5 rounded-lg border border-rose-400/20 bg-rose-400/5 px-4 py-3 text-xs leading-5 text-rose-200" role="alert">{{ $message }}</div>
    @enderror

    <form action="{{ route('login.submit') }}" method="POST" class="signup-form" x-data="{ showPassword: false }">
        @csrf

        <div class="field-group">
            <label for="email" class="field-label">Email address</label>
            <div class="field-control">
                <i class="fa-regular fa-envelope"></i>
                <input type="email" id="email" name="email" value="{{ old('email') }}"
                       class="field-input" placeholder="you@example.com" autocomplete="email" required autofocus>
            </div>
            @error('email')<p class="field-error">{{ $message }}</p>@enderror
        </div>

        <div class="field-group">
            <label for="password" class="field-label">
                Password
                <a href="{{ route('password.request') }}" class="text-cyan-300 no-underline hover:text-cyan-200">Forgot password?</a>
            </label>
            <div class="field-control">
                <i class="fa-solid fa-lock"></i>
                <input :type="showPassword ? 'text' : 'password'" id="password" name="password"
                       class="field-input !pr-10" placeholder="Enter your password" autocomplete="current-password" required>
                <button type="button" class="password-toggle" @click="showPassword = !showPassword" :aria-label="showPassword ? 'Hide password' : 'Show password'">
                    <i class="fa-regular" :class="showPassword ? 'fa-eye-slash' : 'fa-eye'"></i>
                </button>
            </div>
            @error('password')<p class="field-error">{{ $message }}</p>@enderror
        </div>

        <label class="flex cursor-pointer items-center gap-2 text-xs text-slate-400">
            <input type="checkbox" name="remember" value="1" class="h-4 w-4 rounded border-white/20 bg-slate-950 text-cyan-300 focus:ring-cyan-300/20">
            Keep me signed in on this device
        </label>

        <button type="submit" class="signup-submit">
            Log in <i class="fa-solid fa-arrow-right text-[10px]"></i>
        </button>
    </form>

    <div class="auth-divider">or continue with</div>

    <a href="{{ route('auth.google.redirect') }}" class="google-button">
        <i class="fa-brands fa-google text-sm"></i>
        Sign in with Google
    </a>

    <p class="signup-meta-link">New to Technavi? <a href="{{ route('signup.step1') }}">Create an account</a></p>
    <div class="mt-8 flex justify-center"><x-copyright /></div>
</x-signup-shell>
@endsection
