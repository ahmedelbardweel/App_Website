@php
    $isEn = app()->getLocale() === 'en';
    $brandName = $content['brand']['name'] ?? ($isEn ? 'Wasla' : 'وصلة');
    $metaDescription = $content['hero']['description'] ?? ($isEn ? 'Download the Wasla app to explore local fashion shops and preview outfits virtually.' : 'تطبيق أزياء متكامل يجمع المتاجر المحلية والتجربة الافتراضية على هاتفك.');
    $ogImage = asset('images/logo-men-light.png');
    $supportEmail = $content['support']['email'] ?? config('landing.support.email', 'brdweelahmed@gmail.com');
    $supportSubject = $isEn
        ? 'Technical Support Request — Wasla App'
        : 'طلب دعم فني — تطبيق وصلة';
    $supportBody = $isEn
        ? "Hello Wasla Support Team,\n\nI need help with:\n[Write your issue or question here]\n\nDevice (Android / iOS): \n\nThank you."
        : "مرحبًا فريق الدعم الفني في تطبيق وصلة،\n\nأحتاج للمساعدة بخصوص:\n[اكتب مشكلتك أو استفسارك هنا]\n\nنوع الجهاز (أندرويد / آيفون): \n\nشكرًا لكم.";
    $supportMailto = $supportEmail
        ? 'mailto:' . $supportEmail . '?subject=' . rawurlencode($supportSubject) . '&body=' . rawurlencode($supportBody)
        : '#';
@endphp
<!DOCTYPE html>
<html lang="{{ $isEn ? 'en' : 'ar' }}" dir="{{ $isEn ? 'ltr' : 'rtl' }}" data-theme="light" data-brand="men">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#2563EB">
    <title>@yield('title', $brandName)</title>
    <meta name="description" content="{{ $metaDescription }}">
    <meta name="robots" content="index,follow">
    <link rel="canonical" href="{{ url()->current() }}">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ $brandName }}">
    <meta property="og:title" content="@yield('title', $brandName)">
    <meta property="og:description" content="{{ $metaDescription }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ $ogImage }}">
    <meta property="og:locale" content="{{ $isEn ? 'en_US' : 'ar_AR' }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('title', $brandName)">
    <meta name="twitter:description" content="{{ $metaDescription }}">
    <meta name="twitter:image" content="{{ $ogImage }}">
    <link rel="icon" id="app-favicon" href="{{ asset('images/logo-men-light.png') }}"
        data-men-icon="{{ asset('images/logo-men-light.png') }}"
        data-women-icon="{{ asset('images/logo-women-light.png') }}" type="image/png">
    <script type="application/ld+json">
        {!! json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'SoftwareApplication',
    'name' => $brandName,
    'applicationCategory' => 'ShoppingApplication',
    'operatingSystem' => 'iOS, Android',
    'description' => $metaDescription,
    'url' => url('/'),
    'offers' => [
        '@type' => 'Offer',
        'price' => '0',
        'priceCurrency' => 'USD',
    ],
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}
    </script>
    <script>
        try {
            const t = localStorage.getItem('wasla-theme');
            const b = localStorage.getItem('wasla-brand');
            if (t === 'dark' || t === 'light') document.documentElement.dataset.theme = t;
            if (b === 'men' || b === 'women') document.documentElement.dataset.brand = b;
            if (sessionStorage.getItem('wasla-promo-closed') === '1') document.documentElement.classList.add('promo-dismissed');
        } catch (e) { }
    </script>
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="has-promo-bar">
    <a class="skip-link" href="#main">{{ $isEn ? 'Skip to content' : 'انتقل إلى المحتوى' }}</a>

    <div class="promo-bar" role="region" aria-label="{{ $isEn ? 'Technical support' : 'الدعم الفني' }}" data-promo-bar>
        <div class="promo-bar-in">
            <span
                class="promo-bar-text">{{ $isEn ? 'Need help? Click "Email Support" to open a pre-filled email — just write your message and hit send.' : 'تواجه مشكلة أو لديك استفسار؟ اضغط على «راسل الدعم» لتفتح لك رسالة بريد جاهزة — أضف تفاصيلك وأرسلها فورًا.' }}</span>
            <div class="promo-bar-actions">
                <a href="{{ $supportMailto }}" class="promo-bar-cta" title="{{ $supportEmail }}">
                    <x-icon name="mail" variant="linear" size="13" />
                    <span>{{ $isEn ? 'Email Support' : 'راسل الدعم' }}</span>
                </a>
                <button type="button" class="promo-bar-close" data-promo-close
                    aria-label="{{ $isEn ? 'Close bar' : 'إغلاق الشريط' }}">
                    <x-icon name="close" variant="linear" size="14" />
                </button>
            </div>
        </div>
    </div>

    <header class="appbar">
        <div class="container appbar-in">
            <a class="appbar-brand" href="{{ route('home') }}"
                aria-label="{{ $brandName }} — {{ $isEn ? 'Home' : 'الصفحة الرئيسية' }}">
                @if(!empty($content['brand']['logo']))
                    <img src="{{ $content['brand']['logo'] }}" alt="{{ $brandName }}" class="brand-logo-img">
                @else
                    <img class="wasla-logo-img" src="{{ asset('images/logo-men-light.png') }}"
                        data-logo-men-light="{{ asset('images/logo-men-light.png') }}"
                        data-logo-men-dark="{{ asset('images/logo-men-dark.png') }}"
                        data-logo-women-light="{{ asset('images/logo-women-light.png') }}"
                        data-logo-women-dark="{{ asset('images/logo-women-dark.png') }}" alt="" width="38" height="29">
                    <span class="brand-name">{{ $brandName }}</span>
                @endif
            </a>

            <nav class="appbar-nav" aria-label="{{ $isEn ? 'Primary navigation' : 'القائمة الرئيسية' }}">
                <a href="{{ route('home') }}#steps">{{ $isEn ? 'How It Works' : 'آلية العمل' }}</a>
                <a href="{{ route('home') }}#features">{{ $isEn ? 'Features' : 'المزايا' }}</a>
                <a href="{{ route('home') }}#faq">{{ $isEn ? 'FAQ' : 'الأسئلة الشائعة' }}</a>
            </nav>

            <div class="appbar-actions">
                <div class="brand-switch" role="group" aria-label="{{ $isEn ? 'Brand style' : 'نمط الهوية' }}">
                    <button type="button" class="brand-switch-btn is-active" data-brand-toggle="men"
                        aria-pressed="true">
                        <span class="swatch swatch--men" aria-hidden="true"></span>{{ $isEn ? 'Men' : 'رجالي' }}
                    </button>
                    <button type="button" class="brand-switch-btn" data-brand-toggle="women" aria-pressed="false">
                        <span class="swatch swatch--women" aria-hidden="true"></span>{{ $isEn ? 'Women' : 'نسائي' }}
                    </button>
                </div>

                <a href="{{ route('locale.switch', $isEn ? 'ar' : 'en') }}" class="lang-btn"
                    aria-label="{{ $isEn ? 'التبديل إلى العربية' : 'Switch to English' }}"
                    title="{{ $isEn ? 'العربية' : 'English' }}">
                    {{ $isEn ? 'عربي' : 'EN' }}
                </a>

                <button type="button" class="circle-btn theme-toggle" data-theme-toggle
                    aria-label="{{ $isEn ? 'Toggle theme' : 'تبديل المظهر' }}"
                    title="{{ $isEn ? 'Light / Dark mode' : 'تبديل الوضع النهاري والليلي' }}">
                    <span class="moon-icon"><x-icon name="moon" variant="linear" size="18" /></span>
                    <span class="sun-icon"><x-icon name="sun" variant="linear" size="18" /></span>
                </button>

                <button class="circle-btn appbar-burger" type="button" data-menu-toggle aria-expanded="false"
                    aria-controls="mobile-menu" aria-label="{{ $isEn ? 'Menu' : 'القائمة' }}">
                    <x-icon name="menu" variant="linear" size="18" />
                </button>
            </div>
        </div>

        <nav class="mobile-nav" id="mobile-menu" aria-label="{{ $isEn ? 'Mobile menu' : 'قائمة الهاتف' }}" hidden>
            <div class="mobile-brand-row">
                <span>{{ $isEn ? 'Brand style' : 'نمط الهوية' }}</span>
                <div class="brand-switch" role="group" aria-label="{{ $isEn ? 'Brand style' : 'نمط الهوية' }}">
                    <button type="button" class="brand-switch-btn is-active" data-brand-toggle="men"
                        aria-pressed="true">
                        <span class="swatch swatch--men" aria-hidden="true"></span>{{ $isEn ? 'Men' : 'رجالي' }}
                    </button>
                    <button type="button" class="brand-switch-btn" data-brand-toggle="women" aria-pressed="false">
                        <span class="swatch swatch--women" aria-hidden="true"></span>{{ $isEn ? 'Women' : 'نسائي' }}
                    </button>
                </div>
            </div>
            <a href="{{ route('home') }}#steps">{{ $isEn ? 'How It Works' : 'آلية العمل' }}</a>
            <a href="{{ route('home') }}#features">{{ $isEn ? 'Features' : 'المزايا' }}</a>
            <a href="{{ route('home') }}#faq">{{ $isEn ? 'FAQ' : 'الأسئلة الشائعة' }}</a>
        </nav>
    </header>

    <main id="main">@yield('content')</main>

    <footer class="site-footer">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-brand-col">
                    <a class="appbar-brand" href="{{ route('home') }}"
                        aria-label="{{ $brandName }} — {{ $isEn ? 'Home' : 'الصفحة الرئيسية' }}">
                        <img class="wasla-logo-img" src="{{ asset('images/logo-white.png') }}" alt="" width="38"
                            height="29" loading="lazy">
                        <span class="brand-name">{{ $brandName }}</span>
                    </a>
                    <p class="footer-about">
                        {{ $content['footer']['description'] ?? ($isEn ? 'A complete fashion shopping app bringing local stores and virtual try-on together in one clean mobile experience.' : 'تطبيق أزياء متكامل يجمع المتاجر المحلية والتجربة الافتراضية في تجربة عربية منظّمة وموثوقة على هاتفك.') }}
                    </p>
                </div>
                <div>
                    <h2 class="footer-heading">{{ $isEn ? 'App' : 'التطبيق' }}</h2>
                    <ul>
                        <li><a href="{{ route('home') }}#download">{{ $isEn ? 'Download App' : 'تحميل التطبيق' }}</a>
                        </li>
                        <li><a href="{{ route('home') }}#steps">{{ $isEn ? 'How It Works' : 'آلية العمل' }}</a></li>
                        <li><a href="{{ route('home') }}#features">{{ $isEn ? 'Features' : 'مزايا التطبيق' }}</a></li>
                        <li><a href="{{ route('home') }}#faq">{{ $isEn ? 'FAQ' : 'الأسئلة الشائعة' }}</a></li>
                    </ul>
                </div>
                <div>
                    <h2 class="footer-heading">{{ $isEn ? 'Technical Support' : 'الدعم الفني' }}</h2>
                    @php
                        $supportWhatsapp = $content['support']['whatsapp'] ?? config('landing.support.whatsapp');
                        $whatsappDigits = $supportWhatsapp ? preg_replace('/\D+/', '', $supportWhatsapp) : null;
                    @endphp
                    <ul>
                        @if($supportEmail)
                            <li>
                                <a href="{{ $supportMailto }}" class="footer-contact-link">
                                    <x-icon name="mail" variant="linear" size="15" />
                                    <span dir="ltr">{{ $supportEmail }}</span>
                                </a>
                            </li>
                        @endif
                        @if($supportWhatsapp && $whatsappDigits)
                            <li>
                                <a href="https://wa.me/{{ $whatsappDigits }}" target="_blank" rel="noopener"
                                    class="footer-contact-link">
                                    <x-icon name="messages" variant="linear" size="15" />
                                    <span dir="ltr">{{ $supportWhatsapp }}</span>
                                </a>
                            </li>
                        @endif
                        <li><a href="{{ route('privacy') }}">{{ $isEn ? 'Privacy Policy' : 'سياسة الخصوصية' }}</a></li>
                        <li><a href="{{ route('login') }}">{{ $isEn ? 'Admin Login' : 'تسجيل دخول الإدارة' }}</a></li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <span>© {{ date('Y') }}
                    {{ $content['footer']['copyright'] ?? ($isEn ? 'Wasla. All rights reserved.' : 'وصلة. جميع الحقوق محفوظة.') }}</span>
                <span>{{ $content['brand']['tagline'] ?? ($isEn ? 'Fashion Shopping & Virtual Try-On App' : 'تطبيق الأزياء والتجربة الافتراضية') }}</span>
            </div>
        </div>
    </footer>

    <div class="ds-snackbar" role="status" aria-live="polite" aria-atomic="true" data-snackbar hidden>
        <span class="ds-snackbar-icon" aria-hidden="true">
            <x-icon name="info" variant="linear" size="18" />
        </span>
        <span class="ds-snackbar-text" data-snackbar-text></span>
        <button type="button" class="ds-snackbar-close" data-snackbar-close aria-label="{{ $isEn ? 'Close notification' : 'إغلاق الإشعار' }}">
            <x-icon name="close" variant="linear" size="14" />
        </button>
    </div>
</body>

</html>