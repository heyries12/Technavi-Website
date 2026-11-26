<header class="site-header"
        x-data="{ mobileOpen: false, partsOpen: false, profileOpen: false, searchOpen: false, signOutOpen: false }"
        @keydown.escape.window="mobileOpen = false; partsOpen = false; profileOpen = false; searchOpen = false; signOutOpen = false">
    <nav class="site-nav" aria-label="Primary navigation">
        <a href="{{ route('home.page') }}" class="text-white no-underline" aria-label="Technavi home">
            <x-logo />
        </a>

        <div class="site-nav-links">
            <a href="{{ route('home.page') }}" class="site-nav-link {{ request()->routeIs('home.page') ? 'active' : '' }}">Overview</a>
            <a href="{{ route('about') }}" class="site-nav-link {{ request()->routeIs('about') ? 'active' : '' }}">About</a>

            <div class="relative" @click.outside="partsOpen = false">
                @auth
                    <button type="button" class="site-nav-link flex items-center gap-2 {{ request()->routeIs('parts.*') ? 'active' : '' }}"
                            @click="partsOpen = !partsOpen">
                        Components <i class="fa-solid fa-chevron-down text-[8px] transition-transform" :class="{ 'rotate-180': partsOpen }"></i>
                    </button>
                    <div x-cloak x-show="partsOpen" x-transition.origin.top.right class="nav-dropdown">
                        <a href="/parts/core" class="nav-dropdown-link"><i class="fa-solid fa-microchip w-4 text-cyan-300"></i>Core components</a>
                        <a href="/parts/graphics" class="nav-dropdown-link"><i class="fa-solid fa-display w-4 text-cyan-300"></i>Graphics & performance</a>
                        <a href="/parts/peripheral" class="nav-dropdown-link"><i class="fa-solid fa-keyboard w-4 text-cyan-300"></i>Peripheral devices</a>
                        <a href="/parts/network" class="nav-dropdown-link"><i class="fa-solid fa-network-wired w-4 text-cyan-300"></i>Network & connectivity</a>
                        <a href="/parts/external" class="nav-dropdown-link"><i class="fa-solid fa-hard-drive w-4 text-cyan-300"></i>External devices</a>
                    </div>
                @else
                    <button type="button" class="site-nav-link" @click="isLoginModalOpen = true">Components</button>
                @endauth
            </div>

            @auth
                <a href="{{ route('tutorial') }}" class="site-nav-link {{ request()->routeIs('tutorial*') ? 'active' : '' }}">Tutorials</a>
            @else
                <button type="button" class="site-nav-link" @click="isLoginModalOpen = true">Tutorials</button>
            @endauth
        </div>

        <div class="desktop-nav-actions flex items-center gap-2">
            @auth
                <div class="relative" @click.outside="searchOpen = false">
                    <button type="button" class="nav-action !w-10 !px-0" @click="searchOpen = !searchOpen" aria-label="Search">
                        <i class="fa-solid fa-magnifying-glass"></i>
                    </button>
                    <div x-cloak x-show="searchOpen" x-transition.origin.top.right class="nav-dropdown !w-80">
                        <form action="{{ route('search') }}" method="GET" class="flex items-center gap-2">
                            <i class="fa-solid fa-magnifying-glass ml-2 text-xs text-slate-500"></i>
                            <input type="search" name="q" placeholder="Search components and guides" class="min-w-0 flex-1 bg-transparent px-2 py-2 text-xs text-white outline-none placeholder:text-slate-600">
                            <button type="submit" class="nav-action !min-h-8 !px-3">Search</button>
                        </form>
                    </div>
                </div>

                <div class="relative" @click.outside="profileOpen = false">
                    <button type="button" class="nav-action" @click="profileOpen = !profileOpen">
                        <span class="grid h-6 w-6 place-items-center rounded-md bg-cyan-300/10 text-[10px] text-cyan-200">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </span>
                        <span class="max-w-28 truncate">{{ auth()->user()->name }}</span>
                        <i class="fa-solid fa-chevron-down text-[8px]"></i>
                    </button>
                    <div x-cloak x-show="profileOpen" x-transition.origin.top.right class="nav-dropdown">
                        <div class="mb-1 border-b border-white/10 px-3 py-2">
                            <p class="truncate text-xs font-semibold text-white">{{ auth()->user()->name }}</p>
                            <p class="mt-1 truncate text-[10px] text-slate-500">{{ auth()->user()->email }}</p>
                        </div>
                        <a href="{{ route('profile') }}" class="nav-dropdown-link"><i class="fa-regular fa-user w-4"></i>Profile</a>
                        <a href="{{ route('settings') }}" class="nav-dropdown-link"><i class="fa-solid fa-sliders w-4"></i>Settings</a>
                        <button type="button" class="nav-dropdown-link w-full text-rose-300" @click="profileOpen = false; signOutOpen = true">
                            <i class="fa-solid fa-arrow-right-from-bracket w-4"></i>Sign out
                        </button>
                    </div>
                </div>
            @else
                <a href="{{ route('login') }}" class="nav-action border-transparent bg-transparent">Log in</a>
                <a href="{{ route('signup.step1') }}" class="nav-action nav-action-primary">Create account</a>
            @endauth
        </div>

        <button type="button" class="mobile-nav-toggle nav-action !w-10 !px-0" @click="mobileOpen = !mobileOpen" aria-label="Toggle navigation">
            <i class="fa-solid" :class="mobileOpen ? 'fa-xmark' : 'fa-bars'"></i>
        </button>
    </nav>

    <div x-cloak x-show="mobileOpen" x-transition.opacity class="mobile-nav-panel">
        <div class="mx-auto grid w-[min(100%-2rem,1240px)] gap-1 py-3">
            <a href="{{ route('home.page') }}" class="nav-dropdown-link">Overview</a>
            <a href="{{ route('about') }}" class="nav-dropdown-link">About</a>
            @auth
                <a href="/parts/core" class="nav-dropdown-link">Component library</a>
                <a href="{{ route('tutorial') }}" class="nav-dropdown-link">Tutorials</a>
                <a href="{{ route('profile') }}" class="nav-dropdown-link">Profile</a>
                <a href="{{ route('settings') }}" class="nav-dropdown-link">Settings</a>
                <button type="button" class="nav-dropdown-link text-rose-300" @click="mobileOpen = false; signOutOpen = true">Sign out</button>
            @else
                <button type="button" class="nav-dropdown-link" @click="mobileOpen = false; isLoginModalOpen = true">Component library</button>
                <button type="button" class="nav-dropdown-link" @click="mobileOpen = false; isLoginModalOpen = true">Tutorials</button>
                <div class="mt-2 grid grid-cols-2 gap-2 border-t border-white/10 pt-3">
                    <a href="{{ route('login') }}" class="nav-action">Log in</a>
                    <a href="{{ route('signup.step1') }}" class="nav-action nav-action-primary">Create account</a>
                </div>
            @endauth
        </div>
    </div>

    <div x-cloak x-show="signOutOpen" x-transition.opacity @click="signOutOpen = false"
         class="fixed inset-0 z-[80] flex items-center justify-center bg-black/75 p-4 backdrop-blur-sm">
        <div x-show="signOutOpen" x-transition.scale.origin.center @click.stop
             class="w-full max-w-sm rounded-2xl border border-white/10 bg-[#0b1220] p-6 shadow-2xl">
            <span class="mb-5 grid h-11 w-11 place-items-center rounded-xl border border-rose-400/20 bg-rose-400/5 text-rose-300">
                <i class="fa-solid fa-arrow-right-from-bracket"></i>
            </span>
            <h2 class="font-display text-xl font-semibold">End your session?</h2>
            <p class="mt-2 text-sm leading-6 text-slate-400">You can sign back in at any time to continue learning.</p>
            <div class="mt-6 grid grid-cols-2 gap-2">
                <button type="button" class="nav-action" @click="signOutOpen = false">Cancel</button>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="nav-action w-full border-rose-400/20 bg-rose-400/10 text-rose-200 hover:bg-rose-400/15">Sign out</button>
                </form>
            </div>
        </div>
    </div>

    <div x-cloak x-show="isLoginModalOpen" x-transition.opacity @click="isLoginModalOpen = false"
         class="fixed inset-0 z-[80] flex items-center justify-center bg-black/75 p-4 backdrop-blur-sm">
        <div x-show="isLoginModalOpen" x-transition.scale.origin.center @click.stop
             class="w-full max-w-md rounded-2xl border border-white/10 bg-[#0b1220] p-7 shadow-2xl">
            <span class="mb-5 grid h-11 w-11 place-items-center rounded-xl border border-cyan-300/20 bg-cyan-300/5 text-cyan-300">
                <i class="fa-solid fa-lock"></i>
            </span>
            <p class="font-mono-tech mb-2 text-[10px] uppercase tracking-[0.16em] text-cyan-300">Member access</p>
            <h2 class="font-display text-2xl font-semibold tracking-tight">Continue your learning path</h2>
            <p class="mt-3 text-sm leading-6 text-slate-400">Sign in to open the component library and guided tutorials, or create your free account.</p>
            <div class="mt-7 grid gap-2 sm:grid-cols-2">
                <a href="{{ route('login') }}" class="secondary-button !min-h-12">Log in</a>
                <a href="{{ route('signup.step1') }}" class="primary-button !min-h-12">Create account</a>
            </div>
            <div class="auth-divider">or</div>
            <a href="{{ route('auth.google.redirect') }}" class="google-button">
                <i class="fa-brands fa-google"></i> Continue with Google
            </a>
            <button type="button" class="mt-4 w-full py-2 text-xs text-slate-500 hover:text-slate-300" @click="isLoginModalOpen = false">Not now</button>
        </div>
    </div>
</header>
