<?php
/**
 * Site configuration — edit these values per campaign.
 */
return [
    // Phone number shown on the page. 'tel' is what gets dialed (E.164), 'display' is what users see.
    // Also the fallback when the CallGrid pool runs out of numbers or CallGrid doesn't load.
    'phone_tel'     => '+18554639791',
    'phone_display' => '(855) 463-9791',

    // SEO / meta
    'site_name'        => 'Water Damage Help',
    'page_title'       => 'Instant Quote for Water Damage Help Today',
    'meta_description' => '24/7 emergency water damage cleanup & restoration. Call now to speak with a specialist and get a free phone quote.',

    // Tracking — leave empty to disable
    'meta_pixel_id'  => '',   // e.g. 1234567890
    'ga4_id'         => '',   // e.g. G-XXXXXXX or AW-XXXXXXX
    'tiktok_pixel_id'=> '',   // e.g. CXXXXXXXXXXXX
    'newsbreak_pixel_id' => 'ID-2032976397015900162',

    // CallGrid dynamic number insertion — swaps the number above for a tracking number
    // from the campaign source's number pool. Leave either ID empty to disable.
    'callgrid_organization_id'    => 'cmnopd1vu002k07iqj9hif1he',
    'callgrid_campaign_source_id' => 'cmxespatj00fn07jxlve2aozp', // Water Damage - 1st Party Traffic

    // Allow ?phone=+1XXXXXXXXXX&display=(XXX)%20XXX-XXXX in the URL to override the number (per-traffic-source numbers)
    'allow_phone_override' => false,
];
