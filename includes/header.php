<?php
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<!-- ========================================================================= -->
<!-- UNIFIED HEADER / NAVIGATION BAR -->
<!-- ========================================================================= -->
<header class="fixed top-0 left-0 right-0 z-50 header-glass border-b border-white/[0.06] transition-all">
    <div class="max-w-[1300px] mx-auto px-6 lg:px-12 h-[76px] flex items-center justify-between">
        
        <!-- Brand Logo -->
        <a href="index.php" class="flex items-center gap-3 group">
            <img src="assets/images/logo2.png" alt="AxSoft SYSTEM" class="h-9 w-auto object-contain transition-transform duration-300 group-hover:scale-105" onerror="this.style.display='none'">
            <div class="flex flex-col">
                <span class="text-[22px] font-extrabold tracking-tight text-white group-hover:text-mint transition-colors leading-none">
                    Ax<span class="text-mint">Soft</span>
                </span>
                <span class="text-[11px] uppercase tracking-widest text-gray-400 font-semibold">SYSTEM</span>
            </div>
        </a>

        <!-- Desktop Navigation Links -->
        <nav class="hidden lg:flex items-center gap-7 xl:gap-8 text-[14px] font-medium text-gray-300">
            <!-- Services Dropdown (Same everywhere) -->
            <div class="relative group py-2" id="services-dropdown">
                <button type="button" id="services-dropdown-btn" aria-haspopup="true" aria-expanded="false" class="<?= in_array($currentPage, ['paginas-web.php', 'tiendas-virtuales.php', 'facturacion-electronica.php', 'correos-corporativos.php']) ? 'text-mint' : 'hover:text-white' ?> transition-colors inline-flex items-center gap-1 group-hover:text-mint cursor-pointer focus:outline-none">
                    <span>Servicios</span>
                    <i data-lucide="chevron-down" class="w-3.5 h-3.5 transition-transform group-hover:rotate-180"></i>
                </button>
                <div id="services-dropdown-menu" class="absolute top-full left-0 w-64 pt-2 hidden group-hover:block group-focus-within:block">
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
            <a href="https://wa.me/51957399289?text=Hola%20AxSoft,%20deseo%20informaci%C3%B3n%20sobre%20sus%20servicios" target="_blank" rel="noopener noreferrer" aria-label="Escribir por WhatsApp (se abre en una pestaña nueva)" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-mint hover:bg-mint-dark text-black font-semibold text-[13px] tracking-wide shadow-[0_6px_18px_rgba(0,229,153,0.22)] transition-colors duration-200 active:translate-y-px">
                <span>Escribir por WhatsApp</span>
                <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" class="w-4 h-4"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>
            </a>
        </div>

        <!-- Mobile: WhatsApp + Hamburger -->
        <div class="flex items-center gap-1 lg:hidden">
            <a href="https://wa.me/51957399289?text=Hola%20AxSoft,%20deseo%20informaci%C3%B3n%20sobre%20sus%20servicios" target="_blank" rel="noopener noreferrer" aria-label="Escribir por WhatsApp" class="sm:hidden inline-flex items-center justify-center w-11 h-11 rounded-full bg-mint text-black">
                <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" class="w-5 h-5"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>
            </a>
            <button id="mobile-menu-btn" class="inline-flex items-center justify-center w-11 h-11 text-gray-300 hover:text-white focus-visible:outline focus-visible:outline-2 focus-visible:outline-mint rounded-full" aria-label="Abrir menú" aria-expanded="false" aria-controls="mobile-menu">
                <i data-lucide="menu" class="w-6 h-6"></i>
            </button>
        </div>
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
            <a href="https://wa.me/51957399289?text=Hola%20AxSoft,%20deseo%20informaci%C3%B3n%20sobre%20sus%20servicios" target="_blank" rel="noopener noreferrer" class="w-full justify-center inline-flex items-center gap-2 px-6 py-3 rounded-full bg-mint text-black font-semibold text-sm">
                <span>Escribir por WhatsApp</span>
                <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" class="w-4 h-4"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>
            </a>
        </div>
    </div>
</header>

<script>
    function toggleMobileMenu(forceClose) {
        const mm = document.getElementById('mobile-menu');
        const btn = document.getElementById('mobile-menu-btn');
        if (!mm) return;
        if (forceClose === true) mm.classList.add('hidden'); else mm.classList.toggle('hidden');
        if (btn) btn.setAttribute('aria-expanded', String(!mm.classList.contains('hidden')));
    }
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') toggleMobileMenu(true);
    });
    const navBtn = document.getElementById('mobile-menu-btn');
    if (navBtn) {
        navBtn.addEventListener('click', function () { toggleMobileMenu(); });
    }
    const srvBtn = document.getElementById('services-dropdown-btn');
    const srvMenu = document.getElementById('services-dropdown-menu');
    if (srvBtn && srvMenu) {
        srvBtn.addEventListener('click', function (e) {
            e.stopPropagation();
            const isOpen = srvMenu.classList.toggle('!block');
            srvBtn.setAttribute('aria-expanded', String(isOpen));
        });
        document.addEventListener('click', function (e) {
            if (!srvMenu.contains(e.target) && e.target !== srvBtn) {
                srvMenu.classList.remove('!block');
                srvBtn.setAttribute('aria-expanded', 'false');
            }
        });
    }
</script>
