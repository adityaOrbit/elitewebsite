<?php
$page = [
    'title'               => 'BIF12 Chamber Furnace | 1200°C Heat Treatment Oven | Elite',
    'description'         => 'Light industrial chamber furnaces with precise temperature control, durable build, and customizable chamber sizes for highly reliable, efficient heat treatment.',
    'keywords'            => 'Light Industrial Chamber Furnaces - BIF 12, 14, 15 & 17, Annealing ovens, Hardening furnaces , Industrial furnaceS, industrial ovens, BIF12, BIF14, BIF15, BIF17',
    'image'               => 'https://elitefurnaces.com/assets/images/products/light-industrial-chamber-furnaces.webp',
    'og_title'            => 'Light Industrial Chamber Furnaces| Elite Furnaces',
    'og_description'      => 'Light Industrial chamber furnaces, BIF series are designed for applications involving heat treatment with operating temperatures up to 1800 &deg;.',
    'twitter_title'       => 'Light Industrial Chamber Furnaces| Elite Furnaces',
    'twitter_description' => 'Light Industrial chamber furnaces, BIF series are designed for applications involving heat treatment with operating temperatures up to 1800 &deg;.',
];
ob_start(); ?>
<script type="application/ld+json">{
    "@context": "https://schema.org",
    "@type": "Product",
    "name": "Light Industrial Chamber Furnaces",
    "description": "Light industrial chamber furnaces built for production environments requiring reliable heating, testing and thermal processing.",
    "image": [
        "https://elitefurnaces.com/assets/images/products/light-industrial-chamber-furnaces.webp"
    ],
    "url": "https://elitefurnaces.com/light-industrial-chamber-furnaces",
    "category": "Industrial Chamber Furnaces",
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
            "name": "Industrial Chamber Furnaces",
            "item": "https://elitefurnaces.com/industrial-chamber-furnaces"
        },
        {
            "@type": "ListItem",
            "position": 3,
            "name": "Light Industrial Chamber Furnaces",
            "item": "https://elitefurnaces.com/light-industrial-chamber-furnaces"
        }
    ]
}</script>
<!-- Product Schema End -->
<?php
$page['head'] = ob_get_clean();

require_once __DIR__ . '/includes/templates/parts.php';

$product = [
    'code'     => 'BIF12',
    'h1'       => 'BIF12 Industrial Chamber Furnace, 1200&deg;C',
    'intro'    => '<p>The BIF12 is a Light Industrial chamber furnace for General purpose heat treatment applications which include - stress relieving, normalising and annealing. BIF12 offers chamber capacity ranging from 72 to 203 liters in standard versions. Other chamber capacities/volumes are offered in custom built models.</p>',
    'image'    => 'assets/images/products/light-industrial-chamber-furnaces-1400-c-to-1700-c-maximum.webp',
    'crumbs'   => [
        './'                          => 'Home',
        'chamber-heating-solutions'   => 'Chamber Furnaces',
        'industrial-chamber-furnaces' => 'Industrial',
    ],
    'facts'    => [
        'Maximum temperature'    => '1200&deg;C',
        'Continuous temperature' => '1150&deg;C',
        'Chamber capacity'       => '72 to 203 litres',
    ],
    'tables'   => [
        [
            'BIF12 sizes and specifications',
            ['Chamber<br>H &times; W &times; D (mm)', 'External<br>H &times; W &times; D (mm)', 'Capacity<br>(litres)', 'Max power<br>(kW)', 'Volts', 'Phase'],
            [
                ['BIF12/72', 'https://elitefurnaces.com/datasheets/light-industrial-chamber-furnaces-bif-12-72.pdf', '300 &times; 400 &times; 600', '860 &times; 825 &times; 945', '72', '14', '400', '3'],
                ['BIF12/102', 'https://elitefurnaces.com/datasheets/light-industrial-chamber-furnaces-bif-12-102.pdf', '350 &times; 450 &times; 650', '1800 &times; 950 &times; 1150', '102', '20', '400', '3'],
                ['BIF12/203', 'https://elitefurnaces.com/datasheets/light-industrial-chamber-furnaces-bif-12-203.pdf', '450 &times; 600 &times; 750', '1950 &times; 1275 &times; 1225', '203', '35', '400', '3'],
            ],
        ],
    ],
    'sections' => [
        [
            'Standard features',
            '<ul><li>Free radiating coiled wire elements on three sides (2 sides with roof) and load bearing Hearth tile.</li> <li>High quality, Low thermal mass insulation for quick response and energy efficiency.</li> <li>Traditional load bearing refractory used for chamber hearth and entrance which protects against damage and supports heavier loads.</li> <li>A manually operated, insulated vertical lift door opens upward and outward, keeping the hot face away from the operator.</li> <li>To ensure maximum operator safety, the positive break door break switch isolates power from the heating elements whenever the door is opened.</li> <li>R-type thermocouple.</li> <li>A small ceramic chimney is fitted as standard.</li> <li>High end Microprocessor PID controller.</li></ul>',
            'Features',
        ],
        [
            'Options',
            '<ul><li>Retorts and gas control systems are available for when processes involve inert or reducing atmospheres.</li> <li>Independent monitoring probes.</li> <li>Calibration/furnace surveys.</li> <li>Over temperature protection controller.</li> <li>Loading/unloading systems.</li> <li>Multi-segment, multi program storage controllers.</li></ul>',
            'Options',
        ],
        ['Custom designs', '<p>For all Chamber furnaces, Elite Thermal manufactures <a href="custom-chamber-furnaces">custom-built furnaces</a>. Please contact us with your requirement.</p>', ''],
    ],
    'send'     => ['Model or chamber size', 'Maximum temperature', 'What you will heat', 'Atmosphere'],
    'related'  => [
        ['light-industrial-chamber-furnaces-bif14-and-bif15', 'assets/images/products/light-industrial-chamber-furnaces-bif14-and-bif15.webp', 'BIF14 and BIF15', 'Industrial Chamber Furnaces, 1400&deg;C and 1500&deg;C'],
        ['light-industrial-chamber-furnaces-bif17', 'assets/images/products/light-industrial-chamber-furnaces-bif17.webp', 'BIF17', 'Industrial Chamber Furnace, 1700&deg;C'],
    ],
];

require __DIR__ . '/includes/templates/product.php';
