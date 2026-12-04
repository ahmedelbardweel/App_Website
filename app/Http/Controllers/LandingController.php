<?php

namespace App\Http\Controllers;

use App\Services\LandingContent;
use App\Services\WebsiteAnalytics;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LandingController extends Controller
{
    public function index(Request $request, LandingContent $content, WebsiteAnalytics $analytics): View
    {
        $analytics->record($request, 'page_view');
        return view('landing', ['content' => $content->get()]);
    }

    public function download(Request $request, string $platform, LandingContent $content, WebsiteAnalytics $analytics): RedirectResponse
    {
        abort_unless(in_array($platform, ['apple', 'google', 'android_apk'], true), 404);
        $url = $content->get()['downloads'][$platform.'_url'] ?? null;
        abort_unless($url, 404, 'رابط التنزيل غير متاح بعد.');
        $analytics->record($request, 'download_click', $platform);
        return redirect()->away($url);
    }
}
