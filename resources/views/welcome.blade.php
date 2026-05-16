<!DOCTYPE html>
<html lang="id" prefix="og: https://ogp.me/ns#">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- ===== Primary SEO ===== --}}
    <title>{{ $settings['seo_title'] ?? 'Precious Drone — Jasa Drone Profesional Indonesia | Foto & Video Udara' }}</title>
    <meta name="description" content="{{ $settings['seo_description'] ?? 'Precious Drone adalah jasa drone profesional di Indonesia. Layanan aerial photography, videography, pemetaan, inspeksi infrastruktur, wedding drone, dan sewa drone + pilot bersertifikat KNPU.' }}">
    <meta name="keywords" content="{{ $settings['seo_keywords'] ?? 'jasa drone Indonesia, sewa drone Jakarta, drone photography, aerial videography, pemetaan drone, drone wedding, pilot drone bersertifikat, foto udara, video drone profesional' }}">
    <meta name="robots" content="index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1">
    <meta name="author" content="Precious Drone">
    <link rel="canonical" href="{{ url('/') }}">

    {{-- ===== Open Graph (Facebook / WhatsApp share) ===== --}}
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url('/') }}">
    <meta property="og:site_name" content="Precious Drone">
    <meta property="og:locale" content="id_ID">
    <meta property="og:title" content="{{ $settings['seo_title'] ?? 'Precious Drone — Jasa Drone Profesional Indonesia' }}">
    <meta property="og:description" content="{{ $settings['seo_description'] ?? 'Layanan aerial photography, videography, pemetaan, dan sewa drone bersertifikat di Indonesia.' }}">
    <meta property="og:image" content="{{ $settings['seo_og_image'] ?? url('/og-image.jpg') }}">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="Precious Drone — Jasa Drone Profesional">

    {{-- ===== Twitter Card ===== --}}
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $settings['seo_title'] ?? 'Precious Drone — Jasa Drone Profesional Indonesia' }}">
    <meta name="twitter:description" content="{{ $settings['seo_description'] ?? 'Layanan aerial photography, videography, pemetaan, dan sewa drone bersertifikat di Indonesia.' }}">
    <meta name="twitter:image" content="{{ $settings['seo_og_image'] ?? url('/og-image.jpg') }}">

    {{-- ===== Geo / Local SEO ===== --}}
    <meta name="geo.region" content="ID-JK">
    <meta name="geo.placename" content="{{ $settings['contact_address'] ?? 'Jakarta, Indonesia' }}">

    {{-- ===== JSON-LD Structured Data ===== --}}
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "LocalBusiness",
        "name": "Precious Drone",
        "description": "{{ $settings['seo_description'] ?? 'Jasa drone profesional di Indonesia.' }}",
        "url": "{{ url('/') }}",
        "telephone": "{{ $settings['contact_phone'] ?? '' }}",
        "email": "{{ $settings['contact_email'] ?? '' }}",
        "address": {
            "@type": "PostalAddress",
            "streetAddress": "{{ $settings['contact_address'] ?? 'Jakarta Selatan' }}",
            "addressLocality": "Jakarta",
            "addressRegion": "DKI Jakarta",
            "addressCountry": "ID"
        },
        "openingHours": "{{ $settings['contact_hours'] ?? 'Mo-Sa 08:00-20:00' }}",
        "priceRange": "Rp 500.000 – Rp 5.000.000",
        "image": "{{ $settings['seo_og_image'] ?? url('/og-image.jpg') }}",
        "sameAs": [],
        "hasOfferCatalog": {
            "@type": "OfferCatalog",
            "name": "Layanan Drone",
            "itemListElement": [
                @foreach($services as $index => $service)
                {
                    "@type": "Offer",
                    "itemOffered": {
                        "@type": "Service",
                        "name": "{{ $service->title }}",
                        "description": "{{ addslashes($service->description) }}"
                    }
                }{{ !$loop->last ? ',' : '' }}
                @endforeach
            ]
        }
    }
    </script>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Montserrat:wght@700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        *,
        *::before,
        *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0
        }

        :root {
            --primary: #3b8fd4;
            --primary-dark: #2675b5;
            --primary-light: #deeef9;
            --bg: #ffffff;
            --bg-2: #f0f7fc;
            --bg-3: #ffffff;
            --bg-4: #e4f0fa;
            --text: #0d1f3c;
            --text-muted: #5a7a9a;
            --white: #ffffff;
        }

        html {
            scroll-behavior: smooth
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg);
            color: var(--text);
            line-height: 1.6;
            overflow-x: hidden
        }

        /* STICKY WHATSAPP */
        .wa-float {
            position: fixed;
            bottom: 2rem;
            right: 2rem;
            z-index: 9999;
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: .6rem;
        }
        .wa-bubble {
            background: #fff;
            border-radius: 12px;
            padding: .75rem 1rem;
            box-shadow: 0 8px 32px rgba(0,0,0,.14);
            font-size: .82rem;
            font-weight: 600;
            color: #0d2a45;
            white-space: nowrap;
            opacity: 0;
            transform: translateY(6px) scale(.97);
            transition: opacity .25s, transform .25s;
            pointer-events: none;
            max-width: 220px;
        }
        .wa-bubble span { color: #25d366; }
        .wa-float:hover .wa-bubble,
        .wa-float.show-bubble .wa-bubble {
            opacity: 1;
            transform: translateY(0) scale(1);
            pointer-events: auto;
        }
        .wa-btn {
            width: 58px;
            height: 58px;
            background: #25d366;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 1.6rem;
            text-decoration: none;
            box-shadow: 0 6px 24px rgba(37,211,102,.45);
            transition: transform .2s, box-shadow .2s;
            position: relative;
        }
        .wa-btn:hover {
            transform: scale(1.08);
            box-shadow: 0 10px 32px rgba(37,211,102,.55);
        }
        .wa-btn::before {
            content: '';
            position: absolute;
            inset: 0;
            border-radius: 50%;
            background: rgba(37,211,102,.3);
            animation: wa-pulse 2s ease-out infinite;
        }
        @keyframes wa-pulse {
            0%   { transform: scale(1);   opacity: .8; }
            100% { transform: scale(1.7); opacity: 0;  }
        }
        @media (max-width: 600px) {
            .wa-float { bottom: 1.25rem; right: 1.25rem; }
            .wa-btn   { width: 52px; height: 52px; font-size: 1.4rem; }
        }

        /* NAVBAR */
        nav {
            position: fixed;
            top: 0;
            width: 100%;
            z-index: 1000;
            padding: 1.25rem 0;
            transition: background .3s, box-shadow .3s
        }

        nav.scrolled {
            background: rgba(255, 255, 255, .95);
            backdrop-filter: blur(12px);
            box-shadow: 0 1px 20px rgba(59, 143, 212, .12)
        }

        .nav-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 2rem;
            display: flex;
            align-items: center;
            justify-content: space-between
        }

        .nav-logo {
            display: flex;
            align-items: center;
            gap: .6rem;
            text-decoration: none
        }

        .nav-logo-icon {
            width: 38px;
            height: 38px;
            background: var(--white);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            box-shadow: 0 2px 8px rgba(59, 143, 212, .2);
            transition: background .3s, box-shadow .3s
        }

        nav.scrolled .nav-logo-icon {
            background: var(--primary-light);
            box-shadow: 0 2px 8px rgba(59, 143, 212, .15)
        }

        .nav-logo-text {
            font-family: 'Montserrat', sans-serif;
            font-weight: 800;
            font-size: 1.25rem;
            color: var(--white);
            letter-spacing: -.5px
        }

        .nav-logo-text span {
            color: var(--primary-light)
        }

        nav.scrolled .nav-logo-text {
            color: var(--text)
        }

        nav.scrolled .nav-logo-text span {
            color: var(--primary)
        }

        .nav-links {
            display: flex;
            list-style: none;
            gap: 2.5rem
        }

        .nav-links a {
            text-decoration: none;
            color: rgba(255, 255, 255, .8);
            font-size: .9rem;
            font-weight: 500;
            transition: color .2s;
            position: relative
        }

        nav.scrolled .nav-links a {
            color: var(--text-muted)
        }

        .nav-links a::after {
            content: '';
            position: absolute;
            bottom: -4px;
            left: 0;
            width: 0;
            height: 2px;
            background: var(--primary);
            transition: width .3s
        }

        .nav-links a:hover,
        .nav-links a.active {
            color: var(--white)
        }

        nav.scrolled .nav-links a:hover,
        nav.scrolled .nav-links a.active {
            color: var(--primary)
        }

        .nav-links a:hover::after,
        .nav-links a.active::after {
            width: 100%
        }

        .nav-cta {
            background: var(--white) !important;
            color: var(--primary) !important;
            padding: .55rem 1.4rem;
            border-radius: 6px;
            font-weight: 700 !important
        }

        nav.scrolled .nav-cta {
            background: var(--primary) !important;
            color: var(--white) !important
        }

        .nav-cta::after {
            display: none !important
        }

        .hamburger {
            display: none;
            flex-direction: column;
            gap: 5px;
            cursor: pointer
        }

        .hamburger span {
            display: block;
            width: 24px;
            height: 2px;
            background: var(--white);
            border-radius: 2px
        }

        nav.scrolled .hamburger span {
            background: var(--text)
        }

        .nav-logo-icon img {
            width: 40px;
            height: 40px;
            object-fit: contain;
            background-color: #1060a0;
        }

        @media(max-width:900px) {
            .nav-logo-icon {
                width: 32px;
                height: 32px
            }

            .nav-logo-text {
                font-size: 1rem
            }

            .nav-links {
                display: none
            }

            .hamburger {
                display: flex
            }
        }

        /* HERO */
        #beranda {
            min-height: 100vh;
            display: flex;
            align-items: center;
            position: relative;
            overflow: hidden;
            background: linear-gradient(145deg, #1a568f 0%, #2b85c8 50%, #5cb3e8 100%)
        }

        .hero-bg {
            position: absolute;
            inset: 0;
            background: radial-gradient(ellipse 70% 60% at 65% 35%, rgba(255, 255, 255, .12) 0%, transparent 65%)
        }

        .hero-grid {
            position: absolute;
            inset: 0;
            background-image: linear-gradient(rgba(255, 255, 255, .05) 1px, transparent 1px), linear-gradient(90deg, rgba(255, 255, 255, .05) 1px, transparent 1px);
            background-size: 60px 60px;
            mask-image: radial-gradient(ellipse 80% 80% at 50% 50%, black 30%, transparent 100%)
        }

        .hero-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 8rem 2rem 4rem;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 4rem;
            align-items: center;
            position: relative;
            z-index: 1
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: .5rem;
            background: rgba(255, 255, 255, .15);
            border: 1px solid rgba(255, 255, 255, .35);
            color: var(--white);
            padding: .35rem 1rem;
            border-radius: 999px;
            font-size: .8rem;
            font-weight: 600;
            margin-bottom: 1.5rem
        }

        .hero-badge-dot {
            width: 6px;
            height: 6px;
            background: var(--white);
            border-radius: 50%;
            animation: pulse 1.8s ease-in-out infinite
        }

        @keyframes pulse {

            0%,
            100% {
                opacity: 1;
                transform: scale(1)
            }

            50% {
                opacity: .5;
                transform: scale(1.4)
            }
        }

        .hero-title {
            font-family: 'Montserrat', sans-serif;
            font-weight: 900;
            font-size: clamp(2.4rem, 4.5vw, 3.8rem);
            line-height: 1.1;
            color: var(--white);
            margin-bottom: 1.25rem;
            letter-spacing: -1px
        }

        .hero-title .accent {
            background: linear-gradient(135deg, #ffffff, #c8e8ff);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text
        }

        .hero-desc {
            font-size: 1.05rem;
            color: rgba(255, 255, 255, .8);
            margin-bottom: 2.5rem;
            line-height: 1.75;
            max-width: 480px
        }

        .hero-actions {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap
        }

        .btn-primary {
            display: inline-flex;
            align-items: center;
            gap: .5rem;
            background: var(--white);
            color: var(--primary);
            padding: .85rem 2rem;
            border-radius: 8px;
            font-weight: 700;
            font-size: .95rem;
            text-decoration: none;
            transition: background .2s, transform .15s, box-shadow .2s;
            box-shadow: 0 4px 20px rgba(0, 0, 0, .15)
        }

        .btn-primary:hover {
            background: #deeef9;
            transform: translateY(-2px);
            box-shadow: 0 8px 28px rgba(0, 0, 0, .2)
        }

        .btn-outline {
            display: inline-flex;
            align-items: center;
            gap: .5rem;
            border: 1.5px solid rgba(255, 255, 255, .5);
            color: var(--white);
            padding: .85rem 2rem;
            border-radius: 8px;
            font-weight: 600;
            font-size: .95rem;
            text-decoration: none;
            transition: border-color .2s, background .2s, transform .15s
        }

        .btn-outline:hover {
            border-color: var(--white);
            background: rgba(255, 255, 255, .12);
            transform: translateY(-2px)
        }

        .hero-stats {
            display: flex;
            gap: 2.5rem;
            margin-top: 3rem;
            padding-top: 2rem;
            border-top: 1px solid rgba(255, 255, 255, .18)
        }

        .stat-number {
            font-family: 'Montserrat', sans-serif;
            font-size: 1.8rem;
            font-weight: 900;
            color: var(--white)
        }

        .stat-label {
            font-size: .8rem;
            color: rgba(255, 255, 255, .7);
            margin-top: .1rem
        }

        .hero-visual {
            display: flex;
            align-items: center;
            justify-content: center
        }

        .drone-wrapper {
            position: relative;
            width: 380px;
            height: 380px
        }

        .drone-glow {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 260px;
            height: 260px;
            background: radial-gradient(circle, rgba(255, 255, 255, .18) 0%, transparent 70%);
            border-radius: 50%;
            animation: glow-pulse 3s ease-in-out infinite
        }

        @keyframes glow-pulse {

            0%,
            100% {
                transform: translate(-50%, -50%) scale(1)
            }

            50% {
                transform: translate(-50%, -50%) scale(1.15)
            }
        }

        .drone-svg {
            width: 100%;
            height: 100%;
            animation: float 4s ease-in-out infinite;
            filter: drop-shadow(0 20px 40px rgba(0, 0, 0, .15))
        }

        @keyframes float {

            0%,
            100% {
                transform: translateY(0)
            }

            50% {
                transform: translateY(-18px)
            }
        }

        .ring {
            position: absolute;
            border: 1px solid rgba(255, 255, 255, .2);
            border-radius: 50%;
            left: 50%;
            top: 50%;
            transform: translate(-50%, -50%);
            animation: ring-spin 12s linear infinite
        }

        .ring-1 {
            width: 320px;
            height: 320px
        }

        .ring-2 {
            width: 420px;
            height: 420px;
            animation-direction: reverse;
            animation-duration: 18s
        }

        @keyframes ring-spin {
            from {
                transform: translate(-50%, -50%) rotate(0deg)
            }

            to {
                transform: translate(-50%, -50%) rotate(360deg)
            }
        }

        /* SECTIONS */
        section {
            padding: 6rem 0
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 2rem
        }

        .section-tag {
            display: inline-flex;
            align-items: center;
            gap: .5rem;
            color: var(--primary);
            font-size: .8rem;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-bottom: .75rem
        }

        .section-tag::before {
            content: '';
            display: block;
            width: 20px;
            height: 2px;
            background: var(--primary);
            border-radius: 2px
        }

        .section-title {
            font-family: 'Montserrat', sans-serif;
            font-weight: 800;
            font-size: clamp(1.8rem, 3vw, 2.5rem);
            color: var(--text);
            margin-bottom: 1rem;
            letter-spacing: -.5px
        }

        .section-desc {
            color: var(--text-muted);
            font-size: 1rem;
            max-width: 540px;
            line-height: 1.75
        }

        /* LAYANAN */
        #layanan {
            background: var(--bg-2)
        }

        .services-header {
            margin-bottom: 3.5rem
        }

        .services-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1.5rem
        }

        .service-card {
            background: var(--bg-3);
            border: 1px solid #d6e8f5;
            border-radius: 16px;
            padding: 2rem;
            transition: border-color .3s, transform .3s, box-shadow .3s
        }

        .service-card:hover {
            border-color: var(--primary);
            transform: translateY(-4px);
            box-shadow: 0 12px 40px rgba(59, 143, 212, .12)
        }

        .service-icon {
            width: 52px;
            height: 52px;
            background: var(--primary-light);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1.25rem;
            font-size: 1.5rem
        }

        .service-title {
            font-weight: 700;
            font-size: 1.05rem;
            color: var(--text);
            margin-bottom: .6rem
        }

        .service-desc {
            font-size: .88rem;
            color: var(--text-muted);
            line-height: 1.65
        }

        .service-price {
            margin-top: 1.25rem;
            padding-top: 1.25rem;
            border-top: 1px solid #d6e8f5;
            font-size: .85rem;
            color: var(--primary);
            font-weight: 600
        }

        /* PORTOFOLIO */
        #portofolio {
            background: var(--bg)
        }

        .portfolio-header {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            margin-bottom: 3rem;
            flex-wrap: wrap;
            gap: 1rem
        }

        .portfolio-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            grid-template-rows: repeat(2, 1fr);
            gap: 1.25rem;
            grid-auto-rows: 280px
        }

        .portfolio-item.featured {
            grid-column: span 2;
            grid-row: span 2
        }

        .portfolio-item:not(.featured) {
            grid-column: span 1;
            grid-row: span 1
        }

        .portfolio-item {
            border-radius: 12px;
            overflow: hidden;
            background: var(--bg-2);
            border: 1px solid #d6e8f5;
            cursor: pointer
        }

        .portfolio-thumb {
            width: 100%;
            aspect-ratio: 16/10;
            background: var(--bg-4);
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden
        }

        .portfolio-item.featured .portfolio-thumb {
            aspect-ratio: unset;
            height: 100%;
            min-height: 340px
        }

        .portfolio-item.featured .portfolio-info {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: linear-gradient(to top, rgba(255,255,255,.98) 0%, rgba(255,255,255,.9) 60%, transparent 100%);
            padding: 1.5rem 1.25rem 1rem
        }

        .portfolio-thumb-bg {
            position: absolute;
            inset: 0;
            object-fit: cover;
            object-position: center
        }

        .portfolio-thumb-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(to top, rgba(27, 86, 143, .7) 0%, transparent 60%);
            opacity: 0;
            transition: opacity .3s;
            display: flex;
            align-items: center;
            justify-content: center
        }

        .portfolio-item:hover .portfolio-thumb-overlay {
            opacity: 1
        }

        .portfolio-play {
            width: 52px;
            height: 52px;
            background: rgba(255, 255, 255, .92);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            transform: scale(.8);
            transition: transform .3s
        }

        .portfolio-item:hover .portfolio-play {
            transform: scale(1)
        }

        .portfolio-play svg {
            width: 20px;
            height: 20px;
            fill: var(--primary);
            margin-left: 3px
        }

        .portfolio-drone-icon {
            position: relative;
            z-index: 1;
            font-size: 3rem;
            opacity: .2
        }

        .portfolio-item.featured .portfolio-drone-icon {
            font-size: 5rem
        }

        .portfolio-info {
            padding: 1rem 1.25rem
        }

        .portfolio-category {
            font-size: .72rem;
            font-weight: 600;
            color: var(--primary);
            letter-spacing: 1px;
            text-transform: uppercase;
            margin-bottom: .25rem
        }

        .portfolio-name {
            font-size: .92rem;
            font-weight: 600;
            color: var(--text)
        }

        /* TENTANG */
        #tentang {
            background: var(--bg-2)
        }

        .about-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 5rem;
            align-items: center
        }

        .about-visual {
            position: relative
        }

        .about-img-main {
            width: 100%;
            aspect-ratio: 4/3;
            background: var(--bg-4);
            border-radius: 16px;
            border: 1px solid #d6e8f5;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 6rem;
            position: relative;
            overflow: hidden
        }

        .about-img-main::before {
            content: '';
            position: absolute;
            inset: 0;
            background: radial-gradient(ellipse at center, rgba(59, 143, 212, .08) 0%, transparent 70%)
        }

        .about-badge-float {
            position: absolute;
            bottom: -1.5rem;
            right: -1.5rem;
            background: var(--primary);
            color: var(--white);
            border-radius: 12px;
            padding: 1rem 1.25rem;
            box-shadow: 0 8px 30px rgba(59, 143, 212, .35)
        }

        .about-badge-float .num {
            font-family: 'Montserrat', sans-serif;
            font-size: 2rem;
            font-weight: 900;
            line-height: 1
        }

        .about-badge-float .lbl {
            font-size: .72rem;
            font-weight: 600;
            opacity: .85;
            margin-top: 2px
        }

        .about-content .section-desc {
            max-width: 100%;
            margin-bottom: 1.5rem
        }

        .about-features {
            display: flex;
            flex-direction: column;
            gap: 1rem;
            margin-top: 2rem
        }

        .about-feature {
            display: flex;
            align-items: flex-start;
            gap: 1rem
        }

        .about-feature-icon {
            width: 40px;
            height: 40px;
            min-width: 40px;
            background: var(--primary-light);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem
        }

        .about-feature-text .title {
            font-weight: 600;
            font-size: .92rem;
            color: var(--text);
            margin-bottom: .2rem
        }

        .about-feature-text .desc {
            font-size: .82rem;
            color: var(--text-muted);
            line-height: 1.55
        }

        /* KONTAK */
        #kontak {
            background: var(--bg)
        }

        .contact-grid {
            display: grid;
            grid-template-columns: 1fr 1.4fr;
            gap: 4rem;
            align-items: start
        }

        .contact-info-title {
            font-family: 'Montserrat', sans-serif;
            font-size: 1.5rem;
            font-weight: 800;
            color: var(--text);
            margin-bottom: 1rem
        }

        .contact-info-desc {
            color: var(--text-muted);
            font-size: .9rem;
            line-height: 1.75;
            margin-bottom: 2rem
        }

        .contact-items {
            display: flex;
            flex-direction: column;
            gap: 1rem
        }

        .contact-item {
            display: flex;
            align-items: center;
            gap: 1rem
        }

        .contact-item-icon {
            width: 44px;
            height: 44px;
            min-width: 44px;
            background: var(--primary-light);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem
        }

        .contact-item-label {
            font-size: .75rem;
            color: var(--text-muted);
            margin-bottom: .1rem
        }

        .contact-item-value {
            font-size: .92rem;
            font-weight: 600;
            color: var(--text)
        }

        .contact-form {
            background: var(--bg-2);
            border: 1px solid #d6e8f5;
            border-radius: 20px;
            padding: 2.5rem
        }

        .form-group {
            margin-bottom: 1.25rem
        }

        .form-label {
            display: block;
            font-size: .82rem;
            font-weight: 600;
            color: var(--text-muted);
            margin-bottom: .5rem
        }

        .form-input,
        .form-select,
        .form-textarea {
            width: 100%;
            background: var(--white);
            border: 1.5px solid #c8dff0;
            border-radius: 8px;
            padding: .75rem 1rem;
            color: var(--text);
            font-family: 'Inter', sans-serif;
            font-size: .9rem;
            outline: none;
            transition: border-color .2s, box-shadow .2s
        }

        .form-input:focus,
        .form-select:focus,
        .form-textarea:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(59, 143, 212, .12)
        }

        .form-input::placeholder,
        .form-textarea::placeholder {
            color: #a0b8cc
        }

        .form-select option {
            background: var(--white);
            color: var(--text)
        }

        .form-textarea {
            min-height: 110px;
            resize: vertical
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem
        }

        .btn-submit {
            width: 100%;
            background: var(--primary);
            color: var(--white);
            border: none;
            padding: .9rem;
            border-radius: 8px;
            font-family: 'Inter', sans-serif;
            font-weight: 700;
            font-size: .95rem;
            cursor: pointer;
            transition: background .2s, transform .15s;
            margin-top: .5rem;
            box-shadow: 0 4px 20px rgba(59, 143, 212, .25)
        }

        .btn-submit:hover {
            background: var(--primary-dark);
            transform: translateY(-1px)
        }

        /* FOOTER */
        footer {
            background: #0d2a45;
            border-top: 1px solid rgba(59, 143, 212, .15);
            padding: 2.5rem 0
        }

        .footer-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 2rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 1rem
        }

        .footer-copy {
            font-size: .82rem;
            color: rgba(255, 255, 255, .55)
        }

        .footer-copy span {
            color: #7ec8f0
        }

        .footer-socials {
            display: flex;
            gap: 1rem
        }

        .footer-socials a {
            width: 36px;
            height: 36px;
            background: rgba(255, 255, 255, .07);
            border: 1px solid rgba(255, 255, 255, .12);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: .9rem;
            text-decoration: none;
            color: rgba(255, 255, 255, .5);
            transition: border-color .2s, color .2s, background .2s
        }

        .footer-socials a:hover {
            border-color: var(--primary);
            color: #7ec8f0;
            background: rgba(59, 143, 212, .15)
        }

        /* MOBILE */
        @media(max-width:900px) {
            .nav-links {
                display: none
            }

            .hamburger {
                display: flex
            }

            .nav-links.open {
                display: flex;
                flex-direction: column;
                position: fixed;
                top: 70px;
                left: 0;
                width: 100%;
                background: rgba(255, 255, 255, .98);
                backdrop-filter: blur(20px);
                padding: 2rem;
                gap: 1.5rem;
                border-bottom: 1px solid #d6e8f5
            }

            .nav-links.open a {
                color: var(--text-muted) !important
            }

            .nav-links.open a:hover,
            .nav-links.open a.active {
                color: var(--primary) !important
            }

            .hero-container {
                grid-template-columns: 1fr;
                text-align: center;
                gap: 2.5rem
            }

            .hero-desc {
                margin: 0 auto 2.5rem
            }

            .hero-actions {
                justify-content: center
            }

            .hero-stats {
                justify-content: center
            }

            .hero-visual {
                order: -1
            }

            .drone-wrapper {
                width: 260px;
                height: 260px
            }

            .services-grid {
                grid-template-columns: 1fr
            }

            .portfolio-grid {
                grid-template-columns: 1fr 1fr
            }

            .portfolio-item.featured {
                grid-column: span 2;
                grid-row: span 1
            }

            .portfolio-item.featured .portfolio-thumb {
                min-height: 220px
            }

            .about-grid {
                grid-template-columns: 1fr;
                gap: 3rem
            }

            .about-badge-float {
                bottom: -1rem;
                right: 1rem
            }

            .contact-grid {
                grid-template-columns: 1fr;
                gap: 2.5rem
            }
        }

        @media(max-width:560px) {
            .portfolio-grid {
                grid-template-columns: 1fr
            }

            .portfolio-item.featured {
                grid-column: span 1
            }

            .form-row {
                grid-template-columns: 1fr
            }
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <nav id="navbar">
        <div class="nav-container">
            <a href="#beranda" class="nav-logo">
                <div class="nav-logo-icon"><img src="logo.png" class="nav-logo-img" /></div>
                <span class="nav-logo-text">{{ $settings['brand_name'] ?? 'Precious Drone' }}</span>
            </a>
            <ul class="nav-links" id="navLinks">
                <li><a href="#beranda" class="active">Beranda</a></li>
                <li><a href="#portofolio">Portofolio</a></li>
                <li><a href="#tentang">Tentang Kami</a></li>
                <li><a href="#kontak" class="nav-cta">Kontak</a></li>
            </ul>
            <div class="hamburger" onclick="toggleMenu()">
                <span></span><span></span><span></span>
            </div>
        </div>
    </nav>

    <!-- HERO -->
    <section id="beranda">
        <div class="hero-bg"></div>
        <div class="hero-grid"></div>
        <div class="hero-container">
            <div class="hero-content">
                <div class="hero-badge">
                    <div class="hero-badge-dot"></div>
                    {{ $settings['hero_badge'] ?? 'Professional Drone Services' }}
                </div>
                <h1 class="hero-title">
                    {{ $settings['hero_title_1'] ?? 'Abadikan Momen' }}<br>dari <span class="accent">{{ $settings['hero_title_accent'] ?? 'Langit' }}</span> {{ $settings['hero_title_suffix'] ?? 'Terbaik' }}
                </h1>
                <p class="hero-desc">
                    {{ $settings['hero_desc'] ?? 'Precious Drone menghadirkan layanan drone profesional untuk berbagai kebutuhan Anda.' }}
                </p>
                <div class="hero-actions">
                    <a href="#kontak" class="btn-primary">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                            <path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07A19.5 19.5 0 013.07 9.8a19.79 19.79 0 01-3.07-8.63A2 2 0 012 1h3a2 2 0 012 1.72 12.84 12.84 0 00.7 2.81 2 2 0 01-.45 2.11L6.09 8.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45 12.84 12.84 0 002.81.7A2 2 0 0122 16.92z" />
                        </svg>
                        {{ $settings['hero_cta_primary'] ?? 'Pesan Sekarang' }}
                    </a>
                    <a href="#portofolio" class="btn-outline">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                            <polygon points="5 3 19 12 5 21 5 3" />
                        </svg>
                        {{ $settings['hero_cta_secondary'] ?? 'Lihat Portofolio' }}
                    </a>
                </div>
                <!-- <div class="hero-stats">
                    <div>
                        <div class="stat-number">{{ $settings['stat_1_number'] ?? '500+' }}</div>
                        <div class="stat-label">{{ $settings['stat_1_label'] ?? 'Proyek Selesai' }}</div>
                    </div>
                    <div>
                        <div class="stat-number">{{ $settings['stat_2_number'] ?? '50+' }}</div>
                        <div class="stat-label">{{ $settings['stat_2_label'] ?? 'Klien Puas' }}</div>
                    </div>
                    <div>
                        <div class="stat-number">{{ $settings['stat_3_number'] ?? '5' }}</div>
                        <div class="stat-label">{{ $settings['stat_3_label'] ?? 'Tahun Pengalaman' }}</div>
                    </div>
                </div> -->
            </div>
            <div class="hero-visual">
                <div class="drone-wrapper">
                    <div class="ring ring-1"></div>
                    <div class="ring ring-2"></div>
                    <div class="drone-glow"></div>
                    <svg class="drone-svg" viewBox="0 0 200 200" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <line x1="100" y1="100" x2="40" y2="50" stroke="#ffffff" stroke-width="4" stroke-linecap="round" />
                        <line x1="100" y1="100" x2="160" y2="50" stroke="#ffffff" stroke-width="4" stroke-linecap="round" />
                        <line x1="100" y1="100" x2="40" y2="150" stroke="#ffffff" stroke-width="4" stroke-linecap="round" />
                        <line x1="100" y1="100" x2="160" y2="150" stroke="#ffffff" stroke-width="4" stroke-linecap="round" />
                        <circle cx="40" cy="50" r="14" fill="rgba(255,255,255,.15)" stroke="#ffffff" stroke-width="2" />
                        <circle cx="160" cy="50" r="14" fill="rgba(255,255,255,.15)" stroke="#ffffff" stroke-width="2" />
                        <circle cx="40" cy="150" r="14" fill="rgba(255,255,255,.15)" stroke="#ffffff" stroke-width="2" />
                        <circle cx="160" cy="150" r="14" fill="rgba(255,255,255,.15)" stroke="#ffffff" stroke-width="2" />
                        <ellipse cx="40" cy="50" rx="22" ry="5" fill="rgba(255,255,255,0.7)" transform="rotate(-20 40 50)" />
                        <ellipse cx="40" cy="50" rx="22" ry="5" fill="rgba(255,255,255,0.5)" transform="rotate(70 40 50)" />
                        <ellipse cx="160" cy="50" rx="22" ry="5" fill="rgba(255,255,255,0.7)" transform="rotate(20 160 50)" />
                        <ellipse cx="160" cy="50" rx="22" ry="5" fill="rgba(255,255,255,0.5)" transform="rotate(110 160 50)" />
                        <ellipse cx="40" cy="150" rx="22" ry="5" fill="rgba(255,255,255,0.7)" transform="rotate(20 40 150)" />
                        <ellipse cx="40" cy="150" rx="22" ry="5" fill="rgba(255,255,255,0.5)" transform="rotate(110 40 150)" />
                        <ellipse cx="160" cy="150" rx="22" ry="5" fill="rgba(255,255,255,0.7)" transform="rotate(-20 160 150)" />
                        <ellipse cx="160" cy="150" rx="22" ry="5" fill="rgba(255,255,255,0.5)" transform="rotate(70 160 150)" />
                        <rect x="80" y="82" width="40" height="36" rx="8" fill="rgba(255,255,255,.18)" stroke="#ffffff" stroke-width="1.5" />
                        <circle cx="100" cy="118" r="8" fill="rgba(255,255,255,.1)" stroke="#ffffff" stroke-width="1.5" />
                        <circle cx="100" cy="118" r="4" fill="#ffffff" opacity="0.6" />
                        <circle cx="91" cy="88" r="3" fill="#ffffff" />
                    </svg>
                </div>
            </div>
        </div>
    </section>

    <!-- LISENSI KAMI -->
    <section id="lisensi">
        <div class="container">
            <div style="text-align:center;margin-bottom:3.5rem">
                <div class="section-tag" style="justify-content:center">{{ $settings['license_section_tag'] ?? 'Lisensi &amp; Sertifikasi' }}</div>
                <h2 class="section-title">{{ $settings['license_section_title'] ?? 'Lisensi Kami' }}</h2>
                <p class="section-desc" style="margin:0 auto">{{ $settings['license_section_desc'] ?? '' }}</p>
            </div>
            <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:1.5rem">
                @forelse($licenses as $license)
                <div style="background:var(--bg-3);border:1px solid #d6e8f5;border-radius:16px;padding:2rem;text-align:center;transition:transform .3s,box-shadow .3s" onmouseover="this.style.transform='translateY(-4px)';this.style.boxShadow='0 12px 40px rgba(59,143,212,.12)'" onmouseout="this.style.transform='translateY(0)';this.style.boxShadow=''">
                    <div style="font-size:2.8rem;margin-bottom:1rem;color:var(--primary)"><i class="{{ $license->icon }}"></i></div>
                    <div style="font-weight:700;color:var(--text);margin-bottom:.5rem;font-size:.95rem">{{ $license->title }}</div>
                    <div style="font-size:.82rem;color:var(--text-muted);line-height:1.6">{{ $license->description }}</div>
                </div>
                @empty
                <div style="grid-column:1/-1;text-align:center;color:var(--text-muted)">Belum ada data lisensi.</div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- LAYANAN -->
    <section id="layanan">
        <div class="container">
            <div class="services-header">
                <div class="section-tag">{{ $settings['service_section_tag'] ?? 'Layanan Kami' }}</div>
                <h2 class="section-title">{{ $settings['service_section_title'] ?? 'Paket yang Kami Tawarkan' }}</h2>
                <p class="section-desc">{{ $settings['service_section_desc'] ?? '' }}</p>
            </div>
            <div class="services-grid">
                @forelse($services as $service)
                <div class="service-card">
                    <div class="service-icon"><i class="{{ $service->icon }}"></i></div>
                    <div class="service-title">{{ $service->title }}</div>
                    <div class="service-desc">{{ $service->description }}</div>
                    @if($service->price)
                    <div class="service-price">{{ $service->price }}</div>
                    @endif
                </div>
                @empty
                <div style="grid-column:1/-1;text-align:center;color:var(--text-muted)">Belum ada layanan.</div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- PORTOFOLIO -->
    <section id="portofolio">
        <div class="container">
            <div class="portfolio-header">
                <div>
                    <div class="section-tag">{{ $settings['portfolio_section_tag'] ?? 'Portofolio' }}</div>
                    <h2 class="section-title">{{ $settings['portfolio_section_title'] ?? 'Hasil Karya Terbaik Kami' }}</h2>
                </div>
                <a href="#kontak" class="btn-outline" style="white-space:nowrap;font-size:.85rem;padding:.65rem 1.4rem;border-color:#c8dff0;color:var(--primary);">Lihat Semua &rarr;</a>
            </div>
            <div class="portfolio-grid">
                @forelse($portfolio as $item)
                @php
                    $ytUrl = $item->youtube_url ?? null;
                    $ytId  = null;
                    if ($ytUrl) preg_match('/(?:v=|youtu\.be\/)([a-zA-Z0-9_-]{11})/', $ytUrl, $ytMatch);
                    if (!empty($ytMatch[1])) $ytId = $ytMatch[1];
                    $linkTarget = $ytUrl ?: '#kontak';
                    $catName = $item->category?->name ?? $item->category ?? '';
                @endphp
                <div class="portfolio-item {{ $item->is_featured ? 'featured' : '' }}">
                    <a href="{{ $linkTarget }}" {{ $ytUrl ? 'target="_blank" rel="noopener"' : '' }} style="display:contents;text-decoration:none">
                        <div class="portfolio-thumb">
                            <div class="portfolio-thumb-bg" data-bg-from="{{ $item->bg_from ?? '#000' }}" data-bg-to="{{ $item->bg_to ?? '#fff' }}"></div>
                            @if($ytId)
                            <img src="https://img.youtube.com/vi/{{ $ytId }}/hqdefault.jpg"
                                 style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover;opacity:.6;z-index:0" alt="{{ $item->name }}">
                            @endif
                            @if($item->is_featured)
                            <i class="{{ $item->icon }}" style="position:relative;z-index:1;font-size:3rem;opacity:.15"></i>
                            @else
                            <div class="portfolio-drone-icon"><i class="{{ $item->icon }}"></i></div>
                            @endif
                            <div class="portfolio-thumb-overlay">
                                <div class="portfolio-play">
                                    @if($ytUrl)
                                    <i class="fab fa-youtube" style="font-size:1.5rem"></i>
                                    @else
                                    <svg viewBox="0 0 24 24"><polygon points="5 3 19 12 5 21 5 3" /></svg>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </a>
                    <div class="portfolio-info">
                        <div class="portfolio-category">{{ $catName }}</div>
                        <div class="portfolio-name">
                            {{ $item->name }}
                            @if($ytUrl)
                            <a href="{{ $ytUrl }}" target="_blank" rel="noopener" style="margin-left:.4rem;color:#ff0000;font-size:.85rem" title="Tonton di YouTube"><i class="fab fa-youtube"></i></a>
                            @endif
                        </div>
                    </div>
                </div>
                @empty
                <div style="grid-column:1/-1;text-align:center;color:var(--text-muted)">Belum ada item portofolio.</div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- TENTANG KAMI -->
    <section id="tentang">
        <div class="container">
            <div class="about-grid">
                <div class="about-visual">
                    <div class="about-img-main"><i class="fas fa-helicopter"></i></div>
                    <div class="about-badge-float">
                        <div class="num">{{ $settings['about_badge_number'] ?? '5+' }}</div>
                        <div class="lbl">{{ $settings['about_badge_label'] ?? 'Tahun Pengalaman' }}</div>
                    </div>
                </div>
                <div class="about-content">
                    <div class="section-tag">{{ $settings['about_section_tag'] ?? 'Tentang Kami' }}</div>
                    <h2 class="section-title">{{ $settings['about_title'] ?? 'Tentang Precious Drone' }}</h2>
                    <p class="section-desc">{{ $settings['about_desc_1'] ?? '' }}</p>
                    <p class="section-desc">{{ $settings['about_desc_2'] ?? '' }}</p>
                    <div class="about-features">
                        @for($i = 1; $i <= 4; $i++)
                        @php $fi = $i; @endphp
                        <div class="about-feature">
                            <div class="about-feature-icon"><i class="{{ $settings['feature_'.$fi.'_icon'] ?? 'fas fa-check' }}"></i></div>
                            <div class="about-feature-text">
                                <div class="title">{{ $settings['feature_'.$fi.'_title'] ?? '' }}</div>
                                <div class="desc">{{ $settings['feature_'.$fi.'_desc'] ?? '' }}</div>
                            </div>
                        </div>
                        @endfor
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- KONTAK -->
    <section id="kontak">
        <div class="container">
            <div style="text-align:center;margin-bottom:3.5rem">
                <div class="section-tag" style="justify-content:center">{{ $settings['contact_section_tag'] ?? 'Kontak' }}</div>
                <h2 class="section-title">{{ $settings['contact_section_title'] ?? 'Hubungi Kami' }}</h2>
                <p class="section-desc" style="margin:0 auto">{{ $settings['contact_section_desc'] ?? '' }}</p>
            </div>
            <div class="contact-grid">
                <div>
                    <h3 class="contact-info-title">{{ $settings['contact_collab_title'] ?? 'Mari Berkolaborasi!' }}</h3>
                    <p class="contact-info-desc">{{ $settings['contact_collab_desc'] ?? '' }}</p>
                    <div class="contact-items">
                        <div class="contact-item">
                            <div class="contact-item-icon"><i class="fas fa-location-dot"></i></div>
                            <div>
                                <div class="contact-item-label">Lokasi</div>
                                <div class="contact-item-value">{{ $settings['contact_address'] ?? 'Jakarta, Indonesia' }}</div>
                            </div>
                        </div>
                        <div class="contact-item">
                            <div class="contact-item-icon"><i class="fas fa-mobile"></i></div>
                            <div>
                                <div class="contact-item-label">WhatsApp</div>
                                <div class="contact-item-value">{{ $settings['contact_phone'] ?? '-' }}</div>
                            </div>
                        </div>
                        <div class="contact-item">
                            <div class="contact-item-icon"><i class="fas fa-envelope"></i></div>
                            <div>
                                <div class="contact-item-label">Email</div>
                                <div class="contact-item-value">{{ $settings['contact_email'] ?? '-' }}</div>
                            </div>
                        </div>
                        <div class="contact-item">
                            <div class="contact-item-icon"><i class="fas fa-clock"></i></div>
                            <div>
                                <div class="contact-item-label">Jam Operasional</div>
                                <div class="contact-item-value">{{ $settings['contact_hours'] ?? '-' }}</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="contact-form">
                    <form onsubmit="handleSubmit(event)">
                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label">Nama Lengkap</label>
                                <input type="text" class="form-input" placeholder="John Doe" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Nomor WhatsApp</label>
                                <input type="tel" class="form-input" placeholder="+62 8xx xxxx xxxx" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-input" placeholder="kamu@email.com">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Jenis Layanan</label>
                            <select class="form-select" required>
                                <option value="" disabled selected>Pilih layanan...</option>
                                <option>Videografi Udara</option>
                                <option>Fotografi Udara</option>
                                <option>Wedding &amp; Event</option>
                                <option>Inspeksi &amp; Survey</option>
                                <option>Pemetaan (Mapping)</option>
                                <option>Sewa Drone + Pilot</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Pesan / Detail Proyek</label>
                            <textarea class="form-textarea" placeholder="Ceritakan detail proyek Anda: lokasi, tanggal, durasi, dll..."></textarea>
                        </div>
                        <button type="submit" class="btn-submit">Kirim Pesan &rarr;</button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- STICKY WHATSAPP -->
    @php
        $waPhone = preg_replace('/[^0-9]/', '', $settings['contact_phone'] ?? '6281234567890');
        // convert leading 0 to 62 (Indonesia)
        if (str_starts_with($waPhone, '0')) $waPhone = '62' . substr($waPhone, 1);
        $waMsg = rawurlencode('Halo Precious Drone, saya ingin menanyakan tentang layanan drone Anda.');
        $waUrl = 'https://wa.me/' . $waPhone . '?text=' . $waMsg;
    @endphp
    <div class="wa-float" id="waFloat">
        <div class="wa-bubble">
            <span><i class="fab fa-whatsapp"></i> Tanya kami!</span><br>
            Konsultasi gratis sekarang.
        </div>
        <a href="{{ $waUrl }}" class="wa-btn" target="_blank" rel="noopener" aria-label="Chat WhatsApp Precious Drone"
           onclick="document.querySelector('.wa-float').classList.toggle('show-bubble'); return true;">
            <i class="fab fa-whatsapp"></i>
        </a>
    </div>

    <!-- FOOTER -->
    <footer>
        <div class="footer-container">
            <div class="footer-copy">
                {!! str_replace('{year}', date('Y'), $settings['footer_copyright'] ?? '© {year} <span>'.($settings['brand_name'] ?? 'Precious Drone').'</span>. All rights reserved.') !!}
            </div>
            <div class="footer-socials">
                @if(!empty($settings['social_instagram']))
                <a href="{{ $settings['social_instagram'] }}" target="_blank" rel="noopener" title="Instagram"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="2" width="20" height="20" rx="5" /><path d="M16 11.37A4 4 0 1112.63 8 4 4 0 0116 11.37z" /><line x1="17.5" y1="6.5" x2="17.51" y2="6.5" /></svg></a>
                @endif
                @if(!empty($settings['social_youtube']))
                <a href="{{ $settings['social_youtube'] }}" target="_blank" rel="noopener" title="YouTube"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22.54 6.42a2.78 2.78 0 00-1.95-1.96C18.88 4 12 4 12 4s-6.88 0-8.59.46a2.78 2.78 0 00-1.95 1.96A29 29 0 001 12a29 29 0 00.46 5.58A2.78 2.78 0 003.41 19.6C5.12 20 12 20 12 20s6.88 0 8.59-.46a2.78 2.78 0 001.95-1.95A29 29 0 0023 12a29 29 0 00-.46-5.58z" /><polygon points="9.75 15.02 15.5 12 9.75 8.98 9.75 15.02" /></svg></a>
                @endif
                @if(!empty($settings['social_tiktok']))
                <a href="{{ $settings['social_tiktok'] }}" target="_blank" rel="noopener" title="TikTok"><svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M19.59 6.69a4.83 4.83 0 01-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 01-2.88 2.5 2.89 2.89 0 01-2.89-2.89 2.89 2.89 0 012.89-2.89c.28 0 .54.04.79.1V9.01a6.34 6.34 0 106.34 6.34V8.69a8.16 8.16 0 004.77 1.52V6.74a4.85 4.85 0 01-1-.05z" /></svg></a>
                @endif
                @php
                    $waFooter = $settings['social_whatsapp'] ?? '';
                    if (!$waFooter && !empty($settings['contact_phone'])) {
                        $waN = preg_replace('/[^0-9]/', '', $settings['contact_phone']);
                        if (str_starts_with($waN, '0')) $waN = '62'.substr($waN,1);
                        $waFooter = 'https://wa.me/'.$waN;
                    }
                @endphp
                @if($waFooter)
                <a href="{{ $waFooter }}" target="_blank" rel="noopener" title="WhatsApp"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 11.5a8.38 8.38 0 01-.9 3.8 8.5 8.5 0 01-7.6 4.7 8.38 8.38 0 01-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 01-.9-3.8 8.5 8.5 0 014.7-7.6 8.38 8.38 0 013.8-.9h.5a8.48 8.48 0 018 8v.5z" /></svg></a>
                @endif
            </div>
        </div>
    </footer>

    <script>
        document.querySelectorAll('.portfolio-thumb-bg').forEach(el => {
            el.style.background = 'linear-gradient(135deg,' + el.dataset.bgFrom + ',' + el.dataset.bgTo + ')';
        });

        const navbar = document.getElementById('navbar');
        window.addEventListener('scroll', () => {
            navbar.classList.toggle('scrolled', window.scrollY > 40);
        });

        function toggleMenu() {
            document.getElementById('navLinks').classList.toggle('open');
        }
        document.querySelectorAll('.nav-links a').forEach(l => l.addEventListener('click', () => document.getElementById('navLinks').classList.remove('open')));
        const sects = document.querySelectorAll('section[id]');
        const navLinks = document.querySelectorAll('.nav-links a');
        window.addEventListener('scroll', () => {
            let cur = '';
            sects.forEach(s => {
                if (window.scrollY >= s.offsetTop - 120) cur = s.id;
            });
            navLinks.forEach(l => {
                l.classList.remove('active');
                if (l.getAttribute('href') === '#' + cur) l.classList.add('active');
            });
        });

        function handleSubmit(e) {
            e.preventDefault();
            const btn = e.target.querySelector('.btn-submit');
            const orig = btn.innerHTML;
            btn.innerHTML = '&#10003; Pesan Terkirim!';
            btn.style.background = '#22c55e';
            setTimeout(() => {
                btn.innerHTML = orig;
                btn.style.background = '';
                e.target.reset();
            }, 3000);
        }

        // WhatsApp bubble: show on load after 2s, hide on click outside
        setTimeout(() => document.querySelector('.wa-float')?.classList.add('show-bubble'), 2000);
        document.addEventListener('click', e => {
            const wa = document.querySelector('.wa-float');
            if (wa && !wa.contains(e.target)) wa.classList.remove('show-bubble');
        });
    </script>
</body>

</html>