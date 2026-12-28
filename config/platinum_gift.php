<?php

/*
 | Launch offer: a free Platinum package for the first N newly registered
 | members who get verified and claim it (website and mobile app share this).
 */
return [
    'enabled' => (bool) env('PLATINUM_GIFT_ENABLED', true),

    // How many members can claim in total.
    'limit' => (int) env('PLATINUM_GIFT_LIMIT', 500),

    // Only accounts registered on or after this date are part of the offer.
    'registered_from' => env('PLATINUM_GIFT_REGISTERED_FROM', '2026-12-28'),

    // Null = the newest active package called "Platinum".
    'package_id' => env('PLATINUM_GIFT_PACKAGE_ID'),
];
