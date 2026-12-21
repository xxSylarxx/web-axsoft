<?php
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<!-- ========================================================================= -->
<!-- UNIFIED HEADER / NAVIGATION BAR -->
<!-- ========================================================================= -->
<header class="fixed top-0 left-0 right-0 z-50 header-glass border-b border-white/[0.06] transition-all">
    <!-- Top subtle mint indicator bar on left edge -->
    <div class="h-[2px] w-16 bg-mint absolute top-0 left-8 sm:left-14"></div>

    <div class="max-w-[1300px] mx-auto px-6 lg:px-12 h-[76px] flex items-center justify-between">
        
        <!-- Brand Logo -->
        <a href="index.php" class="flex items-center gap-3 group">
            <img src="assets/images/logo2.png" alt="AxSoft SYSTEM" class="h-9 w-auto object-contain transition-transform duration-300 group-hover:scale-105" onerror="this.style.display='none'">
            <div class="flex flex-col">
                <span class="text-[22px] font-extrabold tracking-tight text-white group-hover:text-mint transition-colors leading-none">
                    Ax<span class="text-mint">Soft</span>
                </span>
                <span class="text-[9px] uppercase tracking-widest text-gray-400 font-semibold">SYSTEM</span>
            </div>
        </a>

        <!-- Desktop Navigation Links -->
        <nav class="hidden lg:flex items-center gap-7 xl:gap-8 text-[14px] font-medium text-gray-300">
            <a href="index.php#home" class="<?= ($currentPage === 'index.php') ? 'text-white' : 'text-gray-300' ?> hover:text-mint transition-colors">Inicio</a>
            
            <!-- Services Dropdown (Same everywhere) -->
            <div class="relative group py-2">
                <a href="index.php#services" class="<?= in_array($currentPage, ['paginas-web.php', 'tiendas-virtuales.php', 'facturacion-electronica.php', 'correos-corporativos.php']) ? 'text-mint' : 'hover:text-white' ?> transition-colors inline-flex items-center gap-1 group-hover:text-mint">
                    <span>Servicios</span>
                    <i data-lucide="chevron-down" class="w-3.5 h-3.5 transition-transform group-hover:rotate-180"></i>
                </a>
                <div class="absolute top-full left-0 w-64 pt-2 hidden group-hover:block transition-all">
                    <div class="bg-[#0b161b] border border-white/10 rounded-2xl p-2.5 shadow-2xl backdrop-blur-xl space-y-1">
                        <a href="paginas-web.php" class="flex items-center gap-3 p-2 rounded-xl <?= ($currentPage === 'paginas-web.php') ? 'bg-white/10 text-mint' : 'hover:bg-white/5' ?> transition-colors">
                            <div class="w-8 h-8 rounded-lg bg-[#e6fbf4] text-[#00b87a] flex items-center justify-center shrink-0">
                                <i data-lucide="layout" class="w-4 h-4"></i>
                            </div>
                            <div>
                                <div class="text-xs font-bold text-white">Páginas Web</div>
                                <div class="text-[10px] text-gray-400">Diseño profesional y SEO</div>
                            </div>
                        </a>
                        <a href="tiendas-virtuales.php" class="flex items-center gap-3 p-2 rounded-xl <?= ($currentPage === 'tiendas-virtuales.php') ? 'bg-white/10 text-mint' : 'hover:bg-white/5' ?> transition-colors">
                            <div class="w-8 h-8 rounded-lg bg-[#ebf3fe] text-[#2563eb] flex items-center justify-center shrink-0">
                                <i data-lucide="shopping-cart" class="w-4 h-4"></i>
                            </div>
                            <div>
                                <div class="text-xs font-bold text-white">Tiendas Virtuales</div>
                                <div class="text-[10px] text-gray-400">Ventas 24/7 y pasarelas</div>
                            </div>
                        </a>
                        <a href="facturacion-electronica.php" class="flex items-center gap-3 p-2 rounded-xl <?= ($currentPage === 'facturacion-electronica.php') ? 'bg-white/10 text-mint' : 'hover:bg-white/5' ?> transition-colors">
                            <div class="w-8 h-8 rounded-lg bg-[#fef2e8] text-[#ea580c] flex items-center justify-center shrink-0">
                                <i data-lucide="receipt" class="w-4 h-4"></i>
                            </div>
                            <div>
                                <div class="text-xs font-bold text-white">Facturación SUNAT</div>
                                <div class="text-[10px] text-gray-400">Comprobantes y stock</div>
                            </div>
                        </a>
                        <a href="correos-corporativos.php" class="flex items-center gap-3 p-2 rounded-xl <?= ($currentPage === 'correos-corporativos.php') ? 'bg-white/10 text-mint' : 'hover:bg-white/5' ?> transition-colors">
                            <div class="w-8 h-8 rounded-lg bg-[#f3e8ff] text-[#9333ea] flex items-center justify-center shrink-0">
                                <i data-lucide="mail" class="w-4 h-4"></i>
                            </div>
                            <div>
                                <div class="text-xs font-bold text-white">Correos Corporativos</div>
                                <div class="text-[10px] text-gray-400">Cuentas con dominio propio</div>
                            </div>
                        </a>
                    </div>
                </div>
            </div>

            <a href="index.php#confianza" class="hover:text-white transition-colors">¿Por qué elegirnos?</a>
            <a href="index.php#about" class="hover:text-white transition-colors">Nosotros</a>
            <a href="index.php#clientes" class="hover:text-white transition-colors">Clientes</a>
            <a href="index.php#contacto" class="hover:text-white transition-colors">Contacto</a>
        </nav>

        <!-- Quick WhatsApp & CTA Button -->
        <div class="hidden sm:flex items-center gap-4">
            <a href="https://wa.me/51957399289" target="_blank" rel="noopener noreferrer" class="hidden xl:inline-flex items-center gap-2 text-xs font-semibold text-gray-300 hover:text-mint transition-colors">
                <i data-lucide="phone" class="w-3.5 h-3.5 text-mint"></i>
                <span>+51 957 399 289</span>
            </a>
            <button onclick="openQuoteModal()" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-mint hover:bg-mint-dark text-black font-semibold text-[13px] tracking-wide shadow-[0_0_22px_rgba(0,229,153,0.35)] hover:shadow-[0_0_30px_rgba(0,229,153,0.55)] hover:scale-[1.02] transition-all duration-300 active:scale-95">
                <span>Cotizar Proyecto</span>
                <i data-lucide="arrow-right" class="w-4 h-4 stroke-[2.5]"></i>
            </button>
        </div>

        <!-- Mobile Hamburger Button -->
        <button id="mobile-menu-btn" class="lg:hidden text-gray-300 hover:text-white p-2 focus:outline-none" aria-label="Abrir Menú">
            <i data-lucide="menu" class="w-6 h-6"></i>
        </button>
    </div>

    <!-- Mobile Menu Dropdown -->
    <div id="mobile-menu" class="hidden lg:hidden px-6 pt-3 pb-6 bg-[#06110f]/98 backdrop-blur-xl border-b border-white/10 space-y-3">
        <a href="index.php#home" onclick="toggleMobileMenu()" class="block text-gray-300 hover:text-mint font-medium text-sm py-1.5">Inicio</a>
        
        <!-- Mobile Services List -->
        <div class="py-1 space-y-1 pl-3 border-l border-white/10 my-1">
            <span class="text-[11px] font-bold text-mint uppercase tracking-wider block">Servicios</span>
            <a href="paginas-web.php" onclick="toggleMobileMenu()" class="block text-xs text-gray-300 hover:text-white py-1">Páginas Web Corporativas</a>
            <a href="tiendas-virtuales.php" onclick="toggleMobileMenu()" class="block text-xs text-gray-300 hover:text-white py-1">Tiendas Virtuales (E-Commerce)</a>
            <a href="facturacion-electronica.php" onclick="toggleMobileMenu()" class="block text-xs text-gray-300 hover:text-white py-1">Facturación Electrónica SUNAT</a>
            <a href="correos-corporativos.php" onclick="toggleMobileMenu()" class="block text-xs text-gray-300 hover:text-white py-1">Correos Corporativos & Cloud</a>
        </div>

        <a href="index.php#confianza" onclick="toggleMobileMenu()" class="block text-gray-300 hover:text-mint font-medium text-sm py-1.5">¿Por qué elegirnos?</a>
        <a href="index.php#about" onclick="toggleMobileMenu()" class="block text-gray-300 hover:text-mint font-medium text-sm py-1.5">Nosotros</a>
        <a href="index.php#clientes" onclick="toggleMobileMenu()" class="block text-gray-300 hover:text-mint font-medium text-sm py-1.5">Clientes</a>
        <a href="index.php#contacto" onclick="toggleMobileMenu()" class="block text-gray-300 hover:text-mint font-medium text-sm py-1.5">Contacto</a>
        
        <div class="pt-3 border-t border-white/10 flex flex-col gap-2">
            <a href="https://wa.me/51957399289" target="_blank" class="text-xs text-mint flex items-center gap-2 py-1">
                <i data-lucide="phone" class="w-3.5 h-3.5"></i>
                <span>+51 957 399 289</span>
            </a>
            <button onclick="toggleMobileMenu(); openQuoteModal()" class="w-full justify-center inline-flex items-center gap-2 px-6 py-3 rounded-full bg-mint text-black font-semibold text-sm">
                <span>Cotizar Proyecto</span>
                <i data-lucide="arrow-right" class="w-4 h-4"></i>
            </button>
        </div>
    </div>
</header>

<script>
    function toggleMobileMenu() {
        const mm = document.getElementById('mobile-menu');
        if (mm) mm.classList.toggle('hidden');
    }
    const navBtn = document.getElementById('mobile-menu-btn');
    if (navBtn) {
        navBtn.addEventListener('click', toggleMobileMenu);
    }
</script>
