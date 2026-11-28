@props(['label', 'title', 'size' => 'text-xl'])

<div {{ $attributes->class('flex items-start justify-between gap-2') }}>
    <div>
        <span class="system-label">[ {{ $label }} ]</span>
        <h4 class="system-title {{ $size }}">{{ $title }}</h4>
    </div>
    {{ $slot }}
</div>
