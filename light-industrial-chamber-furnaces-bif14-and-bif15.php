<?php
$page = [
    'title'         => 'BIF14 and BIF15 Light Industrial Chamber Furnaces - Elite',
    'description'   => 'Compact and reliable, BIF14 and BIF15 models offer efficient heating for laboratory and light-duty industrial applications.',
    'keywords'      => 'BIF14 Furnace, BIF15 Furnace, Light Industrial Furnace, Chamber Furnace',
    'image'         => 'https://elitefurnaces.com/assets/images/products/light-industrial-chamber-furnaces-bif14-and-bif15.webp',
    'og_title'      => 'BIF14 and BIF15 Light Industrial Chamber Furnaces - Elite Furnaces',
    'twitter_title' => 'BIF14 and BIF15 Light Industrial Chamber Furnaces - Elite Furnaces',
];
ob_start(); ?>
<script type="application/ld+json">{
    "@context": "https://schema.org",
    "@type": "Product",
    "name": "Light Industrial Chamber Furnaces-BIF14 and BIF15",
    "description": "Compact and reliable, BIF14 and BIF15 models offer efficient heating for laboratory and light-duty industrial applications.",
    "image": [
        "https://elitefurnaces.com/assets/images/products/light-industrial-chamber-furnaces-bif14-and-bif15.webp"
    ],
    "url": "https://elitefurnaces.com/light-industrial-chamber-furnaces-bif14-and-bif15",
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
            "name": "Light Industrial Chamber Furnaces-BIF14 and BIF15",
            "item": "https://elitefurnaces.com/light-industrial-chamber-furnaces-bif14-and-bif15"
        }
    ]
}</script>
<!-- Product Schema End -->
<?php
$page['head'] = ob_get_clean();

require_once __DIR__ . '/includes/templates/parts.php';

$product = [
    'code'     => 'BIF14 and BIF15',
    'h1'       => 'BIF14 and BIF15 Industrial Chamber Furnaces, 1400&deg;C and 1500&deg;C',
    'intro'    => '<p>The BIF14 and BIF15 are light industrial chamber furnaces designed for general-purpose heat treatment applications, including stress relieving, normalizing, and annealing. These models offer a standard chamber capacity ranging from 102 to 203 liters, with custom-built options available for other capacities and volumes.</p>',
    'image'    => 'assets/images/products/light-industrial-chamber-furnaces-bif14-and-bif15.webp',
    'crumbs'   => [
        './'                          => 'Home',
        'chamber-heating-solutions'   => 'Chamber Furnaces',
        'industrial-chamber-furnaces' => 'Industrial',
    ],
    'facts'    => [
        'Maximum temperature'    => '1400 to 1500&deg;C',
        'Continuous temperature' => '1350 to 1450&deg;C',
        'Chamber capacity'       => '102 to 203 litres',
    ],
    'tables'   => [
        [
            'BIF14 and BIF15 sizes and specifications',
            ['Max temp<br>(&deg;C)', 'Max continuous<br>(&deg;C)', 'Chamber<br>H &times; W &times; D (mm)', 'External<br>H &times; W &times; D (mm)', 'Capacity<br>(litres)', 'Max power<br>(kW)', 'Volts', 'Phase'],
            [
                ['BIF14/102', 'https://elitefurnaces.com/datasheets/light-industrial-chamber-furnaces-bif-14-102.pdf', '1400', '1350', '350 &times; 450 &times; 650', '1800 &times; 950 &times; 1150', '102', '30', '400', '3'],
                ['BIF14/203', 'https://elitefurnaces.com/datasheets/light-industrial-chamber-furnaces-bif-14-203.pdf', '1400', '1350', '450 &times; 600 &times; 750', '1950 &times; 1275 &times; 1225', '203', '45', '400', '3'],
                ['BIF15/102', 'https://elitefurnaces.com/datasheets/light-industrial-chamber-furnaces-bif-15-102.pdf', '1500', '1450', '350 &times; 450 &times; 650', '1800 &times; 950 &times; 1150', '102', '30', '400', '3'],
                ['BIF15/203', 'https://elitefurnaces.com/datasheets/light-industrial-chamber-furnaces-bif-15-203.pdf', '1500', '1450', '450 &times; 600 &times; 750', '1950 &times; 1275 &times; 1225', '203', '45', '400', '3'],
            ],
        ],
    ],
    'sections' => [
        [
            'Standard features',
            '<ul><li>Silicon carbide elements which radiate heat direct onto the workpiece provides rapid heating and cooling and low running costs.</li> <li>Generally low thermal mass insulation with brick front and hearth.</li> <li>The furnace is fitted with an electrically operated upward opening door on a parallel link that keeps the hot face away from the operator.</li> <li>Overtemperature protection system included as standard.</li> <li>R-type thermocouple.</li> <li>High end Microprocessor PID controller.</li> <li>To ensure maximum operator safety, a positive break door switch isolates power from the heating elements whenever the door is opened.</li> <li>A small ceramic chimney is fitted as standard.</li></ul>',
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
        ['light-industrial-chamber-furnaces-bif17', 'assets/images/products/light-industrial-chamber-furnaces-bif17.webp', 'BIF17', 'Industrial Chamber Furnace, 1700&deg;C'],
    ],
];

require __DIR__ . '/includes/templates/product.php';
