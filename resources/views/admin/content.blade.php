@extends('layouts.admin')

@php
    $isEn = app()->getLocale() === 'en';
    $sections = $isEn
        ? [
            'brand' => 'Brand & Logo',
            'support' => 'Technical Support',
            'downloads' => 'Download Links',
            'hero' => 'Hero Section',
            'steps' => 'How It Works',
            'features' => 'App Features',
            'faq' => 'FAQ',
            'footer' => 'Footer',
        ]
        : [
            'brand' => 'الهوية والشعار',
            'support' => 'الدعم الفني',
            'downloads' => 'روابط التنزيل',
            'hero' => 'الواجهة الرئيسية',
            'steps' => 'آلية العمل',
            'features' => 'مزايا التطبيق',
            'faq' => 'الأسئلة الشائعة',
            'footer' => 'التذييل',
        ];

    $labels = $isEn
        ? [
            'name' => 'App Name',
            'tagline' => 'Tagline',
            'logo' => 'Logo Image',
            'eyebrow' => 'Eyebrow',
            'title' => 'Title',
            'highlight' => 'Highlighted Word',
            'description' => 'Description',
            'primary' => 'Primary Button Label',
            'secondary' => 'Secondary Button Label',
            'image' => 'Image',
            'image_caption' => 'Image Caption',
            'button' => 'Button Label',
            'email' => 'Support Email',
            'whatsapp' => 'WhatsApp Number',
            'question' => 'Question',
            'answer' => 'Answer',
            'apple_url' => 'App Store URL',
            'google_url' => 'Google Play URL',
            'android_apk_url' => 'Direct Android APK URL',
            'copyright' => 'Copyright Text',
        ]
        : [
            'name' => 'اسم التطبيق',
            'tagline' => 'عبارة الهوية',
            'logo' => 'الشعار',
            'eyebrow' => 'عبارة تمهيدية',
            'title' => 'العنوان',
            'highlight' => 'الجزء المميز من العنوان',
            'description' => 'الوصف',
            'primary' => 'نص زر التنزيل',
            'secondary' => 'نص الزر الثانوي',
            'image' => 'الصورة',
            'image_caption' => 'تعليق الصورة',
            'button' => 'نص الزر',
            'email' => 'البريد الإلكتروني',
            'whatsapp' => 'رقم الواتساب',
            'question' => 'السؤال',
            'answer' => 'الإجابة',
            'apple_url' => 'رابط App Store',
            'google_url' => 'رابط Google Play',
            'android_apk_url' => 'رابط التنزيل الخارجي للأندرويد (APK)',
            'copyright' => 'نص الحقوق',
        ];
@endphp

@section('title', $isEn ? 'Website Content' : 'محتوى الموقع')

@section('content')
<div class="admin-hero-bar">
    <div>
        <h1>{{ $isEn ? 'Website Content' : 'محتوى الموقع' }}</h1>
        <p>{{ $isEn ? 'Update landing page copy, support contact info, and app store download links.' : 'تعديل نصوص الصفحة الرئيسية وبيانات الدعم الفني وروابط تنزيل التطبيق.' }}</p>
    </div>

    <div class="admin-hero-actions">
        <a class="ds-btn ds-btn--secondary ds-btn--compact" href="{{ route('home') }}" target="_blank" rel="noopener">
            <x-icon name="external" size="16" />
            <span>{{ $isEn ? 'Preview Site' : 'معاينة الموقع' }}</span>
        </a>
    </div>
</div>

<form method="POST" action="{{ route('admin.content.update') }}" enctype="multipart/form-data" class="content-editor" data-submit-form>
    @csrf
    @method('PUT')

    <aside class="editor-navigation" aria-label="{{ $isEn ? 'Content sections' : 'أقسام المحتوى' }}">
        <span class="editor-nav-title">{{ $isEn ? 'Sections' : 'الأقسام' }}</span>
        @foreach($sections as $key => $label)
            <a href="#section-{{ $key }}">{{ $label }}</a>
        @endforeach
    </aside>

    <div class="editor-sections">
        @foreach($sections as $section => $title)
            <section class="panel editor-section" id="section-{{ $section }}">
                <div class="panel-heading">
                    <div>
                        <h2>{{ $title }}</h2>
                    </div>
                </div>

                @if($section === 'downloads')
                    <div class="info-box">
                        <x-icon name="info" size="17" />
                        <p>{{ $isEn ? 'Add official App Store / Google Play links or any HTTPS direct Android APK URL (e.g. GitHub Releases, Google Drive, or Supabase Storage) to activate buttons and track clicks.' : 'أضف الروابط الرسمية لمتجري App Store و Google Play، أو أي رابط HTTPS مباشر لملف الأندرويد (APK) من GitHub أو Google Drive أو Supabase Storage لتفعيل الأزرار وتتبّع النقرات.' }}</p>
                    </div>
                @endif

                <div class="editor-fields">
                    @foreach(\Illuminate\Support\Arr::dot($content[$section]) as $key => $value)
                        @php
                            $path = $section.'.'.$key;
                            $last = last(explode('.', $key));
                            $field = str_replace('.', '_', $path);
                            $isImage = in_array($last, ['image', 'logo'], true);
                            $name = 'content['.$section.']['.str_replace('.', '][', $key).']';
                            $isLong = in_array($last, ['description', 'answer'], true);
                            $label = $labels[$last] ?? $last;
                            if (str_starts_with($key, 'items.')) {
                                $label .= ' · '.((int) explode('.', $key)[1] + 1);
                            }
                        @endphp

                        <div @class(['editor-field', 'editor-field--wide' => $isLong || $isImage])>
                            <label for="{{ $field }}">{{ $label }}</label>

                            @if($isImage)
                                @if($value)
                                    <img class="upload-preview" src="{{ $value }}" alt="{{ $label }}">
                                    <label class="checkbox-label">
                                        <input type="checkbox" name="remove[{{ $field }}]" value="1">
                                        <span>{{ $isEn ? 'Remove current image' : 'إزالة الصورة الحالية' }}</span>
                                    </label>
                                @endif
                                <input class="field file-field" type="file" id="{{ $field }}" name="uploads[{{ $field }}]" accept="image/png,image/jpeg,image/webp,image/avif">
                                <small>{{ $isEn ? 'PNG, JPG, WebP, or AVIF up to 5 MB. Leave empty to keep current.' : 'PNG أو JPG أو WebP أو AVIF حتى ٥ ميجابايت. اتركه فارغًا للحفاظ على الحالي.' }}</small>
                            @elseif($isLong)
                                <textarea class="field" id="{{ $field }}" name="{{ $name }}" rows="3" maxlength="2000" required>{{ old('content.'.$path, $value) }}</textarea>
                            @else
                                <input
                                    class="field"
                                    id="{{ $field }}"
                                    name="{{ $name }}"
                                    value="{{ old('content.'.$path, $value) }}"
                                    type="{{ str_ends_with($last, '_url') ? 'url' : ($last === 'email' ? 'email' : ($last === 'whatsapp' ? 'tel' : 'text')) }}"
                                    @if(str_ends_with($last, '_url') || $last === 'email' || $last === 'whatsapp') dir="ltr" @else required @endif
                                    maxlength="{{ str_ends_with($last, '_url') ? 2048 : ($last === 'whatsapp' ? 30 : 250) }}"
                                >
                            @endif

                            @error('content.'.$path)
                                <small class="field-message--error">{{ $message }}</small>
                            @enderror
                            @error('uploads.'.$field)
                                <small class="field-message--error">{{ $message }}</small>
                            @enderror
                        </div>
                    @endforeach
                </div>
            </section>
        @endforeach

        <div class="editor-save-bar">
            <span>{{ $isEn ? 'Changes go live immediately after saving.' : 'تُطبّق التغييرات على الموقع فور الحفظ.' }}</span>
            <button class="ds-btn ds-btn--primary ds-btn--compact" type="submit" data-submit-button>
                <x-icon name="check" size="17" />
                <span>{{ $isEn ? 'Save & Publish' : 'حفظ ونشر التغييرات' }}</span>
            </button>
        </div>
    </div>
</form>
@endsection
