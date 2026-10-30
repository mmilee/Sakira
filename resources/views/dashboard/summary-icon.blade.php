@php
$summaryIconPaths = [
'gear'=>'M9.5 3h5l.6 2.5 2.1 1.2 2.5-.7 2.5 4.3-1.9 1.8v2.4l1.9 1.8-2.5 4.3-2.5-.7-2.1 1.2-.6 2.5h-5l-.6-2.5-2.1-1.2-2.5.7-2.5-4.3 1.9-1.8v-2.4l-1.9-1.8L4.3 6l2.5.7 2.1-1.2.6-2.5ZM16 13a4 4 0 1 1-8 0 4 4 0 0 1 8 0',
'refresh'=>'M20 7v5h-5M4 17v-5h5M19 12a7 7 0 0 0-12-5L4 10m16 4-3 3A7 7 0 0 1 5 12',
'sasaran'=>'M22 12a10 10 0 1 1-20 0 10 10 0 0 1 20 0ZM18 12a6 6 0 1 1-12 0 6 6 0 0 1 12 0ZM14 12a2 2 0 1 1-4 0 2 2 0 0 1 4 0',
'average'=>'M4 20V10h4v10m2 0V5h4v15m2 0V2h4v18M2 22h20',
'people'=>'M15 7a3 3 0 1 1-6 0 3 3 0 0 1 6 0ZM6 21v-4a6 6 0 0 1 12 0v4M3 20v-3a4 4 0 0 1 3-4m15 7v-3a4 4 0 0 0-3-4',
'coins'=>'M3 6a9 4 0 1 0 18 0 9 4 0 1 0-18 0M3 6v6a9 4 0 0 0 18 0V6M3 12v6a9 4 0 0 0 18 0v-6',
'clipboard'=>'M8 4H5v18h16V4h-3M8 2h10v5H8V2M9 12h8m-8 5h8',
'trend'=>'M3 19l6-8 6 4 7-12M3 21h20M7 11a2 2 0 1 0 4 0 2 2 0 1 0-4 0M13 15a2 2 0 1 0 4 0 2 2 0 1 0-4 0',
'heart'=>'M13 22 3 12C-4 3 9-2 13 6c4-8 17-3 10 6L13 22ZM16 11h5m-2.5-2.5v5',
'ship'=>'M5 10V5h14v5M10 5V2h4v3M3 12l9-4 9 4-3 7H6l-3-7ZM12 8v9M2 22q2-3 5 0 2-3 5 0 2-3 5 0 2-3 5 0',
'ports'=>'M12 6v15M15 4a3 3 0 1 1-6 0 3 3 0 0 1 6 0ZM4 11H1v4m19-4h3v4M2 13a10 10 0 0 0 20 0M8 10h8',
'vehicles'=>'M12 2v20M12 6 3 13v3l9-4 9 4v-3l-9-7M8 22l4-3 4 3',
'goods'=>'m3 7 9-5 9 5v10l-9 5-9-5V7Zm0 0 9 5 9-5M12 12v10M7.5 4.5l9 5',
'environment'=>'M3 21 19 5M5 18C-1 4 12 2 22 2c0 11-3 22-17 16ZM11 13v-5m0 5h5',
'documents'=>'M6 2h9l5 5v15H6V2Zm9 0v6h5M9 12h8m-8 4h8m-8 4h5',
];
$summaryIconKey = $icon ?? 'gear';
@endphp
<svg class="sk-svg" viewBox="0 0 26 26" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="{{ $summaryIconPaths[$summaryIconKey] ?? $summaryIconPaths['gear'] }}"/></svg>
