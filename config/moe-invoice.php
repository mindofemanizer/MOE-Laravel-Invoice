<?php

return [
    'prefix' => env('INVOICE_PREFIX', 'INV'),
    'digits' => env('INVOICE_DIGITS', 6),

    'default_status' => 'draft',

    'tax' => [
        'name' => env('INVOICE_TAX_NAME', 'PPN'),
        'rate' => env('INVOICE_TAX_RATE', 11),
    ],

    'currency' => env('INVOICE_CURRENCY', 'IDR'),

    'payment' => [
        'auto_reconcile' => env('INVOICE_AUTO_RECONCILE', true),
        'grace_days' => env('INVOICE_GRACE_DAYS', 0),
    ],

    'pdf' => [
        'enabled' => true,
        'disk' => env('INVOICE_PDF_DISK', 'local'),
        'path' => env('INVOICE_PDF_PATH', 'invoices'),
    ],

    'recurring' => [
        'enabled' => true,
        'check_every_minutes' => 60,
    ],
];
