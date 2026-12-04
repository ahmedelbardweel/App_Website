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
        $stored = DB::table('site_settings')->where('key', 'landing')->value('value');
        $saved = $stored ? json_decode($stored, true, 512, JSON_THROW_ON_ERROR) : [];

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
        DB::table('site_settings')->updateOrInsert(['key' => 'landing'], [
            'value' => json_encode($content, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
