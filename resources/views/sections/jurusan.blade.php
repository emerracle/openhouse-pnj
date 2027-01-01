<!-- 4. EKSPLORASI 7 JURUSAN PNJ -->
<section id="jurusan" class="reveal max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-8 sm:pt-10" x-data="{ activeTab: 'sipil' }">
    <!-- Header Section (Selaras dengan FAQ & Lokasi) -->
    <div class="text-center max-w-2xl mx-auto">
        <!-- <span class="inline-flex items-center gap-2 text-teal-waters/75 dark:text-spring-meadow font-extrabold text-xs uppercase tracking-widest">
            <span class="w-1.5 h-1.5 rounded-full bg-teal-waters dark:bg-spring-meadow"></span>
            Data Akademik
        </span> -->
        <h2 class="text-2xl sm:text-4xl font-extrabold text-teal-waters dark:text-morning-mist mt-2 leading-tight">
            Eksplorasi 7 Jurusan di PNJ
        </h2>
        <p class="text-teal-waters/75 dark:text-morning-mist/75 mt-3 text-sm sm:text-base leading-relaxed">
            Pilih salah satu jurusan untuk melihat fokus bidang keilmuan, daftar program studi (D3/D4/S2), serta prospek kariernya.
        </p>
    </div>

    @php
        $jurusanData = [
            'sipil' => [
                'nama' => 'Teknik Sipil',
                'fokus' => 'Konstruksi, pembangunan, dan infrastruktur',
                'deskripsi' => 'Menyiapkan tenaga ahli menengah profesional di bidang konstruksi bangunan gedung, bangunan sipil, manajemen konstruksi, serta jalan dan jembatan. Melalui praktik lapangan dan laboratorium yang kuat, mahasiswa dilatih menguasai gambar kerja, perhitungan biaya, pengendalian mutu, hingga standar K3 agar siap terjun ke proyek nyata.',
                'karier' => ['Site Engineer', 'Penyelia Konstruksi', 'Quantity Surveyor', 'Quality Control', 'Drafter Teknis', 'Konsultan Pengawas'],
                'prodi' => [
                    ['jenjang' => 'D3 / Diploma Tiga', 'nama' => 'Konstruksi Sipil'],
                    ['jenjang' => 'D3 / Diploma Tiga', 'nama' => 'Konstruksi Gedung'],
                    ['jenjang' => 'D4 / Sarjana Terapan', 'nama' => 'Teknik Perancangan Jalan dan Jembatan'],
                    ['jenjang' => 'D4 / Sarjana Terapan', 'nama' => 'Teknik Konstruksi Gedung'],
                ]
            ],
            'mesin' => [
                'nama' => 'Teknik Mesin',
                'fokus' => 'Rekayasa mesin, manufaktur, dan energi',
                'deskripsi' => 'Menyiapkan tenaga ahli menengah di bidang manufaktur, pembangkit listrik, energi terbarukan, audit energi, serta perawatan alat berat, fasilitas industri semen, kilang gas, dan pesawat udara. Didukung pembelajaran praktik perancangan, pemesinan CNC, inspeksi perpipaan/las, PLTS, mikrohidro, konversi mobil listrik, hingga material maju serta jejaring industri seperti PT Trakindo Utama, PT Solusi Bangun Indonesia, PT GMF, dan PT Formosa.',
                'karier' => ['Perancang Mesin', 'Manufaktur', 'Preventive Maintenance', 'Inspektor Perpipaan & Las', 'Operasi Pembangkit Listrik', 'Energi Terbarukan'],
                'prodi' => [
                    ['jenjang' => 'D3 / Diploma Tiga', 'nama' => 'Teknik Mesin'],
                    ['jenjang' => 'D4 / Sarjana Terapan', 'nama' => 'Teknologi Rekayasa Pemeliharaan Alat Berat'],
                    ['jenjang' => 'D4 / Sarjana Terapan', 'nama' => 'Teknologi Rekayasa Konversi Energi'],
                    ['jenjang' => 'D4 / Sarjana Terapan', 'nama' => 'Teknologi Rekayasa Manufaktur'],
                    ['jenjang' => 'D4 / Sarjana Terapan', 'nama' => 'Teknologi Rekayasa Pembangkit Energi'],
                    ['jenjang' => 'S2 / Magister Terapan', 'nama' => 'Magister Terapan Rekayasa Teknologi Manufaktur (MTRTM)'],
                ]
            ],
            'elektro' => [
                'nama' => 'Teknik Elektro',
                'fokus' => 'Kelistrikan, elektronika, dan sistem kendali',
                'deskripsi' => 'Menyiapkan tenaga ahli menengah di bidang ketenagalistrikan, elektronika industri, telekomunikasi, sistem multimedia, serta instrumentasi, kontrol, dan otomasi industri. Melalui praktik laboratorium dan bengkel, mahasiswa dilatih menguasai instalasi dan pemeliharaan kelistrikan, perancangan rangkaian elektronika, pemrograman sistem kendali, jaringan telekomunikasi, hingga pengujian perangkat sesuai standar K3.',
                'karier' => ['Teknisi Kelistrikan', 'Otomasi Industri', 'Instrumentation & Control', 'Elektronika Industri', 'Network / Telco Engineer', 'Multimedia & Penyiaran'],
                'prodi' => [
                    ['jenjang' => 'D3 / Diploma Tiga', 'nama' => 'Elektronika Industri'],
                    ['jenjang' => 'D3 / Diploma Tiga', 'nama' => 'Teknik Listrik'],
                    ['jenjang' => 'D3 / Diploma Tiga', 'nama' => 'Telekomunikasi'],
                    ['jenjang' => 'D4 / Sarjana Terapan', 'nama' => 'Instrumentasi dan Kontrol Industri'],
                    ['jenjang' => 'D4 / Sarjana Terapan', 'nama' => 'Broadband Multimedia'],
                    ['jenjang' => 'D4 / Sarjana Terapan', 'nama' => 'Teknik Otomasi Listrik Industri'],
                    ['jenjang' => 'S2 / Magister Terapan', 'nama' => 'Magister Terapan Teknik Elektro (MTTE)'],
                ]
            ],
            'an' => [
                'nama' => 'Administrasi Niaga',
                'fokus' => 'Administrasi bisnis, manajemen, dan pemasaran',
                'deskripsi' => 'Menyiapkan tenaga ahli menengah di bidang administrasi bisnis, operasional perkantoran, pemasaran, komunikasi bisnis, serta manajemen acara dan MICE (Meeting, Incentive, Convention, and Exhibition). Melalui praktik laboratorium perkantoran dan simulasi kerja, mahasiswa dilatih menguasai tata kelola dokumen dan arsip digital, korespondensi bisnis Indonesia–Inggris, layanan pelanggan, administrasi penjualan, hingga perencanaan acara bisnis.',
                'karier' => ['Administrative Supervisor', 'Operasional Bisnis', 'Executive Assistant', 'Pemasaran & CS', 'Komunikasi Bisnis', 'Event Organizer & MICE'],
                'prodi' => [
                    ['jenjang' => 'D3 / Diploma Tiga', 'nama' => 'Administrasi Bisnis'],
                    ['jenjang' => 'D4 / Sarjana Terapan', 'nama' => 'Administrasi Bisnis Terapan'],
                    ['jenjang' => 'D4 / Sarjana Terapan', 'nama' => 'MICE (Meeting, Incentive, Convention, and Exhibition)'],
                    ['jenjang' => 'D4 / Sarjana Terapan', 'nama' => 'Bahasa Inggris untuk Komunikasi Bisnis dan Profesional'],
                ]
            ],
            'akuntansi' => [
                'nama' => 'Akuntansi',
                'fokus' => 'Akuntansi, keuangan, dan perpajakan',
                'deskripsi' => 'Menyiapkan tenaga ahli menengah di bidang akuntansi keuangan, perpajakan, audit, serta pengelolaan keuangan dan perbankan. Melalui praktik laboratorium akuntansi dan simulasi sistem keuangan, mahasiswa dilatih menguasai penyusunan laporan keuangan, perangkat lunak akuntansi, akuntansi biaya, pemeriksaan keuangan, administrasi perpajakan, hingga standar akuntansi dan etika profesi.',
                'karier' => ['Akuntan', 'Analis Keuangan', 'Staf Perpajakan', 'Auditor Junior', 'Analis Kredit', 'Operasional Perbankan'],
                'prodi' => [
                    ['jenjang' => 'D3 / Diploma Tiga', 'nama' => 'Akuntansi'],
                    ['jenjang' => 'D3 / Diploma Tiga', 'nama' => 'Keuangan dan Perbankan'],
                    ['jenjang' => 'D4 / Sarjana Terapan', 'nama' => 'Keuangan dan Perbankan Syariah'],
                    ['jenjang' => 'D4 / Sarjana Terapan', 'nama' => 'Akuntansi Keuangan'],
                    ['jenjang' => 'D4 / Sarjana Terapan', 'nama' => 'Keuangan dan Perbankan'],
                    ['jenjang' => 'D4 / Sarjana Terapan', 'nama' => 'Manajemen Keuangan'],
                ]
            ],
            'tgp' => [
                'nama' => 'Teknik Grafika dan Penerbitan',
                'fokus' => 'Percetakan, desain grafis, jurnalistik, dan teknologi kemasan',
                'deskripsi' => 'Menyiapkan tenaga ahli menengah di bidang industri percetakan, cetak kemasan (packaging), penerbitan, desain grafis, serta media kreatif cetak maupun digital. Melalui praktik bengkel produksi, laboratorium pengujian, dan studio desain, mahasiswa dilatih menguasai proses pracetak, teknik cetak dan pascacetak, penyuntingan serta tata letak naskah, desain komunikasi visual, hingga pengendalian mutu sesuai standar industri dan K3.',
                'karier' => ['Production Supervisor', 'QC Cetak & Kemasan', 'Prepress Specialist', 'Graphic Designer', 'Editor & Layouter', 'Copywriter'],
                'prodi' => [
                    ['jenjang' => 'D4 / Sarjana Terapan', 'nama' => 'Teknologi Rekayasa Cetak dan Grafis 3 Dimensi'],
                    ['jenjang' => 'D3 / Diploma Tiga', 'nama' => 'Penerbitan Jurnalistik'],
                    ['jenjang' => 'D4 / Sarjana Terapan', 'nama' => 'Teknologi Industri Cetak Kemasan'],
                    ['jenjang' => 'D4 / Sarjana Terapan', 'nama' => 'Desain Grafis'],
                ]
            ],
            'tik' => [
                'nama' => 'Teknik Informatika dan Komputer',
                'fokus' => 'Teknologi informasi, komputasi, dan jaringan',
                'deskripsi' => 'Menyiapkan tenaga ahli menengah di bidang pengembangan perangkat lunak, jaringan komputer, keamanan siber, multimedia, serta pengelolaan infrastruktur TI. Melalui praktik laboratorium komputer dan proyek terapan, mahasiswa dilatih menguasai pemrograman web dan mobile, perancangan basis data, administrasi sistem dan jaringan, pengembangan konten multimedia digital, hingga pengujian perangkat lunak sesuai standar industri.',
                'karier' => ['Software Developer', 'Web / Mobile Developer', 'Network Engineer', 'System Administrator', 'Database Administrator', 'QA Engineer', 'Analis Keamanan Siber'],
                'prodi' => [
                    ['jenjang' => 'D4 / Sarjana Terapan', 'nama' => 'Teknik Informatika'],
                    ['jenjang' => 'D4 / Sarjana Terapan', 'nama' => 'Teknik Multimedia dan Jaringan'],
                    ['jenjang' => 'D4 / Sarjana Terapan', 'nama' => 'Teknik Multimedia Digital'],
                    ['jenjang' => 'D4 / Sarjana Terapan', 'nama' => 'Rekayasa Keamanan Siber'],
                ]
            ],
        ];
    @endphp

    <!-- Tab Pills (Lebih Clean & Tegas) -->
    <div class="flex overflow-x-auto xl:overflow-visible xl:flex-nowrap justify-start xl:justify-center items-center gap-2 mt-8 py-2 px-1 no-scrollbar">
        @foreach($jurusanData as $key => $jurusan)
            <button
                @click="activeTab = '{{ $key }}'"
                :class="activeTab === '{{ $key }}'
                    ? 'bg-teal-waters text-spring-meadow dark:bg-spring-meadow dark:text-teal-waters border-teal-waters dark:border-spring-meadow shadow-md'
                    : 'bg-white/85 dark:bg-teal-deep/75 text-teal-waters/85 dark:text-morning-mist/85 border-teal-waters/15 dark:border-glacial-sky/25 hover:border-teal-waters/40 dark:hover:border-spring-meadow/50 hover:-translate-y-0.5'"
                class="whitespace-nowrap card-sheen shrink-0 px-3.5 py-2.5 rounded-xl border text-xs xl:text-[13px] font-bold transition-all duration-300 shadow-sm">
                {{ $jurusan['nama'] }}
            </button>
        @endforeach
    </div>

    <!-- Panel Konten Jurusan -->
    <div class="mt-6">
        @foreach($jurusanData as $key => $jurusan)
            <div x-show="activeTab === '{{ $key }}'"
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 translate-y-2"
                 x-transition:enter-end="opacity-100 translate-y-0"
                 style="display: none;"
                 class="relative overflow-hidden rounded-3xl bg-white/85 dark:bg-teal-deep/75 border border-teal-waters/15 dark:border-glacial-sky/25 shadow-sm backdrop-blur-md">

                <!-- Garis Aksen Gradasi Halus di Atas Kartu (Selaras dengan Footer) -->
                <div class="w-full h-1.5 bg-gradient-to-r from-spring-meadow via-glacial-sky to-teal-waters dark:from-spring-meadow dark:via-glacial-sky dark:to-teal-waters/60"></div>

                <div class="p-6 sm:p-10">
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-start">

                        <!-- Kolom Kiri: Identity & Deskripsi -->
                        <div class="lg:col-span-5 flex flex-col justify-between h-full">
                            <div>
                                <span class="inline-flex items-center gap-2 bg-glacial-sky/75 dark:bg-glacial-sky/20 border border-teal-waters/10 dark:border-glacial-sky/30 text-teal-waters dark:text-glacial-sky font-extrabold text-xs px-3.5 py-1.5 rounded-full">
                                    <span class="w-1.5 h-1.5 rounded-full bg-teal-waters dark:bg-spring-meadow"></span>
                                    {{ $jurusan['fokus'] }}
                                </span>
                                <h3 class="text-2xl sm:text-3xl font-extrabold text-teal-waters dark:text-morning-mist mt-4 leading-tight">
                                    Jurusan {{ $jurusan['nama'] }}
                                </h3>
                                <p class="text-teal-waters/80 dark:text-morning-mist/80 text-sm sm:text-[15px] mt-4 leading-relaxed">
                                    {{ $jurusan['deskripsi'] }}
                                </p>
                            </div>

                            <!-- Stat Ringkas dalam Kotak Tegas -->
                            <div class="grid grid-cols-2 gap-3 mt-6 pt-5 border-t border-teal-waters/10 dark:border-glacial-sky/15">
                                <div class="p-3.5 rounded-2xl bg-morning-mist/80 dark:bg-teal-waters/50 border border-teal-waters/10 dark:border-glacial-sky/20">
                                    <span class="block text-2xl font-extrabold text-teal-waters dark:text-spring-meadow leading-none">
                                        {{ count($jurusan['prodi']) }}
                                    </span>
                                    <span class="block text-[11px] font-bold uppercase tracking-wider text-teal-waters/65 dark:text-morning-mist/70 mt-1.5">
                                        Program Studi
                                    </span>
                                </div>
                                <div class="p-3.5 rounded-2xl bg-morning-mist/80 dark:bg-teal-waters/50 border border-teal-waters/10 dark:border-glacial-sky/20">
                                    <span class="block text-2xl font-extrabold text-teal-waters dark:text-glacial-sky leading-none">
                                        {{ count($jurusan['karier']) }}+
                                    </span>
                                    <span class="block text-[11px] font-bold uppercase tracking-wider text-teal-waters/65 dark:text-morning-mist/70 mt-1.5">
                                        Peluang Karier
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- Kolom Kanan: Prodi + Prospek Karier -->
                        <div class="lg:col-span-7 space-y-6">

                            <!-- Daftar Prodi (Style Badge Nomor seperti FAQ) -->
                            <div>
                                <h4 class="text-xs font-extrabold uppercase tracking-wider text-teal-waters/70 dark:text-glacial-sky mb-3">
                                    Daftar Program Studi
                                </h4>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    @foreach($jurusan['prodi'] as $index => $prodi)
                                        @php
                                            $isD3 = str_contains($prodi['jenjang'], 'D3');
                                            $isS2 = str_contains($prodi['jenjang'], 'S2');
                                            $badgeClass = $isS2
                                                ? 'bg-teal-waters text-morning-mist dark:bg-spring-meadow dark:text-teal-waters'
                                                : ($isD3
                                                    ? 'bg-spring-meadow text-teal-waters'
                                                    : 'bg-glacial-sky text-teal-waters');
                                            $shortJenjang = $isS2 ? 'S2 Terapan' : ($isD3 ? 'D3' : 'D4 / S.Tr');
                                        @endphp
                                        <div class="group card-sheen p-4 rounded-2xl bg-morning-mist/60 dark:bg-teal-waters/45 border border-teal-waters/15 dark:border-glacial-sky/20 hover:border-teal-waters/40 dark:hover:border-spring-meadow/50 hover:-translate-y-0.5 transition-all duration-300 shadow-sm">
                                            <div class="flex items-center justify-between gap-2">
                                                <span class="text-[10px] font-extrabold uppercase tracking-wider px-2.5 py-0.5 rounded-md {{ $badgeClass }}">
                                                    {{ $shortJenjang }}
                                                </span>
                                                <span class="w-6 h-6 rounded-lg bg-white/90 dark:bg-teal-deep/80 border border-teal-waters/10 dark:border-glacial-sky/20 flex items-center justify-center text-[10px] font-extrabold text-teal-waters/70 dark:text-spring-meadow">
                                                    {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}
                                                </span>
                                            </div>
                                            <span class="font-bold text-teal-waters dark:text-morning-mist text-sm mt-2.5 block leading-snug">
                                                {{ $prodi['nama'] }}
                                            </span>
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            <!-- Prospek Karier -->
                            <div class="pt-5 border-t border-teal-waters/10 dark:border-glacial-sky/15">
                                <h4 class="text-xs font-extrabold uppercase tracking-wider text-teal-waters/70 dark:text-spring-meadow mb-3">
                                    Prospek Bidang Karier
                                </h4>
                                <div class="flex flex-wrap gap-2">
                                    @foreach($jurusan['karier'] as $karir)
                                        <span class="inline-flex items-center gap-1.5 text-xs font-bold px-3 py-1.5 rounded-xl bg-white/90 dark:bg-teal-waters/55 text-teal-waters dark:text-morning-mist border border-teal-waters/15 dark:border-glacial-sky/25 hover:border-teal-waters/40 dark:hover:border-spring-meadow/50 hover:-translate-y-0.5 transition-all duration-200 shadow-sm">
                                            <span class="w-1.5 h-1.5 rounded-full bg-teal-waters dark:bg-spring-meadow"></span>
                                            {{ $karir }}
                                        </span>
                                    @endforeach
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</section>