@if($news->isNotEmpty())
<section class="mx-auto w-full max-w-7xl px-4 sm:px-8 pt-6 pb-10">
    <div class="mb-5 flex flex-wrap items-end justify-between gap-3">
        <h2 class="font-headline text-3xl font-extrabold tracking-tight text-on-surface">Warta Terkini</h2>
        <a href="{{ route('berita.index') }}" class="text-sm font-semibold text-primary hover:underline">Semua berita →</a>
    </div>
    @php($featured = $news->first())
    <article class="grid overflow-hidden rounded-3xl bg-white shadow-sm {{ $featured->file_path ? 'lg:grid-cols-2' : '' }}">
        @if($featured->file_path)
            <img src="{{ route('berita.cover', $featured->slug) }}" alt="" class="max-h-[460px] w-full object-cover">
        @endif
        <div class="flex flex-col items-start justify-center gap-4 p-6 lg:p-10">
            <time datetime="{{ $featured->published_at->toDateString() }}" class="text-sm text-slate-600">{{ $featured->published_at->locale('id')->translatedFormat('j F Y') }}</time>
            <h3 class="font-headline text-2xl font-bold text-on-surface">{{ $featured->title }}</h3>
            <p class="leading-relaxed text-on-surface-variant">{{ $featured->summary ?: \Illuminate\Support\Str::limit($featured->body, 220) }}</p>
            <a class="rounded-xl bg-primary px-5 py-2.5 text-sm font-semibold text-on-primary" href="{{ route('berita.show', $featured->slug) }}">Baca selengkapnya</a>
        </div>
    </article>
    @if($news->count() > 1)
        <div class="mt-4 grid gap-4 md:grid-cols-3">
            @foreach($news->skip(1) as $article)
                @include('berita.card')
            @endforeach
        </div>
    @endif
</section>
@endif
