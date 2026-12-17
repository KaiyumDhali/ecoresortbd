<?php

return [
    // Public online booking form. The business currently reserves by phone, so it is off by default.
    'frontend_booking_enabled' => env('FRONTEND_BOOKING_ENABLED', false),

    // Seconds to cache public-page data (company settings, sliders, gallery, rooms).
    'cache_ttl' => (int) env('RESORT_CACHE_TTL', 600),

    'whatsapp' => env('RESORT_WHATSAPP', '8801883685638'),
];
