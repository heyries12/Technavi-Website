@extends('layouts.app')

@section('title', 'Tutorials | Technavi')
@section('wrapper-class', 'min-h-screen')
@section('main-class', 'relative')

@section('content')
<section class="tutorial-catalog-page"
         x-data="tutorialCatalog({{ Illuminate\Support\Js::from($videos) }}, {{ Illuminate\Support\Js::from($categories) }})"
         x-on:keydown.escape.window="closeVideo()">
    <div class="tutorial-catalog-grid" aria-hidden="true"></div>

    <div class="tutorial-catalog-shell">
        <div class="tutorial-route-label">
            <span>Technavi learning system</span>
            <span><i class="fa-solid fa-circle-play"></i> Video enabled</span>
        </div>

        <header class="tutorial-catalog-header">
            <div>
                <span class="eyebrow">Guided technical learning</span>
                <h1>Learn the<br><em>machine.</em></h1>
            </div>
            <div class="tutorial-header-copy">
                <p>Build a practical understanding of PC hardware through focused visual guides, from core architecture to connectivity and performance.</p>
                <a href="#tutorial-modules" class="secondary-button">Browse modules <i class="fa-solid fa-arrow-down text-[10px]"></i></a>
            </div>
        </header>

        <div class="tutorial-stat-grid" aria-label="Tutorial catalog summary">
            <div><span>Published modules</span><strong>{{ count($videos) }}</strong></div>
            <div><span>Learning categories</span><strong>{{ count($categories) }}</strong></div>
            <div><span>Access level</span><strong>Self-paced</strong></div>
        </div>

        <section id="tutorial-modules" class="tutorial-modules">
            <div class="tutorial-modules-heading">
                <div>
                    <span class="font-mono-tech">Knowledge modules</span>
                    <h2>Choose your next subject</h2>
                </div>
                <p x-text="filteredVideos.length + (filteredVideos.length === 1 ? ' module' : ' modules')"></p>
            </div>

            <div class="tutorial-filter" aria-label="Filter tutorials by category">
                <button type="button" :class="{ 'active': filter === 'all' }" @click="filter = 'all'">All modules</button>
                <template x-for="category in categories" :key="category">
                    <button type="button" x-text="category" :class="{ 'active': filter === category }" @click="filter = category"></button>
                </template>
            </div>

            <div class="tutorial-module-grid">
                <template x-for="(video, index) in filteredVideos" :key="video.url">
                    <article class="tutorial-module-card">
                        <button type="button"
                                class="tutorial-module-play"
                                :aria-label="'Play ' + video.title"
                                @click="openVideo(video)">
                            <img :src="video.thumbnail"
                                 :alt="video.title"
                                 width="1280"
                                 height="720"
                                 loading="eager"
                                 decoding="async"
                                 x-on:error="useNextImageFallback($el, video.thumbnail_fallbacks)">
                            <span class="tutorial-module-index" x-text="String(index + 1).padStart(2, '0')"></span>
                            <span class="tutorial-play-control"><i class="fa-solid fa-play"></i></span>
                        </button>

                        <div class="tutorial-module-body">
                            <div class="tutorial-module-meta">
                                <span x-text="video.category"></span>
                                <span x-text="video.duration"></span>
                            </div>
                            <h3 x-text="video.title"></h3>
                            <p x-text="video.description"></p>
                            <div class="tutorial-module-footer">
                                <span><i class="fa-solid fa-signal"></i> <span x-text="video.difficulty_level"></span></span>
                                <a :href="video.url">Open guide <i class="fa-solid fa-arrow-right"></i></a>
                            </div>
                        </div>
                    </article>
                </template>
            </div>

            <div class="tutorial-empty" x-cloak x-show="filteredVideos.length === 0">
                <img src="{{ asset('images/tutorial-fallback.png') }}" alt="Tutorial placeholder" width="1280" height="720">
                <div><h3>No modules in this category</h3><p>Choose another category to continue learning.</p></div>
            </div>
        </section>
    </div>

    <template x-teleport="body">
        <div class="tutorial-video-modal"
             x-cloak
             x-show="selected"
             x-transition.opacity
             role="dialog"
             aria-modal="true"
             :aria-label="selected ? selected.title : 'Video tutorial'"
             @click.self="closeVideo()">
            <template x-if="selected">
                <article class="tutorial-video-dialog">
                    <div class="tutorial-video-dialog-header">
                        <div>
                            <span x-text="selected.category"></span>
                            <h2 x-text="selected.title"></h2>
                        </div>
                        <button type="button" @click="closeVideo()" aria-label="Close tutorial video"><i class="fa-solid fa-xmark"></i></button>
                    </div>
                    <div class="tutorial-video-frame">
                        <iframe :src="embedUrl"
                                :title="selected.title"
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                allowfullscreen></iframe>
                    </div>
                    <div class="tutorial-video-dialog-footer">
                        <span><i class="fa-regular fa-clock"></i> <span x-text="selected.duration"></span></span>
                        <a :href="selected.url">Read full guide <i class="fa-solid fa-arrow-right"></i></a>
                    </div>
                </article>
            </template>
        </div>
    </template>
</section>
@endsection

@push('scripts')
<script>
    window.tutorialCatalog = (videos, categories) => ({
        videos,
        categories,
        filter: 'all',
        selected: null,
        embedUrl: '',
        get filteredVideos() {
            return this.filter === 'all'
                ? this.videos
                : this.videos.filter((video) => video.category === this.filter);
        },
        openVideo(video) {
            this.selected = video;
            this.embedUrl = `https://www.youtube-nocookie.com/embed/${video.id}?autoplay=1&controls=1&modestbranding=1&rel=0`;
            document.body.style.overflow = 'hidden';
        },
        closeVideo() {
            this.selected = null;
            this.embedUrl = '';
            document.body.style.overflow = '';
        },
        useNextImageFallback(image, fallbacks) {
            const index = Number(image.dataset.fallbackIndex || 0);
            if (index >= fallbacks.length) {
                image.onerror = null;
                return;
            }
            image.dataset.fallbackIndex = String(index + 1);
            image.src = fallbacks[index];
        },
    });
</script>
@endpush
