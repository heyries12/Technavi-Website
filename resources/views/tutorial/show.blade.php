@extends('layouts.app')

@section('title', $tutorial->title . ' | Technavi')
@section('wrapper-class', 'min-h-screen')
@section('main-class', 'relative')

@section('content')
<article class="tutorial-detail-page">
    <div class="tutorial-catalog-grid" aria-hidden="true"></div>
    <div class="tutorial-detail-shell">
        <a href="{{ route('tutorial') }}" class="tutorial-detail-back"><i class="fa-solid fa-arrow-left"></i> All tutorials</a>

        <header class="tutorial-detail-header">
            <div>
                <span class="eyebrow">{{ $tutorial->category }}</span>
                <h1>{{ $tutorial->title }}</h1>
            </div>
            <div class="tutorial-detail-meta">
                <span><small>Level</small>{{ ucfirst($tutorial->difficulty_level) }}</span>
                <span><small>Duration</small>{{ $tutorial->formatted_duration }}</span>
                <span><small>Views</small>{{ number_format($tutorial->view_count) }}</span>
            </div>
        </header>

        @if($tutorial->video_id)
            <div class="tutorial-detail-video">
                <iframe src="https://www.youtube-nocookie.com/embed/{{ $tutorial->video_id }}?rel=0&modestbranding=1"
                        title="{{ $tutorial->title }}"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                        allowfullscreen></iframe>
            </div>
        @else
            <img class="tutorial-detail-placeholder"
                 src="{{ $tutorial->thumbnail_url ?: asset('images/tutorial-fallback.png') }}"
                 alt="{{ $tutorial->title }}"
                 width="1280"
                 height="720">
        @endif

        <div class="tutorial-detail-layout">
            <div class="tutorial-article">
                <span class="font-mono-tech">Module notes</span>
                {!! $tutorial->content !!}
            </div>
            <aside class="tutorial-detail-aside">
                <span class="font-mono-tech">About this module</span>
                <p>{{ $tutorial->description }}</p>
                <a href="{{ route('tutorial') }}" class="secondary-button">Continue learning <i class="fa-solid fa-arrow-right text-[10px]"></i></a>
            </aside>
        </div>
    </div>
</article>
@endsection
