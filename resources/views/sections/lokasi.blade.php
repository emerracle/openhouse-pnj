<!-- =========================================================
     6. LOKASI & PANDUAN TRANSPORTASI (Tri-Color Glass + Border Biru Navbar)
========================================================= -->
<section id="lokasi" class="reveal max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-10">
    <div class="relative rounded-[2rem] overflow-hidden grid grid-cols-1 lg:grid-cols-12 bg-white/45 dark:bg-[#0B231F]/60 backdrop-blur-2xl border border-white/80 dark:border-[#A9E0F1]/70 shadow-[0_20px_50px_rgba(15,61,54,0.09)] dark:shadow-[0_20px_50px_rgba(0,0,0,0.35),inset_0_1px_0_rgba(169,224,241,0.3)]">

        <!-- Ambient Gradient Orbs (3 Warna: Ijo Tua, Biru Muda, Ijo Muda) -->
        <div class="pointer-events-none absolute -top-24 -left-20 w-72 h-72 rounded-full bg-gradient-to-br from-[#0F3D36]/30 via-[#A9E0F1]/45 to-[#CAFFA6]/40 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-24 left-1/3 w-72 h-72 rounded-full bg-gradient-to-tr from-[#CAFFA6]/45 via-[#A9E0F1]/35 to-[#1B5E4F]/25 blur-3xl"></div>

        <!-- Info Transportasi -->
        <div class="relative z-10 lg:col-span-5 p-7 sm:p-10 flex flex-col justify-center">
            <span class="inline-flex items-center gap-2 self-start px-3.5 py-1 rounded-full bg-gradient-to-r from-[#0F3D36] via-[#205F63] to-[#2B8A7E] text-[#CAFFA6] font-extrabold text-[11px] uppercase tracking-widest shadow-sm">
                <span class="w-1.5 h-1.5 rounded-full bg-[#A9E0F1]"></span>
                Akses Lokasi
            </span>

            <h2 class="text-2xl sm:text-3xl font-extrabold text-[#0F3D36] dark:text-[#F7F9E1] mt-3 leading-tight">
                Auditorium Perpustakaan PNJ
            </h2>

            <p class="text-[#0F3D36]/75 dark:text-[#F7F9E1]/80 text-sm mt-3 leading-relaxed">
                Jl. Prof. DR. G.A. Siwabessy, Kampus Universitas Indonesia, Kukusan, Beji, Kota Depok, Jawa Barat 16425.
            </p>

            <!-- Card Transportasi (Glass Card) -->
            <div class="mt-6 space-y-3">
                <div class="group flex card-sheen items-start gap-3.5 p-4 rounded-2xl bg-white/70 dark:bg-white/5 backdrop-blur-md border border-white/85 dark:border-[#A9E0F1]/30 shadow-sm transition-all duration-300 hover:bg-white/85 dark:hover:bg-white/10">
                    <div class="w-11 h-11 rounded-xl overflow-hidden flex items-center justify-center shrink-0 border border-white/80 dark:border-[#A9E0F1]/40 shadow-sm group-hover:scale-105 transition-transform duration-300">
                        <img src="{{ asset('images/tj.png') }}" alt="Bipol (Bis Politeknik)" class="w-full h-full object-cover">
                    </div>
                    <div>
                        <h3 class="font-bold text-[#0F3D36] dark:text-[#F7F9E1] text-sm">Bipol (Bis Politeknik)</h3>
                        <p class="text-xs sm:text-sm text-[#0F3D36]/75 dark:text-[#F7F9E1]/80 mt-0.5 leading-relaxed">
                            Akses jemputan Bis Politeknik tersedia di <strong class="font-bold text-[#0F3D36] dark:text-[#CAFFA6]">Stasiun UI</strong> dan <strong class="font-bold text-[#0F3D36] dark:text-[#CAFFA6]">Stasiun Pondok Cina</strong>.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Tombol Buka di Google Maps (Solid tanpa gradasi) -->
            <div class="mt-7">
                <a
                    href="https://maps.app.goo.gl/GdCJBZx6p7dCtDmf6"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="inline-flex card-sheen items-center gap-2 bg-[#0F3D36] dark:bg-[#CAFFA6] text-[#CAFFA6] dark:text-[#0F3D36] hover:opacity-95 hover:-translate-y-0.5 active:scale-95 border border-white/20 dark:border-[#0F3D36]/15 font-extrabold px-5 py-3 rounded-2xl text-xs sm:text-sm transition-all duration-300 shadow-[0_10px_24px_rgba(15,61,54,0.2)] dark:shadow-[0_10px_24px_rgba(202,255,166,0.16)]"
                >
                    <span>Buka di Google Maps</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                    </svg>
                </a>
            </div>
        </div>

        <!-- Peta Embed Full Width -->
        <div class="relative z-10 lg:col-span-7 min-h-[340px] sm:min-h-[420px] bg-[#0F2B26] border-t lg:border-t-0 lg:border-l border-white/60 dark:border-[#A9E0F1]/35">
            <!-- Floating Glass Badge di atas Peta -->
            <div class="pointer-events-none absolute top-4 left-4 z-10 inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-[#0F3D36]/80 backdrop-blur-md border border-[#A9E0F1]/50 text-white text-xs font-bold shadow-lg">
                <span class="w-2 h-2 rounded-full bg-[#CAFFA6] animate-pulse"></span>
                Perpustakaan PNJ
            </div>

            <iframe
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2682.61018214043!2d106.82425372801768!3d-6.371904317255859!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69ed4d4603d62b%3A0x4fca4e63035ce1e2!2sPerpustakaan%20Politeknik%20Negeri%20Jakarta!5e0!3m2!1sid!2sid!4v1797483656526!5m2!1sid!2sid"
                class="w-full h-full border-0 block"
                allowfullscreen=""
                loading="lazy"
                referrerpolicy="strict-origin-when-cross-origin">
            </iframe>
        </div>
    </div>
</section>  