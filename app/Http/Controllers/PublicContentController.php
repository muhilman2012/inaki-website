<?php

namespace App\Http\Controllers;

use App\Models\Content;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class PublicContentController extends Controller
{
    public function home(): View
    {
        $news = Content::where('type', 'berita')->published()->inDisplayOrder()->limit(4)->get();
        $publications = Content::where('type', 'publikasi')->published()->inDisplayOrder()->limit(3)->get();

        $faqs = Content::where('type', 'faq')->published()->inDisplayOrder()->limit(5)->get();

        return view('home', compact('news', 'publications', 'faqs'));
    }

    public function news(): View
    {
        $news = Content::where('type', 'berita')->published()->inDisplayOrder()->paginate(12);

        return view('berita.index', compact('news'));
    }

    public function article(string $slug): View
    {
        return view('berita.show', ['article' => $this->findArticle($slug)]);
    }

    public function cover(string $slug): BinaryFileResponse
    {
        $path = $this->findArticle($slug)->fileOnDisk();
        abort_unless($path, 404);

        return response()->file($path, [
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'no-store',
        ]);
    }

    public function membership(): View
    {
        $information = Content::where('type', 'informasi')->published()->inDisplayOrder()->get();
        $faqs = Content::where('type', 'faq')->published()->inDisplayOrder()->get();

        return view('keanggotaan', compact('information', 'faqs'));
    }

    private function findArticle(string $slug): Content
    {
        return Content::where('type', 'berita')->where('slug', $slug)->published()->firstOrFail();
    }
}
