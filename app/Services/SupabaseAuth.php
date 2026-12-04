<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Throwable;

class SupabaseAuth
{
    /**
     * Authenticate an admin user against Supabase Auth and verify their admin role in public.profiles.
     *
     * @return array{id: string, email: string, name: string}|null
     */
    public function attemptAdminLogin(string $email, string $password): ?array
    {
        $url = rtrim((string) config('services.supabase.url'), '/');
        $apiKey = (string) (config('services.supabase.anon_key') ?: config('services.supabase.service_key'));

        if ($url === '' || $apiKey === '') {
            return null;
        }

        try {
            $response = Http::withHeaders([
                'apikey' => $apiKey,
                'Content-Type' => 'application/json',
            ])
                ->acceptJson()
                ->connectTimeout(5)
                ->timeout(12)
                ->post($url.'/auth/v1/token?grant_type=password', [
                    'email' => $email,
                    'password' => $password,
                ]);

            if (! $response->successful()) {
                return null;
            }

            $userId = $response->json('user.id');
            $verifiedEmail = $response->json('user.email') ?? $email;

            if (! is_string($userId) || $userId === '') {
                return null;
            }

            return $this->resolveAdminProfile($userId, (string) $verifiedEmail);
        } catch (Throwable $exception) {
            report($exception);

            return null;
        }
    }

    /**
     * Build the Supabase OAuth authorization URL for Google sign-in with PKCE.
     */
    public function googleAuthorizeUrl(string $redirectTo, string $codeChallenge): ?string
    {
        $url = rtrim((string) config('services.supabase.url'), '/');

        if ($url === '') {
            return null;
        }

        return $url.'/auth/v1/authorize?'.http_build_query([
            'provider' => 'google',
            'redirect_to' => $redirectTo,
            'code_challenge' => $codeChallenge,
            'code_challenge_method' => 's256',
            'prompt' => 'select_account',
        ]);
    }

    /**
     * Exchange a Supabase PKCE authorization code for a verified admin profile.
     *
     * @return array{id: string, email: string, name: string}|null
     */
    public function exchangePkceCodeForAdmin(string $authCode, string $codeVerifier): ?array
    {
        $url = rtrim((string) config('services.supabase.url'), '/');
        $apiKey = (string) (config('services.supabase.anon_key') ?: config('services.supabase.service_key'));

        if ($url === '' || $apiKey === '' || $authCode === '' || $codeVerifier === '') {
            return null;
        }

        try {
            $response = Http::withHeaders([
                'apikey' => $apiKey,
                'Content-Type' => 'application/json',
            ])
                ->acceptJson()
                ->connectTimeout(5)
                ->timeout(12)
                ->post($url.'/auth/v1/token?grant_type=pkce', [
                    'auth_code' => $authCode,
                    'code_verifier' => $codeVerifier,
                ]);

            if (! $response->successful()) {
                return null;
            }

            $userId = $response->json('user.id');
            $verifiedEmail = $response->json('user.email') ?? '';

            if (! is_string($userId) || $userId === '') {
                return null;
            }

            return $this->resolveAdminProfile($userId, (string) $verifiedEmail);
        } catch (Throwable $exception) {
            report($exception);

            return null;
        }
    }

    /**
     * Verify a Supabase OAuth access token and ensure the user is an active admin.
     *
     * @return array{id: string, email: string, name: string}|null
     */
    public function verifyAccessTokenAsAdmin(string $accessToken): ?array
    {
        $url = rtrim((string) config('services.supabase.url'), '/');
        $apiKey = (string) (config('services.supabase.anon_key') ?: config('services.supabase.service_key'));

        if ($url === '' || $apiKey === '' || $accessToken === '') {
            return null;
        }

        try {
            $response = Http::withHeaders([
                'apikey' => $apiKey,
                'Authorization' => 'Bearer '.$accessToken,
            ])
                ->acceptJson()
                ->connectTimeout(5)
                ->timeout(12)
                ->get($url.'/auth/v1/user');

            if (! $response->successful()) {
                return null;
            }

            $userId = $response->json('id');
            $verifiedEmail = $response->json('email') ?? '';

            if (! is_string($userId) || $userId === '') {
                return null;
            }

            return $this->resolveAdminProfile($userId, (string) $verifiedEmail);
        } catch (Throwable $exception) {
            report($exception);

            return null;
        }
    }

    /**
     * Resolve and verify an active admin row in public.profiles.
     *
     * @return array{id: string, email: string, name: string}|null
     */
    private function resolveAdminProfile(string $userId, string $fallbackEmail): ?array
    {
        $profile = DB::selectOne(
            'SELECT id, email, full_name, role::text AS role, is_active FROM public.profiles WHERE id = ? LIMIT 1',
            [$userId],
        );

        if (! $profile || $profile->role !== 'admin' || ! (bool) $profile->is_active) {
            return null;
        }

        return [
            'id' => (string) $profile->id,
            'email' => (string) ($profile->email ?: $fallbackEmail),
            'name' => (string) ($profile->full_name ?: 'مدير وصلة'),
        ];
    }

    /**
     * Update an authenticated Supabase admin user's password after verifying the current password.
     */
    public function updateAdminPassword(string $userId, string $email, string $currentPassword, string $newPassword): bool
    {
        $verified = $this->attemptAdminLogin($email, $currentPassword);
        if ($verified === null || $verified['id'] !== $userId) {
            return false;
        }

        $url = rtrim((string) config('services.supabase.url'), '/');
        $serviceKey = (string) config('services.supabase.service_key');

        if ($url === '' || $serviceKey === '') {
            return false;
        }

        try {
            $response = Http::withHeaders([
                'apikey' => $serviceKey,
                'Authorization' => 'Bearer '.$serviceKey,
                'Content-Type' => 'application/json',
            ])
                ->acceptJson()
                ->connectTimeout(5)
                ->timeout(12)
                ->put($url.'/auth/v1/admin/users/'.$userId, [
                    'password' => $newPassword,
                ]);

            return $response->successful();
        } catch (Throwable $exception) {
            report($exception);

            return false;
        }
    }
}
