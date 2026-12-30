<?php
$page = [
    'title'       => 'High Temperate Chamber Furnaces | Elite Furnaces',
    'description' => 'The BRF high temperature chamber furnaces are designed for laboratory applications combining robust construction with high quality elements.',
    'keywords'    => 'High Temperate Chamber Furnaces - BRF14, 15, 16, 17 & 18, Box furnace, High temperature furnaces, Rapid heating furnaces, High temperature laboratory furnace, BRF12, BRF15, BRF16, BRF17, BRF18',
    'image'       => 'https://elitefurnaces.com/assets/images/products/high-temperature-chamber-furnaces.webp',
];
ob_start(); ?>
<script type="application/ld+json">{
    "@context": "https://schema.org",
    "@type": "Product",
    "name": "High Temperature Laboratory Chamber Furnaces",
    "description": "High-temperature Laboratory Chamber Furnaces designed for demanding research, sintering, calcination and advanced thermal processing applications.",
    "image": [
        "https://elitefurnaces.com/assets/images/products/high-temperature-chamber-furnaces.webp"
    ],
    "url": "https://elitefurnaces.com/high-temperature-chamber-furnaces",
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
            "name": "High Temperature Laboratory Chamber Furnaces",
            "item": "https://elitefurnaces.com/high-temperature-chamber-furnaces"
        }
    ]
}</script>
<!-- Product Schema End -->
<?php
$page['head'] = ob_get_clean();

require_once __DIR__ . '/includes/templates/parts.php';

$product = [
    'code'     => 'BRF14, BRF15 and BRF16',
    'h1'       => 'BRF14, BRF15 and BRF16 High Temperature Chamber Furnaces, 1400&deg;C to 1600&deg;C',
    'intro'    => '<p>The BRF14, BRF15 &amp; BRF16 models form a comprehensive range of high thermal efficiency, rapid heating chamber furnaces.</p>',
    'image'    => 'assets/images/products/high-temperature-chamber-furnaces.webp',
    'crumbs'   => [
        './'                           => 'Home',
        'chamber-heating-solutions'    => 'Chamber Furnaces',
        'laboratory-heating-solutions' => 'Laboratory Furnaces',
    ],
    'facts'    => [
        'Maximum temperature'    => '1400 to 1600&deg;C',
        'Continuous temperature' => '1350 to 1550&deg;C',
        'Chamber capacity'       => '5 to 35 litres',
    ],
    'tables'   => [
        [
            'BRF14, BRF15 and BRF16 sizes and specifications',
            ['Max temp<br>(&deg;C)', 'Max continuous<br>(&deg;C)', 'Chamber<br>H &times; W &times; D (mm)', 'External<br>H &times; W &times; D (mm)', 'Capacity<br>(litres)', 'Max power<br>(kW)', 'Volts', 'Phase', 'Weight<br>(kg)'],
            [
                ['BRF14/5', 'https://elitefurnaces.com/datasheets/high-temperature-chamber-furnaces-brf-14-5.pdf', '1400', '1350', '150 &times; 140 &times; 250', '730 &times; 580 &times; 645', '5', '4.5', '230', '1', '58'],
                ['BRF14/10', 'https://elitefurnaces.com/datasheets/high-temperature-chamber-furnaces-brf-14-10.pdf', '1400', '1350', '190 &times; 180 &times; 305', '780 &times; 630 &times; 692', '10', '7.5', '230', '1', '74'],
                ['BRF14/15', 'https://elitefurnaces.com/datasheets/high-temperature-chamber-furnaces-brf-14-15.pdf', '1400', '1350', '225 &times; 225 &times; 300', '892 &times; 802 &times; 740', '15', '8.5', '400', '3', '100'],
                ['BRF14/27', 'https://elitefurnaces.com/datasheets/high-temperature-chamber-furnaces-brf-14-27.pdf', '1400', '1350', '290 &times; 270 &times; 340', '892 &times; 802 &times; 740', '27', '12.0', '400', '3', '110'],
                ['BRF15/5', 'https://elitefurnaces.com/datasheets/high-temperature-chamber-furnaces-brf-15-5.pdf', '1500', '1450', '150 &times; 140 &times; 250', '730 &times; 580 &times; 645', '5', '4.5', '400', '3', '58'],
                ['BRF15/10', 'https://elitefurnaces.com/datasheets/high-temperature-chamber-furnaces-brf-15-10.pdf', '1500', '1450', '190 &times; 180 &times; 305', '780 &times; 630 &times; 692', '10', '7.5', '400', '3', '74'],
                ['BRF15/15', 'https://elitefurnaces.com/datasheets/high-temperature-chamber-furnaces-brf-15-15.pdf', '1500', '1450', '225 &times; 225 &times; 300', '892 &times; 802 &times; 740', '15', '8.5', '400', '3', '100'],
                ['BRF15/27', 'https://elitefurnaces.com/datasheets/high-temperature-chamber-furnaces-brf-15-27.pdf', '1500', '1450', '290 &times; 270 &times; 340', '892 &times; 802 &times; 740', '27', '12.0', '400', '3', '110'],
                ['BRF16/5', 'https://elitefurnaces.com/datasheets/high-temperature-chamber-furnaces-brf-16-5.pdf', '1600', '1550', '150 &times; 140 &times; 250', '730 &times; 580 &times; 670', '5', '5.0', '400', '3', '59'],
                ['BRF16/10', 'https://elitefurnaces.com/datasheets/high-temperature-chamber-furnaces-brf-16-10.pdf', '1600', '1550', '190 &times; 180 &times; 305', '780 &times; 630 &times; 715', '10', '10.0', '400', '3', '74'],
                ['BRF16/15', 'https://elitefurnaces.com/datasheets/high-temperature-chamber-furnaces-brf-16-15.pdf', '1600', '1550', '225 &times; 225 &times; 300', '1050 &times; 950 &times; 823', '15', '11.0', '400', '3', '100'],
                ['BRF16/26', 'https://elitefurnaces.com/datasheets/high-temperature-chamber-furnaces-brf-16-26.pdf', '1600', '1550', '255 &times; 300 &times; 340', '1050 &times; 950 &times; 823', '26', '14.0', '400', '3', '110'],
                ['BRF16/35', 'https://elitefurnaces.com/datasheets/high-temperature-chamber-furnaces-brf-16-35.pdf', '1600', '1550', '255 &times; 300 &times; 465', '1475 &times; 1100 &times; 1000', '35', '16.0', '400', '3', '380'],
            ],
        ],
    ],
    'sections' => [
        [
            'Standard features',
            '<ul><li>The BRF14, BRF15 &amp; BRF16 models are heated by silicon carbide rod elements.</li> <li>Silicon carbide heating elements provide long life and are able to withstand the stress of intermittent operation.</li> <li>Outer case manufactured from standard steel sheet finished with tough yet attractive epoxy powder paint.</li> <li>A door switch isolates power from the heating elements whenever the door is opened for maximum operator safety.</li> <li>Vertically lifting door keeps the hot surface away from the user.</li> <li>Manually operated insulated vertical lift door which opens upward and outwards keeping the hot face away from the operator.</li> <li>R type Thermocouple.</li> <li>A small ceramic chimney is fitted as standard.</li> <li>High end Microprocessor PID controller.</li></ul>',
            'Features',
        ],
        [
            'Optional features',
            '<ul><li>Electrically operated doors are available as chargeable option (E).</li> <li>Multi segment, multi program storage controllers.</li> <li>Over temperature protection controller is optional.</li> <li>Side-opening doors are also available if needed</li></ul>',
            'Options',
        ],
        [
            'Photos',
            et_gallery([
            ['assets/images/products/high-temperature-chamber-furnaces.webp', 'High temperature chamber furnace'],
            ['assets/images/products/high-temperature-chamber-furnaces-1.webp', 'High temperature chamber furnace'],
        ]),
            '',
        ],
        ['Custom designs', '<p>For all Chamber furnaces, Elite Thermal manufactures <a href="custom-chamber-furnaces">custom-built furnaces</a>. Please contact us with your requirement.</p>', ''],
    ],
    'send'     => ['Model or chamber size', 'Maximum temperature', 'What you will heat', 'Atmosphere'],
    'related'  => [
        ['air-re-circulating-furnace-750-c-maximum', 'assets/images/products/air-re-circulating-furnaces.webp', 'BAF7', 'Air Re-circulating Furnace, 750&deg;C'],
        ['economy-chamber-furnaces', 'assets/images/products/economy-chamber-furnaces.webp', 'BCF11', 'Economy Chamber Furnace, 1100&deg;C'],
        ['rapid-heating-chamber-furnaces', 'assets/images/products/rapid-heating-chamber-furnaces.webp', 'BCFR12 and BCFR13', 'Rapid Heating Chamber Furnaces, 1200&deg;C and 1300&deg;C'],
        ['chamber-furnaces-with-embedded-slab-heating-elements', 'assets/images/products/general-purpose-chamber-furnaces.webp', 'BSF12', 'Chamber Furnace with Slab Heating Elements, 1200&deg;C'],
        ['high-temperature-chamber-furnaces-1700-c-to-1800-c-maximum', 'assets/images/products/high-temperature-chamber-furnaces-1700-c-to-1800-c-maximum.webp', 'BRF17 and BRF18', 'High Temperature Chamber Furnaces, 1700&deg;C and 1800&deg;C'],
        ['top-loading-chamber-furnaces', 'assets/images/products/top-loading-chamber-furnaces.webp', 'TLCF12', 'Top Loading Chamber Furnace, 1200&deg;C'],
        ['bottom-loading-chamber-furnaces', 'assets/images/products/bottom-loading-chamber-furnaces.webp', 'BEB17 and BEB18', 'Bottom Loading Chamber Furnaces, 1700&deg;C and 1800&deg;C'],
    ],
];

require __DIR__ . '/includes/templates/product.php';
