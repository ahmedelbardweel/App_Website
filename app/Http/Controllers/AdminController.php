<?php

namespace App\Http\Controllers;

use App\Services\LandingContent;
use App\Services\SupabaseAuth;
use App\Services\SupabaseStatistics;
use App\Services\WebsiteAnalytics;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminController extends Controller
{
    public function dashboard(Request $request, WebsiteAnalytics $analytics): View
    {
        $days = $this->days($request);
        return view('admin.dashboard', ['stats' => $analytics->summary($days), 'days' => $days]);
    }

    public function content(LandingContent $content): View
    {
        return view('admin.content', ['content' => $content->get('ar')]);
    }

    public function updateContent(Request $request, LandingContent $content): RedirectResponse
    {
        $editable = Arr::only(config('landing'), ['brand', 'support', 'downloads', 'hero', 'steps', 'features', 'faq', 'footer']);
        $rules = [];
        foreach (Arr::dot($editable) as $path => $default) {
            if ($path === 'downloads.android_apk_url') {
                $rules['content.'.$path] = ['nullable', 'url:https', 'max:2048'];
            } elseif (str_ends_with($path, '_url')) {
                $host = str_contains($path, 'apple') ? 'apps.apple.com' : 'play.google.com';
                $rules['content.'.$path] = ['nullable', 'url:https', 'max:2048', function (string $attribute, mixed $value, \Closure $fail) use ($host): void {
                    if (parse_url($value, PHP_URL_HOST) !== $host) {
                        $fail('استخدم رابط المتجر الرسمي: '.$host);
                    }
                }];
            } elseif (str_ends_with($path, '.image') || $path === 'brand.logo') {
                $rules['uploads.'.str_replace('.', '_', $path)] = ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,avif', 'max:5120', 'dimensions:max_width=6000,max_height=6000'];
            } elseif (str_ends_with($path, '.email')) {
                $rules['content.'.$path] = ['nullable', 'email', 'max:255'];
            } elseif (str_ends_with($path, '.whatsapp')) {
                $rules['content.'.$path] = ['nullable', 'string', 'max:30', 'regex:/^\+?[0-9\s\-()]{7,25}$/'];
            } else {
                $rules['content.'.$path] = ['required', 'string', 'max:'.(preg_match('/description|answer/', $path) ? '2000' : '250')];
            }
        }
        $validated = $request->validate($rules, [
            'required' => 'هذا الحقل مطلوب.',
            'max' => 'القيمة أكبر من الحد المسموح.',
            'image' => 'اختر صورة صالحة.',
            'url' => 'أدخل رابط HTTPS صالحًا.',
            'email' => 'أدخل بريدًا إلكترونيًا صالحًا.',
            'regex' => 'أدخل رقم واتساب دوليًا صالحًا (مثل +972595570481).',
        ]);
        $next = array_replace_recursive($content->get('ar'), $validated['content'] ?? []);
        foreach (Arr::dot($editable) as $path => $default) {
            if (! str_ends_with($path, '.image') && $path !== 'brand.logo') {
                continue;
            }
            $field = str_replace('.', '_', $path);
            if ($request->boolean('remove.'.$field)) {
                Arr::set($next, $path, null);
            }
            if ($request->hasFile('uploads.'.$field)) {
                $stored = $request->file('uploads.'.$field)->store('branding', 'public');
                Arr::set($next, $path, '/storage/'.$stored);
            }
        }
        $content->save($next);
        return back()->with('status', 'تم حفظ التغييرات ونشرها على الصفحة.');
    }

    public function supabase(): View
    {
        return view('admin.supabase');
    }

    public function supabaseData(Request $request, SupabaseStatistics $statistics): JsonResponse
    {
        return response()->json($statistics->read($this->days($request)))->header('Cache-Control', 'private, no-store');
    }

    public function export(Request $request, WebsiteAnalytics $analytics): StreamedResponse
    {
        $summary = $analytics->summary($this->days($request));
        return response()->streamDownload(function () use ($summary): void {
            $stream = fopen('php://output', 'w');
            fwrite($stream, "\xEF\xBB\xBF");
            fputcsv($stream, ['التاريخ', 'مشاهدات الصفحة', 'نقرات التنزيل'], ',', '"', '');
            foreach ($summary['series'] as $row) {
                fputcsv($stream, array_values($row), ',', '"', '');
            }
            fclose($stream);
        }, 'wasla-analytics-'.now()->format('Y-m-d').'.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function password(Request $request, SupabaseAuth $supabaseAuth): RedirectResponse
    {
        $supabaseUserId = $request->session()->get('supabase_user_id');

        if (is_string($supabaseUserId) && $supabaseUserId !== '') {
            $validated = $request->validate([
                'current_password' => ['required', 'string'],
                'password' => ['required', 'confirmed', Password::min(12)->letters()->numbers()],
            ]);

            if (! $supabaseAuth->updateAdminPassword($supabaseUserId, $request->user()->email, $validated['current_password'], $validated['password'])) {
                throw ValidationException::withMessages(['current_password' => 'كلمة المرور الحالية غير صحيحة أو تعذّر التحديث في Supabase.']);
            }

            $request->session()->regenerate();

            return back()->with('status', 'تم تغيير كلمة المرور في التطبيق والموقع بنجاح.');
        }

        $validated = $request->validate(['current_password' => ['required', 'current_password'], 'password' => ['required', 'confirmed', Password::min(12)->letters()->numbers()]]);
        $request->user()->forceFill(['password' => Hash::make($validated['password'])])->save();
        $request->session()->regenerate();

        return back()->with('status', 'تم تغيير كلمة المرور.');
    }

    private function days(Request $request): int
    {
        $request->validate(['days' => ['nullable', 'integer', 'in:7,30,90']]);
        return (int) $request->input('days', 30);
    }
}
