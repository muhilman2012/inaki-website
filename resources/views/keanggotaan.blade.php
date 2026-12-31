@extends('layouts.app', ['title' => 'Layanan Keanggotaan & KTA Digital - INAKI'])

@section('content')
    <div class="flex flex-col w-full">
        {{-- Unified Breadcrumb --}}
        <x-breadcrumb 
            :items="[['label' => 'Keanggotaan']]" 
        />

        {{-- Hero Header --}}
        @include('components.keanggotaan.hero')

        {{-- Action Cards: Pendaftaran & Perpanjangan --}}
        @include('components.keanggotaan.action-cards')

        {{-- Monitoring Status & Nomor KTA --}}
        @include('components.keanggotaan.monitoring')

        {{-- Standardisasi Administrasi & Alur Verifikasi --}}
        @include('components.keanggotaan.administrasi')

        @if($information->isNotEmpty())
            <section class="mx-auto w-full max-w-7xl space-y-4 px-4 py-8 sm:px-6 lg:px-8">
                <h2 class="font-headline text-2xl font-bold text-primary">Informasi Keanggotaan</h2>
                @foreach($information as $item)
                    <article class="space-y-2 rounded-xl border border-slate-200 bg-white p-5">
                        <h3 class="text-lg font-semibold">{{ $item->title }}</h3>
                        <p class="whitespace-pre-wrap break-words text-sm leading-relaxed text-slate-700">{{ $item->body }}</p>
                    </article>
                @endforeach
            </section>
        @endif

        @if($faqs->isNotEmpty())
            @include('components.keanggotaan.faq')
        @endif

        {{-- Helpdesk Terpadu Anggota --}}
        @include('components.keanggotaan.helpdesk')
    </div>
@endsection
