<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\SupabaseAuth;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AdminAuthController extends Controller
{
    public function create(Request $request): View|RedirectResponse
    {
        if (Auth::user()?->is_admin) {
            return redirect()->route('admin.dashboard');
        }

        if ($request->query('error') === 'oauth_failed') {
            $isEn = app()->getLocale() === 'en';

            return redirect()->route('login')->withErrors([
                'email' => $isEn ? 'Google sign-in could not be completed. Please try again.' : 'تعذّر إتمام تسجيل الدخول عبر جوجل. حاول مجددًا.',
            ]);
        }

        return view('admin.login');
    }

    public function store(Request $request, SupabaseAuth $supabaseAuth): RedirectResponse
    {
        $isEn = app()->getLocale() === 'en';
        $data = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $key = 'admin-login:'.hash('sha256', strtolower($data['email']).'|'.$request->ip());
        if (RateLimiter::tooManyAttempts($key, 5)) {
            throw ValidationException::withMessages([
                'email' => $isEn ? 'Too many attempts. Please try again in a minute.' : 'محاولات كثيرة. حاول مجددًا بعد دقيقة.',
            ]);
        }

        $supabaseAdmin = $supabaseAuth->attemptAdminLogin($data['email'], $data['password']);

        if ($supabaseAdmin !== null) {
            return $this->loginSupabaseAdmin($request, $supabaseAdmin, $key);
        }

        if (! Auth::attempt([...$data, 'is_admin' => true])) {
            RateLimiter::hit($key, 60);
            throw ValidationException::withMessages([
                'email' => $isEn ? 'Invalid credentials or this account does not have admin access.' : 'بيانات الدخول غير صحيحة أو الحساب لا يملك صلاحية الإدارة.',
            ]);
        }

        RateLimiter::clear($key);
        $request->session()->regenerate();

        return redirect()->intended(route('admin.dashboard'));
    }

    public function redirectToGoogle(Request $request, SupabaseAuth $supabaseAuth): RedirectResponse
    {
        if (Auth::user()?->is_admin) {
            return redirect()->route('admin.dashboard');
        }

        $isEn = app()->getLocale() === 'en';
        $codeVerifier = rtrim(strtr(base64_encode(random_bytes(48)), '+/', '-_'), '=');
        $codeChallenge = rtrim(strtr(base64_encode(hash('sha256', $codeVerifier, true)), '+/', '-_'), '=');

        $authorizeUrl = $supabaseAuth->googleAuthorizeUrl(route('login.google.callback'), $codeChallenge);

        if ($authorizeUrl === null) {
            return redirect()->route('login')->withErrors([
                'email' => $isEn ? 'Google sign-in is not configured.' : 'تسجيل الدخول عبر جوجل غير مُعد حاليًا.',
            ]);
        }

        $request->session()->put('supabase_pkce_verifier', $codeVerifier);

        return redirect()->away($authorizeUrl);
    }

    public function handleGoogleCallback(Request $request, SupabaseAuth $supabaseAuth): View|RedirectResponse
    {
        $isEn = app()->getLocale() === 'en';

        if ($request->filled('error') || $request->filled('error_description')) {
            return redirect()->route('login')->withErrors([
                'email' => $isEn ? 'Google sign-in was cancelled or failed. Please try again.' : 'تم إلغاء تسجيل الدخول عبر جوجل أو تعذّر إتمامه. حاول مجددًا.',
            ]);
        }

        if ($request->filled('code')) {
            $verifier = (string) $request->session()->pull('supabase_pkce_verifier', '');
            $supabaseAdmin = $supabaseAuth->exchangePkceCodeForAdmin((string) $request->query('code'), $verifier);

            if ($supabaseAdmin === null) {
                return redirect()->route('login')->withErrors([
                    'email' => $isEn ? 'This Google account does not have active admin access.' : 'حساب جوجل هذا لا يملك صلاحية الإدارة النشطة.',
                ]);
            }

            return $this->loginSupabaseAdmin($request, $supabaseAdmin);
        }

        return view('admin.oauth-callback');
    }

    public function completeGoogleLogin(Request $request, SupabaseAuth $supabaseAuth): RedirectResponse
    {
        $isEn = app()->getLocale() === 'en';
        $data = $request->validate([
            'access_token' => ['required', 'string', 'max:4096'],
        ]);

        $supabaseAdmin = $supabaseAuth->verifyAccessTokenAsAdmin($data['access_token']);

        if ($supabaseAdmin === null) {
            return redirect()->route('login')->withErrors([
                'email' => $isEn ? 'This Google account does not have active admin access.' : 'حساب جوجل هذا لا يملك صلاحية الإدارة النشطة.',
            ]);
        }

        return $this->loginSupabaseAdmin($request, $supabaseAdmin);
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    /**
     * Sync the verified Supabase admin into the local website users table and start an authenticated session.
     *
     * @param  array{id: string, email: string, name: string}  $supabaseAdmin
     */
    private function loginSupabaseAdmin(Request $request, array $supabaseAdmin, ?string $rateLimitKey = null): RedirectResponse
    {
        $user = User::query()->where('email', $supabaseAdmin['email'])->first();

        if (! $user) {
            $user = new User;
            $user->forceFill([
                'email' => $supabaseAdmin['email'],
                'password' => Hash::make(Str::password(32)),
            ]);
        }

        $user->forceFill([
            'name' => $supabaseAdmin['name'],
            'is_admin' => true,
        ])->save();

        Auth::login($user);
        $request->session()->put('supabase_user_id', $supabaseAdmin['id']);

        if ($rateLimitKey !== null) {
            RateLimiter::clear($rateLimitKey);
        }

        $request->session()->regenerate();

        return redirect()->intended(route('admin.dashboard'));
    }
}
