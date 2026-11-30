<?php

namespace App\Http\Controllers;

use App\Models\PageImage;
use Illuminate\View\View;

class PageImageController extends Controller
{
    public function kamgiri(): View
    {
        return $this->renderPage(
            page: PageImage::PAGE_KAMGIRI,
            title: 'કામગીરી',
            icon: 'fa-solid fa-briefcase',
        );
    }

    public function parichay(): View
    {
        return $this->renderPage(
            page: PageImage::PAGE_PARICHAY,
            title: 'પરિચય',
            icon: 'fa-solid fa-book-open',
        );
    }

    private function renderPage(string $page, string $title, string $icon): View
    {
        $images = PageImage::active()
            ->ofPage($page)
            ->ordered()
            ->get();

        return view('pages.image-sequence', compact('images', 'title', 'icon'));
    }
}
