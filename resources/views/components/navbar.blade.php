{{--
    Shared Navigation Bar Component
    
    Usage:
    <x-navbar />
    
    The component automatically detects the active page using request()->is()
--}}

<style>
    [x-cloak] {
        display: none !important;
    }
</style>

@php
    // Detect if we're on a signup page
    $isSignupPage = request()->is('signup') ||
                    request()->is('signup/*') ||
                    request()->routeIs('signup.*') ||
                    request()->routeIs('home'); // Root is signup step1
@endphp

<div x-data="{ isSearchActive: false, isLibraryOpen: false, isSideNavOpen: false, isSignOutModalOpen: false, isLibrarySideOpen: false, isProfileDropdownOpen: false }" @click.away="if (isSideNavOpen) isSideNavOpen = false; if (isProfileDropdownOpen) isProfileDropdownOpen = false">
<nav class="w-full flex flex-row justify-between items-center p-4 px-8 fixed top-0 left-0 right-0 z-20 bg-slate-800"
     @click.stop>
    
    <!-- Left: Search Bar -->
    <div class="relative w-full md:w-80" @click.stop>
        <form action="{{ route('search') }}" method="GET" class="flex items-center bg-white/10 backdrop-blur-md border border-white/20 rounded-full px-4 py-2.5 shadow-lg hover:bg-white/15 transition-all"
              @guest onsubmit="event.preventDefault(); isLoginModalOpen = true;" @else @if($isSignupPage) onsubmit="event.preventDefault(); alert('Sign up first to proceed'); return false;" @endif @endguest>
            <i class="fa-solid fa-bars text-gray-300 mr-3 cursor-pointer hover:text-white transition"
               @click.prevent="isSideNavOpen = true"></i>
            <input type="text" name="q" placeholder="Search pages, components..."
                   class="bg-transparent outline-none text-white placeholder-gray-400 w-full text-sm"
                   @focus="isSearchActive = true; isLibraryOpen = false"
                   @keydown.escape="isSearchActive = false">
            <button type="submit" class="focus:outline-none">
                <i class="fa-solid fa-magnifying-glass text-gray-300 ml-2 cursor-pointer hover:text-white transition"></i>
            </button>
        </form>
        
        <!-- Search Dropdown -->
        <div x-show="isSearchActive"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 scale-95"
             x-transition:enter-end="opacity-100 scale-100"
             x-transition:leave="transition ease-in duration-100"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="absolute top-14 left-0 w-full bg-white/95 backdrop-blur-md rounded-xl shadow-2xl p-2 z-50 border border-white/50 origin-top">
    <ul class="flex flex-col text-xs font-semibold text-slate-500">
        <li class="border-b border-slate-200/60 last:border-0">
            @guest
                <a href="#" @click.prevent="isLoginModalOpen = true"
                   class="w-full text-left px-3 py-3 hover:bg-slate-100 rounded-lg transition-colors flex items-center gap-3 block">
                    <i class="fa-solid fa-magnifying-glass text-gray-400"></i>
                    Core Components
                </a>
            @else
                <a href="/parts/core"
                   @if($isSignupPage) onclick="event.preventDefault(); alert('Sign up first to proceed'); return false;" @endif
                   class="w-full text-left px-3 py-3 hover:bg-slate-100 rounded-lg transition-colors flex items-center gap-3 block">
                    <i class="fa-solid fa-magnifying-glass text-gray-400"></i>
                    Core Components
                </a>
            @endguest
        </li>
        <li class="border-b border-slate-200/60 last:border-0">
            @guest
                <a href="#" @click.prevent="isLoginModalOpen = true"
                   class="w-full text-left px-3 py-3 hover:bg-slate-100 rounded-lg transition-colors flex items-center gap-3 block">
                    <i class="fa-solid fa-magnifying-glass text-gray-400"></i>
                    Graphics Card
                </a>
            @else
                <a href="/parts/graphics"
                   @if($isSignupPage) onclick="event.preventDefault(); alert('Sign up first to proceed'); return false;" @endif
                   class="w-full text-left px-3 py-3 hover:bg-slate-100 rounded-lg transition-colors flex items-center gap-3 block">
                    <i class="fa-solid fa-magnifying-glass text-gray-400"></i>
                    Graphics Card
                </a>
            @endguest
        </li>
            </ul>
        </div>
    </div>

    <!-- Right: Navigation -->
    <div class="flex items-center gap-3">
        <!-- Home Button -->
        <a href="{{ route('home.page') }}"
           @click="isLibraryOpen = false; isSearchActive = false"
           class="bg-white/10 backdrop-blur-md border border-white/20 text-white w-11 h-10 rounded-xl flex items-center justify-center shadow-lg hover:bg-white/20 transition-all">
            <i class="fa-solid fa-house text-lg"></i>
        </a>

        <!-- Navigation Pill -->
        <div class="bg-white/10 backdrop-blur-md border border-white/20 rounded-full px-6 py-2 shadow-lg flex items-center gap-5 text-[11px] font-bold text-gray-300 uppercase tracking-wide hover:bg-white/15 transition-all">
            @guest
                <a href="#" @click.prevent="isLoginModalOpen = true; isLibraryOpen = false; isSearchActive = false"
                   class="font-bold {{ request()->is('about') ? 'text-cyan-400' : 'hover:text-cyan-400 transition' }}">ABOUT</a>
            @else
                <a href="/about"
                   @click="isLibraryOpen = false; isSearchActive = false"
                   @if($isSignupPage) onclick="event.preventDefault(); alert('Sign up first to proceed'); return false;" @endif
                   class="font-bold {{ request()->is('about') ? 'text-cyan-400' : 'hover:text-cyan-400 transition' }}">ABOUT</a>
            @endguest
            
            <div class="relative" @click.stop>
                @guest
                    <button @click="isLoginModalOpen = true"
                            x-ref="libraryButton"
                            x-init="console.log('Library Button Initial Width:', $refs.libraryButton?.offsetWidth)"
                            class="font-bold {{ request()->is('parts/*') ? 'text-cyan-400' : 'hover:text-cyan-400 transition' }} flex items-center focus:outline-none">
                        LIBRARY PARTS <i class="fa-solid fa-chevron-down ml-2 text-[9px]"></i>
                    </button>
                @else
                    <button @click="@if($isSignupPage) alert('Sign up first to proceed'); @else isLibraryOpen = !isLibraryOpen; isSearchActive = false; console.log('Library Button Width on Click:', $el.offsetWidth); console.log('Has font-bold:', $el.classList.contains('font-bold')); @endif"
                            x-ref="libraryButton"
                            x-init="console.log('Library Button Initial Width:', $refs.libraryButton?.offsetWidth); console.log('Initial Classes:', $refs.libraryButton?.className)"
                            class="font-bold {{ request()->is('parts/*') ? 'text-cyan-400' : 'hover:text-cyan-400 transition' }} flex items-center focus:outline-none">
                        LIBRARY PARTS <i class="fa-solid fa-chevron-down ml-2 text-[9px]" :class="{'rotate-180': isLibraryOpen}"></i>
                    </button>
                @endguest
                
                <!-- Library Dropdown Menu -->
                @auth
                <div x-show="isLibraryOpen"
                     x-transition:enter="transition ease-out duration-200"
                     x-transition:enter-start="opacity-0 scale-95"
                     x-transition:enter-end="opacity-100 scale-100"
                     x-transition:leave="transition ease-in duration-100"
                     x-transition:leave-start="opacity-100"
                     x-transition:leave-end="opacity-0"
                     class="absolute top-full right-0 mt-4 w-64 bg-white rounded-xl shadow-2xl p-2 z-50 border border-slate-100 origin-top-right">
                    <ul class="flex flex-col text-xs font-bold text-slate-600">
                        <li class="border-b border-slate-100 last:border-0">
                            <a href="/parts/core"
                               @if($isSignupPage) onclick="event.preventDefault(); alert('Sign up first to proceed'); return false;" @endif
                               class="block px-4 py-3 hover:bg-slate-50 rounded-lg transition-colors">
                                CORE COMPONENTS
                            </a>
                        </li>
                        <li class="border-b border-slate-100 last:border-0">
                            <a href="/parts/peripheral"
                               @if($isSignupPage) onclick="event.preventDefault(); alert('Sign up first to proceed'); return false;" @endif
                               class="block px-4 py-3 hover:bg-slate-50 rounded-lg transition-colors">
                                PERIPHERAL DEVICES
                            </a>
                        </li>
                        <li class="border-b border-slate-100 last:border-0">
                            <a href="/parts/external"
                               @if($isSignupPage) onclick="event.preventDefault(); alert('Sign up first to proceed'); return false;" @endif
                               class="block px-4 py-3 hover:bg-slate-50 rounded-lg transition-colors">
                                EXTERNAL DEVICES
                            </a>
                        </li>
                        <li class="border-b border-slate-100 last:border-0">
                            <a href="/parts/graphics"
                               @if($isSignupPage) onclick="event.preventDefault(); alert('Sign up first to proceed'); return false;" @endif
                               class="block px-4 py-3 hover:bg-slate-50 rounded-lg transition-colors">
                                GRAPHICS & PERFORMANCE
                            </a>
                        </li>
                        <li>
                            <a href="/parts/network"
                               @if($isSignupPage) onclick="event.preventDefault(); alert('Sign up first to proceed'); return false;" @endif
                               class="block px-4 py-3 hover:bg-slate-50 rounded-lg transition-colors">
                                NETWORK & CONNECTIVITY
                            </a>
                        </li>
                    </ul>
                </div>
                @endauth
            </div>
            
            @guest
                <a href="#" @click.prevent="isLoginModalOpen = true; isLibraryOpen = false; isSearchActive = false"
                   class="font-bold {{ request()->is('tutorial') ? 'text-cyan-400' : 'hover:text-cyan-400 transition' }}">TUTORIAL</a>
            @else
                <a href="/tutorial"
                   @click="isLibraryOpen = false; isSearchActive = false"
                   @if($isSignupPage) onclick="event.preventDefault(); alert('Sign up first to proceed'); return false;" @endif
                   class="font-bold {{ request()->is('tutorial') ? 'text-cyan-400' : 'hover:text-cyan-400 transition' }}">TUTORIAL</a>
            @endguest
            
            <div class="w-[1px] h-5 bg-white/30"></div>
            
            @guest
                <a href="#" @click.prevent="isLoginModalOpen = true; isLibraryOpen = false; isSearchActive = false"
                   class="text-gray-300 hover:text-white text-base">
                    <i class="fa-solid fa-user"></i>
                </a>
            @else
                <div class="relative" @click.stop>
                    <button @click="@if($isSignupPage) alert('Sign up first to proceed'); @else isProfileDropdownOpen = !isProfileDropdownOpen; isLibraryOpen = false; isSearchActive = false; @endif"
                            class="text-gray-300 hover:text-white text-base focus:outline-none">
                        <i class="fa-solid fa-user"></i>
                    </button>
                    
                    <!-- Profile Dropdown Menu -->
                    <div x-show="isProfileDropdownOpen"
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0 scale-95"
                         x-transition:enter-end="opacity-100 scale-100"
                         x-transition:leave="transition ease-in duration-100"
                         x-transition:leave-start="opacity-100"
                         x-transition:leave-end="opacity-0"
                         class="absolute top-full right-0 mt-4 w-64 bg-white rounded-xl shadow-2xl p-4 z-50 border border-slate-100 origin-top-right">
                        
                        <!-- User Info (Clickable) -->
                        <a href="{{ route('profile') }}"
                           class="flex items-center gap-3 pb-3 border-b border-slate-100 hover:bg-slate-50 rounded-lg px-2 py-2 -mx-2 transition">
                            @if(auth()->user()->profile_picture)
                                <img src="{{ asset('storage/' . auth()->user()->profile_picture) }}"
                                     alt="Profile"
                                     class="w-12 h-12 rounded-full object-cover border-2 border-slate-200">
                            @else
                                <div class="w-12 h-12 rounded-full bg-gradient-to-br from-blue-500 to-cyan-400 flex items-center justify-center text-white font-bold text-lg border-2 border-slate-200">
                                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                </div>
                            @endif
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-semibold text-slate-800 truncate">{{ auth()->user()->name }}</p>
                                <p class="text-xs text-slate-500 truncate">{{ auth()->user()->email }}</p>
                            </div>
                        </a>
                        
                        <!-- Sign Out Button -->
                        <button @click.stop="isProfileDropdownOpen = false; isSignOutModalOpen = true; console.log('Modal state:', isSignOutModalOpen);"
                                class="w-full mt-3 flex items-center gap-3 px-4 py-2.5 text-red-600 hover:bg-red-50 rounded-lg transition font-medium text-sm">
                            <i class="fa-solid fa-right-from-bracket text-base"></i>
                            <span>Sign Out</span>
                        </button>
                    </div>
                </div>
            @endguest
        </div>
    </div>
</nav>

<!-- Side Navigation Overlay (moved outside nav) -->
    
    <div x-show="isSideNavOpen"
         x-cloak
         x-transition:enter="transition-opacity ease-linear duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition-opacity ease-linear duration-300"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         @click="isSideNavOpen = false"
         class="fixed inset-0 bg-black bg-opacity-50 z-[60]">
    </div>

    <!-- Side Navigation Panel -->
    <div x-show="isSideNavOpen"
         x-cloak
         x-transition:enter="transition ease-in-out duration-300 transform"
         x-transition:enter-start="-translate-x-full"
         x-transition:enter-end="translate-x-0"
         x-transition:leave="transition ease-in-out duration-300 transform"
         x-transition:leave-start="translate-x-0"
         x-transition:leave-end="-translate-x-full"
         class="fixed top-0 left-0 h-screen w-80 bg-white shadow-2xl z-[70] overflow-y-auto">
        
        <!-- Side Nav Header -->
        <div class="flex items-center justify-between p-6 border-b border-gray-200">
            <h2 class="text-xl font-bold text-gray-800">Menu</h2>
            <button @click="isSideNavOpen = false" class="text-gray-500 hover:text-gray-700 transition">
                <i class="fa-solid fa-xmark text-2xl"></i>
            </button>
        </div>

        <!-- Navigation Items -->
        <div class="p-4">
            <!-- Home -->
            <a href="{{ route('home.page') }}"
               class="flex items-center gap-3 px-4 py-3 text-gray-700 hover:bg-gray-100 rounded-lg transition {{ request()->is('home') ? 'bg-blue-50 text-blue-600 font-semibold' : '' }}">
                <i class="fa-solid fa-house text-lg w-5"></i>
                <span class="font-medium">Home</span>
            </a>

            <!-- About -->
            @guest
                <a href="#" @click.prevent="isLoginModalOpen = true"
                   class="flex items-center gap-3 px-4 py-3 text-gray-700 hover:bg-gray-100 rounded-lg transition {{ request()->is('about') ? 'bg-blue-50 text-blue-600 font-semibold' : '' }}">
                    <i class="fa-solid fa-info-circle text-lg w-5"></i>
                    <span class="font-medium">About</span>
                </a>
            @else
                <a href="/about"
                   @if($isSignupPage) onclick="event.preventDefault(); alert('Sign up first to proceed'); return false;" @endif
                   class="flex items-center gap-3 px-4 py-3 text-gray-700 hover:bg-gray-100 rounded-lg transition {{ request()->is('about') ? 'bg-blue-50 text-blue-600 font-semibold' : '' }}">
                    <i class="fa-solid fa-info-circle text-lg w-5"></i>
                    <span class="font-medium">About</span>
                </a>
            @endguest

            <!-- Library Parts (Expandable) -->
            <div class="mt-1">
                @guest
                    <button @click="isLoginModalOpen = true"
                            class="w-full flex items-center justify-between px-4 py-3 text-gray-700 hover:bg-gray-100 rounded-lg transition {{ request()->is('parts/*') ? 'bg-blue-50 text-blue-600 font-semibold' : '' }}">
                        <div class="flex items-center gap-3">
                            <i class="fa-solid fa-book text-lg w-5"></i>
                            <span class="font-medium">Library Parts</span>
                        </div>
                        <i class="fa-solid fa-chevron-down text-sm transition-transform"></i>
                    </button>
                @else
                    <button @click="@if($isSignupPage) alert('Sign up first to proceed'); @else isLibrarySideOpen = !isLibrarySideOpen; @endif"
                            class="w-full flex items-center justify-between px-4 py-3 text-gray-700 hover:bg-gray-100 rounded-lg transition {{ request()->is('parts/*') ? 'bg-blue-50 text-blue-600 font-semibold' : '' }}">
                        <div class="flex items-center gap-3">
                            <i class="fa-solid fa-book text-lg w-5"></i>
                            <span class="font-medium">Library Parts</span>
                        </div>
                        <i class="fa-solid fa-chevron-down text-sm transition-transform" :class="{'rotate-180': isLibrarySideOpen}"></i>
                    </button>
                
                    <!-- Library Submenu -->
                    <div x-show="isLibrarySideOpen"
                         x-cloak
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0 -translate-y-2"
                         x-transition:enter-end="opacity-100 translate-y-0"
                         x-transition:leave="transition ease-in duration-150"
                         x-transition:leave-start="opacity-100"
                         x-transition:leave-end="opacity-0"
                         class="ml-8 mt-1 space-y-1">
                        <a href="/parts/core"
                           @if($isSignupPage) onclick="event.preventDefault(); alert('Sign up first to proceed'); return false;" @endif
                           class="flex items-center gap-2 px-4 py-2 text-sm text-gray-600 hover:bg-gray-100 rounded-lg transition {{ request()->is('parts/core') ? 'bg-blue-50 text-blue-600 font-semibold' : '' }}">
                            Core Components
                        </a>
                        <a href="/parts/peripheral"
                           @if($isSignupPage) onclick="event.preventDefault(); alert('Sign up first to proceed'); return false;" @endif
                           class="flex items-center gap-2 px-4 py-2 text-sm text-gray-600 hover:bg-gray-100 rounded-lg transition {{ request()->is('parts/peripheral') ? 'bg-blue-50 text-blue-600 font-semibold' : '' }}">
                            Peripheral Devices
                        </a>
                        <a href="/parts/external"
                           @if($isSignupPage) onclick="event.preventDefault(); alert('Sign up first to proceed'); return false;" @endif
                           class="flex items-center gap-2 px-4 py-2 text-sm text-gray-600 hover:bg-gray-100 rounded-lg transition {{ request()->is('parts/external') ? 'bg-blue-50 text-blue-600 font-semibold' : '' }}">
                            External Devices
                        </a>
                        <a href="/parts/graphics"
                           @if($isSignupPage) onclick="event.preventDefault(); alert('Sign up first to proceed'); return false;" @endif
                           class="flex items-center gap-2 px-4 py-2 text-sm text-gray-600 hover:bg-gray-100 rounded-lg transition {{ request()->is('parts/graphics') ? 'bg-blue-50 text-blue-600 font-semibold' : '' }}">
                            Graphics & Performance
                        </a>
                        <a href="/parts/network"
                           @if($isSignupPage) onclick="event.preventDefault(); alert('Sign up first to proceed'); return false;" @endif
                           class="flex items-center gap-2 px-4 py-2 text-sm text-gray-600 hover:bg-gray-100 rounded-lg transition {{ request()->is('parts/network') ? 'bg-blue-50 text-blue-600 font-semibold' : '' }}">
                            Network & Connectivity
                        </a>
                    </div>
                @endguest
            </div>

            <!-- Tutorial -->
            @guest
                <a href="#" @click.prevent="isLoginModalOpen = true"
                   class="flex items-center gap-3 px-4 py-3 text-gray-700 hover:bg-gray-100 rounded-lg transition {{ request()->is('tutorial') ? 'bg-blue-50 text-blue-600 font-semibold' : '' }}">
                    <i class="fa-solid fa-graduation-cap text-lg w-5"></i>
                    <span class="font-medium">Tutorial</span>
                </a>
            @else
                <a href="/tutorial"
                   @if($isSignupPage) onclick="event.preventDefault(); alert('Sign up first to proceed'); return false;" @endif
                   class="flex items-center gap-3 px-4 py-3 text-gray-700 hover:bg-gray-100 rounded-lg transition {{ request()->is('tutorial') ? 'bg-blue-50 text-blue-600 font-semibold' : '' }}">
                    <i class="fa-solid fa-graduation-cap text-lg w-5"></i>
                    <span class="font-medium">Tutorial</span>
                </a>
            @endguest

            <!-- Profile -->
            @guest
                <a href="#" @click.prevent="isLoginModalOpen = true"
                   class="flex items-center gap-3 px-4 py-3 text-gray-700 hover:bg-gray-100 rounded-lg transition {{ request()->is('profile') ? 'bg-blue-50 text-blue-600 font-semibold' : '' }}">
                    <i class="fa-solid fa-user text-lg w-5"></i>
                    <span class="font-medium">Profile</span>
                </a>
            @else
                <a href="/profile"
                   @if($isSignupPage) onclick="event.preventDefault(); alert('Sign up first to proceed'); return false;" @endif
                   class="flex items-center gap-3 px-4 py-3 text-gray-700 hover:bg-gray-100 rounded-lg transition {{ request()->is('profile') ? 'bg-blue-50 text-blue-600 font-semibold' : '' }}">
                    <i class="fa-solid fa-user text-lg w-5"></i>
                    <span class="font-medium">Profile</span>
                </a>
            @endguest

            <!-- Divider -->
            <div class="my-4 border-t border-gray-200"></div>

            <!-- Settings Section -->
            <div class="px-2">
                <h3 class="px-2 text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Settings</h3>
                
                <!-- Placeholder Settings Item -->
                @guest
                    <a href="#" @click.prevent="isLoginModalOpen = true"
                       class="flex items-center gap-3 px-4 py-3 text-gray-700 hover:bg-gray-100 rounded-lg transition {{ request()->is('settings') ? 'bg-blue-50 text-blue-600 font-semibold' : '' }}">
                        <i class="fa-solid fa-cog text-lg w-5"></i>
                        <span class="font-medium">User Settings</span>
                    </a>
                @else
                    <a href="{{ route('settings') }}"
                       @if($isSignupPage) onclick="event.preventDefault(); alert('Sign up first to proceed'); return false;" @endif
                       class="flex items-center gap-3 px-4 py-3 text-gray-700 hover:bg-gray-100 rounded-lg transition {{ request()->is('settings') ? 'bg-blue-50 text-blue-600 font-semibold' : '' }}">
                        <i class="fa-solid fa-cog text-lg w-5"></i>
                        <span class="font-medium">User Settings</span>
                    </a>
                @endguest

                <!-- Sign Out -->
                @guest
                    <a href="#" @click.prevent="isLoginModalOpen = true"
                       class="w-full flex items-center gap-3 px-4 py-3 text-red-600 hover:bg-red-50 rounded-lg transition">
                        <i class="fa-solid fa-right-from-bracket text-lg w-5"></i>
                        <span class="font-medium">Sign Out</span>
                    </a>
                @else
                    <button @click="@if($isSignupPage) alert('Sign up first to proceed'); @else isSignOutModalOpen = true; @endif"
                            class="w-full flex items-center gap-3 px-4 py-3 text-red-600 hover:bg-red-50 rounded-lg transition">
                        <i class="fa-solid fa-right-from-bracket text-lg w-5"></i>
                        <span class="font-medium">Sign Out</span>
                    </button>
                @endguest
            </div>
        </div>
    </div>

    <!-- Sign Out Confirmation Modal -->
    <div x-show="isSignOutModalOpen"
         x-cloak
         @click="isSignOutModalOpen = false"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 bg-black/60 backdrop-blur-sm z-[80] flex items-center justify-center p-4">
        
        <div x-show="isSignOutModalOpen"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 scale-95 -translate-y-4"
             x-transition:enter-end="opacity-100 scale-100 translate-y-0"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100 scale-100"
             x-transition:leave-end="opacity-0 scale-95"
             @click.stop
             class="bg-white rounded-2xl shadow-2xl max-w-md w-full overflow-hidden">
            
            <!-- Modal Header with Icon -->
            <div class="bg-gradient-to-br from-blue-500 to-blue-600 p-6 text-center">
                <div class="w-16 h-16 bg-white/20 backdrop-blur-md rounded-full flex items-center justify-center mx-auto mb-3">
                    <i class="fa-solid fa-right-from-bracket text-white text-2xl"></i>
                </div>
                <h3 class="text-2xl font-bold text-white">Sign Out</h3>
            </div>

            <!-- Modal Content -->
            <div class="p-6">
                <p class="text-gray-600 text-center mb-6 text-base">
                    Are you sure you want to sign out of your account?
                </p>

                <!-- Modal Actions -->
                <div class="flex flex-col gap-3">
                    <form action="/logout" method="POST" class="w-full">
                        @csrf
                        <button type="submit"
                                class="w-full px-5 py-3.5 bg-blue-600 text-white font-semibold rounded-xl hover:bg-blue-700 active:scale-95 transition-all shadow-lg shadow-blue-600/30">
                            <i class="fa-solid fa-right-from-bracket mr-2"></i>
                            Confirm Sign Out
                        </button>
                    </form>
                    <a href="{{ route('home.page') }}"
                       class="w-full px-5 py-3.5 bg-slate-100 text-slate-700 font-semibold rounded-xl hover:bg-slate-200 active:scale-95 transition-all text-center">
                        <i class="fa-solid fa-house mr-2"></i>
                        Back to Home
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Login Modal (matches Sign Out modal design) -->
    <div x-show="isLoginModalOpen"
         x-cloak
         @click="isLoginModalOpen = false"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 bg-black/60 backdrop-blur-sm z-[80] flex items-center justify-center p-4">
        
        <div x-show="isLoginModalOpen"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 scale-95 -translate-y-4"
             x-transition:enter-end="opacity-100 scale-100 translate-y-0"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100 scale-100"
             x-transition:leave-end="opacity-0 scale-95"
             @click.stop
             class="bg-white rounded-2xl shadow-2xl max-w-md w-full overflow-hidden">
            
            <!-- Modal Header with Icon -->
            <div class="bg-gradient-to-br from-blue-500 to-blue-600 p-6 text-center">
                <div class="w-16 h-16 bg-white/20 backdrop-blur-md rounded-full flex items-center justify-center mx-auto mb-3">
                    <i class="fa-solid fa-right-to-bracket text-white text-2xl"></i>
                </div>
                <h3 class="text-2xl font-bold text-white">Log in or Sign up</h3>
            </div>

            <!-- Modal Content -->
            <div class="p-6">
                <p class="text-gray-600 text-center mb-6 text-base">
                    Log in or sign up to proceed
                </p>

                <!-- Modal Actions -->
                <div class="flex flex-col gap-3">
                    <a href="{{ route('login') }}"
                       class="w-full px-5 py-3.5 bg-blue-600 text-white font-semibold rounded-xl hover:bg-blue-700 active:scale-95 transition-all shadow-lg shadow-blue-600/30 text-center">
                        <i class="fa-solid fa-check mr-2"></i>
                        OK
                    </a>
                    <button @click="isLoginModalOpen = false"
                            class="w-full px-5 py-3.5 bg-slate-100 text-slate-700 font-semibold rounded-xl hover:bg-slate-200 active:scale-95 transition-all">
                        <i class="fa-solid fa-xmark mr-2"></i>
                        Cancel
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>