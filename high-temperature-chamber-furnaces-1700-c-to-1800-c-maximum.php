<?php
$page = [
    'title'         => 'High Temperature Chamber Furnaces 1700°C to 1800°C Max-Elite',
    'description'   => 'Chamber furnaces built for maximum temperatures from 1700°C to 1800°C offering durable, high-performance heating solutions.',
    'keywords'      => 'High Temperature Furnace, Chamber Furnace, 1700C Furnace, 1800C Furnace',
    'image'         => 'https://elitefurnaces.com/assets/images/products/high-temperature-chamber-furnaces-1700-c-to-1800-c-maximum.webp',
    'og_title'      => 'High Temperature Chamber Furnaces 1700°C to 1800°C Max - Elite Furnaces',
    'twitter_title' => 'High Temperature Chamber Furnaces 1700°C to 1800°C Max - Elite Furnaces',
];
ob_start(); ?>
<script type="application/ld+json">{
    "@context": "https://schema.org",
    "@type": "Product",
    "name": "General Purpose Laboratory Chamber Furnaces",
    "description": "Laboratory Chamber Furnaces built for maximum temperatures from 1700\u00b0C to 1800\u00b0C offering durable, high-performance heating solutions.",
    "image": [
        "https://elitefurnaces.com/assets/images/products/high-temperature-chamber-furnaces-1700-c-to-1800-c-maximum.webp"
    ],
    "url": "https://elitefurnaces.com/high-temperature-chamber-furnaces-1700-c-to-1800-c-maximum",
    "category": "Laboratory Chamber Furnaces",
    "brand": {
        "@type": "Brand",
        "name": "Elite Thermal Systems Ltd"
    },
    "manufacturer": {
        "@type": "Organization",
        "name": "Elite Thermal Systems Ltd",
        "url": "https://elitefurnaces.com/",
        "telephone": "+44 (0)7955 405347",
        "email": "contact@elitefurnaces.com",
        "logo": "https://elitefurnaces.com/assets/images/logo/elitelogo.png",
        "address": {
            "@type": "PostalAddress",
            "streetAddress": "Units F1-F2 and F3, Welland Business Park, Valley Way",
            "addressLocality": "Market Harborough",
            "addressRegion": "Leicestershire",
            "postalCode": "LE16 7PS",
            "addressCountry": "GB"
        },
        "geo": {
            "@type": "GeoCoordinates",
            "latitude": "52.4825352",
            "longitude": "-0.90331"
        },
        "openingHoursSpecification": [
            {
                "@type": "OpeningHoursSpecification",
                "dayOfWeek": [
                    "Monday",
                    "Tuesday",
                    "Wednesday",
                    "Thursday",
                    "Friday",
                    "Saturday"
                ],
                "opens": "08:30",
                "closes": "17:00"
            }
        ]
    }
}</script>
<script type="application/ld+json">{
    "@context": "https://schema.org",
    "@type": "BreadcrumbList",
    "itemListElement": [
        {
            "@type": "ListItem",
            "position": 1,
            "name": "Home",
            "item": "https://elitefurnaces.com"
        },
        {
            "@type": "ListItem",
            "position": 2,
            "name": "Laboratory Chamber Furnaces",
            "item": "https://elitefurnaces.com/laboratory-heating-solutions"
        },
        {
            "@type": "ListItem",
            "position": 3,
            "name": "General Purpose Laboratory Chamber Furnaces",
            "item": "https://elitefurnaces.com/high-temperature-chamber-furnaces-1700-c-to-1800-c-maximum"
        }
    ]
}</script>
<!-- Product Schema End -->
<?php
$page['head'] = ob_get_clean();

require_once __DIR__ . '/includes/templates/parts.php';

$product = [
    'code'     => 'BRF17 and BRF18',
    'h1'       => 'BRF17 and BRF18 High Temperature Chamber Furnaces, 1700&deg;C and 1800&deg;C',
    'intro'    => '<p>The BRF17 &amp; 18 models form a comprehensive range of high thermal efficiency, rapid heating chamber furnaces with operating temperatures up to 1700&deg;C and 1800&deg;C.</p>',
    'image'    => 'assets/images/products/high-temperature-chamber-furnaces-1700-c-to-1800-c-maximum.webp',
    'crumbs'   => [
        './'                           => 'Home',
        'chamber-heating-solutions'    => 'Chamber Furnaces',
        'laboratory-heating-solutions' => 'Laboratory Furnaces',
    ],
    'facts'    => [
        'Maximum temperature'    => '1700 to 1800&deg;C',
        'Continuous temperature' => '1650 to 1750&deg;C',
        'Chamber capacity'       => '5 to 27 litres',
    ],
    'tables'   => [
        [
            'BRF17 and BRF18 sizes and specifications',
            ['Max temp<br>(&deg;C)', 'Max continuous<br>(&deg;C)', 'Chamber<br>H &times; W &times; D (mm)', 'External<br>H &times; W &times; D (mm)', 'Capacity<br>(litres)', 'Max power<br>(kW)', 'Volts', 'Phase', 'Weight<br>(kg)'],
            [
                ['BRF17/5M', 'https://elitefurnaces.com/datasheets/high-temperature-chamber-furnaces-brf-17-5m.pdf', '1700', '1650', '160 &times; 150 &times; 215', '635 &times; 900 &times; 695', '5', '4.4', '230', '1', '128'],
                ['BRF17/5E', 'https://elitefurnaces.com/datasheets/high-temperature-chamber-furnaces-brf-17-5e.pdf', '1700', '1650', '160 &times; 150 &times; 215', '635 &times; 900 &times; 695', '5', '4.4', '230', '1', '128'],
                ['BRF17/12M', 'https://elitefurnaces.com/datasheets/high-temperature-chamber-furnaces-brf-17-12m.pdf', '1700', '1650', '230 &times; 230 &times; 230', '1550 &times; 850 &times; 740', '12', '7.6', '230', '1', '230'],
                ['BRF17/12E', 'https://elitefurnaces.com/datasheets/high-temperature-chamber-furnaces-brf-17-12e.pdf', '1700', '1650', '230 &times; 230 &times; 230', '1550 &times; 850 &times; 740', '12', '7.6', '230', '1', '230'],
                ['BRF17/27E', 'https://elitefurnaces.com/datasheets/high-temperature-chamber-furnaces-brf-17-27e.pdf', '1700', '1650', '300 &times; 300 &times; 300', '1600 &times; 880 &times; 800', '27', '12.0', '400', '3', '316'],
                ['BRF18/5M', 'https://elitefurnaces.com/datasheets/high-temperature-chamber-furnaces-brf-18-5m.pdf', '1800', '1750', '170 &times; 150 &times; 200', '635 &times; 900 &times; 785', '5', '4.7', '230', '1', '170'],
                ['BRF18/5E', 'https://elitefurnaces.com/datasheets/high-temperature-chamber-furnaces-brf-18-5e.pdf', '1800', '1750', '170 &times; 150 &times; 200', '635 &times; 900 &times; 785', '5', '4.7', '230', '1', '170'],
                ['BRF18/13M', 'https://elitefurnaces.com/datasheets/high-temperature-chamber-furnaces-brf-18-13m.pdf', '1800', '1750', '220 &times; 200 &times; 300', '1600 &times; 880 &times; 800', '13', '9.0', '230', '1', '287'],
                ['BRF18/13E', 'https://elitefurnaces.com/datasheets/high-temperature-chamber-furnaces-brf-18-13e.pdf', '1800', '1750', '220 &times; 200 &times; 300', '1600 &times; 880 &times; 800', '13', '9.0', '230', '1', '287'],
                ['BRF18/18E', 'https://elitefurnaces.com/datasheets/high-temperature-chamber-furnaces-brf-18-18e.pdf', '1800', '1750', '220 &times; 200 &times; 400', '1600 &times; 880 &times; 800', '18', '11.6', '230', '1', '365'],
                ['BRF18/27E', 'https://elitefurnaces.com/datasheets/high-temperature-chamber-furnaces-brf-18-27e.pdf', '1800', '1750', '300 &times; 300 &times; 300', '1600 &times; 1050 &times; 880', '27', '15.0', '400', '3', '494'],
            ],
        ],
    ],
    'note'     => '<p><strong>M</strong> Manually operated door option. <strong>E</strong> Electrically operated door option.</p>',
    'sections' => [
        [
            'Standard features',
            '<ul><li>The BRF17 models are heated by Molybdenum Disilicide elements.</li> <li>The BRF18 models are heated by Molybdenum Tungsten Disilicide elements.</li> <li>Molybdenum Disilicide and Molybdenum Tungsten Disilicide provide long life and are the preferred heating elements for 1700&deg;C and 1800&deg;C.</li> <li>Over temperature protection is included in the standard specification for 1700 &amp; 1800 models.</li> <li>Vertically lifting door keeps the hot surface away from the user.</li> <li>A door switch isolates power from the heating elements whenever door is opened for operator safety.</li> <li>The door operation is available in both electric (E) and manual(M) versions. Manually operated door comes as standard up to 13 liters.</li></ul>',
            'Features',
        ],
        [
            'Optional features',
            '<ul><li>Gas Inlet/outlet.</li> <li>Multi segment, multi program storage controller.</li></ul>',
            'Options',
        ],
        ['Custom designs', '<p>For all Chamber furnaces, Elite Thermal manufactures <a href="custom-chamber-furnaces">custom-built furnaces</a>. Please contact us with your requirement.</p>', ''],
    ],
    'send'     => ['Model or chamber size', 'Maximum temperature', 'What you will heat', 'Atmosphere'],
    'related'  => [
        ['air-re-circulating-furnace-750-c-maximum', 'assets/images/products/air-re-circulating-furnaces.webp', 'BAF7', 'Air Re-circulating Furnace, 750&deg;C'],
        ['economy-chamber-furnaces', 'assets/images/products/economy-chamber-furnaces.webp', 'BCF11', 'Economy Chamber Furnace, 1100&deg;C'],
        ['rapid-heating-chamber-furnaces', 'assets/images/products/rapid-heating-chamber-furnaces.webp', 'BCFR12 and BCFR13', 'Rapid Heating Chamber Furnaces, 1200&deg;C and 1300&deg;C'],
        ['chamber-furnaces-with-embedded-slab-heating-elements', 'assets/images/products/general-purpose-chamber-furnaces.webp', 'BSF12', 'Chamber Furnace with Slab Heating Elements, 1200&deg;C'],
        ['high-temperature-chamber-furnaces', 'assets/images/products/high-temperature-chamber-furnaces.webp', 'BRF14, BRF15 and BRF16', 'High Temperature Chamber Furnaces, 1400&deg;C to 1600&deg;C'],
        ['top-loading-chamber-furnaces', 'assets/images/products/top-loading-chamber-furnaces.webp', 'TLCF12', 'Top Loading Chamber Furnace, 1200&deg;C'],
        ['bottom-loading-chamber-furnaces', 'assets/images/products/bottom-loading-chamber-furnaces.webp', 'BEB17 and BEB18', 'Bottom Loading Chamber Furnaces, 1700&deg;C and 1800&deg;C'],
    ],
];

require __DIR__ . '/includes/templates/product.php';
