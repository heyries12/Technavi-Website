<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" x-data="{ sidebarOpen: false }">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Admin Panel') - {{ config('app.name', 'Technavi') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700;900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Alpine.js -->
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    @stack('styles')
</head>
<body class="antialiased bg-slate-900 text-gray-100">
    <div class="min-h-screen flex">
        <!-- Sidebar -->
        <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'" 
               class="fixed lg:static inset-y-0 left-0 z-50 w-64 bg-slate-800 border-r border-slate-700 transform transition-transform duration-300 ease-in-out lg:translate-x-0">
            <!-- Logo -->
            <div class="flex items-center justify-between h-16 px-6 border-b border-slate-700">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-2">
                    <div class="w-8 h-8 bg-gradient-to-br from-cyan-400 to-blue-500 rounded-lg flex items-center justify-center">
                        <i class="fas fa-cog text-white text-sm"></i>
                    </div>
                    <span class="font-bold text-xl text-white">Technavi</span>
                </a>
                <button @click="sidebarOpen = false" class="lg:hidden text-gray-400 hover:text-white">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <!-- Navigation -->
            <nav class="p-4 space-y-1">
                <a href="{{ route('admin.dashboard') }}" 
                   class="flex items-center px-4 py-3 rounded-lg {{ request()->routeIs('admin.dashboard') ? 'bg-cyan-500/10 text-cyan-400' : 'text-gray-300 hover:bg-slate-700' }} transition-colors">
                    <i class="fas fa-chart-line w-5"></i>
                    <span class="ml-3 font-medium">Dashboard</span>
                </a>
                
                <a href="{{ route('admin.users.index') }}" 
                   class="flex items-center px-4 py-3 rounded-lg {{ request()->routeIs('admin.users.*') ? 'bg-cyan-500/10 text-cyan-400' : 'text-gray-300 hover:bg-slate-700' }} transition-colors">
                    <i class="fas fa-users w-5"></i>
                    <span class="ml-3 font-medium">Users</span>
                </a>
                
                <a href="{{ route('admin.tutorials.index') }}" 
                   class="flex items-center px-4 py-3 rounded-lg {{ request()->routeIs('admin.tutorials.*') ? 'bg-cyan-500/10 text-cyan-400' : 'text-gray-300 hover:bg-slate-700' }} transition-colors">
                    <i class="fas fa-video w-5"></i>
                    <span class="ml-3 font-medium">Tutorials</span>
                </a>
                
                <a href="{{ route('admin.library-parts.index') }}" 
                   class="flex items-center px-4 py-3 rounded-lg {{ request()->routeIs('admin.library-parts.*') ? 'bg-cyan-500/10 text-cyan-400' : 'text-gray-300 hover:bg-slate-700' }} transition-colors">
                    <i class="fas fa-microchip w-5"></i>
                    <span class="ml-3 font-medium">Library Parts</span>
                </a>

                <div class="pt-4 mt-4 border-t border-slate-700">
                    <a href="{{ route('home.page') }}" 
                       class="flex items-center px-4 py-3 rounded-lg text-gray-300 hover:bg-slate-700 transition-colors">
                        <i class="fas fa-home w-5"></i>
                        <span class="ml-3 font-medium">View Site</span>
                    </a>
                </div>
            </nav>

            <!-- User Info -->
            <div class="absolute bottom-0 left-0 right-0 p-4 border-t border-slate-700">
                <div class="flex items-center space-x-3 px-4 py-3 bg-slate-900/50 rounded-lg">
                    <div class="w-10 h-10 bg-gradient-to-br from-cyan-400 to-blue-500 rounded-full flex items-center justify-center">
                        <i class="fas fa-user text-white text-sm"></i>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-white truncate">{{ auth()->user()->name }}</p>
                        <p class="text-xs text-gray-400 truncate">Administrator</p>
                    </div>
                </div>
            </div>
        </aside>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col min-h-screen">
            <!-- Top Header -->
            <header class="bg-slate-800 border-b border-slate-700 h-16">
                <div class="h-full px-6 flex items-center justify-between">
                    <button @click="sidebarOpen = !sidebarOpen" class="lg:hidden text-gray-400 hover:text-white">
                        <i class="fas fa-bars text-xl"></i>
                    </button>
                    
                    <div class="flex-1 lg:ml-0 ml-4">
                        <h1 class="text-xl font-semibold text-white">@yield('page-title', 'Admin Panel')</h1>
                    </div>

                    <div class="flex items-center space-x-4">
                        <a href="{{ route('home.page') }}" 
                           class="px-4 py-2 text-sm font-medium text-gray-300 hover:text-white transition-colors">
                            <i class="fas fa-external-link-alt mr-2"></i>
                            View Site
                        </a>
                    </div>
                </div>
            </header>

            <!-- Page Content -->
            <main class="flex-1 p-6 bg-slate-900">
                <!-- Breadcrumbs -->
                @if(isset($breadcrumbs))
                    <nav class="mb-6 text-sm">
                        <ol class="flex items-center space-x-2 text-gray-400">
                            @foreach($breadcrumbs as $breadcrumb)
                                @if($loop->last)
                                    <li class="text-cyan-400">{{ $breadcrumb['label'] }}</li>
                                @else
                                    <li>
                                        <a href="{{ $breadcrumb['url'] }}" class="hover:text-cyan-400 transition-colors">
                                            {{ $breadcrumb['label'] }}
                                        </a>
                                        <i class="fas fa-chevron-right mx-2 text-xs"></i>
                                    </li>
                                @endif
                            @endforeach
                        </ol>
                    </nav>
                @endif

                <!-- Flash Messages -->
                @if(session('success'))
                    <div class="mb-6 bg-green-500/10 border border-green-500/30 text-green-400 px-6 py-4 rounded-lg flex items-start" x-data="{ show: true }" x-show="show">
                        <i class="fas fa-check-circle mt-0.5 mr-3"></i>
                        <div class="flex-1">{{ session('success') }}</div>
                        <button @click="show = false" class="text-green-400 hover:text-green-300 ml-4">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="mb-6 bg-red-500/10 border border-red-500/30 text-red-400 px-6 py-4 rounded-lg flex items-start" x-data="{ show: true }" x-show="show">
                        <i class="fas fa-exclamation-circle mt-0.5 mr-3"></i>
                        <div class="flex-1">{{ session('error') }}</div>
                        <button @click="show = false" class="text-red-400 hover:text-red-300 ml-4">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <!-- Sidebar Overlay for Mobile -->
    <div x-show="sidebarOpen" 
         @click="sidebarOpen = false"
         x-transition:enter="transition-opacity ease-linear duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition-opacity ease-linear duration-300"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 bg-black bg-opacity-50 z-40 lg:hidden"
         style="display: none;">
    </div>

    @stack('scripts')
</body>
</html>