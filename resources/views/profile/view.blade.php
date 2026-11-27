@extends('layouts.app')

@section('title', 'Profile | Technavi')
@section('wrapper-class', 'min-h-screen')
@section('main-class', 'relative')

@section('content')
@php $user = auth()->user(); @endphp

<section class="account-page">
    <div class="account-page-grid" aria-hidden="true"></div>
    <div class="account-shell">
        <x-account-nav />

        <header class="account-heading">
            <div>
                <span class="eyebrow">Account intelligence</span>
                <h1>Your profile.</h1>
            </div>
            <p>A focused view of your Technavi identity, learning context, and hardware expertise.</p>
        </header>

        @if(session('success'))
            <div class="account-alert success" role="status"><i class="fa-solid fa-check"></i><span>{{ session('success') }}</span></div>
        @endif

        <article class="account-profile-hero">
            <div class="account-avatar-wrap">
                <div class="account-avatar">
                    @if($user->profile_image_url)
                        <img src="{{ $user->profile_image_url }}" alt="{{ $user->name }} profile picture">
                    @else
                        <span>{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                    @endif
                </div>
                <span class="account-online"><i></i> Active account</span>
            </div>

            <div class="account-identity">
                <span class="font-mono-tech">Technavi member / {{ str_pad((string) $user->id, 4, '0', STR_PAD_LEFT) }}</span>
                <h2>{{ $user->name }}</h2>
                <p>{{ $user->email }}</p>
                <div class="account-badges">
                    <span>{{ ucfirst($user->role) }}</span>
                    @if($user->profession)<span>{{ $user->profession }}</span>@endif
                </div>
            </div>

            <div class="account-hero-actions">
                <a href="{{ route('profile.edit') }}" class="primary-button">Edit profile <i class="fa-solid fa-arrow-right text-[10px]"></i></a>
                <a href="{{ route('settings') }}" class="secondary-button">Account settings</a>
            </div>
        </article>

        <div class="account-section-heading">
            <div><span class="font-mono-tech">Profile data</span><h2>Personal information</h2></div>
            <p>Details used to personalize your learning context.</p>
        </div>

        <div class="account-fact-grid">
            <article><i class="fa-solid fa-briefcase"></i><span>Profession</span><strong>{{ $user->profession ?: 'Not specified' }}</strong></article>
            <article><i class="fa-solid fa-location-dot"></i><span>Location</span><strong>{{ $user->phone ?: 'Not specified' }}</strong></article>
            <article><i class="fa-solid fa-shield-halved"></i><span>Account role</span><strong>{{ ucfirst($user->role) }}</strong></article>
            <article><i class="fa-regular fa-calendar"></i><span>Age</span><strong>{{ $user->age ?: 'Not specified' }}</strong></article>
        </div>

        <div class="account-content-grid">
            <article class="account-content-panel">
                <span class="font-mono-tech">About</span>
                <h3>Background and interests</h3>
                <p>{{ $user->bio ?: 'Add a short introduction to give your learning profile more context.' }}</p>
            </article>

            <article class="account-content-panel">
                <span class="font-mono-tech">Expertise</span>
                <h3>Knowledge areas</h3>
                @if($user->expertise)
                    <div class="account-skill-list">
                        @foreach(explode(',', $user->expertise) as $skill)
                            <span>{{ trim($skill) }}</span>
                        @endforeach
                    </div>
                @else
                    <p>Add your hardware interests and technical strengths.</p>
                @endif
            </article>
        </div>
    </div>
</section>
@endsection
