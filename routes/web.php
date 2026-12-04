<?php

use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\LandingController;
use App\Http\Middleware\EnsureAdmin;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Route;

Route::get('/', [LandingController::class, 'index'])->name('home');
Route::get('/locale/{locale}', function (Request $request, string $locale): RedirectResponse {
    abort_unless(in_array($locale, ['ar', 'en'], true), 404);
    $request->session()->put('locale', $locale);
    Cookie::queue('wasla_locale', $locale, 60 * 24 * 365);

    return redirect()->back(fallback: route('home'));
})->name('locale.switch');
Route::post('/download/{platform}', [LandingController::class, 'download'])->middleware('throttle:30,1')->name('download');
Route::get('/privacy', function (\App\Services\LandingContent $content): \Illuminate\View\View {
    return view('privacy', ['content' => $content->get()]);
})->name('privacy');
Route::get('/sitemap.xml', function () {
    $urls = [
        ['loc' => url('/'), 'priority' => '1.0'],
        ['loc' => route('privacy'), 'priority' => '0.5'],
    ];
    $xml = '<?xml version="1.0" encoding="UTF-8"?>'
        .'<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'
        .collect($urls)->map(fn (array $item) => '<url><loc>'.e($item['loc']).'</loc><priority>'.$item['priority'].'</priority></url>')->implode('')
        .'</urlset>';

    return response($xml, 200, ['Content-Type' => 'application/xml; charset=utf-8']);
})->name('sitemap');
Route::get('/admin/login', [AdminAuthController::class, 'create'])->name('login');
Route::post('/admin/login', [AdminAuthController::class, 'store'])->middleware('throttle:15,1')->name('login.store');
Route::get('/admin/login/google', [AdminAuthController::class, 'redirectToGoogle'])->name('login.google');
Route::get('/admin/login/google/callback', [AdminAuthController::class, 'handleGoogleCallback'])->name('login.google.callback');
Route::post('/admin/login/google/callback', [AdminAuthController::class, 'completeGoogleLogin'])->middleware('throttle:15,1')->name('login.google.complete');
Route::middleware(EnsureAdmin::class)->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/content', [AdminController::class, 'content'])->name('content');
    Route::put('/content', [AdminController::class, 'updateContent'])->name('content.update');
    Route::get('/supabase', [AdminController::class, 'supabase'])->name('supabase');
    Route::get('/supabase/data', [AdminController::class, 'supabaseData'])->middleware('throttle:20,1')->name('supabase.data');
    Route::get('/export', [AdminController::class, 'export'])->name('export');
    Route::view('/account', 'admin.account')->name('account');
    Route::put('/password', [AdminController::class, 'password'])->middleware('throttle:5,1')->name('password');
    Route::post('/logout', [AdminAuthController::class, 'destroy'])->name('logout');
});
