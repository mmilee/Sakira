<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
@switch($icon)
@case('user')<circle cx="12" cy="7.5" r="3.5"/><path d="M4 21v-3a8 8 0 0 1 16 0v3z"/>@break
@case('lock')<rect x="5" y="10" width="14" height="11" rx="2"/><path d="M8 10V6a4 4 0 0 1 8 0v4M12 14v3"/>@break
@case('eye')<path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/><path data-password-slash d="M3 3l18 18" hidden/>@break
@case('shield')<path d="M12 2 21 6v6c0 5-5 8-9 10-4-2-9-5-9-10V6zM8 12l3 3 5-6"/>@break
@case('target')<circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="5"/><path d="m12 12 9-9M17 3h4v4"/>@break
@case('chart')<path d="M3 21h18M5 18V11h3v7M11 18V7h3v11M17 18V3h3v15"/>@break
@case('report')<path d="M5 2h14v20H5zM8 7h8M8 11h8M8 15h8M8 18h5"/>@break
@case('arrow-left')<path d="M20 12H4m6-6-6 6 6 6"/>@break
@default<path d="M4 12h16m-6-6 6 6-6 6"/>
@endswitch
</svg>
