@extends('layouts.app')

@section('title', 'Edit Profile | Technavi')
@section('wrapper-class', 'min-h-screen')
@section('main-class', 'relative')

@section('content')
@php $user = auth()->user(); @endphp

<section class="account-page" x-data="{ preview: null }">
    <div class="account-page-grid" aria-hidden="true"></div>
    <div class="account-shell account-shell-narrow">
        <x-account-nav />

        <header class="account-heading">
            <div><span class="eyebrow">Identity controls</span><h1>Edit profile.</h1></div>
            <p>Keep your account context current without changing your protected access level.</p>
        </header>

        @if(session('error'))
            <div class="account-alert error" role="alert"><i class="fa-solid fa-triangle-exclamation"></i><span>{{ session('error') }}</span></div>
        @endif

        <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="account-form">
            @csrf

            <section class="account-panel account-photo-panel">
                <div class="account-photo-control">
                    <div class="account-avatar large">
                        <img x-cloak x-show="preview" :src="preview" alt="New profile picture preview">
                        @if($user->profile_image_url)
                            <img x-show="!preview" src="{{ $user->profile_image_url }}" alt="{{ $user->name }} profile picture">
                        @else
                            <span x-show="!preview">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                        @endif
                    </div>
                    <label for="profilePictureInput" class="account-upload-button"><i class="fa-solid fa-camera"></i><span>Choose photo</span></label>
                    <input type="file" id="profilePictureInput" name="profile_picture" accept="image/jpeg,image/png,image/jpg,image/gif" class="sr-only"
                           @change="preview = $event.target.files[0] ? URL.createObjectURL($event.target.files[0]) : null">
                    <small>JPG, PNG, or GIF. Maximum 2 MB.</small>
                    @error('profile_picture')<p class="account-field-error">{{ $message }}</p>@enderror
                </div>
                <div>
                    <span class="font-mono-tech">Profile image</span>
                    <h2>Make your account recognizable.</h2>
                    <p>Your image appears in your profile and account controls. Uploaded files on the free host may reset after a service redeploy.</p>
                </div>
            </section>

            <section class="account-panel">
                <div class="account-panel-heading"><span><i class="fa-regular fa-user"></i></span><div><small>Section 01</small><h2>Identity</h2></div></div>
                <div class="account-field-grid">
                    <label class="account-field"><span>Full name</span><input class="account-input" type="text" name="name" value="{{ old('name', $user->name) }}" required>@error('name')<small>{{ $message }}</small>@enderror</label>
                    <label class="account-field"><span>Profession / title</span><input class="account-input" type="text" name="profession" value="{{ old('profession', $user->profession) }}" placeholder="PC builder, student, technician">@error('profession')<small>{{ $message }}</small>@enderror</label>
                    <label class="account-field"><span>Email address</span><input class="account-input readonly" type="email" value="{{ $user->email }}" readonly></label>
                    <label class="account-field"><span>Account role</span><input class="account-input readonly" type="text" value="{{ ucfirst($user->role) }}" readonly></label>
                    <label class="account-field"><span>Location</span><input class="account-input" type="text" name="location" value="{{ old('location', $user->phone) }}" placeholder="City, country">@error('location')<small>{{ $message }}</small>@enderror</label>
                    <label class="account-field"><span>Age</span><input class="account-input" type="number" name="age" value="{{ old('age', $user->age) }}" min="13" max="120" placeholder="Age">@error('age')<small>{{ $message }}</small>@enderror</label>
                </div>
            </section>

            <section class="account-panel">
                <div class="account-panel-heading"><span><i class="fa-solid fa-fingerprint"></i></span><div><small>Section 02</small><h2>Learning context</h2></div></div>
                <label class="account-field"><span>About me</span><textarea class="account-input" name="description" rows="5" placeholder="Share your background and hardware interests">{{ old('description', $user->bio) }}</textarea>@error('description')<small>{{ $message }}</small>@enderror</label>
                <label class="account-field"><span>Areas of expertise</span><input class="account-input" type="text" name="expertise" value="{{ old('expertise', $user->expertise) }}" placeholder="Gaming PCs, networking, cooling systems"><em>Separate multiple areas with commas.</em>@error('expertise')<small>{{ $message }}</small>@enderror</label>
            </section>

            <div class="account-form-actions">
                <a href="{{ route('profile') }}" class="secondary-button">Cancel</a>
                <button type="submit" class="primary-button">Save profile <i class="fa-solid fa-check text-[10px]"></i></button>
            </div>
        </form>

        <section class="account-danger-panel">
            <div><span class="font-mono-tech">Session</span><h3>Use another account</h3><p>Sign out safely before switching to a different Technavi account.</p></div>
            <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit">Sign out <i class="fa-solid fa-arrow-right-from-bracket"></i></button></form>
        </section>
    </div>
</section>
@endsection
