<article class="overflow-hidden rounded-2xl border border-slate-200 bg-white">
    @if($article->file_path)
        <img loading="lazy" decoding="async" src="{{ route('berita.cover', $article->slug) }}" alt="" class="aspect-video w-full object-cover">
    @endif
    <div class="space-y-2 p-5">
        <time datetime="{{ $article->published_at->toDateString() }}" class="text-sm text-slate-600">{{ $article->published_at->locale('id')->translatedFormat('j F Y') }}</time>
        <h3 class="font-headline text-lg font-bold text-primary"><a class="hover:underline" href="{{ route('berita.show', $article->slug) }}">{{ $article->title }}</a></h3>
        <p class="text-sm text-slate-700">{{ $article->summary ?: \Illuminate\Support\Str::limit($article->body, 160) }}</p>
    </div>
</article>
