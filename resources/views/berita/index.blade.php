@extends('layouts.app', ['title' => 'Berita INAKI'])

@section('content')
<section class="mx-auto w-full max-w-7xl space-y-6 px-4 py-10 sm:px-8">
    <h1 class="font-headline text-3xl font-extrabold text-primary">Berita INAKI</h1>
    <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
        @forelse($news as $article)
            @include('berita.card')
        @empty
            <p class="text-slate-600">Belum ada berita terbit.</p>
        @endforelse
    </div>
    {{ $news->links() }}
</section>
@endsection
