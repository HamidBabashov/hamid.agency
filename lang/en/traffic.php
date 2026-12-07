<?php

return [
    'eyebrow' => 'Website traffic',
    'title' => 'Targeted visitors for your website',
    'lead' => 'Choose the country, device and traffic source and see the price instantly. Visitors are real people coming from ad campaigns — no bots.',

    'steps' => [
        'website' => 'Website and source',
        'targeting' => 'Targeting',
        'volume' => 'Volume and duration',
        'contact' => 'Your contact details',
    ],

    'hints' => [
        'website_url' => 'The page visitors will be sent to',
        'countries' => 'Up to :max countries. When several are selected, the price of the most expensive one applies.',
        'country_search' => 'Search country...',
        'visits' => 'Between :min and :max, in steps of :step',
        'keywords' => 'E.g. online store, clothing, age 18–35',
        'start_date' => 'Leave empty to start right after approval',
    ],

    'source_hints' => [
        'google_ads' => 'People searching for what you offer',
        'meta' => 'Audience targeted by interests',
        'tiktok' => 'Young, mobile-first audience',
        'native' => 'Ads on news and content sites',
        'mixed' => 'We split channels by performance',
    ],

    'countries' => [
        'AZ' => 'Azerbaijan',
        'TR' => 'Türkiye',
        'GE' => 'Georgia',
        'RU' => 'Russia',
        'KZ' => 'Kazakhstan',
        'UZ' => 'Uzbekistan',
        'UA' => 'Ukraine',
        'AE' => 'UAE',
        'SA' => 'Saudi Arabia',
        'PL' => 'Poland',
        'DE' => 'Germany',
        'GB' => 'United Kingdom',
        'FR' => 'France',
        'IT' => 'Italy',
        'NL' => 'Netherlands',
        'US' => 'United States',
        'CA' => 'Canada',
        'WW' => 'Worldwide',
    ],

    'days' => ':count days',
    'per_day' => 'about per day',
    'visits_unit' => 'visits',
    'custom' => 'Custom amount',

    'summary' => [
        'title' => 'Order summary',
        'rate' => '1,000 visits',
        'subtotal' => 'Subtotal',
        'discount' => 'Volume discount',
        'total' => 'Total',
        'note' => 'The final price is confirmed after we review your order. No payment is required at this step.',
        'discounts' => 'Volume discounts',
        'discount_row' => ':visits+ visits — :percent%',
    ],

    'accept_terms' => 'I confirm my website has no illegal, adult, gambling or misleading content. Orders for such websites are not accepted.',
    'submit' => 'Send order',
    'success' => 'Thank you! Your traffic order has been received (No. :number). We will contact you shortly to confirm the campaign. Keep this page link — you can follow the progress here.',

    'track' => [
        'title' => 'Traffic order No. :number',
        'progress' => 'Progress',
        'remaining' => 'Remaining: :count visits',
        'done' => 'All visits delivered',
        'updated' => 'Updated: :date',
        'link_title' => 'Your order link',
        'link_text' => 'Keep this link — you can follow your order progress here at any time. Do not share it with others.',
        'copy' => 'Copy',
        'copied' => 'Copied',
        'open_link' => 'Open order link',
        'mail_button' => 'View order progress',
    ],

    'features' => [
        'title' => 'How it works',
        'items' => [
            ['icon' => 'users', 'title' => 'Real people', 'text' => 'Traffic comes from ad campaigns on Google, Meta, TikTok and native networks. No bots or fake clicks.'],
            ['icon' => 'globe', 'title' => 'Precise targeting', 'text' => 'Target by country, device and interests so visitors match your audience.'],
            ['icon' => 'chart', 'title' => 'Transparent reporting', 'text' => 'Every link is tagged with UTM parameters, so you see results in your own Google Analytics.'],
            ['icon' => 'clock', 'title' => 'Even delivery', 'text' => 'Visits are spread evenly across the period you choose, with no sudden load on your site.'],
        ],
    ],

    'faq' => [
        'title' => 'Frequently asked questions',
        'items' => [
            ['q' => 'Is this bot traffic?', 'a' => 'No. Visitors are real people coming from campaigns we run for you on ad platforms. That is why the number of visits depends on ad delivery and is an estimate.'],
            ['q' => 'How can I check the results?', 'a' => 'We add UTM parameters to the links. You see the traffic by source in Google Analytics or any analytics tool you use.'],
            ['q' => 'Do you guarantee sales or sign-ups?', 'a' => 'No. We bring visitors; turning them into customers depends on your offer and your website. We can help improve the site if needed.'],
            ['q' => 'Which websites are not accepted?', 'a' => 'Illegal, adult, gambling, counterfeit and misleading websites. We also cannot run campaigns for sites that break the ad platforms\' policies.'],
            ['q' => 'How does payment work?', 'a' => 'After your order we contact you to confirm the details and the final price. The campaign starts once payment is made.'],
        ],
    ],

    'attributes' => [
        'website_url' => 'website URL',
        'traffic_source' => 'traffic source',
        'device' => 'device',
        'countries' => 'countries',
        'countries.*' => 'country',
        'visits' => 'visits',
        'duration_days' => 'duration',
        'start_date' => 'start date',
        'keywords' => 'interests',
        'accept_terms' => 'terms',
    ],
];
