@php
    $isEn = app()->getLocale() === 'en';
    $brandName = $isEn ? 'Wasla' : 'وصلة';
@endphp
<!DOCTYPE html>
<html lang="{{ $isEn ? 'en' : 'ar' }}" dir="{{ $isEn ? 'ltr' : 'rtl' }}" data-theme="light" data-brand="men">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="{{ $isEn ? 'Sign in to the Wasla admin portal to manage website content, support contact details, and analytics.' : 'تسجيل الدخول إلى لوحة إدارة وصلة للتحكم بمحتوى الموقع وبيانات الدعم الفني والإحصائيات.' }}">
    <meta name="robots" content="noindex,nofollow">
    <link rel="canonical" href="{{ route('login') }}">
    <title>{{ $isEn ? 'Admin Login — Wasla' : 'تسجيل الدخول — وصلة' }}</title>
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
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="login-body">
    <header class="login-header">
        <a class="appbar-brand" href="{{ route('home') }}" aria-label="{{ $brandName }} — {{ $isEn ? 'Home' : 'الصفحة الرئيسية' }}">
            <img
                class="wasla-logo-img"
                src="{{ asset('images/logo-men-light.png') }}"
                data-logo-men-light="{{ asset('images/logo-men-light.png') }}"
                data-logo-men-dark="{{ asset('images/logo-men-dark.png') }}"
                data-logo-women-light="{{ asset('images/logo-women-light.png') }}"
                data-logo-women-dark="{{ asset('images/logo-women-dark.png') }}"
                alt=""
                width="36"
                height="28"
            >
            <span class="brand-name">{{ $brandName }}</span>
        </a>

        <div class="appbar-actions">
            <a href="{{ route('locale.switch', $isEn ? 'ar' : 'en') }}" class="lang-btn" aria-label="{{ $isEn ? 'التبديل إلى العربية' : 'Switch to English' }}">
                {{ $isEn ? 'عربي' : 'EN' }}
            </a>
            <button type="button" class="circle-btn theme-toggle" data-theme-toggle aria-label="{{ $isEn ? 'Toggle theme' : 'تبديل المظهر' }}">
                <span class="moon-icon"><x-icon name="moon" variant="linear" size="18" /></span>
                <span class="sun-icon"><x-icon name="sun" variant="linear" size="18" /></span>
            </button>
        </div>
    </header>

    <main class="login-card">
        <h1>{{ $isEn ? 'Sign in to Wasla' : 'تسجيل دخول الإدارة' }}</h1>
        <p>{{ $isEn ? 'Sign in to manage website content, support contact details, and analytics.' : 'سجّل دخولك لإدارة محتوى الموقع وبيانات الدعم الفني والإحصائيات.' }}</p>

        @if($errors->any())
            <div class="notice notice-error" role="alert">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('login.store') }}" data-submit-form>
            @csrf
            <label for="email">{{ $isEn ? 'Email Address' : 'البريد الإلكتروني' }}</label>
            <input class="field" id="email" name="email" type="email" dir="ltr" value="{{ old('email') }}" required autocomplete="username" autofocus>

            <label for="password">{{ $isEn ? 'Password' : 'كلمة المرور' }}</label>
            <input class="field" id="password" name="password" type="password" dir="ltr" required autocomplete="current-password">

            <button class="ds-btn ds-btn--primary" type="submit" data-submit-button style="width:100%;margin-top:10px;">
                {{ $isEn ? 'Sign In' : 'تسجيل الدخول' }}
            </button>
        </form>

        <div class="auth-divider" aria-hidden="true">
            <span>{{ $isEn ? 'or' : 'أو' }}</span>
        </div>

        <a href="{{ route('login.google') }}" class="ds-btn ds-btn--google">
            <x-icon name="google" variant="brand" size="18" />
            <span>{{ $isEn ? 'Continue with Google' : 'تسجيل الدخول عبر جوجل' }}</span>
        </a>
    </main>

    <footer class="login-footer">
        <p>© {{ date('Y') }} {{ $brandName }}</p>
    </footer>
</body>
</html>
