@extends('layouts.app')

@php $hideNavbar = true; @endphp
@section('title', 'Choose a new password | Technavi')
@section('body-class', 'signup-page')
@section('wrapper-class', 'signup-page min-h-screen')
@section('main-class', 'signup-main')

@section('content')
<x-signup-shell
    title="Choose a new password"
    description="Create a strong password you haven't used for this account before."
    :show-progress="false"
    status-label="Secure password reset"
    :back-url="route('login')"
    back-label="Back to login"
>
    <form action="{{ route('password.update') }}" method="POST" class="signup-form" x-data="{ showPassword: false }">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">

        <div class="field-group">
            <label for="email" class="field-label">Account email</label>
            <div class="field-control">
                <i class="fa-regular fa-envelope"></i>
                <input type="email" id="email" name="email" value="{{ old('email', $email) }}" class="field-input"
                       placeholder="you@example.com" autocomplete="email" required>
            </div>
            @error('email')<p class="field-error">{{ $message }}</p>@enderror
        </div>

        <div class="field-group">
            <label for="password" class="field-label">New password</label>
            <div class="field-control">
                <i class="fa-solid fa-lock"></i>
                <input :type="showPassword ? 'text' : 'password'" id="password" name="password" class="field-input !pr-10"
                       placeholder="Create a secure password" autocomplete="new-password" minlength="8" required>
                <button type="button" class="password-toggle" @click="showPassword = !showPassword" :aria-label="showPassword ? 'Hide password' : 'Show password'">
                    <i class="fa-regular" :class="showPassword ? 'fa-eye-slash' : 'fa-eye'"></i>
                </button>
            </div>
            @error('password')<p class="field-error">{{ $message }}</p>@enderror
            <div class="password-requirements">
                <span>8+ characters</span><span>uppercase</span><span>lowercase</span><span>number</span><span>symbol</span>
            </div>
        </div>

        <div class="field-group">
            <label for="password_confirmation" class="field-label">Confirm new password</label>
            <div class="field-control">
                <i class="fa-solid fa-shield-halved"></i>
                <input :type="showPassword ? 'text' : 'password'" id="password_confirmation" name="password_confirmation"
                       class="field-input" placeholder="Repeat your new password" autocomplete="new-password" minlength="8" required>
            </div>
        </div>

        <button type="submit" class="signup-submit">Update password <i class="fa-solid fa-check text-[10px]"></i></button>
    </form>

    <div class="mt-8 flex justify-center"><x-copyright /></div>
</x-signup-shell>
@endsection
