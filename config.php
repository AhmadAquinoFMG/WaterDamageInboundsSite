<?php
/**
 * Site configuration — edit these values per campaign.
 */
return [
    // Phone number shown on the page. 'tel' is what gets dialed (E.164), 'display' is what users see.
    'phone_tel'     => '+10000000000',
    'phone_display' => '(000) 000-0000',

    // SEO / meta
    'site_name'        => 'Water Damage Help',
    'page_title'       => 'Instant Quote for Water Damage Help Today',
    'meta_description' => '24/7 emergency water damage cleanup & restoration. Call now to speak with a specialist and get a free phone quote.',

    // Tracking — leave empty to disable
    'meta_pixel_id'  => '',   // e.g. 1234567890
    'ga4_id'         => '',   // e.g. G-XXXXXXX or AW-XXXXXXX
    'tiktok_pixel_id'=> '',   // e.g. CXXXXXXXXXXXX

    // Allow ?phone=+1XXXXXXXXXX&display=(XXX)%20XXX-XXXX in the URL to override the number (per-traffic-source numbers)
    'allow_phone_override' => false,
];
