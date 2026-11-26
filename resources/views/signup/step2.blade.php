@extends('layouts.app')

@php $hideNavbar = true; @endphp
@section('title', 'Choose your learning path | Technavi')
@section('body-class', 'signup-page')
@section('wrapper-class', 'signup-page min-h-screen')
@section('main-class', 'signup-main')

@section('content')
<x-signup-shell
    title="Choose your learning path"
    description="Your selection helps us frame examples and learning material around your goals."
    :step="2"
    :total="3"
    :back-url="route('signup.step1')"
>
    <form action="{{ route('signup.process2') }}" method="POST" class="role-grid">
        @csrf

        <button type="submit" name="role" value="student" class="role-option">
            <span class="role-option-icon"><i class="fa-solid fa-graduation-cap"></i></span>
            <span>
                <strong>Student</strong>
                <small>Build practical context around your coursework and technical foundations.</small>
            </span>
            <i class="fa-solid fa-arrow-right"></i>
        </button>

        <button type="submit" name="role" value="professional" class="role-option">
            <span class="role-option-icon"><i class="fa-solid fa-laptop-code"></i></span>
            <span>
                <strong>IT professional</strong>
                <small>Refresh core knowledge and access a focused technical reference.</small>
            </span>
            <i class="fa-solid fa-arrow-right"></i>
        </button>

        @error('role')<p class="field-error text-center">{{ $message }}</p>@enderror
    </form>

    <div class="mt-8 flex justify-center"><x-copyright /></div>
</x-signup-shell>
@endsection
