<!DOCTYPE html>
<html lang="es" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="AxSoft SYSTEM - Agencia de desarrollo web, tiendas virtuales, facturación electrónica y correos corporativos en Perú. Impulsamos tu negocio al mundo digital.">
    <meta name="keywords" content="desarrollo web Perú, tiendas virtuales, facturación electrónica, correos corporativos, software a medida, AxSoft SYSTEM">
    <meta name="author" content="AxSoft SYSTEM">
    <title>AxSoft SYSTEM | Agencia de Desarrollo Web y Soluciones Digitales en Perú</title>
    
    <!-- Favicon -->
    <link rel="shortcut icon" href="assets/images/logo2.png" type="image/png">
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Google Fonts: Plus Jakarta Sans & Caveat -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Caveat:wght@400;600;700&family=Plus+Jakarta+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,400&display=swap" rel="stylesheet">
    
    <!-- Lucide Icons CDN -->
    <script src="https://unpkg.com/lucide@latest"></script>
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                        handwritten: ['"Caveat"', 'cursive'],
                    },
                    colors: {
                        mint: {
                            DEFAULT: '#00e599',
                            dark: '#00c784',
                            glow: 'rgba(0, 229, 153, 0.45)',
                        },
                        darkbg: '#06110f',
                    }
                }
            }
        }
    </script>

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #06110f;
            color: #ffffff;
            margin: 0;
            padding: 0;
            overflow-x: hidden;
        }

        .font-handwritten {
            font-family: 'Caveat', cursive;
        }

        /* Ambient Hero Gradient Background */
        .hero-ambient-bg {
            background-color: #06110f;
            background-image:
                radial-gradient(circle at 74% 46%, rgba(0, 229, 153, 0.14) 0%, rgba(12, 42, 34, 0.52) 30%, rgba(6, 17, 15, 0.96) 66%, #06110f 100%),
                radial-gradient(circle at 18% 20%, rgba(0, 229, 153, 0.05) 0%, transparent 45%);
        }

        /* =========================================================
           HERO ENTRANCE & SHIMMER ANIMATIONS (inspirado en video)
           ========================================================= */
        @keyframes heroFadeUp {
            from {
                opacity: 0;
                transform: translateY(22px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes heroShimmer {
            0% { transform: translateX(-140%) skewX(-20deg); }
            45%, 100% { transform: translateX(260%) skewX(-20deg); }
        }

        @keyframes heroStageIn {
            from {
                opacity: 0;
                transform: translateY(26px) scale(0.96);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        @keyframes heroCardEmergeRight {
            from {
                opacity: 0;
                transform: translate(-36px, 16px) scale(0.9);
            }
            to {
                opacity: 1;
                transform: translate(0, 0) scale(1);
            }
        }

        @keyframes heroCardEmergeLeft {
            from {
                opacity: 0;
                transform: translate(32px, 18px) scale(0.9);
            }
            to {
                opacity: 1;
                transform: translate(0, 0) scale(1);
            }
        }

        @keyframes heroFloatA {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-9px); }
        }

        @keyframes heroFloatB {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(8px); }
        }

        @keyframes heroOrbFloat {
            0%, 100% { transform: translate(0, 0); }
            50% { transform: translate(0, -10px); }
        }

        /* Auto-scroll suave dentro de la pantalla de la laptop */
        @keyframes heroLaptopScroll {
            0%, 14% { transform: translateY(0%); }
            34%, 48% { transform: translateY(-33.5%); }
            68%, 84% { transform: translateY(-64%); }
            96%, 100% { transform: translateY(0%); }
        }

        /* Auto-scroll sincronizado dentro del celular */
        @keyframes heroPhoneScroll {
            0%, 16% { transform: translateY(0%); }
            38%, 52% { transform: translateY(-34%); }
            72%, 86% { transform: translateY(-62%); }
            97%, 100% { transform: translateY(0%); }
        }

        .hero-anim-up {
            opacity: 0;
            animation: heroFadeUp 0.72s cubic-bezier(0.22, 1, 0.36, 1) forwards;
        }
        .hero-delay-1 { animation-delay: 0.06s; }
        .hero-delay-2 { animation-delay: 0.18s; }
        .hero-delay-3 { animation-delay: 0.30s; }
        .hero-delay-4 { animation-delay: 0.42s; }
        .hero-delay-5 { animation-delay: 0.54s; }
        .hero-delay-6 { animation-delay: 0.66s; }
        .hero-delay-7 { animation-delay: 0.78s; }

        .hero-shimmer-wrap {
            position: relative;
            overflow: hidden;
        }
        .hero-shimmer-wrap::after {
            content: "";
            position: absolute;
            inset: 0;
            width: 45%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.35), transparent);
            transform: translateX(-140%) skewX(-20deg);
            animation: heroShimmer 3.8s ease-in-out infinite;
            pointer-events: none;
        }

        .hero-stage {
            opacity: 0;
            animation: heroStageIn 0.85s cubic-bezier(0.22, 1, 0.36, 1) 0.2s forwards;
        }

        /* Fundido radial suave del margen vacío hacia el fondo #06110f (conserva 100% del podio y sombras) */
        .hero-studio-cutout {
            -webkit-mask-image: radial-gradient(ellipse 48% 44% at 50% 54%, black 74%, transparent 100%);
            mask-image: radial-gradient(ellipse 48% 44% at 50% 54%, black 74%, transparent 100%);
        }

        .hero-screen-quad {
            position: absolute;
            top: 0;
            left: 0;
            width: 440px;
            height: 280px;
            transform-origin: 0 0;
            overflow: hidden;
            border-radius: 5px;
            background: #06110f;
            z-index: 10;
            will-change: transform;
        }

        .hero-mini-plane {
            transform: perspective(1000px) rotateY(354deg) rotateX(7deg) rotateZ(2.2deg) skewX(357deg);
            transform-origin: left center;
        }

        .hero-phone-overlay {
            position: absolute;
            left: 61.8%;
            top: 51.7%;
            width: 9.9%;
            height: 18.2%;
            z-index: 20;
            border-radius: 11px;
            padding: 2.5px;
            background: linear-gradient(145deg, #253331 0%, #0d1514 100%);
            box-shadow: 0 10px 24px rgba(0, 0, 0, 0.65), inset 0 0 0 1px rgba(255, 255, 255, 0.14);
        }

        .hero-laptop-track {
            animation: heroLaptopScroll 14s cubic-bezier(0.45, 0.05, 0.55, 0.95) infinite;
            will-change: transform;
        }

        .hero-phone-track {
            animation: heroPhoneScroll 14s cubic-bezier(0.45, 0.05, 0.55, 0.95) infinite;
            will-change: transform;
        }

        .hero-stage:hover .hero-laptop-track,
        .hero-stage:hover .hero-phone-track {
            animation-play-state: paused;
        }

        .hero-card-right {
            opacity: 0;
            animation:
                heroCardEmergeRight 0.85s cubic-bezier(0.22, 1, 0.36, 1) 0.75s forwards,
                heroFloatA 5.4s ease-in-out 1.6s infinite;
        }

        .hero-card-left {
            opacity: 0;
            animation:
                heroCardEmergeLeft 0.85s cubic-bezier(0.22, 1, 0.36, 1) 1.05s forwards,
                heroFloatB 6.2s ease-in-out 1.9s infinite;
        }

        .hero-orb-1 {
            animation: heroOrbFloat 4.8s ease-in-out infinite;
        }
        .hero-orb-2 {
            animation: heroOrbFloat 6s ease-in-out 1.2s infinite;
        }

        @media (prefers-reduced-motion: reduce) {
            .hero-anim-up,
            .hero-stage,
            .hero-card-right,
            .hero-card-left {
                opacity: 1 !important;
                animation: none !important;
                transform: none !important;
            }
            .hero-laptop-track,
            .hero-phone-track,
            .hero-orb-1,
            .hero-orb-2,
            .hero-shimmer-wrap::after {
                animation: none !important;
            }
            .hero-stage-inner {
                transition: none !important;
                transform: none !important;
            }
        }

        p, li { text-wrap: pretty; }
        h1, h2, h3 { text-wrap: balance; }

        /* Glassmorphism Navigation */
        .header-glass {
            background: rgba(6, 17, 15, 0.88);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
        }

        /* Smooth scrollbar */
        ::-webkit-scrollbar {
            width: 7px;
        }
        ::-webkit-scrollbar-track {
            background: #06110f;
        }
        ::-webkit-scrollbar-thumb {
            background: #192a25;
            border-radius: 4px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #00e599;
        }

        /* Artwork blend styling */
        .hero-artwork-img {
            filter: drop-shadow(-10px 20px 30px rgba(0, 0, 0, 0.65));
            mask-image: linear-gradient(to right, transparent 0%, black 7%, black 100%);
            -webkit-mask-image: linear-gradient(to right, transparent 0%, black 7%, black 100%);
        }

        /* Client logo grayscale to color */
        .client-logo {
            filter: grayscale(100%) brightness(1.2);
            opacity: 0.75;
            transition: all 0.3s ease;
        }
        .client-logo:hover {
            filter: grayscale(0%) brightness(1);
            opacity: 1;
            transform: scale(1.05);
        }

        /* Tarjetas Bento con muescas cóncavas para Blog & Novedades */
        .blog-tab-notch {
            position: absolute;
            top: 0;
            left: 0;
            background: #ffffff;
            padding: 4px 24px 12px 6px;
            border-bottom-right-radius: 22px;
            z-index: 20;
        }
        .blog-tab-notch::before {
            content: "";
            position: absolute;
            bottom: -22px;
            left: 0;
            width: 22px;
            height: 22px;
            background: radial-gradient(circle at 100% 100%, transparent 22px, #ffffff 22.5px);
            pointer-events: none;
        }
        .blog-tab-notch::after {
            content: "";
            position: absolute;
            top: 0;
            right: -22px;
            width: 22px;
            height: 22px;
            background: radial-gradient(circle at 100% 100%, transparent 22px, #ffffff 22.5px);
            pointer-events: none;
        }

        .blog-cta-notch {
            position: absolute;
            bottom: 0;
            right: 0;
            background: #ffffff;
            padding: 10px 2px 2px 14px;
            border-top-left-radius: 24px;
            z-index: 20;
        }
        .blog-cta-notch::before {
            content: "";
            position: absolute;
            top: -22px;
            right: 0;
            width: 22px;
            height: 22px;
            background: radial-gradient(circle at 0 0, transparent 22px, #ffffff 22.5px);
            pointer-events: none;
        }
        .blog-cta-notch::after {
            content: "";
            position: absolute;
            bottom: 0;
            left: -22px;
            width: 22px;
            height: 22px;
            background: radial-gradient(circle at 0 0, transparent 22px, #ffffff 22.5px);
            pointer-events: none;
        }

        /* Tarjetas Bento con muescas cóncavas para Nuestros Servicios */
        .service-tab-notch {
            position: absolute;
            top: 0;
            left: 0;
            background: #ffffff;
            padding: 2px 22px 12px 2px;
            border-bottom-right-radius: 22px;
            z-index: 20;
        }
        .service-tab-notch::before {
            content: "";
            position: absolute;
            bottom: -22px;
            left: 0;
            width: 22px;
            height: 22px;
            background: radial-gradient(circle at 100% 100%, transparent 22px, #ffffff 22.5px);
            pointer-events: none;
        }
        .service-tab-notch::after {
            content: "";
            position: absolute;
            top: 0;
            right: -22px;
            width: 22px;
            height: 22px;
            background: radial-gradient(circle at 100% 100%, transparent 22px, #ffffff 22.5px);
            pointer-events: none;
        }

        .service-cta-notch {
            position: absolute;
            bottom: 0;
            right: 0;
            background: #ffffff;
            padding: 10px 2px 2px 14px;
            border-top-left-radius: 24px;
            z-index: 20;
        }
        .service-cta-notch::before {
            content: "";
            position: absolute;
            top: -22px;
            right: 0;
            width: 22px;
            height: 22px;
            background: radial-gradient(circle at 0 0, transparent 22px, #ffffff 22.5px);
            pointer-events: none;
        }
        .service-cta-notch::after {
            content: "";
            position: absolute;
            bottom: 0;
            left: -22px;
            width: 22px;
            height: 22px;
            background: radial-gradient(circle at 0 0, transparent 22px, #ffffff 22.5px);
            pointer-events: none;
        }

        /* Tarjetas Bento con muescas cóncavas para Blog & Novedades */
        .blog-tab-notch {
            position: absolute;
            top: 0;
            left: 0;
            background: #ffffff;
            padding: 4px 24px 12px 6px;
            border-bottom-right-radius: 22px;
            z-index: 20;
        }
        .blog-tab-notch::before {
            content: "";
            position: absolute;
            bottom: -22px;
            left: 0;
            width: 22px;
            height: 22px;
            background: radial-gradient(circle at 100% 100%, transparent 22px, #ffffff 22.5px);
            pointer-events: none;
        }
        .blog-tab-notch::after {
            content: "";
            position: absolute;
            top: 0;
            right: -22px;
            width: 22px;
            height: 22px;
            background: radial-gradient(circle at 100% 100%, transparent 22px, #ffffff 22.5px);
            pointer-events: none;
        }

        .blog-cta-notch {
            position: absolute;
            bottom: 0;
            right: 0;
            background: #ffffff;
            padding: 10px 2px 2px 14px;
            border-top-left-radius: 24px;
            z-index: 20;
        }
        .blog-cta-notch::before {
            content: "";
            position: absolute;
            top: -22px;
            right: 0;
            width: 22px;
            height: 22px;
            background: radial-gradient(circle at 0 0, transparent 22px, #ffffff 22.5px);
            pointer-events: none;
        }
        .blog-cta-notch::after {
            content: "";
            position: absolute;
            bottom: 0;
            left: -22px;
            width: 22px;
            height: 22px;
            background: radial-gradient(circle at 0 0, transparent 22px, #ffffff 22.5px);
            pointer-events: none;
        }
    </style>
</head>
<body class="selection:bg-mint selection:text-black">

    <?php include 'includes/header.php'; ?>


    <!-- ========================================================================= -->
    <!-- 2. HERO SECTION -->
    <!-- ========================================================================= -->
    <section id="home" class="relative pt-28 pb-20 md:pt-36 md:pb-24 hero-ambient-bg overflow-hidden min-h-[680px] flex items-center">
        
        <div class="max-w-[1300px] mx-auto px-6 lg:px-12 relative z-10 w-full">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-8 items-center">
                
                <!-- Left Column: Copy & Actions (col-span 6) -->
                <div class="lg:col-span-6 space-y-6 z-20">
                    
                    <!-- Main Headline -->
                    <h1 class="text-4xl sm:text-5xl lg:text-[54px] font-bold text-white tracking-tight leading-[1.14] text-balance">
                        Web, tienda virtual y facturación SUNAT <span class="text-mint">con un solo proveedor.</span>
                    </h1>

                    <!-- Paragraph description -->
                    <p class="text-gray-300 text-base max-w-[480px] leading-relaxed">
                        En <strong>AxSoft SYSTEM</strong> creamos páginas web, tiendas virtuales, facturación electrónica y correos corporativos para que tu negocio venda y facture en línea.
                    </p>

                    <!-- CTAs -->
                    <div class="flex flex-col sm:flex-row sm:flex-wrap sm:items-center gap-3 sm:gap-4 pt-2">
                        <!-- Primary Button: Escribir por WhatsApp -->
                        <a href="https://wa.me/51957399289?text=Hola%20AxSoft,%20deseo%20informaci%C3%B3n%20sobre%20sus%20servicios" target="_blank" rel="noopener noreferrer" aria-label="Escribir por WhatsApp (se abre en una pestaña nueva)" class="hero-shimmer-wrap inline-flex items-center justify-center gap-2.5 px-7 py-3 rounded-full bg-mint hover:bg-mint-dark text-black font-bold text-[14px] tracking-wide shadow-[0_8px_24px_rgba(0,229,153,0.25)] hover:-translate-y-0.5 transition-[background-color,transform] duration-200 motion-reduce:transition-none motion-reduce:hover:transform-none">
                            <span>WhatsApp</span>
                            <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" class="w-4 h-4"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>
                        </a>

                        <!-- Secondary Button: Ver Servicios -->
                        <a href="#services" class="inline-flex items-center justify-center gap-2 px-7 py-3 rounded-full border border-white/20 hover:border-mint text-white hover:text-mint font-medium text-[14px] transition-colors">
                            <span>Ver Servicios</span>
                            <i data-lucide="arrow-down" class="w-4 h-4"></i>
                        </a>
                    </div>

                    <!-- Servicios -->
                    <ul class="pt-4 flex flex-wrap items-center gap-x-6 gap-y-2 text-[13px] text-gray-300">
                        <li class="flex items-center gap-2">
                            <i data-lucide="check-circle-2" class="w-4 h-4 text-mint" aria-hidden="true"></i>
                            <span>Páginas web y tiendas virtuales</span>
                        </li>
                        <li class="flex items-center gap-2">
                            <i data-lucide="check-circle-2" class="w-4 h-4 text-mint" aria-hidden="true"></i>
                            <span>Facturación electrónica SUNAT</span>
                        </li>
                        <li class="flex items-center gap-2">
                            <i data-lucide="check-circle-2" class="w-4 h-4 text-mint" aria-hidden="true"></i>
                            <span>Correos corporativos</span>
                        </li>
                    </ul>

                </div>

                <!-- Right Column: Photorealistic 3D Studio Laptop (Exact Video Angle) + Live Auto-Scroll Screens + Emerging UI Cards -->
                <div class="lg:col-span-6 relative flex items-center justify-center pt-4 lg:pt-0" aria-hidden="true">
                    <div id="heroStage" class="hero-stage relative w-full max-w-[640px] mx-auto lg:-my-8 select-none">

                        <!-- Ambient Mint Halo Glow -->
                        <div class="absolute -inset-4 rounded-full bg-mint/[0.08] blur-3xl pointer-events-none"></div>

                        <!-- MINIATURA FLOTANTE 1 (En el mismo plano 3D que la pantalla de la laptop, sin tapar el borde) -->
                        <div class="hero-mini-plane hidden sm:block absolute left-[68.5%] top-[16%] z-20 w-[176px]">
                            <div class="hero-card-right rounded-xl bg-white text-[#0f172a] p-2.5 shadow-[0_20px_45px_rgba(0,0,0,0.48)]">
                                <div class="grid grid-cols-12 gap-2 items-center">
                                    <div class="col-span-7 space-y-1">
                                        <p class="text-[8.5px] font-extrabold leading-tight text-[#0f172a]">
                                            Equipo experto en <span class="text-[#047857]">soluciones web</span>
                                        </p>
                                        <p class="text-[6px] text-gray-500 leading-snug">
                                            Diseño a medida, tiendas online y sistemas SUNAT.
                                        </p>
                                        <div class="space-y-0.5 pt-0.5">
                                            <div class="flex items-center gap-1 text-[6px] font-semibold text-gray-700">
                                                <span class="w-1.5 h-1.5 rounded-full bg-mint inline-block shrink-0"></span>
                                                <span>100% Responsive</span>
                                            </div>
                                            <div class="flex items-center gap-1 text-[6px] font-semibold text-gray-700">
                                                <span class="w-1.5 h-1.5 rounded-full bg-mint inline-block shrink-0"></span>
                                                <span>Soporte en Perú</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-span-5 relative rounded-lg bg-gradient-to-br from-[#061c17] to-[#0b2f26] h-[60px] p-1.5 flex flex-col justify-end overflow-hidden">
                                        <div class="absolute top-1.5 right-1.5 w-5 h-5 rounded-full bg-mint/20 blur-sm"></div>
                                        <div class="rounded-md bg-mint px-1 py-1 text-center shadow-sm">
                                            <span class="block text-[9.5px] font-extrabold text-[#06110f] leading-none">8+</span>
                                            <span class="block text-[5px] font-bold text-[#06110f]/80 uppercase tracking-tight">Años exp.</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- MINIATURA FLOTANTE 2 (Debajo de la 1, paralela a la pantalla de la laptop) -->
                        <div class="hero-mini-plane hidden sm:block absolute left-[67.5%] top-[34.5%] z-20 w-[170px]">
                            <div class="hero-card-right rounded-xl bg-white text-[#0f172a] p-2.5 shadow-[0_20px_45px_rgba(0,0,0,0.48)]" style="animation-delay: 1.05s, 1.9s;">
                                <div class="flex items-center justify-between mb-1.5">
                                    <span class="text-[7px] font-extrabold uppercase tracking-wider text-gray-400">Portafolio</span>
                                    <span class="text-[7px] font-bold text-[#047857]">Proyectos &rarr;</span>
                                </div>
                                <div class="grid grid-cols-2 gap-1.5">
                                    <div class="rounded-lg bg-[#f4f7f6] p-1.5">
                                        <div class="h-8 rounded bg-gradient-to-br from-[#06110f] to-[#0e2d25] mb-1 p-1 flex flex-col justify-between">
                                            <span class="w-5 h-1 rounded-full bg-mint/80 block"></span>
                                            <span class="w-8 h-1 rounded-full bg-white/30 block"></span>
                                        </div>
                                        <span class="block text-[6.5px] font-bold text-[#0f172a] leading-tight">Tienda Online</span>
                                    </div>
                                    <div class="rounded-lg bg-[#f4f7f6] p-1.5">
                                        <div class="h-8 rounded bg-gradient-to-br from-[#0b2720] to-[#04110e] mb-1 p-1 flex items-end gap-0.5">
                                            <span class="flex-1 h-2 bg-mint/40 rounded-t-sm"></span>
                                            <span class="flex-1 h-4 bg-mint/70 rounded-t-sm"></span>
                                            <span class="flex-1 h-5 bg-mint rounded-t-sm"></span>
                                        </div>
                                        <span class="block text-[6.5px] font-bold text-[#0f172a] leading-tight">Sistema SUNAT</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- 1:1 3D STUDIO CONTAINER (Exact Angle Base + Projective Live Screens) -->
                        <div id="heroStudioBox" class="relative w-full aspect-square">
                            <!-- Photorealistic 3D Studio Render (Complete Uncropped Pedestal, AxSoft Dark Emerald + Mint) -->
                            <img src="assets/images/hero-3d-studio-wide.jpg" alt="" class="hero-studio-cutout w-full h-full object-contain block pointer-events-none">

                            <!-- LIVE AUTO-SCROLLING LAPTOP SCREEN (Mapped via exact 4-corner matrix3d) -->
                            <div id="heroLaptopScreen" class="hero-screen-quad">
                                <!-- Fixed Browser Top Bar -->
                                <div class="relative z-20 flex items-center justify-between px-3 py-1.5 bg-[#091815] border-b border-white/10">
                                    <div class="flex items-center gap-1.5">
                                        <span class="w-2 h-2 rounded-full bg-rose-400/80"></span>
                                        <span class="w-2 h-2 rounded-full bg-amber-400/80"></span>
                                        <span class="w-2 h-2 rounded-full bg-mint/90"></span>
                                    </div>
                                    <div class="px-3 py-0.5 rounded-md bg-white/[0.06] text-[9px] text-gray-300 font-medium tracking-wide">
                                        axsoft.net.pe
                                    </div>
                                    <div class="w-8"></div>
                                </div>

                                <!-- Scrolling Website Track -->
                                <div class="relative h-[calc(100%-26px)] overflow-hidden">
                                    <div class="hero-laptop-track w-full">
                                        <!-- SLIDE 1: Dark Hero inside Laptop -->
                                        <div class="p-4 bg-gradient-to-br from-[#071c17] via-[#061310] to-[#040c0a] border-b border-white/10">
                                            <div class="flex items-center justify-between mb-3">
                                                <span class="text-[11px] font-extrabold text-white tracking-tight">Ax<span class="text-mint">Soft</span></span>
                                                <div class="flex items-center gap-2.5 text-[8px] text-gray-400">
                                                    <span>Inicio</span>
                                                    <span>Servicios</span>
                                                    <span>Tiendas</span>
                                                    <span class="px-2 py-0.5 rounded-full bg-mint text-black font-bold">Cotizar</span>
                                                </div>
                                            </div>
                                            <div class="grid grid-cols-12 gap-3 items-center">
                                                <div class="col-span-7 space-y-2">
                                                    <span class="inline-block px-2 py-0.5 rounded-full bg-mint/15 text-mint text-[7px] font-bold uppercase">Soluciones Digitales</span>
                                                    <p class="text-[15px] font-extrabold text-white leading-[1.15]">Impulsamos tu negocio <span class="text-mint">al mundo digital</span></p>
                                                    <p class="text-[8px] text-gray-400 leading-relaxed">Webs rápidas, e-commerce y facturación SUNAT en una sola plataforma.</p>
                                                    <div class="flex items-center gap-1.5 pt-1">
                                                        <span class="px-2.5 py-1 rounded-full bg-mint text-black text-[8px] font-bold">Empezar ahora</span>
                                                        <span class="px-2 py-1 rounded-full border border-white/20 text-white text-[8px]">Ver demos</span>
                                                    </div>
                                                </div>
                                                <div class="col-span-5 rounded-xl bg-white/[0.04] border border-white/10 p-2.5 space-y-2">
                                                    <div class="flex items-center justify-between text-[8px]">
                                                        <span class="text-gray-400">Ventas mes</span>
                                                        <span class="text-mint font-bold">+38%</span>
                                                    </div>
                                                    <p class="text-[13px] font-extrabold text-white">S/ 48,920</p>
                                                    <div class="flex items-end gap-1 h-9 pt-1">
                                                        <span class="flex-1 h-[40%] rounded-t bg-mint/30"></span>
                                                        <span class="flex-1 h-[62%] rounded-t bg-mint/45"></span>
                                                        <span class="flex-1 h-[50%] rounded-t bg-mint/35"></span>
                                                        <span class="flex-1 h-[80%] rounded-t bg-mint/70"></span>
                                                        <span class="flex-1 h-[100%] rounded-t bg-mint"></span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- SLIDE 2: White Services Section inside Laptop -->
                                        <div class="p-4 bg-white text-[#0f172a]">
                                            <div class="flex items-center justify-between mb-2.5">
                                                <div>
                                                    <span class="text-[7px] font-bold uppercase tracking-wider text-[#047857] block">Nuestros Servicios</span>
                                                    <p class="text-[12px] font-extrabold leading-tight">Todo lo que tu empresa necesita</p>
                                                </div>
                                                <span class="text-[8px] font-bold text-[#047857]">Ver todo &rarr;</span>
                                            </div>
                                            <div class="grid grid-cols-3 gap-2">
                                                <div class="rounded-lg bg-[#f8fafc] border border-gray-100 p-2">
                                                    <div class="w-5 h-5 rounded-md bg-[#e6fbf4] text-[#00b87a] flex items-center justify-center mb-1 text-[9px] font-bold">W</div>
                                                    <p class="text-[9px] font-bold leading-tight mb-0.5">Páginas Web</p>
                                                    <p class="text-[7px] text-gray-500 leading-snug">Diseño SEO veloz y responsive.</p>
                                                </div>
                                                <div class="rounded-lg bg-[#f8fafc] border border-gray-100 p-2">
                                                    <div class="w-5 h-5 rounded-md bg-[#ebf3fe] text-[#2563eb] flex items-center justify-center mb-1 text-[9px] font-bold">E</div>
                                                    <p class="text-[9px] font-bold leading-tight mb-0.5">Tiendas Online</p>
                                                    <p class="text-[7px] text-gray-500 leading-snug">Pagos con Yape, Plin y tarjetas.</p>
                                                </div>
                                                <div class="rounded-lg bg-[#f8fafc] border border-gray-100 p-2">
                                                    <div class="w-5 h-5 rounded-md bg-[#fef2e8] text-[#ea580c] flex items-center justify-center mb-1 text-[9px] font-bold">S</div>
                                                    <p class="text-[9px] font-bold leading-tight mb-0.5">Facturación</p>
                                                    <p class="text-[7px] text-gray-500 leading-snug">Boletas y facturas SUNAT al instante.</p>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- SLIDE 3: Dark Live Store & SUNAT Activity inside Laptop -->
                                        <div class="p-4 bg-[#041411] text-white border-t border-white/10">
                                            <div class="flex items-center justify-between mb-2">
                                                <span class="text-[10px] font-bold text-white">Panel Comercial en Vivo</span>
                                                <span class="px-2 py-0.5 rounded-full bg-mint/15 text-mint text-[7px] font-bold">100% Operativo</span>
                                            </div>
                                            <div class="grid grid-cols-2 gap-2">
                                                <div class="rounded-lg bg-white/[0.04] border border-white/10 p-2">
                                                    <span class="text-[7px] text-gray-400 block">Tienda Virtual</span>
                                                    <span class="text-[11px] font-extrabold text-white">Pedido #1048</span>
                                                    <span class="block text-[7px] text-mint mt-0.5">Pagado con Yape &bull; S/ 320</span>
                                                </div>
                                                <div class="rounded-lg bg-white/[0.04] border border-white/10 p-2">
                                                    <span class="text-[7px] text-gray-400 block">Comprobante SUNAT</span>
                                                    <span class="text-[11px] font-extrabold text-white">CPE Emitido</span>
                                                    <span class="block text-[7px] text-mint mt-0.5">CDR Aceptado &bull; PDF/XML</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- LIVE AUTO-SCROLLING SMARTPHONE SCREEN (Upright Foreground) -->
                            <div class="hero-phone-overlay">
                                <div class="relative w-full h-full rounded-[11px] overflow-hidden bg-[#06110f]">
                                    <!-- Dynamic Island -->
                                    <div class="absolute top-1 left-1/2 -translate-x-1/2 z-20 w-7 h-1.5 rounded-full bg-black"></div>
                                    <div class="hero-phone-track w-full pt-3">
                                        <!-- Mobile Hero -->
                                        <div class="p-2 bg-gradient-to-b from-[#08241d] to-[#06110f] space-y-1 border-b border-white/10">
                                            <span class="text-[7px] font-extrabold text-white block">Ax<span class="text-mint">Soft</span></span>
                                            <p class="text-[8px] font-extrabold text-white leading-tight">Tu web en <span class="text-mint">móvil y PC</span></p>
                                            <span class="inline-block px-1.5 py-0.5 rounded-full bg-mint text-black text-[6px] font-bold">WhatsApp</span>
                                        </div>
                                        <!-- Mobile Cards -->
                                        <div class="p-1.5 bg-white text-[#0f172a] space-y-1">
                                            <div class="rounded bg-[#f6f8fb] border border-gray-100 p-1">
                                                <p class="text-[6.5px] font-bold leading-tight">Páginas Web</p>
                                                <p class="text-[5.5px] text-gray-500 leading-tight">100% Responsive</p>
                                            </div>
                                            <div class="rounded bg-[#f6f8fb] border border-gray-100 p-1">
                                                <p class="text-[6.5px] font-bold leading-tight">Tienda Virtual</p>
                                                <p class="text-[5.5px] text-gray-500 leading-tight">Yape / Tarjetas</p>
                                            </div>
                                            <div class="rounded bg-[#f6f8fb] border border-gray-100 p-1">
                                                <p class="text-[6.5px] font-bold leading-tight">Facturación</p>
                                                <p class="text-[5.5px] text-gray-500 leading-tight">SUNAT QR</p>
                                            </div>
                                        </div>
                                        <!-- Mobile Live Notification -->
                                        <div class="p-1.5 bg-[#041411] text-white space-y-1">
                                            <div class="rounded bg-mint/15 border border-mint/30 p-1.5">
                                                <span class="text-[6px] font-bold text-mint block">Nueva Venta</span>
                                                <span class="text-[6.5px] font-bold text-white whitespace-nowrap">S/ 490.00</span>
                                            </div>
                                            <div class="rounded bg-white/[0.05] border border-white/10 p-1.5">
                                                <span class="text-[6px] text-mint font-bold block">SSL Activo</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </section>


    <!-- ========================================================================= -->
    <!-- 3. SERVICES SECTION ("Nuestros Servicios") -->
    <!-- ========================================================================= -->
    <section id="services" class="py-24 md:py-28 bg-[#ffffff] text-gray-950">
        <div class="max-w-[1300px] mx-auto px-6 lg:px-12">
            
            <!-- Section Header (2 Columns: Title Left, Paragraph Right) -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start mb-14 lg:mb-16">
                <!-- Left Title -->
                <div class="lg:col-span-7 space-y-3">
                    <span class="text-[#047857] font-semibold text-[13px] tracking-normal block uppercase">
                        Nuestros Servicios
                    </span>
                    <h2 class="text-3xl sm:text-4xl lg:text-[44px] font-extrabold text-[#0f172a] tracking-tight leading-[1.15]">
                        Soluciones Digitales Integrales<br class="hidden sm:inline">
                        para Empresas Modernas.
                    </h2>
                </div>

                <!-- Right Description Paragraph -->
                <div class="lg:col-span-5 lg:pt-6 flex lg:justify-end">
                    <p class="text-[#4b5563] text-[14px] sm:text-[15px] leading-[1.68] max-w-[420px]">
                        ¿Buscas una presencia digital efectiva? Diseñamos productos limpios, modernos y de alto rendimiento que ayudan a marcas y negocios a destacar, vender más y automatizar sus operaciones.
                    </p>
                </div>
            </div>

            <!-- 4 Services Cards (2x2 Bento con muescas cóncavas sin recorte) -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-7 lg:gap-8">
                
                <!-- Card 1: Páginas Web -->
                <article class="relative rounded-tl-none rounded-tr-[26px] rounded-bl-[26px] rounded-br-none overflow-hidden bg-[#06110f] aspect-[16/10] sm:aspect-[16/9.4] shadow-[0_14px_38px_rgba(15,23,42,0.08)] group">
                    <img src="assets/images/service-paginas-web.jpg?v=3" alt="Páginas Web Corporativas" class="w-full h-full object-cover object-center transition-transform duration-500 group-hover:scale-105">
                    <div class="absolute inset-0 bg-gradient-to-t from-[#06110f]/85 via-[#06110f]/25 to-[#06110f]/10"></div>

                    <!-- Top-Left Cutout Title Tab -->
                    <div class="blog-tab-notch">
                        <h3 class="text-lg sm:text-[22px] font-extrabold text-[#0f172a] tracking-tight leading-none">
                            Páginas Web
                        </h3>
                    </div>

                    <!-- Bottom-Left Frosted Feature Pills -->
                    <div class="absolute left-5 bottom-5 z-10 flex flex-wrap gap-2 max-w-[54%]">
                        <span class="px-3 py-1.5 rounded-xl bg-white/90 backdrop-blur-md text-[#0f172a] text-[11px] sm:text-xs font-semibold shadow-sm">Responsive</span>
                        <span class="px-3 py-1.5 rounded-xl bg-white/90 backdrop-blur-md text-[#0f172a] text-[11px] sm:text-xs font-semibold shadow-sm">SEO Google</span>
                        <span class="px-3 py-1.5 rounded-xl bg-white/90 backdrop-blur-md text-[#0f172a] text-[11px] sm:text-xs font-semibold shadow-sm">Carga Rápida</span>
                        <span class="px-3 py-1.5 rounded-xl bg-white/90 backdrop-blur-md text-[#0f172a] text-[11px] sm:text-xs font-semibold shadow-sm">WhatsApp</span>
                    </div>

                    <!-- Bottom-Right Cutout Action Button -->
                    <div class="blog-cta-notch">
                        <a href="paginas-web.php" class="inline-flex items-center gap-1.5 group/btn">
                            <span class="px-4 sm:px-5 py-2.5 rounded-full bg-[#06110f] group-hover/btn:bg-[#047857] text-white text-xs sm:text-[13px] font-bold transition-colors">
                                Ver detalles
                            </span>
                            <span class="w-9 h-9 sm:w-10 sm:h-10 rounded-full bg-mint group-hover/btn:bg-mint-dark text-[#06110f] flex items-center justify-center transition-transform duration-200 group-hover/btn:translate-x-0.5 group-hover/btn:-translate-y-0.5">
                                <i data-lucide="arrow-up-right" class="w-4 h-4 stroke-[2.5]"></i>
                            </span>
                        </a>
                    </div>
                </article>

                <!-- Card 2: Tiendas Virtuales -->
                <article class="relative rounded-tl-none rounded-tr-[26px] rounded-bl-[26px] rounded-br-none overflow-hidden bg-[#06110f] aspect-[16/10] sm:aspect-[16/9.4] shadow-[0_14px_38px_rgba(15,23,42,0.08)] group">
                    <img src="assets/images/service-tiendas-virtuales.jpg?v=2" alt="Tiendas Virtuales E-Commerce" class="w-full h-full object-cover object-top transition-transform duration-500 group-hover:scale-105">
                    <div class="absolute inset-0 bg-gradient-to-t from-[#06110f]/85 via-[#06110f]/25 to-[#06110f]/10"></div>

                    <!-- Top-Left Cutout Title Tab -->
                    <div class="blog-tab-notch">
                        <h3 class="text-lg sm:text-[22px] font-extrabold text-[#0f172a] tracking-tight leading-none">
                            Tiendas Virtuales
                        </h3>
                    </div>

                    <!-- Bottom-Left Frosted Feature Pills -->
                    <div class="absolute left-5 bottom-5 z-10 flex flex-wrap gap-2 max-w-[54%]">
                        <span class="px-3 py-1.5 rounded-xl bg-white/90 backdrop-blur-md text-[#0f172a] text-[11px] sm:text-xs font-semibold shadow-sm">Yape &amp; Plin</span>
                        <span class="px-3 py-1.5 rounded-xl bg-white/90 backdrop-blur-md text-[#0f172a] text-[11px] sm:text-xs font-semibold shadow-sm">Tarjetas</span>
                        <span class="px-3 py-1.5 rounded-xl bg-white/90 backdrop-blur-md text-[#0f172a] text-[11px] sm:text-xs font-semibold shadow-sm">Catálogo 24/7</span>
                        <span class="px-3 py-1.5 rounded-xl bg-white/90 backdrop-blur-md text-[#0f172a] text-[11px] sm:text-xs font-semibold shadow-sm">Pedidos</span>
                    </div>

                    <!-- Bottom-Right Cutout Action Button -->
                    <div class="blog-cta-notch">
                        <a href="tiendas-virtuales.php" class="inline-flex items-center gap-1.5 group/btn">
                            <span class="px-4 sm:px-5 py-2.5 rounded-full bg-[#06110f] group-hover/btn:bg-[#047857] text-white text-xs sm:text-[13px] font-bold transition-colors">
                                Ver detalles
                            </span>
                            <span class="w-9 h-9 sm:w-10 sm:h-10 rounded-full bg-mint group-hover/btn:bg-mint-dark text-[#06110f] flex items-center justify-center transition-transform duration-200 group-hover/btn:translate-x-0.5 group-hover/btn:-translate-y-0.5">
                                <i data-lucide="arrow-up-right" class="w-4 h-4 stroke-[2.5]"></i>
                            </span>
                        </a>
                    </div>
                </article>

                <!-- Card 3: Facturación Electrónica -->
                <article class="relative rounded-tl-none rounded-tr-[26px] rounded-bl-[26px] rounded-br-none overflow-hidden bg-[#06110f] aspect-[16/10] sm:aspect-[16/9.4] shadow-[0_14px_38px_rgba(15,23,42,0.08)] group">
                    <img src="assets/images/service-facturacion-sunat.jpg?v=2" alt="Facturación Electrónica SUNAT" class="w-full h-full object-cover object-top transition-transform duration-500 group-hover:scale-105">
                    <div class="absolute inset-0 bg-gradient-to-t from-[#06110f]/85 via-[#06110f]/25 to-[#06110f]/10"></div>

                    <!-- Top-Left Cutout Title Tab -->
                    <div class="blog-tab-notch">
                        <h3 class="text-lg sm:text-[22px] font-extrabold text-[#0f172a] tracking-tight leading-none">
                            Facturación SUNAT
                        </h3>
                    </div>

                    <!-- Bottom-Left Frosted Feature Pills -->
                    <div class="absolute left-5 bottom-5 z-10 flex flex-wrap gap-2 max-w-[54%]">
                        <span class="px-3 py-1.5 rounded-xl bg-white/90 backdrop-blur-md text-[#0f172a] text-[11px] sm:text-xs font-semibold shadow-sm">Boletas &amp; Facturas</span>
                        <span class="px-3 py-1.5 rounded-xl bg-white/90 backdrop-blur-md text-[#0f172a] text-[11px] sm:text-xs font-semibold shadow-sm">Kardex</span>
                        <span class="px-3 py-1.5 rounded-xl bg-white/90 backdrop-blur-md text-[#0f172a] text-[11px] sm:text-xs font-semibold shadow-sm">En la Nube</span>
                    </div>

                    <!-- Bottom-Right Cutout Action Button -->
                    <div class="blog-cta-notch">
                        <a href="facturacion-electronica.php" class="inline-flex items-center gap-1.5 group/btn">
                            <span class="px-4 sm:px-5 py-2.5 rounded-full bg-[#06110f] group-hover/btn:bg-[#047857] text-white text-xs sm:text-[13px] font-bold transition-colors">
                                Ver detalles
                            </span>
                            <span class="w-9 h-9 sm:w-10 sm:h-10 rounded-full bg-mint group-hover/btn:bg-mint-dark text-[#06110f] flex items-center justify-center transition-transform duration-200 group-hover/btn:translate-x-0.5 group-hover/btn:-translate-y-0.5">
                                <i data-lucide="arrow-up-right" class="w-4 h-4 stroke-[2.5]"></i>
                            </span>
                        </a>
                    </div>
                </article>

                <!-- Card 4: Correos Corporativos -->
                <article class="relative rounded-tl-none rounded-tr-[26px] rounded-bl-[26px] rounded-br-none overflow-hidden bg-[#06110f] aspect-[16/10] sm:aspect-[16/9.4] shadow-[0_14px_38px_rgba(15,23,42,0.08)] group">
                    <img src="assets/images/service-correos-corporativos.jpg?v=2" alt="Correos Corporativos Cloud" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                    <div class="absolute inset-0 bg-gradient-to-t from-[#06110f]/85 via-[#06110f]/25 to-[#06110f]/10"></div>

                    <!-- Top-Left Cutout Title Tab -->
                    <div class="blog-tab-notch">
                        <h3 class="text-lg sm:text-[22px] font-extrabold text-[#0f172a] tracking-tight leading-none">
                            Correos Corporativos
                        </h3>
                    </div>

                    <!-- Bottom-Left Frosted Feature Pills -->
                    <div class="absolute left-5 bottom-5 z-10 flex flex-wrap gap-2 max-w-[54%]">
                        <span class="px-3 py-1.5 rounded-xl bg-white/90 backdrop-blur-md text-[#0f172a] text-[11px] sm:text-xs font-semibold shadow-sm">@tuempresa.pe</span>
                        <span class="px-3 py-1.5 rounded-xl bg-white/90 backdrop-blur-md text-[#0f172a] text-[11px] sm:text-xs font-semibold shadow-sm">Antispam</span>
                        <span class="px-3 py-1.5 rounded-xl bg-white/90 backdrop-blur-md text-[#0f172a] text-[11px] sm:text-xs font-semibold shadow-sm">SSL/TLS</span>
                        <span class="px-3 py-1.5 rounded-xl bg-white/90 backdrop-blur-md text-[#0f172a] text-[11px] sm:text-xs font-semibold shadow-sm">Móvil &amp; PC</span>
                    </div>

                    <!-- Bottom-Right Cutout Action Button -->
                    <div class="blog-cta-notch">
                        <a href="correos-corporativos.php" class="inline-flex items-center gap-1.5 group/btn">
                            <span class="px-4 sm:px-5 py-2.5 rounded-full bg-[#06110f] group-hover/btn:bg-[#047857] text-white text-xs sm:text-[13px] font-bold transition-colors">
                                Ver detalles
                            </span>
                            <span class="w-9 h-9 sm:w-10 sm:h-10 rounded-full bg-mint group-hover/btn:bg-mint-dark text-[#06110f] flex items-center justify-center transition-transform duration-200 group-hover/btn:translate-x-0.5 group-hover/btn:-translate-y-0.5">
                                <i data-lucide="arrow-up-right" class="w-4 h-4 stroke-[2.5]"></i>
                            </span>
                        </a>
                    </div>
                </article>

            </div>

        </div>
    </section>


    <!-- ========================================================================= -->
    <!-- 4. POR QUÉ ELEGIRNOS ("¿Por qué confiar en Nosotros?") -->
    <!-- ========================================================================= -->
    <!-- <section id="confianza" class="py-24 md:py-32 bg-[#021513] text-white relative overflow-hidden" style="background: radial-gradient(circle at 75% 45%, #052a25 0%, #021a17 45%, #011210 100%);">
        
        <div class="max-w-[1300px] mx-auto px-6 lg:px-12 relative z-10">
            
            <div class="text-center max-w-2xl mx-auto mb-16 space-y-3">
                <span class="text-mint font-semibold text-[13px] tracking-wider uppercase block">
                    ¿Por qué elegir AxSoft SYSTEM?
                </span>
                <h2 class="text-3xl sm:text-4xl lg:text-[44px] font-extrabold text-white tracking-tight leading-[1.15]">
                    Construimos Confianza y Resultados para tu Negocio
                </h2>
                <p class="text-gray-300 text-[14px] sm:text-[15px] leading-relaxed">
                    Descubre las razones que nos destacan y convierten nuestra propuesta en tu mejor alternativa digital.
                </p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                
             
                <div class="bg-white/[0.04] border border-white/10 rounded-2xl p-7 hover:border-mint/50 transition-all duration-300 relative group">
                    <span class="text-3xl font-extrabold text-mint/70 group-hover:text-mint transition-colors font-mono block mb-4">01</span>
                    <h3 class="text-lg font-bold text-white mb-2">Enfoque Estratégico</h3>
                    <p class="text-gray-400 text-xs sm:text-sm leading-relaxed">
                        Adoptamos un enfoque estratégico, diseñando soluciones digitales y arquitecturas que respaldan tus metas comerciales a largo plazo.
                    </p>
                </div>
                <div class="bg-white/[0.04] border border-white/10 rounded-2xl p-7 hover:border-mint/50 transition-all duration-300 relative group">
                    <span class="text-3xl font-extrabold text-mint/70 group-hover:text-mint transition-colors font-mono block mb-4">02</span>
                    <h3 class="text-lg font-bold text-white mb-2">Compromiso Total</h3>
                    <p class="text-gray-400 text-xs sm:text-sm leading-relaxed">
                        Nos comprometemos a escuchar tus requerimientos, resolver tus consultas y colaborar hombro a hombro para alcanzar tus metas digitales.
                    </p>
                </div>

                <div class="bg-white/[0.04] border border-white/10 rounded-2xl p-7 hover:border-mint/50 transition-all duration-300 relative group">
                    <span class="text-3xl font-extrabold text-mint/70 group-hover:text-mint transition-colors font-mono block mb-4">03</span>
                    <h3 class="text-lg font-bold text-white mb-2">Transparencia Absoluta</h3>
                    <p class="text-gray-400 text-xs sm:text-sm leading-relaxed">
                        Te mantenemos al tanto en cada etapa del desarrollo, asegurándonos de que tu visión y necesidades estén presentes en cada detalle.
                    </p>
                </div>

                <div class="bg-white/[0.04] border border-white/10 rounded-2xl p-7 hover:border-mint/50 transition-all duration-300 relative group">
                    <span class="text-3xl font-extrabold text-mint/70 group-hover:text-mint transition-colors font-mono block mb-4">04</span>
                    <h3 class="text-lg font-bold text-white mb-2">Soporte Continuo</h3>
                    <p class="text-gray-400 text-xs sm:text-sm leading-relaxed">
                        Acompañamiento y soporte técnico para garantizar que tu plataforma opere sin problemas, respaldándote en cada paso de tu viaje digital.
                    </p>
                </div>

            </div>

        </div>
    </section>
 -->

    <!-- ========================================================================= -->
    <!-- 5. ABOUT SECTION ("Nosotros") -->
    <!-- ========================================================================= -->
    <section id="about" class="py-24 md:py-32 bg-[#ffffff] text-gray-950 relative">
        <div class="max-w-[1300px] mx-auto px-6 lg:px-12">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-14 items-center">
                
                <!-- Left: Studio Desk Photo / Workspace Artwork (col-span 6) -->
                <div class="lg:col-span-6 flex justify-center lg:justify-start">
                    <div class="relative w-full max-w-[560px]">
                        <img src="assets/images/about-axsoft-team.jpg" 
                             alt="Equipo de desarrollo y diseño web de AxSoft SYSTEM" 
                             class="w-full h-auto rounded-[24px] shadow-[0_24px_60px_rgba(15,23,42,0.10)] object-cover select-none">
                    </div>
                </div>

                <!-- Right: About Copy & Metrics Counters (col-span 6) -->
                <div class="lg:col-span-6 space-y-6 lg:pl-4">
                    <span class="text-[#047857] font-semibold text-[13px] tracking-normal block uppercase">
                        Sobre AxSoft SYSTEM
                    </span>
                    <h2 class="text-3xl sm:text-4xl lg:text-[44px] font-extrabold text-[#0f172a] tracking-tight leading-[1.16]">
                        Diseñando el Futuro Digital<br class="hidden sm:inline">
                        de tu Empresa, Hoy.
                    </h2>
                    <p class="text-[#4b5563] text-[14px] sm:text-[15px] leading-[1.68] max-w-[480px]">
                        En <strong>AxSoft SYSTEM</strong>, te llevamos al mundo digital y consolidamos tu marca. Somos especialistas en desarrollo web, software a medida y soluciones en línea, enfocados en impulsar el éxito de empresas y emprendimientos desde su inicio hasta su consolidación en el mercado.
                    </p>

                    <!-- Misión & Visión Mini Cards -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2">
                        <div class="p-4 rounded-xl bg-gray-50 border border-gray-100">
                            <div class="flex items-center gap-2 mb-1.5 text-[#0f172a] font-bold text-xs uppercase tracking-wide">
                                <svg viewBox="0 0 20 20" fill="none" aria-hidden="true" class="w-4 h-4 shrink-0">
                                    <circle cx="10" cy="10" r="7" stroke="#0f172a" stroke-width="1.5"/>
                                    <circle cx="10" cy="10" r="3" fill="#00e599" fill-opacity="0.4" stroke="#047857" stroke-width="1.4"/>
                                </svg>
                                <span>Misión</span>
                            </div>
                            <p class="text-xs text-gray-600 leading-relaxed">
                                Facilitar la transición de las empresas al mundo digital, conectando marcas con sus audiencias y superando expectativas.
                            </p>
                        </div>
                        <div class="p-4 rounded-xl bg-gray-50 border border-gray-100">
                            <div class="flex items-center gap-2 mb-1.5 text-[#0f172a] font-bold text-xs uppercase tracking-wide">
                                <svg viewBox="0 0 20 20" fill="none" aria-hidden="true" class="w-4 h-4 shrink-0">
                                    <path d="M2.5 10s3-5 7.5-5 7.5 5 7.5 5-3 5-7.5 5-7.5-5-7.5-5z" stroke="#0f172a" stroke-width="1.5" stroke-linejoin="round"/>
                                    <circle cx="10" cy="10" r="2.5" fill="#00e599" fill-opacity="0.45" stroke="#047857" stroke-width="1.4"/>
                                </svg>
                                <span>Visión</span>
                            </div>
                            <p class="text-xs text-gray-600 leading-relaxed">
                                Ser la fuerza impulsora que guía a las empresas hacia un éxito digital duradero, innovador y escalable.
                            </p>
                        </div>
                    </div>

                    <!-- Stats Counter Row -->
                    <div class="flex items-center gap-6 sm:gap-8 pt-6 border-t border-gray-100 max-w-[480px]">
                        <div>
                            <div class="text-3xl sm:text-[38px] font-extrabold text-[#0f172a] tracking-tight leading-none mb-1.5">50+</div>
                            <div class="text-[12px] sm:text-[13px] text-[#6b7280] font-medium leading-tight">Proyectos Entregados</div>
                        </div>

                        <!-- Divider 1 -->
                        <div class="w-[1px] h-10 bg-gray-200"></div>

                        <div>
                            <div class="text-3xl sm:text-[38px] font-extrabold text-[#0f172a] tracking-tight leading-none mb-1.5">4</div>
                            <div class="text-[12px] sm:text-[13px] text-[#6b7280] font-medium leading-tight">Soluciones en un solo lugar</div>
                        </div>

                        <!-- Divider 2 -->
                        <div class="w-[1px] h-10 bg-gray-200"></div>

                        <div>
                            <div class="text-3xl sm:text-[38px] font-extrabold text-[#0f172a] tracking-tight leading-none mb-1.5">5+</div>
                            <div class="text-[12px] sm:text-[13px] text-[#6b7280] font-medium leading-tight">Años de Trayectoria</div>
                        </div>
                    </div>

                </div>

            </div>
        </div>
    </section>


    <!-- ========================================================================= -->
    <!-- 6. CLIENTS SECTION ("Nuestros Clientes") -->
    <!-- ========================================================================= -->
    <section id="clientes" class="py-20 bg-[#06110f] border-t border-b border-white/[0.06] text-white">
        <div class="max-w-[1300px] mx-auto px-6 lg:px-12 text-center">
            
            <span class="text-mint font-semibold text-xs uppercase tracking-widest block mb-2">
                Casos de Confianza
            </span>
            <h2 class="text-2xl sm:text-3xl font-bold tracking-tight text-white mb-4">
                Empresas que Confían en AxSoft SYSTEM
            </h2>
            <p class="text-gray-400 text-xs sm:text-sm max-w-xl mx-auto mb-12">
                Trabajamos junto a empresas líderes, colegios e industrias desarrollando herramientas y presencia digital confiable.
            </p>

            <!-- Client Logos Grid -->
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-9 gap-4 items-center justify-center">
                
                <div class="bg-white rounded-xl p-4 flex items-center justify-center h-24 hover:scale-105 transition-transform duration-300 shadow-sm">
                    <img src="assets/images/liceo.png" alt="Colegio Liceo" class="max-h-14 max-w-full object-contain">
                </div>

                <div class="bg-white rounded-xl p-4 flex items-center justify-center h-24 hover:scale-105 transition-transform duration-300 shadow-sm">
                    <img src="assets/images/soltec.png" alt="Soltec" class="max-h-14 max-w-full object-contain">
                </div>

                <div class="bg-white rounded-xl p-4 flex items-center justify-center h-24 hover:scale-105 transition-transform duration-300 shadow-sm">
                    <img src="assets/images/textiles2.png" alt="Textiles" class="max-h-14 max-w-full object-contain">
                </div>

                <div class="bg-white rounded-xl p-4 flex items-center justify-center h-24 hover:scale-105 transition-transform duration-300 shadow-sm">
                    <img src="assets/images/sublimate.png" alt="Sublimate" class="max-h-14 max-w-full object-contain">
                </div>

                <div class="bg-white rounded-xl p-4 flex items-center justify-center h-24 hover:scale-105 transition-transform duration-300 shadow-sm">
                    <img src="assets/images/logo_lidersd.png" alt="Líder SD" class="max-h-14 max-w-full object-contain">
                </div>

                <div class="bg-white rounded-xl p-4 flex items-center justify-center h-24 hover:scale-105 transition-transform duration-300 shadow-sm">
                    <img src="assets/images/logo_zurhvac.png" alt="Zurhvac" class="max-h-14 max-w-full object-contain">
                </div>

                <div class="bg-white rounded-xl p-3 flex items-center justify-center h-24 hover:scale-105 transition-transform duration-300 shadow-sm">
                    <img src="assets/images/logo_voladizo.svg" alt="Voladizo - Diseño y Construcción" class="max-h-14 max-w-full object-contain">
                </div>

                <div class="bg-white rounded-xl p-4 flex items-center justify-center h-24 hover:scale-105 transition-transform duration-300 shadow-sm">
                    <img src="assets/images/logo_siasac.png" alt="SIASAC" class="max-h-14 max-w-full object-contain">
                </div>

                <div class="bg-white rounded-xl p-4 flex items-center justify-center h-24 hover:scale-105 transition-transform duration-300 shadow-sm">
                    <img src="assets/images/logo_grupoace.png" alt="Grupo ACE" class="max-h-14 max-w-full object-contain">
                </div>

            </div>

        </div>
    </section>


  


    <!-- ========================================================================= -->
    <!-- SECTION: OUR PROCESS (From Reference Image - Crisp White Background) -->
    <!-- ========================================================Portafolio & Proyectos================= -->
    <section id="process" class="py-24 md:py-28 bg-[#ffffff] text-gray-950 border-t border-gray-100">
        <div class="max-w-[1300px] mx-auto px-6 lg:px-12">
            <!-- Header (2 Columns: Title Left, Paragraph Right) -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start mb-16">
                <div class="lg:col-span-7 space-y-3">
                    <span class="text-[#047857] font-semibold text-[13px] tracking-normal block">
                        Nuestro Proceso
                    </span>
                    <h2 class="text-3xl sm:text-4xl lg:text-[44px] font-extrabold text-[#0f172a] tracking-tight leading-[1.15]">
                        Un Proceso Simple,<br class="hidden sm:inline">
                        Grandes Resultados.
                    </h2>
                </div>
                <div class="lg:col-span-5 lg:pt-6 flex lg:justify-end">
                    <p class="text-[#4b5563] text-[14px] sm:text-[15px] leading-[1.68] max-w-[420px]">
                        Hacemos que el camino desde la idea hasta el lanzamiento sea transparente, ágil y sin complicaciones. Así trabajamos:
                    </p>
                </div>
            </div>

            <!-- 5 Steps Process Flow (Horizontal on desktop, dotted lines with arrows) -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-8 lg:gap-4 relative">
                
                <!-- Step 01: Discover -->
                <div class="relative flex flex-col items-start pr-4">
                    <div class="flex items-center gap-3 mb-6 w-full">
                        <div class="w-10 h-10 rounded-full bg-mint text-black font-extrabold text-sm flex items-center justify-center shrink-0 shadow-[0_6px_18px_rgba(0,229,153,0.22)]">
                            01
                        </div>
                        <div class="hidden lg:flex items-center flex-1">
                            <div class="h-[1px] w-full border-t border-dashed border-gray-300"></div>
                            <i data-lucide="chevron-right" class="w-4 h-4 text-gray-400 -ml-1"></i>
                        </div>
                    </div>
                    <h3 class="text-lg font-bold text-[#0f172a] mb-2">Descubrimiento</h3>
                    <p class="text-xs sm:text-sm text-gray-500 leading-relaxed">
                        Comprendemos tus metas, audiencia y visión de negocio.
                    </p>
                </div>

                <!-- Step 02: Plan -->
                <div class="relative flex flex-col items-start pr-4">
                    <div class="flex items-center gap-3 mb-6 w-full">
                        <div class="w-10 h-10 rounded-full bg-mint text-black font-extrabold text-sm flex items-center justify-center shrink-0 shadow-[0_6px_18px_rgba(0,229,153,0.22)]">
                            02
                        </div>
                        <div class="hidden lg:flex items-center flex-1">
                            <div class="h-[1px] w-full border-t border-dashed border-gray-300"></div>
                            <i data-lucide="chevron-right" class="w-4 h-4 text-gray-400 -ml-1"></i>
                        </div>
                    </div>
                    <h3 class="text-lg font-bold text-[#0f172a] mb-2">Estrategia</h3>
                    <p class="text-xs sm:text-sm text-gray-500 leading-relaxed">
                        Planificamos la arquitectura, requerimientos y hoja de ruta.
                    </p>
                </div>

                <!-- Step 03: Design -->
                <div class="relative flex flex-col items-start pr-4">
                    <div class="flex items-center gap-3 mb-6 w-full">
                        <div class="w-10 h-10 rounded-full bg-mint text-black font-extrabold text-sm flex items-center justify-center shrink-0 shadow-[0_6px_18px_rgba(0,229,153,0.22)]">
                            03
                        </div>
                        <div class="hidden lg:flex items-center flex-1">
                            <div class="h-[1px] w-full border-t border-dashed border-gray-300"></div>
                            <i data-lucide="chevron-right" class="w-4 h-4 text-gray-400 -ml-1"></i>
                        </div>
                    </div>
                    <h3 class="text-lg font-bold text-[#0f172a] mb-2">Diseño UI/UX</h3>
                    <p class="text-xs sm:text-sm text-gray-500 leading-relaxed">
                        Damos vida a tus ideas con interfaces modernas y atractivas.
                    </p>
                </div>

                <!-- Step 04: Develop -->
                <div class="relative flex flex-col items-start pr-4">
                    <div class="flex items-center gap-3 mb-6 w-full">
                        <div class="w-10 h-10 rounded-full bg-mint text-black font-extrabold text-sm flex items-center justify-center shrink-0 shadow-[0_6px_18px_rgba(0,229,153,0.22)]">
                            04
                        </div>
                        <div class="hidden lg:flex items-center flex-1">
                            <div class="h-[1px] w-full border-t border-dashed border-gray-300"></div>
                            <i data-lucide="chevron-right" class="w-4 h-4 text-gray-400 -ml-1"></i>
                        </div>
                    </div>
                    <h3 class="text-lg font-bold text-[#0f172a] mb-2">Desarrollo</h3>
                    <p class="text-xs sm:text-sm text-gray-500 leading-relaxed">
                        Construimos con código limpio, bases de datos y alta velocidad.
                    </p>
                </div>

                <!-- Step 05: Launch -->
                <div class="relative flex flex-col items-start">
                    <div class="flex items-center gap-3 mb-6 w-full">
                        <div class="w-10 h-10 rounded-full bg-mint text-black font-extrabold text-sm flex items-center justify-center shrink-0 shadow-[0_6px_18px_rgba(0,229,153,0.22)]">
                            05
                        </div>
                    </div>
                    <h3 class="text-lg font-bold text-[#0f172a] mb-2">Lanzamiento</h3>
                    <p class="text-xs sm:text-sm text-gray-500 leading-relaxed">
                        Puesta en producción, pruebas y acompañamiento continuo.
                    </p>
                </div>

            </div>
        </div>
    </section>


    <!-- ========================================================================= -->
    <!-- SECTION: WHY CHOOSE ANTI (Deep Dark Emerald Ambient Background) -->
    <!-- ========================================================================= -->
    <section id="why-choose-anti" class="py-24 md:py-32 bg-[#021815] text-white relative overflow-hidden" style="background: radial-gradient(circle at 85% 30%, #06382f 0%, #03221c 50%, #011411 100%);">
        
        <!-- Decorative geometric shape top right (matching reference image) -->
        <div class="absolute -top-10 -right-10 w-96 h-96 opacity-35 pointer-events-none">
            <svg viewBox="0 0 200 200" xmlns="http://www.w3.org/2000/svg" class="w-full h-full fill-[#00e599]/20 stroke-[#00e599]/30 stroke-[0.5]">
                <polygon points="100,10 190,90 150,190 50,190 10,90" />
            </svg>
        </div>

        <div class="max-w-[1300px] mx-auto px-6 lg:px-12 relative z-10">
            <!-- Header (2 Columns: Title Left, Paragraph Right) -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start mb-16">
                <div class="lg:col-span-7 space-y-3">
                    <span class="text-mint font-semibold text-[13px] tracking-normal block">
                        ¿Por qué elegir AxSoft?
                    </span>
                    <h2 class="text-3xl sm:text-4xl lg:text-[46px] font-extrabold text-white tracking-tight leading-[1.15]">
                        Mentes Creativas.<br class="hidden sm:inline">
                        Expertos en Tecnología.
                    </h2>
                </div>
                <div class="lg:col-span-5 lg:pt-6 flex lg:justify-end">
                    <p class="text-gray-300 text-[14px] sm:text-[15px] leading-[1.68] max-w-[440px]">
                        No solo creamos páginas web: construimos alianzas. Con un enfoque constante en calidad, rendimiento y resultados, impulsamos el crecimiento de tu empresa en el entorno digital.
                    </p>
                </div>
            </div>

            <!-- 6 Features Grid (2 Rows x 3 Cols, sin marcos — estilo editorial limpio) -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-x-10 gap-y-10">
                
                <!-- Feature 1: Custom Solutions -->
                <div class="border-t border-white/10 pt-6">
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true" class="w-6 h-6 mb-4">
                        <rect x="3.5" y="3.5" width="7" height="7" rx="1.8" stroke="#e2e8f0" stroke-width="1.5"/>
                        <rect x="13.5" y="3.5" width="7" height="7" rx="1.8" fill="#00e599" fill-opacity="0.28" stroke="#00e599" stroke-width="1.5"/>
                        <rect x="3.5" y="13.5" width="7" height="7" rx="1.8" stroke="#e2e8f0" stroke-width="1.5"/>
                        <rect x="13.5" y="13.5" width="7" height="7" rx="1.8" stroke="#e2e8f0" stroke-width="1.5"/>
                    </svg>
                    <h3 class="text-base font-bold text-white mb-1.5">Soluciones a Medida</h3>
                    <p class="text-sm text-gray-300 leading-relaxed">
                        Diseñadas según las necesidades únicas de tu negocio.
                    </p>
                </div>

                <!-- Feature 2: Modern Technology -->
                <div class="border-t border-white/10 pt-6">
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true" class="w-6 h-6 mb-4">
                        <path d="M12 3.5l8.5 4.5-8.5 4.5L3.5 8 12 3.5z" fill="#00e599" fill-opacity="0.26" stroke="#00e599" stroke-width="1.5" stroke-linejoin="round"/>
                        <path d="M3.5 12.2l8.5 4.5 8.5-4.5" stroke="#e2e8f0" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M3.5 16.2l8.5 4.5 8.5-4.5" stroke="#e2e8f0" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    <h3 class="text-base font-bold text-white mb-1.5">Tecnología Moderna</h3>
                    <p class="text-sm text-gray-300 leading-relaxed">
                        Plataformas rápidas, escalables y preparadas para el futuro.
                    </p>
                </div>

                <!-- Feature 3: On-Time Delivery -->
                <div class="border-t border-white/10 pt-6">
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true" class="w-6 h-6 mb-4">
                        <circle cx="12" cy="12" r="8.5" stroke="#e2e8f0" stroke-width="1.5"/>
                        <path d="M12 7.5V12l3.2 2" stroke="#00e599" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                        <circle cx="12" cy="12" r="1.4" fill="#00e599"/>
                    </svg>
                    <h3 class="text-base font-bold text-white mb-1.5">Entregas Puntuales</h3>
                    <p class="text-sm text-gray-300 leading-relaxed">
                        Cumplimiento estricto de cronogramas y compromisos.
                    </p>
                </div>

                <!-- Feature 4: Dedicated Support -->
                <div class="border-t border-white/10 pt-6">
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true" class="w-6 h-6 mb-4">
                        <path d="M4.5 12a7.5 7.5 0 0115 0" stroke="#e2e8f0" stroke-width="1.5" stroke-linecap="round"/>
                        <rect x="3.5" y="12" width="3.5" height="6" rx="1.5" fill="#00e599" fill-opacity="0.28" stroke="#00e599" stroke-width="1.4"/>
                        <rect x="17" y="12" width="3.5" height="6" rx="1.5" fill="#00e599" fill-opacity="0.28" stroke="#00e599" stroke-width="1.4"/>
                        <path d="M19 18v1a2 2 0 01-2 2h-3" stroke="#e2e8f0" stroke-width="1.4" stroke-linecap="round"/>
                    </svg>
                    <h3 class="text-base font-bold text-white mb-1.5">Soporte Dedicado</h3>
                    <p class="text-sm text-gray-300 leading-relaxed">
                        Acompañamiento continuo y asesoría técnica personalizada.
                    </p>
                </div>

                <!-- Feature 5: SEO Optimized -->
                <div class="border-t border-white/10 pt-6">
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true" class="w-6 h-6 mb-4">
                        <circle cx="10.5" cy="10.5" r="6.5" fill="#00e599" fill-opacity="0.16" stroke="#e2e8f0" stroke-width="1.5"/>
                        <path d="M15.5 15.5L20 20" stroke="#e2e8f0" stroke-width="1.7" stroke-linecap="round"/>
                        <path d="M8 12l1.8-2 1.6 1.2 2.2-2.7" stroke="#00e599" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    <h3 class="text-base font-bold text-white mb-1.5">Optimización SEO</h3>
                    <p class="text-sm text-gray-300 leading-relaxed">
                        Estructura optimizada para un alto posicionamiento en Google.
                    </p>
                </div>

                <!-- Feature 6: Result Driven -->
                <div class="border-t border-white/10 pt-6">
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true" class="w-6 h-6 mb-4">
                        <circle cx="12" cy="12" r="8.5" stroke="#e2e8f0" stroke-width="1.5"/>
                        <circle cx="12" cy="12" r="4.5" fill="#00e599" fill-opacity="0.24" stroke="#00e599" stroke-width="1.4"/>
                        <circle cx="12" cy="12" r="1.5" fill="#00e599"/>
                    </svg>
                    <h3 class="text-base font-bold text-white mb-1.5">Enfoque en Resultados</h3>
                    <p class="text-sm text-gray-300 leading-relaxed">
                        Tu crecimiento comercial y retorno de inversión son nuestra meta.
                    </p>
                </div>

            </div>
        </div>
    </section>


    <!-- ========================================================================= -->
    <!-- SECTION: OUR PORTFOLIO (Comentado temporalmente) -->
    <!-- ========================================================================= -->
    <?php /*
    <section id="our-portfolio" class="py-24 md:py-28 bg-[#ffffff] text-gray-950">
        <div class="max-w-[1300px] mx-auto px-6 lg:px-12">
            
            <!-- Header (2 Columns: Title Left, Paragraph Right) -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start mb-10">
                <div class="lg:col-span-7 space-y-3">
                    <span class="text-[#047857] font-semibold text-[13px] tracking-normal block">
                        Portafolio &amp; Proyectos
                    </span>
                    <h2 class="text-3xl sm:text-4xl lg:text-[44px] font-extrabold text-[#0f172a] tracking-tight leading-[1.15]">
                        Trabajo Creativo.<br class="hidden sm:inline">
                        Impacto Real en tu Negocio.
                    </h2>
                </div>
                <div class="lg:col-span-5 lg:pt-6 flex lg:justify-end">
                    <p class="text-[#4b5563] text-[14px] sm:text-[15px] leading-[1.68] max-w-[420px]">
                        Desde páginas web institucionales y tiendas virtuales hasta sistemas de facturación en la nube que impulsan el crecimiento empresarial.
                    </p>
                </div>
            </div>

            <!-- Filter Buttons Tabs -->
            <div class="flex flex-wrap items-center gap-2.5 mb-12">
                <button onclick="filterPortfolio('all')" class="portfolio-filter-btn px-5 py-2 rounded-full text-xs font-semibold bg-mint text-black shadow-sm transition-all" data-category="all">Todos</button>
                <button onclick="filterPortfolio('web-design')" class="portfolio-filter-btn px-5 py-2 rounded-full text-xs font-semibold bg-gray-100 hover:bg-gray-200 text-gray-700 transition-all" data-category="web-design">Páginas Web</button>
                <button onclick="filterPortfolio('uiux')" class="portfolio-filter-btn px-5 py-2 rounded-full text-xs font-semibold bg-gray-100 hover:bg-gray-200 text-gray-700 transition-all" data-category="uiux">Tiendas Virtuales</button>
                <button onclick="filterPortfolio('branding')" class="portfolio-filter-btn px-5 py-2 rounded-full text-xs font-semibold bg-gray-100 hover:bg-gray-200 text-gray-700 transition-all" data-category="branding">Facturación Electrónica</button>
                <button onclick="filterPortfolio('marketing')" class="portfolio-filter-btn px-5 py-2 rounded-full text-xs font-semibold bg-gray-100 hover:bg-gray-200 text-gray-700 transition-all" data-category="marketing">Sistemas Web</button>
            </div>

            <!-- 6 Portfolio Cards Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                
                <!-- Card 1: Portal Web Colegio Liceo -->
                <div class="portfolio-card group bg-[#fbfcfd] border border-gray-100 rounded-2xl overflow-hidden hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex flex-col justify-between" data-cat="web-design">
                    <div class="aspect-[16/11] bg-gray-900 overflow-hidden relative">
                        <img src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=800&q=80" alt="Portal Web Colegio Liceo" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500 opacity-90">
                    </div>
                    <div class="p-6 flex items-center justify-between">
                        <div>
                            <h3 class="text-base font-bold text-[#0f172a] group-hover:text-[#047857] transition-colors">Portal Web Colegio Liceo</h3>
                            <span class="text-xs text-gray-400 font-medium">Diseño Web Institucional</span>
                        </div>
                        <div class="w-8 h-8 rounded-full border border-gray-200 group-hover:border-mint group-hover:bg-mint group-hover:text-black flex items-center justify-center text-gray-500 transition-all">
                            <i data-lucide="arrow-up-right" class="w-4 h-4"></i>
                        </div>
                    </div>
                </div>

                <!-- Card 2: Tienda Online Textiles & Moda -->
                <div class="portfolio-card group bg-[#fbfcfd] border border-gray-100 rounded-2xl overflow-hidden hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex flex-col justify-between" data-cat="uiux">
                    <div class="aspect-[16/11] bg-gray-900 overflow-hidden relative">
                        <img src="https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?auto=format&fit=crop&w=800&q=80" alt="Tienda Online Textiles & Moda" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500 opacity-90">
                    </div>
                    <div class="p-6 flex items-center justify-between">
                        <div>
                            <h3 class="text-base font-bold text-[#0f172a] group-hover:text-[#047857] transition-colors">Tienda Online Textiles &amp; Moda</h3>
                            <span class="text-xs text-gray-400 font-medium">E-Commerce &amp; Pasarela</span>
                        </div>
                        <div class="w-8 h-8 rounded-full border border-gray-200 group-hover:border-mint group-hover:bg-mint group-hover:text-black flex items-center justify-center text-gray-500 transition-all">
                            <i data-lucide="arrow-up-right" class="w-4 h-4"></i>
                        </div>
                    </div>
                </div>

                <!-- Card 3: Sistema de Facturación Soltec Perú -->
                <div class="portfolio-card group bg-[#fbfcfd] border border-gray-100 rounded-2xl overflow-hidden hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex flex-col justify-between" data-cat="branding">
                    <div class="aspect-[16/11] bg-gray-900 overflow-hidden relative">
                        <img src="https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=800&q=80" alt="Sistema Soltec Perú" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500 opacity-90">
                    </div>
                    <div class="p-6 flex items-center justify-between">
                        <div>
                            <h3 class="text-base font-bold text-[#0f172a] group-hover:text-[#047857] transition-colors">Sistema Facturación Soltec</h3>
                            <span class="text-xs text-gray-400 font-medium">Facturación SUNAT &amp; Kardex</span>
                        </div>
                        <div class="w-8 h-8 rounded-full border border-gray-200 group-hover:border-mint group-hover:bg-mint group-hover:text-black flex items-center justify-center text-gray-500 transition-all">
                            <i data-lucide="arrow-up-right" class="w-4 h-4"></i>
                        </div>
                    </div>
                </div>

                <!-- Card 4: Plataforma Web Gasfiservis -->
                <div class="portfolio-card group bg-[#fbfcfd] border border-gray-100 rounded-2xl overflow-hidden hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex flex-col justify-between" data-cat="web-design">
                    <div class="aspect-[16/11] bg-gray-900 overflow-hidden relative">
                        <img src="https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?auto=format&fit=crop&w=800&q=80" alt="Plataforma Web Gasfiservis" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500 opacity-90">
                    </div>
                    <div class="p-6 flex items-center justify-between">
                        <div>
                            <h3 class="text-base font-bold text-[#0f172a] group-hover:text-[#047857] transition-colors">Plataforma Web Gasfiservis</h3>
                            <span class="text-xs text-gray-400 font-medium">Página Web Corporativa</span>
                        </div>
                        <div class="w-8 h-8 rounded-full border border-gray-200 group-hover:border-mint group-hover:bg-mint group-hover:text-black flex items-center justify-center text-gray-500 transition-all">
                            <i data-lucide="arrow-up-right" class="w-4 h-4"></i>
                        </div>
                    </div>
                </div>

                <!-- Card 5: Tienda Virtual Sublimate Perú -->
                <div class="portfolio-card group bg-[#fbfcfd] border border-gray-100 rounded-2xl overflow-hidden hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex flex-col justify-between" data-cat="uiux">
                    <div class="aspect-[16/11] bg-gray-900 overflow-hidden relative">
                        <img src="https://images.unsplash.com/photo-1586717791821-3f44a563fa4c?auto=format&fit=crop&w=800&q=80" alt="Tienda Virtual Sublimate Perú" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500 opacity-90">
                    </div>
                    <div class="p-6 flex items-center justify-between">
                        <div>
                            <h3 class="text-base font-bold text-[#0f172a] group-hover:text-[#047857] transition-colors">Tienda Virtual Sublimate</h3>
                            <span class="text-xs text-gray-400 font-medium">E-Commerce &amp; Pagos Digitales</span>
                        </div>
                        <div class="w-8 h-8 rounded-full border border-gray-200 group-hover:border-mint group-hover:bg-mint group-hover:text-black flex items-center justify-center text-gray-500 transition-all">
                            <i data-lucide="arrow-up-right" class="w-4 h-4"></i>
                        </div>
                    </div>
                </div>

                <!-- Card 6: Sistema Cloud Zurhvac -->
                <div class="portfolio-card group bg-[#fbfcfd] border border-gray-100 rounded-2xl overflow-hidden hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex flex-col justify-between" data-cat="marketing">
                    <div class="aspect-[16/11] bg-gray-900 overflow-hidden relative">
                        <img src="https://images.unsplash.com/photo-1441986300917-64674bd600d8?auto=format&fit=crop&w=800&q=80" alt="Sistema Cloud Zurhvac" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500 opacity-90">
                    </div>
                    <div class="p-6 flex items-center justify-between">
                        <div>
                            <h3 class="text-base font-bold text-[#0f172a] group-hover:text-[#047857] transition-colors">Sistema Cloud Zurhvac</h3>
                            <span class="text-xs text-gray-400 font-medium">Software Web a Medida</span>
                        </div>
                        <div class="w-8 h-8 rounded-full border border-gray-200 group-hover:border-mint group-hover:bg-mint group-hover:text-black flex items-center justify-center text-gray-500 transition-all">
                            <i data-lucide="arrow-up-right" class="w-4 h-4"></i>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>
    */ ?>


    <!-- ========================================================================= -->
    <!-- SECTION: WHAT OUR CLIENTS SAY (Comentado temporalmente) -->
    <!-- ========================================================================= -->
    <?php /*
    <section id="testimonials" class="py-24 md:py-32 bg-[#021815] text-white relative overflow-hidden" style="background: radial-gradient(circle at 75% 45%, #052e27 0%, #021a17 45%, #011210 100%);">
        
        <div class="max-w-[1300px] mx-auto px-6 lg:px-12 relative z-10">
            <!-- Header (2 Columns: Title Left, Paragraph Right) -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start mb-16">
                <div class="lg:col-span-7 space-y-3">
                    <span class="text-mint font-semibold text-[13px] tracking-normal block">
                        Testimonios
                    </span>
                    <h2 class="text-3xl sm:text-4xl lg:text-[46px] font-extrabold text-white tracking-tight leading-[1.15]">
                        Empresas que Confían<br class="hidden sm:inline">
                        en AxSoft SYSTEM.
                    </h2>
                </div>
                <div class="lg:col-span-5 lg:pt-6 flex lg:justify-end">
                    <p class="text-gray-300 text-[14px] sm:text-[15px] leading-[1.68] max-w-[440px]">
                        Nos enorgullece colaborar con clientes e instituciones destacadas, ayudándoles a alcanzar sus objetivos digitales. Esto es lo que dicen de nosotros.
                    </p>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
                
                <!-- Left: Testimonial Card (col-span 8) -->
                <div class="lg:col-span-8">
                    <div class="bg-white/[0.04] border border-white/10 rounded-3xl p-8 sm:p-10 relative backdrop-blur-md min-h-[300px] flex flex-col justify-between">
                        
                        <!-- Testimonial Slide 1 -->
                        <div id="testim-slide-1" class="testim-slide block transition-all duration-300">
                            <div class="flex flex-col sm:flex-row items-start sm:items-center gap-6 mb-6">
                                <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=200&h=200&q=80" alt="Colegio Liceo" class="w-16 h-16 rounded-full object-cover border-2 border-mint">
                                <div>
                                    <h4 class="text-lg font-bold text-white">Lic. Carlos Mendoza</h4>
                                    <span class="text-xs sm:text-sm text-gray-400">Dirección General, Colegio Liceo</span>
                                </div>
                            </div>
                            <blockquote class="text-lg sm:text-xl font-normal text-gray-200 leading-relaxed mb-6">
                                &ldquo;AxSoft superó todas nuestras expectativas. Su equipo es altamente profesional, creativo y comprendió perfectamente los requerimientos e imagen de nuestra institución educativa.&rdquo;
                            </blockquote>
                        </div>

                        <!-- Testimonial Slide 2 -->
                        <div id="testim-slide-2" class="testim-slide hidden transition-all duration-300">
                            <div class="flex flex-col sm:flex-row items-start sm:items-center gap-6 mb-6">
                                <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=200&h=200&q=80" alt="Textiles & Moda" class="w-16 h-16 rounded-full object-cover border-2 border-mint">
                                <div>
                                    <h4 class="text-lg font-bold text-white">Mariana Ramos</h4>
                                    <span class="text-xs sm:text-sm text-gray-400">Gerencia Comercial, Textiles &amp; Moda</span>
                                </div>
                            </div>
                            <blockquote class="text-lg sm:text-xl font-normal text-gray-200 leading-relaxed mb-6">
                                &ldquo;Trabajar con AxSoft fue la mejor decisión para nuestro canal de ventas. Nuestra tienda online comenzó a recibir compras y pagos con total fluidez desde la primera semana.&rdquo;
                            </blockquote>
                        </div>

                        <!-- Testimonial Slide 3 -->
                        <div id="testim-slide-3" class="testim-slide hidden transition-all duration-300">
                            <div class="flex flex-col sm:flex-row items-start sm:items-center gap-6 mb-6">
                                <img src="https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=200&h=200&q=80" alt="Soltec Perú" class="w-16 h-16 rounded-full object-cover border-2 border-mint">
                                <div>
                                    <h4 class="text-lg font-bold text-white">Ing. Roberto Salazar</h4>
                                    <span class="text-xs sm:text-sm text-gray-400">Administración &amp; Finanzas, Soltec Perú</span>
                                </div>
                            </div>
                            <blockquote class="text-lg sm:text-xl font-normal text-gray-200 leading-relaxed mb-6">
                                &ldquo;Excelente ejecución técnica y soporte post-venta permanente. Su sistema de facturación e inventario optimizó al 100% nuestras operaciones comerciales y contables.&rdquo;
                            </blockquote>
                        </div>

                        <!-- Slider Navigation controls -->
                        <div class="flex items-center justify-between pt-4 border-t border-white/10">
                            <!-- Indicator dots -->
                            <div class="flex items-center gap-2">
                                <button onclick="setTestimSlide(1)" id="testim-dot-1" class="w-6 h-2 rounded-full bg-mint transition-all" aria-label="Slide 1"></button>
                                <button onclick="setTestimSlide(2)" id="testim-dot-2" class="w-2 h-2 rounded-full bg-white/30 transition-all" aria-label="Slide 2"></button>
                                <button onclick="setTestimSlide(3)" id="testim-dot-3" class="w-2 h-2 rounded-full bg-white/30 transition-all" aria-label="Slide 3"></button>
                            </div>

                            <!-- Arrows -->
                            <div class="flex items-center gap-3">
                                <button onclick="prevTestimSlide()" class="w-9 h-9 rounded-full border border-white/20 hover:border-mint hover:text-mint flex items-center justify-center transition-colors" aria-label="Testimonial Anterior">
                                    <i data-lucide="chevron-left" class="w-4 h-4"></i>
                                </button>
                                <button onclick="nextTestimSlide()" class="w-9 h-9 rounded-full border border-white/20 hover:border-mint hover:text-mint flex items-center justify-center transition-colors" aria-label="Testimonial Siguiente">
                                    <i data-lucide="chevron-right" class="w-4 h-4"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right: Metrics Stack (col-span 4) -->
                <div class="lg:col-span-4 space-y-8 lg:pl-6">
                    <div>
                        <div class="text-4xl sm:text-5xl font-extrabold text-white tracking-tight mb-1">98%</div>
                        <div class="text-sm font-medium text-gray-400">Satisfacción de Clientes</div>
                    </div>
                    <div class="h-[1px] bg-white/10"></div>
                    <div>
                        <div class="text-4xl sm:text-5xl font-extrabold text-white tracking-tight mb-1">4.9/5</div>
                        <div class="text-sm font-medium text-gray-400">Calificación Promedio</div>
                    </div>
                    <div class="h-[1px] bg-white/10"></div>
                    <div>
                        <div class="text-4xl sm:text-5xl font-extrabold text-white tracking-tight mb-1">100+</div>
                        <div class="text-sm font-medium text-gray-400">Clientes Recurrentes</div>
                    </div>
                </div>

            </div>
        </div>
    </section>
    */ ?>


    <!-- ========================================================================= -->
    <!-- SECTION: FROM OUR BLOG (Comentado temporalmente) -->
    <!-- ========================================================================= -->
    <?php /*
    <section id="blog" class="py-24 md:py-28 bg-[#ffffff] text-gray-950">
        <div class="max-w-[1300px] mx-auto px-6 lg:px-12">
            
            <!-- Header (2 Columns: Title Left, Paragraph Right + Button) -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start mb-14">
                <div class="lg:col-span-7 space-y-3">
                    <span class="text-[#047857] font-semibold text-[13px] tracking-normal block">
                        Blog &amp; Novedades
                    </span>
                    <h2 class="text-3xl sm:text-4xl lg:text-[44px] font-extrabold text-[#0f172a] tracking-tight leading-[1.15]">
                        Artículos, Consejos &amp; Tendencias.
                    </h2>
                </div>
                <div class="lg:col-span-5 lg:pt-6 flex flex-col sm:flex-row sm:items-center sm:justify-end gap-4">
                    <p class="text-[#4b5563] text-[14px] sm:text-[15px] leading-[1.68] max-w-[340px]">
                        Explora nuestras últimas publicaciones sobre diseño web, comercio digital, facturación SUNAT y crecimiento empresarial.
                    </p>
                    <a href="#blog" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full border border-gray-300 hover:border-black text-xs font-bold text-gray-900 transition-colors whitespace-nowrap">
                        <span>Ver Artículos</span>
                        <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                    </a>
                </div>
            </div>

            <!-- 4 Blog Cards (2x2 Bento con muescas cóncavas estilo referencia) -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-7 lg:gap-8">
                
                <!-- Blog Card 1: Diseño Web & IA -->
                <article class="relative rounded-tl-none rounded-tr-[26px] rounded-bl-[26px] rounded-br-none overflow-hidden bg-[#06110f] aspect-[16/10] sm:aspect-[16/9.4] shadow-[0_14px_38px_rgba(15,23,42,0.08)] group">
                    <img src="https://images.unsplash.com/photo-1550745165-9bc0b252726f?auto=format&fit=crop&w=1000&q=80" alt="El Futuro del Desarrollo Web y la IA en 2026" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                    <div class="absolute inset-0 bg-gradient-to-t from-[#06110f]/90 via-[#06110f]/35 to-[#06110f]/10"></div>

                    <!-- Top-Left Cutout Title Tab -->
                    <div class="blog-tab-notch">
                        <span class="text-base sm:text-[20px] font-extrabold text-[#0f172a] tracking-tight leading-none block">
                            Diseño Web &amp; IA
                        </span>
                    </div>

                    <!-- Bottom-Left Headline + Frosted Pills -->
                    <div class="absolute left-5 bottom-5 z-10 max-w-[58%] space-y-2.5">
                        <h3 class="text-sm sm:text-base font-bold text-white leading-snug drop-shadow-sm">
                            El Futuro del Desarrollo Web y la Inteligencia Artificial en 2026
                        </h3>
                        <div class="flex flex-wrap gap-1.5">
                            <span class="px-2.5 py-1 rounded-xl bg-white/90 backdrop-blur-md text-[#0f172a] text-[11px] font-semibold shadow-sm">Web</span>
                            <span class="px-2.5 py-1 rounded-xl bg-white/90 backdrop-blur-md text-[#0f172a] text-[11px] font-semibold shadow-sm">Responsive</span>
                            <span class="px-2.5 py-1 rounded-xl bg-white/90 backdrop-blur-md text-[#0f172a] text-[11px] font-semibold shadow-sm">SEO</span>
                        </div>
                    </div>

                    <!-- Bottom-Right Cutout Action Button -->
                    <div class="blog-cta-notch">
                        <a href="paginas-web.php" class="inline-flex items-center gap-1.5 group/btn">
                            <span class="px-4 sm:px-5 py-2.5 rounded-full bg-[#06110f] group-hover/btn:bg-[#047857] text-white text-xs sm:text-[13px] font-bold transition-colors">
                                Leer Más
                            </span>
                            <span class="w-9 h-9 sm:w-10 sm:h-10 rounded-full bg-mint group-hover/btn:bg-mint-dark text-[#06110f] flex items-center justify-center transition-transform duration-200 group-hover/btn:translate-x-0.5 group-hover/btn:-translate-y-0.5">
                                <i data-lucide="arrow-up-right" class="w-4 h-4 stroke-[2.5]"></i>
                            </span>
                        </a>
                    </div>
                </article>

                <!-- Blog Card 2: Tiendas Virtuales -->
                <article class="relative rounded-tl-none rounded-tr-[26px] rounded-bl-[26px] rounded-br-none overflow-hidden bg-[#06110f] aspect-[16/10] sm:aspect-[16/9.4] shadow-[0_14px_38px_rgba(15,23,42,0.08)] group">
                    <img src="https://images.unsplash.com/photo-1581291518857-4e27b48ff24e?auto=format&fit=crop&w=1000&q=80" alt="Por qué una Tienda Virtual Aumenta tus Ventas" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                    <div class="absolute inset-0 bg-gradient-to-t from-[#06110f]/90 via-[#06110f]/35 to-[#06110f]/10"></div>

                    <!-- Top-Left Cutout Title Tab -->
                    <div class="blog-tab-notch">
                        <span class="text-base sm:text-[20px] font-extrabold text-[#0f172a] tracking-tight leading-none block">
                            Comercio Digital
                        </span>
                    </div>

                    <!-- Bottom-Left Headline + Frosted Pills -->
                    <div class="absolute left-5 bottom-5 z-10 max-w-[58%] space-y-2.5">
                        <h3 class="text-sm sm:text-base font-bold text-white leading-snug drop-shadow-sm">
                            ¿Por qué una Tienda Virtual Aumenta las Ventas de tu Empresa?
                        </h3>
                        <div class="flex flex-wrap gap-1.5">
                            <span class="px-2.5 py-1 rounded-xl bg-white/90 backdrop-blur-md text-[#0f172a] text-[11px] font-semibold shadow-sm">E-Commerce</span>
                            <span class="px-2.5 py-1 rounded-xl bg-white/90 backdrop-blur-md text-[#0f172a] text-[11px] font-semibold shadow-sm">Yape &amp; Plin</span>
                            <span class="px-2.5 py-1 rounded-xl bg-white/90 backdrop-blur-md text-[#0f172a] text-[11px] font-semibold shadow-sm">24/7</span>
                        </div>
                    </div>

                    <!-- Bottom-Right Cutout Action Button -->
                    <div class="blog-cta-notch">
                        <a href="tiendas-virtuales.php" class="inline-flex items-center gap-1.5 group/btn">
                            <span class="px-4 sm:px-5 py-2.5 rounded-full bg-[#06110f] group-hover/btn:bg-[#047857] text-white text-xs sm:text-[13px] font-bold transition-colors">
                                Leer Más
                            </span>
                            <span class="w-9 h-9 sm:w-10 sm:h-10 rounded-full bg-mint group-hover/btn:bg-mint-dark text-[#06110f] flex items-center justify-center transition-transform duration-200 group-hover/btn:translate-x-0.5 group-hover/btn:-translate-y-0.5">
                                <i data-lucide="arrow-up-right" class="w-4 h-4 stroke-[2.5]"></i>
                            </span>
                        </a>
                    </div>
                </article>

                <!-- Blog Card 3: Facturación SUNAT -->
                <article class="relative rounded-tl-none rounded-tr-[26px] rounded-bl-[26px] rounded-br-none overflow-hidden bg-[#06110f] aspect-[16/10] sm:aspect-[16/9.4] shadow-[0_14px_38px_rgba(15,23,42,0.08)] group">
                    <img src="https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=1000&q=80" alt="Claves para Elegir Facturación Electrónica SUNAT" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                    <div class="absolute inset-0 bg-gradient-to-t from-[#06110f]/90 via-[#06110f]/35 to-[#06110f]/10"></div>

                    <!-- Top-Left Cutout Title Tab -->
                    <div class="blog-tab-notch">
                        <span class="text-base sm:text-[20px] font-extrabold text-[#0f172a] tracking-tight leading-none block">
                            Facturación SUNAT
                        </span>
                    </div>

                    <!-- Bottom-Left Headline + Frosted Pills -->
                    <div class="absolute left-5 bottom-5 z-10 max-w-[58%] space-y-2.5">
                        <h3 class="text-sm sm:text-base font-bold text-white leading-snug drop-shadow-sm">
                            Claves para Elegir tu Sistema de Facturación Electrónica SUNAT
                        </h3>
                        <div class="flex flex-wrap gap-1.5">
                            <span class="px-2.5 py-1 rounded-xl bg-white/90 backdrop-blur-md text-[#0f172a] text-[11px] font-semibold shadow-sm">SUNAT</span>
                            <span class="px-2.5 py-1 rounded-xl bg-white/90 backdrop-blur-md text-[#0f172a] text-[11px] font-semibold shadow-sm">Boletas &amp; Facturas</span>
                            <span class="px-2.5 py-1 rounded-xl bg-white/90 backdrop-blur-md text-[#0f172a] text-[11px] font-semibold shadow-sm">Nube</span>
                        </div>
                    </div>

                    <!-- Bottom-Right Cutout Action Button -->
                    <div class="blog-cta-notch">
                        <a href="facturacion-electronica.php" class="inline-flex items-center gap-1.5 group/btn">
                            <span class="px-4 sm:px-5 py-2.5 rounded-full bg-[#06110f] group-hover/btn:bg-[#047857] text-white text-xs sm:text-[13px] font-bold transition-colors">
                                Leer Más
                            </span>
                            <span class="w-9 h-9 sm:w-10 sm:h-10 rounded-full bg-mint group-hover/btn:bg-mint-dark text-[#06110f] flex items-center justify-center transition-transform duration-200 group-hover/btn:translate-x-0.5 group-hover/btn:-translate-y-0.5">
                                <i data-lucide="arrow-up-right" class="w-4 h-4 stroke-[2.5]"></i>
                            </span>
                        </a>
                    </div>
                </article>

                <!-- Blog Card 4: Correos Corporativos & Seguridad -->
                <article class="relative rounded-tl-none rounded-tr-[26px] rounded-bl-[26px] rounded-br-none overflow-hidden bg-[#06110f] aspect-[16/10] sm:aspect-[16/9.4] shadow-[0_14px_38px_rgba(15,23,42,0.08)] group">
                    <img src="https://images.unsplash.com/photo-1553877522-43269d4ea984?auto=format&fit=crop&w=1000&q=80" alt="Correos Corporativos con tu Propio Dominio" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                    <div class="absolute inset-0 bg-gradient-to-t from-[#06110f]/90 via-[#06110f]/35 to-[#06110f]/10"></div>

                    <!-- Top-Left Cutout Title Tab -->
                    <div class="blog-tab-notch">
                        <span class="text-base sm:text-[20px] font-extrabold text-[#0f172a] tracking-tight leading-none block">
                            Correos &amp; Seguridad
                        </span>
                    </div>

                    <!-- Bottom-Left Headline + Frosted Pills -->
                    <div class="absolute left-5 bottom-5 z-10 max-w-[58%] space-y-2.5">
                        <h3 class="text-sm sm:text-base font-bold text-white leading-snug drop-shadow-sm">
                            Por qué Dejar los Correos Gratuitos y Usar tu Propio Dominio
                        </h3>
                        <div class="flex flex-wrap gap-1.5">
                            <span class="px-2.5 py-1 rounded-xl bg-white/90 backdrop-blur-md text-[#0f172a] text-[11px] font-semibold shadow-sm">@tuempresa.pe</span>
                            <span class="px-2.5 py-1 rounded-xl bg-white/90 backdrop-blur-md text-[#0f172a] text-[11px] font-semibold shadow-sm">Antispam</span>
                            <span class="px-2.5 py-1 rounded-xl bg-white/90 backdrop-blur-md text-[#0f172a] text-[11px] font-semibold shadow-sm">SSL</span>
                        </div>
                    </div>

                    <!-- Bottom-Right Cutout Action Button -->
                    <div class="blog-cta-notch">
                        <a href="correos-corporativos.php" class="inline-flex items-center gap-1.5 group/btn">
                            <span class="px-4 sm:px-5 py-2.5 rounded-full bg-[#06110f] group-hover/btn:bg-[#047857] text-white text-xs sm:text-[13px] font-bold transition-colors">
                                Leer Más
                            </span>
                            <span class="w-9 h-9 sm:w-10 sm:h-10 rounded-full bg-mint group-hover/btn:bg-mint-dark text-[#06110f] flex items-center justify-center transition-transform duration-200 group-hover/btn:translate-x-0.5 group-hover/btn:-translate-y-0.5">
                                <i data-lucide="arrow-up-right" class="w-4 h-4 stroke-[2.5]"></i>
                            </span>
                        </a>
                    </div>
                </article>

            </div>
        </div>
    </section>
    */ ?>


    <!-- ========================================================================= -->
    <!-- SECTION: PRE-FOOTER MINI CTA BANNER ("Let's Create Something Amazing") -->
    <!-- ========================================================================= -->
    <!-- <section class="py-14 bg-[#031310] border-t border-b border-white/[0.08] text-white">
        <div class="max-w-[1300px] mx-auto px-6 lg:px-12 flex flex-col md:flex-row items-center justify-between gap-6">
            
            <div class="flex items-center gap-6">
                <div class="flex items-center gap-2.5">
                    <img src="assets/images/logo2.png" alt="AxSoft SYSTEM" class="h-8 w-auto">
                    <span class="text-2xl font-extrabold tracking-tight text-white">
                        Ax<span class="text-mint">Soft</span>
                    </span>
                </div>
                <div class="hidden sm:block w-[1px] h-8 bg-white/20"></div>
                <div>
                    <h3 class="text-lg font-bold text-white">Creemos Algo Extraordinario</h3>
                    <p class="text-xs text-gray-400">Tus ideas, nuestra experiencia. La combinación perfecta.</p>
                </div>
            </div>

            <div>
                <button onclick="openQuoteModal()" class="inline-flex items-center gap-2 px-7 py-3 rounded-full bg-mint hover:bg-mint-dark text-black font-bold text-xs tracking-wide shadow-[0_6px_18px_rgba(0,229,153,0.22)] hover:scale-105 transition-all">
                    <span>Empezar Ahora</span>
                    <i data-lucide="arrow-right" class="w-4 h-4 stroke-[2.5]"></i>
                </button>
            </div>

        </div>
    </section> -->
      <!-- ========================================================================= -->
    <!-- 7. CALL TO ACTION & CONTACT BANNER -->
    <!-- ========================================================================= -->
    <section id="contacto" class="relative py-24 md:py-32 bg-[#081216] text-white overflow-hidden">
        
        <!-- Background Architecture Image with Warm Lights -->
        <div class="absolute inset-0 z-0">
            <img src="https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?auto=format&fit=crop&w=1600&q=80" 
                 alt="Oficinas AxSoft" 
                 class="w-full h-full object-cover opacity-20 filter contrast-125">
            <div class="absolute inset-0 bg-gradient-to-r from-[#081216] via-[#081216]/90 to-transparent"></div>
        </div>

        <div class="max-w-[1300px] mx-auto px-6 lg:px-12 relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
                
                <!-- Left: Headline & Button (col-span 7) -->
                <div class="lg:col-span-7 space-y-6">
                    <span class="text-mint font-semibold text-xs tracking-widest uppercase block">
                        Comienza Hoy
                    </span>
                    <h2 class="text-3xl sm:text-4xl lg:text-[46px] font-extrabold tracking-tight text-white leading-[1.18]">
                        ¿Listo para Llevar tu Negocio<br>
                        al Siguiente Nivel?
                    </h2>
                    <p class="text-gray-300 text-sm sm:text-base max-w-md leading-relaxed">
                        Cuéntanos sobre tu proyecto. Recibe asesoramiento de especialistas y un presupuesto personalizado sin compromiso.
                    </p>
                    <div class="flex flex-wrap items-center gap-4 pt-2">
                        <button onclick="openQuoteModal()" class="inline-flex items-center gap-2.5 px-8 py-3.5 rounded-full bg-mint hover:bg-mint-dark text-black font-bold text-sm tracking-wide shadow-[0_6px_18px_rgba(0,229,153,0.22)] hover:shadow-[0_6px_18px_rgba(0,229,153,0.22)] hover:scale-[1.03] transition-all duration-300">
                            <span>Solicitar Cotización Gratis</span>
                            <i data-lucide="arrow-right" class="w-4 h-4 stroke-[2.5]"></i>
                        </button>
                        <a href="https://wa.me/51957399289" target="_blank" class="inline-flex items-center gap-2 px-6 py-3.5 rounded-full border border-white/20 hover:border-mint text-white hover:text-mint font-semibold text-sm transition-colors">
                            <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" class="w-4 h-4 text-mint"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>
                            <span>WhatsApp</span>
                        </a>
                    </div>
                </div>

                <!-- Right: Contact Direct Info Cards (col-span 5) -->
                <div class="lg:col-span-5 bg-white/[0.04] border border-white/10 rounded-2xl p-6 sm:p-8 backdrop-blur-md space-y-5">
                    <h3 class="text-lg font-bold text-white mb-2">Información de Contacto</h3>
                    
                    <div class="flex items-start gap-3.5">
                        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true" class="w-5 h-5 shrink-0 mt-0.5">
                            <path d="M12 21s6.5-5.5 6.5-11a6.5 6.5 0 10-13 0c0 5.5 6.5 11 6.5 11z" stroke="#e2e8f0" stroke-width="1.6" stroke-linejoin="round"/>
                            <circle cx="12" cy="10" r="2.4" fill="#00e599" fill-opacity="0.35" stroke="#00e599" stroke-width="1.5"/>
                        </svg>
                        <div>
                            <span class="text-xs text-gray-400 block">Ubicación</span>
                            <span class="text-sm font-semibold text-white">Av. Francia 1057 - La Victoria, Lima, Perú</span>
                        </div>
                    </div>

                    <div class="flex items-start gap-3.5">
                        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true" class="w-5 h-5 shrink-0 mt-0.5">
                            <path d="M6.5 4.5h3l1.3 3.5-1.8 1.5a11 11 0 005.5 5.5l1.5-1.8 3.5 1.3v3a1.8 1.8 0 01-2 1.8C10 18.8 5.2 14 4.7 6.5a1.8 1.8 0 011.8-2z" fill="#00e599" fill-opacity="0.2" stroke="#e2e8f0" stroke-width="1.6" stroke-linejoin="round"/>
                            <path d="M14.5 5.5a4 4 0 014 4" stroke="#00e599" stroke-width="1.6" stroke-linecap="round"/>
                        </svg>
                        <div>
                            <span class="text-xs text-gray-400 block">WhatsApp &amp; Central</span>
                            <a href="https://wa.me/51957399289" target="_blank" class="text-sm font-semibold text-mint hover:underline">
                                +51 957 399 289
                            </a>
                        </div>
                    </div>

                    <div class="flex items-start gap-3.5">
                        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true" class="w-5 h-5 shrink-0 mt-0.5">
                            <rect x="3.5" y="5.5" width="17" height="13" rx="2.2" stroke="#e2e8f0" stroke-width="1.6"/>
                            <path d="M4.5 7.5L12 12.5l7.5-5" fill="#00e599" fill-opacity="0.22"/>
                            <path d="M4.5 7.5L12 12.5l7.5-5" stroke="#00e599" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        <div>
                            <span class="text-xs text-gray-400 block">Correo Electrónico</span>
                            <a href="mailto:contacto@axsoft.net.pe" class="text-sm font-semibold text-white hover:text-mint transition-colors">
                                contacto@axsoft.net.pe
                            </a>
                        </div>
                    </div>

                    <div class="pt-3 border-t border-white/10 flex items-center justify-between text-xs text-gray-400">
                        <span>Horario de atención:</span>
                        <span class="text-gray-200 font-medium">Lun - Vie: 9:00 am - 6:00 pm</span>
                    </div>
                </div>

            </div>
        </div>
    </section>


    <?php include 'includes/footer.php'; ?>


    <!-- ========================================================================= -->
    <!-- FLOATING WHATSAPP BUTTON -->
    <!-- ========================================================================= -->
    <aside aria-label="Contacto flotante" class="fixed bottom-6 right-6 z-40 flex items-center gap-2 group">
        <span class="hidden sm:inline-block bg-[#0b161b] text-white text-xs font-semibold px-3 py-1.5 rounded-full border border-mint/30 shadow-lg opacity-0 group-hover:opacity-100 transition-opacity">
            ¿En qué podemos ayudarte?
        </span>
        <a href="https://wa.me/51957399289?text=Hola%20AxSoft,%20deseo%20m%C3%A1s%20informaci%C3%B3n" 
           target="_blank" 
           rel="noopener noreferrer" 
           class="relative w-14 h-14 rounded-full bg-[#00e599] hover:bg-[#00c784] text-black flex items-center justify-center shadow-[0_6px_18px_rgba(0,229,153,0.22)] hover:scale-110 transition-transform duration-300"
           aria-label="Contactar por WhatsApp">
            <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" class="w-7 h-7"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>
            <span class="absolute -top-1 -right-1 w-3.5 h-3.5 bg-red-500 rounded-full border-2 border-[#06110f] animate-pulse"></span>
        </a>
    </aside>


    <!-- ========================================================================= -->
    <!-- MODAL: COTIZACIÓN (GET A QUOTE) -->
    <!-- ========================================================================= -->
    <div id="quote-modal" class="fixed inset-0 z-50 hidden bg-black/85 backdrop-blur-sm flex items-center justify-center p-4">
        <div class="bg-[#0b161b] border border-white/10 rounded-2xl max-w-lg w-full p-6 sm:p-8 relative text-white shadow-2xl max-h-[92vh] overflow-y-auto">
            <button onclick="closeQuoteModal()" class="absolute top-5 right-5 text-gray-400 hover:text-white p-1" aria-label="Cerrar ventana">
                <i data-lucide="x" class="w-6 h-6"></i>
            </button>

            <span class="text-mint text-xs font-bold uppercase tracking-wider">Inicia tu Proyecto</span>
            <h3 class="text-2xl font-bold mt-1 mb-2">Solicita una Cotización</h3>
            <p class="text-gray-400 text-sm mb-6">Cuéntanos sobre tu idea o requerimiento y un especialista te responderá a la brevedad.</p>

            <form onsubmit="handleFormSubmit(event)" id="quote-form" class="space-y-4">
                <div>
                    <label class="block text-xs font-medium text-gray-300 mb-1">Nombre Completo *</label>
                    <input type="text" id="quote-name" required placeholder="Ej: Juan Pérez" class="w-full px-4 py-3 rounded-xl bg-white/5 border border-white/10 text-white placeholder-gray-500 text-sm focus:outline-none focus:border-mint transition-colors">
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-medium text-gray-300 mb-1">Empresa / Negocio</label>
                        <input type="text" id="quote-company" placeholder="Ej: Inversiones SAC" class="w-full px-4 py-3 rounded-xl bg-white/5 border border-white/10 text-white placeholder-gray-500 text-sm focus:outline-none focus:border-mint transition-colors">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-300 mb-1">Teléfono / Celular *</label>
                        <input type="tel" id="quote-phone" required placeholder="Ej: 957 399 289" class="w-full px-4 py-3 rounded-xl bg-white/5 border border-white/10 text-white placeholder-gray-500 text-sm focus:outline-none focus:border-mint transition-colors">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-300 mb-1">Correo Electrónico *</label>
                    <input type="email" id="quote-email" required placeholder="juan@ejemplo.com" class="w-full px-4 py-3 rounded-xl bg-white/5 border border-white/10 text-white placeholder-gray-500 text-sm focus:outline-none focus:border-mint transition-colors">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-300 mb-1">Servicio de Interés</label>
                    <select id="quote-service" class="w-full px-4 py-3 rounded-xl bg-[#0e1c22] border border-white/10 text-white text-sm focus:outline-none focus:border-mint transition-colors">
                        <option value="Páginas Web">Páginas Web Corporativas</option>
                        <option value="Tiendas Virtuales">Tiendas Virtuales (E-Commerce)</option>
                        <option value="Facturación Electrónica">Facturación Electrónica &amp; Software Web</option>
                        <option value="Correos Corporativos">Correos Corporativos &amp; Cloud</option>
                        <option value="Software a Medida">Desarrollo de Software a Medida</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-300 mb-1">Detalles de la Consulta</label>
                    <textarea id="quote-details" rows="3" placeholder="Describe brevemente lo que tu negocio necesita..." class="w-full px-4 py-3 rounded-xl bg-white/5 border border-white/10 text-white placeholder-gray-500 text-sm focus:outline-none focus:border-mint transition-colors"></textarea>
                </div>
                <input type="text" id="quote-website" name="website" tabindex="-1" autocomplete="off" class="hidden" aria-hidden="true">
                <div id="quote-feedback" class="hidden text-xs font-medium rounded-xl px-4 py-3"></div>
                <button type="submit" id="quote-submit-btn" class="w-full py-3.5 rounded-full bg-mint text-black font-bold text-sm hover:bg-mint-dark transition-colors shadow-[0_6px_18px_rgba(0,229,153,0.22)] mt-2 flex items-center justify-center gap-2 disabled:opacity-60 disabled:cursor-not-allowed">
                    <span>Enviar Requerimiento</span>
                    <i data-lucide="send" class="w-4 h-4"></i>
                </button>
            </form>
        </div>
    </div>


    <!-- ========================================================================= -->
    <!-- JAVASCRIPT CONTROLLERS -->
    <!-- ========================================================================= -->
    <script>
        // Lucide Icons initialization
        lucide.createIcons();

        // Quote modal controls
        function openQuoteModal() {
            document.getElementById('quote-modal').classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }

        function closeQuoteModal() {
            document.getElementById('quote-modal').classList.add('hidden');
            document.body.style.overflow = 'auto';
        }

        function openQuoteWithService(serviceName) {
            const select = document.getElementById('quote-service');
            if (select) {
                for (let i = 0; i < select.options.length; i++) {
                    if (select.options[i].text.includes(serviceName) || select.options[i].value === serviceName) {
                        select.selectedIndex = i;
                        break;
                    }
                }
            }
            openQuoteModal();
        }

        // Form submit handler - envía correo real mediante PHPMailer (PHP 8)
        async function handleFormSubmit(e) {
            e.preventDefault();
            const form = document.getElementById('quote-form');
            const btn = document.getElementById('quote-submit-btn');
            const feedback = document.getElementById('quote-feedback');

            const payload = {
                nombre: document.getElementById('quote-name').value.trim(),
                empresa: document.getElementById('quote-company').value.trim(),
                telefono: document.getElementById('quote-phone').value.trim(),
                correo: document.getElementById('quote-email').value.trim(),
                servicio: document.getElementById('quote-service').value,
                detalles: document.getElementById('quote-details').value.trim(),
                website: (document.getElementById('quote-website') || {}).value || ''
            };

            const originalHtml = btn.innerHTML;
            btn.disabled = true;
            btn.innerHTML = '<span>Enviando...</span>';
            feedback.classList.add('hidden');

            try {
                const res = await fetch('enviar-contacto.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(payload)
                });
                const data = await res.json();

                feedback.className = data.ok
                    ? 'text-xs font-medium rounded-xl px-4 py-3 bg-mint/15 border border-mint/40 text-mint'
                    : 'text-xs font-medium rounded-xl px-4 py-3 bg-red-500/15 border border-red-500/40 text-red-300';
                feedback.textContent = data.message || (data.ok ? 'Mensaje enviado correctamente.' : 'No se pudo enviar el mensaje.');

                if (data.ok) {
                    form.reset();
                    setTimeout(() => {
                        closeQuoteModal();
                        feedback.classList.add('hidden');
                    }, 2200);
                }
            } catch (err) {
                feedback.className = 'text-xs font-medium rounded-xl px-4 py-3 bg-red-500/15 border border-red-500/40 text-red-300';
                feedback.textContent = 'Error de conexión al enviar el correo. Inténtalo nuevamente o escríbenos por WhatsApp.';
            } finally {
                btn.disabled = false;
                btn.innerHTML = originalHtml;
                lucide.createIcons();
            }
        }

        // Portfolio filter handler
        function filterPortfolio(category) {
            const cards = document.querySelectorAll('.portfolio-card');
            const buttons = document.querySelectorAll('.portfolio-filter-btn');

            buttons.forEach(btn => {
                if (btn.getAttribute('data-category') === category) {
                    btn.classList.add('bg-mint', 'text-black');
                    btn.classList.remove('bg-gray-100', 'text-gray-700');
                } else {
                    btn.classList.remove('bg-mint', 'text-black');
                    btn.classList.add('bg-gray-100', 'text-gray-700');
                }
            });

            cards.forEach(card => {
                if (category === 'all' || card.getAttribute('data-cat') === category) {
                    card.style.display = 'flex';
                } else {
                    card.style.display = 'none';
                }
            });
        }

        // Testimonial slider handler
        let currentTestim = 1;
        const totalTestim = 3;

        function setTestimSlide(index) {
            currentTestim = index;
            for (let i = 1; i <= totalTestim; i++) {
                const slide = document.getElementById(`testim-slide-${i}`);
                const dot = document.getElementById(`testim-dot-${i}`);
                if (slide && dot) {
                    if (i === currentTestim) {
                        slide.classList.remove('hidden');
                        slide.classList.add('block');
                        dot.classList.add('bg-mint', 'w-6');
                        dot.classList.remove('bg-white/30', 'w-2');
                    } else {
                        slide.classList.add('hidden');
                        slide.classList.remove('block');
                        dot.classList.remove('bg-mint', 'w-6');
                        dot.classList.add('bg-white/30', 'w-2');
                    }
                }
            }
        }

        function nextTestimSlide() {
            let next = currentTestim + 1;
            if (next > totalTestim) next = 1;
            setTestimSlide(next);
        }

        function prevTestimSlide() {
            let prev = currentTestim - 1;
            if (prev < 1) prev = totalTestim;
            setTestimSlide(prev);
        }

        // Escape key to close modal
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                closeQuoteModal();
            }
        });

        // Proyección exacta (homografía 3D) de la pantalla interactiva sobre el MacBook Pro 3D
        (function () {
            const box = document.getElementById('heroStudioBox');
            const screenEl = document.getElementById('heroLaptopScreen');
            if (!box || !screenEl) return;

            function solveLinear8(A, b) {
                const n = 8;
                const M = A.map((row, i) => [...row, b[i]]);
                for (let col = 0; col < n; col++) {
                    let pivot = col;
                    for (let r = col + 1; r < n; r++) {
                        if (Math.abs(M[r][col]) > Math.abs(M[pivot][col])) pivot = r;
                    }
                    [M[col], M[pivot]] = [M[pivot], M[col]];
                    const div = M[col][col] || 1e-12;
                    for (let c = col; c <= n; c++) M[col][c] /= div;
                    for (let r = 0; r < n; r++) {
                        if (r === col) continue;
                        const factor = M[r][col];
                        for (let c = col; c <= n; c++) M[r][c] -= factor * M[col][c];
                    }
                }
                return M.map(row => row[n]);
            }

            function alignLaptopScreen() {
                const bw = box.clientWidth;
                const bh = box.clientHeight;
                if (!bw || !bh) return;

                const sw = screenEl.offsetWidth;
                const sh = screenEl.offsetHeight;

                // 4 esquinas exactas del vidrio interior de la MacBook Pro en hero-3d-studio-wide.jpg
                const src = [[0, 0], [sw, 0], [sw, sh], [0, sh]];
                const dst = [
                    [bw * 0.352, bh * 0.343], // sup-izq
                    [bw * 0.663, bh * 0.365], // sup-der
                    [bw * 0.642, bh * 0.586], // inf-der
                    [bw * 0.329, bh * 0.540]  // inf-izq
                ];

                const A = [];
                const b = [];
                for (let i = 0; i < 4; i++) {
                    const [sx, sy] = src[i];
                    const [dx, dy] = dst[i];
                    A.push([sx, sy, 1, 0, 0, 0, -sx * dx, -sy * dx]);
                    b.push(dx);
                    A.push([0, 0, 0, sx, sy, 1, -sx * dy, -sy * dy]);
                    b.push(dy);
                }

                const [a, b1, c, d, e, f, g, h] = solveLinear8(A, b);
                screenEl.style.transform = `matrix3d(${a},${d},0,${g},${b1},${e},0,${h},0,0,1,0,${c},${f},0,1)`;
            }

            alignLaptopScreen();
            window.addEventListener('resize', alignLaptopScreen);
            if (typeof ResizeObserver !== 'undefined') {
                new ResizeObserver(alignLaptopScreen).observe(box);
            }
        })();
    </script>
</body>
</html>
