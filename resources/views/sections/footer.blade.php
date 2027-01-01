<!-- =========================================================
     FOOTER OPEN HOUSE PNJ
     Interactive Particle Logo (Magnetic Pull)
========================================================= -->

<footer class="relative w-full mt-24 overflow-hidden rounded-t-[2rem]
               bg-gradient-to-br from-[#EAFBE0]/90 via-glacial-sky/75 to-[#8CCCE3]/85
               dark:from-[#122B35] dark:via-teal-deep dark:to-[#0B1B22]
               border-t-2 border-teal-waters/20 dark:border-glacial-sky/30
               shadow-[0_-12px_40px_-15px_rgba(32,70,84,0.18)] dark:shadow-[0_-12px_40px_-15px_rgba(0,0,0,0.5)]
               backdrop-blur-md transition-colors duration-300">

    <!-- GARIS AKSEN GRADASI TEGAS DI BAGIAN PALING ATAS FOOTER -->
    <div class="w-full h-1.5 bg-gradient-to-r from-spring-meadow via-glacial-sky to-teal-waters dark:from-spring-meadow dark:via-glacial-sky dark:to-teal-waters/60"></div>

    <!-- Ambient Glow Halus di Belakang biar Tetap Hidup -->
    <div class="pointer-events-none absolute -top-24 -left-24 w-72 h-72 rounded-full bg-spring-meadow/35 dark:bg-spring-meadow/10 blur-3xl"></div>
    <div class="pointer-events-none absolute -bottom-24 -right-24 w-80 h-80 rounded-full bg-glacial-sky/50 dark:bg-glacial-sky/15 blur-3xl"></div>

    <div class="relative z-10 max-w-7xl mx-auto px-6 sm:px-8 lg:px-10 pt-14 sm:pt-16 pb-10">

        <!-- MAIN FOOTER GRID -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-8 lg:gap-10 items-center">

            <!-- =================================================
                 KOLOM 1: INTERACTIVE PNJ LOGO
            ================================================== -->
            <div class="lg:col-span-4 flex items-center justify-center lg:pt-2">
                <div class="relative w-full max-w-[300px] aspect-square">
                    <!-- Decorative Grid -->
                    <div class="absolute inset-0 opacity-20 pointer-events-none"
                         style="background-image: linear-gradient(#1685ad 1px, transparent 1px), linear-gradient(90deg, #1685ad 1px, transparent 1px); background-size: 25px 25px;">
                    </div>

                    <!-- Interactive Canvas -->
                    <canvas
                        id="pnjParticleCanvas"
                        data-image="{{ asset('images/PNJ.png') }}"
                        aria-label="Logo interaktif Politeknik Negeri Jakarta"
                        class="relative z-10 w-full h-full touch-none cursor-crosshair">
                    </canvas>
                </div>
            </div>

            <!-- =================================================
                 KOLOM 2: NAVIGASI
            ================================================== -->
            <div class="lg:col-span-2 self-start lg:pt-2">
                <h4 class="text-xs font-extrabold uppercase tracking-wider text-teal-waters dark:text-glacial-sky mb-4">
                    Navigasi
                </h4>
                <ul class="space-y-2.5 text-sm font-semibold text-teal-waters/85 dark:text-morning-mist/85">
                    <li>
                        <a href="#tentang" class="hover:text-teal-waters dark:hover:text-spring-meadow transition-colors">
                            Tentang
                        </a>
                    </li>
                    <li>
                        <a href="#rundown" class="hover:text-teal-waters dark:hover:text-spring-meadow transition-colors">
                            Rangkaian Acara
                        </a>
                    </li>
                    <li>
                        <a href="#jurusan" class="hover:text-teal-waters dark:hover:text-spring-meadow transition-colors">
                            Jurusan &amp; Prodi
                        </a>
                    </li>
                    <li>
                        <a href="#jalur-masuk" class="hover:text-teal-waters dark:hover:text-spring-meadow transition-colors">
                            Jalur Masuk
                        </a>
                    </li>
                    <li>
                        <a href="#lokasi" class="hover:text-teal-waters dark:hover:text-spring-meadow transition-colors">
                            Lokasi
                        </a>
                    </li>
                    <li>
                        <a href="#faq" class="hover:text-teal-waters dark:hover:text-spring-meadow transition-colors">
                            FAQ
                        </a>
                    </li>
                </ul>
            </div>

            <!-- =================================================
                 KOLOM 3: INSTAGRAM RESMI
            ================================================== -->
            <div class="lg:col-span-3 space-y-3 self-start lg:pt-2">
                <h4 class="text-xs font-extrabold uppercase tracking-wider text-teal-waters dark:text-spring-meadow mb-4">
                    Ikuti Informasi Resmi
                </h4>

                <!-- Akun Duta PNJ -->
                <a href="https://www.instagram.com/dutapnj?gwpx=ajVobzd6ZW8xdzk1"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="group flex items-center gap-3 p-3 rounded-2xl bg-white/85 dark:bg-teal-waters/55 border border-teal-waters/15 dark:border-glacial-sky/25 hover:border-teal-waters/40 dark:hover:border-spring-meadow/50 hover:-translate-y-0.5 transition-all duration-300 shadow-sm">
                    <div class="w-9 h-9 rounded-xl bg-spring-meadow text-teal-waters flex items-center justify-center shrink-0 group-hover:scale-110 transition-transform">
                        <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <rect x="2" y="2" width="20" height="20" rx="5"></rect>
                            <circle cx="12" cy="12" r="4"></circle>
                            <circle cx="17.5" cy="6.5" r="1" fill="currentColor"></circle>
                        </svg>
                    </div>
                    <div class="min-w-0">
                        <span class="block text-xs font-extrabold text-teal-waters dark:text-morning-mist truncate">
                            @dutapnj
                        </span>
                        <span class="block text-[11px] text-teal-waters/70 dark:text-morning-mist/70 truncate">
                            Instagram Duta PNJ
                        </span>
                    </div>
                </a>

                <!-- Akun Resmi PNJ -->
                <a href="https://www.instagram.com/politekniknegerijakarta?hvrq=YWh1dHEyZTY2eWU1"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="group flex items-center gap-3 p-3 rounded-2xl bg-white/85 dark:bg-teal-waters/55 border border-teal-waters/15 dark:border-glacial-sky/25 hover:border-teal-waters/40 dark:hover:border-glacial-sky/50 hover:-translate-y-0.5 transition-all duration-300 shadow-sm">
                    <div class="w-9 h-9 rounded-xl bg-glacial-sky text-teal-waters flex items-center justify-center shrink-0 group-hover:scale-110 transition-transform">
                        <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <rect x="2" y="2" width="20" height="20" rx="5"></rect>
                            <circle cx="12" cy="12" r="4"></circle>
                            <circle cx="17.5" cy="6.5" r="1" fill="currentColor"></circle>
                        </svg>
                    </div>
                    <div class="min-w-0">
                        <span class="block text-xs font-extrabold text-teal-waters dark:text-morning-mist truncate">
                            @politekniknegerijakarta
                        </span>
                        <span class="block text-[11px] text-teal-waters/70 dark:text-morning-mist/70 truncate">
                            Instagram Resmi PNJ
                        </span>
                    </div>
                </a>
            </div>

            <!-- =================================================
                 KOLOM 4: BANTUAN WEBSITE
            ================================================== -->
            <div class="lg:col-span-3 self-start lg:pt-2">
                <h4 class="text-xs font-extrabold uppercase tracking-wider text-teal-waters dark:text-glacial-sky mb-4">
                    Bantuan Website
                </h4>

                <div class="p-4 rounded-2xl bg-teal-waters text-morning-mist dark:bg-teal-waters/80 dark:border dark:border-glacial-sky/35 space-y-3 shadow-md">
                    <div class="flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-glacial-sky animate-pulse"></span>
                        <span class="text-xs font-extrabold uppercase tracking-wide text-glacial-sky">
                            Lapor Bug / Keluhan
                        </span>
                    </div>
                    <p class="text-xs text-morning-mist/85 leading-relaxed">
                        Menemukan bug, tampilan berantakan, atau kendala di website ini? Langsung kabari lewat DM Instagram.
                    </p>
                    <a href="https://www.instagram.com/emerrvin?jplx=dGRxMWdna2Z5YmRi"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="inline-flex items-center justify-center gap-2 w-full py-2.5 px-3 rounded-xl bg-glacial-sky text-teal-waters font-extrabold text-xs hover:scale-[1.02] transition-transform duration-200">
                        Hubungi kami →
                    </a>
                </div>
            </div>

        </div>

    </div>

    <!-- =================================================
         BOTTOM BAR: COPYRIGHT & BACK TO TOP (TEGAS)
    ================================================== -->
    <div class="relative z-10 w-full bg-teal-waters/10 dark:bg-black/25 border-t border-teal-waters/15 dark:border-glacial-sky/20">
        <div class="max-w-7xl mx-auto px-6 sm:px-8 lg:px-10 py-5 flex flex-col sm:flex-row items-center justify-between gap-4">
            <p class="text-xs font-semibold text-teal-waters/80 dark:text-morning-mist/75 text-center sm:text-left">
                &copy; 2027 Open House PNJ &bull; Politeknik Negeri Jakarta. Diselenggarakan oleh Duta PNJ Batch 6.
            </p>

            <a href="#"
               class="inline-flex items-center gap-1.5 text-xs font-bold px-3.5 py-2 rounded-xl bg-white/90 dark:bg-teal-waters/70 border border-teal-waters/20 dark:border-glacial-sky/35 text-teal-waters dark:text-morning-mist hover:bg-teal-waters hover:text-glacial-sky dark:hover:bg-glacial-sky dark:hover:text-teal-waters transition-all duration-300 shadow-sm shrink-0">
                Kembali ke Atas ↑
            </a>
        </div>
    </div>

</footer>


<!-- =========================================================
     JAVASCRIPT: HIGH DENSITY PNJ PARTICLE ANIMATION
     Effect: Magnetic Pull (Tarik Menuju Kursor)
========================================================= -->

<script>
document.addEventListener('DOMContentLoaded', () => {

    const canvas = document.getElementById('pnjParticleCanvas');
    if (!canvas) return;

    const ctx = canvas.getContext('2d', {
        alpha: true
    });
    if (!ctx) return;

    const image = new Image();
    image.src = canvas.dataset.image;

    // Animation Configuration
    const SIZE = 480;

    // Smaller step = more detailed logo
    const STEP = 2;
    const PARTICLE_SIZE = 2;
    const RADIUS = 95;

    let particles = [];
    let pointer = {
        x: -1000,
        y: -1000,
        active: false
    };
    let animationFrame = null;

    canvas.width = SIZE;
    canvas.height = SIZE;

    // =====================================================
    // CREATE PARTICLES FROM ORIGINAL PNJ IMAGE
    // =====================================================
    function createParticles() {
        const tempCanvas = document.createElement('canvas');
        tempCanvas.width = SIZE;
        tempCanvas.height = SIZE;

        const tempCtx = tempCanvas.getContext('2d', {
            willReadFrequently: true
        });

        const scale = Math.min(
            440 / image.width,
            440 / image.height
        );

        const width = image.width * scale;
        const height = image.height * scale;
        const offsetX = (SIZE - width) / 2;
        const offsetY = (SIZE - height) / 2;

        tempCtx.clearRect(0, 0, SIZE, SIZE);
        tempCtx.drawImage(image, offsetX, offsetY, width, height);

        const imageData = tempCtx.getImageData(0, 0, SIZE, SIZE);
        const data = imageData.data;

        particles = [];

        for (let y = 0; y < SIZE; y += STEP) {
            for (let x = 0; x < SIZE; x += STEP) {
                const index = (y * SIZE + x) * 4;
                const alpha = data[index + 3];

                // Skip transparent areas
                if (alpha < 60) continue;

                const red = data[index];
                const green = data[index + 1];
                const blue = data[index + 2];

                particles.push({
                    x: x,
                    y: y,
                    originX: x,
                    originY: y,
                    vx: 0,
                    vy: 0,
                    color: `rgba(${red}, ${green}, ${blue}, ${alpha / 255})`
                });
            }
        }
    }

    // =====================================================
    // ANIMATION LOOP (MAGNETIC PULL)
    // =====================================================
    function animate() {
        ctx.clearRect(0, 0, SIZE, SIZE);

        particles.forEach(particle => {
            const dx = pointer.x - particle.x;
            const dy = pointer.y - particle.y;
            const distance = Math.sqrt(dx * dx + dy * dy);

            // Cursor / Touch Magnetic Pull
            if (pointer.active && distance < RADIUS && distance > 1) {
                const force = (RADIUS - distance) / RADIUS;
                const angle = Math.atan2(dy, dx);
                const pull = force * 2.2;

                particle.vx += Math.cos(angle) * pull;
                particle.vy += Math.sin(angle) * pull;
            }

            // Return to Original Position
            particle.vx += (particle.originX - particle.x) * 0.065;
            particle.vy += (particle.originY - particle.y) * 0.065;

            // Friction
            particle.vx *= 0.82;
            particle.vy *= 0.82;

            // Update Position
            particle.x += particle.vx;
            particle.y += particle.vy;

            // Draw Particle
            ctx.fillStyle = particle.color;
            ctx.fillRect(particle.x, particle.y, PARTICLE_SIZE, PARTICLE_SIZE);
        });

        animationFrame = requestAnimationFrame(animate);
    }

    // =====================================================
    // POINTER POSITION
    // =====================================================
    function updatePointer(event) {
        const rect = canvas.getBoundingClientRect();
        const scaleX = SIZE / rect.width;
        const scaleY = SIZE / rect.height;

        pointer.x = (event.clientX - rect.left) * scaleX;
        pointer.y = (event.clientY - rect.top) * scaleY;
        pointer.active = true;
    }

    // =====================================================
    // MOUSE & TOUCH EVENTS
    // =====================================================
    canvas.addEventListener('pointermove', updatePointer);
    canvas.addEventListener('pointerdown', updatePointer);
    canvas.addEventListener('pointerleave', () => { pointer.active = false; });
    canvas.addEventListener('pointerup', () => { pointer.active = false; });
    canvas.addEventListener('pointercancel', () => { pointer.active = false; });

    // =====================================================
    // INITIALIZE PARTICLES
    // =====================================================
    image.onload = () => {
        createParticles();
        animate();
    };

    image.onerror = () => {
        console.error('Logo PNJ gagal dimuat. Pastikan file berada di public/images/PNJ.png');
    };

});
</script>