@extends('layouts.admin')

@section('title', 'Verifikasi: ' . $member->nama)
@section('page-title', 'Detail Permohonan Keanggotaan')

@section('content')

    <!-- Breadcrumb & Back -->
    <div class="flex items-center justify-between gap-4 mb-2">
        <a href="{{ route('admin.anggota') }}" class="inline-flex items-center gap-1.5 text-xs text-slate-600 hover:text-blue-600 transition font-medium">
            <span class="material-symbols-outlined text-[18px]">arrow_back</span>
            <span>Kembali ke Daftar Anggota</span>
        </a>
        <div class="flex items-center gap-2">
            <span class="text-xs text-slate-500 font-mono">Kode: <span class="font-bold text-slate-700">{{ $member->registration_code }}</span></span>
        </div>
    </div>

    <!-- Header Status Card -->
    <div class="bg-white border border-slate-200/90 rounded-2xl p-6 sm:p-8 shadow-xs flex flex-col lg:flex-row lg:items-center justify-between gap-6">
        <div class="flex items-start sm:items-center gap-4">
            <div class="w-16 h-20 rounded-2xl bg-slate-100 border border-slate-200 overflow-hidden shrink-0 shadow-xs">
                @if($member->file_foto && \Illuminate\Support\Facades\Storage::disk('local')->exists($member->file_foto))
                    <img src="{{ route('admin.anggota.dokumen', [$member, 'foto']) }}" alt="{{ $member->nama }}" class="w-full h-full object-cover">
                @else
                    <div class="w-full h-full flex items-center justify-center text-slate-400">
                        <span class="material-symbols-outlined text-[32px]">person</span>
                    </div>
                @endif
            </div>
            <div>
                <div class="flex items-center gap-2 flex-wrap">
                    <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 font-headline">{{ $member->nama }}</h2>
                    @if($member->isVerified())
                        <span class="px-3 py-1 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-bold flex items-center gap-1">
                            <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                            <span>Terverifikasi Resmi</span>
                        </span>
                    @elseif($member->isRejected())
                        <span class="px-3 py-1 rounded-full bg-rose-50 border border-rose-200 text-rose-700 text-xs font-bold flex items-center gap-1">
                            <span class="material-symbols-outlined text-[16px]">cancel</span>
                            <span>Ditolak</span>
                        </span>
                    @else
                        <span class="px-3 py-1 rounded-full bg-amber-50 border border-amber-200 text-amber-700 text-xs font-bold flex items-center gap-1">
                            <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                            <span>Menunggu Verifikasi</span>
                        </span>
                    @endif
                </div>

                <p class="text-xs sm:text-sm text-slate-600 mt-1 font-medium">
                    {{ $member->jenis_jfak }} &bull; {{ $member->tipe_profesi }} (NIP: <span class="font-mono font-semibold">{{ $member->nip }}</span>)
                </p>
                <p class="text-xs text-slate-400 mt-0.5">
                    Mendaftar pada: {{ $member->created_at ? $member->created_at->translatedFormat('d F Y, H:i') : '-' }} WIB
                </p>
            </div>
        </div>

        <!-- Quick Status Pills -->
        <div class="flex flex-wrap items-center gap-3">
            @if($member->isVerified() && $member->nomor_kta)
                <div class="px-4 py-2.5 rounded-xl bg-blue-50 border border-blue-200 text-left">
                    <span class="text-[10px] text-blue-700 font-bold block uppercase tracking-wider">Nomor KTA Resmi:</span>
                    <span class="text-sm font-extrabold text-blue-900 font-mono tracking-wider">{{ $member->nomor_kta }}</span>
                </div>
            @endif

            @if(!$member->isPending())
                <form action="{{ route('admin.anggota.kembalikan', $member) }}" method="POST" onsubmit="return confirm('Kembalikan status pendaftaran ke Menunggu Verifikasi?')">
                    @csrf
                    <button type="submit" class="px-3 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-medium transition border border-slate-200 cursor-pointer">
                        Kembalikan ke Pending
                    </button>
                </form>
            @endif
        </div>
    </div>

    <!-- Main 2-Column Content -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        
        <!-- Left Column: Detailed Information (7 Cols) -->
        <div class="lg:col-span-7 space-y-6">
            
            <!-- Biodata Card -->
            <div class="bg-white border border-slate-200/90 rounded-2xl p-6 shadow-xs space-y-4">
                <h3 class="text-base font-bold text-slate-900 font-headline flex items-center gap-2 border-b border-slate-100 pb-3">
                    <span class="material-symbols-outlined text-blue-600 text-[20px]">badge</span>
                    <span>1. Biodata Pribadi Calon Anggota</span>
                </h3>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                    <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200/80">
                        <span class="text-slate-500 block mb-0.5 font-medium">Nama Lengkap (Tanpa Gelar)</span>
                        <span class="font-bold text-slate-900 text-sm">{{ $member->nama }}</span>
                    </div>

                    <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200/80">
                        <span class="text-slate-500 block mb-0.5 font-medium">Tempat &amp; Tanggal Lahir</span>
                        <span class="font-bold text-slate-800">
                            {{ $member->tempat_lahir }}, {{ $member->tanggal_lahir ? $member->tanggal_lahir->translatedFormat('d F Y') : '-' }}
                        </span>
                    </div>

                    <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200/80">
                        <span class="text-slate-500 block mb-0.5 font-medium">Jenis Kelamin</span>
                        <span class="font-bold text-slate-800">{{ $member->jenis_kelamin }}</span>
                    </div>

                    <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200/80">
                        <span class="text-slate-500 block mb-0.5 font-medium">Agama</span>
                        <span class="font-bold text-slate-800">{{ $member->agama }}</span>
                    </div>

                    <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200/80 sm:col-span-2">
                        <span class="text-slate-500 block mb-0.5 font-medium">Pendidikan Terakhir</span>
                        <span class="font-bold text-slate-800">{{ $member->pendidikan_terakhir }}</span>
                    </div>
                </div>
            </div>

            <!-- Kepegawaian & Organisasi Card -->
            <div class="bg-white border border-slate-200/90 rounded-2xl p-6 shadow-xs space-y-4">
                <h3 class="text-base font-bold text-slate-900 font-headline flex items-center gap-2 border-b border-slate-100 pb-3">
                    <span class="material-symbols-outlined text-indigo-600 text-[20px]">domain</span>
                    <span>2. Data Jabatan JFAK &amp; Unit Kerja</span>
                </h3>

                <div class="space-y-3 text-xs">
                    <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200/80 flex items-start justify-between gap-4">
                        <span class="text-slate-500 shrink-0 font-medium">Tipe Profesi</span>
                        <span class="px-2.5 py-1 rounded bg-blue-50 text-blue-700 font-bold border border-blue-200">
                            {{ $member->tipe_profesi }}
                        </span>
                    </div>

                    <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200/80 flex items-start justify-between gap-4">
                        <span class="text-slate-500 shrink-0 font-medium">Jabatan / Jenjang JFAK</span>
                        <span class="font-bold text-slate-900 text-right">
                            {{ $member->jenis_jfak }}
                            @if($member->jenis_jfak_custom)
                                <span class="block text-[11px] text-slate-500 font-normal">({{ $member->jenis_jfak_custom }})</span>
                            @endif
                        </span>
                    </div>

                    <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200/80 flex items-start justify-between gap-4">
                        <span class="text-slate-500 shrink-0 font-medium">NIP (Nomor Induk Pegawai)</span>
                        <span class="font-bold font-mono text-emerald-700 text-sm">{{ $member->nip }}</span>
                    </div>

                    <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200/80 flex items-start justify-between gap-4">
                        <span class="text-slate-500 shrink-0 font-medium">Pangkat &amp; Golongan</span>
                        <span class="font-bold text-slate-800">{{ $member->pangkat_gol }}</span>
                    </div>

                    <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200/80 space-y-1">
                        <span class="text-slate-500 block font-medium">Nama Organisasi / Instansi Induk</span>
                        <span class="font-bold text-slate-900 text-sm block">{{ $member->nama_organisasi }}</span>
                    </div>

                    <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200/80 space-y-1">
                        <span class="text-slate-500 block font-medium">Unit Organisasi / Eselon / OPD</span>
                        <span class="font-semibold text-slate-800 block">{{ $member->unit_organisasi }}</span>
                    </div>
                </div>
            </div>

            <!-- Kepakaran & Kontak Card -->
            <div class="bg-white border border-slate-200/90 rounded-2xl p-6 shadow-xs space-y-4">
                <h3 class="text-base font-bold text-slate-900 font-headline flex items-center gap-2 border-b border-slate-100 pb-3">
                    <span class="material-symbols-outlined text-emerald-600 text-[20px]">psychology</span>
                    <span>3. Kepakaran Kebijakan &amp; Kontak</span>
                </h3>

                <div class="space-y-4 text-xs">
                    <div>
                        <span class="text-slate-500 block mb-2 font-medium">Bidang Kepakaran Terpilih:</span>
                        <div class="flex flex-wrap gap-1.5">
                            @foreach((array) $member->kepakaran as $k)
                                <span class="px-2.5 py-1 rounded-lg bg-emerald-50 text-emerald-800 border border-emerald-200 font-semibold text-[11px]">
                                    {{ $k }}
                                </span>
                            @endforeach
                            @if($member->kepakaran_custom)
                                <span class="px-2.5 py-1 rounded-lg bg-blue-50 text-blue-800 border border-blue-200 font-semibold text-[11px]">
                                    {{ $member->kepakaran_custom }}
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-2">
                        <div class="p-3 rounded-xl bg-slate-50 border border-slate-200/80 flex items-center justify-between">
                            <span class="text-slate-500 font-medium">WhatsApp:</span>
                            <a href="https://wa.me/{{ preg_replace('/^0/', '62', preg_replace('/[^0-9]/', '', $member->hp)) }}" target="_blank" class="font-bold text-emerald-700 hover:text-emerald-800 hover:underline flex items-center gap-1 font-mono">
                                <span>{{ $member->hp }}</span>
                                <span class="material-symbols-outlined text-[14px]">open_in_new</span>
                            </a>
                        </div>

                        <div class="p-3 rounded-xl bg-slate-50 border border-slate-200/80 flex items-center justify-between">
                            <span class="text-slate-500 font-medium">Email:</span>
                            <a href="mailto:{{ $member->email }}" class="font-bold text-blue-700 hover:text-blue-800 hover:underline truncate max-w-[160px]">
                                {{ $member->email }}
                            </a>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <!-- Right Column: Verification Actions, File Previews & KTA Card (5 Cols) -->
        <div class="lg:col-span-5 space-y-6">
            
            <!-- KTA Digital Interactive Preview Card -->
            @php
                $memberPhotoUrl = ($member->file_foto && \Illuminate\Support\Facades\Storage::disk('local')->exists($member->file_foto))
                    ? route('admin.anggota.dokumen', [$member, 'foto'])
                    : null;
                $memberKtaNumber = $member->nomor_kta ?? '0725XXXXXX';
                $memberValidUntil = ($member->verified_at ?? now())->copy()->addYears(3)->translatedFormat('M Y');
            @endphp
            <div class="bg-white border border-slate-200/90 rounded-2xl p-5 shadow-xs relative overflow-hidden" x-data="{ side: 'depan', previewModal: false }">
                <div class="flex items-center justify-between gap-2 border-b border-slate-100 pb-3 mb-4">
                    <span class="text-[11px] font-bold text-blue-700 uppercase tracking-wider flex items-center gap-1.5">
                        <span class="material-symbols-outlined text-[16px] text-blue-600">credit_card</span>
                        <span>Pratinjau KTA Digital INAKI</span>
                    </span>
                    <div class="flex items-center gap-1.5">
                        <div class="inline-flex rounded-lg bg-slate-100 p-0.5 text-[10px] font-semibold">
                            <button type="button" @click="side = 'depan'" :class="side === 'depan' ? 'bg-white text-[#0B4F6C] shadow-sm' : 'text-slate-600 hover:text-slate-900'" class="px-2 py-0.5 rounded-md transition-all cursor-pointer">
                                Depan
                            </button>
                            <button type="button" @click="side = 'belakang'" :class="side === 'belakang' ? 'bg-white text-[#0B4F6C] shadow-sm' : 'text-slate-600 hover:text-slate-900'" class="px-2 py-0.5 rounded-md transition-all cursor-pointer">
                                Belakang
                            </button>
                        </div>
                        <button type="button" @click="previewModal = true" title="Perbesar KTA Depan & Belakang" aria-label="Perbesar Pratinjau KTA Anggota" class="w-6 h-6 rounded-md bg-slate-50 border border-slate-200 text-slate-600 hover:text-[#0B4F6C] hover:border-[#0B4F6C]/40 flex items-center justify-center transition-colors cursor-pointer">
                            <span class="material-symbols-outlined text-[14px]">zoom_in</span>
                        </button>
                    </div>
                </div>

                <!-- Official INAKI KTA Card Widget -->
                <div x-show="side === 'depan'" @click="previewModal = true" class="cursor-zoom-in">
                    <x-kta-card
                        side="depan"
                        size="sm"
                        :name="$member->nama"
                        :number="$memberKtaNumber"
                        :organization="$member->nama_organisasi"
                        :photo-url="$memberPhotoUrl"
                        :valid-until="$memberValidUntil"
                    />
                </div>
                <div x-show="side === 'belakang'" x-cloak @click="previewModal = true" class="cursor-zoom-in">
                    <x-kta-card side="belakang" size="sm" />
                </div>

                <!-- Lightbox Modal: Pratinjau KTA Anggota Depan & Belakang -->
                <template x-teleport="body">
                    <div x-show="previewModal"
                         x-cloak
                         @keydown.escape.window="previewModal = false"
                         @click.self="previewModal = false"
                         class="fixed inset-0 z-[100] bg-slate-950/80 backdrop-blur-sm flex items-center justify-center p-4 sm:p-6">
                        <div class="relative max-w-5xl w-full bg-white rounded-2xl p-5 sm:p-7 shadow-2xl space-y-4 max-h-[92vh] overflow-y-auto">
                            <div class="flex items-center justify-between border-b border-slate-200 pb-3">
                                <div>
                                    <h4 class="font-headline text-base sm:text-lg font-bold text-slate-900">Pratinjau KTA Resmi: {{ $member->nama }}</h4>
                                    <p class="text-xs text-slate-500">Nomor KTA: {{ $memberKtaNumber }} &bull; Berlaku s.d. {{ $memberValidUntil }}</p>
                                </div>
                                <button type="button" @click="previewModal = false" aria-label="Tutup Pratinjau KTA" class="w-9 h-9 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-700 flex items-center justify-center transition-colors cursor-pointer">
                                    <span class="material-symbols-outlined text-[20px]">close</span>
                                </button>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                <div class="space-y-2">
                                    <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Tampak Depan</span>
                                    <x-kta-card
                                        side="depan"
                                        size="lg"
                                        :name="$member->nama"
                                        :number="$memberKtaNumber"
                                        :organization="$member->nama_organisasi"
                                        :photo-url="$memberPhotoUrl"
                                        :valid-until="$memberValidUntil"
                                    />
                                </div>
                                <div class="space-y-2">
                                    <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Tampak Belakang</span>
                                    <x-kta-card side="belakang" size="lg" />
                                </div>
                            </div>
                        </div>
                    </div>
                </template>

                <p class="text-[11px] text-slate-500 mt-3 text-center">
                    Desain resmi KTA INAKI (tampak depan &amp; belakang). Klik kartu untuk memperbesar.
                </p>
            </div>

            <!-- Uploaded Files Review Card -->
            @php
                $docItems = [
                    'sk' => [
                        'title' => 'SK Jabatan JFAK / Profesi',
                        'file' => $member->file_sk,
                        'isPdf' => $member->file_sk && str_ends_with(strtolower($member->file_sk), '.pdf'),
                        'previewUrl' => $member->file_sk ? route('admin.anggota.dokumen', [$member, 'sk', 'preview' => 1]) : null,
                        'downloadUrl' => $member->file_sk ? route('admin.anggota.dokumen', [$member, 'sk', 'download' => 1]) : null,
                    ],
                    'tf' => [
                        'title' => 'Bukti Transfer Rp 150.000',
                        'file' => $member->file_tf,
                        'isPdf' => $member->file_tf && str_ends_with(strtolower($member->file_tf), '.pdf'),
                        'previewUrl' => $member->file_tf ? route('admin.anggota.dokumen', [$member, 'tf', 'preview' => 1]) : null,
                        'downloadUrl' => $member->file_tf ? route('admin.anggota.dokumen', [$member, 'tf', 'download' => 1]) : null,
                    ],
                    'foto' => [
                        'title' => 'Pas Foto 3×4 Asli',
                        'file' => $member->file_foto,
                        'isPdf' => $member->file_foto && str_ends_with(strtolower($member->file_foto), '.pdf'),
                        'previewUrl' => $member->file_foto ? route('admin.anggota.dokumen', [$member, 'foto', 'preview' => 1]) : null,
                        'downloadUrl' => $member->file_foto ? route('admin.anggota.dokumen', [$member, 'foto', 'download' => 1]) : null,
                    ],
                ];
            @endphp
            <div class="bg-white border border-slate-200/90 rounded-2xl p-6 shadow-xs space-y-4" x-data="{ activeDoc: null }">
                <h3 class="text-base font-bold text-slate-900 font-headline flex items-center gap-2 border-b border-slate-100 pb-3">
                    <span class="material-symbols-outlined text-amber-600 text-[20px]">folder_open</span>
                    <span>4. Berkas Persyaratan Terunggah</span>
                </h3>

                <div class="space-y-3">
                    
                    <!-- File SK -->
                    <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200/80 flex items-center justify-between gap-3">
                        <div class="flex items-center gap-3 min-w-0">
                            <div class="w-9 h-9 rounded-xl bg-blue-50 text-blue-600 border border-blue-200 flex items-center justify-center shrink-0">
                                <span class="material-symbols-outlined text-[20px]">description</span>
                            </div>
                            <div class="min-w-0">
                                <p class="text-xs font-bold text-slate-900">SK Jabatan JFAK / Profesi</p>
                                <p class="text-[11px] text-slate-500 truncate font-mono">{{ basename($member->file_sk) }}</p>
                            </div>
                        </div>
                        @if($docItems['sk']['previewUrl'])
                            <button
                                type="button"
                                @click="activeDoc = {{ \Illuminate\Support\Js::from([
                                    'title' => $docItems['sk']['title'],
                                    'filename' => basename($member->file_sk),
                                    'isPdf' => $docItems['sk']['isPdf'],
                                    'previewUrl' => $docItems['sk']['previewUrl'],
                                    'downloadUrl' => $docItems['sk']['downloadUrl'],
                                ]) }}"
                                class="px-3 py-1.5 rounded-xl bg-white hover:bg-slate-100 text-blue-700 border border-slate-200 text-xs font-semibold shrink-0 transition shadow-sm cursor-pointer"
                            >
                                Periksa SK
                            </button>
                        @endif
                    </div>

                    <!-- File TF -->
                    <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200/80 flex items-center justify-between gap-3">
                        <div class="flex items-center gap-3 min-w-0">
                            <div class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-600 border border-emerald-200 flex items-center justify-center shrink-0">
                                <span class="material-symbols-outlined text-[20px]">receipt_long</span>
                            </div>
                            <div class="min-w-0">
                                <p class="text-xs font-bold text-slate-900">Bukti Transfer Rp 150.000</p>
                                <p class="text-[11px] text-emerald-700 font-semibold font-mono">BNI Rek: 8881146255</p>
                            </div>
                        </div>
                        @if($docItems['tf']['previewUrl'])
                            <button
                                type="button"
                                @click="activeDoc = {{ \Illuminate\Support\Js::from([
                                    'title' => $docItems['tf']['title'],
                                    'filename' => basename($member->file_tf),
                                    'isPdf' => $docItems['tf']['isPdf'],
                                    'previewUrl' => $docItems['tf']['previewUrl'],
                                    'downloadUrl' => $docItems['tf']['downloadUrl'],
                                ]) }}"
                                class="px-3 py-1.5 rounded-xl bg-white hover:bg-slate-100 text-emerald-700 border border-slate-200 text-xs font-semibold shrink-0 transition shadow-sm cursor-pointer"
                            >
                                Cek Transfer
                            </button>
                        @endif
                    </div>

                    <!-- File Foto -->
                    <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200/80 flex items-center justify-between gap-3">
                        <div class="flex items-center gap-3 min-w-0">
                            <div class="w-9 h-9 rounded-xl bg-purple-50 text-purple-600 border border-purple-200 flex items-center justify-center shrink-0">
                                <span class="material-symbols-outlined text-[20px]">account_box</span>
                            </div>
                            <div class="min-w-0">
                                <p class="text-xs font-bold text-slate-900">Pas Foto 3×4 Asli</p>
                                <p class="text-[11px] text-slate-500 truncate font-mono">{{ basename($member->file_foto) }}</p>
                            </div>
                        </div>
                        @if($docItems['foto']['previewUrl'])
                            <button
                                type="button"
                                @click="activeDoc = {{ \Illuminate\Support\Js::from([
                                    'title' => $docItems['foto']['title'],
                                    'filename' => basename($member->file_foto),
                                    'isPdf' => $docItems['foto']['isPdf'],
                                    'previewUrl' => $docItems['foto']['previewUrl'],
                                    'downloadUrl' => $docItems['foto']['downloadUrl'],
                                ]) }}"
                                class="px-3 py-1.5 rounded-xl bg-white hover:bg-slate-100 text-purple-700 border border-slate-200 text-xs font-semibold shrink-0 transition shadow-sm cursor-pointer"
                            >
                                Lihat Foto
                            </button>
                        @endif
                    </div>

                </div>

                <!-- Modal Pratinjau Berkas Persyaratan (+ Tombol Download) -->
                <template x-teleport="body">
                    <div x-show="activeDoc !== null"
                         x-cloak
                         @keydown.escape.window="activeDoc = null"
                         @click.self="activeDoc = null"
                         class="fixed inset-0 z-[100] bg-slate-950/80 backdrop-blur-sm flex items-center justify-center p-4 sm:p-6">
                        <div class="relative max-w-4xl w-full bg-white rounded-2xl p-4 sm:p-6 shadow-2xl flex flex-col gap-4 max-h-[92vh]">
                            <!-- Modal Header -->
                            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-200 pb-3">
                                <div class="min-w-0">
                                    <h4 class="font-headline text-sm sm:text-base font-bold text-slate-900 truncate" x-text="activeDoc?.title"></h4>
                                    <p class="text-[11px] text-slate-500 font-mono truncate" x-text="activeDoc?.filename"></p>
                                </div>
                                <div class="flex items-center gap-2 shrink-0">
                                    <a :href="activeDoc?.downloadUrl"
                                       class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold transition shadow-sm">
                                        <span class="material-symbols-outlined text-[16px]">download</span>
                                        <span>Unduh Berkas</span>
                                    </a>
                                    <a :href="activeDoc?.previewUrl"
                                       target="_blank"
                                       rel="noopener noreferrer"
                                       title="Buka di Tab Baru"
                                       class="inline-flex items-center justify-center w-9 h-9 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 transition">
                                        <span class="material-symbols-outlined text-[18px]">open_in_new</span>
                                    </a>
                                    <button type="button"
                                            @click="activeDoc = null"
                                            aria-label="Tutup Pratinjau Berkas"
                                            class="inline-flex items-center justify-center w-9 h-9 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 transition cursor-pointer">
                                        <span class="material-symbols-outlined text-[20px]">close</span>
                                    </button>
                                </div>
                            </div>

                            <!-- Modal Preview Body -->
                            <div class="flex-1 overflow-auto rounded-xl bg-slate-100 border border-slate-200 flex items-center justify-center min-h-[300px]">
                                <template x-if="activeDoc && activeDoc.isPdf">
                                    <iframe :src="activeDoc.previewUrl"
                                            class="w-full h-[72vh] rounded-xl bg-white"
                                            title="Pratinjau Dokumen PDF"></iframe>
                                </template>
                                <template x-if="activeDoc && !activeDoc.isPdf">
                                    <img :src="activeDoc.previewUrl"
                                         :alt="activeDoc.title"
                                         class="max-w-full max-h-[72vh] object-contain p-3 rounded-xl">
                                </template>
                            </div>
                        </div>
                    </div>
                </template>
            </div>

            <!-- Action Panel: Verifikasi / Tolak Permohonan -->
            <div class="bg-white border border-slate-200/90 rounded-2xl p-6 shadow-xs space-y-6">
                <h3 class="text-base font-bold text-slate-900 font-headline flex items-center gap-2 border-b border-slate-100 pb-3">
                    <span class="material-symbols-outlined text-blue-600 text-[20px]">gavel</span>
                    <span>5. Keputusan Verifikasi Administrator</span>
                </h3>

                <!-- FORM SETUJUI / VERIFIKASI -->
                <form action="{{ route('admin.anggota.verifikasi', $member) }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">
                            Nomor KTA Digital Resmi (Otomatis / Custom)
                        </label>
                        <input 
                            type="text" 
                            name="custom_kta" 
                            value="{{ $member->nomor_kta ?? \App\Models\Member::generateKtaNumber() }}"
                            class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-xs text-slate-900 font-mono font-bold focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:bg-white transition"
                        >
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">
                            Catatan Persetujuan (Opsional)
                        </label>
                        <textarea 
                            name="catatan_verifikasi" 
                            rows="2" 
                            placeholder="Contoh: Berkas persyaratan valid dan KTA Digital aktif."
                            class="w-full px-3.5 py-2 bg-slate-50 border border-slate-300 rounded-xl text-xs text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:bg-white transition"
                        >{{ $member->catatan_verifikasi ?? 'Berkas persyaratan lengkap, transfer tervalidasi, dan KTA Digital resmi diterbitkan.' }}</textarea>
                    </div>

                    <button 
                        type="submit" 
                        class="w-full py-3 px-4 rounded-xl bg-emerald-600 hover:bg-emerald-700 active:bg-emerald-800 text-white font-bold text-xs sm:text-sm shadow-sm transition flex items-center justify-center gap-2 cursor-pointer"
                    >
                        <span class="material-symbols-outlined text-[18px]">verified</span>
                        <span>{{ $member->isVerified() ? 'Perbarui Data Verifikasi & KTA' : 'Setujui & Terbitkan KTA Digital' }}</span>
                    </button>
                </form>

                <!-- FORM TOLAK DENGAN ALASAN -->
                @if(!$member->isRejected())
                    <div class="pt-4 border-t border-slate-100">
                        <form action="{{ route('admin.anggota.tolak', $member) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menolak permohonan keanggotaan ini?')">
                            @csrf
                            <div class="mb-3">
                                <label class="block text-xs font-bold text-rose-700 mb-1">
                                    Alasan Penolakan Permohonan:
                                </label>
                                <textarea 
                                    name="alasan_penolakan" 
                                    required 
                                    rows="2" 
                                    placeholder="Contoh: Bukti transfer kurang jelas / Jenjang SK tidak sesuai."
                                    class="w-full px-3.5 py-2 bg-rose-50/50 border border-rose-300 rounded-xl text-xs text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-rose-500 focus:bg-white transition"
                                ></textarea>
                            </div>

                            <button 
                                type="submit" 
                                class="w-full py-2.5 px-4 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-300 font-bold text-xs transition flex items-center justify-center gap-1.5 cursor-pointer"
                            >
                                <span class="material-symbols-outlined text-[16px]">cancel</span>
                                <span>Tolak Permohonan Keanggotaan</span>
                            </button>
                        </form>
                    </div>
                @endif

            </div>

        </div>

    </div>

@endsection
