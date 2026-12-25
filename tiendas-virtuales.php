<!DOCTYPE html>
<html lang="es" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Tiendas Virtuales Profesionales (E-Commerce) - AxSoft SYSTEM. Vende online 24/7 con catálogo autogestionable y pasarelas de pago seguras en Perú.">
    <meta name="keywords" content="tiendas virtuales Perú, ecommerce, comercio electronico, pasarelas de pago, tienda online, AxSoft SYSTEM">
    <meta name="author" content="AxSoft SYSTEM">
    <title>Tiendas Virtuales Profesionales | AxSoft SYSTEM</title>
    
    <!-- Favicon -->
    <link rel="shortcut icon" href="assets/images/logo2.png" type="image/png">
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Lucide Icons CDN -->
    <script src="https://unpkg.com/lucide@latest"></script>
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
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

        .hero-ambient-bg {
            background-color: #06110f;
            background-image:
                linear-gradient(to right, #06110f 0%, rgba(6, 17, 15, 0.96) 40%, rgba(6, 17, 15, 0.65) 68%, rgba(6, 17, 15, 0.25) 100%),
                url('assets/images/hero-scene-tiendas-virtuales.jpg');
            background-position: right center;
            background-size: cover;
            background-repeat: no-repeat;
        }

        /* Móvil: el degradado protege el texto de arriba hacia abajo */
        @media (max-width: 1023px) {
            .hero-ambient-bg {
                background-image:
                    linear-gradient(to bottom, rgba(6, 17, 15, 0.96) 0%, rgba(6, 17, 15, 0.88) 65%, rgba(6, 17, 15, 0.72) 100%),
                    url('assets/images/hero-scene-tiendas-virtuales.jpg');
                background-position: right center;
            }
        }

        .header-glass {
            background: rgba(6, 17, 15, 0.88);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
        }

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
    </style>
</head>
<body class="selection:bg-mint selection:text-black">

    <?php include 'includes/header.php'; ?>

    <!-- PAGE HEADER / PORTADA DE SERVICIO -->
    <section class="relative pt-28 pb-14 md:pt-36 md:pb-20 hero-ambient-bg overflow-hidden border-b border-white/[0.06]">
        <div class="max-w-[1300px] mx-auto px-6 lg:px-12 relative z-10 w-full">
            <div class="max-w-[600px] space-y-4">

                <!-- Breadcrumb -->
                <nav aria-label="Ruta de navegación" class="flex items-center gap-2 text-xs font-medium text-gray-400">
                    <a href="index.php" class="hover:text-white transition-colors">Inicio</a>
                    <span class="text-gray-600">/</span>
                    <a href="index.php#services" class="hover:text-white transition-colors">Servicios</a>
                    <span class="text-gray-600">/</span>
                    <span class="text-mint">Tiendas Virtuales</span>
                </nav>

                <h1 class="text-3xl sm:text-4xl lg:text-[44px] font-bold text-white tracking-tight leading-[1.15] text-balance">
                    Tiendas Virtuales <span class="text-mint">Potentes y Rentables.</span>
                </h1>

                <p class="text-gray-300 text-sm sm:text-base max-w-[520px] leading-relaxed">
                    Vende tus productos 24/7 con tiendas online seguras, autogestionables y listas para cobrar con <strong>Yape, Plin, tarjetas y transferencias</strong>.
                </p>

            </div>
        </div>
    </section>

    <!-- DESCRIPCIÓN & VALOR -->
    <section class="py-24 bg-[#ffffff] text-gray-950">
        <div class="max-w-[1300px] mx-auto px-6 lg:px-12">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                
                <div class="lg:col-span-6 space-y-6">
                    <span class="text-[#00a86b] font-semibold text-xs tracking-wider uppercase block">
                        Vende por Internet
                    </span>
                    <h2 class="text-3xl sm:text-4xl font-extrabold text-[#0f172a] tracking-tight leading-snug">
                        Convierte Tu Catálogo en una Máquina de Ventas Digitales.
                    </h2>
                    <p class="text-gray-600 text-sm sm:text-base leading-relaxed">
                        Con AxSoft SYSTEM, tu tienda virtual no es solo un catálogo: es una plataforma de comercio electrónico profesional lista para procesar transacciones seguras, gestionar inventarios, automatizar pedidos y conectar con empresas de envío.
                    </p>

                    <div class="space-y-3.5 pt-2">
                        <div class="flex items-start gap-3">
                            <div class="w-5 h-5 rounded-full bg-[#e6fbf4] text-[#00b87a] flex items-center justify-center shrink-0 mt-0.5">
                                <i data-lucide="check" class="w-3.5 h-3.5 stroke-[3]"></i>
                            </div>
                            <span class="text-sm text-gray-700 font-medium"><strong>Pasarelas de Pago Integradas:</strong> Acepta pagos con Visa, Mastercard, American Express, Yape, Plin y pagos en efectivo.</span>
                        </div>
                        <div class="flex items-start gap-3">
                            <div class="w-5 h-5 rounded-full bg-[#e6fbf4] text-[#00b87a] flex items-center justify-center shrink-0 mt-0.5">
                                <i data-lucide="check" class="w-3.5 h-3.5 stroke-[3]"></i>
                            </div>
                            <span class="text-sm text-gray-700 font-medium"><strong>Control Total de Stock e Inventario:</strong> Alertas automáticas de productos agotados y gestión de variantes (tallas, colores).</span>
                        </div>
                        <div class="flex items-start gap-3">
                            <div class="w-5 h-5 rounded-full bg-[#e6fbf4] text-[#00b87a] flex items-center justify-center shrink-0 mt-0.5">
                                <i data-lucide="check" class="w-3.5 h-3.5 stroke-[3]"></i>
                            </div>
                            <span class="text-sm text-gray-700 font-medium"><strong>Calculadora de Envíos &amp; Delivery:</strong> Tarifas dinámicas por distrito o provincia y conexión con servicios courier.</span>
                        </div>
                        <div class="flex items-start gap-3">
                            <div class="w-5 h-5 rounded-full bg-[#e6fbf4] text-[#00b87a] flex items-center justify-center shrink-0 mt-0.5">
                                <i data-lucide="check" class="w-3.5 h-3.5 stroke-[3]"></i>
                            </div>
                            <span class="text-sm text-gray-700 font-medium"><strong>Panel Administrativo Simple:</strong> Sube y edita productos, precios y promociones sin necesidad de programar.</span>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-6 grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div class="bg-[#fbfcfd] hover:bg-white border border-gray-100 hover:border-gray-200 rounded-2xl p-6 shadow-sm hover:shadow-md transition-all group">
                        <div class="flex items-start justify-between mb-5">
                            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true" class="w-8 h-8">
                                <rect x="2.5" y="5" width="19" height="14" rx="2.5" stroke="#0f172a" stroke-width="1.5"/>
                                <path d="M2.5 9.5h19" stroke="#0f172a" stroke-width="1.5"/>
                                <rect x="5.5" y="13" width="5" height="3" rx="0.8" fill="#00e599" fill-opacity="0.38" stroke="#047857" stroke-width="1.2"/>
                            </svg>
                            <span class="text-[11px] font-bold tracking-widest text-gray-300 group-hover:text-[#047857] transition-colors">01</span>
                        </div>
                        <h3 class="text-base font-bold text-[#0f172a] mb-1">Pagos Seguros</h3>
                        <p class="text-xs text-gray-500 leading-relaxed">Protección antifraude y pasarelas oficiales certificadas.</p>
                    </div>

                    <div class="bg-[#fbfcfd] hover:bg-white border border-gray-100 hover:border-gray-200 rounded-2xl p-6 shadow-sm hover:shadow-md transition-all group">
                        <div class="flex items-start justify-between mb-5">
                            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true" class="w-8 h-8">
                                <path d="M12 3l8 4.5v9L12 21l-8-4.5v-9L12 3z" stroke="#0f172a" stroke-width="1.5" stroke-linejoin="round"/>
                                <path d="M12 3l8 4.5L12 12 4 7.5 12 3z" fill="#00e599" fill-opacity="0.28"/>
                                <path d="M12 12v9M4 7.5L12 12l8-4.5" stroke="#047857" stroke-width="1.4" stroke-linejoin="round"/>
                            </svg>
                            <span class="text-[11px] font-bold tracking-widest text-gray-300 group-hover:text-[#047857] transition-colors">02</span>
                        </div>
                        <h3 class="text-base font-bold text-[#0f172a] mb-1">Gestión de Catálogo</h3>
                        <p class="text-xs text-gray-500 leading-relaxed">Administra fácilmente cientos de categorías, marcas y ofertas.</p>
                    </div>

                    <div class="bg-[#fbfcfd] hover:bg-white border border-gray-100 hover:border-gray-200 rounded-2xl p-6 shadow-sm hover:shadow-md transition-all group">
                        <div class="flex items-start justify-between mb-5">
                            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true" class="w-8 h-8">
                                <path d="M4 19.5h16" stroke="#0f172a" stroke-width="1.5" stroke-linecap="round"/>
                                <rect x="5.5" y="12" width="3" height="7.5" rx="0.8" stroke="#0f172a" stroke-width="1.4"/>
                                <rect x="10.5" y="8.5" width="3" height="11" rx="0.8" stroke="#0f172a" stroke-width="1.4"/>
                                <rect x="15.5" y="4.5" width="3" height="15" rx="0.8" fill="#00e599" fill-opacity="0.35" stroke="#047857" stroke-width="1.4"/>
                            </svg>
                            <span class="text-[11px] font-bold tracking-widest text-gray-300 group-hover:text-[#047857] transition-colors">03</span>
                        </div>
                        <h3 class="text-base font-bold text-[#0f172a] mb-1">Reportes de Venta</h3>
                        <p class="text-xs text-gray-500 leading-relaxed">Métricas claras de ingresos, productos más vendidos y carritos abandonados.</p>
                    </div>

                    <div class="bg-[#fbfcfd] hover:bg-white border border-gray-100 hover:border-gray-200 rounded-2xl p-6 shadow-sm hover:shadow-md transition-all group">
                        <div class="flex items-start justify-between mb-5">
                            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true" class="w-8 h-8">
                                <path d="M3 6.5h11v10H3v-10z" fill="#00e599" fill-opacity="0.22" stroke="#0f172a" stroke-width="1.5" stroke-linejoin="round"/>
                                <path d="M14 9.5h4l3 3.5v3.5h-7v-7z" stroke="#0f172a" stroke-width="1.5" stroke-linejoin="round"/>
                                <circle cx="7" cy="17.5" r="2" fill="#fff" stroke="#047857" stroke-width="1.5"/>
                                <circle cx="17.5" cy="17.5" r="2" fill="#fff" stroke="#047857" stroke-width="1.5"/>
                            </svg>
                            <span class="text-[11px] font-bold tracking-widest text-gray-300 group-hover:text-[#047857] transition-colors">04</span>
                        </div>
                        <h3 class="text-base font-bold text-[#0f172a] mb-1">Envíos Eficientes</h3>
                        <p class="text-xs text-gray-500 leading-relaxed">Seguimiento de pedidos para que tus clientes sepan cuándo llegará su compra.</p>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- BENEFICIOS PARA TU NEGOCIO -->
    <section class="py-24 bg-[#021513] text-white relative" style="background: radial-gradient(circle at 75% 45%, #052a25 0%, #021a17 45%, #011210 100%);">
        <div class="max-w-[1300px] mx-auto px-6 lg:px-12 relative z-10">
            <div class="text-center max-w-2xl mx-auto mb-16 space-y-3">
                <span class="text-mint font-semibold text-xs tracking-wider uppercase block">
                    Crecimiento Exponencial
                </span>
                <h2 class="text-3xl sm:text-4xl font-extrabold tracking-tight">
                    Beneficios del Comercio Electrónico con AxSoft
                </h2>
                <p class="text-gray-400 text-sm">
                    Multiplica el alcance de tu negocio más allá de las limitaciones de una tienda física.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-x-10 gap-y-10">
                <div class="border-t border-white/10 pt-6">
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true" class="w-6 h-6 mb-4">
                        <circle cx="12" cy="12" r="8.5" stroke="#e2e8f0" stroke-width="1.5"/>
                        <path d="M12 7.5V12l3 2" stroke="#00e599" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                        <circle cx="12" cy="12" r="1.4" fill="#00e599"/>
                    </svg>
                    <h3 class="text-lg font-bold mb-2">Ventas 24/7 sin Horarios</h3>
                    <p class="text-xs sm:text-sm text-gray-400 leading-relaxed">Tu negocio sigue vendiendo mientras duermes o atiendes otros aspectos estratégicos de tu empresa.</p>
                </div>

                <div class="border-t border-white/10 pt-6">
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true" class="w-6 h-6 mb-4">
                        <circle cx="12" cy="12" r="8.5" fill="#00e599" fill-opacity="0.14" stroke="#e2e8f0" stroke-width="1.5"/>
                        <path d="M3.5 12h17M12 3.5c2.5 2.5 3.5 5.5 3.5 8.5s-1 6-3.5 8.5c-2.5-2.5-3.5-5.5-3.5-8.5s1-6 3.5-8.5z" stroke="#00e599" stroke-width="1.4"/>
                    </svg>
                    <h3 class="text-lg font-bold mb-2">Alcance a Todo el Perú</h3>
                    <p class="text-xs sm:text-sm text-gray-400 leading-relaxed">Llega a clientes en Lima y todas las provincias del país sin abrir sucursales físicas costosas.</p>
                </div>

                <div class="border-t border-white/10 pt-6">
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true" class="w-6 h-6 mb-4">
                        <rect x="5" y="11" width="14" height="9.5" rx="2.2" fill="#00e599" fill-opacity="0.2" stroke="#e2e8f0" stroke-width="1.5"/>
                        <path d="M8.5 11V8a3.5 3.5 0 017 0v3" stroke="#00e599" stroke-width="1.6" stroke-linecap="round"/>
                        <circle cx="12" cy="15.5" r="1.2" fill="#00e599"/>
                    </svg>
                    <h3 class="text-lg font-bold mb-2">Transacciones Blindadas</h3>
                    <p class="text-xs sm:text-sm text-gray-400 leading-relaxed">Encriptación de extremo a extremo para generar la máxima confianza de tus compradores.</p>
                </div>

                <div class="border-t border-white/10 pt-6">
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true" class="w-6 h-6 mb-4">
                        <path d="M17 4l3 3-3 3" stroke="#00e599" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M4 11V9a2 2 0 012-2h14" stroke="#e2e8f0" stroke-width="1.5" stroke-linecap="round"/>
                        <path d="M7 20l-3-3 3-3" stroke="#00e599" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M20 13v2a2 2 0 01-2 2H4" stroke="#e2e8f0" stroke-width="1.5" stroke-linecap="round"/>
                    </svg>
                    <h3 class="text-lg font-bold mb-2">Automatización de Cobros</h3>
                    <p class="text-xs sm:text-sm text-gray-400 leading-relaxed">Confirmación instantánea de pagos para que prepares los despachos con rapidez.</p>
                </div>

                <div class="border-t border-white/10 pt-6">
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true" class="w-6 h-6 mb-4">
                        <circle cx="9" cy="8.5" r="3" fill="#00e599" fill-opacity="0.25" stroke="#00e599" stroke-width="1.5"/>
                        <path d="M3.5 19.5a5.5 5.5 0 0111 0" stroke="#e2e8f0" stroke-width="1.5" stroke-linecap="round"/>
                        <circle cx="16.5" cy="9.5" r="2.2" stroke="#e2e8f0" stroke-width="1.4"/>
                        <path d="M16 19.5h4.5a4 4 0 00-4-4" stroke="#e2e8f0" stroke-width="1.4" stroke-linecap="round"/>
                    </svg>
                    <h3 class="text-lg font-bold mb-2">Fidelización de Clientes</h3>
                    <p class="text-xs sm:text-sm text-gray-400 leading-relaxed">Base de datos de compradores para cupones de descuento, emails y promociones personalizadas.</p>
                </div>

                <div class="border-t border-white/10 pt-6">
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true" class="w-6 h-6 mb-4">
                        <path d="M4.5 12a7.5 7.5 0 0115 0" stroke="#e2e8f0" stroke-width="1.5" stroke-linecap="round"/>
                        <rect x="3.5" y="12" width="3.5" height="6" rx="1.5" fill="#00e599" fill-opacity="0.28" stroke="#00e599" stroke-width="1.4"/>
                        <rect x="17" y="12" width="3.5" height="6" rx="1.5" fill="#00e599" fill-opacity="0.28" stroke="#00e599" stroke-width="1.4"/>
                        <path d="M19 18v1a2 2 0 01-2 2h-3" stroke="#e2e8f0" stroke-width="1.4" stroke-linecap="round"/>
                    </svg>
                    <h3 class="text-lg font-bold mb-2">Soporte y Capacitación</h3>
                    <p class="text-xs sm:text-sm text-gray-400 leading-relaxed">Te enseñamos a gestionar tus productos y pedidos, y te respaldamos ante cualquier consulta técnica.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- PRE-FOOTER BANNER -->
    <section class="py-14 bg-[#031310] border-t border-b border-white/[0.08] text-white">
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
                    <h3 class="text-lg font-bold text-white">¿Quieres empezar a vender por internet?</h3>
                    <p class="text-xs text-gray-400">Solicita una demostración o propuesta a tu medida hoy mismo.</p>
                </div>
            </div>

            <div>
                <button onclick="openQuoteModal()" class="inline-flex items-center gap-2 px-7 py-3 rounded-full bg-mint hover:bg-mint-dark text-black font-bold text-xs tracking-wide shadow-[0_6px_18px_rgba(0,229,153,0.22)] transition-colors">
                    <span>Cotizar Tienda</span>
                    <i data-lucide="arrow-right" class="w-4 h-4 stroke-[2.5]"></i>
                </button>
            </div>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>

    <!-- WHATSAPP FLOTANTE -->
    <aside aria-label="Contacto flotante" class="fixed bottom-6 right-6 z-40 flex items-center gap-2 group">
        <a href="https://wa.me/51957399289?text=Hola%20AxSoft,%20deseo%20m%C3%A1s%20informaci%C3%B3n%20sobre%20Tiendas%20Virtuales" 
           target="_blank" 
           class="relative w-14 h-14 rounded-full bg-[#00e599] hover:bg-[#00c784] text-black flex items-center justify-center shadow-[0_0_25px_rgba(0,229,153,0.5)] hover:scale-110 transition-transform duration-300">
            <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" class="w-7 h-7"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>
            <span class="absolute -top-1 -right-1 w-3.5 h-3.5 bg-red-500 rounded-full border-2 border-[#06110f] animate-pulse"></span>
        </a>
    </aside>

    <!-- MODAL COTIZACIÓN -->
    <div id="quote-modal" class="fixed inset-0 z-50 hidden bg-black/85 backdrop-blur-sm flex items-center justify-center p-4">
        <div class="bg-[#0b161b] border border-white/10 rounded-2xl max-w-lg w-full p-6 sm:p-8 relative text-white shadow-2xl">
            <button onclick="closeQuoteModal()" class="absolute top-5 right-5 text-gray-400 hover:text-white p-1">
                <i data-lucide="x" class="w-6 h-6"></i>
            </button>

            <span class="text-mint text-xs font-bold uppercase tracking-wider">Cotización E-Commerce</span>
            <h3 class="text-2xl font-bold mt-1 mb-2">Tiendas Virtuales</h3>
            <p class="text-gray-400 text-sm mb-6">Déjanos tus datos y un especialista te contactará para armar tu tienda online.</p>

            <form onsubmit="handleFormSubmit(event)" id="quote-form" class="space-y-4">
                <input type="hidden" id="quote-service" value="Tiendas Virtuales">
                <div>
                    <label class="block text-xs font-medium text-gray-300 mb-1">Nombre Completo *</label>
                    <input type="text" id="quote-name" required placeholder="Ej: María Rojas" class="w-full px-4 py-3 rounded-xl bg-white/5 border border-white/10 text-white placeholder-gray-500 text-sm focus:outline-none focus:border-mint">
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-medium text-gray-300 mb-1">Empresa / Marca</label>
                        <input type="text" id="quote-company" placeholder="Ej: Moda SAC" class="w-full px-4 py-3 rounded-xl bg-white/5 border border-white/10 text-white placeholder-gray-500 text-sm focus:outline-none focus:border-mint">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-300 mb-1">Teléfono / WhatsApp *</label>
                        <input type="tel" id="quote-phone" required placeholder="Ej: 957 399 289" class="w-full px-4 py-3 rounded-xl bg-white/5 border border-white/10 text-white placeholder-gray-500 text-sm focus:outline-none focus:border-mint">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-300 mb-1">Correo Electrónico *</label>
                    <input type="email" id="quote-email" required placeholder="maria@ejemplo.com" class="w-full px-4 py-3 rounded-xl bg-white/5 border border-white/10 text-white placeholder-gray-500 text-sm focus:outline-none focus:border-mint">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-300 mb-1">Detalles de tus productos</label>
                    <textarea id="quote-details" rows="3" placeholder="¿Qué productos venderás y qué pasarelas de pago te interesan?..." class="w-full px-4 py-3 rounded-xl bg-white/5 border border-white/10 text-white placeholder-gray-500 text-sm focus:outline-none focus:border-mint"></textarea>
                </div>
                <input type="text" id="quote-website" name="website" tabindex="-1" autocomplete="off" class="hidden" aria-hidden="true">
                <div id="quote-feedback" class="hidden text-xs font-medium rounded-xl px-4 py-3"></div>
                <button type="submit" id="quote-submit-btn" class="w-full py-3.5 rounded-full bg-mint text-black font-bold text-sm hover:bg-mint-dark transition-colors shadow-[0_0_20px_rgba(0,229,153,0.35)] mt-2 flex items-center justify-center gap-2 disabled:opacity-60 disabled:cursor-not-allowed">
                    <span>Enviar Requerimiento</span>
                    <i data-lucide="send" class="w-4 h-4"></i>
                </button>
            </form>
        </div>
    </div>

    <script>
        lucide.createIcons();

        function openQuoteModal() {
            document.getElementById('quote-modal').classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }

        function closeQuoteModal() {
            document.getElementById('quote-modal').classList.add('hidden');
            document.body.style.overflow = 'auto';
        }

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

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') closeQuoteModal();
        });
    </script>
</body>
</html>

