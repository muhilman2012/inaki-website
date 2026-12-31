@extends('layouts.admin')

@section('title', $item->exists ? 'Edit konten' : 'Tambah konten')
@section('page-title', \App\Models\Content::TYPES[$type])

@section('content')
<div class="max-w-3xl space-y-5">
    <a class="text-sm font-semibold text-blue-700" href="{{ route('admin.content.index', $type) }}">← Kembali ke daftar</a>
    <h1 class="text-2xl font-bold text-slate-900">{{ $item->exists ? 'Edit konten' : 'Tambah konten' }}</h1>
    @if($errors->any())
        <ul class="list-disc space-y-1 rounded-xl bg-red-50 p-4 pl-8 text-sm text-red-800" role="alert">
            @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
        </ul>
    @endif
    <form method="POST" enctype="multipart/form-data" action="{{ $item->exists ? route('admin.content.update', [$type, $item->id]) : route('admin.content.store', $type) }}" class="space-y-5 rounded-2xl border border-slate-200 bg-white p-5 sm:p-7">
        @csrf
        @if($item->exists) @method('PUT') @endif
        <label class="grid gap-1 text-sm font-medium">{{ $type === 'faq' ? 'Pertanyaan' : 'Judul' }}
            <input required name="title" maxlength="200" value="{{ old('title', $item->title) }}" class="rounded-lg border border-slate-300 px-3 py-2">
        </label>
        @if($type === 'berita')
            <label class="grid gap-1 text-sm font-medium">Ringkasan
                <textarea name="summary" maxlength="500" rows="3" class="rounded-lg border border-slate-300 px-3 py-2">{{ old('summary', $item->summary) }}</textarea>
            </label>
        @endif
        @if($type === 'publikasi')
            <label class="grid gap-1 text-sm font-medium">Kategori
                <select name="category" required class="rounded-lg border border-slate-300 px-3 py-2">
                    <option value="">Pilih kategori</option>
                    @foreach(\App\Models\Content::CATEGORIES as $key => $label)
                        <option value="{{ $key }}" @selected(old('category', $item->category) === $key)>{{ $label }}</option>
                    @endforeach
                </select>
            </label>
        @endif
        <label class="grid gap-1 text-sm font-medium">{{ match ($type) { 'faq' => 'Jawaban', 'publikasi' => 'Deskripsi', default => 'Isi' } }}
            <textarea name="body" @required($type !== 'publikasi') maxlength="50000" rows="8" class="rounded-lg border border-slate-300 px-3 py-2">{{ old('body', $item->body) }}</textarea>
        </label>
        @if(in_array($type, ['publikasi', 'berita'], true))
            <label class="grid gap-1 text-sm font-medium">{{ $type === 'publikasi' ? 'Dokumen PDF (maks. 20 MB)' : 'Foto sampul JPG, PNG, atau WebP (maks. 4 MB)' }}
                <input name="attachment" type="file" @required($type === 'publikasi' && !$item->file_path) accept="{{ $type === 'publikasi' ? '.pdf' : '.jpg,.jpeg,.png,.webp' }}">
            </label>
            @if($item->file_path)
                <a href="{{ route('admin.content.file', [$type, $item->id]) }}" class="text-sm font-semibold text-blue-700">Unduh berkas saat ini</a>
            @endif
        @endif
        <div class="grid gap-4 sm:grid-cols-2">
            <label class="grid gap-1 text-sm font-medium">Urutan tampil
                <input required name="position" type="number" min="0" max="9999" value="{{ old('position', $item->position ?? 0) }}" class="rounded-lg border border-slate-300 px-3 py-2">
                <span class="text-xs font-normal text-slate-600">Angka lebih kecil tampil lebih awal.</span>
            </label>
            <label class="grid gap-1 text-sm font-medium">Status
                <select name="status" class="rounded-lg border border-slate-300 px-3 py-2">
                    <option value="draft">Draf</option>
                    <option value="published" @selected(old('status', $item->published_at ? 'published' : 'draft') === 'published')>Terbit</option>
                </select>
            </label>
        </div>
        <button class="rounded-xl bg-blue-700 px-4 py-2.5 text-sm font-semibold text-white">Simpan konten</button>
    </form>
    @if($item->exists)
        <form method="POST" action="{{ route('admin.content.destroy', [$type, $item->id]) }}" onsubmit="return confirm('Hapus konten ini secara permanen?')">
            @csrf
            @method('DELETE')
            <button class="rounded-xl border border-red-200 bg-red-50 px-4 py-2.5 text-sm font-semibold text-red-800">Hapus konten</button>
        </form>
    @endif
</div>
@endsection
