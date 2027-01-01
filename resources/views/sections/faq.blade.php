<!-- =========================================================
     7. FAQ (CLEAN & SMOOTH ACCORDION)
========================================================= -->
@php
    $faqs = [
        [
            'id' => 1,
            'tanya' => 'Apa itu Open House PNJ 2027 dan siapa saja yang dapat mengikuti?',
            'jawab' => 'Open House PNJ 2027 merupakan kegiatan pengenalan Politeknik Negeri Jakarta seputar pendidikan vokasi, jurusan, program studi, jalur masuk, beasiswa, serta lingkungan kampus. Kegiatan ini ditujukan bagi siswa SMA/SMK/MA sederajat, orang tua atau wali murid, guru, dan masyarakat umum. Ketentuan peserta dan akses pengunjung akan diumumkan melalui kanal resmi Open House PNJ 2027.'
        ],
        [
            'id' => 2,
            'tanya' => 'Apakah peserta dikenakan biaya pendaftaran?',
            'jawab' => 'Tidak. Kegiatan ini tidak dipungut biaya (gratis) bagi seluruh peserta. Silakan lakukan pendaftaran terlebih dahulu melalui tautan registrasi yang tersedia.'
        ],
        [
            'id' => 3,
            'tanya' => 'Bagaimana cara mendaftar?',
            'jawab' => 'Pengunjung dapat melakukan pendaftaran melalui tautan pendaftaran resmi yang tersedia pada website Open House PNJ 2027.'
        ],
        [
            'id' => 4,
            'tanya' => 'Apa saja jurusan yang tersedia di PNJ?',
            'jawab' => 'PNJ memiliki tujuh jurusan, yaitu Teknik Sipil, Teknik Mesin, Teknik Elektro, Teknik Informatika dan Komputer, Akuntansi, Administrasi Niaga, serta Teknik Grafika dan Penerbitan.'
        ],
        [
            'id' => 5,
            'tanya' => 'Apa saja jalur penerimaan mahasiswa baru di PNJ?',
            'jawab' => 'Informasi jalur penerimaan mahasiswa baru dapat dilihat melalui portal resmi penerimaan mahasiswa baru PNJ, yaitu penerimaan.pnj.ac.id.'
        ],
        [
            'id' => 6,
            'tanya' => 'Apakah tersedia program beasiswa di PNJ?',
            'jawab' => 'PNJ menyediakan berbagai informasi dan peluang bantuan pendidikan. Informasi mengenai jenis, persyaratan, dan mekanisme beasiswa dapat diperoleh melalui kanal resmi PNJ.'
        ],
        [
            'id' => 7,
            'tanya' => 'Bagaimana cara menuju kampus PNJ?',
            'jawab' => 'Kampus PNJ berlokasi di kawasan Universitas Indonesia, Depok. Informasi mengenai rute perjalanan dan transportasi umum dapat dilihat pada bagian Lokasi website.'
        ],
        [
            'id' => 8,
            'tanya' => 'Apakah tersedia area parkir?',
            'jawab' => 'Informasi mengenai ketersediaan dan ketentuan parkir akan diumumkan menjelang pelaksanaan kegiatan.'
        ],
    ];
@endphp

<section
    id="faq"
    class="reveal relative max-w-3xl mx-auto px-4 sm:px-6 pt-16 pb-10"
    x-data="{
        openFaq: 1,
        toggle(id) {
            this.openFaq = this.openFaq === id ? null : id;
        }
    }"
>
    <!-- HEADER -->
    <div class="text-center max-w-2xl mx-auto">
        <h2 class="text-3xl sm:text-4xl font-extrabold text-teal-waters dark:text-morning-mist tracking-tight">
            Frequently Asked <span class="bg-gradient-to-r from-[#0F3D36] via-[#2B8A7E] to-[#56B870] dark:from-spring-meadow dark:to-glacial-sky bg-clip-text text-transparent">Questions</span>
        </h2>
        <p class="mt-2.5 text-sm sm:text-base text-teal-waters/75 dark:text-morning-mist/75">
            Jawaban cepat seputar rangkaian acara, pendaftaran, jurusan, hingga lokasi Open House PNJ 2027.
        </p>
    </div>

    <!-- ACCORDION LIST -->
    <div class="mt-9 space-y-3.5">
        @foreach($faqs as $faq)
            <div
                class="relative liquid-glass rounded-2xl overflow-hidden transition-all duration-300"
                :class="openFaq === {{ $faq['id'] }}
                    ? 'border-teal-waters/40 dark:border-spring-meadow/50 shadow-[4px_4px_0px_#A9E0F1] dark:shadow-[4px_4px_0px_rgba(169,224,241,0.22)] -translate-y-0.5'
                    : 'hover:border-teal-waters/30 dark:hover:border-glacial-sky/40'"
            >
                <!-- Garis Aksen Kiri Saat Terbuka -->
                <span
                    class="absolute left-0 top-0 bottom-0 w-1 bg-gradient-to-b from-spring-meadow to-glacial-sky transition-opacity duration-300"
                    :class="openFaq === {{ $faq['id'] }} ? 'opacity-100' : 'opacity-0'"
                ></span>

                <button
                    type="button"
                    @click="toggle({{ $faq['id'] }})"
                    class="w-full text-left pl-5 sm:pl-6 pr-5 py-4 sm:py-5 font-bold text-teal-waters dark:text-morning-mist text-sm sm:text-base flex justify-between items-center gap-4 group"
                >
                    <div class="flex items-center gap-3.5">
                        <!-- Number Badge -->
                        <span
                            class="w-8 h-8 rounded-xl text-xs font-extrabold flex items-center justify-center shrink-0 transition-all duration-300"
                            :class="openFaq === {{ $faq['id'] }}
                                ? 'bg-gradient-to-br from-spring-meadow to-glacial-sky text-teal-waters shadow-sm'
                                : 'bg-teal-waters/10 dark:bg-glacial-sky/15 text-teal-waters/80 dark:text-glacial-sky'"
                        >
                            {{ str_pad($faq['id'], 2, '0', STR_PAD_LEFT) }}
                        </span>
                        <span class="leading-snug block">{{ $faq['tanya'] }}</span>
                    </div>

                    <!-- Plus / Close Icon -->
                    <span
                        class="w-8 h-8 rounded-full flex items-center justify-center shrink-0 font-extrabold text-lg leading-none transition-all duration-300 ease-out"
                        :class="openFaq === {{ $faq['id'] }}
                            ? 'rotate-45 bg-teal-waters text-spring-meadow dark:bg-spring-meadow dark:text-teal-waters'
                            : 'bg-glacial-sky/50 text-teal-waters group-hover:bg-glacial-sky dark:bg-teal-waters/70 dark:text-glacial-sky dark:group-hover:bg-glacial-sky dark:group-hover:text-teal-waters'"
                    >
                        +
                    </span>
                </button>

                <!-- Wrapper Animasi Smooth Accordion -->
                <div
                    class="grid transition-[grid-template-rows,opacity] duration-300 ease-out"
                    :class="openFaq === {{ $faq['id'] }} ? 'grid-rows-[1fr] opacity-100' : 'grid-rows-[0fr] opacity-0'"
                >
                    <div class="overflow-hidden">
                        <div class="px-5 sm:px-6 pb-5 pt-3 ml-0 sm:ml-11 text-sm text-teal-waters/85 dark:text-morning-mist/85 leading-relaxed border-t border-teal-waters/10 dark:border-glacial-sky/15">
                            {{ $faq['jawab'] }}
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <!-- MINI CTA BANTUAN -->
    <div class="mt-8 liquid-glass rounded-2xl p-5 flex flex-col sm:flex-row items-center justify-between gap-4 border border-teal-waters/15 dark:border-glacial-sky/25">
        <div class="text-center sm:text-left">
            <p class="text-sm font-extrabold text-teal-waters dark:text-morning-mist">
                Masih punya pertanyaan lain?
            </p>
            <p class="text-xs text-teal-waters/75 dark:text-morning-mist/75 mt-0.5">
                Tim Duta PNJ Batch 6 siap bantu jawab lewat DM Instagram.
            </p>
        </div>
        <a
            href="https://www.instagram.com/dutapnj/"
            target="_blank"
            rel="noopener noreferrer"
            class="btn-smooth shrink-0 inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-teal-waters dark:bg-spring-meadow text-spring-meadow dark:text-teal-waters text-xs font-extrabold shadow-sm"
        >
            Tanya @dutapnj →
        </a>
    </div>
</section>