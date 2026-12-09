<!-- ========================================================================= -->
<!-- UNIFIED FOOTER (Option C: Diseño de la Maqueta + Identidad AxSoft) -->
<!-- ========================================================================= -->
<footer class="bg-[#020d0b] text-gray-400 text-sm pt-14 pb-10 relative overflow-hidden">
    
    <!-- Decorative Ambient Wireframe Graphic -->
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
            <a href="index.php" class="flex items-center gap-2.5 group">
                <img src="assets/images/logo2.png" alt="AxSoft SYSTEM" class="h-8 w-auto transition-transform group-hover:scale-105" onerror="this.style.display='none'">
                <div class="flex flex-col">
                    <span class="text-xl font-extrabold tracking-tight text-white group-hover:text-mint transition-colors leading-none">
                        Ax<span class="text-mint">Soft</span>
                    </span>
                    <span class="text-[8px] uppercase tracking-widest text-gray-500 font-semibold">SYSTEM</span>
                </div>
            </a>

            <!-- Center: Navigation Links -->
            <nav class="flex flex-wrap items-center justify-center gap-6 sm:gap-8 text-xs sm:text-sm font-medium text-gray-300">
                <a href="index.php#home" class="hover:text-mint transition-colors">Inicio</a>
                <a href="index.php#about" class="hover:text-mint transition-colors">Nosotros</a>
                <a href="index.php#services" class="hover:text-mint transition-colors">Servicios</a>
                <a href="index.php#our-portfolio" class="hover:text-mint transition-colors">Portafolio</a>
                <a href="index.php#blog" class="hover:text-mint transition-colors">Blog</a>
                <a href="index.php#contacto" class="hover:text-mint transition-colors">Contacto</a>
            </nav>

            <!-- Right: Social Circle Buttons -->
            <div class="flex items-center gap-3">
                <a href="https://wa.me/51957399289" target="_blank" rel="noopener noreferrer" class="w-8 h-8 rounded-full border border-white/10 bg-white/5 flex items-center justify-center text-gray-300 hover:border-mint hover:text-mint hover:bg-mint/10 transition-all" aria-label="WhatsApp AxSoft">
                    <i data-lucide="message-circle" class="w-4 h-4"></i>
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

