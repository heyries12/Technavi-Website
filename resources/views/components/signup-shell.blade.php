@props([
    'title',
    'description',
    'step' => 1,
    'total' => 3,
    'backUrl' => null,
    'backLabel' => 'Back',
    'wide' => false,
    'complete' => false,
    'showProgress' => true,
    'statusLabel' => null,
])

<div class="signup-frame">
    <aside class="signup-aside">
        <a href="{{ route('home.page') }}" class="inline-flex w-fit text-white no-underline" aria-label="Technavi home">
            <x-logo />
        </a>

        <div class="signup-aside-content">
            <span class="eyebrow">Hardware learning system</span>
            <h1>Build knowledge.<br><span class="text-cyan-300">Choose better.</span></h1>
            <p class="signup-aside-copy">
                A focused learning environment for understanding components, compatibility, and the decisions behind a reliable PC build.
            </p>
            <div class="signup-benefits">
                <div class="signup-benefit"><i class="fa-solid fa-microchip"></i><span>Visual component guides</span></div>
                <div class="signup-benefit"><i class="fa-solid fa-route"></i><span>Structured learning paths</span></div>
                <div class="signup-benefit"><i class="fa-solid fa-screwdriver-wrench"></i><span>Practical build knowledge</span></div>
            </div>
        </div>

        <div class="signup-aside-meta">Learning interface / v1.0</div>
    </aside>

    <section class="signup-content">
        <div @class(['signup-card', 'signup-card-wide' => $wide])>
            <div class="signup-card-top">
                @if($backUrl)
                    <a href="{{ $backUrl }}" class="signup-back">
                        <i class="fa-solid fa-arrow-left"></i>
                        {{ $backLabel }}
                    </a>
                @else
                    <span></span>
                @endif
                <span class="signup-step-label">
                    {{ $statusLabel ?: ($complete ? 'Registration complete' : 'Step ' . $step . ' / ' . $total) }}
                </span>
            </div>

            @if($showProgress && ! $complete)
                <div class="signup-progress" aria-label="Registration progress">
                    @for($index = 1; $index <= $total; $index++)
                        <span @class(['complete' => $index <= $step])></span>
                    @endfor
                </div>
            @endif

            @if(session('auth_notice'))
                <div class="mb-5 flex items-start gap-3 rounded-lg border border-cyan-300/20 bg-cyan-300/5 px-4 py-3 text-xs leading-5 text-cyan-100" role="status">
                    <i class="fa-solid fa-rotate mt-1 text-[10px] text-cyan-300"></i>
                    <span>{{ session('auth_notice') }}</span>
                </div>
            @endif

            <h2>{{ $title }}</h2>
            <p class="signup-description">{{ $description }}</p>

            {{ $slot }}
        </div>
    </section>
</div>
