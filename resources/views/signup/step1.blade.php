@extends('layouts.app')

@php $hideNavbar = true; @endphp
@section('title', 'Create your account | Technavi')
@section('body-class', 'signup-page')
@section('wrapper-class', 'signup-page min-h-screen')
@section('main-class', 'signup-main')

@section('content')
<x-signup-shell
    title="Let's start with your name"
    description="We'll use this to personalize your Technavi learning profile."
    :step="1"
    :total="3"
>
    <form action="{{ route('signup.process1') }}" method="POST" class="signup-form">
        @csrf

        <div class="field-group">
            <label for="name" class="field-label">Full name</label>
            <div class="field-control">
                <i class="fa-regular fa-user"></i>
                <input type="text" id="name" name="name" value="{{ old('name') }}"
                       class="field-input" placeholder="How should we address you?" autocomplete="name" required autofocus>
            </div>
            @error('name')<p class="field-error">{{ $message }}</p>@enderror
        </div>

        <button type="submit" class="signup-submit">
            Continue <i class="fa-solid fa-arrow-right text-[10px]"></i>
        </button>
    </form>

    <p class="signup-meta-link">Already learning with us? <a href="{{ route('login') }}">Log in</a></p>
    <div class="mt-8 flex justify-center"><x-copyright /></div>
</x-signup-shell>
@endsection
