<?php
$page = [
    'title'               => 'BEB17 & BEB18 Furnaces | Bottom Loading Chamber | Elite',
    'description'         => 'BEB17 & BEB18 bottom loading chamber furnaces with rapid heating, 1700°C & 1800°C max temps. Ideal for ceramics & glass melting—contact us today!',
    'keywords'            => 'Bottom Loading Chamber Furnaces - BEB17 & BEB18, Elite Thermal , Elevator hearth furnace, Bottom loading furnace, Zirconia sintering furnace, Dental furnace, BEB17, BEB18',
    'image'               => 'https://elitefurnaces.com/assets/images/products/bottom-loading-chamber-furnaces.webp',
    'og_title'            => 'Bottom Loading Chamber Furnaces - BEB17 & BEB18 | Elite Furnaces',
    'og_description'      => 'The BEB furnace is an electrically operated elevator hearth furnace that facilitates easy sample loading, provides uniform heating, and supports rapid heating and cooling cycles.',
    'twitter_title'       => 'Bottom Loading Chamber Furnaces - BEB17 & BEB18 | Elite Furnaces',
    'twitter_description' => 'The BEB furnace is an electrically operated elevator hearth furnace that facilitates easy sample loading, provides uniform heating, and supports rapid heating and cooling cycles.',
];
ob_start(); ?>
<script type="application/ld+json">{
    "@context": "https://schema.org",
    "@type": "Product",
    "name": "Bottom Loading Laboratory Chamber Furnaces",
    "description": "Bottom-loading Laboratory Chamber Furnaces engineered for safe sample handling and efficient high-temperature processing operations.",
    "image": [
        "https://elitefurnaces.com/assets/images/products/bottom-loading-chamber-furnaces.webp"
    ],
    "url": "https://elitefurnaces.com/bottom-loading-chamber-furnaces",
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
            "name": "Bottom Loading Laboratory Chamber Furnaces",
            "item": "https://elitefurnaces.com/bottom-loading-chamber-furnaces"
        }
    ]
}</script>
<!-- Product Schema End -->
<?php
$page['head'] = ob_get_clean();

require_once __DIR__ . '/includes/templates/parts.php';

$product = [
    'code'     => 'BEB17 and BEB18',
    'h1'       => 'BEB17 and BEB18 Bottom Loading Chamber Furnaces, 1700&deg;C and 1800&deg;C',
    'intro'    => '<p>The electrically operated elevator hearth facilitates smooth loading / unloading of the sample/crucible. The design provides a fast hearth ascent/descent therefore making it ideal for rapid load transfer applications such as glass melting and firing of advanced ceramics. All instrumentation and control gear is housed in a separate free standing console.</p>',
    'image'    => 'assets/images/products/bottom-loading-chamber-furnaces.webp',
    'crumbs'   => [
        './'                           => 'Home',
        'chamber-heating-solutions'    => 'Chamber Furnaces',
        'laboratory-heating-solutions' => 'Laboratory Furnaces',
    ],
    'facts'    => [
        'Maximum temperature'    => '1700 to 1800&deg;C',
        'Continuous temperature' => '1650 to 1750&deg;C',
        'Chamber capacity'       => '5 litres',
    ],
    'tables'   => [
        [
            'BEB17 and BEB18 sizes and specifications',
            ['Max temp<br>(&deg;C)', 'Max continuous<br>(&deg;C)', 'Chamber<br>H &times; W &times; D (mm)', 'External<br>H &times; W &times; D (mm)', 'Controller<br>(mm)', 'Capacity<br>(litres)', 'Max power<br>(kW)', 'Volts', 'Phase', 'Weight<br>(kg)'],
            [
                ['BEB17/5', 'https://elitefurnaces.com/datasheets/bottom-loading-chamber-furnaces-beb-17-5.pdf', '1700', '1650', '170 &times; 170 &times; 170', '1125 &times; 800 &times; 763', '610 &times; 530 &times; 602', '5', '5.0', '230', '1', '188'],
                ['BEB18/5', 'https://elitefurnaces.com/datasheets/bottom-loading-chamber-furnaces-beb-18-5.pdf', '1800', '1750', '170 &times; 170 &times; 170', '1125 &times; 800 &times; 763', '610 &times; 530 &times; 602', '5', '6.0', '230', '1', '188'],
            ],
        ],
    ],
    'sections' => [
        [
            'Standard features',
            '<ul><li>Rapid heating &amp; cooling cycles can be achieved through raising and lowering the hearth.</li> <li>DC Motor with UP and DOWN controls. Upper and lower limit switches are fitted for safety.</li> <li>Elevator Travel is 400mm nominal with 8 seconds travel time.</li> <li>Molybdenum Disilicide / Molybdenum Tungsten Disilicide elements on all 4 sides of chamber for good uniform heating.</li> <li>Graded premium quality ceramic fibre insulation.</li> <li>High end Microprocessor PID controller.</li> <li>Overtemperature Protection System as standard.</li> <li>A small ceramic chimney is fitted as standard.</li></ul>',
            'Features',
        ],
        [
            'Options',
            '<ul><li>Flow meters for air or inert gases</li> <li>Compatible crucibles</li> <li>Multi segment, multi program storage controllers</li> <li>Ceramic liners are available for use where corrosive fumes are generated or for use with protective atmospheres</li></ul>',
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
        ['high-temperature-chamber-furnaces-1700-c-to-1800-c-maximum', 'assets/images/products/high-temperature-chamber-furnaces-1700-c-to-1800-c-maximum.webp', 'BRF17 and BRF18', 'High Temperature Chamber Furnaces, 1700&deg;C and 1800&deg;C'],
        ['top-loading-chamber-furnaces', 'assets/images/products/top-loading-chamber-furnaces.webp', 'TLCF12', 'Top Loading Chamber Furnace, 1200&deg;C'],
    ],
];

require __DIR__ . '/includes/templates/product.php';
