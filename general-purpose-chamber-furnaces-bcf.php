<?php
$page = [
    'title'               => 'Elite Thermal BCF12 & BCF13 Chamber Furnaces – Lab Solutions',
    'description'         => 'Durable lab chamber furnaces with advanced controls, safety switches, and capacities from 5 to 45L. Perfect for firing processes. Contact our team today!',
    'keywords'            => 'General Purpose Chamber Furnaces, Muffle Furnace, laboratory furnaces, BCF 12, BCF 13',
    'image'               => 'https://elitefurnaces.com/assets/images/products/general-purpose-chamber-furnaces-bcf.webp',
    'og_title'            => 'General Purpose Chamber Furnaces | Elite Furnaces',
    'og_description'      => 'BCF12 & BCF13 are general purpose chamber furnaces with  maximum operating temperature of 1200&deg;C & 1300 &deg;C used for light-duty general laboratory work.',
    'twitter_title'       => 'General Purpose Chamber Furnaces | Elite Furnaces',
    'twitter_description' => 'BCF12 & BCF13 are general purpose chamber furnaces with  maximum operating temperature of 1200&deg;C & 1300&deg;C used for light-duty general laboratory work.',
];
ob_start(); ?>
<script type="application/ld+json">{
    "@context": "https://schema.org",
    "@type": "Product",
    "name": "General Purpose Laboratory Chamber Furnaces BCF",
    "description": "General purpose Laboratory Chamber Furnaces designed for versatile laboratory and industrial heat treatment applications with dependable performance.",
    "image": [
        "https://elitefurnaces.com/assets/images/products/general-purpose-chamber-furnaces-bcf.webp"
    ],
    "url": "https://elitefurnaces.com/general-purpose-chamber-furnaces-bcf",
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
            "name": "General Purpose Laboratory Chamber Furnaces BCF",
            "item": "https://elitefurnaces.com/general-purpose-chamber-furnaces-bcf"
        }
    ]
}</script>
<!-- Product Schema End -->
<?php
$page['head'] = ob_get_clean();

require_once __DIR__ . '/includes/templates/parts.php';

$product = [
    'code'     => 'BCF12 and BCF13',
    'h1'       => 'BCF12 and BCF13 General Purpose Chamber Furnaces, 1200&deg;C and 1300&deg;C',
    'intro'    => '<p>BCF12 and BCF13 are general purpose chamber furnace is designed for General purpose laboratory applications and providing satisfactory performance for many firing applications and is available in various capacities ranging from 5 litres to 45 litres in standard versions. Other chamber capacities/volumes are offered in custom-built models.</p>',
    'image'    => 'assets/images/products/general-purpose-chamber-furnaces-1200-c-to-1300-c-maximum.webp',
    'crumbs'   => [
        './'                           => 'Home',
        'chamber-heating-solutions'    => 'Chamber Furnaces',
        'laboratory-heating-solutions' => 'Laboratory Furnaces',
    ],
    'facts'    => [
        'Maximum temperature'    => '1200 to 1300&deg;C',
        'Continuous temperature' => '1150 to 1250&deg;C',
        'Chamber capacity'       => '5 to 45 litres',
    ],
    'tables'   => [
        [
            'BCF12 sizes and specifications',
            ['Max temp<br>(&deg;C)', 'Max continuous<br>(&deg;C)', 'Chamber<br>H &times; W &times; D (mm)', 'External<br>H &times; W &times; D (mm)', 'Capacity<br>(litres)', 'Max power<br>(kW)', 'Volts', 'Phase', 'Weight<br>(kg)'],
            [
                ['BCF12/5', 'https://elitefurnaces.com/datasheets/general-purpose-chamber-furnaces-bcf-12-5.pdf', '1200', '1150', '150 &times; 150 &times; 225', '593 &times; 400 &times; 505', '5', '2.0', '230', '1', '36'],
                ['BCF12/8', 'https://elitefurnaces.com/datasheets/general-purpose-chamber-furnaces-bcf-12-8.pdf', '1200', '1150', '180 &times; 190 &times; 235', '680 &times; 535 &times; 520', '8', '2.0', '230', '1', '41'],
                ['BCF12/12', 'https://elitefurnaces.com/datasheets/general-purpose-chamber-furnaces-bcf-12-12.pdf', '1200', '1150', '200 &times; 200 &times; 300', '730 &times; 585 &times; 645', '12', '3.0', '230', '1', '54'],
                ['BCF12/15', 'https://elitefurnaces.com/datasheets/general-purpose-chamber-furnaces-bcf-12-15.pdf', '1200', '1150', '220 &times; 220 &times; 310', '675 &times; 532 &times; 520', '15', '3.0', '230', '1', '62'],
                ['BCF12/25', 'https://elitefurnaces.com/datasheets/general-purpose-chamber-furnaces-bcf-12-25.pdf', '1200', '1150', '250 &times; 250 &times; 400', '780 &times; 635 &times; 695', '25', '6.0', '230', '1', '67'],
                ['BCF12/42', 'https://elitefurnaces.com/datasheets/general-purpose-chamber-furnaces-bcf-12-42.pdf', '1200', '1150', '305 &times; 305 &times; 450', '890 &times; 805 &times; 765', '42', '6.0', '230', '1', '117'],
                ['BCF12/45', 'https://elitefurnaces.com/datasheets/general-purpose-chamber-furnaces-bcf-12-45.pdf', '1200', '1150', '300 &times; 300 &times; 500', '890 &times; 805 &times; 765', '45', '6.0', '230', '1', '120'],
            ],
        ],
        [
            'BCF13 sizes and specifications',
            ['Max temp<br>(&deg;C)', 'Max continuous<br>(&deg;C)', 'Chamber<br>H &times; W &times; D (mm)', 'External<br>H &times; W &times; D (mm)', 'Capacity<br>(litres)', 'Max power<br>(kW)', 'Volts', 'Phase', 'Weight<br>(kg)'],
            [
                ['BCF13/5', 'https://elitefurnaces.com/datasheets/general-purpose-chamber-furnaces-bcf-13-5.pdf', '1300', '1250', '150 &times; 150 &times; 225', '593 &times; 400 &times; 505', '5', '2.0', '230', '1', '36'],
                ['BCF13/8', 'https://elitefurnaces.com/datasheets/general-purpose-chamber-furnaces-bcf-13-8.pdf', '1300', '1250', '180 &times; 190 &times; 235', '680 &times; 535 &times; 520', '8', '2.0', '230', '1', '41'],
                ['BCF13/12', 'https://elitefurnaces.com/datasheets/general-purpose-chamber-furnaces-bcf-13-12.pdf', '1300', '1250', '200 &times; 200 &times; 300', '730 &times; 585 &times; 645', '12', '3.0', '230', '1', '54'],
                ['BCF13/15', 'https://elitefurnaces.com/datasheets/general-purpose-chamber-furnaces-bcf-13-15.pdf', '1300', '1250', '220 &times; 220 &times; 310', '727 &times; 582 &times; 645', '15', '3.0', '230', '1', '62'],
                ['BCF13/25', 'https://elitefurnaces.com/datasheets/general-purpose-chamber-furnaces-bcf-13-25.pdf', '1300', '1250', '250 &times; 250 &times; 400', '780 &times; 635 &times; 695', '25', '6.0', '230', '1', '67'],
                ['BCF13/42', 'https://elitefurnaces.com/datasheets/general-purpose-chamber-furnaces-bcf-13-42.pdf', '1300', '1250', '305 &times; 305 &times; 450', '890 &times; 805 &times; 765', '42', '6.0', '400', '3', '117'],
                ['BCF13/45', 'https://elitefurnaces.com/datasheets/general-purpose-chamber-furnaces-bcf-13-45.pdf', '1300', '1250', '300 &times; 300 &times; 500', '890 &times; 805 &times; 765', '45', '6.0', '400', '3', '120'],
            ],
        ],
    ],
    'note'     => '<p>Discontinued sizes: BCF12/3, BCF12/30, BCF13/3, BCF13/30.</p>',
    'sections' => [
        [
            'Standard features',
            '<ul><li>Two-sided panel heating elements of ceramic fibre containing wire spirals freely radiating from sinusoidal Grooves.</li> <li>Outer case manufactured from standard steel sheet finished with a tough yet attractive blue epoxy powder paint.</li> <li>Compact bench mounted design.</li> <li>Energy efficient, high quality, low thermal mass insulation.</li> <li>Vertically lifting door keeps the hot surface away from the User.</li> <li>ELITE PID controller offering 8 programs with 8 segments each. In addition, furnaces with Eurotherm controllers are also available.</li> <li>Type &lsquo;N&rsquo; thermocouple.</li> <li>Positive break door safety switch that isolates heating elements from power supply when door is open.</li> <li>Small ceramic chimney and Hard Ceramic hearth tile are fitted as standard.</li></ul>',
            'Features',
        ],
        [
            'Options',
            '<ul><li>Other multi-segment, multi-program storage controllers are available as an option.</li> <li>Powered exhaust &amp; Chimney / Chimney with fan.</li> <li>Temperature Indicator, Overtemperature protection system.</li> <li>Gas Inlet, Flowmeter.</li> <li>Time Switch.</li> <li>Ceramic Liners.</li> <li>Access/ Viewing Port.</li> <li>Communications Software (I-Tools).</li></ul>',
            'Options',
        ],
        ['More datasheets', '<ul><li><a href="https://elitefurnaces.com/datasheets/gastight-retort.pdf" target="_blank" rel="noopener">Gas Tight Retort (PDF)</a></li><li><a href="https://elitefurnaces.com/datasheets/sand-seal-retort.pdf" target="_blank" rel="noopener">Sand Seal Retort (PDF)</a></li></ul>', ''],
        ['Custom designs', '<p>For all Chamber furnaces, Elite Thermal manufactures <a href="custom-chamber-furnaces">custom-built furnaces</a>. Please contact us with your requirement.</p>', ''],
    ],
    'send'     => ['Model or chamber size', 'Maximum temperature', 'What you will heat', 'Atmosphere'],
    'related'  => [
        ['air-re-circulating-furnace-750-c-maximum', 'assets/images/products/air-re-circulating-furnaces.webp', 'BAF7', 'Air Re-circulating Furnace, 750&deg;C'],
        ['economy-chamber-furnaces', 'assets/images/products/economy-chamber-furnaces.webp', 'BCF11', 'Economy Chamber Furnace, 1100&deg;C'],
        ['rapid-heating-chamber-furnaces', 'assets/images/products/rapid-heating-chamber-furnaces.webp', 'BCFR12 and BCFR13', 'Rapid Heating Chamber Furnaces, 1200&deg;C and 1300&deg;C'],
        ['chamber-furnaces-with-embedded-slab-heating-elements', 'assets/images/products/general-purpose-chamber-furnaces.webp', 'BSF12', 'Chamber Furnace with Slab Heating Elements, 1200&deg;C'],
        ['high-temperature-chamber-furnaces', 'assets/images/products/high-temperature-chamber-furnaces.webp', 'BRF14, BRF15 and BRF16', 'High Temperature Chamber Furnaces, 1400&deg;C to 1600&deg;C'],
        ['high-temperature-chamber-furnaces-1700-c-to-1800-c-maximum', 'assets/images/products/high-temperature-chamber-furnaces-1700-c-to-1800-c-maximum.webp', 'BRF17 and BRF18', 'High Temperature Chamber Furnaces, 1700&deg;C and 1800&deg;C'],
        ['top-loading-chamber-furnaces', 'assets/images/products/top-loading-chamber-furnaces.webp', 'TLCF12', 'Top Loading Chamber Furnace, 1200&deg;C'],
        ['bottom-loading-chamber-furnaces', 'assets/images/products/bottom-loading-chamber-furnaces.webp', 'BEB17 and BEB18', 'Bottom Loading Chamber Furnaces, 1700&deg;C and 1800&deg;C'],
    ],
];

require __DIR__ . '/includes/templates/product.php';
