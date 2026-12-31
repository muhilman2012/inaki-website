@extends('layouts.admin')

@section('title', \App\Models\Content::TYPES[$type])
@section('page-title', \App\Models\Content::TYPES[$type])

@section('content')
<section class="space-y-5">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">{{ \App\Models\Content::TYPES[$type] }}</h1>
            <p class="mt-1 text-sm text-slate-600">{{ $items->total() }} konten ditemukan</p>
        </div>
        <a class="rounded-xl bg-blue-700 px-4 py-2.5 text-sm font-semibold text-white" href="{{ route('admin.content.create', $type) }}">Tambah konten</a>
    </div>
    @if($errors->any())
        <p class="text-sm text-red-700" role="alert">{{ $errors->first() }}</p>
    @endif
    <form method="GET" class="flex flex-wrap items-end gap-3">
        <label class="grid gap-1 text-sm font-medium">Judul
            <input name="q" maxlength="150" value="{{ $filters['q'] ?? '' }}" class="rounded-lg border border-slate-300 px-3 py-2" placeholder="Cari judul">
        </label>
        <label class="grid gap-1 text-sm font-medium">Status
            <select name="status" class="rounded-lg border border-slate-300 bg-white px-3 py-2">
                <option value="">Semua</option>
                <option value="draft" @selected(($filters['status'] ?? null) === 'draft')>Draf</option>
                <option value="published" @selected(($filters['status'] ?? null) === 'published')>Terbit</option>
            </select>
        </label>
        <button class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-semibold">Filter</button>
    </form>
    <div class="overflow-x-auto rounded-xl border border-slate-200 bg-white">
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-50 text-slate-700">
                <tr><th scope="col" class="p-4">Judul</th><th scope="col" class="p-4">Urutan</th><th scope="col" class="p-4">Status</th><th scope="col" class="p-4">Tindakan</th></tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($items as $item)
                    <tr>
                        <td class="p-4 font-medium">{{ $item->title }}</td>
                        <td class="p-4">{{ $item->position }}</td>
                        <td class="p-4">{{ $item->published_at ? 'Terbit' : 'Draf' }}</td>
                        <td class="p-4"><a class="font-semibold text-blue-700 hover:underline" href="{{ route('admin.content.edit', [$type, $item->id]) }}">Edit</a></td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="p-6 text-slate-600">Belum ada konten yang cocok.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $items->links() }}
</section>
@endsection
