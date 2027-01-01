<section class="w-full py-10 lg:py-14 scroll-mt-[225px] bg-surface-container-lowest" id="struktur" x-data="{ zoomOpen: false }">
    <div class="max-w-7xl mx-auto px-6 sm:px-8 flex flex-col gap-8">
        <!-- Header -->
        <div class="flex flex-col gap-2">
            <h2 class="font-headline text-2xl lg:text-3xl font-bold text-on-surface">
                Struktur Organisasi Ikatan Nasional Analis Kebijakan
            </h2>
        </div>

        <!-- Bagan Struktur Organisasi Resmi -->
        <div class="rounded-2xl bg-white border border-slate-200/80 p-4 sm:p-6 lg:p-8 shadow-sm">
            <div class="relative group cursor-zoom-in" @click="zoomOpen = true" role="button" tabindex="0" @keydown.enter.prevent="zoomOpen = true" aria-label="Perbesar Bagan Struktur Organisasi INAKI">
                <img src="{{ asset('images/struktur-organisasi-inaki.jpg') }}"
                     loading="lazy"
                     decoding="async"
                     alt="Bagan Struktur Organisasi Ikatan Nasional Analis Kebijakan (INAKI): Dewan Pembina, Dewan Pakar, Ketua Umum, Pengawas Pusat, Bendahara Umum & Wakil, Sekretariat Jenderal & Wakil, 4 Bidang, serta Komisariat / Wilayah / Kabupaten / Kota"
                     class="w-full max-w-5xl mx-auto h-auto rounded-xl object-contain">
                <span class="absolute bottom-3 right-3 inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-slate-900/75 text-white text-[11px] font-semibold opacity-0 group-hover:opacity-100 transition-opacity backdrop-blur-xs">
                    <span class="material-symbols-outlined text-[15px]">zoom_in</span>
                    <span>Perbesar Bagan</span>
                </span>
            </div>
        </div>

        <!-- Modal Perbesar Bagan -->
        <template x-teleport="body">
            <div x-show="zoomOpen"
                 x-cloak
                 @keydown.escape.window="zoomOpen = false"
                 @click.self="zoomOpen = false"
                 class="fixed inset-0 z-[100] bg-slate-950/80 backdrop-blur-sm flex items-center justify-center p-4 sm:p-8">
                <div class="relative max-w-6xl w-full bg-white rounded-2xl p-3 sm:p-5 shadow-2xl">
                    <button type="button"
                            @click="zoomOpen = false"
                            aria-label="Tutup Pratinjau Bagan"
                            class="absolute -top-3 -right-3 w-9 h-9 rounded-full bg-slate-900 text-white hover:bg-blue-600 flex items-center justify-center shadow-lg transition-colors">
                        <span class="material-symbols-outlined text-[20px]">close</span>
                    </button>
                    <img src="{{ asset('images/struktur-organisasi-inaki.jpg') }}"
                     loading="lazy"
                     decoding="async"
                         alt="Bagan Struktur Organisasi Ikatan Nasional Analis Kebijakan (INAKI)"
                         class="w-full h-auto max-h-[85vh] object-contain rounded-xl">
                </div>
            </div>
        </template>

        <!-- Tombol Unduh & Pratinjau SK Kepengurusan Resmi (di bawah struktur) -->
        <div class="flex flex-wrap items-center gap-3">
            <a href="{{ route('tentang.sk-kepengurusan') }}"
               class="inline-flex items-center gap-2 px-5 py-2.5 rounded-lg bg-surface-container-high text-primary hover:bg-primary hover:text-on-primary font-headline text-xs sm:text-sm font-semibold transition-all shadow-sm">
                <span class="material-symbols-outlined text-[18px]">download</span>
                <span>Unduh SK Kepengurusan Resmi (PDF)</span>
            </a>
            <a href="{{ route('tentang.sk-kepengurusan', ['preview' => 1]) }}"
               target="_blank"
               rel="noopener noreferrer"
               class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-lg bg-white border border-slate-200 text-slate-700 hover:border-primary hover:text-primary font-headline text-xs sm:text-sm font-semibold transition-all shadow-2xs">
                <span class="material-symbols-outlined text-[17px]">visibility</span>
                <span>Lihat Dokumen SK</span>
            </a>
            <span class="text-xs text-slate-500">
                SK Ketua Umum INAKI No. 356/PP-INAKI/SK.01/X/2026 (Periode 2025–2028)
            </span>
        </div>

        <!-- Daftar Komisariat / Wilayah / Kabupaten / Kota -->
        @php
            $cabangList = [
                ['no' => 1, 'nama' => 'INAKI Komisariat LAN', 'sk' => '037/DPP-INAKI/SK.01/X/2026', 'tgl_sk' => '08 Oktober 2025', 'tgl_pengukuhan' => '09 Oktober 2025', 'ket' => '-'],
                ['no' => 2, 'nama' => 'INAKI Komisariat BPOM', 'sk' => '70/DPP-INAKI/SK.01/XI/2026', 'tgl_sk' => '25 November 2025', 'tgl_pengukuhan' => '27 November 2025', 'ket' => '-'],
                ['no' => 3, 'nama' => 'INAKI Komisariat BRIN', 'sk' => '320/DPP-INAKI/SK.01/VII/2026', 'tgl_sk' => '29 Juli 2026', 'tgl_pengukuhan' => '10 Agustus 2026', 'ket' => '-'],
                ['no' => 4, 'nama' => 'INAKI Komisariat KemenPAN RB', 'sk' => '317/DPP-INAKI/SK.01/VII/2026', 'tgl_sk' => '21 Juli 2026', 'tgl_pengukuhan' => '22 Oktober 2026', 'ket' => '-'],
                ['no' => 5, 'nama' => 'INAKI Komisariat Basarnas', 'sk' => '316/DPP-INAKI/SK.01/VII/2026', 'tgl_sk' => '21 Juli 2026', 'tgl_pengukuhan' => '29 Oktober 2026', 'ket' => '-'],
                ['no' => 6, 'nama' => 'INAKI Komisariat Kemenkes', 'sk' => '362/PP-INAKI/SK.01/X/2026', 'tgl_sk' => '15 Oktober 2026', 'tgl_pengukuhan' => '12 November 2026', 'ket' => '-'],
                ['no' => 7, 'nama' => 'INAKI Wilayah Jawa Barat', 'sk' => '347/PP-INAKI/SK.01/IX/2026', 'tgl_sk' => '16 September 2026', 'tgl_pengukuhan' => '30 September 2026', 'ket' => '-'],
                ['no' => 8, 'nama' => 'INAKI Wilayah Kalimantan Timur', 'sk' => '331/PP-INAKI/SK.01/VIII/2026', 'tgl_sk' => '13 Agustus 2026', 'tgl_pengukuhan' => '26 November 2026', 'ket' => '-'],
                ['no' => 9, 'nama' => 'INAKI Wilayah Jawa Timur', 'sk' => '373/PP-INAKI/SK.01/XI/2026', 'tgl_sk' => '16 November 2026', 'tgl_pengukuhan' => '16 Desember 2026', 'ket' => '-'],
                ['no' => 10, 'nama' => 'INAKI Wilayah Jawa Tengah', 'sk' => '391/PP-INAKI/SK.01/XII/2026', 'tgl_sk' => '11 Desember 2026', 'tgl_pengukuhan' => '21 Desember 2026', 'ket' => '-'],
            ];
        @endphp

        <div class="flex flex-col gap-4 pt-2" id="daftar-cabang">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                <h3 class="font-headline text-xl lg:text-2xl font-bold text-primary">
                    Daftar Komisariat / Wilayah / Kabupaten / Kota
                </h3>
                <span class="text-xs font-semibold text-slate-500 bg-slate-100 px-3 py-1 rounded-full w-fit">
                    {{ count($cabangList) }} Komisariat &amp; Wilayah Terbentuk
                </span>
            </div>

            <div class="overflow-x-auto rounded-2xl border border-slate-200 bg-white shadow-sm">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 text-slate-700 font-headline text-xs uppercase tracking-wider">
                            <th class="py-3.5 px-4 text-center w-14 font-bold">No.</th>
                            <th class="py-3.5 px-4 font-bold">Nama Cabang</th>
                            <th class="py-3.5 px-4 font-bold">Nomor SK</th>
                            <th class="py-3.5 px-4 font-bold">Tanggal SK</th>
                            <th class="py-3.5 px-4 font-bold">Tanggal Pengukuhan</th>
                            <th class="py-3.5 px-4 font-bold">Keterangan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-700">
                        @foreach($cabangList as $cabang)
                            <tr class="hover:bg-blue-50/40 transition-colors">
                                <td class="py-3.5 px-4 text-center font-semibold text-slate-500">{{ $cabang['no'] }}</td>
                                <td class="py-3.5 px-4 font-semibold text-slate-900">{{ $cabang['nama'] }}</td>
                                <td class="py-3.5 px-4 font-mono text-xs sm:text-sm text-slate-700 whitespace-nowrap">{{ $cabang['sk'] }}</td>
                                <td class="py-3.5 px-4 whitespace-nowrap">{{ $cabang['tgl_sk'] }}</td>
                                <td class="py-3.5 px-4 whitespace-nowrap">{{ $cabang['tgl_pengukuhan'] }}</td>
                                <td class="py-3.5 px-4 text-slate-400">{{ $cabang['ket'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>
