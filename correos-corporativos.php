<!DOCTYPE html>
<html lang="es" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Correos Corporativos Profesionales y Cloud - AxSoft SYSTEM. Cuentas con dominio propio (@tuempresa.com), seguridad antispam y soporte 24/7 en Perú.">
    <meta name="keywords" content="correos corporativos Perú, correo empresarial, hosting de correo, email profesional, AxSoft SYSTEM">
    <meta name="author" content="AxSoft SYSTEM">
    <title>Correos Corporativos Profesionales | AxSoft SYSTEM</title>
    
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
                url('assets/images/hero-scene-correos-corporativos.jpg');
            background-position: right center;
            background-size: cover;
            background-repeat: no-repeat;
        }

        /* Móvil: el degradado protege el texto de arriba hacia abajo */
        @media (max-width: 1023px) {
            .hero-ambient-bg {
                background-image:
                    linear-gradient(to bottom, rgba(6, 17, 15, 0.96) 0%, rgba(6, 17, 15, 0.88) 65%, rgba(6, 17, 15, 0.72) 100%),
                    url('assets/images/hero-scene-correos-corporativos.jpg');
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
                    <span class="text-mint">Correos Corporativos</span>
                </nav>

                <h1 class="text-3xl sm:text-4xl lg:text-[44px] font-bold text-white tracking-tight leading-[1.15] text-balance">
                    Correos Corporativos <span class="text-mint">Profesionales y Cloud.</span>
                </h1>

                <p class="text-gray-300 text-sm sm:text-base max-w-[520px] leading-relaxed">
                    Cuentas empresariales con tu propio dominio (<strong>ventas@tuempresa.com</strong>), filtros antispam avanzados, sincronización móvil y soporte permanente.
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
                        Imagen y Seguridad
                    </span>
                    <h2 class="text-3xl sm:text-4xl font-extrabold text-[#0f172a] tracking-tight leading-snug">
                        Deja de Usar Correos Gratuitos y Eleva la Reputación de Tu Empresa.
                    </h2>
                    <p class="text-gray-600 text-sm sm:text-base leading-relaxed">
                        Enviar cotizaciones desde cuentas personales de Gmail o Hotmail resta credibilidad a tu negocio. Con los planes de correo corporativo de AxSoft SYSTEM, garantizas que tus mensajes lleguen siempre a la bandeja de entrada, protegidos contra phishing y con panel de administración exclusivo.
                    </p>

                    <div class="space-y-3.5 pt-2">
                        <div class="flex items-start gap-3">
                            <div class="w-5 h-5 rounded-full bg-[#e6fbf4] text-[#00b87a] flex items-center justify-center shrink-0 mt-0.5">
                                <i data-lucide="check" class="w-3.5 h-3.5 stroke-[3]"></i>
                            </div>
                            <span class="text-sm text-gray-700 font-medium"><strong>Dominio Exclusivo (@tuempresa.com):</strong> Cuentas personalizadas para gerencia, ventas, cobranzas y soporte.</span>
                        </div>
                        <div class="flex items-start gap-3">
                            <div class="w-5 h-5 rounded-full bg-[#e6fbf4] text-[#00b87a] flex items-center justify-center shrink-0 mt-0.5">
                                <i data-lucide="check" class="w-3.5 h-3.5 stroke-[3]"></i>
                            </div>
                            <span class="text-sm text-gray-700 font-medium"><strong>Potente Filtro Antispam y Antivirus:</strong> Bloqueo proactivo de correos maliciosos y suplantación de identidad.</span>
                        </div>
                        <div class="flex items-start gap-3">
                            <div class="w-5 h-5 rounded-full bg-[#e6fbf4] text-[#00b87a] flex items-center justify-center shrink-0 mt-0.5">
                                <i data-lucide="check" class="w-3.5 h-3.5 stroke-[3]"></i>
                            </div>
                            <span class="text-sm text-gray-700 font-medium"><strong>Configuración en Outlook y Smartphones:</strong> Sincronización en tiempo real con iPhone, Android, Mac y Windows.</span>
                        </div>
                        <div class="flex items-start gap-3">
                            <div class="w-5 h-5 rounded-full bg-[#e6fbf4] text-[#00b87a] flex items-center justify-center shrink-0 mt-0.5">
                                <i data-lucide="check" class="w-3.5 h-3.5 stroke-[3]"></i>
                            </div>
                            <span class="text-sm text-gray-700 font-medium"><strong>Webmail Moderno en Español:</strong> Accede a tus bandejas desde cualquier navegador con interfaz rápida y limpia.</span>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-6 grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div class="bg-[#fbfcfd] hover:bg-white border border-gray-100 hover:border-gray-200 rounded-2xl p-6 shadow-sm hover:shadow-md transition-all group">
                        <div class="flex items-start justify-between mb-5">
                            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true" class="w-8 h-8">
                                <path d="M12 3l7.5 3v5.5c0 4.8-3.2 8.2-7.5 9.5-4.3-1.3-7.5-4.7-7.5-9.5V6L12 3z" fill="#00e599" fill-opacity="0.24" stroke="#0f172a" stroke-width="1.5" stroke-linejoin="round"/>
                                <path d="M9 12l2 2 4-4" stroke="#047857" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            <span class="text-[11px] font-bold tracking-widest text-gray-300 group-hover:text-[#047857] transition-colors">01</span>
                        </div>
                        <h3 class="text-base font-bold text-[#0f172a] mb-1">Seguridad Blindada</h3>
                        <p class="text-xs text-gray-500 leading-relaxed">Encriptación SSL/TLS para que tus comunicaciones confidenciales no sean interceptadas.</p>
                    </div>

                    <div class="bg-[#fbfcfd] hover:bg-white border border-gray-100 hover:border-gray-200 rounded-2xl p-6 shadow-sm hover:shadow-md transition-all group">
                        <div class="flex items-start justify-between mb-5">
                            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true" class="w-8 h-8">
                                <path d="M7.5 18.5h10a4 4 0 00.8-7.9A5.5 5.5 0 007.6 9.2 4.5 4.5 0 007.5 18.5z" fill="#00e599" fill-opacity="0.24" stroke="#0f172a" stroke-width="1.5" stroke-linejoin="round"/>
                                <circle cx="17" cy="14.5" r="1.4" fill="#047857"/>
                            </svg>
                            <span class="text-[11px] font-bold tracking-widest text-gray-300 group-hover:text-[#047857] transition-colors">02</span>
                        </div>
                        <h3 class="text-base font-bold text-[#0f172a] mb-1">Tecnología Cloud</h3>
                        <p class="text-xs text-gray-500 leading-relaxed">99.9% de tiempo de actividad garantizado sin caídas de servicio.</p>
                    </div>

                    <div class="bg-[#fbfcfd] hover:bg-white border border-gray-100 hover:border-gray-200 rounded-2xl p-6 shadow-sm hover:shadow-md transition-all group">
                        <div class="flex items-start justify-between mb-5">
                            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true" class="w-8 h-8">
                                <circle cx="9" cy="8.5" r="3" fill="#00e599" fill-opacity="0.32" stroke="#047857" stroke-width="1.5"/>
                                <path d="M3.5 19.5a5.5 5.5 0 0111 0" stroke="#0f172a" stroke-width="1.5" stroke-linecap="round"/>
                                <circle cx="16.5" cy="9.5" r="2.2" stroke="#0f172a" stroke-width="1.4"/>
                                <path d="M16 19.5h4.5a4 4 0 00-4-4" stroke="#0f172a" stroke-width="1.4" stroke-linecap="round"/>
                            </svg>
                            <span class="text-[11px] font-bold tracking-widest text-gray-300 group-hover:text-[#047857] transition-colors">03</span>
                        </div>
                        <h3 class="text-base font-bold text-[#0f172a] mb-1">Panel de Cuentas</h3>
                        <p class="text-xs text-gray-500 leading-relaxed">Crea, edita o elimina casillas de correo para nuevos colaboradores en segundos.</p>
                    </div>

                    <div class="bg-[#fbfcfd] hover:bg-white border border-gray-100 hover:border-gray-200 rounded-2xl p-6 shadow-sm hover:shadow-md transition-all group">
                        <div class="flex items-start justify-between mb-5">
                            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true" class="w-8 h-8">
                                <path d="M4.5 12a7.5 7.5 0 0115 0" stroke="#0f172a" stroke-width="1.5" stroke-linecap="round"/>
                                <rect x="3.5" y="12" width="3.5" height="6" rx="1.5" fill="#00e599" fill-opacity="0.32" stroke="#047857" stroke-width="1.4"/>
                                <rect x="17" y="12" width="3.5" height="6" rx="1.5" fill="#00e599" fill-opacity="0.32" stroke="#047857" stroke-width="1.4"/>
                                <path d="M19 18v1a2 2 0 01-2 2h-3" stroke="#0f172a" stroke-width="1.4" stroke-linecap="round"/>
                            </svg>
                            <span class="text-[11px] font-bold tracking-widest text-gray-300 group-hover:text-[#047857] transition-colors">04</span>
                        </div>
                        <h3 class="text-base font-bold text-[#0f172a] mb-1">Soporte Técnico 24/7</h3>
                        <p class="text-xs text-gray-500 leading-relaxed">Te ayudamos en la configuración en los celulares y computadoras de tu equipo.</p>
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
                    Productividad y Confianza
                </span>
                <h2 class="text-3xl sm:text-4xl font-extrabold tracking-tight">
                    ¿Qué Ganas al Cambiar a Correos Corporativos?
                </h2>
                <p class="text-gray-400 text-sm">
                    Diferencia a tu empresa de la informalidad y protege la información interna de tu organización.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-x-10 gap-y-10">
                <div class="border-t border-white/10 pt-6">
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true" class="w-6 h-6 mb-4">
                        <circle cx="12" cy="9" r="5.5" fill="#00e599" fill-opacity="0.22" stroke="#00e599" stroke-width="1.5"/>
                        <path d="M8.5 14l-1 7 4.5-2.5L16.5 21l-1-7" stroke="#e2e8f0" stroke-width="1.5" stroke-linejoin="round"/>
                    </svg>
                    <h3 class="text-lg font-bold mb-2">Imagen Corporativa Sólida</h3>
                    <p class="text-xs sm:text-sm text-gray-400 leading-relaxed">Cada email enviado refuerza el nombre de tu empresa frente a clientes, bancos y proveedores.</p>
                </div>

                <div class="border-t border-white/10 pt-6">
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true" class="w-6 h-6 mb-4">
                        <rect x="5" y="11" width="14" height="9.5" rx="2.2" fill="#00e599" fill-opacity="0.2" stroke="#e2e8f0" stroke-width="1.5"/>
                        <path d="M8.5 11V8a3.5 3.5 0 017 0v3" stroke="#00e599" stroke-width="1.6" stroke-linecap="round"/>
                        <circle cx="12" cy="15.5" r="1.2" fill="#00e599"/>
                    </svg>
                    <h3 class="text-lg font-bold mb-2">Propiedad de la Información</h3>
                    <p class="text-xs sm:text-sm text-gray-400 leading-relaxed">Si un colaborador deja la empresa, los correos y contactos quedan bajo tu control y no en manos de terceros.</p>
                </div>

                <div class="border-t border-white/10 pt-6">
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true" class="w-6 h-6 mb-4">
                        <path d="M4 13l2.2-7.5A1.5 1.5 0 017.6 4.5h8.8a1.5 1.5 0 011.4 1L20 13v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5z" stroke="#e2e8f0" stroke-width="1.5" stroke-linejoin="round"/>
                        <path d="M4 13h4.5l1.5 2.5h4L15.5 13H20" stroke="#00e599" stroke-width="1.6" stroke-linejoin="round"/>
                    </svg>
                    <h3 class="text-lg font-bold mb-2">Bandeja de Entrada Garantizada</h3>
                    <p class="text-xs sm:text-sm text-gray-400 leading-relaxed">Configuramos registros SPF, DKIM y DMARC para que tus correos no se desvíen nunca a la carpeta de SPAM.</p>
                </div>

                <div class="border-t border-white/10 pt-6">
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true" class="w-6 h-6 mb-4">
                        <rect x="3.5" y="5" width="17" height="14" rx="2.5" stroke="#e2e8f0" stroke-width="1.5"/>
                        <path d="M3.5 14h17" stroke="#e2e8f0" stroke-width="1.5"/>
                        <circle cx="16.5" cy="16.5" r="1.2" fill="#00e599"/>
                        <path d="M7 9.5h6" stroke="#00e599" stroke-width="1.6" stroke-linecap="round"/>
                    </svg>
                    <h3 class="text-lg font-bold mb-2">Copias de Seguridad Periódicas</h3>
                    <p class="text-xs sm:text-sm text-gray-400 leading-relaxed">Copias de respaldo de tus mensajes y archivos adjuntos para restaurarlos en caso de imprevistos.</p>
                </div>

                <div class="border-t border-white/10 pt-6">
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true" class="w-6 h-6 mb-4">
                        <rect x="6.5" y="2.5" width="11" height="19" rx="2.5" stroke="#e2e8f0" stroke-width="1.5"/>
                        <rect x="9" y="5.5" width="6" height="10.5" rx="1" fill="#00e599" fill-opacity="0.22" stroke="#00e599" stroke-width="1.3"/>
                        <path d="M10.5 18.5h3" stroke="#e2e8f0" stroke-width="1.5" stroke-linecap="round"/>
                    </svg>
                    <h3 class="text-lg font-bold mb-2">Acceso Móvil Instantáneo</h3>
                    <p class="text-xs sm:text-sm text-gray-400 leading-relaxed">Responde correos y adjunta cotizaciones desde tu teléfono estés donde estés con notificaciones push.</p>
                </div>

                <div class="border-t border-white/10 pt-6">
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true" class="w-6 h-6 mb-4">
                        <path d="M17 4l3 3-3 3" stroke="#00e599" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M4 11V9a2 2 0 012-2h14" stroke="#e2e8f0" stroke-width="1.5" stroke-linecap="round"/>
                        <path d="M7 20l-3-3 3-3" stroke="#00e599" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M20 13v2a2 2 0 01-2 2H4" stroke="#e2e8f0" stroke-width="1.5" stroke-linecap="round"/>
                    </svg>
                    <h3 class="text-lg font-bold mb-2">Migración sin Pérdida de Datos</h3>
                    <p class="text-xs sm:text-sm text-gray-400 leading-relaxed">Si ya tienes correos en otro proveedor, trasladamos tus mensajes y contactos sin interrumpir tu operación.</p>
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
                    <h3 class="text-lg font-bold text-white">¿Quieres tus correos con dominio propio?</h3>
                    <p class="text-xs text-gray-400">Actívalos hoy mismo con AxSoft y dale prestigio a tu comunicación.</p>
                </div>
            </div>

            <div>
                <button onclick="openQuoteModal()" class="inline-flex items-center gap-2 px-7 py-3 rounded-full bg-mint hover:bg-mint-dark text-black font-bold text-xs tracking-wide shadow-[0_6px_18px_rgba(0,229,153,0.22)] transition-colors">
                    <span>Cotizar Plan</span>
                    <i data-lucide="arrow-right" class="w-4 h-4 stroke-[2.5]"></i>
                </button>
            </div>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>

    <!-- WHATSAPP FLOTANTE -->
    <aside aria-label="Contacto flotante" class="fixed bottom-6 right-6 z-40 flex items-center gap-2 group">
        <a href="https://wa.me/51957399289?text=Hola%20AxSoft,%20deseo%20m%C3%A1s%20informaci%C3%B3n%20sobre%20Correos%20Corporativos" 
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

            <span class="text-mint text-xs font-bold uppercase tracking-wider">Correos Empresariales</span>
            <h3 class="text-2xl font-bold mt-1 mb-2">Cotizar Cuentas de Correo</h3>
            <p class="text-gray-400 text-sm mb-6">Indícanos cuántas cuentas necesitas y tu dominio actual o deseado.</p>

            <form onsubmit="handleFormSubmit(event)" id="quote-form" class="space-y-4">
                <input type="hidden" id="quote-service" value="Correos Corporativos">
                <div>
                    <label class="block text-xs font-medium text-gray-300 mb-1">Nombre Completo *</label>
                    <input type="text" id="quote-name" required placeholder="Ej: Patricia Gómez" class="w-full px-4 py-3 rounded-xl bg-white/5 border border-white/10 text-white placeholder-gray-500 text-sm focus:outline-none focus:border-mint">
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-medium text-gray-300 mb-1">Empresa</label>
                        <input type="text" id="quote-company" placeholder="Ej: Corporación Perú" class="w-full px-4 py-3 rounded-xl bg-white/5 border border-white/10 text-white placeholder-gray-500 text-sm focus:outline-none focus:border-mint">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-300 mb-1">Teléfono / WhatsApp *</label>
                        <input type="tel" id="quote-phone" required placeholder="Ej: 957 399 289" class="w-full px-4 py-3 rounded-xl bg-white/5 border border-white/10 text-white placeholder-gray-500 text-sm focus:outline-none focus:border-mint">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-300 mb-1">Correo de Contacto *</label>
                    <input type="email" id="quote-email" required placeholder="patricia@ejemplo.com" class="w-full px-4 py-3 rounded-xl bg-white/5 border border-white/10 text-white placeholder-gray-500 text-sm focus:outline-none focus:border-mint">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-300 mb-1">¿Cuántas cuentas necesitas y cuál es tu dominio?</label>
                    <textarea id="quote-details" rows="3" placeholder="Ej: Necesitamos 5 cuentas para el dominio mipyme.pe..." class="w-full px-4 py-3 rounded-xl bg-white/5 border border-white/10 text-white placeholder-gray-500 text-sm focus:outline-none focus:border-mint"></textarea>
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

