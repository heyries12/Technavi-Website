@extends('layouts.app')

@php $hideNavbar = true; @endphp
@section('title', 'Professional profile | Technavi')
@section('body-class', 'signup-page')
@section('wrapper-class', 'signup-page min-h-screen')
@section('main-class', 'signup-main')

@section('content')
<x-signup-shell
    title="Set up your professional profile"
    description="Create your credentials before adding your degree or certification details."
    :step="3"
    :total="4"
    :back-url="route('signup.step2')"
    :wide="true"
>
    <form action="{{ route('signup.process4') }}" method="POST" class="signup-form" x-data="{ showPassword: false }">
        @csrf

        <div class="signup-form-grid">
            <div class="field-group">
                <label for="professional_name" class="field-label">Full name</label>
                <div class="field-control">
                    <i class="fa-regular fa-user"></i>
                    <input type="text" id="professional_name" name="professional_name"
                           value="{{ old('professional_name', session('signup.name')) }}" class="field-input"
                           placeholder="Your full name" autocomplete="name" required>
                </div>
                @error('professional_name')<p class="field-error">{{ $message }}</p>@enderror
            </div>

            <div class="field-group">
                <label for="professional_email" class="field-label">Work email</label>
                <div class="field-control">
                    <i class="fa-regular fa-envelope"></i>
                    <input type="email" id="professional_email" name="professional_email"
                           value="{{ old('professional_email') }}" class="field-input"
                           placeholder="you@company.com" autocomplete="email" required>
                </div>
                @error('professional_email')<p class="field-error">{{ $message }}</p>@enderror
            </div>
        </div>

        <div class="field-group">
            <label for="professional_password" class="field-label">Password <span class="text-slate-600">Secure account password</span></label>
            <div class="field-control">
                <i class="fa-solid fa-lock"></i>
                <input :type="showPassword ? 'text' : 'password'" id="professional_password" name="professional_password"
                       class="field-input !pr-10" placeholder="Create a secure password" autocomplete="new-password" minlength="8" required>
                <button type="button" class="password-toggle" @click="showPassword = !showPassword" :aria-label="showPassword ? 'Hide password' : 'Show password'">
                    <i class="fa-regular" :class="showPassword ? 'fa-eye-slash' : 'fa-eye'"></i>
                </button>
            </div>
            @error('professional_password')<p class="field-error">{{ $message }}</p>@enderror
            <div class="password-requirements" aria-label="Password requirements">
                <span>8+ characters</span><span>uppercase</span><span>lowercase</span><span>number</span><span>symbol</span>
            </div>
        </div>

        <button type="submit" class="signup-submit">Continue to verification <i class="fa-solid fa-arrow-right text-[10px]"></i></button>
    </form>

    <div class="mt-8 flex justify-center"><x-copyright /></div>
</x-signup-shell>
@endsection
