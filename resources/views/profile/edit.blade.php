<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Owner Vault Studio — {{ $profile->display_name }}</title>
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
            background-color: #EFF6FF;
            color: #0F172A;
            background-image:
                radial-gradient(at 6% 4%, rgba(37, 99, 235, 0.18) 0px, transparent 45%),
                radial-gradient(at 94% 8%, rgba(6, 182, 212, 0.20) 0px, transparent 44%),
                radial-gradient(at 85% 90%, rgba(16, 185, 129, 0.16) 0px, transparent 48%),
                radial-gradient(at 12% 88%, rgba(99, 102, 241, 0.12) 0px, transparent 45%),
                linear-gradient(to right, rgba(148, 163, 184, 0.10) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(148, 163, 184, 0.10) 1px, transparent 1px);
            background-size: 100% 100%, 100% 100%, 100% 100%, 100% 100%, 36px 36px, 36px 36px;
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
            backdrop-filter: blur(28px) saturate(215%) brightness(1.04);
            -webkit-backdrop-filter: blur(28px) saturate(215%) brightness(1.04);
            border: 1px solid rgba(255, 255, 255, 0.94);
            box-shadow:
                0 16px 40px -10px rgba(15, 23, 42, 0.10),
                0 4px 14px -4px rgba(37, 99, 235, 0.08),
                inset 0 1.5px 1px rgba(255, 255, 255, 1),
                inset 0 -1.5px 3px rgba(6, 182, 212, 0.14),
                inset 1.5px 0 2px rgba(255, 255, 255, 0.75);
            transition: all 0.42s cubic-bezier(0.16, 1, 0.3, 1);
            overflow: hidden;
        }

        .liquid-glass::before {
            content: "";
            position: absolute;
            inset: 0;
            border-radius: inherit;
            background: radial-gradient(
                240px circle at var(--nav-x, 50%) var(--nav-y, 50%),
                rgba(255, 255, 255, 0.78),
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

        .liquid-glass.scrolled {
            max-width: 66rem;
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
            background: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(24px);
            -webkit-backdrop-filter: blur(24px);
            border: 1px solid rgba(255, 255, 255, 0.98);
            box-shadow:
                0 24px 54px -14px rgba(15, 23, 42, 0.08),
                0 0 0 1px rgba(226, 232, 240, 0.55);
        }

        .studio-input {
            background: linear-gradient(180deg, #F8FAFC 0%, #FFFFFF 100%);
            border: 1.5px solid #E2E8F0;
            box-shadow: inset 0 1px 2px rgba(15, 23, 42, 0.03);
            transition: all 0.22s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .studio-input:hover {
            border-color: #93C5FD;
        }
        .studio-input:focus {
            background: #FFFFFF;
            border-color: #2563EB;
            box-shadow:
                0 0 0 4px rgba(37, 99, 235, 0.12),
                0 8px 20px -6px rgba(37, 99, 235, 0.15);
            outline: none;
        }

        .custom-dropdown-menu {
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(24px) saturate(190%);
            -webkit-backdrop-filter: blur(24px) saturate(190%);
            border: 1.5px solid rgba(147, 197, 253, 0.95);
            box-shadow: 0 24px 50px -8px rgba(15, 23, 42, 0.18), 0 0 0 4px rgba(37, 99, 235, 0.06);
            animation: dropdownPop 0.18s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }
        @keyframes dropdownPop {
            from { opacity: 0; transform: translateY(6px) scale(0.98); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }

        textarea::-webkit-scrollbar { width: 6px; }
        textarea::-webkit-scrollbar-track { background: transparent; }
        textarea::-webkit-scrollbar-thumb { background: #CBD5E1; border-radius: 9999px; }

        .vip-card-wrapper { perspective: 1200px; }
        .vip-card-tilt {
            transition: transform 0.16s ease-out;
            transform-style: preserve-3d;
        }
        .vip-shine {
            background: radial-gradient(circle at var(--mx, 50%) var(--my, 50%), rgba(255, 255, 255, 0.78) 0%, rgba(6, 182, 212, 0.18) 36%, transparent 66%);
            pointer-events: none;
        }

        .holo-ring { position: relative; }
        .holo-ring::before {
            content: "";
            position: absolute;
            inset: -1.5px;
            border-radius: inherit;
            padding: 1.5px;
            background: linear-gradient(125deg, #2563EB, #06B6D4, #10B981, #6366F1);
            -webkit-mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
            -webkit-mask-composite: xor;
            mask-composite: exclude;
            opacity: 0.45;
            pointer-events: none;
        }

        @keyframes shakeVault {
            0%, 100% { transform: translateX(0); }
            20% { transform: translateX(-9px); }
            40% { transform: translateX(9px); }
            60% { transform: translateX(-6px); }
            80% { transform: translateX(6px); }
        }
        .animate-shake { animation: shakeVault 0.42s cubic-bezier(0.36, 0.07, 0.19, 0.97) both; }

        @keyframes panelFade {
            from { opacity: 0; transform: translateY(10px) scale(0.99); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }
        .panel-animate { animation: panelFade 0.3s cubic-bezier(0.16, 1, 0.3, 1) forwards; }

        .dropzone-active {
            border-color: #2563EB !important;
            background-color: rgba(219, 234, 254, 0.7) !important;
            transform: scale(1.01);
        }
    </style>
</head>
<body class="min-h-screen antialiased selection:bg-blue-600 selection:text-white flex flex-col justify-between">

    <!-- FLOATING LIQUID GLASS NAVBAR -->
    <header id="floatingHeader" class="fixed top-4 inset-x-0 z-50 px-4 transition-all duration-300">
        <nav id="mainNavbar" class="max-w-6xl mx-auto liquid-glass rounded-full px-4 sm:px-6 py-2.5 flex items-center justify-between">
            <a href="{{ route('portfolio.index') }}" class="inline-flex items-center gap-2.5 text-xs font-bold text-slate-700 hover:text-blue-600 transition group relative z-10">
                <span class="w-8 h-8 rounded-full bg-gradient-to-tr from-blue-600 to-cyan-500 text-white flex items-center justify-center shadow-sm group-hover:-translate-x-0.5 transition-transform">&larr;</span>
                <div>
                    <span class="block leading-tight">Kembali ke Portofolio</span>
                    <span class="font-mono text-[9px] text-slate-400 uppercase tracking-wider block">Public Showcase</span>
                </div>
            </a>

            <div class="hidden md:flex items-center gap-2.5 px-3.5 py-1 rounded-full bg-white/65 border border-white/90 font-mono text-[11px] relative z-10 shadow-2xs">
                <span class="w-2 h-2 rounded-full bg-blue-600 animate-pulse"></span>
                <span class="text-blue-700 font-bold">OWNER STUDIO v2.6</span>
                <span class="text-slate-300">|</span>
                <span class="text-slate-600">{{ strtoupper($profile->display_name) }}</span>
            </div>

            <div class="flex items-center gap-2 relative z-10">
                <span id="vaultBadge" class="px-3 py-1 rounded-full bg-amber-50/90 border border-amber-200/80 text-amber-700 font-mono text-[10px] font-bold uppercase tracking-wider">
                    🔒 Vault Locked
                </span>
                <button id="lockBtn" type="button" onclick="lockVault()" class="hidden px-3.5 py-1 rounded-full bg-rose-50/90 hover:bg-rose-600 text-rose-700 hover:text-white border border-rose-200 font-mono text-[10px] font-bold transition">
                    Lock Vault
                </button>
            </div>
        </nav>
    </header>

    <!-- TOAST SUCCESS ALERT -->
    @if(session('success'))
        <div id="flashAlert" class="fixed top-20 right-5 z-50 glass-card border-emerald-200 bg-emerald-50/95 text-emerald-950 px-4 py-3.5 rounded-2xl text-xs font-semibold flex items-center gap-3 shadow-xl panel-animate">
            <span class="w-6 h-6 rounded-full bg-emerald-500 text-white flex items-center justify-center text-xs font-bold">✓</span>
            <div>
                <span class="block font-bold">Berhasil Disimpan!</span>
                <span class="text-[11px] text-emerald-800">{{ session('success') }}</span>
            </div>
            <button onclick="document.getElementById('flashAlert').remove()" class="ml-2 text-emerald-700 hover:text-emerald-950 text-lg leading-none">&times;</button>
        </div>
    @endif

    @if($errors->any())
        <div class="max-w-6xl mx-auto px-4 mt-24 w-full">
            <div class="rounded-2xl bg-rose-50 border border-rose-200 p-4 text-xs text-rose-800 space-y-1">
                <p class="font-bold">Periksa kembali input berikut:</p>
                <ul class="list-disc list-inside">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <!-- MAIN CONTENT (pt-24 supaya tidak ketutup fixed navbar) -->
    <main class="flex-1 flex items-center justify-center px-4 pt-24 pb-20">

        <!-- =========================================================
             STEP 1: PASSCODE LOCK GATE
             ========================================================= -->
        <div id="lockedGate" class="glass-card holo-ring rounded-[2.2rem] max-w-md w-full p-7 sm:p-8 relative overflow-hidden">
            <div class="absolute -top-16 -right-16 w-44 h-44 rounded-full bg-blue-500/15 blur-2xl pointer-events-none"></div>
            <div class="absolute -bottom-16 -left-16 w-44 h-44 rounded-full bg-emerald-400/15 blur-2xl pointer-events-none"></div>

            <div class="flex items-center gap-3.5 relative z-10">
                <div class="w-12 h-12 rounded-2xl bg-gradient-to-tr from-blue-600 via-cyan-500 to-emerald-400 text-white flex items-center justify-center shadow-lg shadow-blue-500/25">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                </div>
                <div>
                    <span class="font-mono text-[10px] uppercase tracking-widest text-blue-600 font-bold block">Owner Vault Security</span>
                    <h1 class="font-extrabold text-xl text-slate-900 leading-tight">Masuk ke Studio Kontrol</h1>
                </div>
            </div>

            <p class="text-xs text-slate-500 mt-3.5 leading-relaxed relative z-10">
                Masukkan passcode pemilik untuk mengelola <strong>Profil VIP Pass</strong>, mengunggah <strong>Foto Momen & Relasi</strong>, serta menambahkan <strong>Sertifikat Baru</strong>.
            </p>

            <form onsubmit="unlockVault(event)" class="mt-5 space-y-4 relative z-10">
                <div>
                    <label class="block font-mono text-[11px] font-bold text-slate-600 uppercase tracking-wider mb-1.5">Passcode / Kata Sandi</label>
                    <div class="relative">
                        <input type="password" id="vaultPassInput" placeholder="Masukkan kata sandi..." autocomplete="off"
                               class="studio-input w-full rounded-2xl px-4 py-3 pr-11 text-sm font-mono">
                        <button type="button" onclick="togglePassVisibility()" class="absolute right-3.5 top-1/2 -translate-y-1/2 text-slate-400 hover:text-blue-600 transition" title="Lihat/Sembunyikan Sandi">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                        </button>
                    </div>
                    <p id="passErrorMsg" class="hidden font-mono text-[11px] text-rose-600 font-semibold mt-1.5">
                        ✕ Kata sandi salah. Silakan coba lagi!
                    </p>
                </div>

                <div class="pt-1 flex items-center justify-between gap-2">
                    <a href="{{ route('portfolio.index') }}" class="px-4 py-2.5 rounded-full text-xs font-semibold text-slate-600 bg-slate-100 hover:bg-slate-200 transition">
                        Batal
                    </a>
                    <button type="submit" class="px-6 py-2.5 rounded-full text-xs font-bold text-white bg-gradient-to-r from-blue-600 to-cyan-500 hover:opacity-95 shadow-md shadow-blue-500/20 transition">
                        Unlock Studio &rarr;
                    </button>
                </div>
            </form>
        </div>

        <!-- =========================================================
             STEP 2: UNLOCKED BENTO STUDIO DASHBOARD
             ========================================================= -->
        <div id="unlockedEditor" class="hidden max-w-6xl w-full space-y-6">

            <!-- TOP COMMAND HEADER & TAB BAR -->
            <div class="glass-card holo-ring rounded-[2rem] p-4 sm:p-5 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                <div class="flex items-center gap-3.5">
                    <div class="w-12 h-12 rounded-2xl bg-gradient-to-tr from-blue-600 via-cyan-500 to-emerald-400 text-white font-extrabold text-sm flex items-center justify-center shadow-md shadow-blue-500/20 shrink-0">
                        AP
                    </div>
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <h1 class="font-extrabold text-base sm:text-lg text-slate-900">Creator & Owner Vault Studio</h1>
                            <span class="px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-800 font-mono text-[10px] font-bold">● ONLINE</span>
                        </div>
                        <p class="text-xs text-slate-500 mt-0.5">
                            Total Arsip: <strong class="text-slate-800">{{ $moments->count() }} Foto Momen</strong> • <strong class="text-blue-600">{{ $certificates->count() }} Sertifikat</strong> • Tekan <kbd class="px-1.5 py-0.5 rounded bg-slate-100 border border-slate-200 font-mono text-[10px]">Ctrl+S</kbd> untuk simpan cepat
                        </p>
                    </div>
                </div>

                <!-- 3 SEGMENTED PILL TABS -->
                <div class="grid grid-cols-3 gap-1.5 bg-slate-100/90 p-1.5 rounded-2xl border border-slate-200/80">
                    <button type="button" onclick="switchStudioTab('profile', this)" class="studio-tab active flex items-center justify-center gap-1.5 px-3.5 py-2.5 rounded-xl text-xs font-bold bg-gradient-to-r from-blue-600 to-cyan-500 text-white shadow-sm transition-all">
                        <span>01.</span>
                        <span>Profil & VIP</span>
                    </button>
                    <button type="button" onclick="switchStudioTab('moment', this)" class="studio-tab flex items-center justify-center gap-1.5 px-3.5 py-2.5 rounded-xl text-xs font-bold text-slate-600 hover:text-slate-900 transition-all">
                        <span>02.</span>
                        <span>+ Foto Momen</span>
                    </button>
                    <button type="button" onclick="switchStudioTab('cert', this)" class="studio-tab flex items-center justify-center gap-1.5 px-3.5 py-2.5 rounded-xl text-xs font-bold text-slate-600 hover:text-slate-900 transition-all">
                        <span>03.</span>
                        <span>+ Sertifikat</span>
                    </button>
                </div>
            </div>

            <!-- MAIN 12-COL BENTO GRID -->
            <div class="grid lg:grid-cols-12 gap-6 items-start">

                <!-- LEFT COLUMN (5 COLS): DYNAMIC LIVE PREVIEW STAGE -->
                <div class="lg:col-span-5 space-y-5 lg:sticky lg:top-24">

                    <!-- PREVIEW A: 3D VIP PASS CARD -->
                    <div id="preview-profile" class="preview-stage vip-card-wrapper">
                        <div id="vipCard" class="vip-card-tilt glass-card holo-ring rounded-[2rem] p-5 relative overflow-hidden">
                            <div id="vipShine" class="vip-shine absolute inset-0 z-20"></div>

                            <div class="flex items-center justify-between mb-3 relative z-10">
                                <span class="px-2.5 py-1 rounded-full bg-blue-50 text-blue-700 font-mono text-[10px] font-bold">
                                    VIP PASS #0426
                                </span>
                                <span class="px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 font-mono text-[10px] font-bold">
                                    ● LIVE CARD PREVIEW
                                </span>
                            </div>

                            <div class="relative rounded-2xl overflow-hidden aspect-[4/4.4] bg-slate-100 border border-slate-200/70">
                                <img id="liveCardPhoto" src="{{ asset($profile->hero_photo) }}" alt="{{ $profile->full_name }}"
                                     class="w-full h-full object-cover object-[42%_48%] transition-all duration-500">
                                <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-slate-900/90 via-slate-900/40 to-transparent p-4 text-white">
                                    <p class="font-mono text-[10px] uppercase tracking-widest text-cyan-300">Digital Business UMS • Founder CBB</p>
                                    <p id="liveCardName" class="font-sans font-bold text-base">{{ $profile->full_name }}</p>
                                </div>
                            </div>

                            <p id="liveCardTagline" class="font-serif italic text-lg text-blue-600 mt-3.5 px-1 relative z-10">
                                "{{ $profile->tagline }}"
                            </p>
                        </div>
                    </div>

                    <!-- PREVIEW B: LIVE MOMENT CARD -->
                    <div id="preview-moment" class="preview-stage hidden space-y-3">
                        <div class="flex items-center justify-between px-1">
                            <span class="font-mono text-[10px] font-bold text-blue-600 uppercase tracking-wider">● Live Gallery Card Preview</span>
                            <span class="font-mono text-[10px] text-slate-400">Tampilan di Web</span>
                        </div>
                        <div class="glass-card holo-ring rounded-3xl overflow-hidden">
                            <div class="aspect-[4/3] bg-gradient-to-br from-blue-50 via-cyan-50 to-emerald-50 relative overflow-hidden flex items-center justify-center">
                                <img id="liveMomentCardImg" src="" alt="Preview" class="hidden w-full h-full object-cover">
                                <div id="liveMomentCardEmpty" class="text-center p-6 space-y-1.5">
                                    <span class="inline-block px-3 py-1 rounded-full bg-white/90 font-mono text-[10px] text-blue-600 font-bold shadow-2xs">BELUM ADA FOTO</span>
                                    <p class="text-xs text-slate-500">Pilih foto di formulir sebelah kanan untuk melihat preview kartu momen.</p>
                                </div>
                                <span id="liveMomentCatBadge" class="absolute top-3 left-3 px-3 py-1 rounded-full text-[11px] font-mono font-semibold bg-white/95 text-slate-800 shadow-2xs">
                                    Web3 & Crypto
                                </span>
                            </div>
                            <div class="p-5">
                                <p class="font-mono text-[11px] text-blue-600">
                                    <span id="liveMomentDate">2026</span> • <span id="liveMomentLoc">Surakarta</span>
                                </p>
                                <h3 id="liveMomentTitle" class="font-bold text-base text-slate-900 mt-1">Judul Foto / Bersama Siapa</h3>
                                <p id="liveMomentEvent" class="text-xs text-slate-500 mt-0.5">Nama Acara / Komunitas</p>
                            </div>
                        </div>
                    </div>

                    <!-- PREVIEW C: LIVE CERTIFICATE CARD -->
                    <div id="preview-cert" class="preview-stage hidden space-y-3">
                        <div class="flex items-center justify-between px-1">
                            <span class="font-mono text-[10px] font-bold text-emerald-600 uppercase tracking-wider">● Live Credential Preview</span>
                            <span class="font-mono text-[10px] text-slate-400">Tampilan di Web</span>
                        </div>
                        <div class="glass-card holo-ring rounded-3xl p-5 space-y-3">
                            <div id="liveCertImgWrap" class="hidden aspect-[16/10] rounded-2xl overflow-hidden bg-slate-100 border border-slate-200/60">
                                <img id="liveCertCardImg" src="" alt="Sertifikat" class="w-full h-full object-cover">
                            </div>
                            <div id="liveCertNoImgBanner" class="rounded-2xl p-4 bg-gradient-to-br from-blue-50 via-cyan-50/70 to-emerald-50/70 border border-blue-100/80 flex items-center justify-between">
                                <span class="font-mono text-[11px] font-bold text-blue-700">#{{ str_pad($certificates->count() + 1, 2, '0', STR_PAD_LEFT) }}</span>
                                <span id="liveCertCatBadge" class="px-2.5 py-0.5 rounded-full text-[10px] font-mono font-semibold bg-white text-slate-700">
                                    Web3 & Crypto
                                </span>
                            </div>

                            <div class="flex flex-wrap items-center gap-1.5">
                                <span id="liveCertRole" class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-amber-100 text-amber-800">
                                    Predikat / Peran
                                </span>
                                <span id="liveCertDate" class="font-mono text-[11px] text-slate-400">2026</span>
                            </div>

                            <h3 id="liveCertTitle" class="font-bold text-base text-slate-900 leading-snug">Judul Sertifikat / Kompetisi</h3>
                            <p id="liveCertOrg" class="text-xs font-semibold text-blue-600">Penyelenggara Event</p>
                            <p id="liveCertDesc" class="text-xs text-slate-600 line-clamp-3 leading-relaxed">Ringkasan materi, pencapaian, atau peran dalam kegiatan akan tampil di sini...</p>
                        </div>
                    </div>

                    <!-- RECENT UPLOADS MINI FEED -->
                    <div class="glass-card rounded-3xl p-5 space-y-3">
                        <div class="flex items-center justify-between">
                            <span class="font-mono text-[10px] font-bold text-slate-500 uppercase tracking-wider">Arsip Momen Terbaru</span>
                            <a href="{{ route('portfolio.index') }}#moments" class="font-mono text-[10px] text-blue-600 font-semibold hover:underline">Buka Galeri &rarr;</a>
                        </div>
                        <div class="space-y-2.5">
                            @foreach($moments->take(2) as $m)
                                <div class="flex items-center gap-3 p-2.5 rounded-2xl bg-slate-50/90 border border-slate-200/60 hover:border-blue-200 transition">
                                    <img src="{{ asset($m->image_path) }}" alt="{{ $m->title }}" class="w-11 h-11 rounded-xl object-cover shrink-0">
                                    <div class="min-w-0 flex-1">
                                        <p class="text-xs font-bold text-slate-900 truncate">{{ $m->title }}</p>
                                        <p class="font-mono text-[10px] text-blue-600 truncate">{{ $m->event_name }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- RIGHT COLUMN (7 COLS): INTERACTIVE STUDIO FORMS -->
                <div class="lg:col-span-7">

                    <!-- =====================================================
                         PANEL 1: EDIT PROFIL & VIP PASS
                         ===================================================== -->
                    <div id="panel-profile" class="studio-panel panel-animate glass-card holo-ring rounded-[2rem]">
                        <div class="bg-gradient-to-r from-blue-600 via-cyan-500 to-emerald-500 px-6 py-5 rounded-t-[2rem] text-white flex items-center justify-between">
                            <div>
                                <span class="font-mono text-[10px] text-blue-100 uppercase tracking-widest block">MODULE 01 // IDENTITY & VIP PASS</span>
                                <h2 class="font-extrabold text-lg leading-tight mt-0.5">Edit Profil & Foto Utama</h2>
                            </div>
                            <span class="px-3 py-1 rounded-full bg-white/20 backdrop-blur font-mono text-[10px] font-bold">VERIFIED</span>
                        </div>

                        <form id="form-profile" action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" class="p-6 sm:p-7 space-y-5 text-sm">
                            @csrf

                            <div id="heroDropzone"
                                 ondragover="handleDragOver(event, 'heroDropzone')"
                                 ondragleave="handleDragLeave('heroDropzone')"
                                 ondrop="handleDrop(event, 'heroInput', 'heroDropzone')"
                                 class="flex flex-wrap sm:flex-nowrap items-center gap-4 p-4 rounded-2xl bg-gradient-to-r from-blue-50/90 via-cyan-50/70 to-emerald-50/70 border-2 border-dashed border-blue-200 transition-all">
                                <img id="editPhotoThumb" src="{{ asset($profile->hero_photo) }}" alt="Thumb"
                                     class="w-16 h-16 rounded-2xl object-cover object-[42%_48%] border-2 border-white shadow-md shrink-0">
                                <div class="flex-1 min-w-0">
                                    <span class="font-mono text-[10px] font-bold text-blue-700 uppercase tracking-wider block">VIP Pass Avatar (Drag & Drop / Klik)</span>
                                    <p class="text-xs text-slate-600 mt-0.5 mb-2.5">Langsung ter-preview di kartu 3D sebelah kiri.</p>
                                    <label class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full text-xs font-bold text-white bg-blue-600 hover:bg-blue-700 cursor-pointer shadow-sm transition">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                        <span id="chosenHeroName">Pilih Foto Baru</span>
                                        <input id="heroInput" type="file" name="hero_photo" accept="image/*" class="hidden" onchange="previewHero(this)">
                                    </label>
                                </div>
                            </div>

                            <div>
                                <div class="flex items-center justify-between mb-1.5">
                                    <label class="font-mono text-[11px] font-bold text-slate-600 uppercase tracking-wider flex items-center gap-1.5">
                                        <span class="w-1.5 h-1.5 rounded-full bg-blue-600"></span>
                                        Nama Lengkap
                                    </label>
                                    <span class="font-mono text-[10px] text-slate-400">Tampil di Hero & Footer</span>
                                </div>
                                <input type="text" name="full_name" value="{{ $profile->full_name }}" required
                                       oninput="document.getElementById('liveCardName').textContent = this.value"
                                       class="studio-input w-full rounded-2xl px-4 py-3 font-bold text-slate-900">
                            </div>

                            <div>
                                <div class="flex items-center justify-between mb-1.5">
                                    <label class="font-mono text-[11px] font-bold text-slate-600 uppercase tracking-wider flex items-center gap-1.5">
                                        <span class="w-1.5 h-1.5 rounded-full bg-cyan-500"></span>
                                        Tagline / Motto
                                    </label>
                                    <span class="font-mono text-[10px] text-slate-400">Editorial Quote</span>
                                </div>
                                <input type="text" name="tagline" value="{{ $profile->tagline }}" required
                                       oninput="document.getElementById('liveCardTagline').textContent = '&quot;' + this.value + '&quot;'"
                                       class="studio-input w-full rounded-2xl px-4 py-3 font-medium text-slate-800">
                            </div>

                            <div>
                                <div class="flex items-center justify-between mb-1.5">
                                    <label class="font-mono text-[11px] font-bold text-slate-600 uppercase tracking-wider flex items-center gap-1.5">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                        Perkenalan Diri (Bio)
                                    </label>
                                    <span id="bioCounter" class="font-mono text-[10px] font-semibold text-blue-600 bg-blue-50 px-2 py-0.5 rounded-full">
                                        {{ strlen($profile->bio) }} karakter
                                    </span>
                                </div>
                                <textarea name="bio" rows="5" required
                                          oninput="document.getElementById('bioCounter').textContent = this.value.length + ' karakter'"
                                          class="studio-input w-full rounded-2xl px-4 py-3 text-slate-700 leading-relaxed">{{ $profile->bio }}</textarea>
                            </div>

                            <div class="pt-3 flex items-center justify-between gap-2.5 border-t border-slate-100">
                                <a href="{{ route('portfolio.index') }}" class="px-5 py-2.5 rounded-full text-xs font-semibold text-slate-600 bg-slate-100 hover:bg-slate-200 transition">
                                    &larr; Kembali
                                </a>
                                <button type="submit" class="inline-flex items-center gap-2 px-7 py-3 rounded-full text-xs font-extrabold text-white bg-gradient-to-r from-blue-600 via-cyan-500 to-emerald-500 hover:opacity-95 hover:-translate-y-0.5 shadow-lg shadow-blue-500/25 transition-all">
                                    <span>Simpan Perubahan Profil</span>
                                    <span>&rarr;</span>
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- =====================================================
                         PANEL 2: TAMBAH FOTO MOMEN (HYBRID MANUAL CATEGORY)
                         ===================================================== -->
                    <div id="panel-moment" class="studio-panel hidden panel-animate glass-card holo-ring rounded-[2rem]">
                        <div class="bg-gradient-to-r from-blue-600 via-indigo-500 to-cyan-500 px-6 py-5 rounded-t-[2rem] text-white flex items-center justify-between">
                            <div>
                                <span class="font-mono text-[10px] text-cyan-100 uppercase tracking-widest block">MODULE 02 // VISUAL MOMENTS</span>
                                <h2 class="font-extrabold text-lg leading-tight mt-0.5">Upload Foto Momen & Networking</h2>
                            </div>
                            <span class="px-3 py-1 rounded-full bg-white/20 backdrop-blur font-mono text-[10px] font-bold">GALLERY</span>
                        </div>

                        <form id="form-moment" action="{{ route('moments.store') }}" method="POST" enctype="multipart/form-data" class="p-6 sm:p-7 space-y-5 text-sm">
                            @csrf

                            <label id="momentDropzone"
                                   ondragover="handleDragOver(event, 'momentDropzone')"
                                   ondragleave="handleDragLeave('momentDropzone')"
                                   ondrop="handleDrop(event, 'momentInput', 'momentDropzone')"
                                   class="block rounded-2xl border-2 border-dashed border-blue-200 hover:border-blue-500 bg-blue-50/40 p-5 text-center cursor-pointer transition-all group">
                                <img id="momentPreviewImg" src="" alt="Preview Momen" class="hidden max-h-48 mx-auto rounded-xl mb-3 shadow-md object-cover">
                                <div id="momentPlaceholder" class="py-2 space-y-1.5">
                                    <div class="w-11 h-11 rounded-2xl bg-blue-600/10 text-blue-600 flex items-center justify-center mx-auto group-hover:scale-110 transition">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                                    </div>
                                    <p class="font-bold text-xs text-slate-800">Drag & Drop atau klik untuk pilih Foto Momen / Foto Bareng Tokoh</p>
                                    <p class="font-mono text-[10px] text-slate-500">JPG, PNG, WEBP • Maks. 5MB</p>
                                </div>
                                <span id="chosenMomentName" class="inline-block font-mono text-[11px] text-blue-700 font-bold"></span>
                                <input id="momentInput" type="file" name="image" accept="image/*" required class="hidden"
                                       onchange="previewMoment(this)">
                            </label>

                            <div>
                                <span class="block font-mono text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-2">Quick Preset Judul:</span>
                                <div class="flex flex-wrap gap-1.5">
                                    <button type="button" onclick="fillMomentPreset('Networking Bareng Founder & Praktisi Web3', 'Web3 Community Meetup')" class="px-3 py-1.5 rounded-full bg-blue-50 hover:bg-blue-600 text-blue-700 hover:text-white text-[11px] font-semibold transition">
                                        + Foto Bareng Tokoh / Founder
                                    </button>
                                    <button type="button" onclick="fillMomentPreset('Gathering & Sharing Circle Belajar Bareng', 'Circle Belajar Bareng (CBB)')" class="px-3 py-1.5 rounded-full bg-emerald-50 hover:bg-emerald-600 text-emerald-700 hover:text-white text-[11px] font-semibold transition">
                                        + Meetup Komunitas CBB
                                    </button>
                                    <button type="button" onclick="fillMomentPreset('Dokumentasi Web3 University Tour', 'Binance Academy × Tokocrypto')" class="px-3 py-1.5 rounded-full bg-cyan-50 hover:bg-cyan-600 text-cyan-700 hover:text-white text-[11px] font-semibold transition">
                                        + Campus / Seminar Tour
                                    </button>
                                </div>
                            </div>

                            <div>
                                <label class="block font-mono text-[11px] font-bold text-slate-600 uppercase tracking-wider mb-1.5">Judul Foto / Bersama Siapa</label>
                                <input type="text" id="momentTitleInput" name="title" placeholder="Contoh: Foto Bareng Co-Founder Tokocrypto / Juara 2 Web3 UGM" required
                                       oninput="document.getElementById('liveMomentTitle').textContent = this.value || 'Judul Foto / Bersama Siapa'"
                                       class="studio-input w-full rounded-2xl px-4 py-3 font-bold text-slate-900">
                            </div>

                            <div>
                                <label class="block font-mono text-[11px] font-bold text-slate-600 uppercase tracking-wider mb-1.5">Nama Acara / Komunitas</label>
                                <input type="text" id="momentEventInput" name="event_name" placeholder="Contoh: Bulan Literasi Kripto 2026 / Circle Belajar Bareng" required
                                       oninput="document.getElementById('liveMomentEvent').textContent = this.value || 'Nama Acara / Komunitas'"
                                       class="studio-input w-full rounded-2xl px-4 py-3 text-slate-800">
                            </div>

                            <div class="relative" id="momentCatWrapper">
                                <div class="flex items-center justify-between mb-1.5">
                                    <label class="font-mono text-[11px] font-bold text-slate-600 uppercase tracking-wider">Kategori (Pilih atau Ketik Manual)</label>
                                    <span class="font-mono text-[10px] text-blue-600 font-semibold">Custom / Preset</span>
                                </div>
                                <div class="relative">
                                    <input type="text" id="momentCatInput" name="category" value="Web3 & Crypto" required autocomplete="off"
                                           placeholder="Pilih atau ketik kategori sendiri..."
                                           onfocus="openCustomDropdown('momentCatMenu')"
                                           oninput="document.getElementById('liveMomentCatBadge').textContent = this.value || 'Moment'"
                                           class="studio-input w-full rounded-2xl px-4 py-3 pr-11 text-xs font-bold text-slate-900">
                                    <button type="button" onclick="toggleCustomDropdown('momentCatMenu')" class="absolute right-3 top-1/2 -translate-y-1/2 w-7 h-7 rounded-xl bg-blue-50 hover:bg-blue-100 text-blue-600 flex items-center justify-center transition">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                                    </button>
                                </div>

                                <div id="momentCatMenu" class="hidden custom-dropdown-menu absolute left-0 right-0 bottom-full mb-2 rounded-2xl p-2 z-50 space-y-1">
                                    <div class="px-3 py-1 font-mono text-[10px] text-slate-400 uppercase tracking-wider">Pilih Preset atau Langsung Ketik di Bawah</div>
                                    <button type="button" onclick="selectHybridCategory('momentCatInput', 'liveMomentCatBadge', 'Web3 & Crypto', 'momentCatMenu')" class="w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl hover:bg-blue-50 text-left text-xs font-bold text-slate-800 transition">
                                        <span class="flex items-center gap-2"><span class="w-2 h-2 rounded-full bg-blue-600"></span>Web3 & Crypto</span>
                                        <span class="font-mono text-[10px] text-blue-600">POPULER</span>
                                    </button>
                                    <button type="button" onclick="selectHybridCategory('momentCatInput', 'liveMomentCatBadge', 'Circle Belajar Bareng', 'momentCatMenu')" class="w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl hover:bg-emerald-50 text-left text-xs font-bold text-slate-800 transition">
                                        <span class="flex items-center gap-2"><span class="w-2 h-2 rounded-full bg-emerald-500"></span>Circle Belajar Bareng</span>
                                        <span class="font-mono text-[10px] text-emerald-600">CBB</span>
                                    </button>
                                    <button type="button" onclick="selectHybridCategory('momentCatInput', 'liveMomentCatBadge', 'Networking & Figures', 'momentCatMenu')" class="w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl hover:bg-cyan-50 text-left text-xs font-bold text-slate-800 transition">
                                        <span class="flex items-center gap-2"><span class="w-2 h-2 rounded-full bg-cyan-500"></span>Networking & Figures</span>
                                        <span class="font-mono text-[10px] text-cyan-600">VIP</span>
                                    </button>
                                    <button type="button" onclick="selectHybridCategory('momentCatInput', 'liveMomentCatBadge', 'Campus & Leadership', 'momentCatMenu')" class="w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl hover:bg-indigo-50 text-left text-xs font-bold text-slate-800 transition">
                                        <span class="flex items-center gap-2"><span class="w-2 h-2 rounded-full bg-indigo-500"></span>Campus & Leadership</span>
                                        <span class="font-mono text-[10px] text-indigo-600">UMS</span>
                                    </button>
                                </div>
                            </div>

                            <div class="grid sm:grid-cols-2 gap-3">
                                <div>
                                    <label class="block font-mono text-[11px] font-bold text-slate-600 uppercase tracking-wider mb-1.5">Lokasi</label>
                                    <input type="text" name="location" placeholder="Surakarta / Yogyakarta"
                                           oninput="document.getElementById('liveMomentLoc').textContent = this.value || 'Surakarta'"
                                           class="studio-input w-full rounded-2xl px-4 py-3 text-xs font-medium">
                                </div>
                                <div>
                                    <label class="block font-mono text-[11px] font-bold text-slate-600 uppercase tracking-wider mb-1.5">Tahun / Tanggal</label>
                                    <input type="text" name="event_date" placeholder="Desember 2026"
                                           oninput="document.getElementById('liveMomentDate').textContent = this.value || '2026'"
                                           class="studio-input w-full rounded-2xl px-4 py-3 text-xs font-medium">
                                </div>
                            </div>

                            <div class="pt-3 flex items-center justify-between gap-2.5 border-t border-slate-100">
                                <a href="{{ route('portfolio.index') }}" class="px-5 py-2.5 rounded-full text-xs font-semibold text-slate-600 bg-slate-100 hover:bg-slate-200 transition">Batal</a>
                                <button type="submit" class="inline-flex items-center gap-2 px-7 py-3 rounded-full text-xs font-extrabold text-white bg-gradient-to-r from-blue-600 to-cyan-500 hover:opacity-95 hover:-translate-y-0.5 shadow-lg shadow-blue-500/25 transition-all">
                                    <span>Publish Foto Momen</span>
                                    <span>&rarr;</span>
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- =====================================================
                         PANEL 3: TAMBAH SERTIFIKAT (HYBRID MANUAL CATEGORY)
                         ===================================================== -->
                    <div id="panel-cert" class="studio-panel hidden panel-animate glass-card holo-ring rounded-[2rem]">
                        <div class="bg-gradient-to-r from-emerald-600 via-teal-500 to-cyan-500 px-6 py-5 rounded-t-[2rem] text-white flex items-center justify-between">
                            <div>
                                <span class="font-mono text-[10px] text-emerald-100 uppercase tracking-widest block">MODULE 03 // CREDENTIALS</span>
                                <h2 class="font-extrabold text-lg leading-tight mt-0.5">Arsipkan Sertifikat / Penghargaan</h2>
                            </div>
                            <span class="px-3 py-1 rounded-full bg-white/20 backdrop-blur font-mono text-[10px] font-bold">#{{ str_pad($certificates->count() + 1, 2, '0', STR_PAD_LEFT) }}</span>
                        </div>

                        <form id="form-cert" action="{{ route('certificates.store') }}" method="POST" enctype="multipart/form-data" class="p-6 sm:p-7 space-y-4 text-sm">
                            @csrf

                            <label id="certDropzone"
                                   ondragover="handleDragOver(event, 'certDropzone')"
                                   ondragleave="handleDragLeave('certDropzone')"
                                   ondrop="handleDrop(event, 'certInput', 'certDropzone')"
                                   class="block rounded-2xl border-2 border-dashed border-emerald-200 hover:border-emerald-500 bg-emerald-50/40 p-4 text-center cursor-pointer transition-all group">
                                <img id="certPreviewImg" src="" alt="Preview Sertifikat" class="hidden max-h-44 mx-auto rounded-xl mb-3 shadow-md object-contain">
                                <div id="certPlaceholder" class="py-2 space-y-1">
                                    <p class="font-bold text-xs text-slate-800">Drag & Drop atau klik untuk Upload Scan Sertifikat (Opsional)</p>
                                    <p class="font-mono text-[10px] text-slate-500">JPG, PNG, WEBP • Bisa dikosongkan jika hanya input data kredensial</p>
                                </div>
                                <span id="chosenCertName" class="inline-block font-mono text-[11px] text-emerald-700 font-bold"></span>
                                <input id="certInput" type="file" name="image" accept="image/*" class="hidden"
                                       onchange="previewCert(this)">
                            </label>

                            <div>
                                <label class="block font-mono text-[11px] font-bold text-slate-600 uppercase tracking-wider mb-1.5">Judul Sertifikat / Kompetisi</label>
                                <input type="text" name="title" placeholder="Contoh: Juara 1 Web3 Hackathon / Sertifikat Kelulusan Blockchain" required
                                       oninput="document.getElementById('liveCertTitle').textContent = this.value || 'Judul Sertifikat / Kompetisi'"
                                       class="studio-input w-full rounded-2xl px-4 py-3 font-bold text-slate-900">
                            </div>

                            <div class="grid sm:grid-cols-2 gap-3">
                                <div>
                                    <label class="block font-mono text-[11px] font-bold text-slate-600 uppercase tracking-wider mb-1.5">Predikat / Peran</label>
                                    <input type="text" name="role_badge" placeholder="Juara 2 / Speaker / Peserta" required
                                           oninput="document.getElementById('liveCertRole').textContent = this.value || 'Predikat / Peran'"
                                           class="studio-input w-full rounded-2xl px-4 py-3 text-xs font-bold">
                                </div>

                                <div class="relative" id="certCatWrapper">
                                    <label class="block font-mono text-[11px] font-bold text-slate-600 uppercase tracking-wider mb-1.5">Kategori (Pilih / Ketik Manual)</label>
                                    <div class="relative">
                                        <input type="text" id="certCatInput" name="category" value="Web3 & Crypto" required autocomplete="off"
                                               placeholder="Pilih atau ketik manual..."
                                               onfocus="openCustomDropdown('certCatMenu')"
                                               oninput="document.getElementById('liveCertCatBadge').textContent = this.value || 'Credential'"
                                               class="studio-input w-full rounded-2xl px-4 py-3 pr-10 text-xs font-bold text-slate-900">
                                        <button type="button" onclick="toggleCustomDropdown('certCatMenu')" class="absolute right-2.5 top-1/2 -translate-y-1/2 w-7 h-7 rounded-xl bg-emerald-50 hover:bg-emerald-100 text-emerald-700 flex items-center justify-center transition">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                                        </button>
                                    </div>

                                    <div id="certCatMenu" class="hidden custom-dropdown-menu absolute left-0 right-0 bottom-full mb-2 rounded-2xl p-2 z-50 space-y-1">
                                        <button type="button" onclick="selectHybridCategory('certCatInput', 'liveCertCatBadge', 'Web3 & Crypto', 'certCatMenu')" class="w-full flex items-center gap-2 px-3 py-2 rounded-xl hover:bg-blue-50 text-left text-xs font-bold text-slate-800 transition">
                                            <span class="w-2 h-2 rounded-full bg-blue-600"></span>Web3 & Crypto
                                        </button>
                                        <button type="button" onclick="selectHybridCategory('certCatInput', 'liveCertCatBadge', 'Business & Personal Dev', 'certCatMenu')" class="w-full flex items-center gap-2 px-3 py-2 rounded-xl hover:bg-emerald-50 text-left text-xs font-bold text-slate-800 transition">
                                            <span class="w-2 h-2 rounded-full bg-emerald-500"></span>Business & Personal Dev
                                        </button>
                                        <button type="button" onclick="selectHybridCategory('certCatInput', 'liveCertCatBadge', 'Leadership & Diklat', 'certCatMenu')" class="w-full flex items-center gap-2 px-3 py-2 rounded-xl hover:bg-cyan-50 text-left text-xs font-bold text-slate-800 transition">
                                            <span class="w-2 h-2 rounded-full bg-cyan-500"></span>Leadership & Diklat
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <div class="grid sm:grid-cols-2 gap-3">
                                <div>
                                    <label class="block font-mono text-[11px] font-bold text-slate-600 uppercase tracking-wider mb-1.5">Penyelenggara</label>
                                    <input type="text" name="organizer" placeholder="Binance Academy / UMS / Coinvestasi" required
                                           oninput="document.getElementById('liveCertOrg').textContent = this.value || 'Penyelenggara Event'"
                                           class="studio-input w-full rounded-2xl px-4 py-3 text-xs font-medium">
                                </div>
                                <div>
                                    <label class="block font-mono text-[11px] font-bold text-slate-600 uppercase tracking-wider mb-1.5">Tanggal / Tahun</label>
                                    <input type="text" name="date_label" placeholder="Desember 2026" required
                                           oninput="document.getElementById('liveCertDate').textContent = this.value || '2026'"
                                           class="studio-input w-full rounded-2xl px-4 py-3 text-xs font-medium">
                                </div>
                            </div>

                            <div class="grid sm:grid-cols-3 gap-3">
                                <div>
                                    <label class="block font-mono text-[11px] font-bold text-slate-600 uppercase tracking-wider mb-1.5">Lokasi</label>
                                    <input type="text" name="location" placeholder="Surakarta / Online"
                                           class="studio-input w-full rounded-2xl px-3.5 py-2.5 text-xs">
                                </div>
                                <div>
                                    <label class="block font-mono text-[11px] font-bold text-slate-600 uppercase tracking-wider mb-1.5">No. Kredensial</label>
                                    <input type="text" name="credential_number" placeholder="Opsional"
                                           class="studio-input w-full rounded-2xl px-3.5 py-2.5 text-xs">
                                </div>
                                <div>
                                    <label class="block font-mono text-[11px] font-bold text-slate-600 uppercase tracking-wider mb-1.5">Penandatangan</label>
                                    <input type="text" name="signatories" placeholder="Opsional"
                                           class="studio-input w-full rounded-2xl px-3.5 py-2.5 text-xs">
                                </div>
                            </div>

                            <div>
                                <label class="block font-mono text-[11px] font-bold text-slate-600 uppercase tracking-wider mb-1.5">Deskripsi & Capaian</label>
                                <textarea name="description" rows="3" placeholder="Tuliskan ringkasan materi, pencapaian, atau peran dalam kegiatan ini..." required
                                          oninput="document.getElementById('liveCertDesc').textContent = this.value || 'Ringkasan materi, pencapaian, atau peran dalam kegiatan akan tampil di sini...'"
                                          class="studio-input w-full rounded-2xl px-4 py-3 text-xs text-slate-700 leading-relaxed"></textarea>
                            </div>

                            <div class="pt-3 flex items-center justify-between gap-2.5 border-t border-slate-100">
                                <a href="{{ route('portfolio.index') }}" class="px-5 py-2.5 rounded-full text-xs font-semibold text-slate-600 bg-slate-100 hover:bg-slate-200 transition">Batal</a>
                                <button type="submit" class="inline-flex items-center gap-2 px-7 py-3 rounded-full text-xs font-extrabold text-white bg-gradient-to-r from-emerald-600 to-teal-500 hover:opacity-95 hover:-translate-y-0.5 shadow-lg shadow-emerald-500/25 transition-all">
                                    <span>Simpan Sertifikat Baru</span>
                                    <span>&rarr;</span>
                                </button>
                            </div>
                        </form>
                    </div>

                </div>
            </div>
        </div>
    </main>

    <!-- FOOTER -->
    <footer class="py-6 text-center font-mono text-[11px] text-slate-400">
        OWNER VAULT STUDIO • {{ strtoupper($profile->display_name) }} • CRAFTED BY R DEPT.
    </footer>

    <script>
        const ADMIN_PASSCODE = 'ardhy2026';
        let activeTab = 'profile';

        // Liquid Glass Navbar Specular Highlight & Scroll Morph
        const mainNavbar = document.getElementById('mainNavbar');
        const floatingHeader = document.getElementById('floatingHeader');

        if (mainNavbar) {
            mainNavbar.addEventListener('mousemove', (e) => {
                const rect = mainNavbar.getBoundingClientRect();
                mainNavbar.style.setProperty('--nav-x', `${e.clientX - rect.left}px`);
                mainNavbar.style.setProperty('--nav-y', `${e.clientY - rect.top}px`);
            });
        }

        window.addEventListener('scroll', () => {
            if (window.scrollY > 24) {
                mainNavbar.classList.add('scrolled');
                floatingHeader.classList.remove('top-4');
                floatingHeader.classList.add('top-3');
            } else {
                mainNavbar.classList.remove('scrolled');
                floatingHeader.classList.remove('top-3');
                floatingHeader.classList.add('top-4');
            }
        }, { passive: true });

        function applyUnlockState() {
            document.getElementById('lockedGate').classList.add('hidden');
            document.getElementById('unlockedEditor').classList.remove('hidden');

            const badge = document.getElementById('vaultBadge');
            badge.textContent = '● Vault Unlocked';
            badge.className = 'px-3 py-1 rounded-full bg-emerald-50/90 border border-emerald-200 text-emerald-700 font-mono text-[10px] font-bold uppercase tracking-wider';

            document.getElementById('lockBtn').classList.remove('hidden');
        }

        function unlockVault(e) {
            e.preventDefault();
            const input = document.getElementById('vaultPassInput');
            const err = document.getElementById('passErrorMsg');
            const gate = document.getElementById('lockedGate');

            if (input.value === ADMIN_PASSCODE) {
                sessionStorage.setItem('ardhy_vault_unlocked', 'true');
                applyUnlockState();
            } else {
                err.classList.remove('hidden');
                gate.classList.remove('animate-shake');
                void gate.offsetWidth;
                gate.classList.add('animate-shake');
                input.select();
            }
        }

        function lockVault() {
            sessionStorage.removeItem('ardhy_vault_unlocked');
            window.location.href = "{{ route('portfolio.index') }}";
        }

        function togglePassVisibility() {
            const input = document.getElementById('vaultPassInput');
            input.type = input.type === 'password' ? 'text' : 'password';
        }

        function openCustomDropdown(menuId) {
            document.querySelectorAll('.custom-dropdown-menu').forEach(m => m.classList.add('hidden'));
            document.getElementById(menuId).classList.remove('hidden');
        }
        function toggleCustomDropdown(menuId) {
            const menu = document.getElementById(menuId);
            const isHidden = menu.classList.contains('hidden');
            document.querySelectorAll('.custom-dropdown-menu').forEach(m => m.classList.add('hidden'));
            if (isHidden) menu.classList.remove('hidden');
        }
        function selectHybridCategory(inputId, badgeId, value, menuId) {
            const input = document.getElementById(inputId);
            input.value = value;
            document.getElementById(badgeId).textContent = value;
            document.getElementById(menuId).classList.add('hidden');
            input.focus();
        }
        document.addEventListener('click', (e) => {
            if (!e.target.closest('#momentCatWrapper') && !e.target.closest('#certCatWrapper')) {
                document.querySelectorAll('.custom-dropdown-menu').forEach(m => m.classList.add('hidden'));
            }
        });

        function switchStudioTab(tabName, btn) {
            activeTab = tabName;
            document.querySelectorAll('.studio-tab').forEach(t => {
                t.classList.remove('bg-gradient-to-r', 'from-blue-600', 'to-cyan-500', 'text-white', 'shadow-sm');
                t.classList.add('text-slate-600');
            });
            btn.classList.remove('text-slate-600');
            btn.classList.add('bg-gradient-to-r', 'from-blue-600', 'to-cyan-500', 'text-white', 'shadow-sm');

            document.querySelectorAll('.studio-panel').forEach(p => p.classList.add('hidden'));
            document.getElementById('panel-' + tabName).classList.remove('hidden');

            document.querySelectorAll('.preview-stage').forEach(s => s.classList.add('hidden'));
            document.getElementById('preview-' + tabName).classList.remove('hidden');

            sessionStorage.setItem('ardhy_studio_tab', tabName);
        }

        function previewHero(input) {
            if (input.files && input.files[0]) {
                document.getElementById('chosenHeroName').textContent = '✓ ' + input.files[0].name;
                const reader = new FileReader();
                reader.onload = (e) => {
                    document.getElementById('editPhotoThumb').src = e.target.result;
                    document.getElementById('liveCardPhoto').src = e.target.result;
                };
                reader.readAsDataURL(input.files[0]);
            }
        }

        function previewMoment(input) {
            if (input.files && input.files[0]) {
                document.getElementById('chosenMomentName').textContent = '✓ ' + input.files[0].name;
                const reader = new FileReader();
                reader.onload = (e) => {
                    const img = document.getElementById('momentPreviewImg');
                    img.src = e.target.result;
                    img.classList.remove('hidden');
                    document.getElementById('momentPlaceholder').classList.add('hidden');

                    const cardImg = document.getElementById('liveMomentCardImg');
                    cardImg.src = e.target.result;
                    cardImg.classList.remove('hidden');
                    document.getElementById('liveMomentCardEmpty').classList.add('hidden');
                };
                reader.readAsDataURL(input.files[0]);
            }
        }

        function previewCert(input) {
            if (input.files && input.files[0]) {
                document.getElementById('chosenCertName').textContent = '✓ ' + input.files[0].name;
                const reader = new FileReader();
                reader.onload = (e) => {
                    const img = document.getElementById('certPreviewImg');
                    img.src = e.target.result;
                    img.classList.remove('hidden');
                    document.getElementById('certPlaceholder').classList.add('hidden');

                    document.getElementById('liveCertCardImg').src = e.target.result;
                    document.getElementById('liveCertImgWrap').classList.remove('hidden');
                    document.getElementById('liveCertNoImgBanner').classList.add('hidden');
                };
                reader.readAsDataURL(input.files[0]);
            }
        }

        function handleDragOver(e, zoneId) {
            e.preventDefault();
            document.getElementById(zoneId).classList.add('dropzone-active');
        }
        function handleDragLeave(zoneId) {
            document.getElementById(zoneId).classList.remove('dropzone-active');
        }
        function handleDrop(e, inputId, zoneId) {
            e.preventDefault();
            document.getElementById(zoneId).classList.remove('dropzone-active');
            const input = document.getElementById(inputId);
            if (e.dataTransfer.files && e.dataTransfer.files.length > 0) {
                input.files = e.dataTransfer.files;
                input.dispatchEvent(new Event('change'));
            }
        }

        function fillMomentPreset(title, eventName) {
            document.getElementById('momentTitleInput').value = title;
            document.getElementById('momentEventInput').value = eventName;
            document.getElementById('liveMomentTitle').textContent = title;
            document.getElementById('liveMomentEvent').textContent = eventName;
            document.getElementById('momentTitleInput').focus();
        }

        window.addEventListener('keydown', (e) => {
            if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 's') {
                if (sessionStorage.getItem('ardhy_vault_unlocked') === 'true') {
                    e.preventDefault();
                    const activeForm = document.getElementById('form-' + activeTab);
                    if (activeForm) activeForm.requestSubmit();
                }
            }
        });

        const vipCard = document.getElementById('vipCard');
        const vipShine = document.getElementById('vipShine');
        if (vipCard) {
            vipCard.addEventListener('mousemove', (e) => {
                const rect = vipCard.getBoundingClientRect();
                const x = e.clientX - rect.left;
                const y = e.clientY - rect.top;
                const rotateX = ((y - rect.height / 2) / (rect.height / 2)) * -6;
                const rotateY = ((x - rect.width / 2) / (rect.width / 2)) * 6;
                vipCard.style.transform = `rotateX(${rotateX}deg) rotateY(${rotateY}deg)`;
                vipShine.style.setProperty('--mx', `${(x / rect.width) * 100}%`);
                vipShine.style.setProperty('--my', `${(y / rect.height) * 100}%`);
            });
            vipCard.addEventListener('mouseleave', () => {
                vipCard.style.transform = 'rotateX(0deg) rotateY(0deg)';
            });
        }

        window.addEventListener('DOMContentLoaded', () => {
            if (sessionStorage.getItem('ardhy_vault_unlocked') === 'true') {
                applyUnlockState();
                const savedTab = sessionStorage.getItem('ardhy_studio_tab');
                if (savedTab) {
                    const targetBtn = document.querySelector(`[onclick="switchStudioTab('${savedTab}', this)"]`);
                    if (targetBtn) switchStudioTab(savedTab, targetBtn);
                }
            } else {
                document.getElementById('vaultPassInput').focus();
            }
        });
    </script>
</body>
</html>