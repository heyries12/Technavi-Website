<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Technavi')</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Figtree:wght@300;400;500;600;700&family=Montserrat:wght@300;400;500;600;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Vite Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <!-- Custom Styles -->
    @stack('styles')
</head>
<body class="@yield('body-class', 'bg-slate-900')" @yield('body-attributes')>
    @if(!isset($hideLayout) || !$hideLayout)
        <div class="@yield('wrapper-class', 'min-h-screen flex flex-col')" x-data="{ mobileMenuOpen: false, isLoginModalOpen: false }">
            @if(!isset($hideAmbientLights) || !$hideAmbientLights)
                @yield('ambient-lights')
            @endif
            
            @if(!isset($hideNavbar) || !$hideNavbar)
                <x-navbar />
            @endif
            
            <main class="@yield('main-class', 'flex-grow relative z-10 overflow-y-auto pt-20')" style="@yield('main-style')">
                @yield('content')
            </main>
            
            @yield('decorative-elements')
        </div>
    @else
        @yield('content')
    @endif
    
    @yield('modal')
    
    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    <!-- Custom Scripts -->
    @stack('scripts')
    
    <style>
        ::selection {
            background-color: rgba(6, 182, 212, 0.3);
            color: inherit;
        }
    </style>
</body>
</html>