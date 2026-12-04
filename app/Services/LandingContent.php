<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class LandingContent
{
    /**
     * Retrieve landing content for the active or requested locale.
     *
     * @return array<string, mixed>
     */
    public function get(?string $locale = null): array
    {
        $activeLocale = $locale ?? app()->getLocale();
        $saved = $this->readSavedSettings();

        if ($activeLocale === 'en') {
            $english = config('landing_en');

            if (! empty($saved['brand']['logo'])) {
                $english['brand']['logo'] = $saved['brand']['logo'];
            }
            if (! empty($saved['downloads']['apple_url'])) {
                $english['downloads']['apple_url'] = $saved['downloads']['apple_url'];
            }
            if (! empty($saved['downloads']['google_url'])) {
                $english['downloads']['google_url'] = $saved['downloads']['google_url'];
            }
            if (! empty($saved['downloads']['android_apk_url'])) {
                $english['downloads']['android_apk_url'] = $saved['downloads']['android_apk_url'];
            }
            if (! empty($saved['merchants']['email'])) {
                $english['merchants']['email'] = $saved['merchants']['email'];
            }
            if (array_key_exists('support', $saved) && is_array($saved['support'])) {
                $english['support'] = array_replace($english['support'], $saved['support']);
            }

            return $english;
        }

        return array_replace_recursive(config('landing'), $saved);
    }

    /**
     * Persist updated landing content settings.
     *
     * @param  array<string, mixed>  $content
     */
    public function save(array $content): void
    {
        $encoded = json_encode($content, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);

        DB::table('site_settings')->updateOrInsert(['key' => 'landing'], [
            'value' => $encoded,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        @file_put_contents($this->cacheFilePath(), $encoded);
    }

    /**
     * Read saved landing settings with a short local /tmp file cache for serverless speed.
     *
     * @return array<string, mixed>
     */
    private function readSavedSettings(): array
    {
        $cachePath = $this->cacheFilePath();

        if (is_file($cachePath) && (time() - (int) filemtime($cachePath)) < 60) {
            $cached = @file_get_contents($cachePath);
            if (is_string($cached) && $cached !== '') {
                $decoded = json_decode($cached, true);
                if (is_array($decoded)) {
                    return $decoded;
                }
            }
        }

        $stored = DB::table('site_settings')->where('key', 'landing')->value('value');

        if (is_string($stored) && $stored !== '') {
            @file_put_contents($cachePath, $stored);

            return json_decode($stored, true, 512, JSON_THROW_ON_ERROR);
        }

        return [];
    }

    private function cacheFilePath(): string
    {
        return sys_get_temp_dir().DIRECTORY_SEPARATOR.'wasla_landing_settings.json';
    }
}
