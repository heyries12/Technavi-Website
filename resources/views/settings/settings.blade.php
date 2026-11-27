@extends('layouts.app')

@section('title', 'Settings | Technavi')
@section('wrapper-class', 'min-h-screen')
@section('main-class', 'relative')

@section('content')
<section class="account-page" x-data="{ showPassword: false }">
    <div class="account-page-grid" aria-hidden="true"></div>
    <div class="account-shell account-shell-narrow">
        <x-account-nav />

        <header class="account-heading">
            <div><span class="eyebrow">Account controls</span><h1>Settings.</h1></div>
            <p>Manage sign-in credentials and the personal context connected to your Technavi account.</p>
        </header>

        @if(session('success'))<div class="account-alert success" role="status"><i class="fa-solid fa-check"></i><span>{{ session('success') }}</span></div>@endif
        @if(session('error'))<div class="account-alert error" role="alert"><i class="fa-solid fa-triangle-exclamation"></i><span>{{ session('error') }}</span></div>@endif

        <form method="POST" action="{{ route('settings.update') }}" class="account-form">
            @csrf

            <section class="account-panel">
                <div class="account-panel-heading"><span><i class="fa-solid fa-shield-halved"></i></span><div><small>Section 01</small><h2>Account and security</h2></div></div>
                <div class="account-field-grid">
                    <label class="account-field"><span>Full name</span><input class="account-input" type="text" name="name" value="{{ old('name', $user->name) }}" required>@error('name')<small>{{ $message }}</small>@enderror</label>
                    <label class="account-field"><span>Email address</span><input class="account-input" type="email" name="email" value="{{ old('email', $user->email) }}" required>@error('email')<small>{{ $message }}</small>@enderror</label>
                    <label class="account-field"><span>New password <em>Optional</em></span><div class="account-password-input"><input class="account-input" :type="showPassword ? 'text' : 'password'" name="password" autocomplete="new-password" placeholder="Create a new password"><button type="button" @click="showPassword = !showPassword" aria-label="Show or hide password"><i class="fa-regular" :class="showPassword ? 'fa-eye-slash' : 'fa-eye'"></i></button></div>@error('password')<small>{{ $message }}</small>@enderror</label>
                    <label class="account-field"><span>Confirm password</span><input class="account-input" :type="showPassword ? 'text' : 'password'" name="password_confirmation" autocomplete="new-password" placeholder="Repeat the new password"></label>
                </div>
                <div class="password-requirements"><span>8+ characters</span><span>uppercase</span><span>lowercase</span><span>number</span><span>symbol</span></div>
            </section>

            <section class="account-panel">
                <div class="account-panel-heading"><span><i class="fa-regular fa-address-card"></i></span><div><small>Section 02</small><h2>Profile information</h2></div></div>
                <div class="account-field-grid">
                    <label class="account-field"><span>Profession / title</span><input class="account-input" type="text" name="profession" value="{{ old('profession', $user->profession) }}" placeholder="PC builder, student, technician">@error('profession')<small>{{ $message }}</small>@enderror</label>
                    <label class="account-field"><span>Location</span><input class="account-input" type="text" name="location" value="{{ old('location', $user->phone) }}" placeholder="City, country">@error('location')<small>{{ $message }}</small>@enderror</label>
                    <label class="account-field"><span>Account role</span><input class="account-input readonly" type="text" value="{{ ucfirst($user->role) }}" readonly><em>Managed by Technavi and cannot be changed here.</em></label>
                    <label class="account-field"><span>Age</span><input class="account-input" type="number" name="age" value="{{ old('age', $user->age) }}" min="13" max="120" placeholder="Age">@error('age')<small>{{ $message }}</small>@enderror</label>
                </div>
                <label class="account-field"><span>About me</span><textarea class="account-input" name="about" rows="5" placeholder="Share your background and hardware interests">{{ old('about', $user->bio) }}</textarea>@error('about')<small>{{ $message }}</small>@enderror</label>
                <label class="account-field"><span>Areas of expertise</span><input class="account-input" type="text" name="expertise" value="{{ old('expertise', $user->expertise) }}" placeholder="Gaming PCs, networking, cooling systems"><em>Separate multiple areas with commas.</em>@error('expertise')<small>{{ $message }}</small>@enderror</label>
            </section>

            <div class="account-form-actions">
                <a href="{{ route('profile') }}" class="secondary-button">Cancel</a>
                <button type="submit" class="primary-button">Save changes <i class="fa-solid fa-check text-[10px]"></i></button>
            </div>
        </form>
    </div>
</section>
@endsection
