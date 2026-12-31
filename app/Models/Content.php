<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Content extends Model
{
    public const TYPES = [
        'berita' => 'Berita',
        'publikasi' => 'Koleksi Publikasi Resmi INAKI',
        'informasi' => 'Informasi Keanggotaan',
        'faq' => 'FAQ Keanggotaan',
    ];

    public const CATEGORIES = [
        'prosiding' => 'Buku Prosiding',
        'pedoman' => 'Buku Pedoman',
        'policy-brief' => 'Policy Brief',
        'regulasi' => 'Regulasi & AD/ART',
    ];

    protected $fillable = ['type', 'title', 'slug', 'summary', 'body', 'category', 'file_path', 'position', 'published_at'];

    protected function casts(): array
    {
        return ['published_at' => 'datetime'];
    }

    #[Scope]
    protected function published(Builder $query): void
    {
        $query->where('published_at', '<=', now());
    }

    #[Scope]
    protected function inDisplayOrder(Builder $query): void
    {
        $query->orderBy('position')->latest('published_at')->latest('id');
    }

    public function fileOnDisk(): ?string
    {
        if (! $this->file_path) {
            return null;
        }

        $path = str_starts_with($this->file_path, 'cms/')
            ? Storage::disk('local')->path($this->file_path)
            : ($this->type === 'publikasi' ? resource_path($this->file_path) : public_path($this->file_path));

        return is_file($path) ? $path : null;
    }
}
