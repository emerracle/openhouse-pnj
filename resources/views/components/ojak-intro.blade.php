<!-- =========================================================
    INTRO / ONBOARDING OJAK (5 Step: ojakdef -> ojak4)
    Otomatis responsif Mobile & Desktop
========================================================= -->
<div
    x-data="{
        show: false,
        step: 0,
        steps: [
            {
                img: '{{ asset('images/ojakdef.png') }}',
                title: 'Halo! Kenalin, Aku Ojak 👋',
                text: 'Selamat datang di website resmi Open House PNJ 2027! Sebelum kamu keliling lebih jauh, Ojak bakal nemenin kamu sebentar buat kenalan sama acara ini.'
            },
            {
                img: '{{ asset('images/ojak1.png') }}',
                title: 'Seru-Seruan di Kampus PNJ!',
                text: 'Di sini kamu bisa dapetin info lengkap seputar kehidupan kampus, fasilitas, dan serunya jadi mahasiswa Politeknik Negeri Jakarta.'
            },
            {
                img: '{{ asset('images/ojak2.png') }}',
                title: '7 Jurusan Siap Kamu Kenali',
                text: 'Masih bingung mau pilih prodi apa? Tenang, nanti kamu bisa cek fokus keilmuan, daftar prodi (D3/D4/S2), sampai prospek kariernya.'
            },
            {
                img: '{{ asset('images/ojak3.png') }}',
                title: 'Jangan Sampai Ketinggalan!',
                text: 'Cek juga info jalur masuk, lokasi auditorium, hingga FAQ penting. Rangkaian acara lengkapnya bakal segera diumumkan, ya!'
            },
            {
                img: '{{ asset('images/ojak4.png') }}',
                title: 'Yuk, Langsung Masuk!',
                text: 'Kalau nanti masih ada yang bikin bingung, tinggal klik atau geser ikon Ojak di pojok layar buat langsung tanya di Instagram @dutapnj.'
            }
        ],
        init() {
            // Muncul sekali per sesi browser agar tidak mengganggu saat refresh
            if (!sessionStorage.getItem('ojak_intro_seen')) {
                this.show = true;
                document.body.classList.add('overflow-hidden');
            }
        },
        next() {
            if (this.step < this.steps.length - 1) {
                this.step++;
            } else {
                this.close();
            }
        },
        prev() {
            if (this.step > 0) this.step--;
        },
        close() {
            this.show = false;
            sessionStorage.setItem('ojak_intro_seen', 'true');
            document.body.classList.remove('overflow-hidden');
        }
    }"
    x-show="show"
    x-transition:enter="transition ease-out duration-300"
    x-transition:enter-start="opacity-0"
    x-transition:enter-end="opacity-100"
    x-transition:leave="transition ease-in duration-250"
    x-transition:leave-start="opacity-100"
    x-transition:leave-end="opacity-0"
    style="display: none;"
    class="fixed inset-0 z-[100] flex items-center justify-center p-4 sm:p-6 bg-teal-deep/75 backdrop-blur-md"
    role="dialog"
    aria-modal="true"
    aria-label="Pengenalan Open House PNJ 2027 bersama Ojak"
>
    <!-- Card Utama -->
    <div
        x-show="show"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 scale-95 translate-y-4"
        x-transition:enter-end="opacity-100 scale-100 translate-y-0"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100 scale-100 translate-y-0"
        x-transition:leave-end="opacity-0 scale-95 translate-y-4"
        class="relative w-full max-w-3xl overflow-hidden rounded-3xl bg-white/95 dark:bg-teal-deep/95 border-2 border-teal-waters dark:border-glacial-sky/40 shadow-[0_20px_60px_-15px_rgba(32,70,84,0.45)]"
    >
        <!-- Garis Aksen Gradasi Atas (Rata penuh ujung ke ujung di atas semua panel) -->
        <div class="absolute top-0 left-0 right-0 z-30 h-1.5 bg-gradient-to-r from-spring-meadow via-glacial-sky to-teal-waters"></div>

        <!-- Tombol Lewati (Pojok Kanan Atas) -->
        <button
            @click="close()"
            type="button"
            class="absolute top-4 right-4 z-20 inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-extrabold text-teal-waters/70 dark:text-morning-mist/70 bg-morning-mist/80 dark:bg-teal-waters/60 border border-teal-waters/15 dark:border-glacial-sky/25 hover:text-teal-waters dark:hover:text-spring-meadow hover:border-teal-waters/40 transition-all"
        >
            <span>Lewati</span>
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>

        <!-- Layout: Mobile (Teks -> Ojak -> Tombol) | Desktop (Ojak Kiri, Teks+Tombol Kanan) -->
        <div class="flex flex-col md:grid md:grid-cols-12 md:grid-rows-[1fr_auto] items-stretch">

            <!-- 1. Area Teks (Mobile: paling atas | Desktop: kanan atas) -->
            <div class="order-1 md:col-start-6 md:col-span-7 md:row-start-1 p-6 pb-2 sm:p-8 sm:pb-4 md:pt-12 md:pb-4">
                <div class="pt-6 md:pt-0">
                    <!-- Judul -->
                    <h2
                        x-text="steps[step].title"
                        class="text-xl sm:text-2xl font-extrabold text-teal-waters dark:text-morning-mist leading-snug"
                    ></h2>

                    <!-- Deskripsi Singkat -->
                    <p
                        x-text="steps[step].text"
                        class="text-sm sm:text-[15px] text-teal-waters/80 dark:text-morning-mist/80 mt-2.5 leading-relaxed"
                    ></p>
                </div>
            </div>

            <!-- 2. Area Gambar Ojak (Mobile: tengah, setengah badan | Desktop: kiri full tinggi) -->
            <div class="order-2 md:col-start-1 md:col-span-5 md:row-start-1 md:row-span-2 relative flex items-end justify-center pt-2 md:py-6 px-4 md:px-6 overflow-hidden bg-gradient-to-t from-glacial-sky/45 via-spring-meadow/20 to-transparent md:bg-gradient-to-br md:from-glacial-sky/50 md:to-spring-meadow/30 dark:from-teal-waters/60 dark:to-teal-deep/40">
                <div class="w-56 h-48 sm:w-64 sm:h-52 md:w-full md:h-[320px] flex items-end justify-center overflow-hidden">
                    <template x-for="(item, idx) in steps" :key="idx">
                        <img
                            x-show="step === idx"
                            x-transition:enter="transition ease-out duration-300"
                            x-transition:enter-start="opacity-0 scale-95 translate-y-3"
                            x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                            :src="item.img"
                            :alt="item.title"
                            class="w-full h-full object-cover object-top scale-110 translate-y-6 md:object-contain md:object-center md:scale-105 md:translate-y-0 drop-shadow-xl select-none"
                            draggable="false"
                        >
                    </template>
                </div>
            </div>

            <!-- 3. Area Navigasi & Tombol (Mobile: paling bawah di bawah Ojak | Desktop: kanan bawah) -->
            <div class="order-3 md:col-start-6 md:col-span-7 md:row-start-2 px-6 pb-6 pt-4 sm:px-8 sm:pb-8 border-t border-teal-waters/10 dark:border-glacial-sky/15 bg-white/95 dark:bg-teal-deep/95 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <!-- Dots Indikator (Bisa diklik langsung) -->
                <div class="flex items-center justify-center sm:justify-start gap-2">
                    <template x-for="(item, idx) in steps" :key="'dot-' + idx">
                        <button
                            type="button"
                            @click="step = idx"
                            :aria-label="'Ke langkah ' + (idx + 1)"
                            :class="step === idx
                                ? 'w-7 bg-teal-waters dark:bg-spring-meadow'
                                : 'w-2 bg-teal-waters/25 dark:bg-glacial-sky/30 hover:bg-teal-waters/50'"
                            class="h-2 rounded-full transition-all duration-300"
                        ></button>
                    </template>
                </div>

                <!-- Tombol Kembali & Lanjut / Masuk -->
                <div class="flex items-center justify-end gap-2.5 w-full sm:w-auto">
                    <button
                        x-show="step > 0"
                        @click="prev()"
                        type="button"
                        class="px-4 py-2.5 rounded-xl text-xs sm:text-sm font-bold text-teal-waters dark:text-morning-mist bg-morning-mist/80 dark:bg-teal-waters/60 border border-teal-waters/15 dark:border-glacial-sky/25 hover:border-teal-waters/40 transition-all"
                    >
                        Kembali
                    </button>

                    <button
                        @click="next()"
                        type="button"
                        class="flex-1 sm:flex-none inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl text-xs sm:text-sm font-extrabold bg-teal-waters dark:bg-spring-meadow text-spring-meadow dark:text-teal-waters shadow-sm hover:opacity-95 active:scale-95 transition-all"
                    >
                        <span x-text="step === steps.length - 1 ? 'Masuk ke Web' : 'Lanjut'"></span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                        </svg>
                    </button>
                </div>
            </div>

        </div>
    </div>
</div>