<?php
/** Bộ biểu tượng SVG nội tuyến (không cần tải thư viện ngoài) */
function icon(string $name, string $class = 'icon'): string
{
    $paths = [
        'endmill' => '<path d="M9 2h6v7H9z"/><path d="M9 9l-1 11 4 2 4-2-1-11"/><path d="M9.5 12l5 2M9 15.5l6 2"/>',
        'drill'   => '<path d="M10 2h4v6h-4z"/><path d="M10 8l2 14 2-14"/><path d="M10.5 11l3 1.5M11 14.5l2 1"/>',
        'tap'     => '<path d="M9 2h6v5H9z"/><path d="M10 7v12l2 3 2-3V7"/><path d="M10 9.5h4M10 12h4M10 14.5h4M10 17h4"/>',
        'insert'  => '<path d="M12 3l8 9-8 9-8-9z"/><circle cx="12" cy="12" r="2.5"/>',
        'holder'  => '<path d="M8 2h8l-1 5H9z"/><path d="M7 7h10v3H7z"/><path d="M9 10h6l-1 8h-4z"/><path d="M11 18h2v4h-2z"/>',
        'caliper' => '<path d="M3 4h18v4H3z"/><path d="M5 8v10l2 2V8M15 8v6l2 2V8"/><path d="M7 4v2M10 4v2M13 4v2M16 4v2M19 4v2"/>',
        'robot'   => '<path d="M5 21h8M7 21v-4h4v4"/><circle cx="9" cy="14.5" r="2.5"/><path d="M8 12.2l2-5M10.6 12.6l1.8-4.4"/><circle cx="12" cy="5.8" r="2.4"/><path d="M14.4 5.2l4.6 1.6v3"/><path d="M16.5 13v-1.6a2.5 2.5 0 015 0V13"/>',
        'camera'  => '<rect x="3" y="5" width="18" height="14" rx="2"/><circle cx="12" cy="12" r="4"/><circle cx="12" cy="12" r="1"/><path d="M6 8h.01M18 8h.01M6 16h.01M18 16h.01"/>',
        'scanner' => '<path d="M3 8V4h4M17 4h4v4M21 16v4h-4M7 20H3v-4"/><path d="M7 8v8M10 8v8M13 8v8M17 8v8"/><path d="M2 12h20"/>',
        'globe'   => '<circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3a14 14 0 010 18M12 3a14 14 0 000 18"/>',
        'gear'    => '<circle cx="12" cy="12" r="3"/><path d="M12 2v3M12 19v3M4.9 4.9l2.1 2.1M17 17l2.1 2.1M2 12h3M19 12h3M4.9 19.1L7 17M17 7l2.1-2.1"/>',
        'truck'   => '<path d="M2 6h11v10H2zM13 9h4l4 4v3h-8z"/><circle cx="6" cy="18" r="2"/><circle cx="17" cy="18" r="2"/>',
        'shield'  => '<path d="M12 2l8 3v6c0 5-3.5 9-8 11-4.5-2-8-6-8-11V5z"/><path d="M8.5 12l2.5 2.5 4.5-5"/>',
        'phone'   => '<path d="M5 3h4l2 5-2.5 1.5a11 11 0 006 6L16 13l5 2v4a2 2 0 01-2 2A17 17 0 013 5a2 2 0 012-2z"/>',
        'mail'    => '<path d="M3 5h18v14H3z"/><path d="M3 6l9 7 9-7"/>',
        'pin'     => '<path d="M12 22s7-7 7-12a7 7 0 10-14 0c0 5 7 12 7 12z"/><circle cx="12" cy="10" r="2.5"/>',
        'clock'   => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
        'menu'    => '<path d="M3 6h18M3 12h18M3 18h18"/>',
        'close'   => '<path d="M5 5l14 14M19 5L5 19"/>',
        'arrow'   => '<path d="M5 12h14M13 6l6 6-6 6"/>',
        'check'   => '<path d="M4 12l5 5L20 6"/>',
        'doc'     => '<path d="M6 2h9l5 5v15H6z"/><path d="M14 2v6h6M9 13h8M9 17h6"/>',
        'facebook'=> '<path d="M14 8h3V4h-3a4 4 0 00-4 4v3H7v4h3v7h4v-7h3l1-4h-4V8.5a.5.5 0 01.5-.5z"/>',
        'chat'    => '<path d="M4 4h16v12H8l-4 4z"/><path d="M8 9h8M8 12h5"/>',
        // Ứng dụng
        'cnc'     => '<rect x="3" y="4" width="18" height="16" rx="2"/><path d="M3 9h18M16.5 13v3.5M6.5 6.5h.01"/><path d="M6 12.5h7V17H6z"/>',
        'pallet'  => '<path d="M3 17.5h18M5 17.5V21M12 17.5V21M19 17.5V21"/><path d="M5 10.5h7v7H5zM12 10.5h7v7h-7zM8.5 3.5h7v7h-7z"/>',
        'weld'    => '<path d="M21 2l-5 5"/><path d="M12.5 7L17 11.5l-3.5 2-3-3z"/><path d="M9 15l-1.5-3M8 16.5H4.5M10.5 14.5L13 16.5"/><path d="M3 20.5h18"/>',
        'nut'     => '<path d="M12 2.5l8.2 4.7v9.6L12 21.5l-8.2-4.7V7.2z"/><circle cx="12" cy="12" r="4"/>',
        'polish'  => '<path d="M12 2.5V7M8.5 7h7v4h-7z"/><path d="M5.5 11h13v4h-13z"/><path d="M3 20.5h18M4 17.5h2M18 17.5h2M11 17.5h2"/>',
        'pick'    => '<path d="M12 2v4.5M6 6.5h12V10H6z"/><path d="M7.5 10v6l2 1.5M16.5 10v6l-2 1.5"/><path d="M10.5 13h3v3h-3z"/><path d="M3 21h18"/>',
        'glue'    => '<path d="M8.5 2h7v5.5l-2.3 3.5h-2.4L8.5 7.5z"/><path d="M12 13.5c1.4 1.6 2 2.4 2 3.3a2 2 0 01-4 0c0-.9.6-1.7 2-3.3z"/><path d="M4 21.5h16"/>',
        'inspect' => '<circle cx="10.5" cy="10.5" r="7"/><path d="M15.7 15.7L21 21M7.4 10.6l2.2 2.2 3.9-4.3"/>',
        'qr'      => '<path d="M3 3h7v7H3zM14 3h7v7h-7zM3 14h7v7H3z"/><path d="M14 14h3v3h-3zM21 14v3M17.5 21H21v-1M14 21h.01M6.5 6.5h.01M17.5 6.5h.01M6.5 17.5h.01"/>',
        'edu'     => '<path d="M1.5 9L12 4l10.5 5L12 14z"/><path d="M6 11.2V16c0 1.6 3 3 6 3s6-1.4 6-3v-4.8M22.5 9v6"/>',
        // Thông số
        'weight'  => '<path d="M6.5 9h11l3 11.5h-17z"/><circle cx="12" cy="5.7" r="3"/>',
        'reach'   => '<path d="M3 5v14M21 5v14M6.5 12h11M9.5 9l-3 3 3 3M14.5 9l3 3-3 3"/>',
        'target'  => '<circle cx="12" cy="12" r="7.5"/><circle cx="12" cy="12" r="2.5"/><path d="M12 1.5v4M12 18.5v4M1.5 12h4M18.5 12h4"/>',
        'speed'   => '<path d="M4.5 18.5a9.5 9.5 0 1115 0"/><path d="M12 14l4.5-5.5"/><circle cx="12" cy="14" r="1.3"/>',
        'light'   => '<circle cx="12" cy="12" r="4"/><path d="M12 2v3M12 19v3M2 12h3M19 12h3M5 5l2 2M17 17l2 2M5 19l2-2M17 7l2-2"/>',
        'plug'    => '<path d="M8 2v5M16 2v5M5.5 7h13v3a6.5 6.5 0 01-13 0zM12 16.5V22"/>',
        'up'      => '<path d="M12 20V5M5.5 11.5L12 5l6.5 6.5"/>',
        'down'    => '<path d="M6 9l6 6 6-6"/>',
    ];
    $p = $paths[$name] ?? $paths['gear'];
    return '<svg class="' . e($class) . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $p . '</svg>';
}
