<?php

// Add these entries to backend/config/services.php (inside the existing
// return [...] array — Laravel 11 ships this file already; merge, don't
// replace, so Mailgun/Postmark/etc. defaults already present are kept).

return [

    'brevo' => [
        'api_key' => env('BREVO_API_KEY'),
    ],

    'africastalking' => [
        'username' => env('AFRICASTALKING_USERNAME'),
        'api_key' => env('AFRICASTALKING_API_KEY'),
        'sender_id' => env('AFRICASTALKING_SENDER_ID', 'KIYOVU'),
    ],

];
