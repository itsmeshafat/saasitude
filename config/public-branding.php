<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Public Site Branding
    |--------------------------------------------------------------------------
    |
    | Logo, favicon and colors used on the public-facing marketing pages.
    | Mirrors the pattern used by Tyro Dashboard and Tyro Login.
    |
    */

    // Application name shown in titles, meta tags, and the text-only logo fallback.
    'app_name' => env('APP_NAME', 'SaaSitude'),

    // Logo URL (recommended: SVG or high-res PNG)
    // Set to null to fall back to a text-only logo using app_name.
    // Example: '/images/brand/logo-mark.svg' or 'https://yourapp.com/logo.svg'
    'logo' => env('PUBLIC_LOGO', null),

    // Dark mode logo URL (falls back to `logo` when not set).
    // Example: '/images/brand/logo-dark.svg' or null.
    'logo_dark' => env('PUBLIC_LOGO_DARK', null),

    // Height of the logo image in CSS units.
    'logo_height' => env('PUBLIC_LOGO_HEIGHT', '32px'),

    // Favicon URL
    'favicon' => env('PUBLIC_FAVICON', '/favicon.svg'),

    // Apple touch icon URL
    'apple_touch_icon' => env('PUBLIC_APPLE_TOUCH_ICON', '/apple-touch-icon.png'),
];