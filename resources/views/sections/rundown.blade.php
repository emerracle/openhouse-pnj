<!-- 3. RANGKAIAN ACARA (COMING SOON) -->
<section id="agenda" class="reveal max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-8 sm:pt-10">
    <!-- Header Section (Selaras dengan Jurusan, Lokasi & FAQ) -->
    <div class="text-center max-w-2xl mx-auto">
        <!-- <span class="inline-flex items-center gap-2 text-teal-waters/75 dark:text-spring-meadow font-extrabold text-xs uppercase tracking-widest">
            <span class="w-1.5 h-1.5 rounded-full bg-teal-waters dark:bg-spring-meadow"></span>
            Rundown Kegiatan
        </span> -->
        <h2 class="text-2xl sm:text-4xl font-extrabold text-teal-waters dark:text-morning-mist mt-2 leading-tight">
            Rangkaian Acara
        </h2>
        <p class="text-teal-waters/75 dark:text-morning-mist/75 mt-3 text-sm sm:text-base leading-relaxed">
            Susunan sesi dan jadwal lengkap Open House PNJ 2027 akan segera diumumkan.
        </p>
    </div>

    <!-- Card Coming Soon -->
    <div class="mt-8 relative overflow-hidden rounded-3xl bg-white/85 dark:bg-teal-deep/75 border border-teal-waters/15 dark:border-glacial-sky/25 shadow-sm backdrop-blur-md">
        <!-- Garis Aksen Gradasi Halus di Atas Kartu -->
        <div class="w-full h-1.5 bg-gradient-to-r from-spring-meadow via-glacial-sky to-teal-waters dark:from-spring-meadow dark:via-glacial-sky dark:to-teal-waters/60"></div>

        <!-- Ambient Glow Halus -->
        <div class="pointer-events-none absolute -top-20 -right-20 w-64 h-64 rounded-full bg-glacial-sky/35 dark:bg-glacial-sky/10 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-20 -left-20 w-64 h-64 rounded-full bg-spring-meadow/35 dark:bg-spring-meadow/10 blur-3xl"></div>

        <div class="relative z-10 px-6 py-14 sm:px-10 sm:py-20 text-center flex flex-col items-center justify-center">
            <!-- Ikon Jam / Jadwal -->
            <div class="w-16 h-16 rounded-2xl bg-glacial-sky/60 dark:bg-teal-waters/60 border border-teal-waters/15 dark:border-glacial-sky/30 flex items-center justify-center text-teal-waters dark:text-spring-meadow shadow-sm mb-5">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <circle cx="12" cy="12" r="9"></circle>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 7v5l3 2"></path>
                </svg>
            </div>

            <!-- Badge Status -->
            <span class="inline-flex items-center gap-2 bg-spring-meadow/85 dark:bg-spring-meadow text-teal-waters font-extrabold text-xs uppercase tracking-widest px-4 py-1.5 rounded-full shadow-sm">
                <span class="w-2 h-2 rounded-full bg-teal-waters animate-pulse"></span>
                Coming Soon
            </span>

            <h3 class="text-2xl sm:text-3xl font-extrabold text-teal-waters dark:text-morning-mist mt-4 leading-tight">
                Jadwal Sedang Disiapkan
            </h3>
            <p class="text-teal-waters/80 dark:text-morning-mist/80 text-sm sm:text-base mt-3 max-w-lg leading-relaxed">
                Pantau terus halaman ini atau Instagram resmi kami untuk info terbaru mengenai jam, sesi talkshow, booth jurusan, hingga campus tour.
            </p>

            <!-- Tombol Arahkan ke Instagram Resmi -->
            <div class="mt-7 flex flex-wrap items-center justify-center gap-3">
                <a href="https://www.instagram.com/dutapnj/"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="btn-smooth card-sheen inline-flex items-center gap-2 bg-teal-waters dark:bg-spring-meadow text-spring-meadow dark:text-teal-waters text-xs sm:text-sm font-extrabold px-5 py-2.5 rounded-xl shadow-sm">
                    <span>Pantau di @dutapnj</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                    </svg>
                </a>
            </div>
        </div>
    </div>

    {{--
    =========================================================
    ARSIP RUNDOWN (Aktifkan lagi kalau jadwal sudah fix)
    =========================================================
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5 mt-8">
        @php
            $agendas = [
                [
                    'sesi' => 'Sesi 01',
                    'waktu' => '08.00 – 09.20 WIB',
                    'judul' => 'Registrasi & Opening Ceremony',
                    'desc' => 'Open Registration, Safety Induction, pembukaan MC, Indonesia Raya, Company Profile PNJ, sambutan pembukaan, dan Tari Tradisional.',
                    'tempat' => 'Auditorium Perpustakaan PNJ'
                ],
                [
                    'sesi' => 'Sesi 02',
                    'waktu' => '09.20 – 11.25 WIB',
                    'judul' => 'Talkshow, QnA & Talent Show',
                    'desc' => 'Pemaparan PNJ & PMB, MSU Kerja Sama, serta International Buddies. Masing-masing dilengkapi sesi QnA, Quiz, lalu ditutup Talent Show.',
                    'tempat' => 'Auditorium Perpustakaan PNJ'
                ],
                [
                    'sesi' => 'Sesi 03',
                    'waktu' => '11.25 – 13.20 WIB',
                    'judul' => 'ISHOMA, Visit Booth & Closing',
                    'desc' => 'Waktu istirahat, sholat, dan makan siang dilanjutkan kunjungan interaktif ke booth 7 jurusan serta penutupan sesi Day 1.',
                    'tempat' => 'Area Booth & Plaza'
                ],
                [
                    'sesi' => 'Sesi 04',
                    'waktu' => '13.20 – 15.00 WIB',
                    'judul' => 'Campus & Lab Tour',
                    'desc' => 'Persiapan dan tur kampus terpandu selama 90 menit untuk melihat langsung fasilitas, laboratorium, dan lingkungan belajar di PNJ.',
                    'tempat' => 'Kawasan Kampus PNJ Depok'
                ],
            ];
        @endphp

        @foreach($agendas as $item)
            <div class="liquid-glass liquid-glass-hover rounded-2xl p-6 flex flex-col justify-between group">
                <div>
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-xs font-extrabold text-spring-meadow dark:text-teal-waters bg-teal-waters dark:bg-spring-meadow px-2.5 py-1 rounded-lg transition-transform duration-300 group-hover:scale-105">{{ $item['sesi'] }}</span>
                        <span class="text-xs font-bold text-teal-waters/75 dark:text-glacial-sky">{{ $item['waktu'] }}</span>
                    </div>
                    <h3 class="text-lg font-extrabold text-teal-waters dark:text-morning-mist mt-4">{{ $item['judul'] }}</h3>
                    <p class="text-sm text-teal-waters/80 dark:text-morning-mist/80 mt-2 leading-relaxed">{{ $item['desc'] }}</p>
                </div>
                <div class="mt-6 pt-4 border-t border-teal-waters/15 dark:border-glacial-sky/15 text-xs font-bold text-teal-waters dark:text-spring-meadow flex items-center gap-1.5">
                    <span>📍</span>
                    <span>{{ $item['tempat'] }}</span>
                </div>
            </div>
        @endforeach
    </div>
    --}}
</section>