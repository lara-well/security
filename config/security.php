<?php

declare(strict_types=1);

return [
    // Log name of the entries `larawell:security:grant` writes to spatie/laravel-activitylog (when it is installed); null writes none.
    'log_name' => env('SECURITY_LOG_NAME', 'security'),

    // Shortest password `larawell:security:grant` accepts in its prompt.
    'min_password_length' => 8,
];
