@php
    $paths = [
        'drop' => '<path d="M12 2S5 9 5 14a7 7 0 0 0 14 0c0-5-7-12-7-12Z"/><path d="M9 15a3 3 0 0 0 3 3"/>',
        'branch' => '<circle cx="6" cy="5" r="2"/><circle cx="18" cy="5" r="2"/><circle cx="12" cy="19" r="2"/><path d="M6 7v3c0 2 2 3 4 3h2m6-6v3c0 2-2 3-4 3h-2v4"/>',
        'pulse' => '<path d="M3 12h4l2-5 4 10 2-5h6"/>',
        'leaf' => '<path d="M20 4C12 4 5 8 5 15c0 3 2 5 5 5 7 0 10-8 10-16Z"/><path d="M4 21c3-6 7-9 13-12"/>',
        'test' => '<path d="M9 3h6M10 3v6l-5 9a2 2 0 0 0 2 3h10a2 2 0 0 0 2-3l-5-9V3"/><path d="M8 15h8"/>',
        'book' => '<path d="M4 5a3 3 0 0 1 3-2h5v18H7a3 3 0 0 0-3 2V5Zm16 0a3 3 0 0 0-3-2h-5v18h5a3 3 0 0 1 3 2V5Z"/>',
    ];
@endphp
<svg viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">{!! $paths[$name] ?? $paths['drop'] !!}</svg>
