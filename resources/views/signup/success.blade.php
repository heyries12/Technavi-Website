@extends('layouts.app')

@php $hideNavbar = true; @endphp
@section('title', 'Welcome to Technavi')
@section('body-class', 'signup-page')
@section('wrapper-class', 'signup-page min-h-screen')
@section('main-class', 'signup-main')

@section('content')
<x-signup-shell
    title="Your learning profile is ready"
    description="Registration is complete. Start with the component library or follow a guided tutorial through the fundamentals."
    :complete="true"
>
    <div class="success-icon"><i class="fa-solid fa-check"></i></div>

    <div class="grid gap-2 sm:grid-cols-2">
        <a href="/parts/core" class="primary-button !min-h-12">Explore components <i class="fa-solid fa-arrow-right text-[10px]"></i></a>
        <a href="{{ route('tutorial') }}" class="secondary-button !min-h-12">View tutorials</a>
    </div>

    <p class="signup-meta-link">Prefer to look around first? <a href="{{ route('home.page') }}">Return to overview</a></p>
    <div class="mt-8 flex justify-center"><x-copyright /></div>
</x-signup-shell>
@endsection
