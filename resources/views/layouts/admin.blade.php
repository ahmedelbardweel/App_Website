@php
    $isEn = app()->getLocale() === 'en';
    $brandName = $isEn ? 'Wasla' : 'وصلة';
    $navItems = [
        ['admin.dashboard', 'grid', $isEn ? 'Overview' : 'نظرة عامة'],
        ['admin.content', 'edit', $isEn ? 'Content' : 'محتوى الموقع'],
        ['admin.supabase', 'database', $isEn ? 'App Stats' : 'إحصائيات التطبيق'],
        ['admin.account', 'lock', $isEn ? 'Account' : 'الحساب والأمان'],
    ];
    $userName = auth()->user()->name ?? ($isEn ? 'Admin' : 'مدير الموقع');
    $userInitial = mb_strtoupper(mb_substr($userName, 0, 1));
@endphp
<!DOCTYPE html>
<html lang="{{ $isEn ? 'en' : 'ar' }}" dir="{{ $isEn ? 'ltr' : 'rtl' }}" data-theme="light" data-brand="men">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#3B82F6">
    <meta name="robots" content="noindex,nofollow">
    <title>@yield('title', $isEn ? 'Overview' : 'نظرة عامة') — {{ $brandName }}</title>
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
<body class="admin-body @yield('body_class')">
<a class="skip-link" href="#main">{{ $isEn ? 'Skip to content' : 'انتقل إلى المحتوى' }}</a>

<header class="appbar admin-appbar">
    <div class="admin-container appbar-in">
        <a class="appbar-brand" href="{{ route('admin.dashboard') }}" aria-label="{{ $brandName }}">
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

        <nav class="appbar-nav admin-nav" aria-label="{{ $isEn ? 'Admin navigation' : 'التنقل في لوحة الإدارة' }}">
            @foreach($navItems as [$route, $icon, $label])
                @php $active = request()->routeIs($route); @endphp
                <a href="{{ route($route) }}" @class(['is-active' => $active]) @if($active) aria-current="page" @endif>
                    <x-icon :name="$icon" :variant="$active ? 'bold' : 'linear'" size="17" />
                    <span>{{ $label }}</span>
                </a>
            @endforeach
        </nav>

        <div class="appbar-actions">
            <div class="brand-switch" role="group" aria-label="{{ $isEn ? 'Brand style' : 'نمط الهوية' }}">
                <button type="button" class="brand-switch-btn is-active" data-brand-toggle="men" aria-pressed="true">
                    <span class="swatch swatch--men" aria-hidden="true"></span>{{ $isEn ? 'Men' : 'رجالي' }}
                </button>
                <button type="button" class="brand-switch-btn" data-brand-toggle="women" aria-pressed="false">
                    <span class="swatch swatch--women" aria-hidden="true"></span>{{ $isEn ? 'Women' : 'نسائي' }}
                </button>
            </div>

            <a href="{{ route('locale.switch', $isEn ? 'ar' : 'en') }}" class="lang-btn" aria-label="{{ $isEn ? 'التبديل إلى العربية' : 'Switch to English' }}" title="{{ $isEn ? 'العربية' : 'English' }}">
                {{ $isEn ? 'عربي' : 'EN' }}
            </a>

            <button type="button" class="circle-btn theme-toggle" data-theme-toggle aria-label="{{ $isEn ? 'Toggle theme' : 'تبديل المظهر' }}" title="{{ $isEn ? 'Light / Dark mode' : 'تبديل الوضع النهاري والليلي' }}">
                <span class="moon-icon"><x-icon name="moon" variant="linear" size="18" /></span>
                <span class="sun-icon"><x-icon name="sun" variant="linear" size="18" /></span>
            </button>

            <a href="{{ route('home') }}" target="_blank" rel="noopener" class="circle-btn admin-desktop-only" aria-label="{{ $isEn ? 'Preview website' : 'معاينة الموقع' }}" title="{{ $isEn ? 'Preview website' : 'معاينة الموقع' }}">
                <x-icon name="external" variant="linear" size="17" />
            </a>

            <form method="POST" action="{{ route('admin.logout') }}" class="admin-desktop-only">
                @csrf
                <button type="submit" class="circle-btn circle-btn--danger" aria-label="{{ $isEn ? 'Sign out' : 'تسجيل الخروج' }}" title="{{ $isEn ? 'Sign out' : 'تسجيل الخروج' }}">
                    <x-icon name="logout" variant="linear" size="17" />
                </button>
            </form>

            <button class="circle-btn appbar-burger" type="button" data-menu-toggle aria-expanded="false" aria-controls="mobile-menu" aria-label="{{ $isEn ? 'Menu' : 'القائمة' }}">
                <x-icon name="menu" variant="linear" size="18" />
            </button>
        </div>
    </div>

    <nav class="mobile-nav" id="mobile-menu" aria-label="{{ $isEn ? 'Mobile menu' : 'قائمة الهاتف' }}" hidden>
        <div class="mobile-brand-row">
            <span>{{ $isEn ? 'Brand style' : 'نمط الهوية' }}</span>
            <div class="brand-switch" role="group" aria-label="{{ $isEn ? 'Brand style' : 'نمط الهوية' }}">
                <button type="button" class="brand-switch-btn is-active" data-brand-toggle="men" aria-pressed="true">
                    <span class="swatch swatch--men" aria-hidden="true"></span>{{ $isEn ? 'Men' : 'رجالي' }}
                </button>
                <button type="button" class="brand-switch-btn" data-brand-toggle="women" aria-pressed="false">
                    <span class="swatch swatch--women" aria-hidden="true"></span>{{ $isEn ? 'Women' : 'نسائي' }}
                </button>
            </div>
        </div>
        @foreach($navItems as [$route, $icon, $label])
            @php $active = request()->routeIs($route); @endphp
            <a href="{{ route($route) }}" @class(['is-active' => $active])>{{ $label }}</a>
        @endforeach
        <a href="{{ route('home') }}" target="_blank" rel="noopener">{{ $isEn ? 'Preview website' : 'معاينة الموقع' }}</a>
        <form method="POST" action="{{ route('admin.logout') }}" class="mobile-logout-form">
            @csrf
            <button type="submit" class="ds-btn ds-btn--secondary ds-btn--compact" style="width:100%;">
                <x-icon name="logout" variant="linear" size="16" />
                <span>{{ $isEn ? 'Sign out' : 'تسجيل الخروج' }}</span>
            </button>
        </form>
    </nav>
</header>

<main id="main" class="admin-main">
    <div class="admin-container admin-main-in">
        @if(session('status'))
            <div class="notice notice-success" role="status">
                <x-icon name="tick-circle" variant="bold" size="20" />
                <span>{{ session('status') }}</span>
            </div>
        @endif

        @if($errors->any())
            <div class="notice notice-error" role="alert">
                <div>
                    <strong>{{ $isEn ? 'Changes were not saved. Please check the following fields:' : 'لم تُحفظ التغييرات. يرجى مراجعة الحقول التالية:' }}</strong>
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        @yield('content')
    </div>
</main>

<footer class="admin-footer">
    <div class="admin-container admin-footer-in">
        <div class="admin-footer-user">
            <span class="avatar avatar--sm">{{ $userInitial }}</span>
            <span>{{ $userName }}</span>
            <span class="footer-sep" aria-hidden="true">·</span>
            <span dir="ltr">{{ auth()->user()->email }}</span>
        </div>
        <div class="admin-footer-meta">
            <span>{{ $brandName }}</span>
            <span class="footer-sep" aria-hidden="true">·</span>
            <span dir="ltr">{{ now()->format('Y/m/d') }}</span>
        </div>
    </div>
</footer>
</body>
</html>
