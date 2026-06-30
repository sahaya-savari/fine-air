<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ config('app.name', 'Laravel') }}</title>

        @fonts

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:700,800|ibm-plex-mono:500,600" rel="stylesheet" />

        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @else
            <script src="https://cdn.tailwindcss.com"></script>
        @endif

        <style>
            ::selection { background-color: #BFDBFE; color: #1E3A8A; }
            :focus-visible { outline: 2px solid #2563EB; outline-offset: 2px; }

            .reveal {
                opacity: 0;
                transform: translateY(22px);
                transition: opacity .7s cubic-bezier(.2,.65,.3,.9), transform .7s cubic-bezier(.2,.65,.3,.9);
            }
            .reveal.is-visible { opacity: 1; transform: translateY(0); }

            .load-in {
                opacity: 0;
                transform: translateY(16px);
                animation: fadeUp .8s cubic-bezier(.2,.65,.3,.9) forwards;
            }
            @keyframes fadeUp { to { opacity: 1; transform: translateY(0); } }

            .arc-spin { animation: arcSpin 50s linear infinite; transform-origin: 50% 50%; }
            @keyframes arcSpin { to { transform: rotate(360deg); } }

            /* Hero fan illustration: blades spin continuously, gentle and slow like a real ceiling fan on low speed */
            .hero-fan-blades { animation: fanSpin 6s linear infinite; transform-origin: 100px 100px; }
            @keyframes fanSpin { to { transform: rotate(360deg); } }

            /* Soft floating motion for the whole illustration card */
            .hero-float { animation: heroFloat 6s ease-in-out infinite; }
            @keyframes heroFloat { 0%,100% { transform: translateY(0); } 50% { transform: translateY(-10px); } }

            /* Drifting air-flow lines behind the fan */
            .air-line { animation: airDrift 3.2s ease-in-out infinite; }
            @keyframes airDrift {
                0% { opacity: 0; transform: translateX(-6px); }
                50% { opacity: .55; transform: translateX(6px); }
                100% { opacity: 0; transform: translateX(18px); }
            }

            .gauge-fill { transition: stroke-dasharray 1.3s cubic-bezier(.2,.65,.3,.9); }

            /* Feature card icon: subtle continuous pulse ring to draw the eye, pauses on hover */
            .icon-pulse-ring {
                animation: iconPulse 2.6s ease-in-out infinite;
                transform-origin: center;
            }
            @keyframes iconPulse {
                0%, 100% { opacity: .35; transform: scale(1); }
                50% { opacity: .05; transform: scale(1.18); }
            }
            .group:hover .icon-pulse-ring { animation-play-state: paused; opacity: .05; }

            /* How-it-works: connecting line draws itself in as each step reveals */
            .step-line {
                stroke-dasharray: 4 8;
                animation: stepLineFlow 1.4s linear infinite;
            }
            @keyframes stepLineFlow { to { stroke-dashoffset: -24; } }

            /* Footer fan motif, same slow continuous sweep as hero arcs */
            .footer-arc { animation: arcSpin 60s linear infinite reverse; transform-origin: 50% 50%; }

            /* Contact section: success check draws in */
            .check-draw {
                stroke-dasharray: 40;
                stroke-dashoffset: 40;
                transition: stroke-dashoffset .5s ease .1s;
            }
            .check-draw.is-done { stroke-dashoffset: 0; }

            @media (prefers-reduced-motion: reduce) {
                .icon-pulse-ring, .step-line, .footer-arc { animation: none !important; }
            }

            @media (prefers-reduced-motion: reduce) {
                .reveal, .load-in { opacity: 1 !important; transform: none !important; animation: none !important; }
                .arc-spin, .hero-fan-blades, .hero-float, .air-line { animation: none !important; }
                .gauge-fill { transition: none !important; }
            }
            
        </style>
    </head>
    <body class="bg-slate-50 text-slate-800 antialiased">

<!-- NAVBAR -->
<header class="fixed top-0 left-0 z-50 w-full border-b border-slate-200 bg-white/90 backdrop-blur-xl">
    <div class="mx-auto flex max-w-7xl items-center justify-between px-6 py-4">

        <a href="{{ url('/') }}" class="[font-family:'Plus_Jakarta_Sans'] text-xl font-bold text-slate-900">
            Fine <span class="text-blue-600">Air</span>
        </a>

        <nav class="hidden items-center gap-8 md:flex">
            <a href="#products" class="text-sm font-medium text-slate-600 transition hover:text-blue-600">Products</a>
            <a href="#capabilities" class="text-sm font-medium text-slate-600 transition hover:text-blue-600">Features</a>
            <a href="#how-it-works" class="text-sm font-medium text-slate-600 transition hover:text-blue-600">How it works</a>
            <a href="#trusted" class="text-sm font-medium text-slate-600 transition hover:text-blue-600">Results</a>
            <a href="#contact" class="text-sm font-medium text-slate-600 transition hover:text-blue-600">Contact</a>

            @auth

            @else
                <a href="{{ route('login') }}"
                   class="rounded-xl bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white transition duration-300 hover:-translate-y-0.5 hover:bg-blue-700">
                    Sign in
                </a>
            @endauth
        </nav>

        <button id="menuBtn" class="text-slate-700 md:hidden" aria-label="Open menu" aria-expanded="false">
            <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
        </button>
    </div>

    <div id="mobileMenu" class="hidden flex-col text-center gap-3 border-t border-slate-200 bg-white px-6 py-4 md:hidden">
        <a href="#products" class="py-1 text-slate-700">Products</a>
        <a href="#capabilities" class="py-1 text-slate-700">Features</a>
        <a href="#how-it-works" class="py-1 text-slate-700">How it works</a>
        <a href="#trusted" class="py-1 text-slate-700">Results</a>
        <a href="#contact" class="py-1 text-slate-700">Contact</a>
        @auth
            <a href="{{ url('/dashboard') }}" class="mt-2 rounded-xl bg-blue-600 px-5 py-2.5 text-center text-sm font-semibold text-white">Dashboard</a>
        @else
            <a href="{{ route('login') }}" class="mt-2 rounded-xl bg-blue-600 px-5 py-2.5 text-center text-sm font-semibold text-white">Sign in</a>
        @endauth
    </div>
</header>


<!-- HERO -->
<section class="relative overflow-hidden pt-32 pb-20 lg:pt-40 lg:pb-28">

    <svg viewBox="0 0 400 400" class="arc-spin pointer-events-none absolute -top-24 -right-24 h-[420px] w-[420px] text-blue-600/[0.06]" aria-hidden="true">
        <path d="M40 320 A 160 160 0 0 1 360 320" stroke="currentColor" stroke-width="28" fill="none" stroke-linecap="round"/>
    </svg>

    <div class="mx-auto grid max-w-7xl items-center gap-16 px-6 lg:grid-cols-2">

        <!-- LEFT -->
        <div class="relative z-10">

            <span class="load-in inline-flex items-center gap-2 rounded-full border border-blue-200 bg-blue-50 px-4 py-1.5 [font-family:'IBM_Plex_Mono'] text-xs font-medium tracking-wide text-blue-700" style="animation-delay:.05s">
                FAN OPERATIONS PLATFORM
            </span>

            <h1 class="load-in mt-6 [font-family:'Plus_Jakarta_Sans'] text-4xl font-extrabold leading-tight tracking-tight text-slate-900 md:text-5xl lg:text-6xl" style="animation-delay:.15s">
                Every fan. Every site.
                <span class="text-blue-600">One dashboard.</span>
            </h1>

            <p class="load-in mt-5 max-w-xl text-lg leading-8 text-slate-600" style="animation-delay:.25s">
                Fine Air gives facility and operations teams a single system to schedule maintenance,
                monitor live performance, and keep every ceiling and table fan running at its best —
                across one site or a hundred.
            </p>

            <div class="load-in mt-8 flex flex-wrap gap-4" style="animation-delay:.35s">
                @auth
                    <a href="{{ url('/dashboard') }}"
                       class="rounded-xl bg-blue-600 px-6 py-3 font-semibold text-white transition duration-300 hover:-translate-y-0.5 hover:bg-blue-700">
                        Go to Dashboard
                    </a>
                @else
                    <a href="{{ route('register') }}"
                       class="rounded-xl bg-blue-600 px-6 py-3 font-semibold text-white transition duration-300 hover:-translate-y-0.5 hover:bg-blue-700">
                        Get Started
                    </a>
                    <a href="{{ route('login') }}"
                       class="rounded-xl border border-slate-300 px-6 py-3 font-semibold text-slate-700 transition duration-300 hover:-translate-y-0.5 hover:border-slate-400">
                        Sign In
                    </a>
                @endauth
            </div>

            <p id="trusted" class="load-in mt-10 [font-family:'IBM_Plex_Mono'] text-xs uppercase tracking-wider text-slate-400" style="animation-delay:.45s">
                Trusted by facility teams operating 5,000+ fans nationwide
            </p>

        </div>

        <!-- RIGHT: animated fan illustration + dashboard preview -->
        <div class="load-in relative z-10" style="animation-delay:.3s">

            <!-- Animated ceiling-fan illustration, floating above the dashboard card -->
            <div class="hero-float relative mx-auto mb-[-2.5rem] h-44 w-44 sm:h-52 sm:w-52">
                <svg viewBox="0 0 200 200" class="h-full w-full drop-shadow-xl" aria-hidden="true">
                    <!-- soft glow disc -->
                    <circle cx="100" cy="100" r="92" fill="#2563EB" opacity="0.06"/>
                    <circle cx="100" cy="100" r="70" fill="#2563EB" opacity="0.08"/>

                    <!-- drifting airflow lines -->
                    <g stroke="#2563EB" stroke-width="3" stroke-linecap="round" opacity="0">
                        <line class="air-line" x1="20" y1="70" x2="50" y2="70" style="animation-delay:0s"/>
                        <line class="air-line" x1="14" y1="100" x2="48" y2="100" style="animation-delay:.6s"/>
                        <line class="air-line" x1="20" y1="130" x2="50" y2="130" style="animation-delay:1.2s"/>
                    </g>

                    <!-- mounting rod -->
                    <line x1="100" y1="10" x2="100" y2="40" stroke="#94A3B8" stroke-width="4" stroke-linecap="round"/>
                    <circle cx="100" cy="10" r="5" fill="#94A3B8"/>

                    <!-- rotating blade group -->
                    <g class="hero-fan-blades">
                        <g>
                            <path d="M100 100 C 100 60, 80 40, 60 38 C 56 50, 64 78, 100 100 Z" fill="#2563EB"/>
                            <path d="M100 100 C 100 60, 80 40, 60 38 C 56 50, 64 78, 100 100 Z" fill="#1D4ED8" opacity="0.25" transform="rotate(0 100 100)"/>
                        </g>
                        <g transform="rotate(120 100 100)">
                            <path d="M100 100 C 100 60, 80 40, 60 38 C 56 50, 64 78, 100 100 Z" fill="#3B82F6"/>
                        </g>
                        <g transform="rotate(240 100 100)">
                            <path d="M100 100 C 100 60, 80 40, 60 38 C 56 50, 64 78, 100 100 Z" fill="#1D4ED8"/>
                        </g>
                    </g>

                    <!-- motor housing -->
                    <circle cx="100" cy="100" r="16" fill="#0F172A"/>
                    <circle cx="100" cy="100" r="16" fill="none" stroke="#FFFFFF" stroke-width="1.5" opacity="0.15"/>
                    <circle cx="100" cy="100" r="5" fill="#475569"/>
                </svg>
            </div>

            <div class="relative rounded-3xl border border-slate-200 bg-white p-8 pt-12 shadow-2xl sm:p-10 sm:pt-14">

                <div class="mb-6 flex items-center justify-between">
                    <h3 class="[font-family:'Plus_Jakarta_Sans'] font-semibold text-slate-900">Fan Overview</h3>
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-green-50 px-3 py-1 text-sm font-medium text-green-600">
                        <span class="h-1.5 w-1.5 rounded-full bg-green-500"></span>
                        Live
                    </span>
                </div>

                <div class="space-y-4">

                    <div class="flex items-center justify-between rounded-xl bg-slate-50 p-4">
                        <div>
                            <p class="text-sm text-slate-500">Active Fans</p>
                            <h2 class="counter [font-family:'Plus_Jakarta_Sans'] text-3xl font-bold text-slate-900" data-target="1280" data-format="comma">0</h2>
                        </div>
                        <svg viewBox="0 0 40 40" class="h-10 w-10 text-blue-600/20" aria-hidden="true">
                            <path d="M6 30 A 16 16 0 0 1 34 30" stroke="currentColor" stroke-width="4" fill="none" stroke-linecap="round"/>
                        </svg>
                    </div>

                    <div class="flex items-center justify-between rounded-xl bg-slate-50 p-4">
                        <div>
                            <p class="text-sm text-slate-500">Pending Maintenance</p>
                            <h2 class="counter [font-family:'Plus_Jakarta_Sans'] text-3xl font-bold text-slate-900" data-target="245">0</h2>
                        </div>
                        <svg viewBox="0 0 40 40" class="h-10 w-10 text-blue-600/20" aria-hidden="true">
                            <path d="M6 30 A 16 16 0 0 1 34 30" stroke="currentColor" stroke-width="4" fill="none" stroke-linecap="round"/>
                        </svg>
                    </div>

                    <div class="flex items-center justify-between rounded-xl bg-blue-600 p-4">
                        <div>
                            <p class="text-sm text-blue-100">Energy Efficiency</p>
                            <h2 class="counter [font-family:'Plus_Jakarta_Sans'] text-3xl font-bold text-white" data-target="82" data-suffix="%">0%</h2>
                        </div>
                        <svg viewBox="0 0 40 40" class="h-12 w-12 -rotate-90 gauge" aria-hidden="true">
                            <circle cx="20" cy="20" r="16" stroke="rgba(255,255,255,0.25)" stroke-width="4" fill="none"/>
                            <circle cx="20" cy="20" r="16" stroke="white" stroke-width="4" fill="none"
                                    stroke-linecap="round" class="gauge-fill" data-value="82" data-max="100.5" stroke-dasharray="0 100.5"/>
                        </svg>
                    </div>

                </div>

            </div>
        </div>

    </div>
</section>


<!-- PRODUCTS -->
<section id="products" class="bg-slate-50 py-20 lg:py-28">
    <div class="mx-auto max-w-7xl px-6">

        <div class="reveal mx-auto max-w-2xl text-center">
            <span class="[font-family:'IBM_Plex_Mono'] text-xs font-medium uppercase tracking-wider text-blue-600">Our Range</span>
            <h2 class="mt-3 [font-family:'Plus_Jakarta_Sans'] text-3xl font-bold tracking-tight text-slate-900 md:text-4xl">
                Fans designed for every space
            </h2>
            <p class="mt-4 text-slate-600">
                A look at what's on the floor today. Prices shown are indicative — your account
                manager can confirm exact rates and bulk pricing.
            </p>
        </div>

        <div class="mt-14 flex flex-wrap justify-center gap-6">

            @forelse ($featuredProducts ?? [] as $product)
                @php
                    $hasImage = $product->image && \Illuminate\Support\Facades\Storage::disk('public')->exists($product->image);
                    $specBits = [];
                    if ($product->wattage) {
                        $specBits[] = $product->wattage . 'W';
                    }
                    if ($product->has_remote) {
                        $specBits[] = 'remote control';
                    }
                    $specLine = $product->fan_type_label . (count($specBits) ? ' &middot; ' . implode(' &middot; ', $specBits) : '');
                @endphp
                <div class="reveal group relative overflow-hidden rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-xl w-full sm:w-72">

                    <div class="flex h-48 items-center justify-center overflow-hidden rounded-xl bg-gradient-to-b from-blue-50 to-slate-50">
                        @if($hasImage)
                            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="h-full w-full object-contain p-2">
                        @else
                            <svg viewBox="0 0 120 100" class="h-24 w-24 text-blue-300" aria-hidden="true">
                                <circle cx="60" cy="46" r="9" fill="#0F172A"/>
                                <ellipse cx="60" cy="20" rx="7" ry="22" fill="currentColor" transform="rotate(0 60 46)"/>
                                <ellipse cx="60" cy="20" rx="7" ry="22" fill="currentColor" transform="rotate(120 60 46)"/>
                                <ellipse cx="60" cy="20" rx="7" ry="22" fill="currentColor" transform="rotate(240 60 46)"/>
                            </svg>
                        @endif
                    </div>

                    <h3 class="mt-4 [font-family:'Plus_Jakarta_Sans'] font-semibold text-slate-900">{{ $product->name }}</h3>
                    <p class="mt-1.5 text-sm leading-6 text-slate-600">{!! $specLine !!}</p>
                    <p class="mt-4 [font-family:'Plus_Jakarta_Sans'] text-2xl font-bold text-slate-900">
                        @if($product->is_on_sale)
                            <span class="text-base font-medium text-slate-400 line-through">{{ $product->inr_price }}</span>
                            <span class="text-red-600">{{ $product->inr_sale_price }}</span>
                        @else
                            {{ $product->inr_price }}
                        @endif
                        <span class="ml-1 text-sm font-medium text-slate-400">/unit</span>
                    </p>
                    <a href="{{ route('products.show', $product) }}" class="mt-3 inline-block text-sm font-semibold text-blue-600 hover:text-blue-700">View details &rarr;</a>
                </div>
            @empty
                <div class="col-span-full rounded-2xl border border-dashed border-slate-300 bg-white p-10 text-center text-slate-500">
                    No fans added yet. Once products are added from the admin panel, they'll appear here automatically.
                </div>
            @endforelse

        </div>

        @if(($featuredProducts ?? collect())->isNotEmpty())
            <p class="reveal mt-10 text-center">
                <a href="{{ route('products.index') }}" class="text-sm font-semibold text-blue-600 hover:text-blue-700">See all fans &rarr;</a>
            </p>
        @endif

        <p class="reveal mt-4 text-center text-sm text-slate-500" style="transition-delay:.3s">
            Looking for volume pricing across multiple sites? Your account manager can put together a custom quote.
        </p>

    </div>
</section>


<!-- CAPABILITIES -->
<section id="capabilities" class="relative overflow-hidden bg-white py-20 lg:py-28">

    <svg viewBox="0 0 400 400" class="arc-spin pointer-events-none absolute -top-32 -left-32 h-[360px] w-[360px] text-blue-600/[0.04]" aria-hidden="true">
        <path d="M40 320 A 160 160 0 0 1 360 320" stroke="currentColor" stroke-width="24" fill="none" stroke-linecap="round"/>
    </svg>

    <div class="relative mx-auto max-w-7xl px-6">

        <div class="reveal mx-auto max-w-2xl text-center">
            <span class="[font-family:'IBM_Plex_Mono'] text-xs font-medium uppercase tracking-wider text-blue-600">Capabilities</span>
            <h2 class="mt-3 [font-family:'Plus_Jakarta_Sans'] text-3xl font-bold tracking-tight text-slate-900 md:text-4xl">
                Built for teams who manage fans at scale
            </h2>
            <p class="mt-4 text-lg leading-7 text-slate-600">
                From a single conference room fan to a multi-site facility, every feature is built
                around one goal: keeping equipment running and records straight, automatically.
            </p>
        </div>

        <div class="mt-14 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">

            @php
                $features = [
                    [
                        'title' => 'Maintenance Scheduling',
                        'desc' => 'Plan service visits before a fan fails, not after — recurring schedules, technician assignments, and automatic reminders.',
                        'icon' => 'calendar',
                    ],
                    [
                        'title' => 'Real-Time Monitoring',
                        'desc' => 'See which fans are running, idle, or flagged for attention across every site, updated the moment it happens.',
                        'icon' => 'pulse',
                    ],
                    [
                        'title' => 'Service History & Compliance',
                        'desc' => 'Every repair, inspection, and part replacement logged automatically and ready to hand over for audit.',
                        'icon' => 'shield',
                    ],
                    [
                        'title' => 'Energy Usage Analytics',
                        'desc' => 'Track power draw by fan, floor, or building to uncover savings and catch faults while they\'re still small.',
                        'icon' => 'bolt',
                    ],
                ];
            @endphp

            @foreach ($features as $feature)
                <div class="reveal group relative overflow-hidden rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition duration-300 hover:-translate-y-1.5 hover:border-blue-200 hover:shadow-xl" style="transition-delay:'{{ $loop->index * 0.08 }}s'">

                    <!-- icon tile with a soft pulsing ring behind it -->
                    <div class="relative flex h-12 w-12 items-center justify-center">
                        <span class="icon-pulse-ring absolute inset-0 rounded-xl bg-blue-600" style="animation-delay:'{{ $loop->index * 0.3 }}s'"></span>
                        <span class="relative flex h-12 w-12 items-center justify-center rounded-xl bg-blue-50 text-blue-600 transition-colors duration-300 group-hover:bg-blue-600 group-hover:text-white">
                            @if ($feature['icon'] === 'calendar')
                                <svg viewBox="0 0 24 24" class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <rect x="3.5" y="5" width="17" height="16" rx="2.5"/>
                                    <path d="M8 3v4M16 3v4M3.5 10h17"/>
                                    <path d="M8 14h2M14 14h2M8 17h2"/>
                                </svg>
                            @elseif ($feature['icon'] === 'pulse')
                                <svg viewBox="0 0 24 24" class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <circle cx="12" cy="12" r="9"/>
                                    <path d="M7 12h2.5l1.5 4 3-9 1.5 5H17"/>
                                </svg>
                            @elseif ($feature['icon'] === 'shield')
                                <svg viewBox="0 0 24 24" class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M12 3l7.5 3v5.2c0 4.6-3.1 7.9-7.5 9.8-4.4-1.9-7.5-5.2-7.5-9.8V6L12 3z"/>
                                    <path d="M9 12.2l2 2 4-4.2"/>
                                </svg>
                            @else
                                <svg viewBox="0 0 24 24" class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M13 2 4 14h6l-1 8 9-12h-6l1-8z"/>
                                </svg>
                            @endif
                        </span>
                    </div>

                    <h3 class="mt-5 [font-family:'Plus_Jakarta_Sans'] font-semibold text-slate-900">{{ $feature['title'] }}</h3>
                    <p class="mt-2 text-sm leading-6 text-slate-600">{{ $feature['desc'] }}</p>

                    <span class="mt-4 inline-flex items-center gap-1 text-sm font-medium text-blue-600 opacity-0 transition-opacity duration-300 group-hover:opacity-100">
                        Learn more
                        <svg viewBox="0 0 16 16" class="h-3.5 w-3.5 transition-transform duration-300 group-hover:translate-x-1" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M3 8h10M9 4l4 4-4 4"/>
                        </svg>
                    </span>
                </div>
            @endforeach

        </div>

    </div>
</section>


<!-- HOW IT WORKS -->
<section id="how-it-works" class="relative overflow-hidden bg-blue-50/60 py-20 lg:py-28">
    <div class="mx-auto max-w-7xl px-6">

        <div class="reveal mx-auto max-w-2xl text-center">
            <span class="[font-family:'IBM_Plex_Mono'] text-xs font-medium uppercase tracking-wider text-blue-600">Onboarding</span>
            <h2 class="mt-3 [font-family:'Plus_Jakarta_Sans'] text-3xl font-bold tracking-tight text-slate-900 md:text-4xl">
                Live in three steps
            </h2>
            <p class="mt-4 text-lg leading-7 text-slate-600">
                No special hardware, no lengthy rollout. Most teams are fully onboarded
                and watching live data inside a single afternoon.
            </p>
        </div>

        <div class="relative mt-16">

            <!-- animated connecting line, drawn between the three steps on desktop -->
            <svg class="pointer-events-none absolute left-0 right-0 top-9 hidden h-6 w-full md:block" viewBox="0 0 1000 24" preserveAspectRatio="none" aria-hidden="true">
                <line x1="120" y1="12" x2="880" y2="12" stroke="#BFDBFE" stroke-width="2"/>
                <line class="step-line" x1="120" y1="12" x2="880" y2="12" stroke="#2563EB" stroke-width="2"/>
            </svg>

            <div class="relative grid gap-10 md:grid-cols-3">

                @php
                    $steps = [
                        [
                            'n' => '01',
                            'title' => 'Connect',
                            'desc' => 'Register your fans and sites in minutes. Import via spreadsheet or add them one by one — no special hardware required.',
                            'icon' => 'plug',
                        ],
                        [
                            'n' => '02',
                            'title' => 'Track',
                            'desc' => 'Fine Air monitors usage, runtime, and condition automatically, flagging anything that needs attention before it becomes a breakdown.',
                            'icon' => 'radar',
                        ],
                        [
                            'n' => '03',
                            'title' => 'Optimize',
                            'desc' => 'Turn the data into action — plan maintenance ahead of time, cut energy waste, and extend the working life of every fan you own.',
                            'icon' => 'trend',
                        ],
                    ];
                @endphp

                @foreach ($steps as $step)
                    <div class="reveal relative rounded-2xl bg-white p-7 shadow-sm ring-1 ring-slate-900/5 transition duration-300 hover:-translate-y-1 hover:shadow-lg" style="transition-delay:'{{ $loop->index * 0.12 }}s'">

                        <div class="flex items-center justify-between">
                            <span class="[font-family:'IBM_Plex_Mono'] text-sm font-semibold text-blue-600">{{ $step['n'] }}</span>
                            <span class="flex h-10 w-10 items-center justify-center rounded-full bg-blue-600 text-white shadow-md shadow-blue-600/20">
                                @if ($step['icon'] === 'plug')
                                    <svg viewBox="0 0 24 24" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M9 7V3M15 7V3M7 7h10v4a5 5 0 0 1-10 0V7Z"/>
                                        <path d="M12 16v5"/>
                                    </svg>
                                @elseif ($step['icon'] === 'radar')
                                    <svg viewBox="0 0 24 24" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <circle cx="12" cy="12" r="3"/>
                                        <path d="M12 2a10 10 0 0 1 7.07 17.07M12 2a10 10 0 0 0-7.07 17.07"/>
                                        <path d="M12 6a6 6 0 0 1 4.24 10.24M12 6a6 6 0 0 0-4.24 10.24"/>
                                    </svg>
                                @else
                                    <svg viewBox="0 0 24 24" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M3 17l5-5 4 4 7-9"/>
                                        <path d="M14 7h5v5"/>
                                    </svg>
                                @endif
                            </span>
                        </div>

                        <h3 class="mt-4 [font-family:'Plus_Jakarta_Sans'] text-lg font-semibold text-slate-900">{{ $step['title'] }}</h3>
                        <p class="mt-2 text-sm leading-6 text-slate-600">{{ $step['desc'] }}</p>
                    </div>
                @endforeach

            </div>
        </div>

    </div>
</section>


<!-- STATS BAND -->
<section class="bg-slate-900 py-20 lg:py-24">
    <div class="mx-auto max-w-7xl px-6">

        <div class="grid grid-cols-2 gap-10 text-center lg:grid-cols-4">

            <div class="reveal flex flex-col items-center" style="transition-delay:0s">
                <div class="relative h-20 w-20">
                    <svg viewBox="0 0 40 40" class="h-20 w-20 -rotate-90" aria-hidden="true">
                        <circle cx="20" cy="20" r="16" stroke="rgba(255,255,255,0.12)" stroke-width="3" fill="none"/>
                        <circle cx="20" cy="20" r="16" stroke="#3B82F6" stroke-width="3" fill="none" stroke-linecap="round" class="gauge-fill" data-value="100" data-max="100.5" stroke-dasharray="0 100.5"/>
                    </svg>
                    <span class="counter absolute inset-0 flex items-center justify-center [font-family:'Plus_Jakarta_Sans'] text-lg font-bold text-white" data-target="5" data-suffix="K+">0K+</span>
                </div>
                <p class="mt-3 text-sm text-slate-400">Installations managed</p>
            </div>

            <div class="reveal flex flex-col items-center" style="transition-delay:.08s">
                <div class="relative h-20 w-20">
                    <svg viewBox="0 0 40 40" class="h-20 w-20 -rotate-90" aria-hidden="true">
                        <circle cx="20" cy="20" r="16" stroke="rgba(255,255,255,0.12)" stroke-width="3" fill="none"/>
                        <circle cx="20" cy="20" r="16" stroke="#3B82F6" stroke-width="3" fill="none" stroke-linecap="round" class="gauge-fill" data-value="99" data-max="100.5" stroke-dasharray="0 100.5"/>
                    </svg>
                    <span class="counter absolute inset-0 flex items-center justify-center [font-family:'Plus_Jakarta_Sans'] text-lg font-bold text-white" data-target="99" data-suffix="%">0%</span>
                </div>
                <p class="mt-3 text-sm text-slate-400">Uptime across connected fans</p>
            </div>

            <div class="reveal flex flex-col items-center" style="transition-delay:.16s">
                <div class="relative h-20 w-20">
                    <svg viewBox="0 0 40 40" class="h-20 w-20 -rotate-90" aria-hidden="true">
                        <circle cx="20" cy="20" r="16" stroke="rgba(255,255,255,0.12)" stroke-width="3" fill="none"/>
                        <circle cx="20" cy="20" r="16" stroke="#3B82F6" stroke-width="3" fill="none" stroke-linecap="round" class="gauge-fill" data-value="40" data-max="100.5" stroke-dasharray="0 100.5"/>
                    </svg>
                    <span class="counter absolute inset-0 flex items-center justify-center [font-family:'Plus_Jakarta_Sans'] text-lg font-bold text-white" data-target="40" data-suffix="%">0%</span>
                </div>
                <p class="mt-3 text-sm text-slate-400">Fewer unexpected breakdowns</p>
            </div>

            <div class="reveal flex flex-col items-center" style="transition-delay:.24s">
                <div class="relative h-20 w-20">
                    <svg viewBox="0 0 40 40" class="h-20 w-20 -rotate-90" aria-hidden="true">
                        <circle cx="20" cy="20" r="16" stroke="rgba(255,255,255,0.12)" stroke-width="3" fill="none"/>
                        <circle cx="20" cy="20" r="16" stroke="#3B82F6" stroke-width="3" fill="none" stroke-linecap="round" class="gauge-fill" data-value="100" data-max="100.5" stroke-dasharray="0 100.5"/>
                    </svg>
                    <span class="absolute inset-0 flex items-center justify-center [font-family:'Plus_Jakarta_Sans'] text-sm font-bold text-white">24/7</span>
                </div>
                <p class="mt-3 text-sm text-slate-400">Continuous monitoring</p>
            </div>

        </div>

    </div>
</section>


<!-- CTA BANNER -->
<section class="bg-white py-20 lg:py-28">
    <div class="mx-auto max-w-5xl px-6">
        <div class="reveal relative overflow-hidden rounded-3xl bg-blue-600 px-8 py-14 text-center shadow-2xl sm:px-16">

            <svg viewBox="0 0 400 200" class="arc-spin pointer-events-none absolute -left-16 -bottom-16 h-72 w-72 text-white/10" aria-hidden="true">
                <path d="M20 150 A 130 130 0 0 1 280 150" stroke="currentColor" stroke-width="20" fill="none" stroke-linecap="round"/>
            </svg>

            <h2 class="relative [font-family:'Plus_Jakarta_Sans'] text-3xl font-bold text-white md:text-4xl">
                Ready to bring your fans online?
            </h2>
            <p class="relative mt-4 text-blue-100">
                Join the facility teams already running Fine Air across their sites.
            </p>

            <div class="relative mt-8">
                @auth
                    <a href="{{ url('/dashboard') }}"
                       class="inline-block rounded-xl bg-white px-7 py-3 font-semibold text-blue-600 transition duration-300 hover:-translate-y-0.5 hover:bg-blue-50">
                        Go to Dashboard
                    </a>
                @else
                    <a href="{{ route('register') }}"
                       class="inline-block rounded-xl bg-white px-7 py-3 font-semibold text-blue-600 transition duration-300 hover:-translate-y-0.5 hover:bg-blue-50">
                        Create your account
                    </a>
                @endauth
            </div>

        </div>
    </div>
</section>


<!-- LATEST BLOG POSTS -->
@if(isset($latestBlogs) && $latestBlogs->count() > 0)
<section id="blog" class="bg-slate-50 py-20 lg:py-28">
    <div class="mx-auto max-w-7xl px-6">

        <div class="reveal mx-auto max-w-2xl text-center">
            <span class="[font-family:'IBM_Plex_Mono'] text-xs font-medium uppercase tracking-wider text-blue-600">Our Blog</span>
            <h2 class="mt-3 [font-family:'Plus_Jakarta_Sans'] text-3xl font-bold tracking-tight text-slate-900 md:text-4xl">
                Latest from our blog
            </h2>
            <p class="mt-4 text-slate-600">
                Tips, guides, and updates from the Fine Air team — helping you get the most from every fan.
            </p>
        </div>

        <div class="mt-14 grid gap-8 sm:grid-cols-2 lg:grid-cols-3">

            @foreach($latestBlogs as $blog)
                @php
                    $blogImage = $blog->featured_image
                        ? asset('storage/' . $blog->featured_image)
                        : null;
                    $gradients = [
                        'from-blue-500 to-indigo-600',
                        'from-purple-500 to-pink-500',
                        'from-emerald-500 to-teal-600',
                        'from-amber-500 to-orange-600',
                        'from-rose-500 to-red-600',
                        'from-cyan-500 to-blue-600',
                    ];
                    $gradient = $gradients[$loop->index % count($gradients)];
                @endphp
                <div class="reveal group relative overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition duration-300 hover:-translate-y-1.5 hover:shadow-xl" style="transition-delay:{{ $loop->index * 0.08 }}s">

                    <!-- Image -->
                    <div class="relative h-52 overflow-hidden">
                        @if($blogImage)
                            <img src="{{ $blogImage }}" alt="{{ $blog->title }}" class="h-full w-full object-cover transition duration-500 group-hover:scale-105"
                                 onerror="this.onerror=null; this.style.display='none'; this.nextElementSibling.style.display='flex'">
                            <div class="h-full w-full bg-gradient-to-br {{ $gradient }} items-center justify-center" style="display:none;">
                                <svg viewBox="0 0 24 24" class="h-12 w-12 text-white/40" fill="none" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                            </div>
                        @else
                            <div class="flex h-full w-full items-center justify-center bg-gradient-to-br {{ $gradient }}">
                                <svg viewBox="0 0 24 24" class="h-12 w-12 text-white/40" fill="none" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                            </div>
                        @endif

                        <!-- Category badge -->
                        @if($blog->category)
                            <span class="absolute top-3 left-3 rounded-full bg-white/90 backdrop-blur-sm px-3 py-1 text-xs font-semibold text-slate-700 shadow-sm">
                                {{ $blog->category }}
                            </span>
                        @endif

                        @if($blog->is_featured)
                            <span class="absolute top-3 right-3 flex items-center gap-1 rounded-full bg-yellow-400 px-2.5 py-1 text-xs font-bold text-yellow-900 shadow">
                                <svg class="h-3 w-3" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87L18.18 22 12 18.27 5.82 22 7 14.14l-5-4.87 6.91-1.01L12 2z"/></svg>
                                Featured
                            </span>
                        @endif
                    </div>

                    <!-- Content -->
                    <div class="p-6">
                        <div class="mb-3 flex items-center gap-3 text-xs text-slate-500">
                            <span class="flex items-center gap-1">
                                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                {{ $blog->published_at ? $blog->published_at->format('M d, Y') : $blog->created_at->format('M d, Y') }}
                            </span>
                            <span class="flex items-center gap-1">
                                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                {{ ceil(str_word_count(strip_tags($blog->content)) / 200) }} min read
                            </span>
                        </div>

                        <h3 class="[font-family:'Plus_Jakarta_Sans'] text-lg font-semibold text-slate-900 line-clamp-2 group-hover:text-blue-600 transition-colors">
                            <a href="{{ route('blog.show', $blog->slug) }}">{{ $blog->title }}</a>
                        </h3>

                        <p class="mt-2 text-sm leading-6 text-slate-600 line-clamp-2">
                            {{ Str::limit(strip_tags($blog->content), 120) }}
                        </p>

                        <div class="mt-4 flex items-center justify-between pt-4 border-t border-slate-100">
                            <div class="flex items-center gap-2">
                                <div class="flex h-6 w-6 items-center justify-center rounded-full bg-gradient-to-r from-blue-500 to-indigo-600 text-[10px] font-bold text-white">
                                    {{ strtoupper(substr($blog->author ?? 'A', 0, 1)) }}
                                </div>
                                <span class="text-xs text-slate-500">{{ $blog->author ?? 'Admin' }}</span>
                            </div>
                            <a href="{{ route('blog.show', $blog->slug) }}" class="inline-flex items-center gap-1 text-sm font-semibold text-blue-600 hover:text-blue-700 transition">
                                Read more
                                <svg viewBox="0 0 16 16" class="h-3.5 w-3.5 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 8h10M9 4l4 4-4 4"/></svg>
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach

        </div>

        <p class="reveal mt-10 text-center">
            <a href="{{ route('blog.index') }}" class="inline-flex items-center gap-2 rounded-xl border border-slate-300 px-6 py-3 font-semibold text-slate-700 transition duration-300 hover:-translate-y-0.5 hover:border-blue-400 hover:text-blue-600">
                View all blog posts
                <svg viewBox="0 0 16 16" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 8h10M9 4l4 4-4 4"/></svg>
            </a>
        </p>

    </div>
</section>
@endif
<section id="contact" class="relative overflow-hidden bg-slate-50 py-20 lg:py-28">

    <svg viewBox="0 0 400 400" class="arc-spin pointer-events-none absolute -bottom-28 -right-28 h-[380px] w-[380px] text-blue-600/[0.05]" aria-hidden="true">
        <path d="M40 320 A 160 160 0 0 1 360 320" stroke="currentColor" stroke-width="26" fill="none" stroke-linecap="round"/>
    </svg>

    <div class="relative mx-auto max-w-7xl px-6">

        <div class="reveal mx-auto max-w-2xl text-center">
            <span class="[font-family:'IBM_Plex_Mono'] text-xs font-medium uppercase tracking-wider text-blue-600">Get in Touch</span>
            <h2 class="mt-3 [font-family:'Plus_Jakarta_Sans'] text-3xl font-bold tracking-tight text-slate-900 md:text-4xl">
                Talk to our team
            </h2>
            <p class="mt-4 text-lg leading-7 text-slate-600">
                Questions about pricing, a multi-site rollout, or a specific fan model?
                Send us a note and an account manager will get back to you shortly.
            </p>
        </div>

        <div class="mt-14 grid gap-8 lg:grid-cols-5">

            <!-- Contact details -->
            <div class="reveal lg:col-span-2" style="transition-delay:.05s">
                <div class="h-full rounded-3xl bg-slate-900 p-8 text-white shadow-xl sm:p-10">

                    <h3 class="[font-family:'Plus_Jakarta_Sans'] text-xl font-semibold">Contact details</h3>
                    <p class="mt-2 text-sm leading-6 text-slate-400">
                        Prefer to reach out directly? Here's how to find us.
                    </p>

                    <ul class="mt-8 space-y-6">
                        <li class="flex items-start gap-4">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-white/10">
                                <svg viewBox="0 0 24 24" class="h-5 w-5 text-blue-400" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M3.5 5.5h17v13h-17v-13Z"/>
                                    <path d="M4 6l8 7 8-7"/>
                                </svg>
                            </span>
                            <div>
                                <p class="text-sm text-slate-400">Email</p>
                                <a href="mailto:hello@fineair.example" class="font-medium text-white transition hover:text-blue-400">fineair@gmail.com</a>
                            </div>
                        </li>

                        <li class="flex items-start gap-4">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-white/10">
                                <svg viewBox="0 0 24 24" class="h-5 w-5 text-blue-400" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M4 5c0 8.3 6.7 15 15 15l2-4-6-2-2 2a13 13 0 0 1-5-5l2-2-2-6-4 2Z"/>
                                </svg>
                            </span>
                            <div>
                                <p class="text-sm text-slate-400">Phone</p>
                                <a href="tel:+914512345678" class="font-medium text-white transition hover:text-blue-400">+91 93424 34098</a>
                            </div>
                        </li>

                        <li class="flex items-start gap-4">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-white/10">
                                <svg viewBox="0 0 24 24" class="h-5 w-5 text-blue-400" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M12 21s7-6.1 7-11.5A7 7 0 0 0 5 9.5C5 14.9 12 21 12 21Z"/>
                                    <circle cx="12" cy="9.5" r="2.5"/>
                                </svg>
                            </span>
                            <div>
                                <p class="text-sm text-slate-400">Office</p>
                                <p class="font-medium text-white">39, cauvery nagar<br>Tiruchirapalli, Tamil Nadu 620002</p>
                            </div>
                        </li>

                        <li class="flex items-start gap-4">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-white/10">
                                <svg viewBox="0 0 24 24" class="h-5 w-5 text-blue-400" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <circle cx="12" cy="12" r="9"/>
                                    <path d="M12 7v5l3.5 2"/>
                                </svg>
                            </span>
                            <div>
                                <p class="text-sm text-slate-400">Support hours</p>
                                <p class="font-medium text-white">Mon&ndash;Sat, 9:00 AM&ndash;7:00 PM IST</p>
                            </div>
                        </li>
                    </ul>

                </div>
            </div>

            <!-- Contact form -->
            <div class="reveal lg:col-span-3" style="transition-delay:.12s">
                <form id="contactForm" class="h-full rounded-3xl border border-slate-200 bg-white p-8 shadow-sm sm:p-10" onsubmit="return false;">

                    <div class="grid gap-5 sm:grid-cols-2">
                        <div>
                            <label for="contact_name" class="text-sm font-medium text-slate-700">Full name</label>
                            <input id="contact_name" type="text" required placeholder="Jane Smith"
                                   class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm text-slate-900 shadow-sm transition focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100">
                        </div>
                        <div>
                            <label for="contact_email" class="text-sm font-medium text-slate-700">Work email</label>
                            <input id="contact_email" type="email" required placeholder="jane@company.com"
                                   class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm text-slate-900 shadow-sm transition focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100">
                        </div>
                    </div>

                    <div class="mt-5">
                        <label for="contact_company" class="text-sm font-medium text-slate-700">Company / Site</label>
                        <input id="contact_company" type="text" placeholder="Acme Facilities Pvt. Ltd."
                               class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm text-slate-900 shadow-sm transition focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100">
                    </div>

                    <div class="mt-5">
                        <label for="contact_message" class="text-sm font-medium text-slate-700">How can we help?</label>
                        <textarea id="contact_message" required rows="4" placeholder="Tell us about your fans, sites, or what you're looking to solve..."
                                  class="mt-1.5 w-full resize-none rounded-xl border border-slate-300 px-4 py-2.5 text-sm text-slate-900 shadow-sm transition focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100"></textarea>
                    </div>

                    <button type="submit" id="contactSubmit"
                            class="mt-6 inline-flex w-full items-center justify-center gap-2 rounded-xl bg-blue-600 px-6 py-3 font-semibold text-white transition duration-300 hover:-translate-y-0.5 hover:bg-blue-700 sm:w-auto">
                        <span id="contactSubmitLabel">Send message</span>
                        <svg viewBox="0 0 16 16" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M2 8h12M9 3l5 5-5 5"/>
                        </svg>
                    </button>

                    <!-- success confirmation, hidden until submit -->
                    <div id="contactSuccess" class="mt-5 hidden items-center gap-3 rounded-xl bg-green-50 px-4 py-3 text-sm text-green-700">
                        <svg viewBox="0 0 24 24" class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="12" r="10" stroke="#16A34A" stroke-width="2"/>
                            <path id="contactCheck" class="check-draw" d="M7.5 12.5l3 3 6-6.5"/>
                        </svg>
                        <span>Thanks — we've received your message and will reply within one business day.</span>
                    </div>

                </form>
            </div>

        </div>

    </div>
</section>


<!-- FOOTER -->
<footer class="relative overflow-hidden border-t border-slate-200 bg-slate-50 pt-16 pb-10">

    <svg viewBox="0 0 300 300" class="footer-arc pointer-events-none absolute -bottom-20 -left-20 h-64 w-64 text-blue-600/[0.05]" aria-hidden="true">
        <path d="M30 240 A 120 120 0 0 1 270 240" stroke="currentColor" stroke-width="20" fill="none" stroke-linecap="round"/>
    </svg>

    <div class="relative mx-auto max-w-7xl px-6">

        <!-- newsletter strip -->
        <div class="reveal flex flex-col items-center justify-between gap-6 rounded-2xl bg-slate-900 px-6 py-8 text-center sm:flex-row sm:px-10 sm:text-left">
            <div>
                <h3 class="[font-family:'Plus_Jakarta_Sans'] text-lg font-semibold text-white">Stay in the loop</h3>
                <p class="mt-1 text-sm text-slate-400">Product updates and facility-ops tips, once or twice a month. No spam.</p>
            </div>
            <form class="flex w-full max-w-sm gap-2 sm:w-auto" onsubmit="return false;">
                <label for="footer_email" class="sr-only">Email address</label>
                <input id="footer_email" type="email" required placeholder="you@company.com"
                       class="w-full rounded-xl border border-white/15 bg-white/5 px-4 py-2.5 text-sm text-white placeholder:text-slate-500 transition focus:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-500/30">
                <button type="submit" class="shrink-0 rounded-xl bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700">
                    Subscribe
                </button>
            </form>
        </div>

        <div class="mt-14 grid gap-10 sm:grid-cols-2 lg:grid-cols-5">

            <div class="lg:col-span-2">
                <span class="[font-family:'Plus_Jakarta_Sans'] text-lg font-bold text-slate-900">
                    Fine <span class="text-blue-600">Air</span>
                </span>
                <p class="mt-3 max-w-xs text-sm leading-6 text-slate-500">
                    A single platform for scheduling maintenance, monitoring performance, and
                    keeping every fan in your facility running at its best.
                </p>

                <ul class="mt-5 space-y-2 text-sm text-slate-500">
                    <li class="flex items-center gap-2">
                        <svg viewBox="0 0 24 24" class="h-4 w-4 shrink-0 text-blue-600" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3.5 5.5h17v13h-17v-13Z"/><path d="M4 6l8 7 8-7"/></svg>
                        <a href="mailto:hello@fineair.example" class="hover:text-blue-600">fineair@gamil.com</a>
                    </li>
                    <li class="flex items-center gap-2">
                        <svg viewBox="0 0 24 24" class="h-4 w-4 shrink-0 text-blue-600" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 5c0 8.3 6.7 15 15 15l2-4-6-2-2 2a13 13 0 0 1-5-5l2-2-2-6-4 2Z"/></svg>
                        <a href="tel:+914512345678" class="hover:text-blue-600">+91 93424 34098</a>
                    </li>
                    <li class="flex items-center gap-2">
                        <svg viewBox="0 0 24 24" class="h-4 w-4 shrink-0 text-blue-600" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 21s7-6.1 7-11.5A7 7 0 0 0 5 9.5C5 14.9 12 21 12 21Z"/><circle cx="12" cy="9.5" r="2.5"/></svg>
                        <span>Tiruchirapalli, Tamil Nadu, India</span>
                    </li>
                </ul>
            </div>

            <div>
                <h4 class="text-sm font-semibold text-slate-900">Product</h4>
                <ul class="mt-3 space-y-2 text-sm text-slate-500">
                    <li><a href="#products" class="transition hover:text-blue-600">Fan range</a></li>
                    <li><a href="#capabilities" class="transition hover:text-blue-600">Features</a></li>
                    <li><a href="#how-it-works" class="transition hover:text-blue-600">How it works</a></li>
                    <li><a href="#trusted" class="transition hover:text-blue-600">Results</a></li>
                </ul>
            </div>

            <div>
                <h4 class="text-sm font-semibold text-slate-900">Company</h4>
                <ul class="mt-3 space-y-2 text-sm text-slate-500">
                    <li><a href="#" class="transition hover:text-blue-600">About us</a></li>
                    <li><a href="#" class="transition hover:text-blue-600">Careers</a></li>
                    <li><a href="#contact" class="transition hover:text-blue-600">Contact</a></li>
                    <li><a href="#" class="transition hover:text-blue-600">Support</a></li>
                </ul>
            </div>

            <div>
                <h4 class="text-sm font-semibold text-slate-900">Legal</h4>
                <ul class="mt-3 space-y-2 text-sm text-slate-500">
                    <li><a href="#" class="transition hover:text-blue-600">Privacy policy</a></li>
                    <li><a href="#" class="transition hover:text-blue-600">Terms of service</a></li>
                    <li><a href="#" class="transition hover:text-blue-600">Warranty</a></li>
                </ul>
            </div>

        </div>

        <div class="mt-12 flex flex-col items-center justify-between gap-4 border-t border-slate-200 pt-6 sm:flex-row">

                    <p class="text-sm text-slate-400">
                        &copy; {{ date('Y') }} Fine Air. All rights reserved.
                    </p>

                    <div class="flex items-center gap-3">

                        <!-- X (Twitter) -->
                        <button type="button"
                            onclick="openSocialModal('x')"
                            class="flex h-10 w-10 items-center justify-center rounded-full bg-slate-200 text-slate-600 transition hover:-translate-y-0.5 hover:bg-black hover:text-white">

                            <!-- X ICON -->
                            <svg viewBox="0 0 24 24" class="h-4 w-4" fill="currentColor">
                                <path d="M18.9 2H22l-6.8 7.8L23 22h-6.2l-4.9-6.4L6.1 22H3l7.3-8.4L1 2h6.3l4.4 5.8L18.9 2z"/>
                            </svg>

                        </button>

                        <!-- LinkedIn -->
                        <button type="button"
                            onclick="openSocialModal('linkedin')"
                            class="flex h-10 w-10 items-center justify-center rounded-full bg-slate-200 text-slate-600 transition hover:-translate-y-0.5 hover:bg-blue-600 hover:text-white">

                            <svg viewBox="0 0 24 24" class="h-4 w-4" fill="currentColor">
                                <path d="M4.98 3.5C4.98 4.88 3.87 6 2.5 6S0 4.88 0 3.5 1.12 1 2.5 1 4.98 2.12 4.98 3.5zM0 8h5v16H0V8zm7.5 0H12v2.2h.1C12.9 8.8 14.6 8 16.5 8 21 8 22 11 22 15.2V24h-5v-7.5c0-1.8 0-4.1-2.5-4.1S12 14.6 12 16.5V24H7.5V8z"/>
                            </svg>

                        </button>

                        <!-- Instagram -->
                        <button type="button"
                            onclick="openSocialModal('instagram')"
                            class="flex h-10 w-10 items-center justify-center rounded-full bg-slate-200 text-slate-600 transition hover:-translate-y-0.5 hover:bg-red-500 hover:text-white">

                            <svg viewBox="0 0 24 24" class="h-4 w-4" fill="currentColor">
                                <path d="M7 2C4.24 2 2 4.24 2 7v10c0 2.76 2.24 5 5 5h10c2.76 0 5-2.24 5-5V7c0-2.76-2.24-5-5-5H7zm10 2c1.66 0 3 1.34 3 3s-1.34 3-3 3-3-1.34-3-3 1.34-3 3-3zm-5 4c2.76 0 5 2.24 5 5s-2.24 5-5 5-5-2.24-5-5 2.24-5 5-5z"/>
                            </svg>

                        </button>

                    </div>

                    </div>

            <!-- SOCIAL MODAL -->
<div id="socialModal"
     class="hidden fixed inset-0 bg-black/40 backdrop-blur-sm flex items-center justify-center z-50">

    <div class="bg-white w-80 rounded-2xl shadow-2xl p-6 text-center relative">

        <button onclick="closeSocialModal()"
                class="absolute top-2 right-3 text-slate-400 hover:text-black">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6L6 18M6 6l12 12"/></svg>
        </button>

        <h2 id="socialTitle" class="text-xl font-bold text-slate-800">
            Fine Air
        </h2>

        <p class="mt-3 text-slate-500 text-sm">
            Official Fine Air social page will be available soon.
        </p>

        <div class="mt-5">
            <a href="#"
               class="px-4 py-2 bg-blue-600 text-white rounded-xl hover:bg-blue-700 transition">
                Visit Profile
            </a>
        </div>

    </div>

</div>

    </div>
</footer>

<script>
    const btn = document.getElementById("menuBtn");
    const menu = document.getElementById("mobileMenu");

    btn.addEventListener("click", () => {
        const isHidden = menu.classList.contains("hidden");
        menu.classList.toggle("hidden");
        menu.classList.toggle("flex");
        btn.setAttribute("aria-expanded", String(isHidden));
    });

    const reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;

    function animateCounter(el) {
        const target = parseFloat(el.dataset.target);
        const suffix = el.dataset.suffix || "";
        const useComma = el.dataset.format === "comma";
        const format = (n) => (useComma ? Math.round(n).toLocaleString("en-IN") : Math.round(n)) + suffix;

        if (reduceMotion) { el.textContent = format(target); return; }

        const duration = 1100;
        const start = performance.now();

        function frame(now) {
            const progress = Math.min((now - start) / duration, 1);
            const eased = 1 - Math.pow(1 - progress, 3);
            el.textContent = format(target * eased);
            if (progress < 1) requestAnimationFrame(frame);
        }
        requestAnimationFrame(frame);
    }

    function animateGauge(el) {
        const value = parseFloat(el.dataset.value);
        const max = parseFloat(el.dataset.max);
        const filled = (value / 100) * max;
        requestAnimationFrame(() => { el.style.strokeDasharray = `${filled} ${max}`; });
    }

    const toAnimate = document.querySelectorAll(".reveal, .counter, .gauge-fill");

    if (reduceMotion || !("IntersectionObserver" in window)) {
        toAnimate.forEach((el) => {
            el.classList.add("is-visible");
            if (el.classList.contains("counter")) animateCounter(el);
            if (el.classList.contains("gauge-fill")) animateGauge(el);
        });
    } else {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) return;
                const el = entry.target;
                el.classList.add("is-visible");
                if (el.classList.contains("counter")) animateCounter(el);
                if (el.classList.contains("gauge-fill")) animateGauge(el);
                observer.unobserve(el);
            });
        }, { threshold: 0.25, rootMargin: "0px 0px -40px 0px" });

        toAnimate.forEach((el) => observer.observe(el));
    }

    // Contact form: lightweight client-side confirmation (no backend call here)
    const contactForm = document.getElementById("contactForm");
    if (contactForm) {
        contactForm.addEventListener("submit", (e) => {
            e.preventDefault();
            const success = document.getElementById("contactSuccess");
            const check = document.getElementById("contactCheck");
            const submitBtn = document.getElementById("contactSubmit");

            success.classList.remove("hidden");
            success.classList.add("flex");
            submitBtn.disabled = true;
            submitBtn.classList.add("opacity-60", "cursor-not-allowed");
            requestAnimationFrame(() => check.classList.add("is-done"));

            success.scrollIntoView({ behavior: reduceMotion ? "auto" : "smooth", block: "nearest" });
        });
    }
</script>

<script>
function openSocialModal(network) {

    const modal = document.getElementById("socialModal");
    const title = document.getElementById("socialTitle");

    modal.classList.remove("hidden");

    if(network === "x") {
        title.innerText = "Fine Air on X (Twitter)";
    }
    else if(network === "linkedin") {
        title.innerText = "Fine Air on LinkedIn";
    }
    else {
        title.innerText = "Fine Air on Instagram";
    }
}

function closeSocialModal() {
    document.getElementById("socialModal").classList.add("hidden");
}
</script>

</body>
</html>