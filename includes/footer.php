<?php
$footerPrefix = (basename($_SERVER['PHP_SELF']) === 'index.php') ? '' : 'index.php';
?>
    <!-- ========================================================================= -->
    <!-- FOOTER (Option C: Diseño de la Maqueta + Identidad AxSoft) -->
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
                <a href="<?php echo $footerPrefix; ?>#home" class="flex items-center gap-2.5 group">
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
                    <a href="<?php echo $footerPrefix; ?>#home" class="hover:text-mint transition-colors">Inicio</a>
                    <a href="<?php echo $footerPrefix; ?>#about" class="hover:text-mint transition-colors">Nosotros</a>
                    <a href="<?php echo $footerPrefix; ?>#services" class="hover:text-mint transition-colors">Servicios</a>
                    <a href="<?php echo $footerPrefix; ?>#our-portfolio" class="hover:text-mint transition-colors">Portafolio</a>
                    <a href="<?php echo $footerPrefix; ?>#blog" class="hover:text-mint transition-colors">Blog</a>
                    <a href="<?php echo $footerPrefix; ?>#contacto" class="hover:text-mint transition-colors">Contacto</a>
                </nav>

                <!-- Right: Social Circle Buttons -->
                <div class="flex items-center gap-3">
                    <a href="https://wa.me/51957399289" target="_blank" rel="noopener noreferrer" class="w-8 h-8 rounded-full border border-white/10 bg-white/5 flex items-center justify-center text-gray-300 hover:border-mint hover:text-mint hover:bg-mint/10 transition-all" aria-label="WhatsApp AxSoft">
                        <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" class="w-4 h-4"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>
                    </a>
                    <a href="mailto:contacto@axsoft.net.pe" class="w-8 h-8 rounded-full border border-white/10 bg-white/5 flex items-center justify-center text-gray-300 hover:border-mint hover:text-mint hover:bg-mint/10 transition-all" aria-label="Email AxSoft">
                        <i data-lucide="mail" class="w-4 h-4"></i>
                    </a>
                    <a href="https://www.facebook.com/" target="_blank" rel="noopener noreferrer" class="w-8 h-8 rounded-full border border-white/10 bg-white/5 flex items-center justify-center text-gray-300 hover:border-mint hover:text-mint hover:bg-mint/10 transition-all" aria-label="Facebook AxSoft">
                        <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" class="w-4 h-4"><path d="M13.5 21v-8.2h2.75l.41-3.2H13.5V7.55c0-.93.26-1.56 1.59-1.56h1.7V3.13c-.3-.04-1.31-.13-2.49-.13-2.46 0-4.15 1.5-4.15 4.26v2.34H7.35v3.2h2.8V21h3.35Z"/></svg>
                    </a>
                    <a href="https://www.instagram.com/" target="_blank" rel="noopener noreferrer" class="w-8 h-8 rounded-full border border-white/10 bg-white/5 flex items-center justify-center text-gray-300 hover:border-mint hover:text-mint hover:bg-mint/10 transition-all" aria-label="Instagram AxSoft">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" class="w-4 h-4"><rect x="2.5" y="2.5" width="19" height="19" rx="5"/><circle cx="12" cy="12" r="4.2"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none"/></svg>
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
