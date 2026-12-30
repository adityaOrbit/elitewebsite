<?php
$page = [
    'title'         => 'BIF17 Light Industrial Chamber Furnace for Labs - Elite',
    'description'   => 'BIF17 delivers uniform heat distribution and temperature accuracy for small-scale industrial and research operations.',
    'keywords'      => 'BIF17 Furnace, Light Industrial Furnace, Chamber Furnace, Lab Furnace',
    'image'         => 'https://elitefurnaces.com/assets/images/products/light-industrial-chamber-furnaces-bif17.webp',
    'og_title'      => 'BIF17 Light Industrial Chamber Furnace for Labs - Elite Furnaces',
    'twitter_title' => 'BIF17 Light Industrial Chamber Furnace for Labs - Elite Furnaces',
];
ob_start(); ?>
<script type="application/ld+json">{
    "@context": "https://schema.org",
    "@type": "Product",
    "name": "Light Industrial Chamber Furnaces-BIF17",
    "description": "BIF17 delivers uniform heat distribution and temperature accuracy for small-scale industrial and research operations.",
    "image": [
        "https://elitefurnaces.com/assets/images/products/light-industrial-chamber-furnaces-bif17.webp"
    ],
    "url": "https://elitefurnaces.com/light-industrial-chamber-furnaces-bif17",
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
            "name": "Light Industrial Chamber Furnaces-BIF17",
            "item": "https://elitefurnaces.com/light-industrial-chamber-furnaces-bif17"
        }
    ]
}</script>
<!-- Product Schema End -->
<?php
$page['head'] = ob_get_clean();

require_once __DIR__ . '/includes/templates/parts.php';

$product = [
    'code'     => 'BIF17',
    'h1'       => 'BIF17 Industrial Chamber Furnace, 1700&deg;C',
    'intro'    => '<p>The BIF17 furnaces are designed for high temperature heat treatment applications for high temperature materials such as precious metals &amp; technical ceramics. BIF17 offers chamber capacity ranging from 82 to 227 liters in standard versions. Other chamber capacities/volumes are offered in custom-built models.</p>',
    'image'    => 'assets/images/products/light-industrial-chamber-furnaces-bif17.webp',
    'crumbs'   => [
        './'                          => 'Home',
        'chamber-heating-solutions'   => 'Chamber Furnaces',
        'industrial-chamber-furnaces' => 'Industrial',
    ],
    'facts'    => [
        'Maximum temperature'    => '1700&deg;C',
        'Continuous temperature' => '1650&deg;C',
        'Chamber capacity'       => '82 to 227 litres',
    ],
    'tables'   => [
        [
            'BIF17 sizes and specifications',
            ['Chamber<br>H &times; W &times; D (mm)', 'External<br>H &times; W &times; D (mm)', 'Capacity<br>(litres)', 'Max power<br>(kW)', 'Volts', 'Phase'],
            [
                ['BIF17/82', 'https://elitefurnaces.com/datasheets/light-industrial-chamber-furnaces-bif-17-82.pdf', '450 &times; 300 &times; 610', '1830 &times; 1010 &times; 1000', '82', '24', '400', '3'],
                ['BIF17/91', 'https://elitefurnaces.com/datasheets/light-industrial-chamber-furnaces-bif-17-91.pdf', '450 &times; 450 &times; 450', '1960 &times; 1510 &times; 1125', '91', '24', '400', '3'],
                ['BIF17/227', 'https://elitefurnaces.com/datasheets/light-industrial-chamber-furnaces-bif-17-227.pdf', '610 &times; 610 &times; 610', '2150 &times; 1610 &times; 1200', '227', '36', '400', '3'],
            ],
        ],
    ],
    'sections' => [
        [
            'Standard features',
            '<ul><li>Substantial Molybdenum Disilicide loop elements mounted on 2 chamber sides.</li> <li>Dense refractory front vestibule, chamber floor and part side walls; remainder low thermal mass ceramic fibre materials.</li> <li>Robust rolled hollow section steel framework with folded edge infill panels, all finished in a durable stoved epoxy enamel.</li> <li>Overtemperature protection system included as standard.</li> <li>The furnace is fitted with an electrically operated upward opening door on a parallel link that keeps the hot face away from the operator.</li> <li>B-type thermocouple.</li> <li>High end Microprocessor PID controller.</li> <li>A small ceramic chimney is fitted as standard.</li> <li>PHASE CONTROL: Phase angle fired thyristor unit in conjunction with a low voltage secondary isolating transformer provides the heating elements with correct operating parameters.</li></ul>',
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
        ['light-industrial-chamber-furnaces', 'assets/images/products/light-industrial-chamber-furnaces.webp', 'BIF12', 'Industrial Chamber Furnace, 1200&deg;C'],
        ['light-industrial-chamber-furnaces-bif14-and-bif15', 'assets/images/products/light-industrial-chamber-furnaces-bif14-and-bif15.webp', 'BIF14 and BIF15', 'Industrial Chamber Furnaces, 1400&deg;C and 1500&deg;C'],
    ],
];

require __DIR__ . '/includes/templates/product.php';
