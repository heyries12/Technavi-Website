<nav class="account-tabs" aria-label="Account navigation">
    <a href="{{ route('profile') }}" @class(['active' => request()->routeIs('profile')])>
        <i class="fa-regular fa-user"></i> Overview
    </a>
    <a href="{{ route('profile.edit') }}" @class(['active' => request()->routeIs('profile.edit')])>
        <i class="fa-solid fa-pen"></i> Edit profile
    </a>
    <a href="{{ route('settings') }}" @class(['active' => request()->routeIs('settings')])>
        <i class="fa-solid fa-sliders"></i> Settings
    </a>
</nav>
