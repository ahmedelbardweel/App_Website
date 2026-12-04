@props(['image' => null, 'label' => 'مساحة لقطة التطبيق', 'phone' => false])
<div {{ $attributes->class(['media-frame', 'phone-frame' => $phone]) }}>
@if($image)
<img class="uploaded-image" src="{{ $image }}" alt="{{ $label }}" width="600" height="1000" loading="lazy">
@else
<div class="empty-media"><span class="empty-icon"><x-icon name="{{ $phone ? 'phone' : 'image' }}" size="32" /></span><span>{{ $label }}</span><small>تُضاف الصورة قريبًا</small></div>
@endif
</div>
