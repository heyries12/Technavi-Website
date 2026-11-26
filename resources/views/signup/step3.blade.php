@extends('layouts.app')

@php $hideNavbar = true; @endphp
@section('title', 'Student details | Technavi')
@section('body-class', 'signup-page')
@section('wrapper-class', 'signup-page min-h-screen')
@section('main-class', 'signup-main')

@section('content')
<x-signup-shell
    title="Confirm your student identity"
    description="Enter the name you want associated with your student learning profile."
    :step="3"
    :total="4"
    :back-url="route('signup.step2')"
>
    <form action="{{ route('signup.process3') }}" method="POST" class="signup-form">
        @csrf
        <div class="field-group">
            <label for="student_name" class="field-label">Student name</label>
            <div class="field-control">
                <i class="fa-regular fa-user"></i>
                <input type="text" id="student_name" name="student_name" value="{{ old('student_name', session('signup.name')) }}"
                       class="field-input" placeholder="Your full name" autocomplete="name" required>
            </div>
            @error('student_name')<p class="field-error">{{ $message }}</p>@enderror
        </div>
        <button type="submit" class="signup-submit">Continue <i class="fa-solid fa-arrow-right text-[10px]"></i></button>
    </form>
    <div class="mt-8 flex justify-center"><x-copyright /></div>
</x-signup-shell>
@endsection
