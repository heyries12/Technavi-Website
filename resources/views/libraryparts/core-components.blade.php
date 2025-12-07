@extends('layouts.libraryparts')

@section('title', 'Core Components')

@section('content')

<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700;900&display=swap" rel="stylesheet">

<style>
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

    .no-scrollbar::-webkit-scrollbar { display: none; }
    .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
</style>

<div class="container mx-auto px-4 pt-24 pb-20 max-w-6xl relative z-30">

    <!-- Page Header -->
    <div class="text-center mb-12 animate-slide-up relative z-30">
        <div class="flex items-center justify-center gap-4 mb-4">
            <div class="w-16 h-16 bg-gradient-to-br from-cyan-400 to-blue-600 rounded-2xl flex items-center justify-center shadow-lg shadow-cyan-500/30 transform -rotate-12">
                <svg width="40" height="40" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>
            <h1 class="text-3xl md:text-4xl font-bold text-white tracking-tight font-modern">
                CORE COMPONENTS
            </h1>
        </div>
        <p class="text-sm md:text-base text-cyan-400 font-medium tracking-wide font-modern">
            Essential Building Blocks of Your PC
        </p>
    </div>

    <div class="mb-6">
        <h2 class="text-2xl font-semibold text-white mb-2 tracking-wide font-modern uppercase italic relative z-10">Featuring</h2>
        <div class="h-0.5 w-full bg-gradient-to-r from-blue-500/50 via-cyan-500/50 to-transparent"></div>
    </div>

    <div class="modern-card rounded-3xl overflow-hidden min-h-[450px] flex flex-col md:flex-row transition-all duration-500 relative group" id="featuredContainer">
        
        <div class="absolute top-0 left-0 w-full h-full bg-gradient-to-br from-blue-900/20 via-transparent to-cyan-900/20 pointer-events-none"></div>

        <div class="md:w-2/5 p-10 flex items-center justify-center relative">
            <div class="absolute w-[300px] h-[300px] bg-blue-500/10 rounded-full blur-3xl -z-10 animate-pulse"></div>
            <img id="featuredImage"
                 src=""
                 alt="Featured Component"
                 class="relative z-10 w-full max-w-[320px] object-contain drop-shadow-2xl transform hover:scale-105 transition duration-500">
        </div>

        <div class="md:w-3/5 p-8 md:p-12 flex flex-col justify-center relative z-20">
            <h3 id="featuredTitle" class="text-4xl font-bold text-white mb-6 border-b border-blue-500/30 pb-3 inline-block w-fit tracking-wide font-modern"></h3>
            
            <div class="space-y-8 leading-relaxed text-gray-300">
                <p id="featuredDesc" class="text-lg font-light font-modern"></p>
                <div class="bg-black/30 p-6 rounded-2xl border-l-4 border-blue-500 backdrop-blur-sm">
                    <strong class="block text-blue-400 mb-2 text-sm uppercase tracking-wider font-bold font-modern">Primary Function</strong>
                    <span id="featuredFunc" class="font-medium italic text-gray-200 text-base"></span>
                </div>
            </div>
        </div>
    </div>


    <div class="mt-20">
        <h2 class="text-2xl font-semibold text-white mb-2 tracking-wide font-modern uppercase italic">Core Components</h2>
        <div class="h-0.5 w-full bg-gradient-to-r from-cyan-500/50 via-blue-500/50 to-transparent mb-10"></div>

        <div class="relative group w-full flex justify-center items-center">
            
            <button onclick="rotateGallery('left')" class="absolute left-0 md:-left-4 top-1/2 -translate-y-1/2 z-40 bg-black/60 hover:bg-cyan-600 text-white w-14 h-14 rounded-full transition flex items-center justify-center border border-white/20 shadow-lg backdrop-blur-sm">
                <i class="fa-solid fa-chevron-left text-xl"></i>
            </button>

            <div class="gallery-container w-full" id="galleryContainer">
                <div id="galleryTrack" class="gallery-track">
                </div>
            </div>

            <button onclick="rotateGallery('right')" class="absolute right-0 md:-right-4 top-1/2 -translate-y-1/2 z-40 bg-black/60 hover:bg-cyan-600 text-white w-14 h-14 rounded-full transition flex items-center justify-center border border-white/20 shadow-lg backdrop-blur-sm">
                <i class="fa-solid fa-chevron-right text-xl"></i>
            </button>
        </div>
    </div>

    <div class="text-center mt-20 mb-8">
        <div class="flex items-center justify-center gap-3 text-cyan-400 font-bold tracking-widest animate-pulse font-modern">
            <div class="p-2 bg-cyan-400/10 rounded-full"><i class="fa-solid fa-play text-sm"></i></div>
            <span class="text-lg">Build Smart. Learn Easy. Upgrade Confidently.</span>
        </div>
    </div>

</div>

<script>
    const componentsData = [
        {
            id: 'cpu',
            name: 'CPU',
            fullName: 'Central Processing Unit (CPU)',
            image: 'https://images.unsplash.com/photo-1591488320449-011701bb6704?q=80&w=600&auto=format&fit=crop',
            description: 'The Central Processing Unit (CPU) is the primary component of a computer that acts as its "control center." It is a complex set of electronic circuitry that executes stored program instructions. Modern CPUs contain multiple "cores" allowing them to process several tasks simultaneously.',
            function: 'Interprets, processes, and executes instructions from hardware and software, acting as the brain of the computer.'
        },
        {
            id: 'motherboard',
            name: 'Motherboard',
            fullName: 'Motherboard',
            image: 'https://images.unsplash.com/photo-1518770660439-4636190af475?q=80&w=600&auto=format&fit=crop',
            description: 'The motherboard is the main printed circuit board (PCB) that acts as the backbone of the computer. It provides the electrical connections by which the other components of the system communicate. It houses the CPU socket, RAM slots, and various connectors for drives and peripherals.',
            function: 'Connects and distributes power to the CPU, RAM, storage, and other hardware, ensuring they communicate synchronously.'
        },
        {
            id: 'ram',
            name: 'RAM',
            fullName: 'Random Access Memory (RAM)',
            image: 'https://images.unsplash.com/photo-1562976540-1502c2145186?q=80&w=600&auto=format&fit=crop',
            description: 'RAM is the computer\'s short-term, volatile memory. It stores data that the processor is currently using or needs immediate access to. Unlike storage drives, RAM is incredibly fast but loses its data when the power is turned off.',
            function: 'Provides high-speed, temporary storage for active data and running applications to allow for smooth multitasking.'
        },
        {
            id: 'gpu',
            name: 'GPU',
            fullName: 'Graphics Processing Unit (GPU)',
            image: 'https://images.unsplash.com/photo-1555680202-c86f0e12f086?q=80&w=600&auto=format&fit=crop',
            description: 'A dedicated graphics card contains a specialized processor (the GPU) designed to manipulate and alter memory to accelerate the creation of images. It has its own video memory (VRAM) to handle high-resolution textures.',
            function: 'Calculates and renders images, video, and 3D animations for display on the monitor.'
        },
        {
            id: 'storage',
            name: 'Storage',
            fullName: 'Storage Drive (SSD/HDD)',
            image: 'https://images.unsplash.com/photo-1597852074816-d933c7d2b988?q=80&w=600&auto=format&fit=crop',
            description: 'Storage drives are the non-volatile memory of the computer, meaning they retain data even without power. Modern builds typically use Solid State Drives (SSDs) for the operating system due to their blistering speeds.',
            function: 'Stores the operating system, software programs, and user files (documents, photos, videos) permanently.'
        },
        {
            id: 'case',
            name: 'Case',
            fullName: 'PC Case (Chassis)',
            image: 'https://images.unsplash.com/photo-1587202372775-e229f172b9d7?q=80&w=600&auto=format&fit=crop',
            description: 'The PC case, or chassis, is the enclosure that houses all the internal components. Beyond aesthetics, it plays a vital role in cooling by directing airflow via intake and exhaust fans.',
            function: 'Protects internal components from physical damage and dust while facilitating airflow to keep the system cool.'
        }
    ];

    let currentIndex = 0;
    const track = document.getElementById('galleryTrack');

    window.onload = function() {
        renderGallery();
        updateFeatured(currentIndex);
        setTimeout(updateGalleryVisuals, 50);
        window.addEventListener('resize', updateGalleryVisuals);
    };

    function renderGallery() {
        track.innerHTML = '';
        componentsData.forEach((data, index) => {
            const item = document.createElement('div');
            item.className = 'gallery-item group/card cursor-pointer bg-gray-800 relative overflow-hidden';
            item.onclick = () => {
                currentIndex = index;
                updateFeatured(index);
                updateGalleryVisuals();
            };
            item.innerHTML = `
                <div class="absolute inset-0 bg-gradient-to-t from-black/90 to-transparent z-10 pointer-events-none"></div>
                <img src="${data.image}" alt="${data.name}" class="group-hover/card:scale-110 transition duration-700 ease-in-out">
                <h4 class="absolute bottom-4 left-0 right-0 text-center z-20 text-white font-bold uppercase tracking-widest text-sm font-modern text-shadow">
                    ${data.name}
                </h4>
                <div class="absolute inset-0 border-2 border-transparent group-hover/card:border-blue-400/50 rounded-2xl transition z-20"></div>
            `;
            track.appendChild(item);
        });
    }

    function updateFeatured(index) {
        const data = componentsData[index];
        const container = document.getElementById('featuredContainer');
        const img = document.getElementById('featuredImage');
        const title = document.getElementById('featuredTitle');
        const desc = document.getElementById('featuredDesc');
        const func = document.getElementById('featuredFunc');

        container.style.opacity = '0.9';
        img.style.transform = 'scale(0.95)';

        setTimeout(() => {
            img.src = data.image;
            title.innerText = data.fullName;
            desc.innerText = data.description;
            func.innerText = data.function;

            container.style.opacity = '1';
            img.style.transform = 'scale(1)';
        }, 150);
    }

    function rotateGallery(direction) {
        if (direction === 'left') {
            currentIndex = (currentIndex - 1 + componentsData.length) % componentsData.length;
        } else {
            currentIndex = (currentIndex + 1) % componentsData.length;
        }
        updateFeatured(currentIndex);
        updateGalleryVisuals();
    }

    function updateGalleryVisuals() {
        const items = document.querySelectorAll('.gallery-item');
        const containerWidth = document.getElementById('galleryContainer').offsetWidth;
        const itemWidth = 220;
        const gap = 40;
        const totalItemSpace = itemWidth + gap;
        const shift = (containerWidth / 2 - itemWidth / 2) - (currentIndex * totalItemSpace);
        
        track.style.transform = `translateX(${shift}px)`;

        items.forEach((item, index) => {
            item.classList.remove('active');
            
            let transform = 'scale(0.85) rotateY(25deg)';
            let opacity = '0.6';
            let filter = 'blur(1px) brightness(0.7)';
            let zIndex = '1';

            if (index === currentIndex) {
                item.classList.add('active');
                transform = 'scale(1.15) rotateY(0deg)';
                opacity = '1';
                filter = 'blur(0px) brightness(1)';
                zIndex = '10';
            } else if (index < currentIndex) {
                transform = 'scale(0.85) rotateY(25deg)';
            } else {
                transform = 'scale(0.85) rotateY(-25deg)';
            }

            item.style.transform = transform;
            item.style.opacity = opacity;
            item.style.filter = filter;
            item.style.zIndex = zIndex;
        });
    }
</script>

@endsection