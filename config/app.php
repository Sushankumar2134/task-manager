<?php

return [

    

    'name' => env('APP_NAME', 'Laravel'),

    

    'env' => env('APP_ENV', 'production'),

  

    'debug' => (bool) env('APP_DEBUG', false),

    
    

    'url' => env('APP_URL', 'http://localhost'),

    

    'timezone' => 'UTC',

    
    'maintenance' => [
        'driver' => env('APP_MAINTENANCE_DRIVER', 'file'),
        'store' => env('APP_MAINTENANCE_STORE', 'database'),
    ],

];
