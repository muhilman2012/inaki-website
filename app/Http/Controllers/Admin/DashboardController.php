<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Content;
use App\Models\Member;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Tampilkan halaman utama Dashboard Admin.
     */
    public function index(): View
    {
        $admin = Auth::user();

        $counts = Content::query()->selectRaw('type, COUNT(*) as total')->groupBy('type')->pluck('total', 'type');
        $filesStatus = Content::where('type', 'publikasi')->inDisplayOrder()->limit(10)->get()->map(function (Content $item) {
            $path = $item->fileOnDisk();

            return [
                'id' => $item->id,
                'title' => $item->title,
                'category' => Content::CATEGORIES[$item->category],
                'filename' => basename($item->file_path ?? ''),
                'size_formatted' => $path ? round(filesize($path) / 1048576, 2).' MB' : '—',
                'exists' => $path !== null,
            ];
        });

        // Cek berkas audio Mars INAKI
        $marsPath = public_path('audio/mars-inaki.mp3');
        $marsExists = is_file($marsPath);
        $marsSizeFormatted = $marsExists ? round(filesize($marsPath) / (1024 * 1024), 2).' MB' : '0 MB';

        // Metrik Ringkasan Keanggotaan Dinamis dari Database
        $totalMembers = Member::count();
        $pendingMembers = Member::where('status', 'pending')->count();
        $verifiedMembers = Member::where('status', 'verified')->count();

        $metrics = [
            'total_members' => $totalMembers,
            'pending_members' => $pendingMembers,
            'verified_members' => $verifiedMembers,
            'total_publications' => $counts['publikasi'] ?? 0,
            'total_news' => $counts['berita'] ?? 0,
            'total_membership_content' => ($counts['informasi'] ?? 0) + ($counts['faq'] ?? 0),
        ];

        // Status Sistem
        $systemInfo = [
            'php_version' => PHP_VERSION,
            'laravel_version' => App::version(),
            'server_os' => php_uname('s').' ('.php_uname('m').')',
            'database_status' => 'Terkoneksi (MySQL 8.4)',
            'mars_status' => $marsExists ? "Tersedia ({$marsSizeFormatted})" : 'Tidak Ditemukan',
        ];

        return view('admin.dashboard', compact('admin', 'metrics', 'filesStatus', 'systemInfo'));
    }

    /**
     * Tampilkan halaman direktori regulasi.
     */
    public function regulasi(): View
    {
        return view('admin.regulasi');
    }

    /**
     * Tampilkan halaman pengaturan portal admin.
     */
    public function pengaturan(): View
    {
        $admin = Auth::user();

        return view('admin.pengaturan', compact('admin'));
    }
}
