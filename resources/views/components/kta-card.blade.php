@props([
    'name' => 'HARRY KOTTER',
    'number' => '0725000001',
    'organization' => 'KEMENTERIAN CONTOH REPUBLIK INDONESIA',
    'photoUrl' => null,
    'validUntil' => 'Jul 2028',
    'side' => 'depan',
    'size' => 'sm',
])

@php
    $isLg = $size === 'lg';
@endphp

@if($side === 'depan')
    <div {{ $attributes->merge(['class' => ($isLg ? 'rounded-xl shadow-md' : 'rounded-md shadow-sm') . ' w-full bg-gradient-to-br from-[#F3F4F6] via-[#FAFAFA] to-[#E5E7EB] border border-slate-300 overflow-hidden relative flex flex-col justify-between aspect-[1.586/1] select-none']) }}>
        <!-- Soft Diagonal Satin Waves + Centered Translucent Logo Watermark -->
        <div class="absolute inset-0 pointer-events-none overflow-hidden">
            <div class="absolute -left-10 top-1/2 w-[130%] h-10 bg-white/60 -rotate-6 blur-xs"></div>
            <div class="absolute -left-10 top-[68%] w-[130%] h-8 bg-slate-300/25 rotate-3 blur-xs"></div>
            <img src="{{ asset('images/lambang-filosofi.png') }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                 class="absolute left-[54%] top-[58%] -translate-x-1/2 -translate-y-1/2 {{ $isLg ? 'w-48 h-48' : 'w-36 h-36' }} object-contain opacity-[0.18]">
        </div>

        <!-- Top Header: Stacked Logo Left + Lime-Green Rounded-BL Banner Right -->
        <div class="flex items-start justify-between relative z-10">
            <div class="{{ $isLg ? 'pl-3.5 pr-2 pt-2.5 pb-1' : 'pl-2.5 pr-1.5 pt-2 pb-1' }} flex items-center justify-center shrink-0">
                <img src="{{ asset('images/inaki-icon-text.png') }}" alt="Logo INAKI" loading="lazy" decoding="async" class="{{ $isLg ? 'h-12 sm:h-14' : 'h-10' }} w-auto object-contain">
            </div>
            <div class="flex-1 {{ $isLg ? 'ml-2 rounded-bl-[22px] px-3 py-2.5' : 'ml-1 rounded-bl-[16px] px-2 py-2' }} bg-[#97BC37] flex flex-col items-center justify-center text-center leading-[1.2]">
                <p class="{{ $isLg ? 'text-[11px] sm:text-xs' : 'text-[8.5px]' }} font-extrabold text-[#0B4F6C] tracking-wide uppercase">KARTU TANDA ANGGOTA</p>
                <p class="{{ $isLg ? 'text-[9px] sm:text-[10.5px]' : 'text-[6.8px]' }} font-extrabold text-[#0A6B9B] uppercase mt-0.5">IKATAN NASIONAL ANALIS KEBIJAKAN</p>
                <p class="{{ $isLg ? 'text-[9px] sm:text-[10.5px] tracking-[0.2em]' : 'text-[7px] tracking-[0.16em]' }} font-extrabold text-[#0A6B9B]">( I N A K I )</p>
            </div>
        </div>

        <!-- Middle Content: Member Info + Portrait Frame -->
        <div class="{{ $isLg ? 'px-4 py-2 gap-3' : 'px-3 py-1 gap-2' }} flex items-center justify-between relative z-10 flex-1">
            <div class="flex-1 text-center flex flex-col items-center justify-center min-w-0 pr-1">
                <p class="{{ $isLg ? 'text-xs sm:text-sm' : 'text-[10px]' }} font-extrabold text-[#0B4F6C] uppercase tracking-tight leading-tight line-clamp-2">{{ $name }}</p>
                <p class="{{ $isLg ? 'text-[11px] sm:text-xs mt-1' : 'text-[8px] mt-0.5' }} font-bold text-[#0B4F6C] tracking-wide">{{ $number }}</p>
                <p class="{{ $isLg ? 'text-[9px] sm:text-[10px] mt-0.5' : 'text-[6.6px] mt-0.5' }} font-bold text-[#0B4F6C] uppercase leading-tight line-clamp-2">{{ $organization }}</p>
            </div>
            <div class="flex flex-col items-center shrink-0">
                <div class="{{ $isLg ? 'w-[74px] h-[94px] sm:w-[86px] sm:h-[108px]' : 'w-[54px] h-[68px]' }} bg-white border border-slate-200 shadow-sm overflow-hidden flex items-center justify-center relative">
                    @if($photoUrl)
                        <img src="{{ $photoUrl }}" alt="Pas Foto {{ $name }}" loading="lazy" decoding="async" class="w-full h-full object-cover object-top">
                    @else
                        <svg class="{{ $isLg ? 'w-14 h-16' : 'w-10 h-12' }} text-slate-400 mt-auto" viewBox="0 0 64 64" fill="currentColor" aria-hidden="true">
                            <circle cx="32" cy="22" r="12" />
                            <path d="M12 58c0-11.046 8.954-20 20-20s20 8.954 20 20v6H12v-6z" />
                        </svg>
                    @endif
                </div>
                <span class="{{ $isLg ? 'text-[8.5px] sm:text-[9.5px]' : 'text-[6.2px]' }} font-bold text-[#0B4F6C] mt-1 whitespace-nowrap">Berlaku s.d. {{ $validUntil }}</span>
            </div>
        </div>

        <!-- Bottom Stepped Dual-Tone Green Bars -->
        <div class="relative {{ $isLg ? 'h-4 sm:h-5' : 'h-3.5' }} w-full z-10 overflow-hidden">
            <div class="absolute left-0 bottom-0 w-[41%] {{ $isLg ? 'h-4 sm:h-5 rounded-tr-[14px]' : 'h-3.5 rounded-tr-[10px]' }} bg-[#97BC37]"></div>
            <div class="absolute left-[16%] right-0 bottom-0 {{ $isLg ? 'h-2.5 sm:h-3 rounded-tl-[12px]' : 'h-2 rounded-tl-[8px]' }} bg-[#61A645]"></div>
        </div>
    </div>
@else
    <div {{ $attributes->merge(['class' => ($isLg ? 'rounded-xl shadow-md' : 'rounded-md shadow-sm') . ' w-full bg-gradient-to-br from-[#F3F4F6] via-[#FAFAFA] to-[#E5E7EB] border border-slate-300 overflow-hidden relative flex flex-col justify-between aspect-[1.586/1] select-none']) }}>
        <!-- Soft Diagonal Satin Waves + Centered Translucent Logo Watermark -->
        <div class="absolute inset-0 pointer-events-none overflow-hidden">
            <div class="absolute -left-10 top-1/2 w-[130%] h-10 bg-white/60 -rotate-6 blur-xs"></div>
            <img src="{{ asset('images/lambang-filosofi.png') }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                 class="absolute left-[38%] top-[46%] -translate-x-1/2 -translate-y-1/2 {{ $isLg ? 'w-48 h-48' : 'w-36 h-36' }} object-contain opacity-[0.18]">
        </div>

        <!-- Header: SPIRIT INAKI + Stacked Logo Right -->
        <div class="{{ $isLg ? 'px-4 pt-2.5' : 'px-3 pt-2' }} flex items-start justify-between relative z-10">
            <div class="flex-1 text-center {{ $isLg ? 'pt-1 pl-6' : 'pt-1 pl-4' }}">
                <p class="{{ $isLg ? 'text-sm sm:text-base tracking-[0.16em]' : 'text-[12px] tracking-[0.14em]' }} font-extrabold text-[#97BC37]" style="-webkit-text-stroke: {{ $isLg ? '0.65px' : '0.55px' }} #0B4F6C;">
                    SPIRIT &nbsp;INAKI
                </p>
            </div>
            <img src="{{ asset('images/inaki-icon-text.png') }}" alt="Logo INAKI" loading="lazy" decoding="async" class="{{ $isLg ? 'h-10 sm:h-11' : 'h-8' }} w-auto object-contain shrink-0">
        </div>

        <!-- 4 Numbered Spirit Points -->
        <ol class="{{ $isLg ? 'px-4 pl-7 text-[8.5px] sm:text-[9.5px] leading-[1.35]' : 'px-3 pl-5 text-[6.3px] leading-[1.32]' }} text-[#0B4F6C] font-semibold space-y-0.5 relative z-10 list-decimal">
            <li>Setia kepada Pancasila, UUD 1945, dan NKRI</li>
            <li>Menjunjung tinggi integritas, objektivitas, transparansi, dan akuntabilitas dalam menjalankan tugas profesi.</li>
            <li>Mampu menjaga keutuhan INAKI dan menghindari konflik kepentingan pribadi dan golongan.</li>
            <li>Senantiasa meningkatkan kompetensi dan profesionalitas untuk mendorong penyusunan kebijakan publik dan tugas pelayanan kepada masyarakat.</li>
        </ol>

        <!-- Bottom Sekretariat Rounded-TL Lime Box + Medium Green Social Strip -->
        <div class="relative z-10 {{ $isLg ? 'mt-1' : 'mt-0.5' }}">
            <div class="flex justify-end">
                <div class="bg-[#97BC37] text-[#0B4F6C] {{ $isLg ? 'px-3 py-1 rounded-tl-[14px] text-[7.5px] sm:text-[8.5px]' : 'px-2.5 py-1 rounded-tl-[12px] text-[5.8px]' }} leading-[1.28] text-right font-semibold">
                    <p class="font-extrabold">SEKRETARIAT INAKI:</p>
                    <p>Lembaga Administrasi Negara</p>
                    <p>Jl Administrasi II Pejompongan, Jakarta Pusat 10260</p>
                </div>
            </div>
            <div class="bg-[#61A645] {{ $isLg ? 'rounded-tr-[12px] px-3 py-1.5 gap-1.5 text-[7.5px] sm:text-[8.5px]' : 'rounded-tr-[10px] px-2 py-1 gap-1 text-[5.8px]' }} flex items-center justify-between font-bold text-[#083B52]">
                <span class="inline-flex items-center gap-1">
                    <span class="{{ $isLg ? 'w-3.5 h-3.5 text-[6.5px]' : 'w-2.5 h-2.5 text-[5px]' }} rounded-full bg-gradient-to-tr from-amber-400 via-pink-500 to-purple-600 inline-flex items-center justify-center text-white shrink-0">IG</span>
                    <span>@humas.inaki</span>
                </span>
                <span class="inline-flex items-center gap-1 truncate">
                    <span class="{{ $isLg ? 'w-3.5 h-3.5 text-[6.5px]' : 'w-2.5 h-2.5 text-[5px]' }} rounded-full bg-red-600 inline-flex items-center justify-center text-white shrink-0">▶</span>
                    <span class="truncate">IkatanNasionalAnalisKebijakan</span>
                </span>
                <span class="inline-flex items-center gap-1">
                    <span class="{{ $isLg ? 'w-3.5 h-3.5 text-[6.5px]' : 'w-2.5 h-2.5 text-[5px]' }} rounded-full bg-red-600 inline-flex items-center justify-center text-white shrink-0">✉</span>
                    <span>info@inaki.or.id</span>
                </span>
            </div>
        </div>
    </div>
@endif
