<!-- 2. TENTANG ACARA & STATISTIK -->
<section id="tentang" class="reveal max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-14 sm:pt-16">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
        <!-- Slot Foto Utama (Auto Slideshow foto1.jpg - foto6.jpg) -->
        <div class="lg:col-span-6 order-2 lg:order-1">
            <div
                x-data="{
                    activeSlide: 0,
                    slides: [
                        '{{ asset('images/foto1.jpg') }}',
                        '{{ asset('images/foto2.jpg') }}',
                        '{{ asset('images/foto3.jpg') }}',
                        '{{ asset('images/foto4.jpg') }}',
                        '{{ asset('images/foto5.jpg') }}',
                        '{{ asset('images/foto6.jpg') }}'
                    ],
                    timer: null,
                    startAuto() {
                        this.timer = setInterval(() => {
                            this.activeSlide = (this.activeSlide + 1) % this.slides.length;
                        }, 3500);
                    },
                    stopAuto() {
                        clearInterval(this.timer);
                    }
                }"
                x-init="startAuto()"
                @mouseenter="stopAuto()"
                @mouseleave="startAuto()"
                class="liquid-glass rounded-3xl aspect-[16/10] relative overflow-hidden group shadow-lg"
            >
                <!-- Daftar Gambar dengan Efek Fade Halus -->
                <template x-for="(slide, index) in slides" :key="index">
                    <img
                        :src="slide"
                        :alt="'Dokumentasi Open House PNJ ' + (index + 1)"
                        class="absolute inset-0 w-full h-full object-cover transition-opacity duration-700 ease-in-out"
                        :class="activeSlide === index ? 'opacity-100 scale-100' : 'opacity-0 scale-105 pointer-events-none'"
                    >
                </template>

                <!-- Tombol Sebelumnya (Kiri) -->
                <button
                    @click="activeSlide = (activeSlide - 1 + slides.length) % slides.length"
                    aria-label="Foto sebelumnya"
                    class="absolute left-3 top-1/2 -translate-y-1/2 w-9 h-9 rounded-full bg-teal-deep/60 hover:bg-teal-waters text-morning-mist flex items-center justify-center backdrop-blur-md opacity-0 group-hover:opacity-100 transition-all duration-300"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/></svg>
                </button>

                <!-- Tombol Berikutnya (Kanan) -->
                <button
                    @click="activeSlide = (activeSlide + 1) % slides.length"
                    aria-label="Foto berikutnya"
                    class="absolute right-3 top-1/2 -translate-y-1/2 w-9 h-9 rounded-full bg-teal-deep/60 hover:bg-teal-waters text-morning-mist flex items-center justify-center backdrop-blur-md opacity-0 group-hover:opacity-100 transition-all duration-300"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
                </button>

                <!-- Indikator Titik (Dots) -->
                <div class="absolute bottom-3.5 left-1/2 -translate-x-1/2 flex items-center gap-1.5 bg-teal-deep/45 backdrop-blur-md px-3 py-1.5 rounded-full">
                    <template x-for="(slide, index) in slides" :key="index">
                        <button
                            @click="activeSlide = index"
                            :aria-label="'Lihat foto ' + (index + 1)"
                            class="h-2 rounded-full transition-all duration-300"
                            :class="activeSlide === index ? 'w-6 bg-spring-meadow' : 'w-2 bg-morning-mist/60 hover:bg-morning-mist'"
                        ></button>
                    </template>
                </div>
            </div>
        </div>

        <!-- Deskripsi -->
        <div class="lg:col-span-6 order-1 lg:order-2">
            <span class="text-teal-waters/75 dark:text-spring-meadow font-extrabold text-xs uppercase tracking-widest">Tentang Open House PNJ 2027</span>
            <h2 class="text-[19px] sm:text-4xl font-extrabold text-teal-waters dark:text-morning-mist mt-2 leading-tight tracking-tight">
                Diselenggarakan PNJ, <br class="sm:hidden"> Dilaksanakan Duta PNJ Batch 6
            </h2>
            <p class="text-teal-waters/85 dark:text-morning-mist/85 mt-4 text-sm sm:text-base leading-relaxed">
                Open House PNJ 2027 menyajikan informasi menyeluruh mengenai lingkungan akademik Politeknik Negeri Jakarta, mulai dari profil jurusan dan program studi, sistem pendidikan vokasi, jalur penerimaan mahasiswa baru, program beasiswa, fasilitas kampus, hingga prospek karier.
            </p>
            <p class="text-teal-waters/75 dark:text-morning-mist/70 mt-3 text-sm sm:text-base leading-relaxed">
                Terbuka bagi calon mahasiswa (siswa SMA/SMK/MA sederajat), orang tua, guru, dan masyarakat umum sebagai bekal menentukan pilihan pendidikan tinggi.
            </p>

            <!-- Angka Statistik dalam Mini Glass Cards -->
            <div class="grid grid-cols-3 gap-2.5 sm:gap-4 mt-8">
                <div class="liquid-glass card-sheen liquid-glass-hover rounded-2xl px-2 py-4 sm:p-4 text-center flex flex-col items-center justify-center">
                    <span class="text-2xl sm:text-3xl font-extrabold text-teal-waters dark:text-spring-meadow leading-none">7</span>
                    <p class="text-[11px] sm:text-xs font-semibold text-teal-waters/75 dark:text-glacial-sky mt-1.5 leading-snug">Jurusan Aktif</p>
                </div>
                <div class="liquid-glass card-sheen liquid-glass-hover rounded-2xl px-2 py-4 sm:p-4 text-center flex flex-col items-center justify-center">
                    <span class="text-2xl sm:text-3xl font-extrabold text-teal-waters dark:text-glacial-sky leading-none">39</span>
                    <p class="text-[11px] sm:text-xs font-semibold text-teal-waters/75 dark:text-glacial-sky mt-1.5 leading-snug">Program Studi</p>
                </div>
                <div class="liquid-glass card-sheen liquid-glass-hover rounded-2xl px-2 py-4 sm:p-4 text-center flex flex-col items-center justify-center">
                    <span class="text-lg sm:text-2xl lg:text-3xl font-extrabold text-teal-waters dark:text-spring-meadow tracking-tight leading-none">GRATIS!</span>
                    <p class="text-[11px] sm:text-xs font-semibold text-teal-waters/75 dark:text-glacial-sky mt-1.5 leading-snug">Biaya Daftar</p>
                </div>
            </div>
        </div>
    </div>
</section>