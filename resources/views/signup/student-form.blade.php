@extends('layouts.app')

@php $hideNavbar = true; @endphp
@section('title', 'Complete your student profile | Technavi')
@section('body-class', 'signup-page')
@section('wrapper-class', 'signup-page min-h-screen')
@section('main-class', 'signup-main')

@section('content')
<x-signup-shell
    title="Complete your student profile"
    description="Add your academic context and secure your account to finish registration."
    :step="3"
    :total="3"
    :back-url="route('signup.step2')"
    :wide="true"
>
    <form action="{{ route('signup.student.submit') }}" method="POST" class="signup-form" x-data="{ showPassword: false }">
        @csrf

        <div class="signup-form-grid">
            <div class="field-group">
                <label for="name" class="field-label">Full name</label>
                <div class="field-control">
                    <i class="fa-regular fa-user"></i>
                    <input type="text" id="name" name="name" value="{{ old('name', session('signup.name')) }}"
                           class="field-input" placeholder="Your full name" autocomplete="name" required>
                </div>
                @error('name')<p class="field-error">{{ $message }}</p>@enderror
            </div>

            <div class="field-group">
                <label for="email" class="field-label">Email address</label>
                <div class="field-control">
                    <i class="fa-regular fa-envelope"></i>
                    <input type="email" id="email" name="email" value="{{ old('email') }}"
                           class="field-input" placeholder="student@example.com" autocomplete="email" required>
                </div>
                @error('email')<p class="field-error">{{ $message }}</p>@enderror
            </div>
        </div>

        <div class="signup-form-grid">
            <div class="field-group">
                <label for="course" class="field-label">Course</label>
                <div class="field-control">
                    <i class="fa-solid fa-book-open"></i>
                    <select id="course" name="course" class="field-input field-select" required>
                        <option value="" disabled @selected(! old('course'))>Select your course</option>
                        @foreach($courses as $course)
                            <option value="{{ $course }}" @selected(old('course') === $course)>{{ $course }}</option>
                        @endforeach
                    </select>
                    <i class="fa-solid fa-chevron-down select-chevron"></i>
                </div>
                @error('course')<p class="field-error">{{ $message }}</p>@enderror
            </div>

            <div class="field-group">
                <label for="year_level" class="field-label">Year level</label>
                <div class="field-control">
                    <i class="fa-regular fa-calendar"></i>
                    <select id="year_level" name="year_level" class="field-input field-select" required>
                        <option value="" disabled @selected(! old('year_level'))>Select year level</option>
                        @foreach($yearLevels as $yearLevel)
                            <option value="{{ $yearLevel }}" @selected(old('year_level') === $yearLevel)>{{ $yearLevel }}</option>
                        @endforeach
                    </select>
                    <i class="fa-solid fa-chevron-down select-chevron"></i>
                </div>
                @error('year_level')<p class="field-error">{{ $message }}</p>@enderror
            </div>
        </div>

        <div class="signup-form-grid">
            <div class="field-group">
                <label for="password" class="field-label">Password <span class="text-slate-600">8+ characters</span></label>
                <div class="field-control">
                    <i class="fa-solid fa-lock"></i>
                    <input :type="showPassword ? 'text' : 'password'" id="password" name="password"
                           class="field-input !pr-10" placeholder="Create a password" autocomplete="new-password" minlength="8" required>
                    <button type="button" class="password-toggle" @click="showPassword = !showPassword" :aria-label="showPassword ? 'Hide password' : 'Show password'">
                        <i class="fa-regular" :class="showPassword ? 'fa-eye-slash' : 'fa-eye'"></i>
                    </button>
                </div>
                @error('password')<p class="field-error">{{ $message }}</p>@enderror
                <div class="password-requirements" aria-label="Password requirements">
                    <span>8+ characters</span><span>uppercase</span><span>lowercase</span><span>number</span><span>symbol</span>
                </div>
            </div>

            <div class="field-group">
                <label for="password_confirmation" class="field-label">Confirm password</label>
                <div class="field-control">
                    <i class="fa-solid fa-shield-halved"></i>
                    <input :type="showPassword ? 'text' : 'password'" id="password_confirmation" name="password_confirmation"
                           class="field-input" placeholder="Repeat your password" autocomplete="new-password" minlength="8" required>
                </div>
                @error('password_confirmation')<p class="field-error">{{ $message }}</p>@enderror
            </div>
        </div>

        <button type="submit" class="signup-submit">
            Create student account <i class="fa-solid fa-arrow-right text-[10px]"></i>
        </button>
    </form>

    <p class="signup-meta-link">Already have an account? <a href="{{ route('login') }}">Log in</a></p>
    <div class="mt-7 flex justify-center"><x-copyright /></div>
</x-signup-shell>
@endsection
