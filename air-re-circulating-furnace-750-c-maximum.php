<?php
$page = [
    'title'               => 'Air Re-circulating Furnace BAF7 | 750°C Lab Heat System',
    'description'         => 'BAF7 air re-circulating furnace with 750°C max temp, ideal for annealing and tempering. Provides uniform heating, safety features, and 15–45L chamber sizes.',
    'keywords'            => 'Air Re-circulating Furnace, Air-circulating oven,  chamber furnaces, BAF 7',
    'image'               => 'https://elitefurnaces.com/assets/images/products/air-re-circulating-furnaces.webp',
    'og_title'            => 'Air Re-circulating Furnace - BAF 7 | Elite Furnaces',
    'og_description'      => 'The BAF7 air re-circulating furnace delivers notable temperature uniformity and swift thermal transfer within the chamber. Elite thermal is renowned for its superior craftsmanship, sophisticated and appealing design, as well as its exceptional reliability.	',
    'twitter_title'       => 'Air Re-circulating Furnace - BAF 7 | Elite Furnaces',
    'twitter_description' => 'The BAF7 air re-circulating furnace delivers notable temperature uniformity and swift thermal transfer within the chamber. Elite thermal is renowned for its superior craftsmanship, sophisticated and appealing design, as well as its exceptional reliability.	',
];
ob_start(); ?>
<script type="application/ld+json">{
    "@context": "https://schema.org",
    "@type": "Product",
    "name": "Air Re-Circulating Furnace 750\u00b0C Maximum",
    "description": "Efficient air re-circulating furnace with maximum operating temperature of 750\u00b0C for drying, curing and heat treatment processes.",
    "image": [
        "https://elitefurnaces.com/assets/images/products/air-re-circulating-furnace-750-c-maximum.webp"
    ],
    "url": "https://elitefurnaces.com/air-re-circulating-furnace-750-c-maximum",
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
            "name": "Air Re-Circulating Furnace 750\u00b0C Maximum",
            "item": "https://elitefurnaces.com/air-re-circulating-furnace-750-c-maximum"
        }
    ]
}</script>
<!-- Product Schema End -->
<?php
$page['head'] = ob_get_clean();

require_once __DIR__ . '/includes/templates/parts.php';

$product = [
    'code'     => 'BAF7',
    'h1'       => 'BAF7 Air Re-circulating Furnace, 750&deg;C',
    'intro'    => '<p>The BAF7 air re-circulating furnaces provide good temperature uniformity and rapid thermal transfer to the load at lower temperatures, suitable for low temperature applications such as annealing, stress relieving, tempering and normalizing. BAF7 offers a choice of chamber capacities ranging from 15 to 45 liters in standard versions. Other chamber capacities/volumes are offered in custom-built models.</p>',
    'image'    => 'assets/images/products/air-re-circulating-furnaces.webp',
    'crumbs'   => [
        './'                           => 'Home',
        'chamber-heating-solutions'    => 'Chamber Furnaces',
        'laboratory-heating-solutions' => 'Laboratory Furnaces',
    ],
    'facts'    => [
        'Maximum temperature'    => '750&deg;C',
        'Continuous temperature' => '700&deg;C',
        'Chamber capacity'       => '15 to 45 litres',
    ],
    'tables'   => [
        [
            'BAF7 sizes and specifications',
            ['Chamber<br>H &times; W &times; D (mm)', 'External<br>H &times; W &times; D (mm)', 'Capacity<br>(litres)', 'Max power<br>(kW)', 'Volts', 'Phase', 'Weight<br>(kg)'],
            [
                ['BAF7/15', 'https://elitefurnaces.com/datasheets/air-re-circulating-furnace-750-c-maximum-baf-7-15.pdf', '220 &times; 220 &times; 305', '730 &times; 585 &times; 810', '15', '3.0', '230V', '1', '88'],
                ['BAF7/31', 'https://elitefurnaces.com/datasheets/air-re-circulating-furnace-750-c-maximum-baf-7-31.pdf', '250 &times; 250 &times; 500', '780 &times; 635 &times; 990', '31', '6.0', '230V', '1', '130'],
                ['BAF7/45', 'https://elitefurnaces.com/datasheets/air-re-circulating-furnace-750-c-maximum-baf-7-45.pdf', '300 &times; 300 &times; 500', '890 &times; 805 &times; 1020', '45', '6.0', '230V', '1', '135'],
            ],
        ],
    ],
    'sections' => [
        [
            'Standard features',
            '<ul><li>Mineral insulated metal sheathed heating elements which are fully insulated from liner.</li> <li>The chamber is fitted with a stainless-steel liner.</li> <li>Outer case is steel sheet coated with epoxy powder paint.</li> <li>Vermiculate board insulation.</li> <li>The fan and air guide system provide continuous movement of air around the workpiece.</li> <li>Vertically lifting door keeps the hot surface away from the user.</li> <li>Standard chimney to assist in the removal of process fumes from the chamber.</li> <li>Positive break door safety switch isolates heating elements from power supply when door is open.</li></ul>',
            'Features',
        ],
        [
            'Optional features',
            '<ul><li>Powered exhaust &amp; Chimney / Chimney with fan.</li> <li>Temperature Indicator, Overtemperature protection system.</li> <li>Multi segment, multi program storage controllers.</li> <li>Gas Inlet, Flowmeter.</li> <li>Time Switch.</li> <li>Access/ Viewing Port.</li> <li>Communications Software (I-Tools).</li></ul>',
            'Options',
        ],
    ],
    'send'     => ['Model or chamber size', 'Maximum temperature', 'What you will heat', 'Atmosphere'],
    'related'  => [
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
