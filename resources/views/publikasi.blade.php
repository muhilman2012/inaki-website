@extends('layouts.app', ['title' => 'Publikasi & Pengembangan Kompetensi - INAKI'])

@section('content')
<div class="w-full" x-data="{ category: 'semua' }">
    <x-breadcrumb :items="[['label' => 'Publikasi & Pengembangan Kompetensi']]" />
    <div class="mx-auto max-w-7xl space-y-6 px-4 py-8 sm:px-6 lg:px-8">
        <h1 class="font-headline text-3xl font-extrabold text-primary">Publikasi & Pengembangan Kompetensi</h1>
        <nav aria-label="Kategori publikasi" class="flex flex-wrap gap-2 text-sm font-semibold">
            <a href="{{ route('publikasi') }}" class="rounded-full px-4 py-2 {{ !$category ? 'bg-primary text-white' : 'bg-white text-primary' }}">Semua publikasi</a>
            @foreach(\App\Models\Content::CATEGORIES as $key => $label)
                <a href="{{ route('publikasi', ['category' => $key]) }}" class="rounded-full px-4 py-2 {{ $key === $category ? 'bg-primary text-white' : 'bg-white text-primary' }}">{{ $label }}</a>
            @endforeach
        </nav>
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @forelse($publications as $publication)
                @include('components.publikasi.card')
            @empty
                <p class="text-slate-600">Belum ada publikasi dalam kategori ini.</p>
            @endforelse
        </div>
        {{ $publications->links() }}
        @include('components.publikasi.repository-banner')
        @include('components.publikasi.direktori-regulasi')
    </div>
</div>
@endsection
