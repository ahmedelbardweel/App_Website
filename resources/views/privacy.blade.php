@extends('layouts.site')
@php $isEn = app()->getLocale() === 'en'; @endphp
@section('title', $isEn ? 'Privacy Policy — Wasla' : 'خصوصية الموقع — وصلة')
@section('content')
<section class="section">
    <article class="container reading">
        @if($isEn)
            <p class="eyebrow">Privacy Policy</p>
            <h1>Less data. Clearer transparency.</h1>
            <p>This website records basic page views and store download link clicks to improve the Wasla experience. Clicking a store link does not indicate that the app was installed.</p>
            <h2>What we record</h2>
            <p>Device type, referring domain (without full URL paths), campaign UTM parameters when present, and event timestamps. We use a random browser identifier stored in a cookie to estimate unique visitors and store only its cryptographic hash. IP addresses are not stored in our analytics table.</p>
            <h2>Cookies &amp; preferences</h2>
            <p>We use a session cookie for security, a language preference cookie, and a visitor identifier cookie. Theme and brand style preferences are saved locally on your device.</p>
            <h2>Scope of this page</h2>
            <p>This policy covers the Wasla website. Data handled inside the mobile application and app stores is governed by the privacy terms published within the app.</p>
            <a class="button button--secondary" href="{{ route('home') }}">Back to Wasla</a>
        @else
            <p class="eyebrow">خصوصية الموقع</p>
            <h1>بيانات أقل. صورة أوضح.</h1>
            <p>يسجل هذا الموقع مشاهدات الصفحات ونقرات الانتقال إلى المتاجر لتحسين تجربة وصلة. لا تعني نقرة التنزيل أن التطبيق قد تم تثبيته.</p>
            <h2>ما الذي نسجله؟</h2>
            <p>نوع الجهاز، واسم موقع الإحالة دون مسار الرابط، ومعلمات الحملات التسويقية عند وجودها، وتوقيت الحدث. نستخدم معرّف متصفح عشوائيًا محفوظًا في ملف تعريف ارتباط لحساب الزوار التقريبي، ونخزّن بصمته المشفّرة بدل المعرّف الأصلي. لا نخزن عنوان IP ضمن جدول الإحصائيات.</p>
            <h2>ملفات تعريف الارتباط</h2>
            <p>يستخدم الموقع ملف جلسة للحماية وتشغيل النماذج، وملف حفظ اللغة، ومعرّف زائر لمدة سنة. يُحفظ اختيار المظهر والنمط محليًا على جهازك.</p>
            <h2>نطاق هذه الصفحة</h2>
            <p>توضح هذه الصفحة سلوك موقع وصلة الحالي. بيانات تطبيق الهاتف وسياسات متاجر التطبيقات تخضع للسياسات التي تُنشر مع التطبيق.</p>
            <a class="button button--secondary" href="{{ route('home') }}">العودة إلى وصلة</a>
        @endif
    </article>
</section>
@endsection
