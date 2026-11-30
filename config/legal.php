<?php

/*
|--------------------------------------------------------------------------
| LEGAL – Angaben für Impressum & Datenschutzerklärung
|--------------------------------------------------------------------------
|
| Alle Werte werden über die .env gepflegt (LEGAL_*). Vor dem Go-Live
| müssen die Platzhalter durch echte Angaben ersetzt werden.
|
*/

return [
    'company' => env('LEGAL_COMPANY', '[LEGAL_COMPANY]'),
    'owner' => env('LEGAL_OWNER', '[LEGAL_OWNER]'),
    'street' => env('LEGAL_STREET', '[LEGAL_STREET]'),
    'zip_city' => env('LEGAL_ZIP_CITY', '[LEGAL_ZIP_CITY]'),
    'country' => env('LEGAL_COUNTRY', 'Deutschland'),
    'email' => env('LEGAL_EMAIL', '[LEGAL_EMAIL]'),
    'phone' => env('LEGAL_PHONE'),
    'vat_id' => env('LEGAL_VAT_ID'),
    'responsible_content' => env('LEGAL_RESPONSIBLE_CONTENT', '[LEGAL_RESPONSIBLE_CONTENT]'),
    'hoster' => env('LEGAL_HOSTER', '[LEGAL_HOSTER]'),
];
