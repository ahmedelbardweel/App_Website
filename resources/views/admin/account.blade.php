@extends('layouts.admin')

@php
    $isEn = app()->getLocale() === 'en';
    $userName = auth()->user()->name ?? ($isEn ? 'Admin' : 'مدير الموقع');
    $userInitial = mb_strtoupper(mb_substr($userName, 0, 1));
@endphp

@section('title', $isEn ? 'Account & Security' : 'الحساب والأمان')

@section('content')
<div class="admin-hero-bar">
    <div>
        <h1>{{ $isEn ? 'Account & Security' : 'الحساب والأمان' }}</h1>
        <p>{{ $isEn ? 'Manage your administrator profile and update your sign-in password.' : 'إدارة بيانات حساب الإدارة وتحديث كلمة المرور.' }}</p>
    </div>
</div>

<div class="account-grid">
    <section class="panel account-summary-card">
        <div class="account-identity">
            <span class="avatar avatar--lg">{{ $userInitial }}</span>
            <div>
                <h2>{{ $userName }}</h2>
                <p dir="ltr">{{ auth()->user()->email }}</p>
            </div>
        </div>

        <div class="stat-list-row">
            <span>{{ $isEn ? 'Role' : 'الصلاحية' }}</span>
            <span class="subtle-tag">{{ $isEn ? 'Active Admin' : 'مدير نشط' }}</span>
        </div>

        <div class="stat-list-row">
            <span>{{ $isEn ? 'Authentication' : 'طريقة التوثيق' }}</span>
            <strong>Supabase Auth</strong>
        </div>

        <div class="info-box" style="margin-bottom:0;">
            <x-icon name="shield-tick" size="17" />
            <p>{{ $isEn ? 'Your website admin access is synced directly with your Wasla app administrator account.' : 'حساب لوحة التحكم مرتبط مباشرة بحساب الأدمن الخاص بك في تطبيق وصلة.' }}</p>
        </div>
    </section>

    <section class="panel account-panel">
        <div class="panel-heading">
            <div>
                <h2>{{ $isEn ? 'Change Password' : 'تغيير كلمة المرور' }}</h2>
                <p>{{ $isEn ? 'Choose a strong password of at least 12 characters.' : 'اختر كلمة مرور قوية لا تقل عن ١٢ حرفًا.' }}</p>
            </div>
            <span class="icon-box icon-box--sm">
                <x-icon name="lock" variant="linear" size="18" />
            </span>
        </div>

        <form method="POST" action="{{ route('admin.password') }}" data-submit-form>
            @csrf
            @method('PUT')

            <label for="current-password">{{ $isEn ? 'Current Password' : 'كلمة المرور الحالية' }}</label>
            <input class="field" id="current-password" name="current_password" type="password" dir="ltr" required autocomplete="current-password">

            <label for="new-password">{{ $isEn ? 'New Password' : 'كلمة المرور الجديدة' }}</label>
            <input class="field" id="new-password" name="password" type="password" dir="ltr" required minlength="12" autocomplete="new-password">
            <small class="muted">{{ $isEn ? 'At least 12 characters including letters and numbers.' : '١٢ حرفًا على الأقل، وتتضمن حروفًا وأرقامًا.' }}</small>

            <label for="password-confirmation">{{ $isEn ? 'Confirm New Password' : 'تأكيد كلمة المرور الجديدة' }}</label>
            <input class="field" id="password-confirmation" name="password_confirmation" type="password" dir="ltr" required minlength="12" autocomplete="new-password">

            <button class="ds-btn ds-btn--primary ds-btn--compact" type="submit" data-submit-button style="margin-top:8px;align-self:flex-start;">
                <x-icon name="check" size="17" />
                <span>{{ $isEn ? 'Update Password' : 'حفظ كلمة المرور' }}</span>
            </button>
        </form>
    </section>
</div>
@endsection
