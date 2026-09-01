<!DOCTYPE html>
<html lang="id" prefix="og: https://ogp.me/ns#">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    {{-- ===== Primary SEO ===== --}}
    <title>{{ $settings['seo_title'] ?? 'Precious Drone — Jasa Drone Profesional Indonesia | Foto & Video Udara' }}</title>
    <meta name="description" content="{{ $settings['seo_description'] ?? 'Precious Drone adalah jasa drone profesional di Indonesia. Layanan aerial photography, videography, pemetaan, inspeksi infrastruktur, wedding drone, dan sewa drone + pilot bersertifikat.' }}">
    <meta name="keywords" content="{{ $settings['seo_keywords'] ?? 'jasa drone Indonesia, sewa drone Jakarta, drone photography, aerial videography, pemetaan drone, drone wedding, pilot drone bersertifikat' }}">
    <meta name="robots" content="index, follow, max-snippet:-1, max-image-preview:large">
    <meta name="author" content="Precious Drone">
    <link rel="canonical" href="{{ url('/') }}">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url('/') }}">
    <meta property="og:site_name" content="Precious Drone">
    <meta property="og:locale" content="id_ID">
    <meta property="og:title" content="{{ $settings['seo_title'] ?? 'Precious Drone — Jasa Drone Profesional Indonesia' }}">
    <meta property="og:description" content="{{ $settings['seo_description'] ?? 'Layanan aerial photography, videography, pemetaan, dan sewa drone bersertifikat di Indonesia.' }}">
    <meta property="og:image" content="{{ $settings['seo_og_image'] ?? url('/og-image.jpg') }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="theme-color" content="#ffffff">
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "LocalBusiness",
        "name": "Precious Drone",
        "description": "{{ $settings['seo_description'] ?? 'Jasa drone profesional di Indonesia.' }}",
        "url": "{{ url('/') }}",
        "telephone": "{{ $settings['contact_phone'] ?? '' }}",
        "email": "{{ $settings['contact_email'] ?? '' }}",
        "address": {"@type":"PostalAddress","addressLocality":"Jakarta","addressRegion":"DKI Jakarta","addressCountry":"ID"},
        "priceRange": "Rp 500.000 – Rp 5.000.000"
    }
    </script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&family=Instrument+Serif:ital@0;1&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    {{-- Tailwind via Vite (production) + CDN fallback for zero-build preview --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        if (window.tailwind) tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Instrument Sans','Inter','system-ui','sans-serif'],
                        display: ['Space Grotesk','Instrument Sans','sans-serif'],
                        serif: ['Instrument Serif','serif'],
                        mono: ['JetBrains Mono','monospace']
                    },
                    colors: {
                        ink: '#0a1628',
                        muted: '#64748b',
                        line: '#e2e8f0',
                        paper: '#ffffff',
                        skybrand: '#0ea5e9',
                        brand: '#0284c7'
                    }
                }
            }
        }
    </script>
    <style>
        *,*::before,*::after{box-sizing:border-box}
        html.lenis,html.lenis body{height:auto}
        .lenis.lenis-smooth{scroll-behavior:auto !important}
        .lenis.lenis-smooth [data-lenis-prevent]{overscroll-behavior:contain}
        .lenis.lenis-stopped{overflow:hidden}
        html{scroll-behavior:auto}
        body{font-family:'Instrument Sans',Inter,system-ui,sans-serif;background:#fff;color:#0a1628;overflow-x:hidden;-webkit-font-smoothing:antialiased}
        ::selection{background:#0ea5e9;color:#fff}
        /* scroll progress */
        #progress{position:fixed;top:0;left:0;height:2px;background:#0ea5e9;z-index:9999;width:0%;transform-origin:left;transition:width .1s linear}
        /* preloader */
        #preloader{position:fixed;inset:0;background:#fff;z-index:10000;display:flex;flex-direction:column;align-items:center;justify-content:center;transition:opacity .7s ease, visibility .7s}
        #preloader.hide{opacity:0;visibility:hidden;pointer-events:none}
        .loader-line{width:220px;height:1px;background:#e2e8f0;position:relative;overflow:hidden;margin-top:18px}
        .loader-bar{position:absolute;inset:0;left:-100%;background:#0a1628;animation:loader 1.1s cubic-bezier(.76,0,.24,1) infinite}
        @keyframes loader{0%{left:-100%}50%{left:0}100%{left:100%}}
        /* navbar */
        .nav-blur{backdrop-filter:saturate(1.2) blur(14px);background:rgba(255,255,255,.82);border-bottom:1px solid rgba(226,232,240,.9)}
        .nav-top{background:transparent;border-color:transparent;backdrop-filter:none}
        /* hero video */
        .hero-video-wrap{position:absolute;inset:0;overflow:hidden}
        .hero-video{width:100%;height:115%;object-fit:cover;object-position:center;will-change:transform;transform:translateY(-6%) scale(1.08)}
        .hero-scrim{position:absolute;inset:0;background:
            radial-gradient(1200px 700px at 75% 20%, rgba(255,255,255,.08), transparent 60%),
            linear-gradient(180deg, rgba(10,22,40,.55) 0%, rgba(10,22,40,.28) 38%, rgba(10,22,40,.82) 100%),
            linear-gradient(90deg, rgba(10,22,40,.42) 0%, transparent 55%)}
        .hero-grain{position:absolute;inset:0;opacity:.07;mix-blend-mode:soft-light;pointer-events:none;background-image:url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noiseFilter'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noiseFilter)'/%3E%3C/svg%3E")}
        /* magnetic */
        .magnetic{position:relative;transition:transform .2s cubic-bezier(.23,1,.32,1)}
        /* marquee */
        .marquee{overflow:hidden;white-space:nowrap;border-top:1px solid #e2e8f0;border-bottom:1px solid #e2e8f0;background:#f8fafc}
        .marquee-track{display:inline-flex;align-items:center;animation:marquee 28s linear infinite;will-change:transform}
        .marquee:hover .marquee-track{animation-play-state:paused}
        @keyframes marquee{0%{transform:translateX(0)}100%{transform:translateX(-50%)}}
        /* reveal helpers */
        .reveal{opacity:0;transform:translateY(28px)}
        .reveal-line{overflow:hidden}
        .reveal-line > *{transform:translateY(110%)}
        .clip-reveal{clip-path:inset(0 100% 0 0)}
        /* bento hover */
        .bento-card{transition:transform .45s cubic-bezier(.16,1,.3,1), box-shadow .45s, border-color .3s}
        .bento-card:hover{transform:translateY(-6px);box-shadow:0 20px 40px -18px rgba(10,22,40,.18), 0 8px 20px -12px rgba(10,22,40,.12);border-color:#0ea5e9 !important}
        /* portfolio */
        .p-card{overflow:hidden;background:#fff;border:1px solid #e2e8f0;border-radius:18px}
        .p-thumb{position:relative;overflow:hidden;background:#f1f5f9}
        .p-thumb img,.p-thumb video{transition:transform .7s cubic-bezier(.16,1,.3,1), filter .4s;will-change:transform}
        .p-card:hover .p-thumb img{transform:scale(1.06)}
        .p-overlay{position:absolute;inset:0;background:linear-gradient(180deg, transparent 35%, rgba(10,22,40,.72) 100%);opacity:0;transition:opacity .35s}
        .p-card:hover .p-overlay{opacity:1}
        /* parallax helpers */
        [data-speed]{will-change:transform}
        /* wa */
        .wa-float{position:fixed;bottom:22px;right:22px;z-index:999;display:flex;flex-direction:column;align-items:flex-end;gap:.6rem}
        .wa-bubble{background:#fff;border:1px solid #e2e8f0;border-radius:14px;padding:.75rem 1rem;box-shadow:0 12px 32px rgba(10,22,40,.14);font-size:.82rem;font-weight:600;color:#0a1628;opacity:0;transform:translateY(6px) scale(.97);transition:.25s;pointer-events:none;max-width:220px}
        .wa-float:hover .wa-bubble,.wa-float.show .wa-bubble{opacity:1;transform:translateY(0) scale(1);pointer-events:auto}
        .wa-btn{width:56px;height:56px;background:#0a1628;border-radius:50%;display:grid;place-items:center;color:#fff;font-size:1.45rem;box-shadow:0 10px 24px rgba(10,22,40,.22);transition:transform .2s, background .2s;position:relative;text-decoration:none}
        .wa-btn:hover{transform:scale(1.06);background:#0f2a4a}
        .wa-btn::before{content:'';position:absolute;inset:0;border-radius:50%;background:rgba(14,165,233,.18);animation:waPulse 2s ease-out infinite}
        @keyframes waPulse{0%{transform:scale(1);opacity:.8}100%{transform:scale(1.7);opacity:0}}
        /* custom scrollbar hide */
        .no-scrollbar::-webkit-scrollbar{display:none}
        .no-scrollbar{scrollbar-width:none}
        /* underline anim */
        .hover-underline{position:relative}
        .hover-underline::after{content:'';position:absolute;left:0;bottom:-2px;width:0;height:1px;background:currentColor;transition:width .35s cubic-bezier(.16,1,.3,1)}
        .hover-underline:hover::after{width:100%}
        /* hero big word */
        .hero-kicker{letter-spacing:.18em}
        /* glass */
        .glass{backdrop-filter:blur(12px) saturate(1.2);background:rgba(255,255,255,.84);border:1px solid rgba(226,232,240,.9)}
        .glass-dark{backdrop-filter:blur(12px) saturate(1.1);background:rgba(10,22,40,.55);border:1px solid rgba(255,255,255,.14)}
        /* form focus */
        .field{transition:border-color .2s, box-shadow .2s, background .2s}
        .field:focus{border-color:#0ea5e9;box-shadow:0 0 0 4px rgba(14,165,233,.12);outline:none;background:#fff}
        /* cursor dot for desktop - optional subtle */
        #cursor{position:fixed;top:0;left:0;width:8px;height:8px;background:#0a1628;border-radius:50%;pointer-events:none;z-index:9998;mix-blend-mode:normal;opacity:0;transform:translate(-50%,-50%);transition:opacity .25s, transform .15s, width .2s, height .2s, background .2s}
        #cursor-ring{position:fixed;top:0;left:0;width:36px;height:36px;border:1px solid rgba(10,22,40,.18);border-radius:50%;pointer-events:none;z-index:9997;opacity:0;transform:translate(-50%,-50%);transition:opacity .25s, transform .12s, width .2s, height .2s, border-color .2s, background .2s}
        @media (max-width:900px){#cursor,#cursor-ring{display:none}}
        /* responsive tweaks */
        @media (max-width:640px){
            .hero-video{height:120%}
            .marquee-track{animation-duration:18s}
        }
    </style>
    <script src="https://unpkg.com/lenis@1.1.18/dist/lenis.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>
    <script src="https://unpkg.com/split-type@0.3.4/umd/index.js"></script>
</head>
<body>
    <div id="progress"></div>
    <div id="cursor"></div><div id="cursor-ring"></div>

    <div id="preloader" aria-hidden="true">
        <div class="flex items-center gap-3">
            <div class="w-9 h-9 rounded-xl bg-[#0a1628] grid place-items-center text-white"><i class="fa-solid fa-paper-plane text-[14px]"></i></div>
            <span class="font-display font-semibold tracking-tight text-[18px]">Precious Drone</span>
            <span class="text-[11px] tracking-[.18em] font-mono text-slate-400 border border-slate-200 rounded-full px-2 py-0.5">EST 2019</span>
        </div>
        <div class="loader-line"><div class="loader-bar"></div></div>
        <div class="mt-3 text-[11px] tracking-[.22em] font-mono text-slate-400">LOADING — CRAFTING AERIAL STORIES</div>
    </div>

    <!-- NAVBAR -->
    <nav id="navbar" class="fixed top-0 inset-x-0 z-40 nav-top transition-all duration-500">
        <div class="max-w-[1280px] mx-auto px-6 md:px-8 h-[72px] flex items-center justify-between">
            <a href="#beranda" class="flex items-center gap-3 group">
                <span class="w-9 h-9 rounded-xl bg-white grid place-items-center shadow-sm border border-slate-200 group-[.scrolled]:bg-[#0a1628] group-[.scrolled]:border-[#0a1628] transition-colors overflow-hidden">
                    <img src="{{ url('/logo.png') }}" alt="Precious Drone" class="w-7 h-7 object-contain" onerror="this.style.display='none'; this.nextElementSibling.style.display='grid'">
                    <span style="display:none" class="w-7 h-7 place-items-center text-[12px]"><i class="fa-solid fa-paper-plane"></i></span>
                </span>
                <span class="font-display font-semibold text-[17px] tracking-tight text-white group-[.scrolled]:text-[#0a1628] transition-colors">{{ $settings['brand_name'] ?? 'Precious Drone' }}</span>
                <span class="hidden sm:inline-flex text-[10px] tracking-[.14em] font-mono px-2 py-1 rounded-full border text-white/80 border-white/20 group-[.scrolled]:text-slate-500 group-[.scrolled]:border-slate-200 transition-colors">INDONESIA</span>
            </a>
            <div class="hidden lg:flex items-center gap-8">
                <a href="#lisensi" class="text-[13px] font-medium tracking-wide text-white/80 hover:text-white group-[.scrolled]:text-slate-500 group-[.scrolled]:hover:text-[#0a1628] transition-colors hover-underline">Lisensi</a>
                <a href="#layanan" class="text-[13px] font-medium tracking-wide text-white/80 hover:text-white group-[.scrolled]:text-slate-500 group-[.scrolled]:hover:text-[#0a1628] transition-colors hover-underline">Layanan</a>
                <a href="#portofolio" class="text-[13px] font-medium tracking-wide text-white/80 hover:text-white group-[.scrolled]:text-slate-500 group-[.scrolled]:hover:text-[#0a1628] transition-colors hover-underline">Portofolio</a>
                <a href="#tentang" class="text-[13px] font-medium tracking-wide text-white/80 hover:text-white group-[.scrolled]:text-slate-500 group-[.scrolled]:hover:text-[#0a1628] transition-colors hover-underline">Tentang</a>
            </div>
            <div class="flex items-center gap-3">
                <a href="#kontak" class="hidden md:inline-flex items-center gap-2 bg-white text-[#0a1628] group-[.scrolled]:bg-[#0a1628] group-[.scrolled]:text-white px-5 py-2.5 rounded-full text-[13px] font-semibold transition-all hover:scale-[1.02] shadow-sm">
                    <span>Hubungi Kami</span> <i class="fa-solid fa-arrow-right text-[11px] -rotate-45"></i>
                </a>
                <button id="menuBtn" class="lg:hidden w-10 h-10 rounded-full bg-white/10 group-[.scrolled]:bg-white border border-white/15 group-[.scrolled]:border-slate-200 grid place-items-center text-white group-[.scrolled]:text-[#0a1628] backdrop-blur">
                    <i class="fa-solid fa-bars text-[14px]"></i>
                </button>
            </div>
        </div>
        <div id="mobileMenu" class="lg:hidden hidden border-t border-slate-200 bg-white/95 backdrop-blur-xl">
            <div class="px-6 py-6 flex flex-col gap-1">
                <a href="#lisensi" class="py-3 text-[14px] font-medium border-b border-slate-100">Lisensi</a>
                <a href="#layanan" class="py-3 text-[14px] font-medium border-b border-slate-100">Layanan</a>
                <a href="#portofolio" class="py-3 text-[14px] font-medium border-b border-slate-100">Portofolio</a>
                <a href="#tentang" class="py-3 text-[14px] font-medium border-b border-slate-100">Tentang</a>
                <a href="#kontak" class="mt-3 inline-flex justify-center items-center gap-2 bg-[#0a1628] text-white px-5 py-3 rounded-full text-[14px] font-semibold">Hubungi Kami <i class="fa-solid fa-arrow-right text-xs -rotate-45"></i></a>
            </div>
        </div>
    </nav>

    <!-- HERO -->
    <section id="beranda" class="relative min-h-[100svh] flex items-stretch overflow-hidden bg-[#0a1628]">
        <div class="hero-video-wrap">
            @php
                $heroVideo = $settings['hero_video_url'] ?? '';
                // fallback to coverr/pexels drone footage
                $fallbackMp4 = 'https://videos.pexels.com/video-files/18069234/18069234-uhd_1440_1440_24fps.mp4';
                // alternative if blocked: https://cdn.coverr.co/videos/coverr-aerial-view-of-a-city-at-night-15842/1080p.mp4
            @endphp
            <video id="heroVideo" class="hero-video" autoplay muted loop playsinline preload="auto" poster="https://images.unsplash.com/photo-1473968512647-3e447244af8f?q=80&w=2070&auto=format&fit=crop">
                @if($heroVideo)
                <source src="{{ $heroVideo }}" type="video/mp4">
                @endif
                <source src="{{ $fallbackMp4 }}" type="video/mp4">
            </video>
            <div class="hero-scrim"></div>
            <div class="hero-grain"></div>
            <!-- parallax floating shapes -->
            <div data-speed="0.2" class="hidden md:block absolute left-[6%] top-[18%] w-[420px] h-[420px] rounded-full border border-white/10" style="transform:translateZ(0)"></div>
            <div data-speed="0.35" class="hidden md:block absolute right-[8%] top-[22%] w-[300px] h-[300px] rounded-full border border-white/10"></div>
            <div data-speed="0.15" class="hidden lg:block absolute left-1/2 top-[52%] -translate-x-1/2 w-[900px] h-[900px] rounded-full border border-white/[0.07]"></div>
        </div>

        <div class="relative z-10 w-full max-w-[1280px] mx-auto px-6 md:px-8 flex flex-col justify-center pt-[92px] pb-[120px] md:pb-[140px]">
            <div class="grid lg:grid-cols-[1.12fr_.88fr] gap-8 lg:gap-6 items-end">
                <div>
                    <div id="heroBadge" class="inline-flex items-center gap-2.5 glass-dark rounded-full pl-1 pr-3 py-1 text-white/90 text-[11px] font-mono tracking-[.14em] opacity-0">
                        <span class="w-7 h-7 rounded-full bg-white text-[#0a1628] grid place-items-center"><i class="fa-solid fa-tower-broadcast text-[11px]"></i></span>
                        <span class="hidden sm:inline">{{ $settings['hero_badge'] ?? 'KNPU CERTIFIED • READY TO FLY' }}</span>
                        <span class="sm:hidden">CERTIFIED • READY TO FLY</span>
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                    </div>
                    <h1 id="heroTitle" class="mt-6 font-display font-[600] tracking-[-0.04em] leading-[0.88] text-white">
                        <span class="block text-[12px] md:text-[13px] font-mono tracking-[.22em] text-white/70 mb-3 font-medium">PRECIOUS DRONE — JAKARTA / BALI / NATIONWIDE</span>
                        <span class="block text-[42px] sm:text-[54px] md:text-[64px] lg:text-[72px]">Abadikan</span>
                        <span class="block text-[42px] sm:text-[54px] md:text-[64px] lg:text-[72px] font-serif italic font-normal tracking-[-0.03em] text-white/90">momen <span class="font-display not-italic font-semibold text-white">dari langit</span></span>
                        <span class="block text-[42px] sm:text-[54px] md:text-[64px] lg:text-[72px]">terbaik<span class="text-[#7dd3fc]">.</span></span>
                    </h1>
                    <p id="heroDesc" class="mt-5 max-w-[560px] text-[15px] md:text-[17px] leading-[1.7] text-white/75 opacity-0">
                        {{ $settings['hero_desc'] ?? 'Studio aerial profesional untuk film, brand, properti, dan event. Pilot bersertifikat, armada cinema-grade, dan workflow post-production yang rapi — dari pre-flight hingga final deliver.' }}
                    </p>
                    <div id="heroActions" class="mt-8 flex flex-wrap items-center gap-3 opacity-0">
                        <a href="#kontak" class="magnetic inline-flex items-center gap-2 bg-white text-[#0a1628] px-6 md:px-7 py-[13px] rounded-full text-[14px] font-semibold shadow-[0_10px_30px_rgba(0,0,0,.18)] hover:shadow-[0_16px_40px_rgba(0,0,0,.22)] transition-shadow">
                            <i class="fa-solid fa-paper-plane text-[12px]"></i> {{ $settings['hero_cta_primary'] ?? 'Konsultasi Gratis' }}
                        </a>
                        <a href="#portofolio" class="magnetic inline-flex items-center gap-2 bg-white/10 backdrop-blur text-white border border-white/15 px-6 py-[13px] rounded-full text-[14px] font-semibold hover:bg-white hover:text-[#0a1628] transition-colors">
                            <span class="w-7 h-7 rounded-full bg-white text-[#0a1628] grid place-items-center"><i class="fa-solid fa-play text-[10px] ml-[1px]"></i></span>
                            {{ $settings['hero_cta_secondary'] ?? 'Lihat Showreel' }} <span class="opacity-60 text-xs">— 1:24</span>
                        </a>
                        <span class="hidden md:inline-flex items-center gap-2 text-white/60 text-xs font-mono tracking-wide ml-2"><span class="w-2 h-2 rounded-full bg-white/60"></span> 500+ FLIGHT HOURS</span>
                    </div>
                    <div id="heroClients" class="mt-8 flex items-center gap-4 opacity-0">
                        <div class="flex -space-x-2">
                            <img src="https://i.pravatar.cc/100?img=11" class="w-8 h-8 rounded-full border-2 border-white object-cover" alt="">
                            <img src="https://i.pravatar.cc/100?img=32" class="w-8 h-8 rounded-full border-2 border-white object-cover" alt="">
                            <img src="https://i.pravatar.cc/100?img=15" class="w-8 h-8 rounded-full border-2 border-white object-cover" alt="">
                            <span class="w-8 h-8 rounded-full bg-white border-2 border-white grid place-items-center text-[10px] font-bold text-[#0a1628]">+2k</span>
                        </div>
                        <div class="text-xs leading-tight">
                            <div class="flex items-center gap-1 text-amber-400 text-[11px]">★★★★★ <span class="text-white/70 font-mono">4.9/5</span></div>
                            <div class="text-white/70 -mt-0.5">Dipercaya 50+ brand & wedding organizer</div>
                        </div>
                    </div>
                </div>

                <div class="relative lg:pl-6">
                    <div id="heroCard" class="relative glass rounded-[22px] p-4 md:p-5 shadow-[0_20px_60px_rgba(10,22,40,.28)] opacity-0 overflow-hidden">
                        <div class="flex items-center justify-between mb-3">
                            <span class="text-[11px] font-mono tracking-[.14em] text-slate-500">LIVE TELEMETRY</span>
                            <span class="inline-flex items-center gap-1.5 text-[11px] font-mono bg-emerald-50 text-emerald-700 border border-emerald-200 px-2.5 py-1 rounded-full"><span class="w-1.5 h-1.5 bg-emerald-500 rounded-full animate-pulse"></span> REC • 4K 60FPS</span>
                        </div>
                        <div class="relative rounded-2xl overflow-hidden bg-slate-900 aspect-[16/10]">
                            <img src="https://images.unsplash.com/photo-1507582020474-9a35b7d455d9?q=80&w=1200&auto=format&fit=crop" alt="Aerial view" class="w-full h-full object-cover opacity-90">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent"></div>
                            <button id="heroMute" class="absolute top-3 right-3 w-8 h-8 rounded-full bg-white/90 backdrop-blur grid place-items-center text-[#0a1628] hover:bg-white transition"><i class="fa-solid fa-volume-xmark text-xs"></i></button>
                            <div class="absolute bottom-0 inset-x-0 p-3 flex items-end justify-between">
                                <div class="text-white">
                                    <div class="text-[11px] font-mono tracking-wide opacity-80">ALT 120M • SPD 18 KM/H</div>
                                    <div class="text-[13px] font-semibold leading-none mt-1">Bali Cliff — Golden Hour</div>
                                </div>
                                <span class="w-9 h-9 rounded-full bg-white grid place-items-center text-[#0a1628]"><i class="fa-solid fa-expand text-xs"></i></span>
                            </div>
                            <!-- crosshair -->
                            <div class="absolute inset-0 grid place-items-center pointer-events-none">
                                <div class="w-10 h-10 border border-white/40 rounded-full grid place-items-center">
                                    <div class="w-1 h-1 bg-white rounded-full"></div>
                                </div>
                            </div>
                        </div>
                        <div class="grid grid-cols-3 gap-3 mt-4">
                            <div class="rounded-xl bg-slate-50 border border-slate-200 p-3">
                                <div class="text-[10px] font-mono tracking-[.14em] text-slate-500">BATTERY</div>
                                <div class="text-[13px] font-semibold mt-1 flex items-center gap-1.5"><i class="fa-solid fa-battery-three-quarters text-emerald-500"></i> 87%</div>
                            </div>
                            <div class="rounded-xl bg-slate-50 border border-slate-200 p-3">
                                <div class="text-[10px] font-mono tracking-[.14em] text-slate-500">SIGNAL</div>
                                <div class="text-[13px] font-semibold mt-1">Strong • 5/5</div>
                            </div>
                            <div class="rounded-xl bg-slate-50 border border-slate-200 p-3">
                                <div class="text-[10px] font-mono tracking-[.14em] text-slate-500">WIND</div>
                                <div class="text-[13px] font-semibold mt-1">6 kt • SE</div>
                            </div>
                        </div>
                        <div class="mt-4 flex items-center gap-2 text-[11px] font-mono text-slate-500">
                            <span class="w-2 h-2 rounded-full bg-slate-900"></span> DJI Inspire 3 • Zenmuse X9
                            <span class="ml-auto inline-flex items-center gap-1.5"><span class="w-1.5 h-1.5 rounded-full bg-sky-500"></span> READY</span>
                        </div>
                    </div>
                    <!-- floating badges parallax -->
                    <div data-speed="0.08" class="hidden md:flex absolute -right-4 -top-6 rotate-2 bg-white border border-slate-200 rounded-2xl px-4 py-3 shadow-xl items-center gap-3">
                        <span class="w-9 h-9 rounded-xl bg-sky-50 border border-sky-100 grid place-items-center text-sky-600"><i class="fa-solid fa-award"></i></span>
                        <span><span class="block text-xs font-mono tracking-wide text-slate-500">KNPU LICENSED</span><span class="block text-[13px] font-semibold -mt-0.5">Certified Pilot</span></span>
                    </div>
                    <div data-speed="0.14" class="hidden md:flex absolute -left-6 -bottom-6 -rotate-1 bg-[#0a1628] text-white rounded-2xl px-4 py-3 shadow-xl items-center gap-3">
                        <span class="text-[18px] font-display font-bold leading-none">500+</span>
                        <span class="text-[11px] leading-tight opacity-80">Proyek<br>terselesaikan</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- hero bottom stats glass -->
        <div class="absolute bottom-0 inset-x-0 z-20">
            <div class="max-w-[1280px] mx-auto px-6 md:px-8 pb-6 md:pb-8">
                <div class="glass rounded-[18px] md:rounded-[22px] p-4 md:p-5 flex flex-col md:flex-row items-stretch md:items-center gap-4 md:gap-6 shadow-[0_20px_60px_rgba(10,22,40,.18)]">
                    <div class="flex-1 grid grid-cols-3 gap-4 md:gap-6">
                        <div class="flex items-center gap-3">
                            <span class="hidden sm:grid w-10 h-10 rounded-xl bg-slate-900 text-white place-items-center"><i class="fa-solid fa-film text-xs"></i></span>
                            <span><span class="block text-[20px] md:text-[22px] font-display font-semibold leading-none tracking-tight" data-count="500">0</span><span class="block text-[11px] font-mono tracking-wide text-slate-500">PROJECTS DONE</span></span>
                        </div>
                        <div class="flex items-center gap-3 border-l border-slate-200 pl-4 md:pl-6">
                            <span class="hidden sm:grid w-10 h-10 rounded-xl bg-sky-50 border border-sky-100 text-sky-600 place-items-center"><i class="fa-solid fa-star text-xs"></i></span>
                            <span><span class="block text-[20px] md:text-[22px] font-display font-semibold leading-none tracking-tight" data-count="50">0</span><span class="block text-[11px] font-mono tracking-wide text-slate-500">HAPPY CLIENTS</span></span>
                        </div>
                        <div class="flex items-center gap-3 border-l border-slate-200 pl-4 md:pl-6">
                            <span class="hidden sm:grid w-10 h-10 rounded-xl bg-amber-50 border border-amber-100 text-amber-600 place-items-center"><i class="fa-solid fa-clock text-xs"></i></span>
                            <span><span class="block text-[20px] md:text-[22px] font-display font-semibold leading-none tracking-tight" data-count="5">0</span><span class="block text-[11px] font-mono tracking-wide text-slate-500">YEARS FLYING</span></span>
                        </div>
                    </div>
                    <div class="hidden md:block h-10 w-px bg-slate-200"></div>
                    <div class="flex items-center gap-3 md:justify-end">
                        <span class="text-[11px] font-mono tracking-[.14em] text-slate-500">SCROLL TO EXPLORE</span>
                        <span class="w-9 h-9 rounded-full border border-slate-300 grid place-items-center text-slate-600 animate-bounce"><i class="fa-solid fa-arrow-down text-xs"></i></span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- MARQUEE -->
    <div class="marquee py-3.5">
        <div class="marquee-track text-[12px] font-mono tracking-[.18em] text-slate-500">
            <span class="inline-flex items-center gap-6 px-6"><i class="fa-solid fa-camera text-slate-400"></i> AERIAL PHOTOGRAPHY <span class="w-1 h-1 rounded-full bg-slate-300"></span> CINEMATIC VIDEO <span class="w-1 h-1 rounded-full bg-slate-300"></span> MAPPING & SURVEY <span class="w-1 h-1 rounded-full bg-slate-300"></span> INFRASTRUCTURE INSPECTION <span class="w-1 h-1 rounded-full bg-slate-300"></span> WEDDING & EVENT <span class="w-1 h-1 rounded-full bg-slate-300"></span> FPV RACING <span class="w-1 h-1 rounded-full bg-slate-300"></span></span>
            <span class="inline-flex items-center gap-6 px-6"><i class="fa-solid fa-camera text-slate-400"></i> AERIAL PHOTOGRAPHY <span class="w-1 h-1 rounded-full bg-slate-300"></span> CINEMATIC VIDEO <span class="w-1 h-1 rounded-full bg-slate-300"></span> MAPPING & SURVEY <span class="w-1 h-1 rounded-full bg-slate-300"></span> INFRASTRUCTURE INSPECTION <span class="w-1 h-1 rounded-full bg-slate-300"></span> WEDDING & EVENT <span class="w-1 h-1 rounded-full bg-slate-300"></span> FPV RACING <span class="w-1 h-1 rounded-full bg-slate-300"></span></span>
            <span class="inline-flex items-center gap-6 px-6"><i class="fa-solid fa-camera text-slate-400"></i> AERIAL PHOTOGRAPHY <span class="w-1 h-1 rounded-full bg-slate-300"></span> CINEMATIC VIDEO <span class="w-1 h-1 rounded-full bg-slate-300"></span> MAPPING & SURVEY <span class="w-1 h-1 rounded-full bg-slate-300"></span> INFRASTRUCTURE INSPECTION <span class="w-1 h-1 rounded-full bg-slate-300"></span> WEDDING & EVENT <span class="w-1 h-1 rounded-full bg-slate-300"></span> FPV RACING <span class="w-1 h-1 rounded-full bg-slate-300"></span></span>
        </div>
    </div>

    <!-- LICENSES -->
    <section id="lisensi" class="py-16 md:py-24 bg-white">
        <div class="max-w-[1280px] mx-auto px-6 md:px-8">
            <div class="flex flex-wrap items-end justify-between gap-6 mb-10">
                <div class="max-w-[640px]">
                    <div class="inline-flex items-center gap-2 text-[11px] font-mono tracking-[.16em] text-sky-600"><span class="w-6 h-px bg-sky-600"></span> {{ $settings['license_section_tag'] ?? 'LISENSI & SERTIFIKASI' }} <span class="px-2 py-1 rounded-full bg-sky-50 border border-sky-100 text-sky-700">COMPLIANCE FIRST</span></div>
                    <h2 class="reveal mt-3 font-display font-semibold tracking-[-0.03em] text-[30px] md:text-[42px] leading-[0.95] text-[#0a1628]">{{ $settings['license_section_title'] ?? 'Terbang legal, aman,' }} <span class="font-serif italic font-normal">dan siap di mana saja.</span></h2>
                    <p class="reveal mt-3 text-[14px] md:text-[15px] leading-7 text-slate-500 max-w-[560px]">{{ $settings['license_section_desc'] ?? 'Semua operasi mengikuti regulasi KNPU & DGCA. Pilot bersertifikat, asuransi, dan SOP keselamatan untuk setiap misi.' }}</p>
                </div>
                <div class="hidden md:flex items-center gap-2 text-[12px] font-mono text-slate-500"><span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span> VERIFIED • UPDATED 2026</div>
            </div>
            <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4 md:gap-5">
                @forelse($licenses as $i => $license)
                <div class="bento-card reveal group relative bg-[#f8fafc] border border-slate-200 rounded-[20px] p-6 md:p-7 overflow-hidden">
                    <div class="absolute top-0 right-0 w-24 h-24 bg-gradient-to-br from-sky-50 to-transparent rounded-bl-[32px] opacity-0 group-hover:opacity-100 transition"></div>
                    <div class="w-10 h-10 rounded-xl bg-white border border-slate-200 grid place-items-center text-[#0a1628] shadow-sm">{{ $license->icon ? '' : '' }}<i class="{{ $license->icon ?? 'fa-solid fa-shield-halved' }} text-[15px]"></i></div>
                    <div class="mt-4 text-[11px] font-mono tracking-[.14em] text-slate-400">0{{ $i+1 }} — CERTIFIED</div>
                    <div class="mt-1 font-semibold text-[15px] leading-tight text-[#0a1628]">{{ $license->title }}</div>
                    <div class="mt-2 text-[13px] leading-6 text-slate-500">{{ $license->description }}</div>
                    <div class="mt-5 inline-flex items-center gap-1.5 text-[12px] font-semibold text-[#0a1628]">Lihat dokumen <i class="fa-solid fa-arrow-right text-[10px] -rotate-45"></i></div>
                </div>
                @empty
                <div class="bento-card bg-[#f8fafc] border border-slate-200 rounded-[20px] p-7">
                    <div class="w-10 h-10 rounded-xl bg-white border border-slate-200 grid place-items-center"><i class="fa-solid fa-id-card"></i></div>
                    <div class="mt-4 text-[11px] font-mono tracking-[.14em] text-slate-400">01 — CERTIFIED</div>
                    <div class="mt-1 font-semibold">KNPU Licensed Pilot</div>
                    <div class="mt-2 text-[13px] leading-6 text-slate-500">Pilot tersertifikasi Direktorat Navigasi Penerbangan.</div>
                </div>
                <div class="bento-card bg-[#f8fafc] border border-slate-200 rounded-[20px] p-7">
                    <div class="w-10 h-10 rounded-xl bg-white border border-slate-200 grid place-items-center"><i class="fa-solid fa-shield-halved"></i></div>
                    <div class="mt-4 text-[11px] font-mono tracking-[.14em] text-slate-400">02 — CERTIFIED</div>
                    <div class="mt-1 font-semibold">Asuransi Operasional</div>
                    <div class="mt-2 text-[13px] leading-6 text-slate-500">Coverage hingga Rp 1M untuk setiap misi komersial.</div>
                </div>
                <div class="bento-card bg-[#f8fafc] border border-slate-200 rounded-[20px] p-7">
                    <div class="w-10 h-10 rounded-xl bg-white border border-slate-200 grid place-items-center"><i class="fa-solid fa-file-shield"></i></div>
                    <div class="mt-4 text-[11px] font-mono tracking-[.14em] text-slate-400">03 — CERTIFIED</div>
                    <div class="mt-1 font-semibold">DGCA Compliance</div>
                    <div class="mt-2 text-[13px] leading-6 text-slate-500">Izin terbang & NOTAM handling untuk area restricted.</div>
                </div>
                <div class="bento-card bg-[#f8fafc] border border-slate-200 rounded-[20px] p-7">
                    <div class="w-10 h-10 rounded-xl bg-white border border-slate-200 grid place-items-center"><i class="fa-solid fa-helmet-safety"></i></div>
                    <div class="mt-4 text-[11px] font-mono tracking-[.14em] text-slate-400">04 — CERTIFIED</div>
                    <div class="mt-1 font-semibold">SOP Keselamatan</div>
                    <div class="mt-2 text-[13px] leading-6 text-slate-500">Pre-flight checklist & risk assessment setiap projek.</div>
                </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- SERVICES -->
    <section id="layanan" class="py-16 md:py-24 bg-[#f8fafc] border-y border-slate-200">
        <div class="max-w-[1280px] mx-auto px-6 md:px-8">
            <div class="grid lg:grid-cols-[1.05fr_.95fr] gap-8 items-start mb-10">
                <div>
                    <div class="inline-flex items-center gap-2 text-[11px] font-mono tracking-[.16em] text-sky-600"><span class="w-6 h-px bg-sky-600"></span> {{ $settings['service_section_tag'] ?? 'LAYANAN KAMI' }}</div>
                    <h2 class="reveal mt-3 font-display font-semibold tracking-[-0.03em] text-[30px] md:text-[42px] leading-[0.95]">{{ $settings['service_section_title'] ?? 'Paket yang dirancang' }} <span class="font-serif italic font-normal">untuk hasil maksimal.</span></h2>
                </div>
                <p class="reveal text-[14px] md:text-[15px] leading-7 text-slate-500 lg:pt-8">{{ $settings['service_section_desc'] ?? 'Dari cinematic FPV hingga pemetaan presisi. Pilih paket sesuai kebutuhan — semua termasuk pilot, equipment cinema-grade, dan file siap pakai.' }}</p>
            </div>

            <div class="grid md:grid-cols-3 gap-4 md:gap-5 auto-rows-[1fr]">
                @forelse($services as $idx => $service)
                <div class="bento-card reveal group relative bg-white border border-slate-200 rounded-[22px] p-6 md:p-7 flex flex-col {{ $idx === 0 ? 'md:col-span-2 md:row-span-1 bg-[#0a1628] !border-[#0a1628] text-white' : '' }} {{ $idx === 3 ? 'md:col-span-2' : '' }}">
                    @if($idx === 0)
                    <div class="absolute inset-0 rounded-[22px] overflow-hidden opacity-30 pointer-events-none">
                        <img src="https://images.unsplash.com/photo-1508614999368-9260051292e5?q=80&w=1200&auto=format&fit=crop" class="w-full h-full object-cover">
                    </div>
                    <div class="absolute inset-0 rounded-[22px] bg-gradient-to-br from-[#0a1628] via-[#0a1628]/80 to-sky-900/40 pointer-events-none"></div>
                    @endif
                    <div class="relative">
                        <div class="flex items-start justify-between gap-4">
                            <div class="w-11 h-11 rounded-xl grid place-items-center border {{ $idx===0 ? 'bg-white text-[#0a1628] border-white' : 'bg-sky-50 border-sky-100 text-sky-600' }}"><i class="{{ $service->icon ?? 'fa-solid fa-wand-magic-sparkles' }} text-[16px]"></i></div>
                            <span class="text-[11px] font-mono tracking-[.14em] {{ $idx===0 ? 'text-white/60 border-white/15 bg-white/10' : 'text-slate-400 border-slate-200 bg-slate-50' }} border rounded-full px-2.5 py-1">0{{ $idx+1 }}</span>
                        </div>
                        <h3 class="mt-5 font-semibold text-[17px] leading-tight {{ $idx===0 ? 'text-white' : 'text-[#0a1628]' }}">{{ $service->title }}</h3>
                        <p class="mt-2 text-[13px] leading-6 {{ $idx===0 ? 'text-white/70' : 'text-slate-500' }}">{{ $service->description }}</p>
                        <div class="mt-auto pt-6 flex items-center justify-between gap-3">
                            @if($service->price)
                            <span class="inline-flex items-center gap-1.5 text-[13px] font-semibold {{ $idx===0 ? 'text-white' : 'text-[#0a1628]' }}"><span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> {{ $service->price }} <span class="font-normal opacity-60">/ project</span></span>
                            @else
                            <span class="text-[12px] font-mono tracking-wide {{ $idx===0 ? 'text-white/60' : 'text-slate-400' }}">START FROM — KONSULTASI</span>
                            @endif
                            <span class="w-8 h-8 rounded-full grid place-items-center border {{ $idx===0 ? 'bg-white text-[#0a1628] border-white' : 'bg-[#0a1628] text-white border-[#0a1628]' }} group-hover:scale-110 transition-transform"><i class="fa-solid fa-arrow-right text-[11px] -rotate-45"></i></span>
                        </div>
                    </div>
                </div>
                @empty
                @php $fallback = [
                    ['icon'=>'fa-solid fa-video','title'=>'Videografi Udara','desc'=>'Cinematic 4K/6K dengan gerakan halus, orbit, reveal & top-down untuk film, iklan, dan company profile.','price'=>'Rp 1.500.000'],
                    ['icon'=>'fa-solid fa-camera','title'=>'Fotografi Udara','desc'=>'Foto resolusi tinggi untuk properti, resort, konstruksi, dan dokumentasi progres.','price'=>'Rp 900.000'],
                    ['icon'=>'fa-solid fa-ring','title'=>'Wedding & Event','desc'=>'Momen sakral dari sudut yang tidak terlupakan — koordinasi rapi dengan WO & venue.','price'=>'Rp 1.200.000'],
                    ['icon'=>'fa-solid fa-building','title'=>'Inspeksi & Survey','desc'=>'Inspeksi atap, tower, jembatan, dan façade dengan laporan visual detail.','price'=>'Mulai Rp 2.000.000'],
                    ['icon'=>'fa-solid fa-map','title'=>'Pemetaan (Mapping)','desc'=>'Orthomosaic & kontur akurat untuk lahan, tambang, dan perencanaan.','price'=>'Mulai Rp 2.500.000'],
                    ['icon'=>'fa-solid fa-helicopter','title'=>'Sewa Drone + Pilot','desc'=>'Armada DJI Inspire & Mavic + pilot KNPU untuk kebutuhan fleksibel.','price'=>'Rp 800.000 / hari'],
                ]; @endphp
                @foreach($fallback as $i => $f)
                <div class="bento-card reveal group relative bg-white border border-slate-200 rounded-[22px] p-6 md:p-7 flex flex-col {{ $i===0 ? 'md:col-span-2 bg-[#0a1628] !border-[#0a1628] text-white overflow-hidden' : '' }}">
                    @if($i===0)
                    <div class="absolute inset-0 opacity-30"><img src="https://images.unsplash.com/photo-1508614999368-9260051292e5?q=80&w=1200&auto=format&fit=crop" class="w-full h-full object-cover"></div>
                    <div class="absolute inset-0 bg-gradient-to-br from-[#0a1628] via-[#0a1628]/80 to-sky-900/40"></div>
                    @endif
                    <div class="relative">
                        <div class="flex items-start justify-between">
                            <div class="w-11 h-11 rounded-xl grid place-items-center border {{ $i===0 ? 'bg-white text-[#0a1628] border-white' : 'bg-sky-50 border-sky-100 text-sky-600' }}"><i class="{{ $f['icon'] }}"></i></div>
                            <span class="text-[11px] font-mono tracking-[.14em] border rounded-full px-2.5 py-1 {{ $i===0 ? 'text-white/60 border-white/15 bg-white/10' : 'text-slate-400 border-slate-200 bg-slate-50' }}">0{{ $i+1 }}</span>
                        </div>
                        <h3 class="mt-5 font-semibold text-[17px] leading-tight {{ $i===0 ? 'text-white' : 'text-[#0a1628]' }}">{{ $f['title'] }}</h3>
                        <p class="mt-2 text-[13px] leading-6 {{ $i===0 ? 'text-white/70' : 'text-slate-500' }}">{{ $f['desc'] }}</p>
                        <div class="mt-auto pt-6 flex items-center justify-between">
                            <span class="inline-flex items-center gap-1.5 text-[13px] font-semibold {{ $i===0 ? 'text-white' : 'text-[#0a1628]' }}"><span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> {{ $f['price'] }}</span>
                            <span class="w-8 h-8 rounded-full grid place-items-center {{ $i===0 ? 'bg-white text-[#0a1628]' : 'bg-[#0a1628] text-white' }} group-hover:scale-110 transition-transform"><i class="fa-solid fa-arrow-right text-[11px] -rotate-45"></i></span>
                        </div>
                    </div>
                </div>
                @endforeach
                @endforelse
            </div>

            <div class="mt-8 flex flex-wrap items-center gap-3 text-[12px] font-mono text-slate-500">
                <span class="inline-flex items-center gap-2 bg-white border border-slate-200 rounded-full px-3 py-2"><i class="fa-solid fa-circle-check text-emerald-500"></i> Free revisi warna</span>
                <span class="inline-flex items-center gap-2 bg-white border border-slate-200 rounded-full px-3 py-2"><i class="fa-solid fa-truck-fast"></i> H+1 delivery</span>
                <span class="inline-flex items-center gap-2 bg-white border border-slate-200 rounded-full px-3 py-2"><i class="fa-solid fa-file-arrow-down"></i> File RAW + graded</span>
                <span class="ml-auto hidden md:inline-flex items-center gap-2">Butuh paket custom? <a href="#kontak" class="font-semibold text-[#0a1628] hover-underline">Diskusi dengan kami →</a></span>
            </div>
        </div>
    </section>

    <!-- PORTFOLIO -->
    <section id="portofolio" class="py-16 md:py-24 bg-white overflow-hidden">
        <div class="max-w-[1280px] mx-auto px-6 md:px-8">
            <div class="flex flex-wrap items-end justify-between gap-6 mb-8">
                <div>
                    <div class="inline-flex items-center gap-2 text-[11px] font-mono tracking-[.16em] text-sky-600"><span class="w-6 h-px bg-sky-600"></span> {{ $settings['portfolio_section_tag'] ?? 'PORTOFOLIO' }} <span class="hidden sm:inline-flex ml-2 px-2.5 py-1 rounded-full bg-slate-900 text-white text-[11px] tracking-[.14em]">{{ $portfolio->count() ?? 0 }} SELECTED WORKS</span></div>
                    <h2 class="reveal mt-3 font-display font-semibold tracking-[-0.03em] text-[30px] md:text-[42px] leading-[0.95]">{{ $settings['portfolio_section_title'] ?? 'Karya yang berbicara' }} <span class="font-serif italic font-normal">dari ketinggian.</span></h2>
                </div>
                <div class="flex items-center gap-2">
                    <button id="pPrev" class="w-10 h-10 rounded-full border border-slate-200 bg-white grid place-items-center hover:bg-slate-900 hover:text-white hover:border-slate-900 transition"><i class="fa-solid fa-arrow-left text-xs"></i></button>
                    <button id="pNext" class="w-10 h-10 rounded-full border border-slate-200 bg-white grid place-items-center hover:bg-slate-900 hover:text-white hover:border-slate-900 transition"><i class="fa-solid fa-arrow-right text-xs"></i></button>
                    <a href="#kontak" class="hidden md:inline-flex ml-2 items-center gap-2 bg-[#0a1628] text-white px-5 py-2.5 rounded-full text-[13px] font-semibold">Lihat semua <i class="fa-solid fa-arrow-right text-[11px] -rotate-45"></i></a>
                </div>
            </div>

            <!-- filter pills -->
            <div class="flex items-center gap-2 overflow-auto no-scrollbar pb-4 -mx-1 px-1">
                <button data-filter="all" class="filter-btn active whitespace-nowrap px-4 py-2 rounded-full text-[13px] font-medium border bg-[#0a1628] text-white border-[#0a1628]">Semua</button>
                @php $cats = $portfolio->pluck('category.name')->filter()->unique()->take(5); @endphp
                @foreach($cats as $cat)
                <button data-filter="{{ Str::slug($cat) }}" class="filter-btn whitespace-nowrap px-4 py-2 rounded-full text-[13px] font-medium border bg-white text-slate-600 border-slate-200 hover:border-slate-300">{{ $cat }}</button>
                @endforeach
                <button class="filter-btn whitespace-nowrap px-4 py-2 rounded-full text-[13px] font-medium border bg-white text-slate-600 border-slate-200">Cinematic</button>
                <button class="filter-btn whitespace-nowrap px-4 py-2 rounded-full text-[13px] font-medium border bg-white text-slate-600 border-slate-200">FPV</button>
            </div>

            <div id="portfolioGrid" class="grid md:grid-cols-12 gap-4 md:gap-5 auto-rows-[280px] md:auto-rows-[300px]">
                @forelse($portfolio as $index => $item)
                @php
                    $ytUrl = $item->youtube_url ?? null;
                    $ytId = null;
                    if ($ytUrl) preg_match('/(?:v=|youtu\.be\/)([a-zA-Z0-9_-]{11})/', $ytUrl, $ytMatch);
                    if (!empty($ytMatch[1])) $ytId = $ytMatch[1];
                    $catName = $item->category?->name ?? ($item->category ?? 'Aerial');
                    $catSlug = Str::slug($catName);
                    $isFeatured = $item->is_featured || $index===0;
                    $span = $isFeatured ? 'md:col-span-8 md:row-span-2' : ($index%3===1 ? 'md:col-span-4' : 'md:col-span-4');
                    if ($index===1) $span='md:col-span-4 md:row-span-2';
                @endphp
                <div data-cat="{{ $catSlug }}" class="p-card reveal group {{ $span }} flex flex-col">
                    <a href="{{ $ytUrl ?: '#kontak' }}" {{ $ytUrl ? 'target=_blank rel=noopener' : '' }} class="flex flex-col h-full">
                        <div class="p-thumb flex-1 relative min-h-[180px]">
                            <div class="absolute inset-0 p-gradient" data-from="{{ $item->bg_from ?? '#e0f2fe' }}" data-to="{{ $item->bg_to ?? '#bae6fd' }}"></div>
                            @if($ytId)
                            <img src="https://img.youtube.com/vi/{{ $ytId }}/hqdefault.jpg" alt="{{ $item->name }}" class="absolute inset-0 w-full h-full object-cover" loading="lazy">
                            @else
                            <img src="https://images.unsplash.com/photo-1506905925346-21bda4d32df4?q=80&w=1000&auto=format&fit=crop" alt="{{ $item->name }}" class="absolute inset-0 w-full h-full object-cover opacity-90" loading="lazy">
                            @endif
                            <div class="p-overlay"></div>
                            <div class="absolute top-3 left-3 flex items-center gap-2">
                                <span class="px-2.5 py-1 rounded-full bg-white/90 backdrop-blur text-[11px] font-mono tracking-wide border border-white/60 text-[#0a1628]">{{ strtoupper($catName) }}</span>
                                @if($ytUrl)<span class="w-7 h-7 rounded-full bg-white grid place-items-center text-[#0a1628] shadow"><i class="fa-brands fa-youtube text-[12px] text-red-500"></i></span>@endif
                            </div>
                            <div class="absolute bottom-3 right-3 w-9 h-9 rounded-full bg-white grid place-items-center text-[#0a1628] opacity-0 group-hover:opacity-100 translate-y-2 group-hover:translate-y-0 transition-all duration-300 shadow"><i class="fa-solid fa-arrow-up-right-from-square text-[11px]"></i></div>
                            <div class="absolute inset-0 grid place-items-center pointer-events-none opacity-0 group-hover:opacity-100 transition">
                                <span class="w-14 h-14 rounded-full bg-white/95 backdrop-blur grid place-items-center shadow-xl scale-90 group-hover:scale-100 transition-transform"><i class="fa-solid fa-play ml-0.5 text-[#0a1628]"></i></span>
                            </div>
                        </div>
                        <div class="p-4 flex items-center justify-between gap-3 bg-white">
                            <div>
                                <div class="text-[12px] font-mono tracking-[.14em] text-sky-600">{{ strtoupper($catName) }} • 2024</div>
                                <div class="font-semibold text-[14px] leading-tight text-[#0a1628] mt-0.5 line-clamp-1">{{ $item->name }}</div>
                            </div>
                            <span class="hidden sm:inline-flex w-8 h-8 rounded-full border border-slate-200 grid place-items-center text-slate-600 group-hover:bg-[#0a1628] group-hover:text-white group-hover:border-[#0a1628] transition"><i class="fa-solid fa-arrow-right text-[11px] -rotate-45"></i></span>
                        </div>
                    </a>
                </div>
                @empty
                @php $demo = [
                    ['cat'=>'Cinematic','name'=>'Bali Clifftop Resort — Golden Hour Reveal','span'=>'md:col-span-8 md:row-span-2','img'=>'https://images.unsplash.com/photo-1533105079780-92b9be482077?q=80&w=1200&auto=format&fit=crop'],
                    ['cat'=>'Property','name'=>'Jakarta High-Rise — Construction Progress','span'=>'md:col-span-4','img'=>'https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?q=80&w=800&auto=format&fit=crop'],
                    ['cat'=>'Wedding','name'=>'Ubud Wedding — Emotional Top-Down','span'=>'md:col-span-4','img'=>'https://images.unsplash.com/photo-1519225421980-715cb0215aed?q=80&w=800&auto=format&fit=crop'],
                    ['cat'=>'Mapping','name'=>'Lombok Land — Orthomosaic Survey','span'=>'md:col-span-4','img'=>'https://images.unsplash.com/photo-1501785888041-af3ef285b470?q=80&w=800&auto=format&fit=crop'],
                    ['cat'=>'FPV','name'=>'Factory FPV — One Take Warehouse','span'=>'md:col-span-8','img'=>'https://images.unsplash.com/photo-1473968512647-3e447244af8f?q=80&w=1200&auto=format&fit=crop'],
                ]; @endphp
                @foreach($demo as $d)
                <div class="p-card reveal group {{ $d['span'] }} flex flex-col">
                    <a href="#kontak" class="flex flex-col h-full">
                        <div class="p-thumb flex-1 relative min-h-[180px]">
                            <img src="{{ $d['img'] }}" alt="{{ $d['name'] }}" class="absolute inset-0 w-full h-full object-cover">
                            <div class="p-overlay"></div>
                            <div class="absolute top-3 left-3 px-2.5 py-1 rounded-full bg-white/90 backdrop-blur text-[11px] font-mono tracking-wide border border-white/60">{{ strtoupper($d['cat']) }}</div>
                            <div class="absolute bottom-3 right-3 w-9 h-9 rounded-full bg-white grid place-items-center opacity-0 group-hover:opacity-100 translate-y-2 group-hover:translate-y-0 transition shadow"><i class="fa-solid fa-arrow-up-right-from-square text-[11px]"></i></div>
                            <div class="absolute inset-0 grid place-items-center opacity-0 group-hover:opacity-100 transition"><span class="w-14 h-14 rounded-full bg-white/95 grid place-items-center shadow-xl scale-90 group-hover:scale-100 transition"><i class="fa-solid fa-play ml-0.5"></i></span></div>
                        </div>
                        <div class="p-4 flex items-center justify-between gap-3">
                            <div>
                                <div class="text-[12px] font-mono tracking-[.14em] text-sky-600">{{ strtoupper($d['cat']) }} • 2024</div>
                                <div class="font-semibold text-[14px] leading-tight mt-0.5">{{ $d['name'] }}</div>
                            </div>
                            <span class="w-8 h-8 rounded-full border border-slate-200 grid place-items-center group-hover:bg-[#0a1628] group-hover:text-white transition"><i class="fa-solid fa-arrow-right text-[11px] -rotate-45"></i></span>
                        </div>
                    </a>
                </div>
                @endforeach
                @endforelse
            </div>
        </div>
    </section>

    <!-- PROCESS -->
    <section class="py-16 md:py-20 bg-[#f8fafc] border-y border-slate-200">
        <div class="max-w-[1280px] mx-auto px-6 md:px-8">
            <div class="grid lg:grid-cols-3 gap-6 md:gap-5">
                <div class="lg:col-span-1">
                    <div class="inline-flex items-center gap-2 text-[11px] font-mono tracking-[.16em] text-sky-600"><span class="w-6 h-px bg-sky-600"></span> WORKFLOW</div>
                    <h3 class="reveal mt-3 font-display font-semibold tracking-[-0.03em] text-[28px] md:text-[32px] leading-[0.95]">Dari brief<br><span class="font-serif italic font-normal">hingga tayang.</span></h3>
                    <p class="mt-3 text-[13px] leading-6 text-slate-500">Proses yang transparan dan cepat — kamu tahu progress setiap langkah.</p>
                    <a href="#kontak" class="mt-5 inline-flex items-center gap-2 bg-[#0a1628] text-white px-5 py-2.5 rounded-full text-[13px] font-semibold">Mulai konsultasi <i class="fa-solid fa-arrow-right text-[11px] -rotate-45"></i></a>
                </div>
                @php $steps = [
                    ['n'=>'01','t'=>'Pre-Flight & Survey','d'=>'Kami cek lokasi, cuaca, regulasi, dan shotlist. Kamu dapat timeline & risk assessment sebelum terbang.','i'=>'fa-solid fa-clipboard-check'],
                    ['n'=>'02','t'=>'Production Day','d'=>'Pilot + spotter on-site, live preview ke HP kamu, dan opsi revisi angle langsung di lokasi.','i'=>'fa-solid fa-tower-broadcast'],
                    ['n'=>'03','t'=>'Post & Delivery','d'=>'Color grading, stabilisasi, musik, dan export siap pakai — H+1 untuk highlight, 3 hari untuk final.','i'=>'fa-solid fa-wand-magic-sparkles'],
                ]; @endphp
                @foreach($steps as $s)
                <div class="reveal bg-white border border-slate-200 rounded-[20px] p-6 md:p-7 relative overflow-hidden group hover:border-slate-300 transition">
                    <div class="absolute -right-6 -top-6 text-[84px] font-display font-bold leading-none text-slate-50 group-hover:text-slate-100 transition">{{ $s['n'] }}</div>
                    <div class="relative">
                        <div class="w-10 h-10 rounded-xl bg-slate-900 text-white grid place-items-center"><i class="{{ $s['i'] }} text-[13px]"></i></div>
                        <div class="mt-4 text-[11px] font-mono tracking-[.14em] text-sky-600">STEP {{ $s['n'] }}</div>
                        <div class="mt-1 font-semibold text-[#0a1628]">{{ $s['t'] }}</div>
                        <div class="mt-2 text-[13px] leading-6 text-slate-500">{{ $s['d'] }}</div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- ABOUT -->
    <section id="tentang" class="py-16 md:py-24 bg-white">
        <div class="max-w-[1280px] mx-auto px-6 md:px-8">
            <div class="grid lg:grid-cols-2 gap-10 lg:gap-12 items-center">
                <div class="relative">
                    <div class="relative rounded-[24px] overflow-hidden border border-slate-200 bg-[#f8fafc] aspect-[4/3.1] shadow-sm">
                        <img id="aboutParallax" src="https://images.unsplash.com/photo-1473968512647-3e447244af8f?q=80&w=1200&auto=format&fit=crop" alt="Drone team" class="w-full h-[108%] object-cover -translate-y-[4%] will-change-transform">
                        <div class="absolute inset-0 bg-gradient-to-t from-[#0a1628]/28 via-transparent to-transparent"></div>
                        <div class="absolute bottom-4 left-4 right-4 glass rounded-2xl p-4 flex items-center gap-3">
                            <span class="w-10 h-10 rounded-xl bg-[#0a1628] text-white grid place-items-center"><i class="fa-solid fa-users text-xs"></i></span>
                            <span><span class="block text-[13px] font-semibold leading-none">Crew on standby</span><span class="block text-[11px] font-mono text-slate-500">Jakarta • Bali • Surabaya</span></span>
                            <span class="ml-auto w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                        </div>
                    </div>
                    <div data-speed="0.06" class="absolute -right-4 md:-right-6 -bottom-6 bg-white border border-slate-200 rounded-2xl p-4 md:p-5 shadow-xl flex items-center gap-4">
                        <div class="text-[28px] font-display font-bold leading-none tracking-tight">{{ $settings['about_badge_number'] ?? '5+' }}</div>
                        <div class="text-[11px] font-mono tracking-wide leading-tight text-slate-500">{{ $settings['about_badge_label'] ?? 'TAHUN<br>PENGALAMAN' }}</div>
                        <div class="hidden sm:flex items-center gap-1 text-amber-400 text-[10px] ml-2">★★★★★</div>
                    </div>
                    <div data-speed="0.12" class="hidden md:flex absolute -left-4 top-[18%] bg-[#0a1628] text-white rounded-2xl px-4 py-3 shadow-xl items-center gap-3 rotate-1">
                        <span class="w-8 h-8 rounded-lg bg-white/10 grid place-items-center"><i class="fa-solid fa-shield-halved text-xs"></i></span>
                        <span class="text-[12px] font-semibold leading-tight">Insured Flight<br><span class="font-normal opacity-70 text-[11px]">Rp 1M coverage</span></span>
                    </div>
                </div>
                <div>
                    <div class="inline-flex items-center gap-2 text-[11px] font-mono tracking-[.16em] text-sky-600"><span class="w-6 h-px bg-sky-600"></span> {{ $settings['about_section_tag'] ?? 'TENTANG KAMI' }}</div>
                    <h2 class="reveal mt-3 font-display font-semibold tracking-[-0.03em] text-[30px] md:text-[42px] leading-[0.95]">{{ $settings['about_title'] ?? 'Bukan sekadar drone.' }} <span class="font-serif italic font-normal">Ini tim produksi udara.</span></h2>
                    <p class="reveal mt-4 text-[14px] md:text-[15px] leading-7 text-slate-500">{{ $settings['about_desc_1'] ?? 'Precious Drone adalah studio aerial berbasis di Jakarta dengan coverage nasional. Kami menggabungkan pilot bersertifikat, sinematografer, dan editor untuk menghasilkan footage yang tidak hanya indah — tapi menjual.' }}</p>
                    <p class="reveal mt-3 text-[14px] leading-7 text-slate-500">{{ $settings['about_desc_2'] ?? 'Setiap frame direncanakan: komposisi, cahaya, movement, dan story. Hasilnya rapi, stabil, dan siap tayang tanpa drama revisi.' }}</p>
                    <div class="mt-8 grid sm:grid-cols-2 gap-4">
                        @for($i=1;$i<=4;$i++)
                        @php $t = $settings['feature_'.$i.'_title'] ?? ''; $d=$settings['feature_'.$i.'_desc'] ?? ''; $ic=$settings['feature_'.$i.'_icon'] ?? ''; @endphp
                        @php
                            $fallbackIcon = match($i) {1=>'fa-solid fa-clapperboard',2=>'fa-solid fa-bolt',3=>'fa-solid fa-shield-halved', default=>'fa-solid fa-clock'};
                            $fallbackTitle = match($i) {1=>'Cinema-grade gear',2=>'Terbang gesit & aman',3=>'Legal & insured', default=>'Cepat & rapi'};
                            $fallbackDesc = match($i) {1=>'DJI Inspire 3, Mavic 3 Cine, FPV custom.',2=>'Manuver presisi di ruang sempit, tetap safety first.',3=>'Dokumen & asuransi lengkap untuk venue & brand.', default=>'Preview on-site, delivery H+1 highlight.'};
                        @endphp
                        @if($t || $i<=4)
                        <div class="reveal flex gap-3 p-4 rounded-2xl border border-slate-200 bg-[#f8fafc] hover:bg-white hover:border-slate-300 transition">
                            <span class="w-9 h-9 rounded-xl bg-white border border-slate-200 grid place-items-center text-[#0a1628] shrink-0"><i class="{{ $ic ?: $fallbackIcon }} text-[12px]"></i></span>
                            <span>
                                <span class="block text-[13px] font-semibold leading-tight text-[#0a1628]">{{ $t ?: $fallbackTitle }}</span>
                                <span class="block mt-1 text-[12px] leading-5 text-slate-500">{{ $d ?: $fallbackDesc }}</span>
                            </span>
                        </div>
                        @endif
                        @endfor
                    </div>
                    <div class="mt-6 flex flex-wrap items-center gap-3">
                        <a href="#portofolio" class="inline-flex items-center gap-2 bg-[#0a1628] text-white px-5 py-2.5 rounded-full text-[13px] font-semibold">Lihat portofolio <i class="fa-solid fa-arrow-right text-[11px] -rotate-45"></i></a>
                        <span class="text-[12px] font-mono text-slate-500 inline-flex items-center gap-2"><span class="w-1.5 h-1.5 rounded-full bg-sky-500"></span> 24 jam response time</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA BANNER -->
    <section class="relative overflow-hidden">
        <div class="absolute inset-0">
            <img src="https://images.unsplash.com/photo-1506905925346-21bda4d32df4?q=80&w=2000&auto=format&fit=crop" class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-[#0a1628]/75"></div>
            <div class="absolute inset-0 opacity-20" style="background-image:radial-gradient(circle at 1px 1px, white 1px, transparent 0);background-size:22px 22px"></div>
        </div>
        <div class="relative max-w-[1280px] mx-auto px-6 md:px-8 py-14 md:py-20">
            <div class="grid lg:grid-cols-[1.2fr_.8fr] gap-8 items-center">
                <div>
                    <div class="inline-flex items-center gap-2 text-white/70 text-[11px] font-mono tracking-[.16em]"><span class="w-6 h-px bg-white/40"></span> READY TO FLY?</div>
                    <h3 class="mt-3 font-display font-semibold tracking-[-0.03em] text-[30px] md:text-[44px] leading-[0.95] text-white">Siap <span class="font-serif italic font-normal text-white/90">menerbangkan</span> idemu?</h3>
                    <p class="mt-3 text-[14px] md:text-[15px] leading-7 text-white/70 max-w-[560px]">Ceritakan lokasinya, tanggal, dan referensi yang kamu suka. Kami balas dengan shotlist + penawaran dalam 24 jam.</p>
                </div>
                <div class="glass-dark rounded-[20px] p-5 md:p-6">
                    <div class="flex items-center gap-3">
                        <img src="https://i.pravatar.cc/100?img=12" class="w-9 h-9 rounded-full object-cover" alt="">
                        <span><span class="block text-white text-[13px] font-semibold leading-none">Tim Precious</span><span class="block text-white/60 text-[11px] font-mono">Avg. reply 2 jam • Online</span></span>
                        <span class="ml-auto w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                    </div>
                    <div class="mt-4 grid grid-cols-2 gap-3">
                        <a href="https://wa.me/{{ preg_replace('/[^0-9]/','',$settings['contact_phone'] ?? '6281234567890') }}" target="_blank" class="inline-flex justify-center items-center gap-2 bg-white text-[#0a1628] px-4 py-3 rounded-full text-[13px] font-semibold"><i class="fa-brands fa-whatsapp"></i> Chat WhatsApp</a>
                        <a href="#kontak" class="inline-flex justify-center items-center gap-2 bg-white/10 border border-white/15 text-white px-4 py-3 rounded-full text-[13px] font-semibold hover:bg-white hover:text-[#0a1628] transition">Isi brief →</a>
                    </div>
                    <div class="mt-3 text-center text-[11px] font-mono text-white/55">Tanpa komitmen • Konsultasi gratis</div>
                </div>
            </div>
        </div>
    </section>

    <!-- KONTAK -->
    <section id="kontak" class="py-16 md:py-24 bg-[#f8fafc] border-t border-slate-200">
        <div class="max-w-[1280px] mx-auto px-6 md:px-8">
            <div class="text-center max-w-[720px] mx-auto">
                <div class="inline-flex items-center gap-2 text-[11px] font-mono tracking-[.16em] text-sky-600"><span class="w-6 h-px bg-sky-600"></span> {{ $settings['contact_section_tag'] ?? 'KONTAK' }} <span class="w-6 h-px bg-sky-600"></span></div>
                <h2 class="reveal mt-3 font-display font-semibold tracking-[-0.03em] text-[30px] md:text-[42px] leading-[0.95]">{{ $settings['contact_section_title'] ?? 'Mari berkolaborasi' }}</h2>
                <p class="reveal mt-3 text-[14px] md:text-[15px] leading-7 text-slate-500">{{ $settings['contact_section_desc'] ?? 'Isi brief singkat di bawah — kami akan balas dengan rekomendasi paket, moodboard, dan estimasi biaya.' }}</p>
            </div>
            <div class="mt-10 grid lg:grid-cols-[.9fr_1.25fr] gap-6 lg:gap-8 items-start">
                <div class="space-y-4">
                    <div class="bg-white border border-slate-200 rounded-[22px] p-6 md:p-7">
                        <h3 class="font-semibold text-[18px] tracking-tight">{{ $settings['contact_collab_title'] ?? 'Ngobrol dulu?' }}</h3>
                        <p class="mt-2 text-[13px] leading-6 text-slate-500">{{ $settings['contact_collab_desc'] ?? 'Konsultasi gratis 15 menit via call / WA. Kami bantu pilih paket yang pas dengan budget & lokasi.' }}</p>
                        <div class="mt-6 space-y-3">
                            <a href="https://maps.google.com/?q={{ urlencode($settings['contact_address'] ?? 'Jakarta') }}" target="_blank" class="flex items-center gap-3 p-3 rounded-xl border border-slate-200 hover:border-slate-300 hover:bg-slate-50 transition group">
                                <span class="w-10 h-10 rounded-xl bg-slate-900 text-white grid place-items-center group-hover:scale-105 transition"><i class="fa-solid fa-location-dot text-xs"></i></span>
                                <span><span class="block text-[11px] font-mono tracking-wide text-slate-500">LOKASI</span><span class="block text-[13px] font-semibold">{{ $settings['contact_address'] ?? 'Jakarta, Indonesia — Nationwide coverage' }}</span></span>
                            </a>
                            <a href="https://wa.me/{{ preg_replace('/[^0-9]/','',$settings['contact_phone'] ?? '6281234567890') }}" target="_blank" class="flex items-center gap-3 p-3 rounded-xl border border-slate-200 hover:border-slate-300 hover:bg-slate-50 transition group">
                                <span class="w-10 h-10 rounded-xl bg-emerald-500 text-white grid place-items-center group-hover:scale-105 transition"><i class="fa-brands fa-whatsapp text-[13px]"></i></span>
                                <span><span class="block text-[11px] font-mono tracking-wide text-slate-500">WHATSAPP</span><span class="block text-[13px] font-semibold">{{ $settings['contact_phone'] ?? '+62 812-3456-7890' }}</span></span>
                                <span class="ml-auto text-[11px] font-mono bg-emerald-50 text-emerald-700 border border-emerald-200 px-2 py-1 rounded-full">FASTEST</span>
                            </a>
                            <div class="flex items-center gap-3 p-3 rounded-xl border border-slate-200 bg-white">
                                <span class="w-10 h-10 rounded-xl bg-sky-50 border border-sky-100 text-sky-600 grid place-items-center"><i class="fa-solid fa-envelope text-xs"></i></span>
                                <span><span class="block text-[11px] font-mono tracking-wide text-slate-500">EMAIL</span><span class="block text-[13px] font-semibold">{{ $settings['contact_email'] ?? 'halo@preciousdrone.id' }}</span></span>
                            </div>
                            <div class="flex items-center gap-3 p-3 rounded-xl border border-slate-200 bg-white">
                                <span class="w-10 h-10 rounded-xl bg-amber-50 border border-amber-100 text-amber-600 grid place-items-center"><i class="fa-solid fa-clock text-xs"></i></span>
                                <span><span class="block text-[11px] font-mono tracking-wide text-slate-500">JAM OPERASIONAL</span><span class="block text-[13px] font-semibold">{{ $settings['contact_hours'] ?? 'Senin – Sabtu, 08.00 – 20.00 WIB' }}</span></span>
                            </div>
                        </div>
                        <div class="mt-6 flex items-center gap-2 text-[11px] font-mono text-slate-500"><span class="w-1.5 h-1.5 rounded-full bg-sky-500 animate-pulse"></span> Response time rata-rata 2 jam</div>
                    </div>
                    @php
                        $mapAddress = $settings['contact_address'] ?? 'Jakarta, Indonesia';
                        $mapEmbedUrl = $settings['contact_map_embed'] ?? '';
                        // fallback to Google Maps search embed (no API key required)
                        if (!$mapEmbedUrl) {
                            $mapQuery = urlencode($mapAddress);
                            $mapEmbedUrl = "https://maps.google.com/maps?q={$mapQuery}&z=15&ie=UTF8&iwloc=&output=embed";
                        }
                        $mapLink = $settings['contact_map_link'] ?? 'https://maps.google.com/?q=' . urlencode($mapAddress);
                    @endphp
                    <div class="rounded-[18px] overflow-hidden border border-slate-200 bg-white h-[280px] lg:h-[340px] relative shadow-sm group" data-lenis-prevent>
                        <iframe
                            src="{{ $mapEmbedUrl }}"
                            class="absolute inset-0 w-full h-full border-0 grayscale-[0.15] contrast-[1.05]"
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"
                            allowfullscreen
                            title="Lokasi {{ $mapAddress }}">
                        </iframe>
                        <!-- subtle top vignette so it blends with light theme -->
                        <div class="absolute inset-0 pointer-events-none bg-gradient-to-t from-white/30 via-transparent to-transparent"></div>
                        <div class="absolute bottom-3 left-3 right-3 glass rounded-xl px-3 py-2.5 flex items-center gap-2 text-[12px] shadow-sm">
                            <i class="fa-solid fa-map-pin text-sky-600"></i>
                            <span class="truncate">{{ $mapAddress }} <span class="hidden sm:inline text-slate-400">• Tap to navigate</span></span>
                            <a href="{{ $mapLink }}" target="_blank" rel="noopener" class="ml-auto inline-flex items-center gap-1.5 text-[11px] font-mono bg-[#0a1628] text-white px-2.5 py-1 rounded-full hover:bg-black transition shrink-0">
                                Buka Maps <i class="fa-solid fa-arrow-up-right-from-square text-[9px]"></i>
                            </a>
                        </div>
                        <a href="{{ $mapLink }}" target="_blank" rel="noopener" class="absolute top-3 right-3 w-8 h-8 rounded-full bg-white border border-slate-200 grid place-items-center text-slate-700 shadow-sm hover:bg-[#0a1628] hover:text-white hover:border-[#0a1628] transition" title="Buka di Google Maps">
                            <i class="fa-solid fa-expand text-[11px]"></i>
                        </a>
                    </div>
                </div>

                <form id="contactForm" onsubmit="handleSubmit(event)" class="bg-white border border-slate-200 rounded-[22px] p-6 md:p-8 shadow-sm">
                    <div class="flex items-center justify-between gap-4 mb-6">
                        <h4 class="font-semibold text-[16px]">Brief proyek</h4>
                        <span class="text-[11px] font-mono tracking-wide text-slate-500 border border-slate-200 rounded-full px-2.5 py-1 bg-slate-50">ESTIMASI BALAS 2 JAM</span>
                    </div>
                    <div class="grid md:grid-cols-2 gap-4">
                        <label class="block">
                            <span class="text-[11px] font-mono tracking-[.14em] text-slate-500">NAMA LENGKAP *</span>
                            <input required type="text" placeholder="John Doe" class="field mt-1.5 w-full bg-[#f8fafc] border border-slate-200 rounded-xl px-3.5 py-3 text-[14px] placeholder:text-slate-400">
                        </label>
                        <label class="block">
                            <span class="text-[11px] font-mono tracking-[.14em] text-slate-500">WHATSAPP *</span>
                            <input required type="tel" placeholder="+62 8xx xxxx xxxx" class="field mt-1.5 w-full bg-[#f8fafc] border border-slate-200 rounded-xl px-3.5 py-3 text-[14px] placeholder:text-slate-400">
                        </label>
                    </div>
                    <label class="block mt-4">
                        <span class="text-[11px] font-mono tracking-[.14em] text-slate-500">EMAIL</span>
                        <input type="email" placeholder="kamu@email.com" class="field mt-1.5 w-full bg-[#f8fafc] border border-slate-200 rounded-xl px-3.5 py-3 text-[14px] placeholder:text-slate-400">
                    </label>
                    <label class="block mt-4">
                        <span class="text-[11px] font-mono tracking-[.14em] text-slate-500">JENIS LAYANAN *</span>
                        <select required class="field mt-1.5 w-full bg-[#f8fafc] border border-slate-200 rounded-xl px-3.5 py-3 text-[14px] text-slate-700">
                            <option value="" disabled selected>Pilih layanan...</option>
                            <option>Videografi Udara</option>
                            <option>Fotografi Udara</option>
                            <option>Wedding & Event</option>
                            <option>Inspeksi & Survey</option>
                            <option>Pemetaan (Mapping)</option>
                            <option>Sewa Drone + Pilot</option>
                        </select>
                    </label>
                    <div class="grid md:grid-cols-2 gap-4 mt-4">
                        <label class="block">
                            <span class="text-[11px] font-mono tracking-[.14em] text-slate-500">LOKASI</span>
                            <input type="text" placeholder="Contoh: Ubud, Bali" class="field mt-1.5 w-full bg-[#f8fafc] border border-slate-200 rounded-xl px-3.5 py-3 text-[14px] placeholder:text-slate-400">
                        </label>
                        <label class="block">
                            <span class="text-[11px] font-mono tracking-[.14em] text-slate-500">TANGGAL</span>
                            <input type="date" class="field mt-1.5 w-full bg-[#f8fafc] border border-slate-200 rounded-xl px-3.5 py-3 text-[14px]">
                        </label>
                    </div>
                    <label class="block mt-4">
                        <span class="text-[11px] font-mono tracking-[.14em] text-slate-500">DETAIL PROYEK</span>
                        <textarea rows="4" placeholder="Ceritakan konsep, referensi link, durasi, dan budget range..." class="field mt-1.5 w-full bg-[#f8fafc] border border-slate-200 rounded-xl px-3.5 py-3 text-[14px] placeholder:text-slate-400 resize-none"></textarea>
                    </label>
                    <button type="submit" class="magnetic mt-6 w-full inline-flex justify-center items-center gap-2 bg-[#0a1628] text-white py-3.5 rounded-full text-[14px] font-semibold hover:bg-black transition">
                        Kirim Brief & Dapatkan Penawaran <i class="fa-solid fa-arrow-right text-[11px] -rotate-45"></i>
                    </button>
                    <div class="mt-3 flex items-center justify-center gap-2 text-[11px] font-mono text-slate-500"><i class="fa-solid fa-lock text-[10px]"></i> Data aman • Tidak spam • Balasan via WhatsApp</div>
                </form>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="bg-white border-t border-slate-200">
        <div class="max-w-[1280px] mx-auto px-6 md:px-8 py-10">
            <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
                <div class="flex items-center gap-3">
                    <span class="w-9 h-9 rounded-xl bg-[#0a1628] grid place-items-center text-white"><i class="fa-solid fa-paper-plane text-xs"></i></span>
                    <span>
                        <span class="block font-display font-semibold tracking-tight leading-none">{{ $settings['brand_name'] ?? 'Precious Drone' }}</span>
                        <span class="block text-[11px] font-mono tracking-wide text-slate-500">AERIAL PRODUCTION STUDIO • EST 2019</span>
                    </span>
                </div>
                <div class="flex flex-wrap gap-6 text-[13px] font-medium text-slate-600">
                    <a href="#lisensi" class="hover:text-[#0a1628] hover-underline">Lisensi</a>
                    <a href="#layanan" class="hover:text-[#0a1628] hover-underline">Layanan</a>
                    <a href="#portofolio" class="hover:text-[#0a1628] hover-underline">Portofolio</a>
                    <a href="#tentang" class="hover:text-[#0a1628] hover-underline">Tentang</a>
                    <a href="#kontak" class="hover:text-[#0a1628] hover-underline">Kontak</a>
                </div>
                <div class="flex items-center gap-2">
                    @if(!empty($settings['social_instagram']))
                    <a href="{{ $settings['social_instagram'] }}" target="_blank" class="w-9 h-9 rounded-full border border-slate-200 grid place-items-center text-slate-600 hover:bg-[#0a1628] hover:text-white hover:border-[#0a1628] transition"><i class="fa-brands fa-instagram text-[13px]"></i></a>
                    @else
                    <a href="#" class="w-9 h-9 rounded-full border border-slate-200 grid place-items-center text-slate-600 hover:bg-[#0a1628] hover:text-white transition"><i class="fa-brands fa-instagram text-[13px]"></i></a>
                    @endif
                    @if(!empty($settings['social_youtube']))
                    <a href="{{ $settings['social_youtube'] }}" target="_blank" class="w-9 h-9 rounded-full border border-slate-200 grid place-items-center text-slate-600 hover:bg-[#0a1628] hover:text-white transition"><i class="fa-brands fa-youtube text-[13px]"></i></a>
                    @else
                    <a href="#" class="w-9 h-9 rounded-full border border-slate-200 grid place-items-center text-slate-600 hover:bg-[#0a1628] hover:text-white transition"><i class="fa-brands fa-youtube text-[13px]"></i></a>
                    @endif
                    @if(!empty($settings['social_tiktok']))
                    <a href="{{ $settings['social_tiktok'] }}" target="_blank" class="w-9 h-9 rounded-full border border-slate-200 grid place-items-center text-slate-600 hover:bg-[#0a1628] hover:text-white transition"><i class="fa-brands fa-tiktok text-[13px]"></i></a>
                    @endif
                    @php $waN = preg_replace('/[^0-9]/','',$settings['contact_phone'] ?? '628123456789'); if(str_starts_with($waN,'0')) $waN='62'.substr($waN,1); @endphp
                    <a href="https://wa.me/{{ $waN }}" target="_blank" class="w-9 h-9 rounded-full bg-[#0a1628] text-white grid place-items-center hover:bg-black transition"><i class="fa-brands fa-whatsapp text-[13px]"></i></a>
                </div>
            </div>
            <div class="mt-8 pt-6 border-t border-slate-200 flex flex-col md:flex-row items-center justify-between gap-3 text-[12px] font-mono text-slate-500">
                <div>{!! str_replace('{year}', date('Y'), $settings['footer_copyright'] ?? '© {year} Precious Drone. All rights reserved.') !!} • Crafted for aerial storytellers.</div>
                <div class="flex items-center gap-3">
                    <span class="hidden sm:inline-flex items-center gap-1.5"><span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> All systems operational</span>
                    <a href="#" class="hover:text-[#0a1628]">Privacy</a>
                    <a href="#" class="hover:text-[#0a1628]">Terms</a>
                </div>
            </div>
            <div class="mt-6 overflow-hidden select-none pointer-events-none">
                <div class="font-display font-bold tracking-[-0.06em] leading-none text-[13vw] md:text-[11vw] text-slate-100 whitespace-nowrap">PRECIOUS DRONE</div>
            </div>
        </div>
    </footer>

    @php
        $waPhone = preg_replace('/[^0-9]/', '', $settings['contact_phone'] ?? '6281234567890');
        if (str_starts_with($waPhone, '0')) $waPhone = '62' . substr($waPhone, 1);
        $waMsg = rawurlencode('Halo Precious Drone, saya ingin menanyakan tentang layanan drone Anda.');
        $waUrl = 'https://wa.me/' . $waPhone . '?text=' . $waMsg;
    @endphp
    <div class="wa-float" id="waFloat">
        <div class="wa-bubble">
            <span class="inline-flex items-center gap-1.5 text-emerald-600"><i class="fa-brands fa-whatsapp"></i> Tanya kami!</span><br>
            Konsultasi gratis — balas 2 jam.
        </div>
        <a href="{{ $waUrl }}" class="wa-btn" target="_blank" rel="noopener" aria-label="Chat WhatsApp"><i class="fa-brands fa-whatsapp"></i></a>
    </div>

    <script>
        // helpers
        const $ = s => document.querySelector(s);
        const $$ = s => document.querySelectorAll(s);

        // preloader hide
        window.addEventListener('load', () => setTimeout(()=> $('#preloader')?.classList.add('hide'), 600));

        // LENIS + GSAP
        gsap.registerPlugin(ScrollTrigger);
        const lenis = new Lenis({
            duration: 1.15,
            easing: t => Math.min(1, 1.001 - Math.pow(2, -10 * t)),
            smoothWheel: true,
            smoothTouch: false,
            gestureOrientation: 'vertical',
            touchMultiplier: 1.6
        });
        function raf(time){ lenis.raf(time); requestAnimationFrame(raf); }
        requestAnimationFrame(raf);
        lenis.on('scroll', ScrollTrigger.update);
        gsap.ticker.add(time => lenis.raf(time*1000));
        gsap.ticker.lagSmoothing(0);

        // progress
        lenis.on('scroll', ({progress}) => { $('#progress').style.width = (progress*100)+'%'; });

        // navbar scroll state + hide on scroll down
        const nav = $('#navbar');
        let lastY = 0;
        lenis.on('scroll', ({scroll})=>{
            if(scroll > 40) nav.classList.add('scrolled','nav-blur'); else nav.classList.remove('scrolled','nav-blur');
            // hide/show
            if(scroll > lastY && scroll > 220) nav.style.transform = 'translateY(-100%)';
            else nav.style.transform = 'translateY(0)';
            lastY = scroll;
        });

        // portfolio gradients from data attrs (fix linter)
        $$('.p-gradient').forEach(el=>{ el.style.background = `linear-gradient(135deg, ${el.dataset.from}, ${el.dataset.to})`; });

        // mobile menu
        $('#menuBtn')?.addEventListener('click', ()=>{
            $('#mobileMenu').classList.toggle('hidden');
            const ic = $('#menuBtn i');
            ic.classList.toggle('fa-bars'); ic.classList.toggle('fa-xmark');
        });
        $$('#mobileMenu a').forEach(a=> a.addEventListener('click', ()=>{
            $('#mobileMenu').classList.add('hidden');
            const ic = $('#menuBtn i'); ic.classList.add('fa-bars'); ic.classList.remove('fa-xmark');
        }));

        // HERO entrance
        function heroIn(){
            const tl = gsap.timeline({defaults:{ease:'expo.out'}});
            // split title lines for staggered reveal - simple opacity/y
            tl.to('#heroBadge', {opacity:1, y:0, duration:.7, ease:'power3.out'}, .2)
              .to('#heroTitle', {opacity:1, duration:.4}, .25)
              .from('#heroTitle span', {y:48, opacity:0, duration:.9, stagger:.08, ease:'expo.out'}, .3)
              .to('#heroDesc', {opacity:1, y:0, duration:.7}, .55)
              .from('#heroDesc', {y:16, duration:.7}, .55)
              .to('#heroActions', {opacity:1, duration:.5}, .62)
              .from('#heroActions a', {y:14, opacity:0, duration:.6, stagger:.08, ease:'power3.out'}, .62)
              .to('#heroClients', {opacity:1, duration:.5}, .7)
              .to('#heroCard', {opacity:1, y:0, duration:.9, ease:'expo.out'}, .45)
              .from('#heroCard', {y:24, duration:.9}, .45);
            // if SplitType available, do char stagger for first line
            try{
                if(window.SplitType){
                    const split = new SplitType('#heroTitle', {types:'chars,words'});
                    gsap.from(split.chars, {y:60, opacity:0, rotationX:-30, duration:.9, stagger:.015, ease:'expo.out', delay:.2});
                }
            }catch(e){}
        }
        // wait for fonts
        if(document.fonts) document.fonts.ready.then(heroIn); else setTimeout(heroIn, 400);

        // hero video parallax + mute
        const heroVideo = $('#heroVideo');
        const heroMuteBtn = $('#heroMute');
        let muted = true;
        heroMuteBtn?.addEventListener('click', ()=>{
            muted = !muted; heroVideo.muted = muted;
            heroMuteBtn.innerHTML = muted ? '<i class="fa-solid fa-volume-xmark text-xs"></i>' : '<i class="fa-solid fa-volume-high text-xs"></i>';
        });
        gsap.to('.hero-video', {
            yPercent: 8, scale: 1.08, ease:'none',
            scrollTrigger:{trigger:'#beranda', start:'top top', end:'bottom top', scrub:true}
        });
        // subtle opacity fade on scroll
        gsap.to('#beranda .hero-scrim', {
            opacity: .92, ease:'none',
            scrollTrigger:{trigger:'#beranda', start:'top top', end:'60% top', scrub:true}
        });

        // parallax elements with data-speed
        $$('[data-speed]').forEach(el=>{
            const s = parseFloat(el.dataset.speed) || 0.1;
            gsap.to(el, {
                y: () => (s * 320),
                ease:'none',
                scrollTrigger:{trigger: el.closest('section') || el.parentElement, start:'top bottom', end:'bottom top', scrub:1.2}
            });
        });

        // about parallax image
        gsap.to('#aboutParallax', {
            yPercent: 6, ease:'none',
            scrollTrigger:{trigger:'#tentang', start:'top bottom', end:'bottom top', scrub:true}
        });

        // reveal on scroll
        gsap.utils.toArray('.reveal').forEach((el,i)=>{
            gsap.to(el, {
                opacity:1, y:0, duration:.7, ease:'power3.out',
                scrollTrigger:{trigger:el, start:'top 88%', once:true},
                delay: (i%3)*0.04
            });
        });
        // bento stagger
        ScrollTrigger.batch('.bento-card', {
            onEnter: batch => gsap.to(batch, {opacity:1, y:0, duration:.6, stagger:.08, ease:'power3.out', overwrite:true}),
            start:'top 88%',
            once:true
        });
        gsap.set('.bento-card', {opacity:0, y:24});
        ScrollTrigger.batch('.p-card', {
            onEnter: batch => gsap.to(batch, {opacity:1, y:0, duration:.6, stagger:.07, ease:'power3.out'}),
            start:'top 88%',
            once:true
        });
        gsap.set('.p-card', {opacity:0, y:22});

        // counters
        $$('[data-count]').forEach(el=>{
            const target = parseInt(el.dataset.count,10);
            const obj = {v:0};
            ScrollTrigger.create({
                trigger: el, start:'top 90%', once:true,
                onEnter: ()=> gsap.to(obj, {v: target, duration: 1.2, ease:'power2.out', snap:{v:1}, onUpdate: ()=> el.textContent = Math.round(obj.v)+(target>10?'+':'')})
            });
        });

        // magnetic buttons
        $$('.magnetic').forEach(btn=>{
            const strength = 18;
            btn.addEventListener('mousemove', e=>{
                const r = btn.getBoundingClientRect();
                const x = e.clientX - r.left - r.width/2;
                const y = e.clientY - r.top - r.height/2;
                gsap.to(btn, {x: x/strength*1.2, y: y/strength*1.2, duration:.35, ease:'power3.out'});
            });
            btn.addEventListener('mouseleave', ()=> gsap.to(btn, {x:0,y:0,duration:.5, ease:'elastic.out(1,.4)'}));
        });

        // portfolio filter + horizontal scroll buttons
        const grid = $('#portfolioGrid');
        $$('.filter-btn').forEach(b=>{
            b.addEventListener('click', ()=>{
                $$('.filter-btn').forEach(x=>{x.classList.remove('active','bg-[#0a1628]','text-white','border-[#0a1628]'); x.classList.add('bg-white','text-slate-600','border-slate-200')});
                b.classList.add('active','bg-[#0a1628]','text-white','border-[#0a1628]'); b.classList.remove('bg-white','text-slate-600','border-slate-200');
                const f = b.dataset.filter;
                $$('#portfolioGrid > div').forEach(card=>{
                    const cat = card.dataset.cat || '';
                    const show = f==='all' || cat===f;
                    gsap.to(card, {opacity: show?1:.28, scale: show?1:.96, duration:.35, ease:'power2.out', overwrite:true});
                    card.style.pointerEvents = show? 'auto':'none';
                    card.style.order = show? '0':'1';
                });
                // refresh lenis/scrolltrigger
                setTimeout(()=> ScrollTrigger.refresh(), 360);
            });
        });
        // prev/next just scroll to grid with lenis
        $('#pPrev')?.addEventListener('click', ()=> lenis.scrollTo('#portofolio', {offset:-80, duration:1}));
        $('#pNext')?.addEventListener('click', ()=> lenis.scrollTo('#portofolio', {offset:-80, duration:1}));

        // custom cursor
        const cursor = $('#cursor'), ring = $('#cursor-ring');
        let mx=0,my=0, rx=0,ry=0;
        let cursorVisible=false;
        window.addEventListener('mousemove', e=>{
            mx=e.clientX; my=e.clientY;
            if(!cursorVisible){ cursor.style.opacity='1'; ring.style.opacity='1'; cursorVisible=true; }
            gsap.to(cursor, {x:mx, y:my, duration:.12, ease:'power3.out'});
        });
        (function loop(){
            rx += (mx - rx)*0.12; ry += (my - ry)*0.12;
            ring.style.left = rx+'px'; ring.style.top = ry+'px';
            requestAnimationFrame(loop);
        })();
        $$('a,button,.p-card,.bento-card').forEach(el=>{
            el.addEventListener('mouseenter', ()=>{ gsap.to(cursor,{scale:1.6, duration:.2}); gsap.to(ring,{scale:1.35, borderColor:'rgba(10,22,40,.28)', background:'rgba(10,22,40,.04)', duration:.2});});
            el.addEventListener('mouseleave', ()=>{ gsap.to(cursor,{scale:1, duration:.2}); gsap.to(ring,{scale:1, borderColor:'rgba(10,22,40,.18)', background:'transparent', duration:.2});});
        });
        document.addEventListener('mouseleave', ()=>{ cursor.style.opacity='0'; ring.style.opacity='0'; cursorVisible=false;});

        // smooth anchor scroll with lenis
        $$('a[href^="#"]').forEach(a=>{
            a.addEventListener('click', e=>{
                const id = a.getAttribute('href');
                if(id.length>1 && document.querySelector(id)){
                    e.preventDefault();
                    lenis.scrollTo(id, {offset: -72, duration: 1.1, easing: t=> Math.min(1,1.001-Math.pow(2,-10*t))});
                }
            });
        });

        // active nav highlight on scroll
        const sections = ['#beranda','#lisensi','#layanan','#portofolio','#tentang','#kontak'].map(s=>document.querySelector(s)).filter(Boolean);
        const navLinks = $$('nav a[href^="#"]');
        ScrollTrigger.create({
            trigger:'body', start:'top top', end:'bottom bottom', onUpdate: self=>{
                let cur = '';
                sections.forEach(s=>{ if(self.scroll() >= s.offsetTop - 120) cur = '#'+s.id; });
                navLinks.forEach(l=>{ l.classList.toggle('!text-white', false); l.classList.toggle('!text-[#0a1628]', false);});
                // simple active class toggle using lenis scroll?
            }
        });

        // WA bubble
        setTimeout(()=> $('#waFloat')?.classList.add('show'), 2200);
        document.addEventListener('click', e=>{
            const wa = $('#waFloat'); if(wa && !wa.contains(e.target)) wa.classList.remove('show');
        });
        // close on scroll down a bit?
        lenis.on('scroll', ({scroll})=>{ if(scroll>600) $('#waFloat')?.classList.remove('show'); });

        // form
        window.handleSubmit = function(e){
            e.preventDefault();
            const btn = e.target.querySelector('button[type=submit]');
            const orig = btn.innerHTML;
            btn.innerHTML = '<i class="fa-solid fa-check"></i> Pesan Terkirim!';
            btn.classList.add('!bg-emerald-600');
            btn.disabled = true;
            setTimeout(()=>{ btn.innerHTML = orig; btn.classList.remove('!bg-emerald-600'); btn.disabled=false; e.target.reset(); }, 2600);
            // also open wa with prefilled?
            // const wa = `https://wa.me/{{ $waPhone }}?text=` + encodeURIComponent('Halo Precious Drone, saya ingin konsultasi. Nama: '+ e.target.querySelector('input').value);
            // window.open(wa, '_blank');
        };

        // reveal hero bottom glass with slight delay
        gsap.from('#beranda .glass', {y:16, opacity:0, duration:.8, ease:'power3.out', delay:1.1});

        // ensure ScrollTrigger refresh after images load
        window.addEventListener('load', ()=> ScrollTrigger.refresh());
        // reduced motion
        if(window.matchMedia('(prefers-reduced-motion: reduce)').matches){
            gsap.globalTimeline.timeScale(2);
            lenis.destroy();
        }
    </script>
</body>
</html>
