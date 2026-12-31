@if($publications->isNotEmpty())
<section class="mx-auto w-full max-w-7xl px-4 py-10 sm:px-8">
    <div class="mb-5 flex flex-wrap items-end justify-between gap-3">
        <h2 class="font-headline text-3xl font-extrabold text-on-surface">Rekomendasi Kebijakan Berbasis Bukti Nasional</h2>
        <a href="{{ route('publikasi') }}" class="text-sm font-semibold text-primary hover:underline">Semua publikasi →</a>
    </div>
    <div class="grid gap-4 md:grid-cols-3">
        @foreach($publications as $publication)
            @include('components.publikasi.card')
        @endforeach
    </div>
</section>
@endif
