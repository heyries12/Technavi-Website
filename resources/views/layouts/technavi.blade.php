<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Technavi')</title>
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- FontAwesome CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts - Montserrat -->
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700;900&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #1e3a8a 0%, #0f172a 100%);
            min-height: 100vh;
            color: white;
            overflow-x: hidden;
        }

        .font-modern {
            font-family: 'Montserrat', sans-serif;
        }

        .modern-card {
            background: rgba(30, 41, 59, 0.6);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.05);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4);
        }

        .gallery-container {
            perspective: 1200px;
            overflow: hidden;
            padding: 40px 0;
            width: 100%;
            display: flex;
            justify-content: center;
        }

        .gallery-track {
            display: flex;
            align-items: center;
            gap: 40px;
            transition: transform 0.5s cubic-bezier(0.25, 0.46, 0.45, 0.94);
            transform-style: preserve-3d;
            width: max-content;
            padding: 0;
        }

        .gallery-item {
            width: 220px;
            height: 220px;
            flex-shrink: 0;
            transition: all 0.5s ease;
            transform-style: preserve-3d;
            transform: scale(0.85) rotateY(25deg); 
            opacity: 0.6;
            filter: blur(1px) brightness(0.7);
            border-radius: 1rem;
            position: relative;
        }

        .gallery-item.active {
            transform: scale(1.1) rotateY(0deg);
            opacity: 1;
            filter: blur(0px) brightness(1);
            z-index: 20;
            box-shadow: 0 0 50px rgba(59, 130, 246, 0.4);
            border: 2px solid rgba(59, 130, 246, 0.8);
        }
        
        .gallery-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 0.8rem;
        }

        .no-scrollbar::-webkit-scrollbar { 
            display: none; 
        }
        
        .no-scrollbar { 
            -ms-overflow-style: none; 
            scrollbar-width: none; 
        }

        .gradient-divider {
            height: 4px;
            background: linear-gradient(90deg, #3b82f6 0%, #8b5cf6 50%, #ec4899 100%);
            border-radius: 2px;
            margin: 1rem 0 2rem 0;
        }
    </style>
</head>
<body class="flex flex-col relative">

    <div x-data="{ isSearchActive: false, isLibraryOpen: false }"
         @click="isSearchActive = false; isLibraryOpen = false">
        
        <!-- Modern Navbar -->
        <x-navbar />

        @yield('content')
    
    </div>

</body>
</html>