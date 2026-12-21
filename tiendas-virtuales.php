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
            background: radial-gradient(circle at 75% 38%, #0e2b24 0%, #081a17 40%, #06110f 85%);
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

        /* Escena 3D de la portada */
        .hero3d { perspective: 1500px; perspective-origin: 50% 45%; }
        .hero3d-scene {
            position: relative; width: 520px; height: 430px; margin: 0 auto;
            transform-style: preserve-3d;
            transform: rotateX(var(--rx, 6deg)) rotateY(var(--ry, -16deg));
            transition: transform .25s cubic-bezier(.22,1,.36,1);
        }
        .h3d { position: absolute; transform-style: preserve-3d; }
        .h3d-screen { left: 2%; top: 10%; width: 84%; height: 56%; transform-origin: 50% 100%; transform: rotateX(5deg); border-radius: 12px; border: 7px solid #3b4953; background: radial-gradient(circle at 70% 30%,#1c6b5a 0%,#0e3a33 40%,#071a17 85%); box-shadow: 0 0 0 1px rgba(255,255,255,.08), 0 30px 60px rgba(0,0,0,.55); }
        .h3d-deck { left: 2%; top: calc(10% + 56%); width: 84%; height: 40%; transform-origin: 50% 0; transform: rotateX(76deg); border-radius: 3px 3px 14px 14px; background: linear-gradient(180deg,#4a5a63,#27353c); border: 1px solid rgba(255,255,255,.2); border-top: 3px solid #5d6e78; }
        .h3d-deck::before { content:""; position:absolute; inset: 14% 8% 40% 8%; border-radius: 4px; background: repeating-linear-gradient(90deg, rgba(255,255,255,.07) 0 14px, transparent 14px 17px), repeating-linear-gradient(0deg, transparent 0 10px, rgba(0,0,0,.35) 10px 12px); }
        .h3d-deck::after { content:""; position:absolute; left:34%; right:34%; bottom:12%; height:22%; border-radius:4px; background: rgba(255,255,255,.06); border:1px solid rgba(255,255,255,.08); }
        .h3d-glow { left: 6%; top: 0; width: 80%; height: 80%; transform: translateZ(-60px); background: radial-gradient(closest-side, rgba(0,229,153,.28), transparent 75%); filter: blur(10px); }
        .h3d-card { border-radius: 12px; overflow: hidden; background: #fff; box-shadow: 0 28px 50px rgba(0,0,0,.5); }
        .h3d-float { animation: h3dFloat 6s ease-in-out infinite; }
        @keyframes h3dFloat { 0%,100% { translate: 0 0; } 50% { translate: 0 -8px; } }
        @media (prefers-reduced-motion: reduce) { .h3d-float { animation: none; } .hero3d-scene { transition: none; } }
        @media (max-width: 1023px) { .hero3d-scene { transform: rotateX(4deg) rotateY(-10deg) scale(.82); transform-origin: 50% 0; } .hero3d-wrap { height: 360px; } }
        @media (max-width: 1023px) { .h3d-phone { right: 15% !important; transform: translateZ(110px) !important; } }
        @media (max-width: 480px) { .hero3d-scene { transform: rotateX(4deg) rotateY(-4deg) scale(.6); transform-origin: 50% 0; left: -9%; } .hero3d-wrap { height: 270px; } }

        /* Caja 3D de la tienda */
        .box3d { position:absolute; left:50%; top:56%; width:230px; height:120px; margin-left:-115px; transform-style:preserve-3d; transform: rotateX(-22deg) rotateY(14deg); }
        .box3d > div { position:absolute; backface-visibility:visible; }
        .bx-front { inset:0; transform: translateZ(85px); background:linear-gradient(180deg,#1d2b73,#13005a); border:1px solid rgba(255,255,255,.12); display:flex; align-items:center; justify-content:center; }
        .bx-back { inset:0; transform: translateZ(-85px); background:#0b0040; }
        .bx-left { width:170px; height:120px; left:-28px; transform: rotateY(-90deg); background:linear-gradient(180deg,#17106a,#0e0050); border:1px solid rgba(255,255,255,.1); }
        .bx-right { width:170px; height:120px; right:-28px; transform: rotateY(90deg); background:linear-gradient(180deg,#17106a,#0e0050); border:1px solid rgba(255,255,255,.1); }
        .bx-bottom { left:0; top:0; width:230px; height:170px; margin-top:-25px; transform: translateY(120px) rotateX(90deg); background:#070030; }
        .bx-flap-f { left:0; top:-52px; width:230px; height:52px; transform-origin:50% 100%; transform: translateZ(85px) rotateX(-62deg); background:linear-gradient(180deg,#1d2b73,#2a3a96); border:1px solid rgba(255,255,255,.12); }
        .bx-flap-b { left:0; top:-52px; width:230px; height:52px; transform-origin:50% 100%; transform: translateZ(-85px) rotateX(62deg); background:#2a3a96; border:1px solid rgba(255,255,255,.12); }
        .bx-top { left:0; top:0; width:230px; height:170px; transform-origin:50% 0; transform: translateZ(-85px) rotateX(90deg); background: radial-gradient(ellipse at 50% 55%, #0c3b3a 0%, #050133 55%, #030020 100%); border:2px solid #3a4aa8; box-sizing:border-box; }
        .bx-tape { position:absolute; left:50%; top:0; bottom:0; width:34px; margin-left:-17px; background:rgba(3,201,136,.9); }
        .bx-logo { position:relative; width:54px; height:54px; border-radius:12px; background:#fff; padding:7px; box-shadow:0 6px 14px rgba(0,0,0,.35); }
        .bx-shadow { position:absolute; left:50%; top:78%; width:300px; height:60px; margin-left:-150px; border-radius:50%; background:radial-gradient(closest-side, rgba(0,0,0,.55), transparent 75%); transform: translateZ(-120px) rotateX(75deg); }
        @media (max-width:1023px){ .box3d{ transform: rotateX(-22deg) rotateY(10deg); } .h3d-yape{ right:14% !important; transform: translateZ(60px) !important; } }
        @media (max-width:480px){ .box3d{ top:46%; } }
    </style>
</head>
<body class="selection:bg-mint selection:text-black">

    <?php include 'includes/header.php'; ?>

    <!-- HERO SECTION -->
    <section class="relative pt-32 pb-20 md:pt-40 md:pb-28 hero-ambient-bg overflow-hidden">
        <div class="max-w-[1300px] mx-auto px-6 lg:px-12 relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
                
                <div class="lg:col-span-7 space-y-6">

                    <h1 class="text-4xl sm:text-5xl lg:text-[52px] font-bold text-white tracking-tight leading-[1.14] text-balance">
                        Tiendas Virtuales <span class="text-mint">Potentes y Rentables.</span>
                    </h1>

                    <p class="text-gray-300 text-base max-w-[540px] leading-relaxed">
                        Vende tus productos por internet las 24 horas del día. Desarrollamos tiendas online seguras, autogestionables y listas para cobrar con <strong>Yape, Plin, tarjetas de crédito/débito y transferencias</strong>.
                    </p>

                    <div class="flex flex-col sm:flex-row sm:flex-wrap sm:items-center gap-3 sm:gap-4 pt-2">
                        <a href="https://wa.me/51957399289?text=Hola%20AxSoft,%20deseo%20cotizar%20una%20tienda%20virtual" target="_blank" rel="noopener noreferrer" aria-label="Escribir por WhatsApp (se abre en una pestaña nueva)" class="inline-flex items-center justify-center gap-2.5 px-8 py-3.5 rounded-full bg-mint hover:bg-mint-dark text-black font-bold text-sm tracking-wide shadow-[0_8px_24px_rgba(0,229,153,0.25)] hover:-translate-y-0.5 transition-[background-color,transform] duration-200 motion-reduce:transition-none motion-reduce:hover:transform-none">
                            <span>Escribir por WhatsApp</span>
                            <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" class="w-4 h-4"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>
                        </a>
                        <button onclick="openQuoteModal()" class="inline-flex items-center justify-center gap-2 px-7 py-3.5 rounded-full border border-white/20 hover:border-mint text-white hover:text-mint font-semibold text-sm transition-colors">
                            <span>Solicitar Cotización</span>
                            <i data-lucide="arrow-right" class="w-4 h-4"></i>
                        </button>
                    </div>
                </div>

                <div class="lg:col-span-5" aria-hidden="true">
                    <div class="hero3d hero3d-wrap relative overflow-visible h-[400px]" id="hero3d">
                        <div class="hero3d-scene" id="hero3dScene">
                            <div class="h3d h3d-glow" style="top:10%"></div>
                            <div class="bx-shadow"></div>

                            <!-- Caja -->
                            <div class="box3d">
                                <div class="bx-back"></div>
                                <div class="bx-left"></div>
                                <div class="bx-right"></div>
                                <div class="bx-front"><div class="bx-tape"></div><div class="bx-logo"><img src="assets/images/logo2.png" alt="" class="w-full h-full object-contain"></div></div>
                                <div class="bx-top"></div>
                            </div>

                            <!-- Lo que sale de la tienda -->
                            <div class="h3d h3d-card h3d-float" style="left:22%; top:27%; width:25%; transform: translateZ(-30px) rotate(-6deg); animation-delay:-1s">
                                <div class="h-[64px] bg-gradient-to-br from-[#13005a] to-[#1c82ad]"></div>
                                <div class="p-2 bg-white"><div class="text-[10px] font-semibold text-gray-700 leading-tight">Polo básico</div><div class="text-[11px] font-extrabold text-[#047857]">S/ 49.90</div></div>
                            </div>
                            <div class="h3d h3d-card h3d-float" style="left:50%; top:20%; width:25%; transform: translateZ(-10px) rotate(5deg); animation-delay:-3s">
                                <div class="h-[64px] bg-gradient-to-br from-[#03c988] to-[#1c82ad]"></div>
                                <div class="p-2 bg-white"><div class="text-[10px] font-semibold text-gray-700 leading-tight">Casaca urbana</div><div class="text-[11px] font-extrabold text-[#047857]">S/ 129.00</div></div>
                            </div>
                            <div class="h3d h3d-card h3d-float p-2.5" style="left:-4%; top:30%; width:32%; transform: translateZ(90px) rotate(-4deg); animation-delay:-2s">
                                <p class="text-[10px] font-bold text-[#047857] leading-tight">¡Pedido confirmado!</p>
                                <p class="text-[9px] text-gray-600 leading-snug mt-0.5">Nueva venta. Total: S/ 178.90</p>
                            </div>
                            <div class="h3d h3d-card h3d-float h3d-yape px-3 py-2 !rounded-full" style="right:-2%; top:34%; transform: translateZ(110px); animation-delay:-4s">
                                <p class="text-[10px] font-bold text-[#13005a] whitespace-nowrap">Yape · Plin · Tarjeta</p>
                            </div>
                        </div>
                    </div>
                    <p class="mt-2 text-center lg:text-left text-xs text-gray-400">Ejemplo ilustrativo: tus productos salen de tu tienda al cliente.</p>
                </div>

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
                    <div class="bg-[#fbfcfd] border border-gray-100 rounded-2xl p-6 shadow-sm hover:shadow-md transition-shadow">
                        <div class="w-12 h-12 rounded-xl bg-[#e6fbf4] text-[#00b87a] flex items-center justify-center mb-4">
                            <i data-lucide="credit-card" class="w-6 h-6"></i>
                        </div>
                        <h3 class="text-base font-bold text-[#0f172a] mb-1">Pagos Seguros</h3>
                        <p class="text-xs text-gray-500 leading-relaxed">Protección antifraude y pasarelas oficiales certificadas.</p>
                    </div>

                    <div class="bg-[#fbfcfd] border border-gray-100 rounded-2xl p-6 shadow-sm hover:shadow-md transition-shadow">
                        <div class="w-12 h-12 rounded-xl bg-[#ebf3fe] text-[#2563eb] flex items-center justify-center mb-4">
                            <i data-lucide="package" class="w-6 h-6"></i>
                        </div>
                        <h3 class="text-base font-bold text-[#0f172a] mb-1">Gestión de Catálogo</h3>
                        <p class="text-xs text-gray-500 leading-relaxed">Administra fácilmente cientos de categorías, marcas y ofertas.</p>
                    </div>

                    <div class="bg-[#fbfcfd] border border-gray-100 rounded-2xl p-6 shadow-sm hover:shadow-md transition-shadow">
                        <div class="w-12 h-12 rounded-xl bg-[#fef2e8] text-[#ea580c] flex items-center justify-center mb-4">
                            <i data-lucide="bar-chart-3" class="w-6 h-6"></i>
                        </div>
                        <h3 class="text-base font-bold text-[#0f172a] mb-1">Reportes de Venta</h3>
                        <p class="text-xs text-gray-500 leading-relaxed">Métricas claras de ingresos, productos más vendidos y carritos abandonados.</p>
                    </div>

                    <div class="bg-[#fbfcfd] border border-gray-100 rounded-2xl p-6 shadow-sm hover:shadow-md transition-shadow">
                        <div class="w-12 h-12 rounded-xl bg-[#f3e8ff] text-[#9333ea] flex items-center justify-center mb-4">
                            <i data-lucide="truck" class="w-6 h-6"></i>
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

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <div class="p-7 rounded-2xl bg-white/[0.04] border border-white/10 hover:border-mint/50 transition-colors">
                    <div class="w-10 h-10 rounded-lg bg-mint/10 text-mint flex items-center justify-center mb-4">
                        <i data-lucide="dollar-sign" class="w-5 h-5"></i>
                    </div>
                    <h3 class="text-lg font-bold mb-2">Ventas 24/7 sin Horarios</h3>
                    <p class="text-xs sm:text-sm text-gray-400 leading-relaxed">Tu negocio sigue vendiendo mientras duermes o atiendes otros aspectos estratégicos de tu empresa.</p>
                </div>

                <div class="p-7 rounded-2xl bg-white/[0.04] border border-white/10 hover:border-mint/50 transition-colors">
                    <div class="w-10 h-10 rounded-lg bg-mint/10 text-mint flex items-center justify-center mb-4">
                        <i data-lucide="globe" class="w-5 h-5"></i>
                    </div>
                    <h3 class="text-lg font-bold mb-2">Alcance a Todo el Perú</h3>
                    <p class="text-xs sm:text-sm text-gray-400 leading-relaxed">Llega a clientes en Lima y todas las provincias del país sin abrir sucursales físicas costosas.</p>
                </div>

                <div class="p-7 rounded-2xl bg-white/[0.04] border border-white/10 hover:border-mint/50 transition-colors">
                    <div class="w-10 h-10 rounded-lg bg-mint/10 text-mint flex items-center justify-center mb-4">
                        <i data-lucide="lock" class="w-5 h-5"></i>
                    </div>
                    <h3 class="text-lg font-bold mb-2">Transacciones Blindadas</h3>
                    <p class="text-xs sm:text-sm text-gray-400 leading-relaxed">Encriptación de extremo a extremo para generar la máxima confianza de tus compradores.</p>
                </div>

                <div class="p-7 rounded-2xl bg-white/[0.04] border border-white/10 hover:border-mint/50 transition-colors">
                    <div class="w-10 h-10 rounded-lg bg-mint/10 text-mint flex items-center justify-center mb-4">
                        <i data-lucide="repeat" class="w-5 h-5"></i>
                    </div>
                    <h3 class="text-lg font-bold mb-2">Automatización de Cobros</h3>
                    <p class="text-xs sm:text-sm text-gray-400 leading-relaxed">Confirmación instantánea de pagos para que prepares los despachos con rapidez.</p>
                </div>

                <div class="p-7 rounded-2xl bg-white/[0.04] border border-white/10 hover:border-mint/50 transition-colors">
                    <div class="w-10 h-10 rounded-lg bg-mint/10 text-mint flex items-center justify-center mb-4">
                        <i data-lucide="users-round" class="w-5 h-5"></i>
                    </div>
                    <h3 class="text-lg font-bold mb-2">Fidelización de Clientes</h3>
                    <p class="text-xs sm:text-sm text-gray-400 leading-relaxed">Base de datos de compradores para cupones de descuento, emails y promociones personalizadas.</p>
                </div>

                <div class="p-7 rounded-2xl bg-white/[0.04] border border-white/10 hover:border-mint/50 transition-colors">
                    <div class="w-10 h-10 rounded-lg bg-mint/10 text-mint flex items-center justify-center mb-4">
                        <i data-lucide="headphones" class="w-5 h-5"></i>
                    </div>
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

    <!-- FOOTER OPTION C -->
    <footer class="bg-[#020d0b] text-gray-400 text-sm pt-14 pb-10 relative overflow-hidden">
        <div class="max-w-[1300px] mx-auto px-6 lg:px-12 relative z-10">
            <div class="flex flex-col md:flex-row items-center justify-between gap-8">
                <a href="index.php" class="flex items-center gap-2.5 group">
                    <img src="assets/images/logo2.png" alt="AxSoft SYSTEM" class="h-8 w-auto transition-transform group-hover:scale-105">
                    <div class="flex flex-col">
                        <span class="text-xl font-extrabold tracking-tight text-white group-hover:text-mint transition-colors leading-none">
                            Ax<span class="text-mint">Soft</span>
                        </span>
                        <span class="text-[8px] uppercase tracking-widest text-gray-500 font-semibold">SYSTEM</span>
                    </div>
                </a>

                <nav class="flex flex-wrap items-center justify-center gap-6 sm:gap-8 text-xs sm:text-sm font-medium text-gray-300">
                    <a href="index.php" class="hover:text-mint transition-colors">Inicio</a>
                    <a href="paginas-web.php" class="hover:text-mint transition-colors">Páginas Web</a>
                    <a href="tiendas-virtuales.php" class="text-mint">Tiendas Virtuales</a>
                    <a href="facturacion-electronica.php" class="hover:text-mint transition-colors">Facturación</a>
                    <a href="correos-corporativos.php" class="hover:text-mint transition-colors">Correos</a>
                    <a href="index.php#contacto" class="hover:text-mint transition-colors">Contacto</a>
                </nav>

                <div class="flex items-center gap-3">
                    <a href="https://wa.me/51957399289" target="_blank" rel="noopener noreferrer" class="w-8 h-8 rounded-full border border-white/10 bg-white/5 flex items-center justify-center text-gray-300 hover:border-mint hover:text-mint hover:bg-mint/10 transition-all">
                        <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" class="w-4 h-4"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>
                    </a>
                    <a href="mailto:ventas@axsoft.net.pe" class="w-8 h-8 rounded-full border border-white/10 bg-white/5 flex items-center justify-center text-gray-300 hover:border-mint hover:text-mint hover:bg-mint/10 transition-all">
                        <i data-lucide="mail" class="w-4 h-4"></i>
                    </a>
                </div>
            </div>

            <div class="h-[1px] w-full bg-white/[0.08] my-8"></div>

            <div class="flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-gray-400">
                <div>&copy; <?php echo date('Y'); ?> AxSoft SYSTEM. Todos los derechos reservados.</div>
                <div>Designed for a better tomorrow.</div>
            </div>
        </div>
    </footer>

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
                <button type="submit" class="w-full py-3.5 rounded-full bg-mint text-black font-bold text-sm hover:bg-mint-dark transition-colors shadow-[0_0_20px_rgba(0,229,153,0.35)] mt-2 flex items-center justify-center gap-2">
                    <span>Enviar Requerimiento</span>
                    <i data-lucide="send" class="w-4 h-4"></i>
                </button>
            </form>
        </div>
    </div>

    <script>
        lucide.createIcons();

        const menuBtn = document.getElementById('mobile-menu-btn');
        const mobileMenu = document.getElementById('mobile-menu');
        if (menuBtn) {
            menuBtn.addEventListener('click', () => mobileMenu.classList.toggle('hidden'));
        }

        function openQuoteModal() {
            document.getElementById('quote-modal').classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }

        function closeQuoteModal() {
            document.getElementById('quote-modal').classList.add('hidden');
            document.body.style.overflow = 'auto';
        }

        function handleFormSubmit(e) {
            e.preventDefault();
            const name = document.getElementById('quote-name').value;
            const company = document.getElementById('quote-company').value || 'Particular';
            const phone = document.getElementById('quote-phone').value;
            const email = document.getElementById('quote-email').value;
            const service = document.getElementById('quote-service').value;
            const details = document.getElementById('quote-details').value || 'Sin detalles';

            const message = `*Cotización desde la Web AxSoft - ${service}*%0A%0A` +
                            `*Nombre:* ${encodeURIComponent(name)}%0A` +
                            `*Empresa:* ${encodeURIComponent(company)}%0A` +
                            `*Teléfono:* ${encodeURIComponent(phone)}%0A` +
                            `*Correo:* ${encodeURIComponent(email)}%0A` +
                            `*Detalles:* ${encodeURIComponent(details)}`;

            const whatsappUrl = `https://wa.me/51957399289?text=${message}`;
            alert('¡Gracias ' + name + '! Te conectaremos con nuestro asesor vía WhatsApp.');
            closeQuoteModal();
            window.open(whatsappUrl, '_blank');
        }

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') closeQuoteModal();
        });
    </script>
    <script>
        (function () {
            var hero = document.getElementById('hero3d'), scene = document.getElementById('hero3dScene');
            if (!hero || !scene || window.matchMedia('(prefers-reduced-motion: reduce), (pointer: coarse)').matches) return;
            var raf = null;
            hero.closest('section').addEventListener('mousemove', function (e) {
                var r = hero.getBoundingClientRect();
                var x = Math.max(-1, Math.min(1, (e.clientX - (r.left + r.width / 2)) / (window.innerWidth / 2)));
                var y = Math.max(-1, Math.min(1, (e.clientY - (r.top + r.height / 2)) / (window.innerHeight / 2)));
                if (raf) cancelAnimationFrame(raf);
                raf = requestAnimationFrame(function () {
                    scene.style.setProperty('--ry', (-16 + x * 8) + 'deg');
                    scene.style.setProperty('--rx', (6 - y * 5) + 'deg');
                });
            });
        })();
    </script>
</body>
</html>

