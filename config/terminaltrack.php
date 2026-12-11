<?php

return [
    'gcash' => [
        'number' => env('GCASH_NUMBER', '09XX XXX XXXX'),
        'name'   => env('GCASH_NAME', 'TerminalTrack'),
        'qr'     => 'images/gcash-qr.png', // optional QR image in public/images/
    ],
];