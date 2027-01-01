@extends('layouts.app', ['title' => $article->title.' - INAKI'])

@section('content')
<article class="mx-auto w-full max-w-4xl space-y-5 px-4 py-10 sm:px-8">
    <a href="{{ route('berita.index') }}" class="text-sm font-semibold text-primary hover:underline">← Semua berita</a>
    <h1 class="font-headline text-3xl font-extrabold text-primary sm:text-4xl">{{ $article->title }}</h1>
    <time datetime="{{ $article->published_at->toDateString() }}" class="block text-sm text-slate-600">{{ $article->published_at->locale('id')->translatedFormat('j F Y') }}</time>
    @if($article->file_path)
        <img loading="lazy" decoding="async" src="{{ route('berita.cover', $article->slug) }}" alt="" class="max-h-[500px] w-full rounded-2xl object-cover">
    @endif
    <div class="whitespace-pre-wrap break-words leading-relaxed text-slate-800">{{ $article->body }}</div>
</article>
@endsection
