@php
$icons = [
    'heart' => '<path d="M12 20.5s-7.5-4.6-9.3-9.2C1.4 7.9 3.6 4.5 7 4.5c2.1 0 3.9 1.2 5 3 1.1-1.8 2.9-3 5-3 3.4 0 5.6 3.4 4.3 6.8-1.8 4.6-9.3 9.2-9.3 9.2z"/>',
    'arrow' => '<path d="M4 12h15M13 6l6 6-6 6"/>',
    'left' => '<path d="M20 12H5M11 6l-6 6 6 6"/>',
    'down' => '<path d="M6 9l6 6 6-6"/>',
    'search' => '<circle cx="11" cy="11" r="6.5"/><path d="M16 16l5 5"/>',
    'menu' => '<path d="M3 7h18M3 12h18M3 17h18"/>',
    'alt' => '<circle cx="9" cy="14" r="6"/><path d="M9 8V4h6M20 4v16M17.5 6.5L20 4l2.5 2.5M17.5 17.5L20 20l2.5-2.5"/>',
    'dia' => '<circle cx="12" cy="14" r="6.5"/><circle cx="12" cy="14" r="1.5"/><path d="M5.5 4v3M18.5 4v3M5.5 5.5h13"/>',
    'kg' => '<path d="M6 9h12l2.5 11.5h-17z"/><circle cx="12" cy="6" r="3"/><path d="M9.5 13v5M9.5 15.8l3-2.8M10.6 14.9l2.2 3.1"/>',
    'check' => '<path d="M4 12.5l5 5L20 6.5"/>',
    'mail' => '<path d="M3 6h18v12H3zM3 7l9 7 9-7"/>',
    'clock' => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3.5 2"/>',
    'pin' => '<path d="M12 21s-7-6.5-7-11.5a7 7 0 0114 0C19 14.5 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/>',
];
$size = $size ?? 22;
@endphp
@if(($name ?? '') === 'wa')
<svg class="ic" width="{{ $size }}" height="{{ $size }}" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2.2a9.7 9.7 0 00-8.4 14.6L2.2 21.8l5.2-1.4A9.7 9.7 0 1012 2.2zm0 1.8a7.9 7.9 0 11-4 14.7l-.3-.2-3 .8.8-2.9-.2-.3A7.9 7.9 0 0112 4zM8.6 7.6c-.2 0-.5.1-.7.3-.3.3-.9.9-.9 2.1s.9 2.4 1 2.6c.1.2 1.8 2.8 4.4 3.9 2.2.9 2.6.7 3.1.7.5 0 1.5-.6 1.7-1.2.2-.6.2-1.1.2-1.2-.1-.1-.2-.2-.5-.3l-1.7-.8c-.2-.1-.4-.1-.6.1l-.8 1c-.1.2-.3.2-.5.1-.3-.1-1.1-.4-2-1.3-.8-.7-1.3-1.5-1.4-1.8-.1-.2 0-.4.1-.5l.4-.5.2-.4v-.4l-.8-1.9c-.2-.4-.4-.4-.6-.4z"/></svg>
@else
<svg class="ic" width="{{ $size }}" height="{{ $size }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $icons[$name] ?? '' !!}</svg>
@endif
