<article class="flex flex-col items-start gap-3 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
    <span class="text-xs font-semibold text-primary">{{ \App\Models\Content::CATEGORIES[$publication->category] }}</span>
    <h3 class="font-headline text-lg font-bold text-on-surface">{{ $publication->title }}</h3>
    @if($publication->body)
        <p class="whitespace-pre-line break-words text-sm leading-relaxed text-on-surface-variant">{{ \Illuminate\Support\Str::limit($publication->body, 400) }}</p>
    @endif
    <div class="mt-auto flex flex-wrap gap-4 pt-2 text-sm font-semibold text-primary">
        <a class="hover:underline" href="{{ route('publikasi.baca', $publication->slug) }}">Baca PDF</a>
        <a class="hover:underline" href="{{ route('publikasi.unduh', $publication->slug) }}">Unduh PDF</a>
    </div>
</article>
