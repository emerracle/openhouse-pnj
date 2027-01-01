<!-- =========================================================
1. HERO SECTION
     Original Layout + Interactive Particle Typography
     + Glacial Sky Accents & Smooth Buttons
========================================================= -->

<section class="relative pt-10 sm:pt-16 pb-8 sm:pb-12 overflow-hidden">

    <!-- === ELEMEN ANIMASI PLAYFUL (1.png - 6.png) === -->


    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-20">

        <div class="relative grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">

            <!-- =================================================
                 KOLOM KIRI
            ================================================== -->

            <div class="lg:col-span-7 xl:col-span-6">

                <div class="inline-flex items-center gap-2.5 bg-glacial-sky/60 dark:bg-teal-waters/70 border border-teal-waters/15 dark:border-glacial-sky/30 text-teal-waters dark:text-spring-meadow text-xs sm:text-sm font-bold px-4 py-1.5 rounded-full mb-6 shadow-sm">

                    <span class="w-2 h-2 rounded-full bg-teal-waters dark:bg-spring-meadow animate-ping"></span>

                    <span>
                        Link the Vision, Level Up the Mission • Duta PNJ Batch 6
                    </span>

                </div>


                <!-- MAIN HEADING -->
                <h1 class="text-3xl sm:text-5xl lg:text-[35px] font-extrabold text-teal-waters dark:text-morning-mist tracking-tight leading-[1.2]">

                    <span class="block mb-2">
                        Explore the Future of Vocation at
                    </span>


                    <!-- =================================================
                        INTERACTIVE PARTICLE TEXT + ELEMEN DAUN HIGHLIGHT
                    ================================================== -->

                    <span
                        class="relative block w-full mt-1"
                        data-text="Open House PNJ 2027"
                    >
                        <!-- Daun Kiri Atas (menyorot kata OPEN) -->
                        <!-- <img
                            src="{{ asset('images/1.png') }}"
                            alt=""
                            aria-hidden="true"
                            class="pointer-events-none select-none absolute -top-5 -left-4 sm:-top-7 sm:-left-6 w-10 sm:w-14 h-auto z-20 anim-float-gentle drop-shadow-sm"
                        > -->

                        <!-- Daun Kanan Bawah (menyorot angka 2027) -->
                        <img
                            src="{{ asset('images/2.png') }}"
                            alt=""
                            aria-hidden="true"
                            class="pointer-events-none select-none absolute -bottom-3 -right-2 sm:-bottom-5 sm:-right-4 w-9 sm:w-12 h-auto z-20 anim-sway-wide drop-shadow-sm"
                        >

                        <canvas
                            id="openHouseParticleText"
                            width="1200"
                            height="220"
                            role="img"
                            aria-label="Open House PNJ 2027"
                            class="relative z-10 block w-full h-auto -ml-2 sm:-ml-4 touch-none cursor-crosshair"
                        ></canvas>

                    </span>

                </h1>


                <!-- DESCRIPTION (+ OJAK HP & LAYAR SEDANG di sampingnya) -->

                <div class="mt-1 sm:-mt-2 flex items-center gap-1 sm:gap-4">

                    <p class="flex-1 min-w-0 text-[14.5px] sm:text-lg text-teal-waters/85 dark:text-morning-mist/85 leading-[1.7] sm:leading-relaxed max-w-2xl">

                    Kegiatan edukatif, informatif, dan inspiratif untuk mengenal Politeknik Negeri Jakarta sebagai institusi pendidikan tinggi vokasi mulai dari 7 jurusan unggulan, jalur masuk, beasiswa, hingga prospek karier.

                </p>

                    <div class="xl:hidden relative shrink-0 w-32 sm:w-44 -mr-2 -my-3 pointer-events-none select-none animate-float">
                        <div class="absolute bottom-0 left-1/2 -translate-x-1/2 w-24 h-24 rounded-full bg-gradient-to-tr from-spring-meadow/70 via-glacial-sky/60 to-transparent blur-2xl -z-10"></div>
                        <img
                            src="{{ asset('images/ojakdefcad.png') }}"
                            alt="Ojak Open House PNJ 2027"
                            class="w-full h-auto object-contain drop-shadow-[0_6px_12px_rgba(32,70,84,0.18)]"
                        >
                    </div>

                </div>


                <!-- =================================================
                     PILL INFO TANGGAL & LOKASI
                ================================================== -->

                <div class="mt-7 flex items-end justify-between gap-2">
                    <div class="flex flex-wrap justify-center lg:justify-start xl:flex-nowrap gap-1.5 sm:gap-3.5 xl:gap-2.5 text-[11px] whitespace-nowrap sm:text-sm xl:text-[13px] font-semibold text-teal-waters dark:text-morning-mist flex-1 min-w-0">

                        <div class="liquid-glass card-sheen liquid-glass-hover px-2 sm:px-4 xl:px-3 py-2.5 rounded-xl flex items-center gap-1 sm:gap-2 xl:gap-1.5">
                            <span>📅</span>
                            <span class="sm:hidden">27-28 Jan | 08.00-15.00</span>
                            <span class="hidden sm:inline">27 - 28 Januari | 08.00-15.00 WIB</span>
                        </div>

                        <div class="liquid-glass dark:bg-teal-waters/60 border border-teal-waters/15 dark:border-glacial-sky/30 card-sheen liquid-glass-hover px-2 sm:px-4 xl:px-3 py-2.5 rounded-xl flex items-center gap-1 sm:gap-2 xl:gap-1.5">
                            <span>📍</span>
                            <span class="sm:hidden">Perpustakaan PNJ</span>
                            <span class="hidden sm:inline">Auditorium Perpustakaan PNJ, Depok</span>
                        </div>

                    </div>
                </div>

                <!-- =================================================
                     CTA BUTTONS
                ================================================== -->

                <div class="mt-8 flex flex-col sm:flex-row items-stretch sm:items-center gap-3.5">

                    <a
                        href="#daftar"
                        class="relative overflow-hidden inline-flex btn-smooth card-sheen group justify-center items-center gap-2 bg-gradient-to-br from-[#0F3D36] via-[#286B6E] to-[#7CC6B6] border border-white/25 dark:border-[#A9E0F1]/35 text-white hover:opacity-95 font-extrabold px-7 py-4 rounded-xl shadow-[0_10px_25px_rgba(15,61,54,0.22)] hover:shadow-[0_14px_30px_rgba(15,61,54,0.3)]"
                    >
                        <!-- Efek Glow Biru & Hijau Muda seperti Header SNBT -->
                        <span class="pointer-events-none absolute -top-5 -right-5 w-20 h-20 rounded-full bg-[#A9E0F1]/45 blur-lg"></span>
                        <span class="pointer-events-none absolute -bottom-6 -left-3 w-20 h-20 rounded-full bg-[#CAFFA6]/35 blur-lg"></span>

                        <span class="relative z-10">Daftar Gratis Sekarang</span>

                        <svg class="relative z-10 w-4 h-4 transition-transform duration-300 ease-out group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                        </svg>

                    </a>


                    <a
                        href="#jurusan"
                        class="inline-flex btn-smooth card-sheen justify-center items-center gap-2 liquid-glass dark:bg-teal-waters/70 text-teal-waters dark:text-morning-mist border border-teal-waters/15 dark:border-glacial-sky/30 hover:bg-glacial-sky/85 dark:hover:bg-teal-waters font-extrabold px-7 py-4 rounded-xl shadow-sm hover:shadow-md"
                    >

                        <span>Eksplorasi 7 Jurusan</span>

                    </a>

                </div>

            </div>


            <!-- =================================================
                 KOLOM KANAN: OJAK DESKTOP + EXPERIENCE HUB
            ================================================== -->

            <div class="lg:col-span-5 xl:col-span-6 relative xl:pl-[150px]">

                <!-- OJAK DESKTOP (punya ruang sendiri di kiri kartu) -->
                <div class="hidden xl:block pointer-events-none select-none absolute -left-6 bottom-0 w-[210px] z-30 animate-float">

                    <!-- Soft glow di belakang Ojak -->
                    <div class="absolute bottom-0 left-1/2 -translate-x-1/2 w-40 h-40 rounded-full bg-gradient-to-tr from-spring-meadow/70 via-glacial-sky/60 to-transparent blur-2xl -z-10"></div>

                    <!-- Bayangan pijakan di bawah kaki Ojak -->
                    <div class="absolute -bottom-1 left-1/2 -translate-x-1/2 w-28 h-4 rounded-full bg-teal-waters/15 dark:bg-black/35 blur-md -z-10"></div>

                    <img
                        src="{{ asset('images/ojakdefcad.png') }}"
                        alt="Ojak Open House PNJ 2027"
                        class="relative z-10 w-full h-auto object-contain drop-shadow-[0_10px_18px_rgba(32,70,84,0.18)]"
                    >
                </div>

                <div class="animate-float liquid-glass rounded-3xl p-6 sm:p-8 xl:p-7 relative overflow-hidden border-2 border-teal-waters/15 dark:border-glacial-sky/25 shadow-[4px_4px_0px_#A9E0F1] dark:shadow-[4px_4px_0px_rgba(169,224,241,0.22)]">


                    <div class="flex items-center justify-between gap-2">

                        <span class="text-[11px] font-extrabold uppercase tracking-widest px-3 py-1 rounded-full bg-glacial-sky/60 dark:bg-teal-deep/70 text-teal-waters dark:text-glacial-sky border border-teal-waters/10 dark:border-glacial-sky/25">

                            Experience Hub

                        </span>

                        <span class="text-[11px] font-bold px-2.5 py-1 rounded-full bg-teal-waters dark:bg-spring-meadow text-spring-meadow dark:text-teal-waters">

                            2027 Edition

                        </span>

                    </div>


                    <h2 class="text-[17px] sm:text-2xl font-extrabold text-teal-waters dark:text-morning-mist mt-3 leading-snug tracking-tight">
                        Satu Hari Merasakan Ekosistem <br class="sm:hidden"> Kampus Vokasi Masa Depan
                    </h2>


                    <div class="mt-6 space-y-3.5">


                        <!-- PEMAPARAN -->

                        <div class="group card-sheen bg-white/70 dark:bg-teal-deep/55 hover:bg-glacial-sky/30 dark:hover:bg-teal-deep/85 border border-teal-waters/15 dark:border-glacial-sky/20 hover:border-teal-waters/35 dark:hover:border-spring-meadow/40 rounded-2xl p-4 flex items-start gap-3.5 transition-all duration-300 hover:-translate-y-0.5">

                            <div class="w-10 h-10 rounded-xl overflow-hidden flex items-center justify-center shrink-0 group-hover:scale-110 transition-transform duration-300">

                                <img
                                    src="{{ asset('images/pemaparan.png') }}"
                                    alt="Pemaparan PNJ"
                                    class="w-full h-full object-cover"
                                >

                            </div>

                            <div>

                                <h3 class="font-bold text-teal-waters dark:text-morning-mist text-sm">

                                    Pemaparan PNJ, PMB &amp; Kerja Sama

                                </h3>

                                <p class="text-xs text-teal-waters/75 dark:text-morning-mist/75 mt-0.5">

                                    Info lengkap jalur masuk, program MSU Kerja Sama, dan Narasumber inspiratif.

                                </p>

                            </div>

                        </div>


                        <!-- VISIT BOOTH -->

                        <div class="group card-sheen bg-white/70 dark:bg-teal-deep/55 hover:bg-glacial-sky/30 dark:hover:bg-teal-deep/85 border border-teal-waters/15 dark:border-glacial-sky/20 hover:border-teal-waters/35 dark:hover:border-spring-meadow/40 rounded-2xl p-4 flex items-start gap-3.5 transition-all duration-300 hover:-translate-y-0.5">

                            <div class="w-10 h-10 rounded-xl overflow-hidden flex items-center justify-center shrink-0 group-hover:scale-110 transition-transform duration-300">

                                <img
                                    src="{{ asset('images/booth.png') }}"
                                    alt="Visit Booth"
                                    class="w-full h-full object-cover"
                                >

                            </div>

                            <div>

                                <h3 class="font-bold text-teal-waters dark:text-morning-mist text-sm">

                                    Visit Booth 7 Jurusan &amp; Talent Show

                                </h3>

                                <p class="text-xs text-teal-waters/75 dark:text-morning-mist/75 mt-0.5">

                                    Kunjungi booth masing-masing jurusan dan nikmati penampilan bakat mahasiswa.

                                </p>

                            </div>

                        </div>


                        <!-- CAMPUS TOUR -->

                        <div class="group card-sheen bg-white/70 dark:bg-teal-deep/55 hover:bg-glacial-sky/30 dark:hover:bg-teal-deep/85 border border-teal-waters/15 dark:border-glacial-sky/20 hover:border-teal-waters/35 dark:hover:border-spring-meadow/40 rounded-2xl p-4 flex items-start gap-3.5 transition-all duration-300 hover:-translate-y-0.5">

                            <div class="w-10 h-10 rounded-xl overflow-hidden flex items-center justify-center shrink-0 group-hover:scale-110 transition-transform duration-300">

                                <img
                                    src="{{ asset('images/tour.png') }}"
                                    alt="Campus Tour"
                                    class="w-full h-full object-cover"
                                >

                            </div>

                            <div>

                                <h3 class="font-bold text-teal-waters dark:text-morning-mist text-sm">

                                    Campus Tour

                                </h3>

                                <p class="text-xs text-teal-waters/75 dark:text-morning-mist/75 mt-0.5">

                                    Tur terpandu menjelajahi fasilitas, laboratorium, dan bengkel praktik PNJ.

                                </p>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>


<!-- =========================================================
2. INTERACTIVE PARTICLE TYPOGRAPHY (SUPER HALUS & TAJAM)
     OPEN HOUSE PNJ 2027
========================================================= -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    const canvas = document.getElementById('openHouseParticleText');
    if (!canvas) return;
    const ctx = canvas.getContext('2d');
    if (!ctx) return;

    // Resolusi internal tinggi (Retina/HiDPI friendly)
    const W = 1200;
    const H = 220;
    canvas.width = W;
    canvas.height = H;

    // Pengaturan partikel (lebih rapat & bulat agar tidak pecah)
    const STEP = 2;
    const PARTICLE_SIZE = 2.2;
    const RADIUS = 95;
    const FORCE = 12;
    const RETURN_SPEED = 0.08;
    const FRICTION = 0.84;

    let particles = [];

    const pointer = {
        x: -1000,
        y: -1000,
        active: false
    };

    // Canvas sumber untuk teks asli yang tajam
    const source = document.createElement('canvas');
    source.width = W;
    source.height = H;
    const sourceCtx = source.getContext('2d', { willReadFrequently: true });

    function createText() {
        sourceCtx.clearRect(0, 0, W, H);
        const text = 'OPEN HOUSE PNJ 2027';

        sourceCtx.textAlign = 'left'; // Ubah ke rata kiri
        sourceCtx.textBaseline = 'middle';
        sourceCtx.lineJoin = 'round';
        sourceCtx.lineCap = 'round';

        let fontSize = 118;
        sourceCtx.font = `900 ${fontSize}px "Arial Black", Impact, sans-serif`;

        const measured = sourceCtx.measureText(text).width;
        if (measured > 1100) {
            fontSize = fontSize * (1100 / measured);
            sourceCtx.font = `900 ${fontSize}px "Arial Black", Impact, sans-serif`;
        }

        const startX = 28; // Jarak aman dari tepi kiri canvas agar border/shadow tidak kepotong
        const centerY = H / 2 - 4;
        const textWidth = sourceCtx.measureText(text).width;

        // 1. Soft Shadow di paling belakang
        sourceCtx.save();
        sourceCtx.shadowColor = 'rgba(32, 70, 84, 0.22)';
        sourceCtx.shadowBlur = 18;
        sourceCtx.shadowOffsetX = 0;
        sourceCtx.shadowOffsetY = 10;
        sourceCtx.lineWidth = 42;
        sourceCtx.strokeStyle = '#FFFFFF';
        sourceCtx.strokeText(text, startX, centerY);
        sourceCtx.restore();

        // 2. Hard Offset 3D Shadow pakai Glacial Sky (#A9E0F1)
        sourceCtx.lineWidth = 22;
        sourceCtx.strokeStyle = '#A9E0F1';
        sourceCtx.strokeText(text, startX + 7, centerY + 8);
        sourceCtx.fillStyle = '#A9E0F1';
        sourceCtx.fillText(text, startX + 7, centerY + 8);

        // 3. Outer White Sticker Border
        sourceCtx.lineWidth = 38;
        sourceCtx.strokeStyle = '#FFFFFF';
        sourceCtx.strokeText(text, startX, centerY);

        // 4. Dark Teal Outline
        // sourceCtx.lineWidth = 18;
        // sourceCtx.strokeStyle = '#204654';
        // sourceCtx.strokeText(text, startX, centerY);

        // 5. Gradient Fill: Hijau Muda (#CAFFA6) -> Biru Muda (#A9E0F1)
        const topY = centerY - fontSize * 0.45;
        const bottomY = centerY + fontSize * 0.45;
        const gradient = sourceCtx.createLinearGradient(0, topY, 0, bottomY);
        gradient.addColorStop(0, '#000000'); // Atas: Hitam
        gradient.addColorStop(1, '#4fc200'); // Bawah: Hijau

        sourceCtx.fillStyle = gradient;
        sourceCtx.fillText(text, startX, centerY);
    }

    function generateParticles() {
        createText();
        const imageData = sourceCtx.getImageData(0, 0, W, H);
        const data = imageData.data;
        particles = [];

        for (let y = 0; y < H; y += STEP) {
            for (let x = 0; x < W; x += STEP) {
                const index = (y * W + x) * 4;
                const alpha = data[index + 3];
                if (alpha < 128) continue;

                const r = data[index];
                const g = data[index + 1];
                const b = data[index + 2];

                particles.push({
                    originX: x,
                    originY: y,
                    x: x,
                    y: y,
                    vx: 0,
                    vy: 0,
                    randomFactor: 0.75 + Math.random() * 0.5,
                    color: `rgba(${r}, ${g}, ${b}, ${alpha / 255})`
                });
            }
        }
    }

    function animate() {
        ctx.clearRect(0, 0, W, H);

        let movingCount = 0;

        for (const p of particles) {
            const dx = p.x - pointer.x;
            const dy = p.y - pointer.y;
            const distSq = dx * dx + dy * dy;

            if (pointer.active && distSq < RADIUS * RADIUS) {
                const distance = Math.sqrt(distSq) || 0.001;
                const force = (RADIUS - distance) / RADIUS;
                const angle = Math.atan2(dy, dx);
                const push = force * FORCE * p.randomFactor;

                p.vx += Math.cos(angle) * push;
                p.vy += Math.sin(angle) * push;
            }

            // Kembali ke posisi awal
            p.vx += (p.originX - p.x) * RETURN_SPEED;
            p.vy += (p.originY - p.y) * RETURN_SPEED;

            p.vx *= FRICTION;
            p.vy *= FRICTION;

            p.x += p.vx;
            p.y += p.vy;

            if (Math.abs(p.x - p.originX) > 0.35 || Math.abs(p.y - p.originY) > 0.35) {
                movingCount++;
            }
        }

        // Jika kursor tidak aktif & semua partikel sudah kembali ke tempatnya -> gambar teks asli (tajam 100%)
        if (!pointer.active && movingCount === 0) {
            ctx.drawImage(source, 0, 0);
        } else {
            // Gambar partikel saat kursor mendekat / sedang kembali menyatu
            for (const p of particles) {
                ctx.fillStyle = p.color;
                ctx.fillRect(p.x, p.y, PARTICLE_SIZE, PARTICLE_SIZE);
            }
        }

        requestAnimationFrame(animate);
    }

    function updatePointer(event) {
        const rect = canvas.getBoundingClientRect();
        pointer.x = (event.clientX - rect.left) * (W / rect.width);
        pointer.y = (event.clientY - rect.top) * (H / rect.height);
        pointer.active = true;
    }

    canvas.addEventListener('pointermove', updatePointer);
    canvas.addEventListener('pointerdown', updatePointer);
    canvas.addEventListener('pointerleave', () => { pointer.active = false; });
    canvas.addEventListener('pointerup', () => { pointer.active = false; });
    canvas.addEventListener('pointercancel', () => { pointer.active = false; });

    generateParticles();
    animate();
});
</script>