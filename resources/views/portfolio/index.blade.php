<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $profile->display_name }} — Web3 & Circle Belajar Bareng Portfolio</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        display: ['Plus Jakarta Sans', 'sans-serif'],
                        sans: ['Plus Jakarta Sans', 'sans-serif'],
                        serif: ['Instrument Serif', 'serif'],
                        mono: ['JetBrains Mono', 'monospace'],
                    }
                }
            }
        }
    </script>
    <style>
        body {
            background-color: #F4F8FD;
            color: #0F172A;
            overflow-x: hidden;
            background-image:
                radial-gradient(at 10% 6%, rgba(37, 99, 235, 0.13) 0px, transparent 46%),
                radial-gradient(at 90% 10%, rgba(6, 182, 212, 0.15) 0px, transparent 44%),
                radial-gradient(at 82% 68%, rgba(16, 185, 129, 0.10) 0px, transparent 48%),
                radial-gradient(at 18% 82%, rgba(99, 102, 241, 0.09) 0px, transparent 48%),
                linear-gradient(to right, rgba(148, 163, 184, 0.09) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(148, 163, 184, 0.09) 1px, transparent 1px);
            background-size: 100% 100%, 100% 100%, 100% 100%, 100% 100%, 40px 40px, 40px 40px;
        }

        .grain-overlay {
            background-image: radial-gradient(rgba(15, 23, 42, 0.035) 1px, transparent 0);
            background-size: 18px 18px;
        }

        /* =========================================================
           APPLE LIQUID GLASS FLOATING NAVBAR
           ========================================================= */
        .liquid-glass {
            position: relative;
            background: linear-gradient(
                135deg,
                rgba(255, 255, 255, 0.72) 0%,
                rgba(255, 255, 255, 0.44) 48%,
                rgba(240, 249, 255, 0.62) 100%
            );
            backdrop-filter: blur(26px) saturate(210%) brightness(1.04);
            -webkit-backdrop-filter: blur(26px) saturate(210%) brightness(1.04);
            border: 1px solid rgba(255, 255, 255, 0.92);
            box-shadow:
                0 16px 40px -10px rgba(15, 23, 42, 0.10),
                0 4px 14px -4px rgba(37, 99, 235, 0.08),
                inset 0 1.5px 1px rgba(255, 255, 255, 1),
                inset 0 -1.5px 3px rgba(6, 182, 212, 0.14),
                inset 1.5px 0 2px rgba(255, 255, 255, 0.75);
            transition: all 0.42s cubic-bezier(0.16, 1, 0.3, 1);
            overflow: hidden;
        }

        /* Specular Liquid Refraction Edge & Cursor Glint */
        .liquid-glass::before {
            content: "";
            position: absolute;
            inset: 0;
            border-radius: inherit;
            background: radial-gradient(
                240px circle at var(--nav-x, 50%) var(--nav-y, 50%),
                rgba(255, 255, 255, 0.75),
                rgba(56, 189, 248, 0.12) 45%,
                transparent 75%
            );
            opacity: 0;
            transition: opacity 0.35s ease;
            pointer-events: none;
        }
        .liquid-glass:hover::before {
            opacity: 1;
        }

        /* Saat di-scroll: kaca lebih padat, mengambang lebih rapat & berdimensi */
        .liquid-glass.scrolled {
            max-width: 58rem;
            padding-top: 0.5rem;
            padding-bottom: 0.5rem;
            background: linear-gradient(
                135deg,
                rgba(255, 255, 255, 0.84) 0%,
                rgba(248, 250, 252, 0.62) 50%,
                rgba(236, 254, 255, 0.76) 100%
            );
            backdrop-filter: blur(34px) saturate(230%) brightness(1.06);
            -webkit-backdrop-filter: blur(34px) saturate(230%) brightness(1.06);
            box-shadow:
                0 22px 48px -12px rgba(37, 99, 235, 0.18),
                0 8px 20px -6px rgba(15, 23, 42, 0.08),
                inset 0 1.5px 1.5px rgba(255, 255, 255, 1),
                inset 0 -1.5px 3px rgba(37, 99, 235, 0.16);
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.96);
            box-shadow: 0 12px 32px -10px rgba(15, 23, 42, 0.07);
        }

        /* =========================================================
           ULTRA-SMOOTH CINEMA DISSOLVE SPLASH & TEXT SCRAMBLE
           ========================================================= */
        #introSplash {
            transition: opacity 1.15s cubic-bezier(0.16, 1, 0.3, 1),
                        transform 1.25s cubic-bezier(0.16, 1, 0.3, 1),
                        filter 1.15s cubic-bezier(0.16, 1, 0.3, 1);
            will-change: opacity, transform, filter;
        }
        #introSplash.hide-splash {
            opacity: 0;
            transform: scale(1.06);
            filter: blur(14px);
            pointer-events: none;
        }

        #pageStage {
            opacity: 0;
            transform: scale(0.975) translateY(14px);
            filter: blur(6px);
            transition: opacity 1.15s cubic-bezier(0.16, 1, 0.3, 1),
                        transform 1.25s cubic-bezier(0.16, 1, 0.3, 1),
                        filter 1.05s cubic-bezier(0.16, 1, 0.3, 1);
            will-change: opacity, transform, filter;
        }
        #pageStage.stage-ready {
            opacity: 1;
            transform: scale(1) translateY(0);
            filter: blur(0px);
        }

        .scramble-char-locked {
            color: #0F172A;
            transition: color 0.25s ease;
        }
        .scramble-char-active {
            color: #2563EB;
        }

        @keyframes fadeUpSoft {
            0% { opacity: 0; transform: translateY(14px); }
            100% { opacity: 1; transform: translateY(0); }
        }
        .intro-soft-in {
            animation: fadeUpSoft 0.9s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }

        /* Hero Entrance Stagger */
        .hero-animate {
            opacity: 0;
            transform: translateY(24px);
            transition: opacity 0.95s cubic-bezier(0.16, 1, 0.3, 1), transform 0.95s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .hero-animate.is-visible {
            opacity: 1;
            transform: translateY(0);
        }

        /* Scroll Reveal Animations */
        .reveal {
            opacity: 0;
            transform: translateY(34px) scale(0.98);
            transition: opacity 0.85s cubic-bezier(0.16, 1, 0.3, 1), transform 0.85s cubic-bezier(0.16, 1, 0.3, 1);
            will-change: opacity, transform;
        }
        .reveal-left {
            opacity: 0;
            transform: translateX(-36px);
            transition: opacity 0.85s cubic-bezier(0.16, 1, 0.3, 1), transform 0.85s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .reveal-right {
            opacity: 0;
            transform: translateX(36px);
            transition: opacity 0.85s cubic-bezier(0.16, 1, 0.3, 1), transform 0.85s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .reveal.active,
        .reveal-left.active,
        .reveal-right.active {
            opacity: 1;
            transform: translate(0, 0) scale(1);
        }

        /* 3D VIP Pass Card Tilt & Holographic Shine */
        .vip-card-wrapper {
            perspective: 1200px;
        }
        .vip-card-tilt {
            transition: transform 0.16s ease-out, box-shadow 0.35s ease;
            transform-style: preserve-3d;
        }
        .vip-shine {
            background: radial-gradient(circle at var(--mx, 50%) var(--my, 50%), rgba(255, 255, 255, 0.65) 0%, rgba(6, 182, 212, 0.12) 35%, transparent 65%);
            pointer-events: none;
        }

        /* Modal Pop Entrance */
        @keyframes modalPop {
            0% { opacity: 0; transform: scale(0.94) translateY(12px); }
            100% { opacity: 1; transform: scale(1) translateY(0); }
        }
        .modal-pop {
            animation: modalPop 0.32s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }

        @keyframes floatSlow {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-14px) rotate(1.5deg); }
        }
        .float-badge {
            animation: floatSlow 5.5s ease-in-out infinite;
        }
        .orb-float {
            animation: floatSlow 10s ease-in-out infinite;
        }

        @keyframes marquee {
            0% { transform: translateX(0%); }
            100% { transform: translateX(-50%); }
        }
        .animate-marquee {
            display: flex;
            width: max-content;
            animation: marquee 26s linear infinite;
        }
        .animate-marquee:hover {
            animation-play-state: paused;
        }
    </style>
</head>
<body class="antialiased selection:bg-blue-600 selection:text-white grain-overlay">

    <!-- =========================================================
         CINEMATIC SPLASH SCREEN (NO LOGO • SCRAMBLE REVEAL)
         ========================================================= -->
    <div id="introSplash" class="fixed inset-0 z-[100] bg-gradient-to-br from-[#F8FBFF] via-[#EBF4FF] to-[#E4F7F3] flex flex-col items-center justify-between py-10 px-6 overflow-hidden">
        <div class="absolute -top-24 -left-24 w-[28rem] h-[28rem] rounded-full bg-blue-500/15 blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-24 -right-24 w-[28rem] h-[28rem] rounded-full bg-emerald-400/20 blur-3xl pointer-events-none"></div>

        <div class="w-full max-w-4xl flex items-center justify-between font-mono text-[11px] text-slate-500 tracking-widest uppercase">
            <span class="flex items-center gap-2">
                <span class="w-2 h-2 rounded-full bg-emerald-500 animate-ping"></span>
                NODE // SURAKARTA — INDONESIA
            </span>
            <span>ARCHIVE v2026.04</span>
        </div>

        <div class="flex flex-col items-center text-center my-auto relative z-10 max-w-4xl px-2">
            <p class="intro-soft-in font-mono text-xs sm:text-sm uppercase tracking-[0.30em] text-blue-600 font-bold mb-4">
                FOUNDER CIRCLE BELAJAR BARENG (CBB)
            </p>

            <h2 id="scrambleName"
                data-text="ARDHY PRABOWO"
                class="font-sans text-4xl sm:text-6xl md:text-7xl font-extrabold text-slate-900 tracking-tight uppercase leading-none select-none min-h-[1.1em]">
                &nbsp;
            </h2>

            <p class="intro-soft-in font-serif italic text-xl sm:text-2xl md:text-3xl text-slate-600 mt-4" style="animation-delay: 0.25s;">
                "{{ $profile->tagline }}"
            </p>

            <div class="mt-10 w-64 sm:w-80 space-y-2.5">
                <div class="flex items-end justify-between font-mono">
                    <span id="introStatus" class="text-[11px] text-slate-500 tracking-wider uppercase text-left">
                        Decoding Identity...
                    </span>
                    <span id="introPercent" class="text-2xl font-extrabold text-slate-900 leading-none">
                        00%
                    </span>
                </div>
                <div class="w-full h-1.5 bg-white/90 border border-slate-200/80 rounded-full overflow-hidden shadow-inner">
                    <div id="introBar" class="h-full w-0 bg-gradient-to-r from-blue-600 via-cyan-500 to-emerald-400 rounded-full transition-all duration-150 ease-out"></div>
                </div>
            </div>
        </div>

        <div class="w-full max-w-4xl flex items-center justify-between">
            <span class="font-mono text-[10px] text-slate-400 uppercase tracking-widest">
                BUSINESS • INVESTMENT • CRYPTO • WEB3
            </span>
            <button onclick="finishIntro()" class="px-4 py-1.5 rounded-full text-[11px] font-mono font-semibold text-slate-600 hover:text-slate-900 bg-white/80 hover:bg-white border border-slate-200/80 transition shadow-sm">
                Skip Intro &rarr;
            </button>
        </div>
    </div>

    <!-- TOP SCROLL PROGRESS BAR -->
    <div class="fixed top-0 left-0 right-0 h-[3px] z-[70] bg-transparent pointer-events-none">
        <div id="scrollProgress" class="h-full w-0 bg-gradient-to-r from-blue-600 via-cyan-500 to-emerald-400 transition-[width] duration-75"></div>
    </div>

    <!-- FLOATING LIQUID GLASS NAVBAR -->
    <header id="floatingHeader" class="fixed top-4 inset-x-0 z-[60] px-4 transition-all duration-300">
        <nav id="mainNavbar" class="max-w-5xl mx-auto liquid-glass rounded-full px-4 sm:px-6 py-2.5 flex items-center justify-between">
            <a href="#top" class="flex items-center gap-2.5 group relative z-10">
                <span class="w-8 h-8 rounded-full bg-gradient-to-tr from-blue-600 via-cyan-500 to-emerald-400 text-white font-sans font-bold text-xs flex items-center justify-center shadow-sm group-hover:rotate-12 transition-transform">
                    AP
                </span>
                <div class="leading-tight">
                    <span class="font-bold text-sm tracking-tight text-slate-900 block">{{ $profile->display_name }}</span>
                    <span class="font-mono text-[10px] text-blue-600 uppercase tracking-wider block">Founder CBB • Web3</span>
                </div>
            </a>

            <div class="hidden md:flex items-center gap-1.5 text-xs font-semibold text-slate-600 relative z-10">
                <a href="#about" data-section="about" class="nav-link px-3.5 py-1.5 rounded-full hover:text-blue-600 hover:bg-white/60 transition-all">About & CBB</a>
                <a href="#roadmap" data-section="roadmap" class="nav-link px-3.5 py-1.5 rounded-full hover:text-blue-600 hover:bg-white/60 transition-all">Vision 2028</a>
                <a href="#moments" data-section="moments" class="nav-link px-3.5 py-1.5 rounded-full hover:text-blue-600 hover:bg-white/60 transition-all">Moments</a>
                <a href="#certificates" data-section="certificates" class="nav-link px-3.5 py-1.5 rounded-full hover:text-blue-600 hover:bg-white/60 transition-all">Certificates ({{ $certificates->count() }})</a>
            </div>

            <div class="flex items-center gap-2 relative z-10">
                <a href="{{ route('profile.edit') }}" class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full text-xs font-semibold text-slate-700 bg-white/75 hover:bg-white border border-white/90 transition shadow-2xs">
                    <svg class="w-3.5 h-3.5 text-blue-600" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                    <span class="hidden sm:inline">Owner Studio</span>
                </a>
                <a href="https://wa.me/{{ $profile->whatsapp_number }}?text={{ urlencode('Halo Ardhy Prabowo, saya tertarik berdiskusi seputar Web3 & Circle Belajar Bareng.') }}" target="_blank"
                   class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full text-xs font-semibold text-white bg-gradient-to-r from-blue-600 to-cyan-500 hover:opacity-95 shadow-sm transition">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-300 animate-ping"></span>
                    WA Connect
                </a>
            </div>
        </nav>
    </header>

    <!-- PARALLAX AMBIENT ORBS -->
    <div class="fixed inset-0 -z-10 overflow-hidden pointer-events-none">
        <div id="parallaxOrb1" class="orb-float absolute -top-20 -left-20 w-[26rem] h-[26rem] rounded-full bg-blue-400/15 blur-3xl"></div>
        <div id="parallaxOrb2" class="orb-float absolute top-1/3 -right-24 w-[30rem] h-[30rem] rounded-full bg-cyan-400/15 blur-3xl" style="animation-delay: -3s;"></div>
        <div id="parallaxOrb3" class="orb-float absolute bottom-10 left-1/4 w-96 h-96 rounded-full bg-emerald-400/12 blur-3xl" style="animation-delay: -6s;"></div>
    </div>

    @if(session('success'))
        <div id="flashAlert" class="fixed top-20 right-5 z-[65] glass-card border-emerald-200 bg-emerald-50/95 text-emerald-900 px-4 py-3 rounded-2xl text-xs font-semibold flex items-center gap-2.5 shadow-lg">
            <span class="w-5 h-5 rounded-full bg-emerald-500 text-white flex items-center justify-center text-[10px]">✓</span>
            <span>{{ session('success') }}</span>
            <button onclick="document.getElementById('flashAlert').remove()" class="ml-2 text-emerald-700 hover:text-emerald-950 text-base">&times;</button>
        </div>
    @endif

    <!-- MAIN PAGE STAGE -->
    <div id="pageStage">

        <!-- HERO SECTION -->
        <main id="top" class="pt-28 pb-16 px-4 sm:px-6 max-w-6xl mx-auto">
            <div class="grid lg:grid-cols-12 gap-10 items-center">
                <!-- Left Intro -->
                <div class="lg:col-span-7 space-y-6">
                    <div class="hero-animate inline-flex flex-wrap items-center gap-2 px-3.5 py-1.5 rounded-full glass-card text-xs font-mono text-blue-700" style="transition-delay: 60ms;">
                        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                        <span>JUARA 2 CUMLAUDE WEB3 • BINANCE × TOKOCRYPTO</span>
                    </div>

                    <h1 class="hero-animate font-sans text-4xl sm:text-5xl lg:text-[3.5rem] font-extrabold tracking-tight text-slate-900 leading-[1.08]" style="transition-delay: 140ms;">
                        {{ $profile->full_name }}
                    </h1>

                    <p class="hero-animate font-serif italic text-2xl sm:text-3xl text-blue-600" style="transition-delay: 220ms;">
                        "{{ $profile->tagline }}"
                    </p>

                    <div class="hero-animate flex flex-wrap gap-2 text-xs font-semibold text-slate-700" style="transition-delay: 300ms;">
                        <span class="px-3.5 py-1.5 rounded-full bg-white/90 border border-slate-200/80 shadow-2xs">🎓 {{ $profile->university }}</span>
                        <span class="px-3.5 py-1.5 rounded-full bg-blue-50/90 text-blue-800 border border-blue-200/70">🚀 {{ $profile->community_name }}</span>
                    </div>

                    <p class="hero-animate text-slate-600 text-sm sm:text-base leading-relaxed max-w-2xl" style="transition-delay: 380ms;">
                        {{ $profile->bio }}
                    </p>

                    <div class="hero-animate flex flex-wrap items-center gap-3 pt-2" style="transition-delay: 460ms;">
                        <a href="#certificates" class="px-6 py-3.5 rounded-full text-sm font-semibold text-white bg-slate-900 hover:bg-blue-700 hover:-translate-y-0.5 transition-all shadow-md">
                            Eksplor {{ $certificates->count() }} Sertifikat & Prestasi
                        </a>
                        <a href="https://wa.me/{{ $profile->whatsapp_number }}" target="_blank" class="px-6 py-3.5 rounded-full text-sm font-semibold text-slate-800 glass-card hover:bg-white hover:-translate-y-0.5 transition-all">
                            Connect WhatsApp
                        </a>
                    </div>

                    <!-- Stats Strip -->
                    <div class="hero-animate grid grid-cols-3 gap-3 pt-4 max-w-lg" style="transition-delay: 540ms;">
                        <div class="glass-card rounded-2xl p-3.5 hover:-translate-y-1 transition-transform">
                            <div class="font-mono text-[11px] text-slate-500">CERTIFICATES</div>
                            <div class="font-sans text-2xl font-extrabold text-slate-900 mt-0.5 counter-num" data-target="{{ $certificates->count() }}">0</div>
                        </div>
                        <div class="glass-card rounded-2xl p-3.5 hover:-translate-y-1 transition-transform">
                            <div class="font-mono text-[11px] text-slate-500">COMMUNITY</div>
                            <div class="font-sans text-2xl font-extrabold text-blue-600 mt-0.5">CBB</div>
                        </div>
                        <div class="glass-card rounded-2xl p-3.5 hover:-translate-y-1 transition-transform">
                            <div class="font-mono text-[11px] text-slate-500">ECOSYSTEM</div>
                            <div class="font-sans text-lg font-extrabold text-emerald-600 mt-1">Web3 & Biz</div>
                        </div>
                    </div>
                </div>

                <!-- Right Web3 VIP Pass Photo Card -->
                <div class="lg:col-span-5 hero-animate vip-card-wrapper relative" style="transition-delay: 260ms;">
                    <div class="float-badge hidden sm:flex items-center gap-2 px-3.5 py-2 rounded-2xl liquid-glass absolute -top-5 -left-4 z-30 shadow-lg">
                        <span class="w-2.5 h-2.5 rounded-full bg-amber-400"></span>
                        <div class="leading-tight">
                            <span class="font-mono text-[9px] text-slate-500 block uppercase">Achievement</span>
                            <span class="text-xs font-bold text-slate-900">Juara 2 Web3 UGM</span>
                        </div>
                    </div>

                    <div class="float-badge hidden sm:flex items-center gap-2 px-3.5 py-2 rounded-2xl liquid-glass absolute -bottom-4 -right-3 z-30 shadow-lg" style="animation-delay: -2.5s;">
                        <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
                        <div class="leading-tight">
                            <span class="font-mono text-[9px] text-slate-500 block uppercase">Target Blueprint</span>
                            <span class="text-xs font-bold text-blue-700">10x Wealth • 2028</span>
                        </div>
                    </div>

                    <div id="vipCard" class="vip-card-tilt glass-card rounded-[2rem] p-4 sm:p-5 relative overflow-hidden">
                        <div id="vipShine" class="vip-shine absolute inset-0 z-20"></div>

                        <div class="flex items-center justify-between mb-3 px-1 relative z-10">
                            <div class="flex items-center gap-2">
                                <span class="px-2.5 py-1 rounded-full bg-blue-50 text-blue-700 font-mono text-[11px] font-semibold">
                                    VIP PASS #0426
                                </span>
                                <span class="px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 font-mono text-[11px] font-semibold">
                                    ● ON-CHAIN
                                </span>
                            </div>
                            <a href="{{ route('profile.edit') }}" class="inline-flex items-center gap-1 text-xs font-semibold text-blue-600 hover:underline">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                                Ganti Foto
                            </a>
                        </div>

                        <div class="relative rounded-2xl overflow-hidden aspect-[4/4.5] bg-slate-100">
                            <img src="{{ asset($profile->hero_photo) }}" alt="{{ $profile->full_name }}"
                                 class="w-full h-full object-cover object-[42%_48%] transition-transform duration-700 hover:scale-105">
                            <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-slate-900/85 via-slate-900/35 to-transparent p-4 text-white">
                                <p class="font-mono text-[10px] uppercase tracking-widest text-cyan-300">Digital Business UMS • Founder CBB</p>
                                <p class="font-sans font-bold text-base">{{ $profile->display_name }}</p>
                            </div>
                        </div>

                        <div class="mt-3.5 flex items-center justify-between text-xs text-slate-500 font-mono px-1 relative z-10">
                            <span>BUSINESS • INVESTMENT • CRYPTO</span>
                            <span class="text-blue-600 font-semibold">2026–2028</span>
                        </div>
                    </div>
                </div>
            </div>
        </main>

        <!-- WEB3 & CBB MARQUEE TICKER -->
        <div class="reveal border-y border-slate-200/70 bg-white/65 backdrop-blur-md py-3.5 overflow-hidden my-6">
            <div class="animate-marquee gap-8 font-mono text-xs font-semibold text-slate-600 uppercase tracking-wider">
                <span>✦ CIRCLE BELAJAR BARENG (CBB)</span>
                <span class="text-blue-600">✦ JUARA 2 CUMLAUDE WEB3 UGM</span>
                <span>✦ BINANCE ACADEMY × TOKOCRYPTO × COINVESTASI</span>
                <span class="text-emerald-600">✦ BYBIT INDONESIA WEB3 ON CAMPUS</span>
                <span>✦ BULAN LITERASI KRIPTO 2026</span>
                <span class="text-cyan-600">✦ BUSINESS • INVESTMENT • CRYPTO • SELF DEVELOPMENT</span>
                <span>✦ CIRCLE BELAJAR BARENG (CBB)</span>
                <span class="text-blue-600">✦ JUARA 2 CUMLAUDE WEB3 UGM</span>
                <span>✦ BINANCE ACADEMY × TOKOCRYPTO × COINVESTASI</span>
                <span class="text-emerald-600">✦ BYBIT INDONESIA WEB3 ON CAMPUS</span>
            </div>
        </div>

        <!-- ABOUT, 7 PILLARS & 2028 ROADMAP -->
        <section id="about" class="py-14 px-4 sm:px-6 max-w-6xl mx-auto scroll-mt-24">
            <div class="grid lg:grid-cols-12 gap-6">
                <div class="reveal-left lg:col-span-7 glass-card rounded-3xl p-6 sm:p-8 space-y-5">
                    <div>
                        <span class="font-mono text-xs text-blue-600 uppercase tracking-wider">7 Portfolio Pillars</span>
                        <h2 class="font-sans text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1">Ekosistem Belajar & Pengembangan Diri</h2>
                    </div>
                    <p class="text-sm text-slate-600 leading-relaxed">
                        Setiap sertifikat, forum edukasi, dan komunitas yang dibangun dikelompokkan dalam 7 pilar utama untuk membangun fondasi literasi finansial, teknologi blockchain, dan kepemimpinan berkelanjutan.
                    </p>
                    <div class="flex flex-wrap gap-2.5 pt-1">
                        @foreach(($profile->pillars ?? []) as $idx => $pillar)
                            <span class="reveal px-4 py-2 rounded-full text-xs font-semibold bg-gradient-to-r from-blue-50 to-cyan-50 text-slate-800 border border-blue-100 hover:-translate-y-0.5 hover:shadow-sm transition-all"
                                  style="transition-delay: {{ $idx * 65 }}ms;">
                                ✦ {{ $pillar }}
                            </span>
                        @endforeach
                    </div>
                    <div class="pt-3 border-t border-slate-100">
                        <p class="font-serif italic text-xl sm:text-2xl text-slate-700">"{{ $profile->vision_quote }}"</p>
                    </div>
                </div>

                <div id="roadmap" class="reveal-right lg:col-span-5 glass-card rounded-3xl p-6 sm:p-8 bg-gradient-to-br from-white/95 to-blue-50/70 space-y-5 scroll-mt-24">
                    <div class="flex items-center justify-between">
                        <div>
                            <span class="font-mono text-xs text-emerald-600 uppercase tracking-wider">Target Blueprint</span>
                            <h2 class="font-sans text-2xl font-extrabold text-slate-900 mt-0.5">Vision & Milestones 2028</h2>
                        </div>
                        <span class="px-3.5 py-1 rounded-full bg-slate-900 text-white font-mono text-xs font-bold">2028</span>
                    </div>

                    <div class="space-y-2.5">
                        @foreach(($profile->roadmap_2028 ?? []) as $idx => $item)
                            <div class="reveal flex items-center justify-between px-4 py-3 rounded-2xl bg-white/90 border border-slate-200/70 hover:border-blue-300 hover:translate-x-1.5 transition-all"
                                 style="transition-delay: {{ $idx * 85 }}ms;">
                                <span class="font-bold text-sm text-slate-800">✓ {{ $item['label'] }}</span>
                                <span class="font-mono text-[11px] px-2.5 py-0.5 rounded-full bg-blue-50 text-blue-700 font-semibold">
                                    {{ $item['status'] }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>

        <!-- MOMENTS GALLERY (OTOMATIS TERISI DARI OWNER STUDIO) -->
        <section id="moments" class="py-14 px-4 sm:px-6 max-w-6xl mx-auto scroll-mt-24">
            <div class="reveal mb-8">
                <span class="font-mono text-xs text-blue-600 uppercase tracking-wider">Visual Archive</span>
                <h2 class="font-sans text-3xl font-extrabold text-slate-900 mt-1">Event Moments & Documentation</h2>
            </div>

            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($moments as $idx => $moment)
                    <div class="reveal glass-card rounded-3xl overflow-hidden group cursor-pointer hover:-translate-y-1.5 transition-all duration-300"
                         style="transition-delay: {{ ($idx % 3) * 100 }}ms;"
                         onclick="openLightbox('{{ asset($moment->image_path) }}', '{{ addslashes($moment->title) }} — {{ addslashes($moment->event_name) }}')">
                        <div class="aspect-[4/3] overflow-hidden bg-slate-100 relative">
                            <img src="{{ asset($moment->image_path) }}" alt="{{ $moment->title }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                            <span class="absolute top-3 left-3 px-3 py-1 rounded-full text-[11px] font-mono font-semibold bg-white/90 text-slate-800 backdrop-blur">
                                {{ $moment->category }}
                            </span>
                        </div>
                        <div class="p-5">
                            <p class="font-mono text-[11px] text-blue-600">{{ $moment->event_date }} • {{ $moment->location }}</p>
                            <h3 class="font-bold text-base text-slate-900 mt-1">{{ $moment->title }}</h3>
                            <p class="text-xs text-slate-500 mt-0.5">{{ $moment->event_name }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        <!-- CERTIFICATES & CREDENTIALS (OTOMATIS TERISI DARI OWNER STUDIO) -->
        <section id="certificates" class="py-14 px-4 sm:px-6 max-w-6xl mx-auto scroll-mt-24">
            <div class="reveal mb-6">
                <span class="font-mono text-xs text-emerald-600 uppercase tracking-wider">Verified E-Book Credentials</span>
                <h2 class="font-sans text-3xl font-extrabold text-slate-900 mt-1">Certificates & Achievements</h2>
            </div>

            <!-- Dynamic Category Filters -->
            <div class="reveal flex flex-wrap gap-2 mb-8">
                <button onclick="filterCerts('all', this)" class="cert-filter-btn active px-4 py-2 rounded-full text-xs font-semibold bg-slate-900 text-white transition">
                    Semua ({{ $certificates->count() }})
                </button>
                @foreach($certificates->pluck('category')->filter()->unique() as $cat)
                    <button onclick="filterCerts('{{ addslashes($cat) }}', this)" class="cert-filter-btn px-4 py-2 rounded-full text-xs font-semibold glass-card text-slate-700 hover:bg-white transition">
                        {{ $cat }}
                    </button>
                @endforeach
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-5" id="certGrid">
                @foreach($certificates as $idx => $cert)
                    <div class="reveal cert-card glass-card rounded-3xl p-5 flex flex-col justify-between hover:-translate-y-1.5 hover:shadow-xl transition-all duration-300 cursor-pointer {{ $cert->is_highlight ? 'ring-2 ring-blue-500/30' : '' }}"
                         style="transition-delay: {{ ($idx % 3) * 90 }}ms;"
                         data-category="{{ $cert->category }}"
                         onclick='showCertDetail(@json($cert))'>
                        <div>
                            @if($cert->image_path)
                                <div class="aspect-[16/10] rounded-2xl overflow-hidden mb-4 bg-slate-100 border border-slate-200/60">
                                    <img src="{{ asset($cert->image_path) }}" alt="{{ $cert->title }}" class="w-full h-full object-cover">
                                </div>
                            @else
                                <div class="rounded-2xl p-4 mb-4 bg-gradient-to-br from-blue-50 via-cyan-50/70 to-emerald-50/70 border border-blue-100/80 flex items-center justify-between">
                                    <span class="font-mono text-[11px] font-bold text-blue-700">#{{ str_pad($cert->sort_order, 2, '0', STR_PAD_LEFT) }}</span>
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-mono font-semibold bg-white text-slate-700">
                                        {{ $cert->category }}
                                    </span>
                                </div>
                            @endif

                            <div class="flex flex-wrap items-center gap-1.5 mb-2">
                                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold {{ $cert->is_highlight ? 'bg-amber-100 text-amber-800' : 'bg-blue-50 text-blue-700' }}">
                                    {{ $cert->role_badge }}
                                </span>
                                <span class="font-mono text-[11px] text-slate-400">{{ $cert->date_label }}</span>
                            </div>

                            <h3 class="font-bold text-base text-slate-900 leading-snug">{{ $cert->title }}</h3>
                            <p class="text-xs font-semibold text-blue-600 mt-1">{{ $cert->organizer }}</p>
                            <p class="text-xs text-slate-600 mt-2.5 line-clamp-3 leading-relaxed">{{ $cert->description }}</p>
                        </div>

                        <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-[11px] font-mono text-slate-500">
                            <span class="truncate max-w-[180px]">{{ $cert->location ?? 'Indonesia' }}</span>
                            <span class="text-blue-600 font-semibold">Detail &rarr;</span>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        <!-- FOOTER & R DEPT CAPSULE CREDIT -->
        <footer class="reveal mt-16 pt-12 pb-10 px-4 border-t border-slate-200/80 bg-white/50 backdrop-blur-md">
            <div class="max-w-5xl mx-auto flex flex-col items-center text-center space-y-6">
                <div class="space-y-2">
                    <p class="font-mono text-xs text-blue-600 uppercase tracking-widest">Open for Web3 Collaboration & Community</p>
                    <h3 class="font-sans text-2xl sm:text-3xl font-extrabold text-slate-900">{{ $profile->full_name }}</h3>
                    <p class="text-xs sm:text-sm text-slate-500">{{ $profile->university }} • {{ $profile->community_name }}</p>
                </div>

                <a href="https://wa.me/{{ $profile->whatsapp_number }}?text={{ urlencode('Halo Ardhy Prabowo, saya melihat portofolio Web3 & CBB Anda.') }}" target="_blank"
                   class="inline-flex items-center gap-2 px-7 py-3.5 rounded-full text-sm font-bold text-white bg-gradient-to-r from-blue-600 via-cyan-500 to-emerald-500 shadow-md hover:-translate-y-0.5 hover:opacity-95 transition-all">
                    Hubungi {{ $profile->display_name }} via WhatsApp
                </a>

                <div class="pt-4">
                    <div class="inline-flex flex-wrap items-center justify-center gap-3.5 px-5 py-2.5 rounded-full liquid-glass hover:scale-[1.02] transition-transform">
                        <span class="font-mono text-[10px] tracking-widest text-slate-500 uppercase">Created By:</span>

                        <div class="flex items-center gap-2">
                            <span class="w-7 h-7 rounded-full bg-slate-900 flex items-center justify-center p-1.5 shadow-sm">
                                <svg viewBox="0 0 100 120" class="w-full h-full fill-white" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M12 52 C12 24 30 8 56 8 L56 36 C46 36 40 42 40 52 L40 72 L12 72 Z"/>
                                    <path d="M56 44 L84 44 L84 72 C84 100 66 116 40 116 L40 88 C50 88 56 82 56 72 Z"/>
                                </svg>
                            </span>
                            <span class="font-extrabold text-xs tracking-wider text-slate-900">R DEPT.</span>
                        </div>

                        <span class="h-4 w-px bg-slate-300/80"></span>

                        <div class="flex items-center gap-1.5">
                            <a href="https://wa.me/62895422815552?text={{ urlencode('Halo R DEPT., saya tertarik membuat website portofolio seperti milik Ardhy Prabowo.') }}" target="_blank" title="Chat WhatsApp R DEPT."
                               class="w-8 h-8 rounded-full bg-emerald-500/15 hover:bg-emerald-500 text-emerald-700 hover:text-white flex items-center justify-center transition">
                                <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.299.045-.677.063-1.092-.069-.252-.08-.575-.187-.988-.365-1.739-.751-2.874-2.502-2.961-2.617-.087-.116-.708-.94-.708-1.793s.448-1.273.607-1.446c.159-.173.346-.217.462-.217l.332.006c.106.005.249-.04.39.298.144.347.491 1.2.534 1.287.043.087.072.188.014.304-.058.116-.087.188-.173.289l-.26.304c-.087.086-.177.18-.076.354.101.174.449.741.964 1.201.662.591 1.221.774 1.394.86s.274.072.376-.043c.101-.116.433-.506.549-.68.116-.173.231-.145.39-.087s1.011.477 1.184.564.289.13.332.202c.045.072.045.419-.1.824z"/></svg>
                            </a>
                            <a href="https://instagram.com" target="_blank" title="Instagram R DEPT."
                               class="w-8 h-8 rounded-full bg-pink-500/15 hover:bg-pink-600 text-pink-700 hover:text-white flex items-center justify-center transition">
                                <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                            </a>
                            <a href="mailto:hello@rdept.studio?subject=Order%20Website%20Portofolio" title="Email R DEPT."
                               class="w-8 h-8 rounded-full bg-blue-500/15 hover:bg-blue-600 text-blue-700 hover:text-white flex items-center justify-center transition">
                                <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M20 4H4c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4-8 5-8-5V6l8 5 8-5v2z"/></svg>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </footer>
    </div>

    <!-- MODAL: DETAIL SERTIFIKAT -->
    <div id="certDetailModal" class="hidden fixed inset-0 z-[80] bg-slate-900/50 backdrop-blur-sm flex items-center justify-center p-4" onclick="if(event.target===this) closeModal('certDetailModal')">
        <div class="modal-pop bg-white rounded-3xl max-w-xl w-full p-6 sm:p-7 shadow-2xl space-y-4">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <span id="detailBadge" class="inline-block px-3 py-1 rounded-full text-xs font-semibold bg-blue-50 text-blue-700 mb-2"></span>
                    <h3 id="detailTitle" class="font-extrabold text-xl text-slate-900 leading-snug"></h3>
                    <p id="detailOrganizer" class="text-sm font-semibold text-blue-600 mt-1"></p>
                </div>
                <button onclick="closeModal('certDetailModal')" class="text-slate-400 hover:text-slate-700 text-2xl leading-none">&times;</button>
            </div>
            <div id="detailImageWrap" class="hidden rounded-2xl overflow-hidden border border-slate-200">
                <img id="detailImage" src="" alt="Sertifikat" class="w-full max-h-64 object-contain bg-slate-50">
            </div>
            <p id="detailDesc" class="text-sm text-slate-600 leading-relaxed"></p>
            <div class="bg-slate-50 rounded-2xl p-4 space-y-1.5 text-xs font-mono text-slate-600">
                <div><strong>Tanggal:</strong> <span id="detailDate"></span></div>
                <div><strong>Lokasi:</strong> <span id="detailLocation"></span></div>
                <div><strong>No. Kredensial:</strong> <span id="detailNumber"></span></div>
                <div><strong>Penandatangan:</strong> <span id="detailSign"></span></div>
            </div>
        </div>
    </div>

    <!-- LIGHTBOX FOTO MOMEN -->
    <div id="lightboxModal" class="hidden fixed inset-0 z-[80] bg-slate-900/80 backdrop-blur-md flex items-center justify-center p-4" onclick="closeModal('lightboxModal')">
        <div class="max-w-3xl w-full text-center space-y-3">
            <img id="lightboxImg" src="" alt="" class="max-h-[80vh] mx-auto rounded-2xl shadow-2xl">
            <p id="lightboxCaption" class="text-white text-sm font-semibold"></p>
        </div>
    </div>

    <script>
        // 1. SCRAMBLE TEXT EFFECT ("ARDHY PRABOWO") + ULTRA-SMOOTH TRANSITION
        let introDone = false;
        let introTimer = null;

        function startScrambleName(element, targetText, durationMs) {
            const glyphs = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789#$%&@*';
            const totalChars = targetText.length;
            const startTime = performance.now();

            function frame(now) {
                const elapsed = now - startTime;
                const ratio = Math.min(1, elapsed / durationMs);
                const lockedCount = Math.floor(ratio * totalChars);

                let html = '';
                for (let i = 0; i < totalChars; i++) {
                    const ch = targetText[i];
                    if (ch === ' ') {
                        html += ' ';
                    } else if (i < lockedCount) {
                        html += `<span class="scramble-char-locked">${ch}</span>`;
                    } else if (i <= lockedCount + 4) {
                        const rand = glyphs[Math.floor(Math.random() * glyphs.length)];
                        html += `<span class="scramble-char-active">${rand}</span>`;
                    } else {
                        const rand = glyphs[Math.floor(Math.random() * glyphs.length)];
                        html += `<span class="text-slate-300">${rand}</span>`;
                    }
                }
                element.innerHTML = html;

                if (ratio < 1 && !introDone) {
                    requestAnimationFrame(frame);
                } else {
                    element.textContent = targetText;
                }
            }
            requestAnimationFrame(frame);
        }

        function finishIntro(instant = false) {
            if (introDone) return;
            introDone = true;
            if (introTimer) clearInterval(introTimer);
            sessionStorage.setItem('ardhy_intro_seen', 'true');

            const splash = document.getElementById('introSplash');
            const stage = document.getElementById('pageStage');

            if (instant) {
                splash.style.display = 'none';
                stage.classList.add('stage-ready');
                document.querySelectorAll('.hero-animate').forEach(el => el.classList.add('is-visible'));
                animateCounters();
                return;
            }

            splash.classList.add('hide-splash');
            stage.classList.add('stage-ready');

            setTimeout(() => {
                document.querySelectorAll('.hero-animate').forEach(el => {
                    el.classList.add('is-visible');
                });
                animateCounters();
            }, 260);
        }

        window.addEventListener('DOMContentLoaded', () => {
            const hasSeenIntro = sessionStorage.getItem('ardhy_intro_seen') === 'true';
            const hasFlash = {{ session('success') ? 'true' : 'false' }};

            if (hasSeenIntro || hasFlash) {
                finishIntro(true);
                return;
            }

            const bar = document.getElementById('introBar');
            const status = document.getElementById('introStatus');
            const percentEl = document.getElementById('introPercent');
            const scrambleEl = document.getElementById('scrambleName');

            startScrambleName(scrambleEl, scrambleEl.dataset.text, 2700);

            const stages = [
                { at: 0, text: 'Decoding Identity...' },
                { at: 30, text: 'Syncing CBB Ecosystem...' },
                { at: 62, text: 'Verifying {{ $certificates->count() }} Web3 Credentials...' },
                { at: 88, text: 'Unlocking VIP Pass #0426...' },
                { at: 100, text: 'Access Granted • Welcome' }
            ];

            let progress = 0;
            const totalDuration = 3500;
            const intervalMs = 30;
            const step = 100 / (totalDuration / intervalMs);

            introTimer = setInterval(() => {
                progress = Math.min(100, progress + step);
                const rounded = Math.floor(progress);

                bar.style.width = rounded + '%';
                percentEl.textContent = String(rounded).padStart(2, '0') + '%';

                for (let i = stages.length - 1; i >= 0; i--) {
                    if (rounded >= stages[i].at) {
                        status.textContent = stages[i].text;
                        break;
                    }
                }

                if (progress >= 100) {
                    clearInterval(introTimer);
                    setTimeout(() => finishIntro(false), 450);
                }
            }, intervalMs);
        });

        // 2. COUNTER ANIMATION
        function animateCounters() {
            document.querySelectorAll('.counter-num').forEach(el => {
                const target = parseInt(el.dataset.target || '0', 10);
                let current = 0;
                const step = Math.max(1, Math.ceil(target / 24));
                const timer = setInterval(() => {
                    current += step;
                    if (current >= target) {
                        el.textContent = target + '+';
                        clearInterval(timer);
                    } else {
                        el.textContent = current;
                    }
                }, 45);
            });
        }

        // 3. SCROLL REVEAL OBSERVER
        const revealObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('active');
                }
            });
        }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });

        document.querySelectorAll('.reveal, .reveal-left, .reveal-right').forEach(el => {
            revealObserver.observe(el);
        });

        // 4. LIQUID GLASS NAVBAR INTERACTION, SCROLL SPY & PARALLAX ORBS
        const scrollProgress = document.getElementById('scrollProgress');
        const mainNavbar = document.getElementById('mainNavbar');
        const floatingHeader = document.getElementById('floatingHeader');
        const orb1 = document.getElementById('parallaxOrb1');
        const orb2 = document.getElementById('parallaxOrb2');
        const orb3 = document.getElementById('parallaxOrb3');
        const navLinks = document.querySelectorAll('.nav-link');
        const sections = ['about', 'roadmap', 'moments', 'certificates'].map(id => document.getElementById(id)).filter(Boolean);

        // Specular light following cursor on Liquid Glass Navbar
        if (mainNavbar) {
            mainNavbar.addEventListener('mousemove', (e) => {
                const rect = mainNavbar.getBoundingClientRect();
                mainNavbar.style.setProperty('--nav-x', `${e.clientX - rect.left}px`);
                mainNavbar.style.setProperty('--nav-y', `${e.clientY - rect.top}px`);
            });
        }

        window.addEventListener('scroll', () => {
            const scrollTop = window.scrollY;
            const docHeight = document.documentElement.scrollHeight - window.innerHeight;
            const progress = docHeight > 0 ? (scrollTop / docHeight) * 100 : 0;
            scrollProgress.style.width = progress + '%';

            if (scrollTop > 24) {
                mainNavbar.classList.add('scrolled');
                floatingHeader.classList.remove('top-4');
                floatingHeader.classList.add('top-3');
            } else {
                mainNavbar.classList.remove('scrolled');
                floatingHeader.classList.remove('top-3');
                floatingHeader.classList.add('top-4');
            }

            // Active pill highlight on navbar
            let currentSection = '';
            sections.forEach(sec => {
                if (scrollTop >= sec.offsetTop - 180) {
                    currentSection = sec.id;
                }
            });
            navLinks.forEach(link => {
                if (link.dataset.section === currentSection) {
                    link.classList.add('bg-white/90', 'text-blue-600', 'shadow-2xs');
                } else {
                    link.classList.remove('bg-white/90', 'text-blue-600', 'shadow-2xs');
                }
            });

            if (orb1 && orb2 && orb3) {
                orb1.style.transform = `translate3d(0, ${scrollTop * 0.14}px, 0)`;
                orb2.style.transform = `translate3d(0, ${-scrollTop * 0.18}px, 0)`;
                orb3.style.transform = `translate3d(${scrollTop * 0.08}px, ${-scrollTop * 0.1}px, 0)`;
            }
        }, { passive: true });

        // 5. 3D TILT & HOLOGRAPHIC SHINE ON VIP PASS CARD
        const vipCard = document.getElementById('vipCard');
        const vipShine = document.getElementById('vipShine');
        if (vipCard) {
            vipCard.addEventListener('mousemove', (e) => {
                const rect = vipCard.getBoundingClientRect();
                const x = e.clientX - rect.left;
                const y = e.clientY - rect.top;
                const centerX = rect.width / 2;
                const centerY = rect.height / 2;
                const rotateX = ((y - centerY) / centerY) * -6;
                const rotateY = ((x - centerX) / centerX) * 6;

                vipCard.style.transform = `rotateX(${rotateX}deg) rotateY(${rotateY}deg)`;
                vipShine.style.setProperty('--mx', `${(x / rect.width) * 100}%`);
                vipShine.style.setProperty('--my', `${(y / rect.height) * 100}%`);
            });
            vipCard.addEventListener('mouseleave', () => {
                vipCard.style.transform = 'rotateX(0deg) rotateY(0deg)';
            });
        }

        // 6. MODALS, LIGHTBOX & CERTIFICATE FILTER
        function openModal(id) {
            document.getElementById(id).classList.remove('hidden');
        }
        function closeModal(id) {
            document.getElementById(id).classList.add('hidden');
        }
        function openLightbox(src, caption) {
            document.getElementById('lightboxImg').src = src;
            document.getElementById('lightboxCaption').textContent = caption;
            openModal('lightboxModal');
        }
        function filterCerts(category, btn) {
            document.querySelectorAll('.cert-filter-btn').forEach(b => {
                b.classList.remove('bg-slate-900', 'text-white');
                b.classList.add('glass-card', 'text-slate-700');
            });
            btn.classList.remove('glass-card', 'text-slate-700');
            btn.classList.add('bg-slate-900', 'text-white');

            document.querySelectorAll('.cert-card').forEach(card => {
                if (category === 'all' || card.dataset.category === category) {
                    card.classList.remove('hidden');
                    card.classList.add('active');
                } else {
                    card.classList.add('hidden');
                }
            });
        }
        function showCertDetail(cert) {
            document.getElementById('detailBadge').textContent = cert.role_badge + ' • ' + cert.category;
            document.getElementById('detailTitle').textContent = cert.title;
            document.getElementById('detailOrganizer').textContent = cert.organizer;
            document.getElementById('detailDesc').textContent = cert.description;
            document.getElementById('detailDate').textContent = cert.date_label || '-';
            document.getElementById('detailLocation').textContent = cert.location || '-';
            document.getElementById('detailNumber').textContent = cert.credential_number || '-';
            document.getElementById('detailSign').textContent = cert.signatories || '-';

            const imgWrap = document.getElementById('detailImageWrap');
            if (cert.image_path) {
                document.getElementById('detailImage').src = '/' + cert.image_path;
                imgWrap.classList.remove('hidden');
            } else {
                imgWrap.classList.add('hidden');
            }
            openModal('certDetailModal');
        }
    </script>
</body>
</html>