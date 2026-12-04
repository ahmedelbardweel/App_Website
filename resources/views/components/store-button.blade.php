@props(['platform', 'url' => null])
<div class="store-option">
@if($url)<form method="POST" action="{{ route('download', $platform) }}">@csrf @endif
<button type="{{ $url ? 'submit' : 'button' }}" class="store-button" @disabled(!$url) aria-label="{{ $platform === 'apple' ? 'تنزيل من App Store' : 'تنزيل من Google Play' }}{{ !$url ? ' — قريبًا' : '' }}">
<img src="{{ asset('images/'.($platform === 'apple' ? 'app-store.svg' : 'google-play.svg')) }}" alt="{{ $platform === 'apple' ? 'Download on the App Store' : 'Get it on Google Play' }}" width="180" height="54">
</button>
@if($url)</form>@else <span class="store-status">قريبًا على {{ $platform === 'apple' ? 'iOS' : 'Android' }}</span>@endif
</div>
