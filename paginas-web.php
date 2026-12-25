<!DOCTYPE html>
<html lang="es" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Diseño de Páginas Web Profesionales - AxSoft SYSTEM. Sitios web modernos, responsivos y optimizados para Google (SEO) en Perú.">
    <meta name="keywords" content="diseño web Perú, páginas web profesionales, desarrollo web, sitios responsivos, AxSoft SYSTEM">
    <meta name="author" content="AxSoft SYSTEM">
    <title>Diseño de Páginas Web Profesionales | AxSoft SYSTEM</title>
    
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
                url('assets/images/hero-scene-paginas-web.jpg?v=2');
            background-position: right center;
            background-size: cover;
            background-repeat: no-repeat;
        }

        /* Móvil: el degradado protege el texto de arriba hacia abajo */
        @media (max-width: 1023px) {
            .hero-ambient-bg {
                background-image:
                    linear-gradient(to bottom, rgba(6, 17, 15, 0.96) 0%, rgba(6, 17, 15, 0.88) 65%, rgba(6, 17, 15, 0.72) 100%),
                    url('assets/images/hero-scene-paginas-web.jpg?v=2');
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
                    <span class="text-mint">Páginas Web</span>
                </nav>

                <h1 class="text-3xl sm:text-4xl lg:text-[44px] font-bold text-white tracking-tight leading-[1.15] text-balance">
                    Diseño de Páginas Web <span class="text-mint">Profesionales.</span>
                </h1>

                <p class="text-gray-300 text-sm sm:text-base max-w-[520px] leading-relaxed">
                    Sitios web veloces, optimizados para Google y 100% adaptados a celulares y tablets para convertir visitas en clientes reales.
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
                        Tu Presencia Digital
                    </span>
                    <h2 class="text-3xl sm:text-4xl font-extrabold text-[#0f172a] tracking-tight leading-snug">
                        Tu Negocio Merece un Sitio Web que Inspire Confianza y Convierta.
                    </h2>
                    <p class="text-gray-600 text-sm sm:text-base leading-relaxed">
                        Un sitio web es la carta de presentación más importante de tu empresa en el mundo digital. En AxSoft SYSTEM combinamos estrategia comercial, diseño visual de vanguardia y arquitectura de código limpia para garantizar que tu marca destaque por encima de la competencia.
                    </p>

                    <div class="space-y-3.5 pt-2">
                        <div class="flex items-start gap-3">
                            <div class="w-5 h-5 rounded-full bg-[#e6fbf4] text-[#00b87a] flex items-center justify-center shrink-0 mt-0.5">
                                <i data-lucide="check" class="w-3.5 h-3.5 stroke-[3]"></i>
                            </div>
                            <span class="text-sm text-gray-700 font-medium"><strong>Diseño 100% Responsive:</strong> Se adapta perfectamente a smartphones, tablets y pantallas de escritorio.</span>
                        </div>
                        <div class="flex items-start gap-3">
                            <div class="w-5 h-5 rounded-full bg-[#e6fbf4] text-[#00b87a] flex items-center justify-center shrink-0 mt-0.5">
                                <i data-lucide="check" class="w-3.5 h-3.5 stroke-[3]"></i>
                            </div>
                            <span class="text-sm text-gray-700 font-medium"><strong>Optimizado para SEO:</strong> Estructurado para indexar rápidamente en los primeros lugares de Google.</span>
                        </div>
                        <div class="flex items-start gap-3">
                            <div class="w-5 h-5 rounded-full bg-[#e6fbf4] text-[#00b87a] flex items-center justify-center shrink-0 mt-0.5">
                                <i data-lucide="check" class="w-3.5 h-3.5 stroke-[3]"></i>
                            </div>
                            <span class="text-sm text-gray-700 font-medium"><strong>Velocidad de Carga Ultra Rápida:</strong> Código limpio y optimización de imágenes para máxima retención de visitantes.</span>
                        </div>
                        <div class="flex items-start gap-3">
                            <div class="w-5 h-5 rounded-full bg-[#e6fbf4] text-[#00b87a] flex items-center justify-center shrink-0 mt-0.5">
                                <i data-lucide="check" class="w-3.5 h-3.5 stroke-[3]"></i>
                            </div>
                            <span class="text-sm text-gray-700 font-medium"><strong>Integración con WhatsApp y Formularios:</strong> Canales directos para capturar leads y consultas al instante.</span>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-6 grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <!-- Feature 1 -->
                    <div class="bg-[#fbfcfd] hover:bg-white border border-gray-100 hover:border-gray-200 rounded-2xl p-6 shadow-sm hover:shadow-md transition-all group">
                        <div class="flex items-start justify-between mb-5">
                            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true" class="w-8 h-8">
                                <path d="M12 3a9 9 0 100 18 1.8 1.8 0 001.8-1.8c0-.5-.2-.9-.5-1.2-.3-.3-.5-.7-.5-1.2a1.8 1.8 0 011.8-1.8h2.1A4.3 4.3 0 0021 10.7C21 6.4 17 3 12 3z" stroke="#0f172a" stroke-width="1.5" stroke-linejoin="round"/>
                                <circle cx="8" cy="10" r="1.4" fill="#00e599"/>
                                <circle cx="12" cy="7.5" r="1.4" fill="#047857"/>
                                <circle cx="16" cy="10" r="1.4" fill="#00e599"/>
                            </svg>
                            <span class="text-[11px] font-bold tracking-widest text-gray-300 group-hover:text-[#047857] transition-colors">01</span>
                        </div>
                        <h3 class="text-base font-bold text-[#0f172a] mb-1">Diseño Personalizado</h3>
                        <p class="text-xs text-gray-500 leading-relaxed">Cada sitio es único y refleja la identidad corporativa y valores de tu marca.</p>
                    </div>

                    <!-- Feature 2 -->
                    <div class="bg-[#fbfcfd] hover:bg-white border border-gray-100 hover:border-gray-200 rounded-2xl p-6 shadow-sm hover:shadow-md transition-all group">
                        <div class="flex items-start justify-between mb-5">
                            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true" class="w-8 h-8">
                                <rect x="6.5" y="2.5" width="11" height="19" rx="2.5" stroke="#0f172a" stroke-width="1.5"/>
                                <rect x="9" y="5.5" width="6" height="10.5" rx="1" fill="#00e599" fill-opacity="0.3" stroke="#047857" stroke-width="1.3"/>
                                <path d="M10.5 18.5h3" stroke="#0f172a" stroke-width="1.5" stroke-linecap="round"/>
                            </svg>
                            <span class="text-[11px] font-bold tracking-widest text-gray-300 group-hover:text-[#047857] transition-colors">02</span>
                        </div>
                        <h3 class="text-base font-bold text-[#0f172a] mb-1">Responsive Design</h3>
                        <p class="text-xs text-gray-500 leading-relaxed">Visualización impecable en cualquier dispositivo y resolución.</p>
                    </div>

                    <!-- Feature 3 -->
                    <div class="bg-[#fbfcfd] hover:bg-white border border-gray-100 hover:border-gray-200 rounded-2xl p-6 shadow-sm hover:shadow-md transition-all group">
                        <div class="flex items-start justify-between mb-5">
                            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true" class="w-8 h-8">
                                <path d="M13.2 2.5L4.5 13.2h6.8L10.8 21.5l8.7-10.7h-6.8l.5-8.3z" fill="#00e599" fill-opacity="0.28" stroke="#0f172a" stroke-width="1.5" stroke-linejoin="round"/>
                            </svg>
                            <span class="text-[11px] font-bold tracking-widest text-gray-300 group-hover:text-[#047857] transition-colors">03</span>
                        </div>
                        <h3 class="text-base font-bold text-[#0f172a] mb-1">Carga Rápida</h3>
                        <p class="text-xs text-gray-500 leading-relaxed">Rendimiento optimizado para que los usuarios no abandonen tu web.</p>
                    </div>

                    <!-- Feature 4 -->
                    <div class="bg-[#fbfcfd] hover:bg-white border border-gray-100 hover:border-gray-200 rounded-2xl p-6 shadow-sm hover:shadow-md transition-all group">
                        <div class="flex items-start justify-between mb-5">
                            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true" class="w-8 h-8">
                                <circle cx="10.5" cy="10.5" r="6.5" fill="#00e599" fill-opacity="0.22" stroke="#0f172a" stroke-width="1.5"/>
                                <path d="M15.5 15.5L20.5 20.5" stroke="#0f172a" stroke-width="1.7" stroke-linecap="round"/>
                                <path d="M8 12l1.8-2 1.6 1.2 2.2-2.7" stroke="#047857" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            <span class="text-[11px] font-bold tracking-widest text-gray-300 group-hover:text-[#047857] transition-colors">04</span>
                        </div>
                        <h3 class="text-base font-bold text-[#0f172a] mb-1">SEO Integrado</h3>
                        <p class="text-xs text-gray-500 leading-relaxed">Buenas prácticas de posicionamiento orgánico en Google desde el día uno.</p>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- BENEFICIOS PARA TU EMPRESA -->
    <section class="py-24 bg-[#021513] text-white relative" style="background: radial-gradient(circle at 75% 45%, #052a25 0%, #021a17 45%, #011210 100%);">
        <div class="max-w-[1300px] mx-auto px-6 lg:px-12 relative z-10">
            <div class="text-center max-w-2xl mx-auto mb-16 space-y-3">
                <span class="text-mint font-semibold text-xs tracking-wider uppercase block">
                    Ventajas Estratégicas
                </span>
                <h2 class="text-3xl sm:text-4xl font-extrabold tracking-tight">
                    Beneficios Reales para tu Negocio
                </h2>
                <p class="text-gray-400 text-sm">
                    Invertir en una web profesional con AxSoft SYSTEM impulsa el retorno y reputación de tu empresa.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-x-10 gap-y-10">
                <!-- Beneficio 1 -->
                <div class="border-t border-white/10 pt-6">
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true" class="w-6 h-6 mb-4">
                        <circle cx="9" cy="8.5" r="3" fill="#00e599" fill-opacity="0.25" stroke="#00e599" stroke-width="1.5"/>
                        <path d="M3.5 19.5a5.5 5.5 0 0111 0" stroke="#e2e8f0" stroke-width="1.5" stroke-linecap="round"/>
                        <circle cx="16.5" cy="9.5" r="2.2" stroke="#e2e8f0" stroke-width="1.4"/>
                        <path d="M16 19.5h4.5a4 4 0 00-4-4" stroke="#e2e8f0" stroke-width="1.4" stroke-linecap="round"/>
                    </svg>
                    <h3 class="text-lg font-bold mb-2">Atrae Más Clientes</h3>
                    <p class="text-xs sm:text-sm text-gray-400 leading-relaxed">Un sitio web formal y bien estructurado genera confianza inmediata y multiplica las consultas comerciales.</p>
                </div>

                <!-- Beneficio 2 -->
                <div class="border-t border-white/10 pt-6">
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true" class="w-6 h-6 mb-4">
                        <path d="M3.5 17.5l5.5-5.5 4 3.5 7.5-8.5" stroke="#00e599" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M15.5 7h5v5" stroke="#e2e8f0" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    <h3 class="text-lg font-bold mb-2">Mejores Resultados de Venta</h3>
                    <p class="text-xs sm:text-sm text-gray-400 leading-relaxed">Estructura pensada para guiar al visitante hacia la acción: llamada telefónica, mensaje a WhatsApp o cotización.</p>
                </div>

                <!-- Beneficio 3 -->
                <div class="border-t border-white/10 pt-6">
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true" class="w-6 h-6 mb-4">
                        <path d="M12 3l7.5 3v5.5c0 4.8-3.2 8.2-7.5 9.5-4.3-1.3-7.5-4.7-7.5-9.5V6L12 3z" fill="#00e599" fill-opacity="0.18" stroke="#e2e8f0" stroke-width="1.5" stroke-linejoin="round"/>
                        <path d="M9 12l2 2 4-4" stroke="#00e599" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    <h3 class="text-lg font-bold mb-2">Seguridad Total (SSL)</h3>
                    <p class="text-xs sm:text-sm text-gray-400 leading-relaxed">Certificado de seguridad SSL incluido para proteger los datos de tus visitantes y cumplir las normas de Google.</p>
                </div>

                <!-- Beneficio 4 -->
                <div class="border-t border-white/10 pt-6">
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true" class="w-6 h-6 mb-4">
                        <path d="M4 7h16M4 12h16M4 17h16" stroke="#e2e8f0" stroke-width="1.5" stroke-linecap="round"/>
                        <circle cx="9" cy="7" r="2" fill="#00e599" stroke="#00e599" stroke-width="1.2"/>
                        <circle cx="15" cy="12" r="2" fill="#00e599" stroke="#00e599" stroke-width="1.2"/>
                        <circle cx="10.5" cy="17" r="2" fill="#00e599" stroke="#00e599" stroke-width="1.2"/>
                    </svg>
                    <h3 class="text-lg font-bold mb-2">Fácil de Administrar</h3>
                    <p class="text-xs sm:text-sm text-gray-400 leading-relaxed">Opciones de autogestión para actualizar contenidos, fotos y servicios fácilmente.</p>
                </div>

                <!-- Beneficio 5 -->
                <div class="border-t border-white/10 pt-6">
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true" class="w-6 h-6 mb-4">
                        <rect x="4" y="12" width="8" height="8" rx="1.8" stroke="#e2e8f0" stroke-width="1.5"/>
                        <path d="M14 4h6v6M20 4l-6.5 6.5" stroke="#00e599" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    <h3 class="text-lg font-bold mb-2">Escalable y Flexible</h3>
                    <p class="text-xs sm:text-sm text-gray-400 leading-relaxed">Tu web puede crecer con el tiempo: añadir carrito de compras, facturación o área de clientes.</p>
                </div>

                <!-- Beneficio 6 -->
                <div class="border-t border-white/10 pt-6">
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true" class="w-6 h-6 mb-4">
                        <path d="M4.5 12a7.5 7.5 0 0115 0" stroke="#e2e8f0" stroke-width="1.5" stroke-linecap="round"/>
                        <rect x="3.5" y="12" width="3.5" height="6" rx="1.5" fill="#00e599" fill-opacity="0.28" stroke="#00e599" stroke-width="1.4"/>
                        <rect x="17" y="12" width="3.5" height="6" rx="1.5" fill="#00e599" fill-opacity="0.28" stroke="#00e599" stroke-width="1.4"/>
                        <path d="M19 18v1a2 2 0 01-2 2h-3" stroke="#e2e8f0" stroke-width="1.4" stroke-linecap="round"/>
                    </svg>
                    <h3 class="text-lg font-bold mb-2">Soporte Continuo</h3>
                    <p class="text-xs sm:text-sm text-gray-400 leading-relaxed">Asistencia técnica especializada, respaldos de seguridad y mantenimiento preventivo garantizado.</p>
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
                    <h3 class="text-lg font-bold text-white">¿Listo para lanzar la web de tu empresa?</h3>
                    <p class="text-xs text-gray-400">Solicita una propuesta personalizada hoy mismo y despega online.</p>
                </div>
            </div>

            <div>
                <button onclick="openQuoteModal()" class="inline-flex items-center gap-2 px-7 py-3 rounded-full bg-mint hover:bg-mint-dark text-black font-bold text-xs tracking-wide shadow-[0_6px_18px_rgba(0,229,153,0.22)] transition-colors">
                    <span>Cotizar Ahora</span>
                    <i data-lucide="arrow-right" class="w-4 h-4 stroke-[2.5]"></i>
                </button>
            </div>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>

    <!-- WHATSAPP FLOTANTE -->
    <aside aria-label="Contacto flotante" class="fixed bottom-6 right-6 z-40 flex items-center gap-2 group">
        <a href="https://wa.me/51957399289?text=Hola%20AxSoft,%20deseo%20m%C3%A1s%20informaci%C3%B3n%20sobre%20P%C3%A1ginas%20Web" 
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

            <span class="text-mint text-xs font-bold uppercase tracking-wider">Cotización Web</span>
            <h3 class="text-2xl font-bold mt-1 mb-2">Páginas Web Profesionales</h3>
            <p class="text-gray-400 text-sm mb-6">Completa tus datos y te responderemos inmediatamente con una propuesta.</p>

            <form onsubmit="handleFormSubmit(event)" id="quote-form" class="space-y-4">
                <input type="hidden" id="quote-service" value="Páginas Web">
                <div>
                    <label class="block text-xs font-medium text-gray-300 mb-1">Nombre Completo *</label>
                    <input type="text" id="quote-name" required placeholder="Ej: Juan Pérez" class="w-full px-4 py-3 rounded-xl bg-white/5 border border-white/10 text-white placeholder-gray-500 text-sm focus:outline-none focus:border-mint">
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-medium text-gray-300 mb-1">Empresa</label>
                        <input type="text" id="quote-company" placeholder="Ej: Inversiones SAC" class="w-full px-4 py-3 rounded-xl bg-white/5 border border-white/10 text-white placeholder-gray-500 text-sm focus:outline-none focus:border-mint">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-300 mb-1">Teléfono / WhatsApp *</label>
                        <input type="tel" id="quote-phone" required placeholder="Ej: 957 399 289" class="w-full px-4 py-3 rounded-xl bg-white/5 border border-white/10 text-white placeholder-gray-500 text-sm focus:outline-none focus:border-mint">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-300 mb-1">Correo Electrónico *</label>
                    <input type="email" id="quote-email" required placeholder="juan@ejemplo.com" class="w-full px-4 py-3 rounded-xl bg-white/5 border border-white/10 text-white placeholder-gray-500 text-sm focus:outline-none focus:border-mint">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-300 mb-1">Detalles del Requerimiento</label>
                    <textarea id="quote-details" rows="3" placeholder="¿Qué tipo de sitio web necesitas?..." class="w-full px-4 py-3 rounded-xl bg-white/5 border border-white/10 text-white placeholder-gray-500 text-sm focus:outline-none focus:border-mint"></textarea>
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

