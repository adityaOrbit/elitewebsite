<?php
$page = [
    'title'               => 'Laboratory Ashing Furnaces BSF/A | 1200°C | Elite Thermal',
    'description'         => 'Elite Thermal’s BSF/A lab ashing furnaces deliver reliable ashing up to 1200°C with fast heating, safety features, and multiple chamber sizes for diverse uses.',
    'keywords'            => 'Laboratory Ashing Furnaces, ash test, ash tester, muffle furnace, muffle ovens, ashing furnaces, Muffle furnaces, muffle,  BSF/A, muffle,  BSF/A',
    'image'               => 'https://elitefurnaces.com/assets/images/products/laboratory-ashing-furnaces-bsfa.webp',
    'og_title'            => 'Laboratory Ashing Furnaces | Muffle Furnaces | Elite Furnaces',
    'og_description'      => 'The BSFA ashing furnace provides combustion conditions within the chamber, and improves process fume removal from the chamber.',
    'twitter_title'       => 'Laboratory Ashing Furnaces | Muffle Furnaces | Elite Furnaces',
    'twitter_description' => 'The BSFA ashing furnace provides combustion conditions within the chamber, and improves process fume removal from the chamber.',
];
ob_start(); ?>
<script type="application/ld+json">{
    "@context": "https://schema.org",
    "@type": "Product",
    "name": "Laboratory Ashing Furnaces BSFA",
    "description": "Laboratory ashing furnaces BSFA series designed for precise ash content determination and analytical laboratory testing.",
    "image": [
        "https://elitefurnaces.com/assets/images/products/laboratory-ashing-furnaces-bsfa.webp"
    ],
    "url": "https://elitefurnaces.com/laboratory-ashing-furnaces-bsfa",
    "category": "Ashing Furnaces",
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
            "name": "Ashing Furnaces",
            "item": "https://elitefurnaces.com/precision-ashing-furnaces"
        },
        {
            "@type": "ListItem",
            "position": 3,
            "name": "Laboratory Ashing Furnaces BSFA",
            "item": "https://elitefurnaces.com/laboratory-ashing-furnaces-bsfa"
        }
    ]
}</script>
<!-- Product Schema End -->
<?php
$page['head'] = ob_get_clean();

require_once __DIR__ . '/includes/templates/parts.php';

$product = [
    'code'     => 'BSF12/A',
    'h1'       => 'BSF12/A Laboratory Ashing Furnace, 1200&deg;C',
    'intro'    => '<p>The BSF/A furnace is designed for ashing applications, its design makes it ideal for treating heavier loads, and the processing of material that could contaminate floor mounted heating elements through spillage.</p>
<p>Ideal for ashing foods, plastics, coal &amp; other hydrocarbon materials.</p>',
    'image'    => 'assets/images/products/laboratory-ashing-furnaces.webp',
    'crumbs'   => [
        './'                        => 'Home',
        'chamber-heating-solutions' => 'Chamber Furnaces',
        'precision-ashing-furnaces' => 'Ashing Furnaces',
    ],
    'facts'    => [
        'Maximum temperature'    => '1200&deg;C',
        'Continuous temperature' => '1150&deg;C',
        'Chamber capacity'       => '4 to 45 litres',
    ],
    'tables'   => [
        [
            'BSF12/A sizes and specifications',
            ['Chamber<br>H &times; W &times; D (mm)', 'External<br>H &times; W &times; D (mm)', 'Capacity<br>(litres)', 'Max power<br>(kW)', 'Volts', 'Phase', 'Weight<br>(kg)'],
            [
                ['BSF12/4A', 'https://elitefurnaces.com/datasheets/laboratory-ashing-furnaces-bsfa-bsf-12-4A.pdf', '101 &times; 152 &times; 254', '680 &times; 535 &times; 520', '4', '1.5', '230', '1', '55'],
                ['BSF12/6A', 'https://elitefurnaces.com/datasheets/laboratory-ashing-furnaces-bsfa-bsf-12-6A.pdf', '127 &times; 152 &times; 305', '730 &times; 585 &times; 645', '6', '2.0', '230', '1', '62'],
                ['BSF12/10A', 'https://elitefurnaces.com/datasheets/laboratory-ashing-furnaces-bsfa-bsf-12-10A.pdf', '127 &times; 178 &times; 406', '730 &times; 585 &times; 645', '10', '2.5', '230', '1', '73'],
                ['BSF12/15A', 'https://elitefurnaces.com/datasheets/laboratory-ashing-furnaces-bsfa-bsf-12-15A.pdf', '220 &times; 220 &times; 310', '730 &times; 585 &times; 645', '15', '3.0', '230', '1', '75'],
                ['BSF12/21A', 'https://elitefurnaces.com/datasheets/laboratory-ashing-furnaces-bsfa-bsf-12-21A.pdf', '203 &times; 228 &times; 454', '780 &times; 635 &times; 695', '21', '5.0', '230', '1', '148'],
                ['BSF12/45A', 'https://elitefurnaces.com/datasheets/laboratory-ashing-furnaces-bsfa-bsf-12-45A.pdf', '300 &times; 300 &times; 500', '890 &times; 805 &times; 765', '45', '6.0', '230', '1', '148'],
            ],
        ],
    ],
    'note'     => '<p>Discontinued sizes: BSF12/30A.</p>',
    'sections' => [
        [
            'Standard features',
            '<ul><li>BSF models use heating elements embedded in slabs, mounted on two sides, of the chamber.</li> <li>Low thermal mass insulation permits rapid heating and cooling</li> <li>Outer case manufactured from standard steel sheet finished with a tough yet attractive blue epoxy powder paint.</li> <li>An ashing feature which provides combustion conditions within the chamber, and improved process fume removal from the chamber.</li> <li>Vertically lifting door keeps the hot surface away from the user.</li> <li>Positive break door safety switch isolates chamber from power supply when door is open.</li> <li>This furnace comes with a high end microprocessor PID controller.</li> <li>Replaceable ceramic hearth tile.</li> <li>A large metal chimney is fitted as standard.</li></ul>',
            'Features',
        ],
        [
            'Options',
            '<ul><li>Powered exhaust &amp; Chimney / Chimney with fan.</li> <li>4 side heating elements is available for when heavier loads, or metal retorts are fitted.</li> <li>Temperature Indicator, Overtemperature protection system.</li> <li>Multi segment, multi program storage controllers.</li> <li>Gas Inlet, Flowmeter.</li> <li>Time Switch.</li> <li>Communications Software (I-Tools).</li></ul>',
            'Options',
        ],
        ['Custom designs', '<p>For all Chamber furnaces, Elite Thermal manufactures <a href="custom-chamber-furnaces">custom-built furnaces</a>. Please contact us with your requirement.</p>', ''],
    ],
    'send'     => ['Model or chamber size', 'Maximum temperature', 'What you will heat', 'Atmosphere'],
    'related'  => [
        ['laboratory-ashing-furnaces-bmf', 'assets/images/products/muffle-furnaces.webp', 'BMF11', 'Muffle Furnace for Ashing, 1100&deg;C'],
    ],
];

require __DIR__ . '/includes/templates/product.php';
