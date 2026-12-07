@extends('layouts.site')
@section('content')
@php
    $isEn = app()->getLocale() === 'en';
    $appScreens = [
        ['id' => '01', 'ar' => 'شاشة البداية', 'en' => 'Splash Screen'],
        ['id' => '02', 'ar' => 'الرئيسية', 'en' => 'Home'],
        ['id' => '03', 'ar' => 'المنتجات', 'en' => 'Products'],
        ['id' => '04', 'ar' => 'العروض', 'en' => 'Offers'],
        ['id' => '05', 'ar' => 'تفاصيل المنتج', 'en' => 'Product Details'],
        ['id' => '06', 'ar' => 'خيارات المقاس واللون', 'en' => 'Size & Color Options'],
        ['id' => '07', 'ar' => 'سلة المشتريات', 'en' => 'Shopping Cart'],
        ['id' => '08', 'ar' => 'إتمام الطلب', 'en' => 'Checkout'],
        ['id' => '09', 'ar' => 'طلباتي', 'en' => 'My Orders'],
        ['id' => '10', 'ar' => 'تتبّع الطلب', 'en' => 'Order Tracking'],
        ['id' => '11', 'ar' => 'الإشعارات', 'en' => 'Notifications'],
    ];
@endphp

<!-- 1. Hero (Full 100% Height: Headline Top, Gliding iPhones Middle, Copy & Store Buttons Bottom) -->
<section class="ds-hero" id="download">
    <div class="container">
        @php
            $brandHighlight = $content['hero']['highlight'];
            $heroPhrases = $isEn
                ? [
                    ['title' => $content['hero']['title'], 'highlight' => $brandHighlight],
                    ['title' => 'Try outfits virtually before buying on', 'highlight' => $brandHighlight],
                    ['title' => 'Shop local fashion stores easily on', 'highlight' => $brandHighlight],
                    ['title' => 'Find your perfect fit and style with', 'highlight' => $brandHighlight],
                ]
                : [
                    ['title' => $content['hero']['title'], 'highlight' => $brandHighlight],
                    ['title' => 'جرّب ملابسك افتراضيًا قبل الشراء في', 'highlight' => $brandHighlight],
                    ['title' => 'تسوّق أحدث الأزياء من متاجرك القريبة في', 'highlight' => $brandHighlight],
                    ['title' => 'اختر مقاسك وإطلالتك بكل ثقة مع', 'highlight' => $brandHighlight],
                ];
            $longestPhrase = collect($heroPhrases)->sortByDesc(fn (array $p) => mb_strlen($p['title'].' '.$p['highlight']))->first();
        @endphp
        <div class="hero-center hero-head">
            <h1
                class="hero-typewriter"
                data-typewriter
                data-phrases="{{ json_encode($heroPhrases, JSON_UNESCAPED_UNICODE) }}"
            >
                <span class="hero-typewriter-ghost">
                    {{ $longestPhrase['title'] }}
                    <span class="text-primary">{{ $longestPhrase['highlight'] }}</span>
                </span>
                <span class="hero-typewriter-live" aria-hidden="true">
                    <span data-tw-title></span><span class="text-primary" data-tw-highlight></span>
                </span>
            </h1>
        </div>
    </div>

    <div class="hero-marquee" aria-label="{{ $isEn ? 'Wasla app screens' : 'شاشات تطبيق وصلة' }}">
        <div class="hero-marquee-track">
            @for($pass = 0; $pass < 2; $pass++)
                <div class="hero-marquee-group" @if($pass === 1) aria-hidden="true" @endif>
                    @foreach($appScreens as $screen)
                        <div class="iphone-frame">
                            <div class="iphone-screen">
                                <span class="dynamic-island" aria-hidden="true"></span>
                                <img
                                    src="{{ asset('images/screens/men/'.$screen['id'].'.webp') }}"
                                    data-men-src="{{ asset('images/screens/men/'.$screen['id'].'.webp') }}"
                                    data-women-src="{{ asset('images/screens/women/'.$screen['id'].'.webp') }}"
                                    alt="{{ $pass === 0 ? ($isEn ? 'Wasla — '.$screen['en'] : 'تطبيق وصلة — '.$screen['ar']) : '' }}"
                                    width="360"
                                    height="781"
                                    loading="eager"
                                    @if($pass === 0 && $loop->index < 3)
                                        fetchpriority="high"
                                    @endif
                                    decoding="async"
                                >
                            </div>
                        </div>
                    @endforeach
                </div>
            @endfor
        </div>
    </div>

    <div class="container">
        <div class="hero-center">
            <p class="hero-lead">{{ $content['hero']['description'] }}</p>

            @php
                $appleUrl = trim((string) ($content['downloads']['apple_url'] ?? ''));
                $googleUrl = trim((string) ($content['downloads']['google_url'] ?? ''));
                $androidApkUrl = trim((string) ($content['downloads']['android_apk_url'] ?? ''));
            @endphp
            <div class="store-row hero-stores">
                @if($appleUrl !== '')
                    <form method="POST" action="{{ route('download', 'apple') }}">@csrf
                        <button type="submit" class="store-pill">
                            <x-icon name="apple" variant="brand" size="22" />
                            <b>App Store</b>
                        </button>
                    </form>
                @else
                    <button
                        type="button"
                        class="store-pill"
                        data-snackbar-trigger
                        data-snackbar-message="{{ $isEn ? 'App Store download will be available in your country soon.' : 'قريبًا سيتاح التنزيل عبر App Store في بلدك.' }}"
                        aria-label="App Store"
                    >
                        <x-icon name="apple" variant="brand" size="22" />
                        <b>App Store</b>
                    </button>
                @endif

                @if($googleUrl !== '')
                    <form method="POST" action="{{ route('download', 'google') }}">@csrf
                        <button type="submit" class="store-pill">
                            <x-icon name="google-play" variant="brand" size="20" />
                            <b>Google Play</b>
                        </button>
                    </form>
                @else
                    <button
                        type="button"
                        class="store-pill"
                        data-snackbar-trigger
                        data-snackbar-message="{{ $isEn ? 'Google Play download will be available in your country soon.' : 'قريبًا سيتاح التنزيل عبر Google Play في بلدك.' }}"
                        aria-label="Google Play"
                    >
                        <x-icon name="google-play" variant="brand" size="20" />
                        <b>Google Play</b>
                    </button>
                @endif

                @if($androidApkUrl !== '')
                    <form method="POST" action="{{ route('download', 'android_apk') }}">@csrf
                        <button type="submit" class="store-pill store-pill--apk">
                            <x-icon name="android" variant="brand" size="20" />
                            <b>{{ $isEn ? 'Android APK' : 'تنزيل مباشر APK' }}</b>
                        </button>
                    </form>
                @else
                    <button
                        type="button"
                        class="store-pill store-pill--apk"
                        data-snackbar-trigger
                        data-snackbar-message="{{ $isEn ? 'Direct Android APK download will be available in your country soon.' : 'قريبًا سيتاح التنزيل المباشر (APK) في بلدك.' }}"
                        aria-label="{{ $isEn ? 'Direct Android APK Download' : 'تنزيل مباشر للأندرويد APK' }}"
                    >
                        <x-icon name="android" variant="brand" size="20" />
                        <b>{{ $isEn ? 'Android APK' : 'تنزيل مباشر APK' }}</b>
                    </button>
                @endif
            </div>
        </div>
    </div>

    <x-brands-marquee />
</section>

<!-- 2. How It Works (3 Formal Steps) -->
<section class="ds-section ds-section--subtle" id="steps">
    <div class="container">
        <div class="ds-section-head">
            <h2>{{ $content['steps']['title'] }}</h2>
        </div>

        <div class="steps-grid">
            @foreach($content['steps']['items'] as $item)
                <article class="ds-card step-card">
                    <span class="step-index">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                    <h3>{{ $item['title'] }}</h3>
                    <p>{{ $item['description'] }}</p>
                </article>
            @endforeach
        </div>
    </div>
</section>

<!-- 3. Core Capabilities (Clean 3x2 Grid) -->
<section class="ds-section" id="features">
    <div class="container">
        <div class="ds-section-head">
            <h2>{{ $content['features']['title'] }}</h2>
            <p>{{ $content['features']['description'] }}</p>
        </div>

        @php
            $featureIcons = ['tryon', 'location', 'magic-star', 'compare', 'bag', 'wallet'];
        @endphp
        <div class="features-grid">
            @foreach($content['features']['items'] as $item)
                <article class="ds-card feature-card">
                    <span class="icon-box">
                        <x-icon :name="$featureIcons[$loop->index % count($featureIcons)]" variant="linear" size="22" />
                    </span>
                    <h3>{{ $item['title'] }}</h3>
                    <p>{{ $item['description'] }}</p>
                </article>
            @endforeach
        </div>
    </div>
</section>

<!-- 4. FAQ -->
<section class="ds-section ds-section--subtle" id="faq">
    <div class="container">
        <div class="ds-section-head">
            <h2>{{ $content['faq']['title'] }}</h2>
        </div>

        <div class="faq-stack">
            @foreach($content['faq']['items'] as $item)
                <details class="faq-item" @if($loop->first) open @endif>
                    <summary>
                        <span>{{ $item['question'] }}</span>
                        <span class="faq-toggle" aria-hidden="true">
                            <x-icon name="plus" variant="linear" size="18" />
                        </span>
                    </summary>
                    <div class="faq-body">{{ $item['answer'] }}</div>
                </details>
            @endforeach
        </div>
    </div>
</section>
@endsection
