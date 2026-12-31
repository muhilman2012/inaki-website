<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Content;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Throwable;

class ContentController extends Controller
{
    public function index(Request $request, string $type): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:150'],
            'status' => ['nullable', Rule::in(['draft', 'published'])],
        ]);

        $items = Content::where('type', $type)
            ->when($filters['q'] ?? null, fn ($query, $q) => $query->where('title', 'like', "%{$q}%"))
            ->when(($filters['status'] ?? null) === 'draft', fn ($query) => $query->whereNull('published_at'))
            ->when(($filters['status'] ?? null) === 'published', fn ($query) => $query->published())
            ->inDisplayOrder()->paginate(15)->withQueryString();

        return view('admin.content.index', compact('items', 'type', 'filters'));
    }

    public function create(string $type): View
    {
        return view('admin.content.form', ['type' => $type, 'item' => new Content]);
    }

    public function store(Request $request, string $type): RedirectResponse
    {
        return $this->save($request, $type, new Content);
    }

    public function edit(string $type, int $id): View
    {
        $item = Content::where('type', $type)->findOrFail($id);

        return view('admin.content.form', compact('type', 'item'));
    }

    public function update(Request $request, string $type, int $id): RedirectResponse
    {
        return $this->save($request, $type, Content::where('type', $type)->findOrFail($id));
    }

    public function destroy(string $type, int $id): RedirectResponse
    {
        $path = DB::transaction(function () use ($type, $id) {
            $item = Content::where('type', $type)->lockForUpdate()->findOrFail($id);
            $item->delete();

            return $item->file_path;
        });
        $this->deleteUpload($path);

        return redirect()->route('admin.content.index', $type)->with('success', 'Konten dihapus.');
    }

    public function file(string $type, int $id): BinaryFileResponse
    {
        $item = Content::where('type', $type)->findOrFail($id);
        $path = $item->fileOnDisk();
        abort_unless($path, 404);

        return response()->download($path, basename($path), [
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, no-store',
        ]);
    }

    private function save(Request $request, string $type, Content $item): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'summary' => ['nullable', 'string', 'max:500'],
            'body' => [Rule::requiredIf($type !== 'publikasi'), 'nullable', 'string', 'max:50000'],
            'position' => ['required', 'integer', 'min:0', 'max:9999'],
            'status' => ['required', Rule::in(['draft', 'published'])],
            'attachment' => match ($type) {
                'publikasi' => [Rule::requiredIf(! $item->file_path), 'file', 'mimes:pdf', 'max:20480'],
                'berita' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096', 'dimensions:max_width=6000,max_height=6000'],
                default => ['prohibited'],
            },
        ]);
        $category = $type === 'publikasi'
            ? $request->validate(['category' => ['required', Rule::in(array_keys(Content::CATEGORIES))]])['category']
            : null;

        $data['category'] = $category;
        $data['summary'] = $data['summary'] ?? null;
        $data['body'] = $data['body'] ?? null;
        $status = $data['status'];
        unset($data['status'], $data['attachment']);

        $upload = $request->file('attachment');
        $path = $upload?->store('cms/'.$type, 'local');
        abort_if($upload && ! $path, 500, 'Berkas gagal disimpan.');

        try {
            $previousPath = DB::transaction(function () use ($item, $type, $data, $status, $path) {
                $record = $item->exists ? Content::where('type', $type)->lockForUpdate()->findOrFail($item->id) : $item;
                $previousPath = $record->file_path;

                if (! $record->exists) {
                    $record->type = $type;
                    $record->slug = (Str::limit(Str::slug($data['title']), 150, '') ?: $type).'-'.Str::lower((string) Str::ulid());
                }
                $record->fill($data);
                $record->published_at = $status === 'published' ? ($record->published_at ?? now()) : null;
                $record->file_path = $path ?? $previousPath;
                $record->save();

                return $previousPath;
            });
        } catch (Throwable $exception) {
            $this->deleteUpload($path);
            throw $exception;
        }

        if ($path) {
            $this->deleteUpload($previousPath);
        }

        return redirect()->route('admin.content.index', $type)->with('success', 'Konten disimpan.');
    }

    private function deleteUpload(?string $path): void
    {
        if ($path && str_starts_with($path, 'cms/')) {
            Storage::disk('local')->delete($path);
        }
    }
}
