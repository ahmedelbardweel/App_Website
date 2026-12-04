@props(['content' => null])
<a class="brand" href="{{ route('home') }}" aria-label="وصلة، الصفحة الرئيسية">
@if($content && $content['brand']['logo'])
<img src="{{ $content['brand']['logo'] }}" alt="{{ $content['brand']['name'] }}" width="110" height="40">
@else
<span class="wordmark">{{ $content['brand']['name'] ?? 'وصلة' }}<span class="brand-dot">.</span></span>
@endif
</a>
