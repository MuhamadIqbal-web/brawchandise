<?php

namespace App\Http\Controllers;

class PageController extends Controller
{
    private const PAGES = ['tentang', 'faq', 'syarat-ketentuan', 'kebijakan-privasi'];

    public function show(string $page)
    {
        abort_unless(in_array($page, self::PAGES, true), 404);

        return view('store.pages.'.$page);
    }
}