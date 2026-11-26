@extends('layouts.app')

@section('title', 'Technavi | Understand the machine')
@section('wrapper-class', 'min-h-screen')
@section('main-class', 'landing-page')

@section('content')
    <div class="landing-grid" aria-hidden="true"></div>

    <section class="landing-container landing-hero">
        <div class="relative z-10 animate-slide-up">
            <span class="eyebrow">PC hardware, clearly explained</span>
            <h1 class="hero-title">Know every part.<br><em>Build with confidence.</em></h1>
            <p class="hero-copy">
                Technavi turns complex computer hardware into practical, visual learning. Understand what every component does, how it connects, and what to choose before you build.
            </p>

            <div class="button-row">
                @guest
                    <a href="{{ route('signup.step1') }}" class="primary-button">
                        Start learning free <i class="fa-solid fa-arrow-right text-[11px]"></i>
                    </a>
                    <a href="{{ route('login') }}" class="secondary-button">I already have an account</a>
                @else
                    <a href="/parts/core" class="primary-button">
                        Explore components <i class="fa-solid fa-arrow-right text-[11px]"></i>
                    </a>
                    <a href="{{ route('tutorial') }}" class="secondary-button">Continue learning</a>
                @endguest
            </div>

            <div class="hero-proof">
                <strong>LEARN / COMPARE / BUILD</strong>
                <span>Structured for students, first-time builders, and IT professionals.</span>
            </div>
        </div>

        <div class="hero-visual animate-slide-up" style="animation-delay: 120ms;">
            <div class="system-panel">
                <div class="system-panel-top">
                    <span>TECHNAVI / SYSTEM MAP</span>
                    <span class="system-status">ONLINE</span>
                </div>
                <img src="{{ asset('images/pc-hero.png') }}" alt="Desktop computer with internal hardware visible" class="system-image">
                <span class="system-label label-cpu">Processor</span>
                <span class="system-label label-gpu">Graphics</span>
                <span class="system-label label-power">Power</span>
            </div>
            <div class="floating-spec animate-float">
                <small>Knowledge progress</small>
                <strong>82%</strong>
                <div class="spec-bar"></div>
            </div>
        </div>
    </section>

    <section id="method" class="landing-section">
        <div class="landing-container">
            <div class="section-heading scroll-reveal">
                <div>
                    <span class="eyebrow">A better way to learn hardware</span>
                    <h2 class="section-title">From unfamiliar parts<br>to informed decisions.</h2>
                </div>
                <p class="section-copy">
                    Skip the disconnected specs and jargon. Technavi connects visual identification, plain-language concepts, and real build scenarios in one focused experience.
                </p>
            </div>

            <div class="learning-grid scroll-reveal">
                <article class="learning-card">
                    <span class="card-index">01 / IDENTIFY</span>
                    <span class="card-icon"><i class="fa-solid fa-eye"></i></span>
                    <h3>Recognize every component</h3>
                    <p>Use clear visuals and focused descriptions to identify parts, ports, form factors, and their place in the system.</p>
                </article>
                <article class="learning-card">
                    <span class="card-index">02 / UNDERSTAND</span>
                    <span class="card-icon"><i class="fa-solid fa-diagram-project"></i></span>
                    <h3>See how the system connects</h3>
                    <p>Learn how components communicate, where compatibility matters, and which specifications affect real-world performance.</p>
                </article>
                <article class="learning-card">
                    <span class="card-index">03 / APPLY</span>
                    <span class="card-icon"><i class="fa-solid fa-screwdriver-wrench"></i></span>
                    <h3>Put knowledge into practice</h3>
                    <p>Follow structured tutorials, troubleshoot common issues, and make build decisions with a reliable mental model.</p>
                </article>
            </div>
        </div>
    </section>

    <section class="landing-section">
        <div class="landing-container pathway-panel scroll-reveal">
            <div>
                <span class="eyebrow">Structured progression</span>
                <h2 class="section-title">One clear path through the machine.</h2>
                <p class="section-copy mt-5">Move from foundational concepts to practical build knowledge without losing context along the way.</p>
                @guest
                    <a href="{{ route('signup.step1') }}" class="secondary-button mt-8">Create your learning profile</a>
                @else
                    <a href="{{ route('tutorial') }}" class="secondary-button mt-8">View all tutorials</a>
                @endguest
            </div>

            <div class="pathway-list">
                <div class="pathway-step">
                    <span class="pathway-number">01</span>
                    <div><h3>Core architecture</h3><p>CPU, motherboard, memory, storage, and power.</p></div>
                    <i class="fa-solid fa-arrow-right"></i>
                </div>
                <div class="pathway-step">
                    <span class="pathway-number">02</span>
                    <div><h3>Graphics and performance</h3><p>Rendering, cooling, bottlenecks, and workloads.</p></div>
                    <i class="fa-solid fa-arrow-right"></i>
                </div>
                <div class="pathway-step">
                    <span class="pathway-number">03</span>
                    <div><h3>Peripherals and connectivity</h3><p>Interfaces, networking, displays, and external devices.</p></div>
                    <i class="fa-solid fa-arrow-right"></i>
                </div>
                <div class="pathway-step">
                    <span class="pathway-number">04</span>
                    <div><h3>Assembly and troubleshooting</h3><p>Build sequence, diagnostics, and reliable maintenance.</p></div>
                    <i class="fa-solid fa-check"></i>
                </div>
            </div>
        </div>
    </section>

    <section class="landing-section">
        <div class="landing-container">
            <div class="section-heading scroll-reveal">
                <div>
                    <span class="eyebrow">Designed around your goal</span>
                    <h2 class="section-title">Useful from day one.<br>Relevant as you grow.</h2>
                </div>
                <p class="section-copy">The same hardware fundamentals support different goals. Technavi adapts the path without watering down the technical detail.</p>
            </div>

            <div class="audience-grid scroll-reveal">
                <article class="audience-card">
                    <span class="font-mono-tech">01 / FIRST BUILD</span>
                    <h3>New builders</h3>
                    <p>Start with the essentials, avoid common compatibility mistakes, and approach your first build with a clear plan.</p>
                </article>
                <article class="audience-card">
                    <span class="font-mono-tech">02 / STUDY</span>
                    <h3>Students</h3>
                    <p>Connect classroom theory to physical hardware, architecture, interfaces, and real troubleshooting workflows.</p>
                </article>
                <article class="audience-card">
                    <span class="font-mono-tech">03 / ADVANCE</span>
                    <h3>IT professionals</h3>
                    <p>Refresh fundamentals, document expertise, and quickly reference component behavior across modern systems.</p>
                </article>
            </div>
        </div>
    </section>

    <section class="landing-section">
        <div class="landing-container cta-panel scroll-reveal">
            <div class="relative z-10 max-w-3xl">
                <span class="eyebrow">Your next build starts here</span>
                <h2 class="section-title">Understand the hardware before you buy it.</h2>
                <p class="section-copy mt-5 max-w-2xl">Create your free profile and turn component research into structured, practical knowledge.</p>
                <div class="button-row">
                    @guest
                        <a href="{{ route('signup.step1') }}" class="primary-button">Create free account <i class="fa-solid fa-arrow-right text-[11px]"></i></a>
                    @else
                        <a href="/parts/core" class="primary-button">Open component library <i class="fa-solid fa-arrow-right text-[11px]"></i></a>
                    @endguest
                    <a href="{{ route('about') }}" class="secondary-button">Why Technavi</a>
                </div>
            </div>
        </div>
    </section>

    <footer class="landing-footer">
        <div class="landing-container flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <x-logo class="opacity-70" />
            <p>&copy; {{ date('Y') }} Technavi. Hardware learning, made practical.</p>
        </div>
    </footer>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const elements = document.querySelectorAll('.scroll-reveal');

        if (!('IntersectionObserver' in window)) {
            elements.forEach((element) => element.classList.add('revealed'));
            return;
        }

        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('revealed');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.12 });

        elements.forEach((element) => observer.observe(element));
    });
</script>
@endpush
