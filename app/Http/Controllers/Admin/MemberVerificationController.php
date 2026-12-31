<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Member;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class MemberVerificationController extends Controller
{
    /**
     * Tampilkan daftar seluruh permohonan keanggotaan dengan filter & pencarian.
     */
    public function index(Request $request): View
    {
        $status = $request->input('status', 'all');
        $search = trim($request->string('q')->limit(150)->toString());
        $tipe = $request->input('tipe', 'all');

        $query = Member::query()->latest();

        if ($status !== 'all' && in_array($status, ['pending', 'verified', 'rejected'])) {
            $query->where('status', $status);
        }

        if ($tipe !== 'all' && in_array($tipe, ['CPNS', 'PNS', 'PPPK', 'NON ASN'])) {
            $query->where('tipe_profesi', $tipe);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                    ->orWhere('nip', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('hp', 'like', "%{$search}%")
                    ->orWhere('nama_organisasi', 'like', "%{$search}%")
                    ->orWhere('nomor_kta', 'like', "%{$search}%")
                    ->orWhere('registration_code', 'like', "%{$search}%");
            });
        }

        $members = $query->paginate(15)->withQueryString();

        $counts = [
            'total' => Member::count(),
            'pending' => Member::where('status', 'pending')->count(),
            'verified' => Member::where('status', 'verified')->count(),
            'rejected' => Member::where('status', 'rejected')->count(),
        ];

        return view('admin.anggota', compact('members', 'counts', 'status', 'search', 'tipe'));
    }

    /**
     * Tampilkan detail verifikasi satu calon anggota.
     */
    public function show(Member $member): View
    {
        $member->load('verifier');

        return view('admin.anggota-detail', compact('member'));
    }

    public function document(Request $request, Member $member, string $kind): BinaryFileResponse
    {
        $file = $member->{"file_{$kind}"};
        abort_unless($file && preg_match('#^members/'.preg_quote($kind, '#').'/[A-Za-z0-9_-]+\.(pdf|jpg|jpeg|png)$#iD', $file), 404);

        $path = Storage::disk('local')->path($file);
        abort_unless(is_file($path), 404);

        $headers = [
            'Cache-Control' => 'private, no-store',
            'X-Content-Type-Options' => 'nosniff',
            'X-Frame-Options' => 'SAMEORIGIN',
        ];

        if ($request->boolean('download')) {
            return response()->download($path, basename($file), $headers);
        }

        if ($request->boolean('preview')) {
            return response()->file($path, $headers);
        }

        return $kind === 'foto' ? response()->file($path, $headers) : response()->download($path, null, $headers);
    }

    /**
     * Setujui pendaftaran dan terbitkan Nomor KTA Digital.
     */
    public function verify(Request $request, Member $member): RedirectResponse
    {
        $data = $request->validate([
            'custom_kta' => ['nullable', 'string', 'max:100', Rule::unique('members', 'nomor_kta')->ignore($member)],
            'catatan_verifikasi' => ['nullable', 'string', 'max:500'],
        ]);
        $customKta = $data['custom_kta'] ?? '';
        $nomorKta = $customKta !== '' ? $customKta : ($member->nomor_kta ?: Member::generateKtaNumber());

        $member->update([
            'status' => 'verified',
            'nomor_kta' => $nomorKta,
            'catatan_verifikasi' => $data['catatan_verifikasi'] ?? 'Berkas persyaratan lengkap, transfer pembayaran tervalidasi, dan KTA Digital resmi diterbitkan.',
            'verified_at' => now(),
            'verified_by' => Auth::id(),
        ]);

        return redirect()->back()
            ->with('success', "Keanggotaan atas nama {$member->nama} berhasil diverifikasi! Nomor KTA: {$nomorKta}.");
    }

    /**
     * Tolak pendaftaran keanggotaan dengan alasan catatan.
     */
    public function reject(Request $request, Member $member): RedirectResponse
    {
        $request->validate([
            'alasan_penolakan' => ['required', 'string', 'max:500'],
        ], [
            'alasan_penolakan.required' => 'Wajib memberikan alasan penolakan berkas calon anggota.',
        ]);

        $member->update([
            'status' => 'rejected',
            'catatan_verifikasi' => $request->input('alasan_penolakan'),
            'verified_at' => now(),
            'verified_by' => Auth::id(),
        ]);

        return redirect()->back()
            ->with('warning', "Pendaftaran {$member->nama} ditandai sebagai Ditolak dengan alasan: {$request->input('alasan_penolakan')}");
    }

    /**
     * Kembalikan status ke Menunggu Verifikasi (Pending).
     */
    public function revert(Member $member): RedirectResponse
    {
        $member->update([
            'status' => 'pending',
            'verified_at' => null,
            'verified_by' => null,
        ]);

        return redirect()->back()
            ->with('success', "Status pendaftaran {$member->nama} berhasil dikembalikan ke status Menunggu Verifikasi.");
    }
}
