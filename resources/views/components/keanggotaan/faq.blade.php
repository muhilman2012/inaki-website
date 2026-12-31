<section class="w-full px-4 sm:px-6 lg:px-12 py-10" x-data="{ activeIndex: null }">
    <div class="max-w-7xl mx-auto">
        <!-- Section Header -->
        <div class="text-center max-w-3xl mx-auto mb-8">
            <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#EFF6FF] text-[#2563EB] border border-[#DBEAFE] text-xs font-semibold mb-2.5">
                <span class="material-symbols-outlined text-[14px]">help</span>
                <span>Panduan Pertanyaan Umum</span>
            </div>
            <h2 class="text-2xl sm:text-3xl font-extrabold font-display text-[#0F172A] tracking-tight">Frequently Asked Questions (FAQ)</h2>
            <p class="text-sm sm:text-base text-[#64748B] mt-2">Pertanyaan yang sering diajukan seputar keanggotaan, iuran, dan legalitas INAKI.</p>
        </div>

        <!-- FAQ Items -->
        <div class="max-w-4xl mx-auto flex flex-col gap-3">

            @foreach($faqs as $index => $faq)
                <div class="rounded-2xl bg-white border border-[#E2E8F0] shadow-sm overflow-hidden transition-all">
                    <button @click="activeIndex = (activeIndex === {{ $index }} ? null : {{ $index }})" 
                            type="button" 
                            class="w-full p-5 text-left flex items-center justify-between gap-4 transition-colors hover:bg-[#F8FAFC]">
                        <span class="text-sm sm:text-base font-semibold text-[#0F172A]">{{ $faq->title }}</span>
                        <span class="material-symbols-outlined text-[#94A3B8] text-[22px] transition-transform duration-300" 
                              :class="activeIndex === {{ $index }} ? 'rotate-180 text-[#2563EB]' : ''">
                            keyboard_arrow_down
                        </span>
                    </button>
                    <div x-show="activeIndex === {{ $index }}" 
                         x-cloak 
                         x-collapse 
                         class="px-5 pb-5 pt-1 text-[#475569] text-xs sm:text-sm leading-relaxed border-t border-[#F1F5F9]">
                        <p>{{ $faq->body }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
