<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

return new class extends Migration
{
    public function up(): void
    {
        $public = Storage::disk('public');
        $private = Storage::disk('local');

        foreach ($public->allFiles('members') as $file) {
            $target = $private->path($file);
            File::ensureDirectoryExists(dirname($target));

            if (is_file($target) || ! rename($public->path($file), $target)) {
                throw new RuntimeException('Berkas anggota gagal dipindahkan ke penyimpanan privat.');
            }
        }
    }

    public function down(): void
    {
        // Dokumen anggota tetap privat saat migrasi dibatalkan.
    }
};
