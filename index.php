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
                linear-gradient(to right, #06110f 0%, rgba(6, 17, 15, 0.95) 32%, rgba(6, 17, 15, 0.45) 58%, rgba(6, 17, 15, 0.1) 100%),
                url('assets/images/hero-scene-laptop.jpg');
            background-position: right center;
            background-size: cover;
            background-repeat: no-repeat;
        }

        /* Móvil: el degradado protege el texto de arriba hacia abajo */
        @media (max-width: 1023px) {
            .hero-ambient-bg {
                background-image:
                    linear-gradient(to bottom, #06110f 0%, rgba(6, 17, 15, 0.92) 55%, rgba(6, 17, 15, 0.55) 100%),
                    url('assets/images/hero-scene-laptop.jpg');
                background-position: center bottom;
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
    </style>
</head>
<body class="selection:bg-mint selection:text-black">

    <?php include 'includes/header.php'; ?>


    <!-- ========================================================================= -->
    <!-- 2. HERO SECTION -->
    <!-- ========================================================================= -->
    <section id="home" class="relative pt-28 pb-20 md:pt-36 md:pb-28 hero-ambient-bg overflow-hidden min-h-[660px] flex items-center">
        
        <div class="max-w-[1300px] mx-auto px-6 lg:px-12 relative z-10 w-full">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-6 items-center">
                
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
                        <a href="https://wa.me/51957399289?text=Hola%20AxSoft,%20deseo%20informaci%C3%B3n%20sobre%20sus%20servicios" target="_blank" rel="noopener noreferrer" aria-label="Escribir por WhatsApp (se abre en una pestaña nueva)" class="inline-flex items-center justify-center gap-2.5 px-7 py-3 rounded-full bg-mint hover:bg-mint-dark text-black font-bold text-[14px] tracking-wide shadow-[0_8px_24px_rgba(0,229,153,0.25)] hover:-translate-y-0.5 transition-[background-color,transform] duration-200 motion-reduce:transition-none motion-reduce:hover:transform-none">
                            <span>Escribir por WhatsApp</span>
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

                <!-- Right Column: Natural Spacing for Background Laptop Scene -->
                <div class="lg:col-span-6 min-h-[320px] sm:min-h-[420px] lg:min-h-[520px] relative mt-4 lg:mt-0 flex items-end justify-end">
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

            <!-- 4 Services Cards -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                
                <!-- Card 1: Páginas Web -->
                <div class="bg-[#fbfcfd] hover:bg-white rounded-[24px] p-8 border border-gray-100/90 shadow-[0_4px_20px_rgba(0,0,0,0.02)] hover:shadow-[0_12px_30px_rgba(0,0,0,0.08)] hover:-translate-y-1 transition-all duration-300 flex flex-col justify-between group">
                    <div>
                        <div class="w-[52px] h-[52px] rounded-full bg-[#e6fbf4] text-[#00b87a] flex items-center justify-center mb-7 group-hover:scale-110 transition-transform">
                            <i data-lucide="layout" class="w-6 h-6 stroke-[2]"></i>
                        </div>
                        <h3 class="text-[18px] font-bold text-[#0f172a] mb-3 leading-snug">
                            <a href="paginas-web.php" class="hover:text-[#047857] transition-colors">
                                Páginas Web<br>Corporativas
                            </a>
                        </h3>
                        <p class="text-[#6b7280] text-[13px] leading-relaxed mb-6">
                            Sitios modernos, rápidos y optimizados para celulares y tablets. Máximo impacto visual y posicionamiento en Google (SEO).
                        </p>
                    </div>
                    <div class="pt-4 border-t border-gray-100 flex items-center justify-between">
                        <a href="paginas-web.php" class="inline-flex items-center gap-1.5 text-xs font-bold text-[#047857] hover:text-[#065f46] transition-colors">
                            <span>Ver detalles</span>
                            <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                        </a>
                        <button onclick="openQuoteWithService('Páginas Web')" class="text-xs font-semibold text-gray-500 hover:text-black transition-colors">
                            Cotizar
                        </button>
                    </div>
                </div>

                <!-- Card 2: Tiendas Virtuales -->
                <div class="bg-[#fbfcfd] hover:bg-white rounded-[24px] p-8 border border-gray-100/90 shadow-[0_4px_20px_rgba(0,0,0,0.02)] hover:shadow-[0_12px_30px_rgba(0,0,0,0.08)] hover:-translate-y-1 transition-all duration-300 flex flex-col justify-between group">
                    <div>
                        <div class="w-[52px] h-[52px] rounded-full bg-[#ebf3fe] text-[#2563eb] flex items-center justify-center mb-7 group-hover:scale-110 transition-transform">
                            <i data-lucide="shopping-cart" class="w-6 h-6 stroke-[2]"></i>
                        </div>
                        <h3 class="text-[18px] font-bold text-[#0f172a] mb-3 leading-snug">
                            <a href="tiendas-virtuales.php" class="hover:text-[#2563eb] transition-colors">
                                Tiendas Virtuales<br>(E-Commerce)
                            </a>
                        </h3>
                        <p class="text-[#6b7280] text-[13px] leading-relaxed mb-6">
                            Vende tus productos por internet 24/7 con catálogo autogestionable, integración con pasarelas de pago (Yape, Plin, tarjetas) y control de pedidos.
                        </p>
                    </div>
                    <div class="pt-4 border-t border-gray-100 flex items-center justify-between">
                        <a href="tiendas-virtuales.php" class="inline-flex items-center gap-1.5 text-xs font-bold text-[#2563eb] hover:text-[#1d4ed8] transition-colors">
                            <span>Ver detalles</span>
                            <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                        </a>
                        <button onclick="openQuoteWithService('Tiendas Virtuales')" class="text-xs font-semibold text-gray-500 hover:text-black transition-colors">
                            Cotizar
                        </button>
                    </div>
                </div>

                <!-- Card 3: Facturación Electrónica & Software -->
                <div class="bg-[#fbfcfd] hover:bg-white rounded-[24px] p-8 border border-gray-100/90 shadow-[0_4px_20px_rgba(0,0,0,0.02)] hover:shadow-[0_12px_30px_rgba(0,0,0,0.08)] hover:-translate-y-1 transition-all duration-300 flex flex-col justify-between group">
                    <div>
                        <div class="w-[52px] h-[52px] rounded-full bg-[#fef2e8] text-[#c2410c] flex items-center justify-center mb-7 group-hover:scale-110 transition-transform">
                            <i data-lucide="receipt" class="w-6 h-6 stroke-[2]"></i>
                        </div>
                        <h3 class="text-[18px] font-bold text-[#0f172a] mb-3 leading-snug">
                            <a href="facturacion-electronica.php" class="hover:text-[#c2410c] transition-colors">
                                Facturación Electrónica<br>&amp; Software Web
                            </a>
                        </h3>
                        <p class="text-[#6b7280] text-[13px] leading-relaxed mb-6">
                            Sistemas a medida para emisión de boletas y facturas validadas por SUNAT, control de inventario en tiempo real, compras y reportes financieros.
                        </p>
                    </div>
                    <div class="pt-4 border-t border-gray-100 flex items-center justify-between">
                        <a href="facturacion-electronica.php" class="inline-flex items-center gap-1.5 text-xs font-bold text-[#c2410c] hover:text-[#9a3412] transition-colors">
                            <span>Ver detalles</span>
                            <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                        </a>
                        <button onclick="openQuoteWithService('Facturación Electrónica')" class="text-xs font-semibold text-gray-500 hover:text-black transition-colors">
                            Cotizar
                        </button>
                    </div>
                </div>

                <!-- Card 4: Correos Corporativos -->
                <div class="bg-[#fbfcfd] hover:bg-white rounded-[24px] p-8 border border-gray-100/90 shadow-[0_4px_20px_rgba(0,0,0,0.02)] hover:shadow-[0_12px_30px_rgba(0,0,0,0.08)] hover:-translate-y-1 transition-all duration-300 flex flex-col justify-between group">
                    <div>
                        <div class="w-[52px] h-[52px] rounded-full bg-[#f3e8ff] text-[#9333ea] flex items-center justify-center mb-7 group-hover:scale-110 transition-transform">
                            <i data-lucide="mail" class="w-6 h-6 stroke-[2]"></i>
                        </div>
                        <h3 class="text-[18px] font-bold text-[#0f172a] mb-3 leading-snug">
                            <a href="correos-corporativos.php" class="hover:text-[#9333ea] transition-colors">
                                Correos Corporativos<br>&amp; Hosting Cloud
                            </a>
                        </h3>
                        <p class="text-[#6b7280] text-[13px] leading-relaxed mb-6">
                            Cuentas profesionales con tu propio dominio (@tuempresa.com), filtros antispam avanzados, sincronización en móviles y alta seguridad.
                        </p>
                    </div>
                    <div class="pt-4 border-t border-gray-100 flex items-center justify-between">
                        <a href="correos-corporativos.php" class="inline-flex items-center gap-1.5 text-xs font-bold text-[#9333ea] hover:text-[#7e22ce] transition-colors">
                            <span>Ver detalles</span>
                            <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                        </a>
                        <button onclick="openQuoteWithService('Correos Corporativos')" class="text-xs font-semibold text-gray-500 hover:text-black transition-colors">
                            Cotizar
                        </button>
                    </div>
                </div>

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
                    <div class="relative w-full max-w-[520px]">
                        <img src="assets/images/about-workspace.png" 
                             alt="AxSoft SYSTEM - Equipo y Espacio Creativo" 
                             class="w-full h-auto object-contain filter drop-shadow-sm select-none"
                             onerror="this.src='assets/images/nosotros.png'">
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
                            <div class="flex items-center gap-2 mb-1.5 text-[#047857] font-bold text-xs uppercase tracking-wide">
                                <i data-lucide="target" class="w-4 h-4"></i>
                                <span>Misión</span>
                            </div>
                            <p class="text-xs text-gray-600 leading-relaxed">
                                Facilitar la transición de las empresas al mundo digital, conectando marcas con sus audiencias y superando expectativas.
                            </p>
                        </div>
                        <div class="p-4 rounded-xl bg-gray-50 border border-gray-100">
                            <div class="flex items-center gap-2 mb-1.5 text-[#047857] font-bold text-xs uppercase tracking-wide">
                                <i data-lucide="eye" class="w-4 h-4"></i>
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
            <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-8 gap-4 sm:gap-6 items-center justify-center">
                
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
                    <img src="assets/images/essence.png" alt="Essence" class="max-h-14 max-w-full object-contain">
                </div>

                <div class="bg-white rounded-xl p-4 flex items-center justify-center h-24 hover:scale-105 transition-transform duration-300 shadow-sm">
                    <img src="assets/images/gasfiservis.png" alt="Gasfiservis" class="max-h-14 max-w-full object-contain">
                </div>

                <div class="bg-white rounded-xl p-4 flex items-center justify-center h-24 hover:scale-105 transition-transform duration-300 shadow-sm">
                    <img src="assets/images/logo_zurhvac.png" alt="Zurhvac" class="max-h-14 max-w-full object-contain">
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

            <!-- 6 Features Grid (2 Rows x 3 Cols) -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 lg:gap-10">
                
                <!-- Feature 1: Custom Solutions -->
                <div class="flex items-start gap-4">
                    <div class="w-12 h-12 rounded-full border border-mint/40 bg-mint/10 text-mint flex items-center justify-center shrink-0 shadow-[0_6px_18px_rgba(0,229,153,0.22)]">
                        <i data-lucide="layout-grid" class="w-5 h-5 stroke-[2]"></i>
                    </div>
                    <div>
                        <h3 class="text-base font-bold text-white mb-1">Soluciones a Medida</h3>
                        <p class="text-sm text-gray-300 leading-relaxed">
                            Diseñadas según las necesidades únicas de tu negocio.
                        </p>
                    </div>
                </div>

                <!-- Feature 2: Modern Technology -->
                <div class="flex items-start gap-4">
                    <div class="w-12 h-12 rounded-full border border-mint/40 bg-mint/10 text-mint flex items-center justify-center shrink-0 shadow-[0_6px_18px_rgba(0,229,153,0.22)]">
                        <i data-lucide="cpu" class="w-5 h-5 stroke-[2]"></i>
                    </div>
                    <div>
                        <h3 class="text-base font-bold text-white mb-1">Tecnología Moderna</h3>
                        <p class="text-sm text-gray-300 leading-relaxed">
                            Plataformas rápidas, escalables y preparadas para el futuro.
                        </p>
                    </div>
                </div>

                <!-- Feature 3: On-Time Delivery -->
                <div class="flex items-start gap-4">
                    <div class="w-12 h-12 rounded-full border border-mint/40 bg-mint/10 text-mint flex items-center justify-center shrink-0 shadow-[0_6px_18px_rgba(0,229,153,0.22)]">
                        <i data-lucide="clock" class="w-5 h-5 stroke-[2]"></i>
                    </div>
                    <div>
                        <h3 class="text-base font-bold text-white mb-1">Entregas Puntuales</h3>
                        <p class="text-sm text-gray-300 leading-relaxed">
                            Cumplimiento estricto de cronogramas y compromisos.
                        </p>
                    </div>
                </div>

                <!-- Feature 4: Dedicated Support -->
                <div class="flex items-start gap-4">
                    <div class="w-12 h-12 rounded-full border border-mint/40 bg-mint/10 text-mint flex items-center justify-center shrink-0 shadow-[0_6px_18px_rgba(0,229,153,0.22)]">
                        <i data-lucide="headphones" class="w-5 h-5 stroke-[2]"></i>
                    </div>
                    <div>
                        <h3 class="text-base font-bold text-white mb-1">Soporte Dedicado</h3>
                        <p class="text-sm text-gray-300 leading-relaxed">
                            Acompañamiento continuo y asesoría técnica personalizada.
                        </p>
                    </div>
                </div>

                <!-- Feature 5: SEO Optimized -->
                <div class="flex items-start gap-4">
                    <div class="w-12 h-12 rounded-full border border-mint/40 bg-mint/10 text-mint flex items-center justify-center shrink-0 shadow-[0_6px_18px_rgba(0,229,153,0.22)]">
                        <i data-lucide="search" class="w-5 h-5 stroke-[2]"></i>
                    </div>
                    <div>
                        <h3 class="text-base font-bold text-white mb-1">Optimización SEO</h3>
                        <p class="text-sm text-gray-300 leading-relaxed">
                            Estructura optimizada para un alto posicionamiento en Google.
                        </p>
                    </div>
                </div>

                <!-- Feature 6: Result Driven -->
                <div class="flex items-start gap-4">
                    <div class="w-12 h-12 rounded-full border border-mint/40 bg-mint/10 text-mint flex items-center justify-center shrink-0 shadow-[0_6px_18px_rgba(0,229,153,0.22)]">
                        <i data-lucide="target" class="w-5 h-5 stroke-[2]"></i>
                    </div>
                    <div>
                        <h3 class="text-base font-bold text-white mb-1">Enfoque en Resultados</h3>
                        <p class="text-sm text-gray-300 leading-relaxed">
                            Tu crecimiento comercial y retorno de inversión son nuestra meta.
                        </p>
                    </div>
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
    <!-- SECTION: FROM OUR BLOG (Crisp White Background) -->
    <!-- ========================================================================= -->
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

            <!-- 3 Blog Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                
                <!-- Blog Card 1 -->
                <article class="group bg-[#fbfcfd] border border-gray-100 rounded-2xl overflow-hidden hover:shadow-xl transition-all duration-300 flex flex-col justify-between">
                    <div>
                        <div class="aspect-[16/10] bg-gray-900 overflow-hidden">
                            <img src="https://images.unsplash.com/photo-1550745165-9bc0b252726f?auto=format&fit=crop&w=800&q=80" alt="El Futuro del Desarrollo Web" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        </div>
                        <div class="p-6">
                            <span class="text-xs font-semibold text-gray-500 block mb-2">12 Mayo, 2026</span>
                            <h3 class="text-lg font-bold text-[#0f172a] group-hover:text-[#047857] transition-colors leading-snug">
                                El Futuro del Desarrollo Web y la Inteligencia Artificial en 2026
                            </h3>
                        </div>
                    </div>
                    <div class="px-6 pb-6">
                        <a href="#blog" class="inline-flex items-center gap-1.5 text-xs font-bold text-[#047857] hover:text-[#065f46] transition-colors">
                            <span>Leer Más</span>
                            <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                        </a>
                    </div>
                </article>

                <!-- Blog Card 2 -->
                <article class="group bg-[#fbfcfd] border border-gray-100 rounded-2xl overflow-hidden hover:shadow-xl transition-all duration-300 flex flex-col justify-between">
                    <div>
                        <div class="aspect-[16/10] bg-gray-900 overflow-hidden">
                            <img src="https://images.unsplash.com/photo-1581291518857-4e27b48ff24e?auto=format&fit=crop&w=800&q=80" alt="Por que una Tienda Virtual Aumenta Ventas" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        </div>
                        <div class="p-6">
                            <span class="text-xs font-semibold text-gray-500 block mb-2">28 Abril, 2026</span>
                            <h3 class="text-lg font-bold text-[#0f172a] group-hover:text-[#047857] transition-colors leading-snug">
                                ¿Por qué una Tienda Virtual Aumenta las Ventas de tu Empresa?
                            </h3>
                        </div>
                    </div>
                    <div class="px-6 pb-6">
                        <a href="#blog" class="inline-flex items-center gap-1.5 text-xs font-bold text-[#047857] hover:text-[#065f46] transition-colors">
                            <span>Leer Más</span>
                            <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                        </a>
                    </div>
                </article>

                <!-- Blog Card 3 -->
                <article class="group bg-[#fbfcfd] border border-gray-100 rounded-2xl overflow-hidden hover:shadow-xl transition-all duration-300 flex flex-col justify-between">
                    <div>
                        <div class="aspect-[16/10] bg-gray-900 overflow-hidden">
                            <img src="https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=800&q=80" alt="Claves para Elegir Facturación SUNAT" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        </div>
                        <div class="p-6">
                            <span class="text-xs font-semibold text-gray-500 block mb-2">15 Abril, 2026</span>
                            <h3 class="text-lg font-bold text-[#0f172a] group-hover:text-[#047857] transition-colors leading-snug">
                                Claves para Elegir tu Sistema de Facturación Electrónica SUNAT
                            </h3>
                        </div>
                    </div>
                    <div class="px-6 pb-6">
                        <a href="#blog" class="inline-flex items-center gap-1.5 text-xs font-bold text-[#047857] hover:text-[#065f46] transition-colors">
                            <span>Leer Más</span>
                            <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                        </a>
                    </div>
                </article>

            </div>
        </div>
    </section>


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
                    
                    <div class="flex items-start gap-4">
                        <div class="w-10 h-10 rounded-xl bg-mint/10 text-mint flex items-center justify-center shrink-0">
                            <i data-lucide="map-pin" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <span class="text-xs text-gray-400 block">Ubicación</span>
                            <span class="text-sm font-semibold text-white">Av. Francia 1057 - La Victoria, Lima, Perú</span>
                        </div>
                    </div>

                    <div class="flex items-start gap-4">
                        <div class="w-10 h-10 rounded-xl bg-mint/10 text-mint flex items-center justify-center shrink-0">
                            <i data-lucide="phone" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <span class="text-xs text-gray-400 block">WhatsApp &amp; Central</span>
                            <a href="https://wa.me/51957399289" target="_blank" class="text-sm font-semibold text-mint hover:underline">
                                +51 957 399 289
                            </a>
                        </div>
                    </div>

                    <div class="flex items-start gap-4">
                        <div class="w-10 h-10 rounded-xl bg-mint/10 text-mint flex items-center justify-center shrink-0">
                            <i data-lucide="mail" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <span class="text-xs text-gray-400 block">Correo Electrónico</span>
                            <a href="mailto:ventas@axsoft.net.pe" class="text-sm font-semibold text-white hover:text-mint transition-colors">
                                ventas@axsoft.net.pe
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


    <!-- ========================================================================= -->
    <!-- 8. FOOTER (Option C: Diseño de la Maqueta + Identidad AxSoft) -->
    <!-- ========================================================================= -->
    <footer class="bg-[#020d0b] text-gray-400 text-sm pt-14 pb-10 relative overflow-hidden">
        
        <!-- Decorative Ambient Wireframe Graphic (como en la imagen de referencia) -->
        <div class="absolute bottom-0 left-1/2 -translate-x-1/2 w-[700px] h-[220px] pointer-events-none opacity-20">
            <svg viewBox="0 0 600 200" xmlns="http://www.w3.org/2000/svg" class="w-full h-full stroke-mint fill-none stroke-[0.6]">
                <line x1="300" y1="10" x2="50" y2="190" />
                <line x1="300" y1="10" x2="150" y2="190" />
                <line x1="300" y1="10" x2="250" y2="190" />
                <line x1="300" y1="10" x2="350" y2="190" />
                <line x1="300" y1="10" x2="450" y2="190" />
                <line x1="300" y1="10" x2="550" y2="190" />
                <path d="M 50,190 Q 300,140 550,190" />
                <path d="M 120,150 Q 300,100 480,150" />
                <path d="M 180,110 Q 300,70 420,110" />
            </svg>
        </div>

        <div class="max-w-[1300px] mx-auto px-6 lg:px-12 relative z-10">
            
            <!-- Top Row: Logo | Centered Menu | Social Icons -->
            <div class="flex flex-col md:flex-row items-center justify-between gap-8">
                
                <!-- Left: Logo AxSoft -->
                <a href="#home" class="flex items-center gap-2.5 group">
                    <img src="assets/images/logo2.png" alt="AxSoft SYSTEM" class="h-8 w-auto transition-transform group-hover:scale-105" onerror="this.style.display='none'">
                    <div class="flex flex-col">
                        <span class="text-xl font-extrabold tracking-tight text-white group-hover:text-mint transition-colors leading-none">
                            Ax<span class="text-mint">Soft</span>
                        </span>
                        <span class="text-[11px] uppercase tracking-widest text-gray-500 font-semibold">SYSTEM</span>
                    </div>
                </a>

                <!-- Center: Navigation Links -->
                <nav class="flex flex-wrap items-center justify-center gap-6 sm:gap-8 text-xs sm:text-sm font-medium text-gray-300">
                    <a href="#home" class="hover:text-mint transition-colors">Inicio</a>
                    <a href="#about" class="hover:text-mint transition-colors">Nosotros</a>
                    <a href="#services" class="hover:text-mint transition-colors">Servicios</a>
                    <a href="#our-portfolio" class="hover:text-mint transition-colors">Portafolio</a>
                    <a href="#blog" class="hover:text-mint transition-colors">Blog</a>
                    <a href="#contacto" class="hover:text-mint transition-colors">Contacto</a>
                </nav>

                <!-- Right: Social Circle Buttons -->
                <div class="flex items-center gap-3">
                    <a href="https://wa.me/51957399289" target="_blank" rel="noopener noreferrer" class="w-8 h-8 rounded-full border border-white/10 bg-white/5 flex items-center justify-center text-gray-300 hover:border-mint hover:text-mint hover:bg-mint/10 transition-all" aria-label="WhatsApp AxSoft">
                        <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" class="w-4 h-4"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>
                    </a>
                    <a href="mailto:ventas@axsoft.net.pe" class="w-8 h-8 rounded-full border border-white/10 bg-white/5 flex items-center justify-center text-gray-300 hover:border-mint hover:text-mint hover:bg-mint/10 transition-all" aria-label="Email AxSoft">
                        <i data-lucide="mail" class="w-4 h-4"></i>
                    </a>
                    <a href="https://www.facebook.com/" target="_blank" rel="noopener noreferrer" class="w-8 h-8 rounded-full border border-white/10 bg-white/5 flex items-center justify-center text-gray-300 hover:border-mint hover:text-mint hover:bg-mint/10 transition-all" aria-label="Facebook AxSoft">
                        <i data-lucide="facebook" class="w-4 h-4"></i>
                    </a>
                    <a href="https://www.instagram.com/" target="_blank" rel="noopener noreferrer" class="w-8 h-8 rounded-full border border-white/10 bg-white/5 flex items-center justify-center text-gray-300 hover:border-mint hover:text-mint hover:bg-mint/10 transition-all" aria-label="Instagram AxSoft">
                        <i data-lucide="instagram" class="w-4 h-4"></i>
                    </a>
                </div>

            </div>

            <!-- Divider Line -->
            <div class="h-[1px] w-full bg-white/[0.08] my-8"></div>

            <!-- Bottom Row: Copyright Left | Tagline Right -->
            <div class="flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-gray-400">
                <div>
                    &copy; <?php echo date('Y'); ?> AxSoft SYSTEM. Todos los derechos reservados.
                </div>
                <div class="text-gray-400 hover:text-gray-200 transition-colors">
                    Tecnología que transforma tu negocio.
                </div>
            </div>

        </div>
    </footer>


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
                <button type="submit" class="w-full py-3.5 rounded-full bg-mint text-black font-bold text-sm hover:bg-mint-dark transition-colors shadow-[0_6px_18px_rgba(0,229,153,0.22)] mt-2 flex items-center justify-center gap-2">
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

        // Mobile menu toggle
        const menuBtn = document.getElementById('mobile-menu-btn');
        const mobileMenu = document.getElementById('mobile-menu');
        
        function toggleMobileMenu() {
            mobileMenu.classList.toggle('hidden');
        }

        if (menuBtn) {
            menuBtn.addEventListener('click', toggleMobileMenu);
        }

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

        // Form submit handler - sends via WhatsApp for instant conversion
        function handleFormSubmit(e) {
            e.preventDefault();
            const name = document.getElementById('quote-name').value;
            const company = document.getElementById('quote-company').value || 'Particular';
            const phone = document.getElementById('quote-phone').value;
            const email = document.getElementById('quote-email').value;
            const service = document.getElementById('quote-service').value;
            const details = document.getElementById('quote-details').value || 'Sin detalles adicionales';

            const message = `*Nueva Consulta desde la Web AxSoft*%0A%0A` +
                            `*Nombre:* ${encodeURIComponent(name)}%0A` +
                            `*Empresa:* ${encodeURIComponent(company)}%0A` +
                            `*Teléfono:* ${encodeURIComponent(phone)}%0A` +
                            `*Correo:* ${encodeURIComponent(email)}%0A` +
                            `*Servicio:* ${encodeURIComponent(service)}%0A` +
                            `*Detalles:* ${encodeURIComponent(details)}`;

            const whatsappUrl = `https://wa.me/51957399289?text=${message}`;

            alert('¡Muchas gracias por contactarnos, ' + name + '! Te redirigiremos a WhatsApp para atenderte de forma inmediata.');
            closeQuoteModal();
            document.getElementById('quote-form').reset();
            window.open(whatsappUrl, '_blank');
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
    </script>
</body>
</html>
