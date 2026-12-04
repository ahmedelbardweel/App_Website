<?php

namespace App\Services;

use Illuminate\Http\Client\Pool;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Throwable;

class SupabaseStatistics
{
    public function read(int $days): array
    {
        $url = rtrim(config('services.supabase.url') ?? '', '/');
        $secret = config('services.supabase.service_key');
        $key = $secret ?: config('services.supabase.anon_key');
        if (! $url || ! $key) {
            return ['status' => 'unconfigured', 'message' => 'أضف إعدادات Supabase في ملف البيئة لتفعيل اتصال الإحصائيات.', 'tables' => []];
        }

        return Cache::remember('supabase.stats.'.hash('sha256', $url.$key.config('services.supabase.tables').$days), 300, function () use ($url, $key, $secret, $days): array {
            $headers = ['apikey' => $key, 'Authorization' => 'Bearer '.$key];
            $tables = [];
            try {
                $schema = Http::withHeaders($headers)->acceptJson()->connectTimeout(5)->timeout(12)->get($url.'/rest/v1/');
                if ($schema->successful()) {
                    foreach ($schema->json('definitions', []) as $name => $definition) {
                        if (preg_match('/^[a-zA-Z_][a-zA-Z0-9_]*$/D', $name) && isset($schema->json('paths', [])['/'.$name]['get'])) {
                            $tables[$name] = isset($definition['properties']['created_at']) && str_contains($definition['properties']['created_at']['format'] ?? '', 'timestamp');
                        }
                    }
                }
                foreach (array_filter(explode(',', config('services.supabase.tables') ?? '')) as $name) {
                    $name = trim($name);
                    if (preg_match('/^[a-zA-Z_][a-zA-Z0-9_]*$/D', $name)) {
                        $tables[$name] ??= false;
                    }
                }
                if (! $tables) {
                    return ['status' => 'restricted', 'message' => 'تعذّر اكتشاف الجداول بهذا المفتاح. أضف SUPABASE_SERVICE_ROLE_KEY على الخادم، أو حدّد SUPABASE_TABLES للجداول المسموح بها. لا ترسل المفتاح السري في المحادثة.', 'tables' => [], 'checked_at' => now()->toIso8601String()];
                }
                $metrics = [];
                foreach (array_chunk($tables, 8, true) as $chunk) {
                    $responses = Http::pool(function (Pool $pool) use ($chunk, $url, $headers, $days): void {
                        foreach ($chunk as $name => $dated) {
                            $pool->as($name)->withHeaders($headers + ['Prefer' => 'count=exact'])->connectTimeout(5)->timeout(12)->head($url.'/rest/v1/'.$name, ['select' => '*']);
                            if ($dated) {
                                $pool->as($name.'.recent')->withHeaders($headers + ['Prefer' => 'count=exact'])->connectTimeout(5)->timeout(12)->head($url.'/rest/v1/'.$name, ['select' => '*', 'created_at' => 'gte.'.now()->startOfDay()->subDays($days - 1)->toIso8601String()]);
                            }
                        }
                    });
                    foreach ($chunk as $name => $dated) {
                        $metrics[] = ['name' => $name, 'total' => $this->count($responses[$name] ?? null), 'recent' => $dated ? $this->count($responses[$name.'.recent'] ?? null) : null, 'dated' => $dated];
                    }
                }
                return ['status' => 'connected', 'scope' => $secret ? 'server' : 'public', 'tables' => $metrics, 'checked_at' => now()->toIso8601String(), 'days' => $days];
            } catch (Throwable $exception) {
                report($exception);
                return ['status' => 'error', 'message' => 'تعذّر الاتصال بـ Supabase الآن. تحقق من الشبكة وإعدادات الاتصال ثم أعد المحاولة.', 'tables' => []];
            }
        });
    }

    private function count(mixed $response): ?int
    {
        if (! $response instanceof Response || ! $response->successful()) {
            return null;
        }
        return preg_match('/\/(\d+)$/', $response->header('Content-Range'), $matches) ? (int) $matches[1] : null;
    }
}
