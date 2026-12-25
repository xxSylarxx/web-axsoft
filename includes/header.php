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
                        <a href="paginas-web.php" class="flex items-center gap-3 px-3 py-2.5 rounded-xl <?= ($currentPage === 'paginas-web.php') ? 'bg-white/10 text-mint' : 'hover:bg-white/5' ?> transition-colors">
                            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true" class="w-5 h-5 shrink-0">
                                <rect x="2.5" y="3.5" width="19" height="17" rx="3" stroke="#e2e8f0" stroke-width="1.5"/>
                                <path d="M2.5 8.5h19" stroke="#e2e8f0" stroke-width="1.5"/>
                                <rect x="5.5" y="11.5" width="5.5" height="5.5" rx="1.2" fill="#00e599" fill-opacity="0.3" stroke="#00e599" stroke-width="1.4"/>
                                <path d="M13.8 12.8h4.5M13.8 15.8h3.2" stroke="#e2e8f0" stroke-width="1.5" stroke-linecap="round"/>
                            </svg>
                            <div>
                                <div class="text-xs font-bold text-white">Páginas Web</div>
                                <div class="text-[10px] text-gray-400">Diseño profesional y SEO</div>
                            </div>
                        </a>
                        <a href="tiendas-virtuales.php" class="flex items-center gap-3 px-3 py-2.5 rounded-xl <?= ($currentPage === 'tiendas-virtuales.php') ? 'bg-white/10 text-mint' : 'hover:bg-white/5' ?> transition-colors">
                            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true" class="w-5 h-5 shrink-0">
                                <path d="M5.5 8h13l-1.1 11.5a2 2 0 01-2 1.8H8.6a2 2 0 01-2-1.8L5.5 8z" stroke="#e2e8f0" stroke-width="1.5" stroke-linejoin="round"/>
                                <path d="M8.8 8V6.2a3.2 3.2 0 016.4 0V8" stroke="#e2e8f0" stroke-width="1.5" stroke-linecap="round"/>
                                <circle cx="15.8" cy="15.5" r="3.5" fill="#00e599" fill-opacity="0.3" stroke="#00e599" stroke-width="1.4"/>
                                <path d="M14.4 15.5l1 1 2-2" stroke="#00e599" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            <div>
                                <div class="text-xs font-bold text-white">Tiendas Virtuales</div>
                                <div class="text-[10px] text-gray-400">Ventas 24/7 y pasarelas</div>
                            </div>
                        </a>
                        <a href="facturacion-electronica.php" class="flex items-center gap-3 px-3 py-2.5 rounded-xl <?= ($currentPage === 'facturacion-electronica.php') ? 'bg-white/10 text-mint' : 'hover:bg-white/5' ?> transition-colors">
                            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true" class="w-5 h-5 shrink-0">
                                <path d="M5.5 3.5h13a1.5 1.5 0 011.5 1.5v15.5l-2.6-1.5-2.7 1.5-2.7-1.5-2.7 1.5-2.7-1.5L4 20.5V5a1.5 1.5 0 011.5-1.5z" stroke="#e2e8f0" stroke-width="1.5" stroke-linejoin="round"/>
                                <rect x="7.8" y="6.8" width="8.4" height="3.2" rx="0.9" fill="#00e599" fill-opacity="0.3" stroke="#00e599" stroke-width="1.3"/>
                                <path d="M8.2 13h7.6M8.2 16h4.8" stroke="#e2e8f0" stroke-width="1.5" stroke-linecap="round"/>
                            </svg>
                            <div>
                                <div class="text-xs font-bold text-white">Facturación SUNAT</div>
                                <div class="text-[10px] text-gray-400">Comprobantes y stock</div>
                            </div>
                        </a>
                        <a href="correos-corporativos.php" class="flex items-center gap-3 px-3 py-2.5 rounded-xl <?= ($currentPage === 'correos-corporativos.php') ? 'bg-white/10 text-mint' : 'hover:bg-white/5' ?> transition-colors">
                            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true" class="w-5 h-5 shrink-0">
                                <rect x="2.5" y="4.5" width="19" height="15" rx="2.8" stroke="#e2e8f0" stroke-width="1.5"/>
                                <path d="M3.5 6.8L12 12.8l8.5-6" fill="#00e599" fill-opacity="0.25"/>
                                <path d="M3.5 6.8L12 12.8l8.5-6" stroke="#00e599" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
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

        <!-- Quick WhatsApp CTA Button -->
        <div class="hidden sm:flex items-center gap-4">
            <a href="https://wa.me/51957399289?text=Hola%20AxSoft,%20deseo%20informaci%C3%B3n%20sobre%20sus%20servicios" target="_blank" rel="noopener noreferrer" aria-label="Escribir por WhatsApp (se abre en una pestaña nueva)" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-mint hover:bg-mint-dark text-black font-semibold text-[13px] tracking-wide shadow-[0_6px_18px_rgba(0,229,153,0.22)] transition-colors duration-200 active:translate-y-px">
                <span>WhatsApp</span>
                <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" class="w-4 h-4"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>
            </a>
        </div>

        <!-- Mobile: Hamburger only (WhatsApp circular button removed on mobile) -->
        <div class="flex items-center lg:hidden">
            <button id="mobile-menu-btn" type="button" class="inline-flex items-center justify-center w-11 h-11 text-gray-200 hover:text-mint focus-visible:outline focus-visible:outline-2 focus-visible:outline-mint rounded-full transition-colors" aria-label="Abrir menú" aria-expanded="false" aria-controls="mobile-menu">
                <i data-lucide="menu" class="w-6 h-6"></i>
            </button>
        </div>
    </div>
</header>

<!-- Mobile Sidebar Backdrop -->
<div id="mobile-menu-backdrop" onclick="toggleMobileMenu(true)" class="fixed inset-0 z-[60] bg-black/65 backdrop-blur-sm opacity-0 pointer-events-none transition-opacity duration-300 lg:hidden" aria-hidden="true"></div>

<!-- Mobile Sidebar Drawer (Barra Lateral Derecha) -->
<aside id="mobile-menu" aria-label="Menú móvil" class="fixed top-0 right-0 bottom-0 z-[70] w-[82%] max-w-[320px] bg-[#06110f] border-l border-white/10 shadow-2xl transform translate-x-full transition-transform duration-300 ease-out flex flex-col lg:hidden">
    <!-- Drawer Header -->
    <div class="flex items-center justify-between px-6 h-[76px] border-b border-white/10 shrink-0">
        <a href="index.php" onclick="toggleMobileMenu(true)" class="flex items-center gap-2.5">
            <img src="assets/images/logo2.png" alt="AxSoft SYSTEM" class="h-8 w-auto object-contain" onerror="this.style.display='none'">
            <div class="flex flex-col">
                <span class="text-lg font-extrabold tracking-tight text-white leading-none">
                    Ax<span class="text-mint">Soft</span>
                </span>
                <span class="text-[10px] uppercase tracking-widest text-gray-400 font-semibold">SYSTEM</span>
            </div>
        </a>
        <button type="button" onclick="toggleMobileMenu(true)" aria-label="Cerrar menú" class="w-9 h-9 rounded-full bg-white/5 hover:bg-white/10 text-gray-300 hover:text-white flex items-center justify-center transition-colors">
            <i data-lucide="x" class="w-5 h-5"></i>
        </button>
    </div>

    <!-- Drawer Navigation Links -->
    <nav class="flex-1 overflow-y-auto px-6 py-5 space-y-1">
        <a href="index.php#home" onclick="toggleMobileMenu(true)" class="block text-gray-200 hover:text-mint font-semibold text-sm py-2.5 transition-colors">Inicio</a>

        <!-- Services Group -->
        <div class="py-2">
            <span class="text-[11px] font-bold text-mint uppercase tracking-wider block mb-2">Servicios</span>
            <div class="space-y-1 pl-3 border-l border-mint/25">
                <a href="paginas-web.php" onclick="toggleMobileMenu(true)" class="block text-[13px] <?= ($currentPage === 'paginas-web.php') ? 'text-mint font-semibold' : 'text-gray-300 hover:text-white' ?> py-1.5 transition-colors">Páginas Web Corporativas</a>
                <a href="tiendas-virtuales.php" onclick="toggleMobileMenu(true)" class="block text-[13px] <?= ($currentPage === 'tiendas-virtuales.php') ? 'text-mint font-semibold' : 'text-gray-300 hover:text-white' ?> py-1.5 transition-colors">Tiendas Virtuales (E-Commerce)</a>
                <a href="facturacion-electronica.php" onclick="toggleMobileMenu(true)" class="block text-[13px] <?= ($currentPage === 'facturacion-electronica.php') ? 'text-mint font-semibold' : 'text-gray-300 hover:text-white' ?> py-1.5 transition-colors">Facturación Electrónica SUNAT</a>
                <a href="correos-corporativos.php" onclick="toggleMobileMenu(true)" class="block text-[13px] <?= ($currentPage === 'correos-corporativos.php') ? 'text-mint font-semibold' : 'text-gray-300 hover:text-white' ?> py-1.5 transition-colors">Correos Corporativos &amp; Cloud</a>
            </div>
        </div>

        <a href="index.php#about" onclick="toggleMobileMenu(true)" class="block text-gray-200 hover:text-mint font-semibold text-sm py-2.5 transition-colors">Nosotros</a>
        <a href="index.php#clientes" onclick="toggleMobileMenu(true)" class="block text-gray-200 hover:text-mint font-semibold text-sm py-2.5 transition-colors">Clientes</a>
        <a href="index.php#contacto" onclick="toggleMobileMenu(true)" class="block text-gray-200 hover:text-mint font-semibold text-sm py-2.5 transition-colors">Contacto</a>
    </nav>

    <!-- Drawer Footer CTA -->
    <div class="p-6 border-t border-white/10 shrink-0 bg-[#040c0a]">
        <a href="https://wa.me/51957399289?text=Hola%20AxSoft,%20deseo%20informaci%C3%B3n%20sobre%20sus%20servicios" target="_blank" rel="noopener noreferrer" class="w-full justify-center inline-flex items-center gap-2 px-6 py-3 rounded-full bg-mint hover:bg-mint-dark text-black font-bold text-sm transition-colors">
            <span>WhatsApp</span>
            <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" class="w-4 h-4"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>
        </a>
    </div>
</aside>

<script>
    function toggleMobileMenu(forceClose) {
        const drawer = document.getElementById('mobile-menu');
        const backdrop = document.getElementById('mobile-menu-backdrop');
        const btn = document.getElementById('mobile-menu-btn');
        if (!drawer) return;

        const isCurrentlyOpen = !drawer.classList.contains('translate-x-full');
        const shouldOpen = (forceClose === true) ? false : !isCurrentlyOpen;

        if (shouldOpen) {
            drawer.classList.remove('translate-x-full');
            if (backdrop) {
                backdrop.classList.remove('opacity-0', 'pointer-events-none');
                backdrop.classList.add('opacity-100');
            }
            document.body.style.overflow = 'hidden';
        } else {
            drawer.classList.add('translate-x-full');
            if (backdrop) {
                backdrop.classList.add('opacity-0', 'pointer-events-none');
                backdrop.classList.remove('opacity-100');
            }
            document.body.style.overflow = '';
        }

        if (btn) btn.setAttribute('aria-expanded', String(shouldOpen));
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
