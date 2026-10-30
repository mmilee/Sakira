<?php
return [
    'enabled' => env('SAKIRA_SHEETS_ENABLED', false),
    'spreadsheet_id' => env('SAKIRA_SHEETS_ID', '1c55KSd-wmiCg2fRHhTdvp9Nhs9d4OSPu5FBDsJLBdgU'),
    'year' => (int) env('SAKIRA_SHEETS_YEAR', 2026),
    'credentials' => env('SAKIRA_SHEETS_CREDENTIALS', storage_path('app/private/sakira-google.json')),
];
