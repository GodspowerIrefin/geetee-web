<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;

class LegalController extends Controller
{
    public function privacy(Request $request)
    {
        $url = setting('privacy_url');
        if ($url && Str::startsWith($url, ['http://', 'https://'])) {
            return redirect()->away($url);
        }
        return view('legal.privacy');
    }

    public function terms(Request $request)
    {
        $url = setting('terms_url');
        if ($url && Str::startsWith($url, ['http://', 'https://'])) {
            return redirect()->away($url);
        }
        return view('legal.terms');
    }

    public function cookies(Request $request)
    {
        $url = setting('cookies_url');
        if ($url && Str::startsWith($url, ['http://', 'https://'])) {
            return redirect()->away($url);
        }
        return view('legal.cookies');
    }
}

