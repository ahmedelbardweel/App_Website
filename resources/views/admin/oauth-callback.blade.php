@php
    $isEn = app()->getLocale() === 'en';
    $brandName = $isEn ? 'Wasla' : 'وصلة';
@endphp
<!DOCTYPE html>
<html lang="{{ $isEn ? 'en' : 'ar' }}" dir="{{ $isEn ? 'ltr' : 'rtl' }}" data-theme="light" data-brand="men">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex,nofollow">
    <title>{{ $isEn ? 'Completing Sign In — Wasla' : 'جارٍ إتمام تسجيل الدخول — وصلة' }}</title>
    <link rel="icon" id="app-favicon" href="{{ asset('images/logo-men-light.png') }}" data-men-icon="{{ asset('images/logo-men-light.png') }}" data-women-icon="{{ asset('images/logo-women-light.png') }}" type="image/png">
    <script>
        try {
            const t = localStorage.getItem('wasla-theme');
            const b = localStorage.getItem('wasla-brand');
            if (t === 'dark' || t === 'light') document.documentElement.dataset.theme = t;
            if (b === 'men' || b === 'women') document.documentElement.dataset.brand = b;
        } catch (e) {}
    </script>
    @fonts
    @vite(['resources/css/app.css'])
</head>
<body class="login-body">
    <div aria-hidden="true"></div>

    <main class="login-card" style="text-align:center;">
        <h1>{{ $isEn ? 'Verifying your account...' : 'جارٍ التحقق من حسابك...' }}</h1>
        <p style="margin-bottom:0;">{{ $isEn ? 'Please wait a moment while we complete your Google sign-in.' : 'يرجى الانتظار لحظة لإتمام تسجيل الدخول عبر جوجل.' }}</p>

        <form id="oauth-complete-form" method="POST" action="{{ route('login.google.complete') }}" style="display:none;">
            @csrf
            <input type="hidden" name="access_token" id="oauth-access-token" value="">
        </form>
    </main>

    <p class="login-footer">© {{ date('Y') }} {{ $brandName }}</p>

    <script>
        (function () {
            const hash = window.location.hash ? window.location.hash.substring(1) : '';
            const params = new URLSearchParams(hash);
            const accessToken = params.get('access_token');

            if (accessToken) {
                document.getElementById('oauth-access-token').value = accessToken;
                document.getElementById('oauth-complete-form').submit();
                return;
            }

            window.location.replace(@json(route('login', ['error' => 'oauth_failed'])));
        })();
    </script>
</body>
</html>
