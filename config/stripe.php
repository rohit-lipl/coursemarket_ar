<?php

return [
    
    /*
    |--------------------------------------------------------------------------
    | STRIPE CURRENCY
    |--------------------------------------------------------------------------
    | @see https://dashboard.stripe.com/test/dashboard
    */

    'CURRENCY' => env('STRIPE_CURRENCY', 'USD'),


    /*
    |--------------------------------------------------------------------------
    | STRIPE SUCCESS_URL
    |--------------------------------------------------------------------------
    | @see https://dashboard.stripe.com/test/dashboard
    */
    'SUCCESS_URL' => env('STRIPE_SUCCESS_URL', 'http://localhost/TheCourseMarketplace/stripe/subcription/success'),

    /*
    |--------------------------------------------------------------------------
    | STRIPE CANCEL_URL
    |--------------------------------------------------------------------------
    | @see https://dashboard.stripe.com/test/dashboard
    */
    'CANCEL_URL' => env('STRIPE_CANCEL_URL', 'http://localhost/TheCourseMarketplace/stripe/subcription/cancel'),

    /*
    |--------------------------------------------------------------------------
    | STRIPE SECRET KEY
    |--------------------------------------------------------------------------
    | @see https://dashboard.stripe.com/test/dashboard
    */

    'SECRET_KEY' => env('STRIPE_SECRET', ''),

    /*
    |--------------------------------------------------------------------------
    | STRIPE PUBLISHABLE KEY
    |--------------------------------------------------------------------------
    | @see https://dashboard.stripe.com/test/dashboard
    */

    'PUBLISHABLE_KEY' => env('STRIPE_PUBKEY', ''),

    /*
    |--------------------------------------------------------------------------
    | STRIPE WEBHOOK SECRET KEY
    |--------------------------------------------------------------------------
    | @see https://dashboard.stripe.com/test/dashboard
    */

    // 'WEBHOOK_SECRET_KEY' => env('STRIPE_WEBHOOK_SECRET_KEY', 'whsec_DorgwXXbq7jRQbxZUteqGqgxCB035JZg'),
    'WEBHOOK_SECRET_KEY' => env('STRIPE_WEBHOOK_SECRET_KEY', ''),
    // 'WEBHOOK_SECRET_KEY' => env('STRIPE_WEBHOOK_SECRET_KEY', '),
];