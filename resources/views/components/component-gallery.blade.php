@props([
    'components',
    'title',
    'subtitle',
    'eyebrow' => 'Component intelligence',
    'categoryLabel' => 'Hardware library',
    'icon' => 'fa-microchip',
])

@php $fallbackImage = asset('images/components/component-fallback.png'); @endphp

<section class="component-library-page"
         x-data="componentExplorer({{ Illuminate\Support\Js::from($components) }}, {{ Illuminate\Support\Js::from($fallbackImage) }})">
    <div class="component-library-grid" aria-hidden="true"></div>

    <div class="component-library-shell">
        <nav class="component-category-nav" aria-label="Component categories">
            <a href="/parts/core" @class(['active' => request()->is('parts/core')])>Core</a>
            <a href="/parts/peripheral" @class(['active' => request()->is('parts/peripheral')])>Peripherals</a>
            <a href="/parts/graphics" @class(['active' => request()->is('parts/graphics')])>Performance</a>
            <a href="/parts/network" @class(['active' => request()->is('parts/network')])>Network</a>
            <a href="/parts/external" @class(['active' => request()->is('parts/external')])>External</a>
        </nav>

        <header class="component-library-header">
            <div>
                <span class="eyebrow">{{ $eyebrow }}</span>
                <h1>{{ $title }}</h1>
            </div>
            <p>{{ $subtitle }}</p>
        </header>

        <template x-if="items.length > 0">
            <div>
                <article class="component-featured">
                    <div class="component-featured-media">
                        <div class="component-media-status">
                            <span>Visual reference</span>
                            <span class="system-status">Available</span>
                        </div>
                        <img :src="current.image || fallback"
                             :alt="current.name"
                             width="1024"
                             height="575"
                             x-on:error="$el.onerror = null; $el.src = fallback">
                        <div class="component-scan-line" aria-hidden="true"></div>
                    </div>

                    <div class="component-featured-copy">
                        <div class="component-record-meta">
                            <span x-text="String(active + 1).padStart(2, '0') + ' / ' + String(items.length).padStart(2, '0')"></span>
                            <span>{{ $categoryLabel }}</span>
                        </div>
                        <span class="component-featured-icon" aria-hidden="true"><i class="fa-solid {{ $icon }}"></i></span>
                        <h2 x-text="current.fullName || current.name"></h2>
                        <p x-text="current.description"></p>
                        <div class="component-function">
                            <span>Primary function</span>
                            <strong x-text="current.function || 'Supports the operation of the complete computer system.'"></strong>
                        </div>
                    </div>
                </article>

                <div class="component-section-heading">
                    <div>
                        <span class="font-mono-tech">Select a record</span>
                        <h2>Explore the hardware</h2>
                    </div>
                    <p>Choose a component to inspect its role in the system.</p>
                </div>

                <div class="component-record-grid">
                    <template x-for="(item, index) in items" :key="item.name">
                        <button type="button"
                                class="component-record"
                                :class="{ 'active': index === active }"
                                :aria-pressed="index === active"
                                @click="select(index)">
                            <span class="component-record-index" x-text="String(index + 1).padStart(2, '0')"></span>
                            <span class="component-record-image">
                                <img :src="item.image || fallback"
                                     :alt="item.name"
                                     width="1024"
                                     height="575"
                                     loading="eager"
                                     decoding="async"
                                     x-on:error="$el.onerror = null; $el.src = fallback">
                            </span>
                            <span class="component-record-title" x-text="item.name"></span>
                            <span class="component-record-action">Inspect <i class="fa-solid fa-arrow-right"></i></span>
                        </button>
                    </template>
                </div>
            </div>
        </template>

        <template x-if="items.length === 0">
            <div class="component-empty-state">
                <img src="{{ $fallbackImage }}" alt="Technical component placeholder" width="1024" height="575">
                <div>
                    <span class="eyebrow">Catalog pending</span>
                    <h2>No component records yet</h2>
                    <p>This category is ready for its first hardware record.</p>
                </div>
            </div>
        </template>
    </div>
</section>

@once
    @push('scripts')
        <script>
            window.componentExplorer = (items, fallback) => ({
                items,
                fallback,
                active: 0,
                get current() {
                    return this.items[this.active] || {};
                },
                select(index) {
                    this.active = index;
                    if (window.matchMedia('(max-width: 720px)').matches) {
                        document.querySelector('.component-featured')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    }
                },
            });
        </script>
    @endpush
@endonce
