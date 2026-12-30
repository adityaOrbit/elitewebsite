<?php
$page = [
    'title'               => 'Vertical Split Tube Furnace TSVH-12 Single Zone - Elite',
    'description'         => 'Vertical Split Tube Furnace TSVH12 provides fast heating/cooling to 1100°C, easy tube access with split design, PID control, and flexible tube size options.',
    'keywords'            => 'Split Tube Furnaces,Temperature Control in Split Tube Furnaces, Vertical split tube furnace, Split Tubular furnace for heat treatment process, Rapid heating furnace , Split gradient tube furnace, Gradient split tube furnaces, High temperature vertical split tube furnaces, inert gas, inert, inerting gas, Heat treatment furnace, Split tube furnace with load device, twin tube furnaces, heating elements, TSVH11,temperature in split',
    'image'               => 'https://elitefurnaces.com/assets/images/products/vertical-split-tube-furnaces-single-zone-tsvh-11.webp',
    'og_title'            => 'Single Zone Vertical Split Tube Furnace TSVH-11 - Elite',
    'og_description'      => 'The TSVH11 is a vertically mounted split tube furnace that delivers exceptional performance, thanks to its high-quality heating elements, effective thermal insulation, and low energy consumption.',
    'twitter_title'       => 'Vertical Split Tube Furnace - Single Zone | Elite Furnaces',
    'twitter_description' => 'The TSVH11 is a vertically mounted split tube furnace that delivers exceptional performance, thanks to its high-quality heating elements, effective thermal insulation, and low energy consumption.',
];
ob_start(); ?>
<script type="application/ld+json">{
    "@context": "https://schema.org",
    "@type": "Product",
    "name": "Vertical Split Tube Furnace Single Zone TSVH-11",
    "description": "Vertical split tube furnace TSVH-11 engineered for advanced thermal processing, catalyst studies and research applications.",
    "image": [
        "https://elitefurnaces.com/assets/images/products/vertical-split-tube-furnaces-single-zone-tsvh-11.webp"
    ],
    "url": "https://elitefurnaces.com/vertical-split-tube-furnaces-single-zone-tsvh-11",
    "category": "Split Tube Furnaces",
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
            "name": "Split Tube Furnaces",
            "item": "https://elitefurnaces.com/high-performance-split-tube-furnaces"
        },
        {
            "@type": "ListItem",
            "position": 3,
            "name": "Vertical Split Tube Furnace Single Zone TSVH-11",
            "item": "https://elitefurnaces.com/vertical-split-tube-furnaces-single-zone-tsvh-11"
        }
    ]
}</script>
<!-- Product Schema End -->
<?php
$page['head'] = ob_get_clean();

require_once __DIR__ . '/includes/templates/parts.php';

$product = [
    'code'     => 'TSVH11',
    'h1'       => 'TSVH11 Single Zone Vertical Split Tube Furnace, 1100&deg;C',
    'intro'    => '<p>The TSVH split tube furnace is designed to meet the needs of \'in-line\' thermal processes, and for when rapid cooling is required.</p>',
    'image'    => 'assets/images/products/vertical-split-tube-furnaces-single-zone-tsvh-11.webp',
    'crumbs'   => [
        './'                                   => 'Home',
        'tube-furnaces'                        => 'Tube Furnaces',
        'high-performance-split-tube-furnaces' => 'Split',
    ],
    'facts'    => [
        'Maximum temperature'    => '1100&deg;C',
        'Continuous temperature' => '1050&deg;C',
        'Furnace bore'           => '90 mm',
        'Heated length'          => '305 to 610 mm',
    ],
    'tables'   => [
        [
            'TSVH11 sizes and specifications',
            ['Furnace bore<br>(mm)', 'Heated length<br>(mm)', 'Max power<br>(kW)', 'Volts', 'Phase', 'External<br>H &times; W &times; D (mm)', 'Weight<br>(kg)', 'Short work tube<br>ID &times; length (mm)', 'Long work tube<br>ID &times; length (mm)'],
            [
                ['TSVH11/90/305', 'https://elitefurnaces.com/datasheets/vertical-split-tube-furnaces-single-zone-tsvh-11-90-305.pdf', '90', '305', '2.1', '230', '1', '538 &times; 405 &times; 660', '37', '75 &times; 450', '75 &times; 700'],
                ['TSVH11/90/457', 'https://elitefurnaces.com/datasheets/vertical-split-tube-furnaces-single-zone-tsvh-11-90-457.pdf', '90', '457', '2.8', '230', '1', '538 &times; 557 &times; 660', '46', '75 &times; 600', '75 &times; 900'],
                ['TSVH11/90/610', 'https://elitefurnaces.com/datasheets/vertical-split-tube-furnaces-single-zone-tsvh-11-90-610.pdf', '90', '610', '4.2', '230', '1', '538 &times; 710 &times; 660', '72', '75 &times; 750', '75 &times; 1050'],
            ],
        ],
    ],
    'note'     => '<p><strong>Order a work tube with this furnace.</strong> The work tube is not supplied as an integral part of the furnace and therefore needs to be purchased with the order as it is an essential accessory. See <a href="tube-furnaces-options-and-accessories">tube furnace accessories</a>.</p>',
    'sections' => [
        [
            'Standard features',
            '<ul><li>This furnace range is vertical mounted and can be supplied with controls mounted as an integral part of the furnace body or in a remote console on two meters of interconnecting cables.</li> <li>This Vertical furnace body is split into two halves and hinged at the rear.</li> <li>The ability to open the furnace makes it easier for operators to exchange the work tube or insert vessels.</li> <li>Energy efficient, high quality, low thermal mass insulation provides fast heating and cooling.</li> <li>A work tube is not supplied as an integral part of the furnace and therefore needs to be ordered with the furnace as it is an essential accessory.</li> <li>The furnace accepts a range of work tubes up to 90mm outside diameter when used with tube reducer inserts.</li> <li>\'N\' type thermocouple is used in these furnaces.</li> <li>High end Microprocessor PID controller.</li></ul>',
            'Features',
        ],
        [
            'Optional features',
            '<ul><li>Work tubes of various materials, lengths and diameters for use in the furnace.</li> <li>The work tubes are available for containment of atmosphere or protection against process contaminants.</li> <li>A variety of triple flange gas tight end seals for work tubes to allow processing under vacuum or gas atmospheres.</li> <li>Multi segment, multi program storage controller.</li> <li>Over temperature controllers.</li></ul>',
            'Options',
        ],
        ['More datasheets', '<ul><li><a href="https://elitefurnaces.com/datasheets/vertical-split-tube-furnaces-single-zone-tsvh-11-30-254.pdf" target="_blank" rel="noopener">TSVH11/30/254 (PDF)</a></li></ul>', ''],
        ['Heating elements', '<p>Free radiating high grade resistance wire elements supported on ceramic tubes.</p>', ''],
        ['Custom designs', '<p>For all Tube furnaces, Elite Thermal manufactures <a href="precision-custom-tube-furnaces">custom-built furnaces</a>. Please write to us with your requirement.</p>', ''],
    ],
    'send'     => ['Model or heated length', 'Maximum temperature', 'Work tube material', 'Atmosphere'],
    'related'  => [
        ['split-tube-furnaces-single-zone-tshh-11', 'assets/images/products/split-tube-furnaces-single-zone-tshh-11.webp', 'TSHH11', 'Single Zone Horizontal Split Tube Furnace, 1100&deg;C'],
        ['vertical-split-tube-furnaces-single-zone-tsvh-12', 'assets/images/products/vertical-split-tube-furnaces-single-zone-tsvh-12.webp', 'TSVH12', 'Single Zone Vertical Split Tube Furnace, 1200&deg;C'],
        ['split-tube-furnaces-single-zone-tshh-12', 'assets/images/products/split-tube-furnaces-single-zone-tshh-12.webp', 'TSHH12', 'Single Zone Horizontal Split Tube Furnace, 1200&deg;C'],
        ['split-tube-furnaces-single-zone-tsvh-17', 'assets/images/products/split-tube-furnaces-single-zone-tsvh-17.webp', 'TSVH17', 'Single Zone Vertical Split Tube Furnace, 1700&deg;C'],
    ],
];

require __DIR__ . '/includes/templates/product.php';
