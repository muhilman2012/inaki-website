<section class="w-full px-4 sm:px-6 lg:px-12 py-8">
    <div class="max-w-7xl mx-auto space-y-5">
        <!-- Pemberitahuan Layanan Dalam Pengembangan -->
        <div class="flex items-start gap-3.5 p-4 sm:p-5 rounded-2xl bg-amber-50 border border-amber-200 text-amber-950 shadow-2xs" role="status">
            <div class="w-9 h-9 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center shrink-0 mt-0.5">
                <span class="material-symbols-outlined text-[20px]">construction</span>
            </div>
            <div class="flex flex-col gap-0.5">
                <p class="text-sm font-bold text-amber-950">Layanan Keanggotaan Masih dalam Tahap Pengembangan</p>
                <p class="text-xs sm:text-sm text-amber-900/90 leading-relaxed">
                    Sistem pendaftaran anggota baru, perpanjangan, serta pengecekan status &amp; KTA Digital melalui portal ini saat ini masih dalam tahap pengembangan dan penyempurnaan. Untuk keperluan pendaftaran atau informasi keanggotaan sementara, silakan hubungi layanan Helpdesk INAKI di bagian bawah halaman ini.
                </p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Pendaftaran Anggota Baru -->
            <a href="{{ route('keanggotaan.daftar') }}" class="group relative overflow-hidden rounded-2xl bg-gradient-to-br from-[#2563EB] to-[#1D4ED8] text-white p-7 sm:p-8 shadow-sm hover:shadow-md transition-all duration-300 flex flex-col justify-between border border-[#1E40AF]/20">
                <div class="absolute -right-6 -bottom-6 w-36 h-36 rounded-full bg-white/10 pointer-events-none group-hover:scale-125 transition-transform duration-500"></div>
                <div>
                    <div class="flex items-start justify-between gap-3 mb-5">
                        <div class="w-12 h-12 rounded-xl bg-white/20 backdrop-blur-sm flex items-center justify-center text-white group-hover:bg-white group-hover:text-[#2563EB] transition-colors duration-300">
                            <span class="material-symbols-outlined text-[26px]">person_add</span>
                        </div>
                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-amber-300/95 text-amber-950 text-[11px] font-bold shadow-2xs">
                            <span class="material-symbols-outlined text-[13px]">engineering</span>
                            <span>Dalam Pengembangan</span>
                        </span>
                    </div>
                    <h2 class="text-xl sm:text-2xl font-bold font-display text-white mb-2">Pendaftaran Anggota Baru</h2>
                    <p class="text-sm text-white/90 leading-relaxed max-w-md">Klik di sini untuk mengisi formulir pendaftaran anggota INAKI dan bergabung dengan ribuan analis kebijakan se-Indonesia.</p>
                </div>
                <div class="mt-8 pt-4 flex items-center gap-2 text-sm font-semibold text-white">
                    <span>Buka Formulir Pendaftaran</span>
                    <span class="material-symbols-outlined text-[18px] group-hover:translate-x-1.5 transition-transform">arrow_forward</span>
                </div>
            </a>

            <!-- Perpanjangan Keanggotaan / Cek Status KTA -->
            <a href="{{ route('keanggotaan.status') }}" class="group relative overflow-hidden rounded-2xl bg-gradient-to-br from-[#0D9488] to-[#0F766E] text-white p-7 sm:p-8 shadow-sm hover:shadow-md transition-all duration-300 flex flex-col justify-between border border-[#115E59]/20">
                <div class="absolute -right-6 -bottom-6 w-36 h-36 rounded-full bg-white/10 pointer-events-none group-hover:scale-125 transition-transform duration-500"></div>
                <div>
                    <div class="flex items-start justify-between gap-3 mb-5">
                        <div class="w-12 h-12 rounded-xl bg-white/20 backdrop-blur-sm flex items-center justify-center text-white group-hover:bg-white group-hover:text-[#0D9488] transition-colors duration-300">
                            <span class="material-symbols-outlined text-[26px]">how_to_reg</span>
                        </div>
                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-amber-300/95 text-amber-950 text-[11px] font-bold shadow-2xs">
                            <span class="material-symbols-outlined text-[13px]">engineering</span>
                            <span>Dalam Pengembangan</span>
                        </span>
                    </div>
                    <h2 class="text-xl sm:text-2xl font-bold font-display text-white mb-2">Cek Status &amp; KTA Digital</h2>
                    <p class="text-sm text-white/90 leading-relaxed max-w-md">Periksa status verifikasi pendaftaran anggota atau cek nomor dan keabsahan KTA Digital Anda secara online.</p>
                </div>
                <div class="mt-8 pt-4 flex items-center gap-2 text-sm font-semibold text-white">
                    <span>Periksa Status &amp; KTA</span>
                    <span class="material-symbols-outlined text-[18px] group-hover:translate-x-1.5 transition-transform">arrow_forward</span>
                </div>
            </a>
        </div>
    </div>
</section>
