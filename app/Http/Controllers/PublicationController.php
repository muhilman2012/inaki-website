<?php

namespace App\Http\Controllers;

use App\Models\Content;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class PublicationController extends Controller
{
    public function index(Request $request): View
    {
        $category = $request->validate([
            'category' => ['nullable', Rule::in(array_keys(Content::CATEGORIES))],
        ])['category'] ?? null;

        $publications = Content::where('type', 'publikasi')->published()
            ->when($category, fn ($query) => $query->where('category', $category))
            ->inDisplayOrder()->paginate(12)->withQueryString();

        return view('publikasi', compact('publications', 'category'));
    }

    public function download(string $slug): BinaryFileResponse
    {
        return $this->respond($slug, false);
    }

    public function preview(string $slug): BinaryFileResponse
    {
        return $this->respond($slug, true);
    }

    private function respond(string $slug, bool $inline): BinaryFileResponse
    {
        $publication = Content::where('type', 'publikasi')->where('slug', $slug)->published()->firstOrFail();
        $path = $publication->fileOnDisk();
        abort_unless($path, 404);

        $response = response()->file($path, [
            'Content-Type' => 'application/pdf',
            'X-Content-Type-Options' => 'nosniff',
            'X-Frame-Options' => 'SAMEORIGIN',
            'Content-Security-Policy' => "default-src 'none'; frame-ancestors 'self'",
            'Cache-Control' => 'no-store',
        ]);
        $response->setContentDisposition($inline ? 'inline' : 'attachment', $publication->slug.'.pdf');

        return $response;
    }
}
