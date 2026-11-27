@extends('layouts.app')

@section('wrapper-class', 'min-h-screen w-full bg-slate-900 relative overflow-hidden flex flex-col font-sans selection:bg-cyan-500 selection:text-white')

@section('ambient-lights')
<div class="ambient-light bg-blue-500 w-[500px] h-[500px] -top-24 -left-24" style="animation-delay: 0s;"></div>
<div class="ambient-light bg-teal-400 w-[600px] h-[600px] -bottom-24 -right-24" style="animation-delay: 2s;"></div>
<div class="ambient-light bg-indigo-500 w-[800px] h-[400px] top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 opacity-20"></div>
@endsection

@section('main-class', 'flex-grow relative z-10 overflow-y-auto pt-32')

@push('styles')
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700;900&display=swap" rel="stylesheet">
<style>
    .font-modern {
        font-family: 'Montserrat', sans-serif;
    }

    .video-card {
        width: 100%;
        padding: 0;
        color: inherit;
        text-align: left;
        background: rgba(30, 41, 59, 0.6);
        backdrop-filter: blur(12px);
        border: 1px solid rgba(255, 255, 255, 0.05);
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.4);
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        cursor: pointer;
        position: relative;
        overflow: hidden;
    }

    .video-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 40px rgba(59, 130, 246, 0.3);
        border-color: rgba(59, 130, 246, 0.3);
    }

    .video-card:focus-visible {
        outline: 2px solid #57d5ff;
        outline-offset: 3px;
        border-color: rgba(87, 213, 255, 0.55);
    }

    .video-card.expanded {
        transform: scale(1.05);
        z-index: 50;
        border: 2px solid rgba(59, 130, 246, 0.8);
        box-shadow: 0 0 60px rgba(59, 130, 246, 0.5);
    }

    .video-thumbnail {
        width: 100%;
        height: auto;
        aspect-ratio: 16 / 9;
        object-fit: cover;
        transition: transform 0.4s ease;
    }

    .video-card:hover .video-thumbnail {
        transform: scale(1.1);
    }

    .video-card.expanded .video-thumbnail {
        transform: scale(1.15);
    }

    .video-overlay {
        position: absolute;
        inset: 0;
        background: linear-gradient(to top, rgba(0, 0, 0, 0.9) 0%, transparent 60%);
        z-index: 10;
        pointer-events: none;
    }

    .play-icon {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        width: 60px;
        height: 60px;
        background: rgba(59, 130, 246, 0.9);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0.82;
        transition: opacity 0.3s ease;
        z-index: 20;
        pointer-events: none;
    }

    .video-card:hover .play-icon {
        opacity: 0.98;
    }

    .video-card.expanded .play-icon {
        opacity: 1;
        animation: pulse 1.5s ease-in-out infinite;
    }

    @keyframes pulse {
        0%, 100% {
            transform: translate(-50%, -50%) scale(1);
            opacity: 0.9;
        }
        50% {
            transform: translate(-50%, -50%) scale(1.1);
            opacity: 1;
        }
    }

    .section-divider {
        height: 2px;
        background: linear-gradient(to right, transparent, rgba(59, 130, 246, 0.5), transparent);
        margin: 60px 0;
    }

    .scroll-indicator {
        animation: bounce 2s infinite;
    }

    @keyframes bounce {
        0%, 100% {
            transform: translateY(0);
        }
        50% {
            transform: translateY(-10px);
        }
    }

    .grid-container {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 2rem;
        margin-bottom: 3rem;
    }

    @media (max-width: 768px) {
        .grid-container {
            grid-template-columns: 1fr;
        }
    }

    /* Modal Styles */
    .video-modal {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        z-index: 9999;
        display: none;
        align-items: center;
        justify-content: center;
        padding: 1rem;
    }

    .video-modal.active {
        display: flex;
    }

    .modal-backdrop {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.9);
        backdrop-filter: blur(8px);
    }

    .modal-content {
        position: relative;
        width: 100%;
        max-width: 1200px;
        aspect-ratio: 16/9;
        background: #000;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 25px 50px rgba(0, 0, 0, 0.8);
        animation: modalFadeIn 0.3s ease-out;
    }

    @keyframes modalFadeIn {
        from {
            opacity: 0;
            transform: scale(0.95) translateY(20px);
        }
        to {
            opacity: 1;
            transform: scale(1) translateY(0);
        }
    }

    .modal-close {
        position: absolute;
        top: -45px;
        right: 0;
        width: 40px;
        height: 40px;
        background: rgba(255, 255, 255, 0.1);
        border: 2px solid rgba(255, 255, 255, 0.2);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.3s ease;
        z-index: 10001;
    }

    .modal-close:hover {
        background: rgba(239, 68, 68, 0.9);
        border-color: rgba(239, 68, 68, 1);
        transform: rotate(90deg);
    }

    .modal-close i {
        color: white;
        font-size: 20px;
    }

    .video-iframe {
        width: 100%;
        height: 100%;
        border: none;
    }

    @media (max-width: 768px) {
        .modal-content {
            max-width: 100%;
            border-radius: 8px;
        }
        
        .modal-close {
            top: -50px;
            width: 36px;
            height: 36px;
        }
    }

    /* Category Filter Styles */
    .category-filter {
        position: sticky;
        top: 120px;
        z-index: 40;
        background: rgba(15, 23, 42, 0.95);
        backdrop-filter: blur(16px);
        border: 1px solid rgba(59, 130, 246, 0.2);
        border-radius: 20px;
        padding: 1.5rem;
        margin-bottom: 2rem;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.5);
    }

    .category-select {
        width: 100%;
        background: rgba(30, 41, 59, 0.8);
        backdrop-filter: blur(8px);
        border: 2px solid rgba(59, 130, 246, 0.3);
        color: white;
        padding: 1rem 1.5rem;
        border-radius: 12px;
        font-weight: 600;
        font-size: 0.95rem;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        cursor: pointer;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        outline: none;
        appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='24' height='24' viewBox='0 0 24 24' fill='none' stroke='%2322d3ee' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 1rem center;
        background-size: 20px;
        padding-right: 3rem;
    }

    .category-select:hover {
        background-color: rgba(30, 41, 59, 0.95);
        border-color: rgba(59, 130, 246, 0.6);
        box-shadow: 0 5px 20px rgba(59, 130, 246, 0.3);
    }

    .category-select:focus {
        border-color: rgba(59, 130, 246, 0.8);
        box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.2);
    }

    .category-select option {
        background: rgba(15, 23, 42, 0.98);
        color: white;
        padding: 0.75rem;
        font-weight: 600;
    }

    .category-select option:hover {
        background: rgba(59, 130, 246, 0.3);
    }

    @media (max-width: 768px) {
        .category-filter {
            top: 90px;
            padding: 1rem;
        }

        .category-select {
            padding: 0.875rem 3rem 0.875rem 1.25rem;
            font-size: 0.85rem;
        }
    }

    .video-card.hidden {
        display: none;
    }

    .no-results {
        text-align: center;
        padding: 4rem 2rem;
        background: rgba(30, 41, 59, 0.4);
        border-radius: 20px;
        border: 2px dashed rgba(59, 130, 246, 0.3);
    }
</style>
@endpush

@section('content')
<div class="w-full max-w-7xl mx-auto px-4 pt-4 pb-24">
    
    <!-- Page Header -->
    <div class="text-center mb-8 mt-4 animate-slide-up">
        <div class="flex items-center justify-center gap-4 mb-4">
            <div class="w-16 h-16 bg-gradient-to-br from-cyan-400 to-blue-600 rounded-2xl flex items-center justify-center shadow-lg shadow-cyan-500/30 transform -rotate-12">
                <svg width="40" height="40" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M5 21L19 12L5 3V21Z" fill="white" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>
            <h1 class="text-5xl md:text-7xl font-extrabold text-white tracking-tight font-modern">
                VIDEO TUTORIALS
            </h1>
        </div>
        <p class="text-lg md:text-xl text-cyan-400 font-bold tracking-wider font-modern">
            Learn PC Building & Hardware Fundamentals
        </p>
        <div class="mt-6 inline-block px-6 py-3 bg-blue-500/20 rounded-full border border-blue-500/30 backdrop-blur-sm">
            <p class="text-sm text-white/80 font-medium">
                <i class="fa-solid fa-info-circle mr-2 text-cyan-400"></i>
                Click Any Videos
            </p>
        </div>
    </div>

    <!-- Category Filter -->
    <div class="category-filter">
        <div class="flex items-center gap-3 mb-4">
            <i class="fa-solid fa-filter text-cyan-400 text-xl"></i>
            <h3 class="text-white font-bold text-lg tracking-wide font-modern">FILTER BY CATEGORY</h3>
        </div>
        <div class="relative">
            <select id="categorySelect" class="category-select" onchange="filterByCategory(this.value)">
                <option value="all">🎬 ALL VIDEOS</option>
                @foreach($categories as $category)
                <option value="{{ $category }}">
                    @if($category === 'HARDWARE' || $category === 'Hardware')
                        🔧 {{ strtoupper($category) }}
                    @elseif($category === 'SOFTWARE' || $category === 'Software')
                        💻 {{ strtoupper($category) }}
                    @elseif($category === 'NETWORKING' || $category === 'Networking')
                        🌐 {{ strtoupper($category) }}
                    @elseif($category === 'TROUBLESHOOTING' || $category === 'Troubleshooting')
                        🔍 {{ strtoupper($category) }}
                    @elseif($category === 'ASSEMBLY' || $category === 'Assembly')
                        🔨 {{ strtoupper($category) }}
                    @elseif($category === 'MAINTENANCE' || $category === 'Maintenance')
                        🛠️ {{ strtoupper($category) }}
                    @else
                        {{ strtoupper($category) }}
                    @endif
                </option>
                @endforeach
            </select>
        </div>
    </div>

    <!-- First Section: 12 Videos -->
    <div class="mb-12" id="filteredSection">
        <h2 class="text-3xl font-bold text-white mb-6 tracking-wide font-modern uppercase">
            <span class="text-cyan-400">Essential</span> Hardware Guides
        </h2>
        <div class="h-0.5 w-full bg-gradient-to-r from-cyan-500/50 via-blue-500/50 to-transparent mb-8"></div>
        
        <div class="grid-container" id="section1">
            @foreach($videos as $index => $video)
                @if($index < ceil(count($videos) / 2))
                <button type="button"
                     class="video-card rounded-2xl group"
                     data-video-id="{{ $video['id'] }}"
                     data-video-title="{{ $video['title'] }}"
                     data-category="{{ $video['category'] }}"
                     aria-label="Play {{ $video['title'] }}"
                     onclick="openVideoModal(this.dataset.videoId, this.dataset.videoTitle)">
                    
                    <div class="relative overflow-hidden">
                        <img src="{{ $video['thumbnail'] }}"
                             alt="{{ $video['title'] }}"
                             class="video-thumbnail"
                             width="1280"
                             height="720"
                             loading="lazy"
                             decoding="async"
                             data-fallbacks='@json($video['thumbnail_fallbacks'])'
                             data-fallback-index="0"
                             onerror="useNextImageFallback(this)">
                        <div class="video-overlay"></div>
                        <div class="play-icon">
                            <i class="fa-solid fa-play text-white text-2xl ml-1"></i>
                        </div>
                    </div>
                    
                    <div class="p-5 relative z-20">
                        <div class="mb-3">
                            <span class="inline-block px-3 py-1 bg-cyan-500/20 border border-cyan-500/30 rounded-full text-xs font-bold text-cyan-400 tracking-wider">
                                {{ $video['category'] }}
                            </span>
                        </div>
                        <h3 class="text-lg font-bold text-white mb-2 font-modern line-clamp-2">
                            {{ $video['title'] }}
                        </h3>
                        <p class="text-sm text-gray-400 line-clamp-3 leading-relaxed">
                            {{ $video['description'] }}
                        </p>
                        <div class="mt-4 flex items-center gap-2 text-xs text-cyan-400">
                            <i class="fa-brands fa-youtube"></i>
                            <span class="font-semibold">YouTube Tutorial</span>
                        </div>
                    </div>
                </button>
                @endif
            @endforeach
        </div>
        
        <!-- No Results Message -->
        <div id="noResults" class="no-results hidden">
            <div class="mb-4">
                <i class="fa-solid fa-search text-cyan-400 text-5xl opacity-50"></i>
            </div>
            <h3 class="text-2xl font-bold text-white mb-2 font-modern">No Videos Found</h3>
            <p class="text-gray-400">Try selecting a different category to see more tutorials.</p>
        </div>
    </div>

    <!-- Section Divider with Scroll Indicator -->
    <div class="section-divider relative">
        <div class="absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 flex flex-col items-center gap-2 scroll-indicator">
            <div class="w-12 h-12 bg-gradient-to-br from-cyan-400 to-blue-600 rounded-full flex items-center justify-center shadow-lg">
                <i class="fa-solid fa-chevron-down text-white text-xl"></i>
            </div>
            <span class="text-sm text-cyan-400 font-bold tracking-wider font-modern">MORE BELOW</span>
        </div>
    </div>

    <!-- Second Section: 8 Videos (appears on scroll) -->
    <div class="mb-12" id="section2Container">
        <h2 class="text-3xl font-bold text-white mb-6 tracking-wide font-modern uppercase">
            <span class="text-cyan-400">Advanced</span> Components & Peripherals
        </h2>
        <div class="h-0.5 w-full bg-gradient-to-r from-blue-500/50 via-cyan-500/50 to-transparent mb-8"></div>
        
        <div class="grid-container" id="section2">
            @foreach($videos as $index => $video)
                @if($index >= ceil(count($videos) / 2))
                <button type="button"
                     class="video-card rounded-2xl group"
                     data-video-id="{{ $video['id'] }}"
                     data-video-title="{{ $video['title'] }}"
                     data-category="{{ $video['category'] }}"
                     aria-label="Play {{ $video['title'] }}"
                     onclick="openVideoModal(this.dataset.videoId, this.dataset.videoTitle)">
                    
                    <div class="relative overflow-hidden">
                        <img src="{{ $video['thumbnail'] }}"
                             alt="{{ $video['title'] }}"
                             class="video-thumbnail"
                             width="1280"
                             height="720"
                             loading="lazy"
                             decoding="async"
                             data-fallbacks='@json($video['thumbnail_fallbacks'])'
                             data-fallback-index="0"
                             onerror="useNextImageFallback(this)">
                        <div class="video-overlay"></div>
                        <div class="play-icon">
                            <i class="fa-solid fa-play text-white text-2xl ml-1"></i>
                        </div>
                    </div>
                    
                    <div class="p-5 relative z-20">
                        <div class="mb-3">
                            <span class="inline-block px-3 py-1 bg-cyan-500/20 border border-cyan-500/30 rounded-full text-xs font-bold text-cyan-400 tracking-wider">
                                {{ $video['category'] }}
                            </span>
                        </div>
                        <h3 class="text-lg font-bold text-white mb-2 font-modern line-clamp-2">
                            {{ $video['title'] }}
                        </h3>
                        <p class="text-sm text-gray-400 line-clamp-3 leading-relaxed">
                            {{ $video['description'] }}
                        </p>
                        <div class="mt-4 flex items-center gap-2 text-xs text-cyan-400">
                            <i class="fa-brands fa-youtube"></i>
                            <span class="font-semibold">YouTube Tutorial</span>
                        </div>
                    </div>
                </button>
                @endif
            @endforeach
        </div>
    </div>

    <!-- Footer Message -->
    <div class="text-center mt-16">
        <div class="inline-block p-6 bg-gradient-to-r from-blue-500/10 to-cyan-500/10 rounded-2xl border border-blue-500/20 backdrop-blur-sm">
            <div class="flex items-center justify-center gap-3 text-cyan-400 font-bold tracking-widest font-modern mb-2">
                <div class="p-2 bg-cyan-400/20 rounded-full">
                    <i class="fa-solid fa-graduation-cap text-lg"></i>
                </div>
                <span class="text-xl">Keep Learning, Keep Building</span>
            </div>
            <p class="text-sm text-gray-400 mt-2">Master PC hardware one video at a time</p>
        </div>
    </div>

</div>
@endsection

@section('modal')
<!-- Video Modal -->
<div id="videoModal" class="video-modal" role="dialog" aria-modal="true" aria-labelledby="videoModalTitle">
    <div class="modal-backdrop" onclick="closeVideoModal()"></div>
    <div class="modal-content">
        <h2 id="videoModalTitle" class="sr-only">Video tutorial</h2>
        <button class="modal-close" onclick="closeVideoModal()" aria-label="Close video">
            <i class="fa-solid fa-times"></i>
        </button>
        <iframe id="videoIframe" class="video-iframe" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const modal = document.getElementById('videoModal');
    const iframe = document.getElementById('videoIframe');

    function useNextImageFallback(image) {
        const fallbacks = JSON.parse(image.dataset.fallbacks || '[]');
        const index = Number(image.dataset.fallbackIndex || 0);

        if (index >= fallbacks.length) {
            image.onerror = null;
            return;
        }

        image.dataset.fallbackIndex = String(index + 1);
        image.src = fallbacks[index];
    }

    function openVideoModal(videoId, title) {
        
        const embedUrl = `https://www.youtube.com/embed/${videoId}?autoplay=1&controls=1&modestbranding=1&rel=0`;
        iframe.src = embedUrl;
        iframe.title = title;
        document.getElementById('videoModalTitle').textContent = title;
        
        
        modal.classList.add('active');
        
     
        document.body.style.overflow = 'hidden';
    }

    function closeVideoModal() {
       
        iframe.src = '';
        
    
        modal.classList.remove('active');
        
        
        document.body.style.overflow = '';
    }

    
    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape' && modal.classList.contains('active')) {
            closeVideoModal();
        }
    });

    
    const section2Container = document.getElementById('section2Container');
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('animate-slide-up');
            }
        });
    }, {
        threshold: 0.1
    });

    observer.observe(section2Container);

    // Category Filter Functionality
    function filterByCategory(category) {
        // Get all video cards
        const videoCards = document.querySelectorAll('.video-card');
        const noResults = document.getElementById('noResults');
        let visibleCount = 0;

        // Filter videos
        videoCards.forEach(card => {
            const cardCategory = card.getAttribute('data-category');
            
            if (category === 'all' || cardCategory === category) {
                card.classList.remove('hidden');
                visibleCount++;
            } else {
                card.classList.add('hidden');
            }
        });

        // Show/hide no results message
        if (visibleCount === 0) {
            noResults.classList.remove('hidden');
        } else {
            noResults.classList.add('hidden');
        }

        // Scroll to filtered section smoothly
        if (category !== 'all') {
            document.getElementById('filteredSection').scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        }
    }
</script>
@endpush
