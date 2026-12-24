<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class MainController extends Controller
{
    public function index(): View
    {
        $path = public_path('data/info.json');
        $news = [];

        if (is_file($path)) {
            $decoded = json_decode((string) file_get_contents($path), true);
            $news = is_array($decoded) ? $decoded : [];
        }

        return view('welcome', compact('news'));
    }

    public function galery(Request $request): View
    {
        $candidate = $request->query('image');
        $image = null;

        if (is_string($candidate) && $candidate !== '') {
            $normalized = ltrim(str_replace('\\', '/', $candidate), '/');
            $imagesRoot = realpath(public_path('images'));
            $fullPath = $imagesRoot !== false ? realpath(public_path($normalized)) : false;

            if ($imagesRoot !== false && $fullPath !== false && str_starts_with($fullPath, $imagesRoot.DIRECTORY_SEPARATOR) && is_file($fullPath)) {
                $image = $normalized;
            }
        }

        return view('galery', compact('image'));
    }
}
