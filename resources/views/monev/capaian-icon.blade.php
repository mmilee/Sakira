@php
$ykPaths = [
'calendar'=>'M7 2v4m10-4v4M3 10h18M5 4h14a2 2 0 0 1 2 2v14H3V6a2 2 0 0 1 2-2ZM7 14h3m4 0h3m-10 4h3',
'gear'=>'m9 3 .6-2h4.8l.6 2 2.4 1.4 2.1-.5 2.4 4.2-1.5 1.5v2.8l1.5 1.5-2.4 4.2-2.1-.5L15 19l-.6 2H9.6L9 19l-2.4-1.4-2.1.5-2.4-4.2 1.5-1.5V9.6L2.1 8.1l2.4-4.2 2.1.5L9 3ZM16 11a4 4 0 1 1-8 0 4 4 0 0 1 8 0',
'report'=>'M5 2h10l5 5v15H5V2Zm10 0v6h5M8 18h9m-9-4 3-3 3 2 3-3',
'arrow'=>'M5 19 19 5M8 5h11v11',
'chevron'=>'m9 5 7 7-7 7',
'clock'=>'M22 12a10 10 0 1 1-20 0 10 10 0 0 1 20 0ZM12 2v10h10',
'chart'=>'M4 21V12h4v9m2 0V7h4v14m2 0V2h4v19M2 23h20',
'shield'=>'m12 2 9 4v6c0 5-9 10-9 10S3 17 3 12V6l9-4Zm-4 9 3 3 5-6',
'book'=>'M12 5C8 2 4 3 2 4v16c3-2 6-2 10 0 4-2 7-2 10 0V4c-2-1-6-2-10 1Zm0 0v15',
'plus'=>'M12 4v16M4 12h16',
'edit'=>'m16 4 4 4M4 20l4-.8L19 8a2.1 2.1 0 0 0-3-3L5 16l-1 4Z',
'home'=>'m3 10 9-8 9 8M5 8v13h5v-7h4v7h5V8',
];
@endphp
<svg class="yk-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="{{ $ykPaths[$ykIcon ?? 'calendar'] ?? $ykPaths['calendar'] }}"/></svg>
