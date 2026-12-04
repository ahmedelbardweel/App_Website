<?php

namespace App\Services;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class WebsiteAnalytics
{
    public function record(Request $request, string $type, ?string $platform = null): void
    {
        if ($request->user()?->is_admin || preg_match('/bot|crawler|spider|preview|headless/i', $request->userAgent() ?? '')) {
            return;
        }

        $visitor = $request->cookie('wasla_visitor') ?: $request->session()->get('visitor_uuid') ?: (string) Str::uuid();
        $request->session()->put('visitor_uuid', $visitor);
        if (! $request->cookie('wasla_visitor')) {
            Cookie::queue(cookie('wasla_visitor', $visitor, 60 * 24 * 365, '/', null, $request->isSecure(), true, false, 'lax'));
        }

        $agent = $request->userAgent() ?? '';
        $device = preg_match('/ipad|tablet/i', $agent) ? 'tablet' : (preg_match('/mobile|android|iphone/i', $agent) ? 'mobile' : 'desktop');
        if ($type === 'page_view') {
            $referrer = parse_url($request->headers->get('referer', ''), PHP_URL_HOST);
            if ($referrer === $request->getHost()) {
                $referrer = null;
            }
            if (! $request->session()->has('attribution') || $request->has('utm_source')) {
                $request->session()->put('attribution', [
                    'referrer' => $referrer ? mb_substr($referrer, 0, 255) : null,
                    ...collect(['utm_source', 'utm_medium', 'utm_campaign'])->mapWithKeys(fn (string $key) => [$key => is_string($request->query($key)) ? mb_substr($request->query($key), 0, 120) : null])->all(),
                ]);
            }
        }

        DB::table('analytics_events')->insert([
            'type' => $type, 'platform' => $platform, 'device' => $device,
            'visitor_id' => hash_hmac('sha256', $visitor, config('app.key')),
            'session_id' => hash_hmac('sha256', $request->session()->getId(), config('app.key')),
            ...$request->session()->get('attribution', []), 'created_at' => now(),
        ]);
    }

    public function summary(int $days): array
    {
        $start = now()->startOfDay()->subDays($days - 1);
        $base = DB::table('analytics_events')->where('created_at', '>=', $start);
        $views = (clone $base)->where('type', 'page_view');
        $clicks = (clone $base)->where('type', 'download_click');
        $visitors = (clone $views)->distinct()->count('visitor_id');
        $converted = (clone $clicks)->whereIn('visitor_id', (clone $views)->select('visitor_id'))->distinct()->count('visitor_id');
        $daily = (clone $base)->selectRaw("DATE(created_at) as day, SUM(CASE WHEN type = 'page_view' THEN 1 ELSE 0 END) as views, SUM(CASE WHEN type = 'download_click' THEN 1 ELSE 0 END) as clicks")->groupByRaw('DATE(created_at)')->get()->keyBy('day');
        $series = collect(range(0, $days - 1))->map(function (int $offset) use ($start, $daily): array {
            $date = $start->copy()->addDays($offset)->format('Y-m-d');
            return ['date' => $date, 'views' => (int) ($daily[$date]->views ?? 0), 'clicks' => (int) ($daily[$date]->clicks ?? 0)];
        })->all();

        return [
            'views' => (clone $views)->count(), 'visitors' => $visitors,
            'sessions' => (clone $views)->distinct()->count('session_id'),
            'clicks' => (clone $clicks)->count(),
            'conversion' => $visitors ? round($converted / $visitors * 100, 1) : 0,
            'apple' => (clone $clicks)->where('platform', 'apple')->count(),
            'google' => (clone $clicks)->where('platform', 'google')->count(),
            'android_apk' => (clone $clicks)->where('platform', 'android_apk')->count(),
            'series' => $series,
            'devices' => (clone $views)->select('device')->selectRaw('COUNT(*) as total')->groupBy('device')->orderByDesc('total')->get(),
            'referrers' => (clone $views)->select('referrer')->selectRaw('COUNT(*) as total')->groupBy('referrer')->orderByDesc('total')->limit(10)->get(),
            'campaigns' => (clone $views)->select('utm_source', 'utm_medium', 'utm_campaign')->selectRaw('COUNT(*) as total')->whereNotNull('utm_source')->groupBy('utm_source', 'utm_medium', 'utm_campaign')->orderByDesc('total')->limit(20)->get(),
        ];
    }
}
