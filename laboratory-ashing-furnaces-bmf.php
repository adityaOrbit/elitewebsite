<?php
$page = [
    'title'               => 'Muffle Furnace BMF11 | Lab Ashing Furnace 1100°C | ETS',
    'description'         => 'BMF11 muffle furnace by Elite Thermal offers accurate ashing up to 1100°C with advanced safety features, programmable controls, and 3L or 7L chamber sizes.',
    'keywords'            => 'Laboratory Ashing Furnaces, ash test, ash tester, muffle furnace, muffle ovens, ashing furnaces, Muffle furnaces, muffle,  BMF11, BMF12',
    'image'               => 'https://elitefurnaces.com/assets/images/products/laboratory-ashing-furnaces-bmf.webp',
    'og_title'            => 'Laboratory Ashing Furnaces BMF | Muffle Furnaces - BMF11 & BMF12  | Elite Furnaces',
    'og_description'      => 'BMF11 & BMF12 muffle furnaces feature a pre-heated airflow system and large chimney to ensure good combustion conditions within the chamber.',
    'twitter_title'       => 'Laboratory Ashing Furnaces BMF | Muffle Furnaces - BMF11 & BMF12  | Elite Furnaces',
    'twitter_description' => 'BMF11 & BMF12 muffle furnaces feature a pre-heated airflow system and large chimney to ensure good combustion conditions within the chamber.',
];
ob_start(); ?>
<script type="application/ld+json">{
    "@context": "https://schema.org",
    "@type": "Product",
    "name": "Laboratory Ashing Furnaces BMF",
    "description": "BMF laboratory ashing furnaces providing accurate and consistent performance for ash analysis and sample preparation.",
    "image": [
        "https://elitefurnaces.com/assets/images/products/laboratory-ashing-furnaces-bmf.webp"
    ],
    "url": "https://elitefurnaces.com/laboratory-ashing-furnaces-bmf",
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
            "name": "Laboratory Ashing Furnaces BMF",
            "item": "https://elitefurnaces.com/laboratory-ashing-furnaces-bmf"
        }
    ]
}</script>
<!-- Product Schema End -->
<style> 
@media (min-width: 1200px) { 
 .slick-slide {
    margin: 15px;
    transition: opacity 0.3s ease, visibility 0.3s ease, box-shadow 0.4s ease;
     height: auto!important; 
} 
}
</style>
<?php
$page['head'] = ob_get_clean();

require_once __DIR__ . '/includes/templates/parts.php';

$product = [
    'code'     => 'BMF11',
    'h1'       => 'BMF11 Muffle Furnace for Ashing, 1100&deg;C',
    'intro'    => '<p>BMF11 is designed for general purposes as well as ashing applications and features a pre-heated airflow system and large chimney to ensure good combustion conditions.</p>',
    'image'    => 'assets/images/products/muffle-furnaces.webp',
    'crumbs'   => [
        './'                        => 'Home',
        'chamber-heating-solutions' => 'Chamber Furnaces',
        'precision-ashing-furnaces' => 'Ashing Furnaces',
    ],
    'facts'    => [
        'Maximum temperature'    => '1100&deg;C',
        'Continuous temperature' => '1050&deg;C',
        'Chamber capacity'       => '3 to 7 litres',
    ],
    'tables'   => [
        [
            'BMF11 sizes and specifications',
            ['Chamber<br>H &times; W &times; D (mm)', 'External<br>H &times; W &times; D (mm)', 'Capacity<br>(litres)', 'Max power<br>(kW)', 'Volts', 'Phase', 'Weight<br>(kg)'],
            [
                ['BMF11/3', 'https://elitefurnaces.com/datasheets/laboratory-ashing-furnaces-bmf-11-3.pdf', '90 &times; 150 &times; 235', '593 &times; 400 &times; 505', '3', '2.0', '230', '1', '36'],
                ['BMF11/7', 'https://elitefurnaces.com/datasheets/laboratory-ashing-furnaces-bmf-11-7.pdf', '130 &times; 180 &times; 310', '680 &times; 535 &times; 520', '7', '2.5', '230', '1', '39'],
            ],
        ],
    ],
    'sections' => [
        [
            'Standard features',
            '<ul><li>3 &amp; 7 litre chamber volumes are available.</li> <li>Vertically lifting door keeps the hot surface away from the user.</li> <li>Positive break door safety switch that isolates chamber from power supply when door is open.</li> <li>These furnaces are equipped with an Elite VRP controller, which includes 8 programs, each with 8 segments as standard. In addition, furnaces with Eurotherm controllers are also available. Other multi-segment, multi-program storage controllers are available as an option.</li> <li>Its design makes it ideal for Ashing of Coal &amp; coke samples.</li> <li>A large metal chimney is fitted as standard.</li></ul>',
            'Features',
        ],
        [
            'Options',
            '<ul><li>Powered exhaust &amp; Chimney / Chimney with fan.</li> <li>Temperature Indicator, Overtemperature protection system.</li> <li>Multi segment, multi program storage controllers.</li> <li>Gas Inlet, Flowmeter.</li> <li>Time Switch.</li> <li>Communications Software (I-Tools).</li></ul>',
            'Options',
        ],
        ['Custom designs', '<p>For all Chamber furnaces, Elite Thermal manufactures <a href="custom-chamber-furnaces">custom-built furnaces</a>. Please contact us with your requirement.</p>', ''],
    ],
    'send'     => ['Model or chamber size', 'Maximum temperature', 'What you will heat', 'Atmosphere'],
    'related'  => [
        ['laboratory-ashing-furnaces-bsfa', 'assets/images/products/laboratory-ashing-furnaces.webp', 'BSF12/A', 'Laboratory Ashing Furnace, 1200&deg;C'],
    ],
];

require __DIR__ . '/includes/templates/product.php';
