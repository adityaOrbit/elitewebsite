<?php
$page = [
    'title'               => 'Vertical Split Tube Furnace - Single zone| Elite Furnaces',
    'description'         => 'The TSVH17 is a high temperature split tube furnace allows easy positioning of the work tube or a reactor with fixed end flanges..',
    'keywords'            => 'Split Tube Furnaces, Vertical split tube furnace, Split Tubular furnace for heat treatment process, Rapid heating furnace , Split gradient tube furnace, Gradient split tube furnaces, High temperature vertical split tube furnaces, inert gas, Heat treatment furnace, inert, inerting gas, Split tube furnace with load device, twin tube furnaces, heating elements, TSVH17,temperature in split',
    'image'               => 'https://elitefurnaces.com/assets/images/products/split-tube-furnaces-single-zone-tsvh-17.webp',
    'og_description'      => 'The TSVH17 is a high temperature split tube furnace allows easy positioning of the work tube or a reactor with fixed end flanges.',
    'twitter_description' => 'The TSVH17 is a high temperature split tube furnace allows easy positioning of the work tube or a reactor with fixed end flanges.',
];
ob_start(); ?>
<script type="application/ld+json">{
    "@context": "https://schema.org",
    "@type": "Product",
    "name": "Vertical Split Tube Furnace Single Zone TSVH-17",
    "description": "High-performance vertical split tube furnace TSVH-17 designed for demanding laboratory and industrial thermal applications.",
    "image": [
        "https://elitefurnaces.com/assets/images/products/split-tube-furnaces-single-zone-tsvh-17.webp"
    ],
    "url": "https://elitefurnaces.com/split-tube-furnaces-single-zone-tsvh-17",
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
            "name": "Vertical Split Tube Furnace Single Zone TSVH-17",
            "item": "https://elitefurnaces.com/split-tube-furnaces-single-zone-tsvh-17"
        }
    ]
}</script>
<!-- Product Schema End -->
<?php
$page['head'] = ob_get_clean();

require_once __DIR__ . '/includes/templates/parts.php';

$product = [
    'code'     => 'TSVH17',
    'h1'       => 'TSVH17 Single Zone Vertical Split Tube Furnace, 1700&deg;C',
    'intro'    => '<p>The TSVH17 is a vertical single zone split tube furnace is designed to meets the needs of \'in-line\' thermal processes, and for when rapid cooling is required.</p>',
    'image'    => 'assets/images/products/split-tube-furnaces-single-zone-tsvh-17.webp',
    'crumbs'   => [
        './'                                   => 'Home',
        'tube-furnaces'                        => 'Tube Furnaces',
        'high-performance-split-tube-furnaces' => 'Split',
    ],
    'facts'    => [
        'Maximum temperature'    => '1700&deg;C',
        'Continuous temperature' => '1650&deg;C',
        'Furnace bore'           => '90 mm',
        'Heated length'          => '250 mm',
    ],
    'tables'   => [
        [
            'TSVH17 sizes and specifications',
            ['Furnace bore<br>(mm)', 'Heated length<br>(mm)', 'Max power<br>(kW)', 'Volts', 'Phase', 'External<br>H &times; W &times; D (mm)', 'Weight<br>(kg)', 'Short work tube<br>ID &times; length (mm)', 'Short work tube<br>ID &times; length (mm)'],
            [
                ['TSVH17/90/250', 'https://elitefurnaces.com/datasheets/split-tube-furnaces-single-zone-tsvh-17-90-250.pdf', '90', '250', '4.5', '230', '1', '570 &times; 650 &times; 650', '70', '75 &times; 600', '75 &times; 900'],
            ],
        ],
    ],
    'note'     => '<p><strong>Order a work tube with this furnace.</strong> The work tube is not supplied as an integral part of the furnace and therefore needs to be purchased with the order as it is an essential accessory. See <a href="tube-furnaces-options-and-accessories">tube furnace accessories</a>.</p>',
    'sections' => [
        [
            'Standard features',
            '<ul><li>This furnace may be either bench or floor mounted and is supplied with separate control console with two meters of interconnecting cables.</li> <li>Energy efficient, high quality, low thermal mass insulation provides fast heating and cooling.</li> <li>A work tube is not supplied as an integral part of the furnace and therefore has to be purchased separately.</li> <li>The furnace accepts a range of work tubes up to 90mm outside diameter when used with tube reducer inserts.</li> <li>Temperature Sensor: \'B\' Type thermocouple.</li> <li>High end Microprocessor PID controller.</li> <li>Over temperature controller as standard supply.</li></ul>',
            'Features',
        ],
        [
            'Optional features',
            '<ul><li>Work tubes of varied material, length and diameter.</li> <li>Separate work tubes are available for containment of atmosphere or protection against process contaminants.</li> <li>A variety of triple flanch gas tight end seals for work tubes to allow processing under vacuum or gas atmospheres.</li> <li>Multi segment, multi program storage controllers.</li></ul>',
            'Options',
        ],
        ['Heating elements', '<p>These models are heated on both sides of the chamber by molybdenum Disilicide elements.</p>', ''],
        ['Custom designs', '<p>For all Tube furnaces, Elite Thermal manufactures <a href="precision-custom-tube-furnaces">custom-built furnaces</a>. Please write to us with your requirement.</p>', ''],
    ],
    'send'     => ['Model or heated length', 'Maximum temperature', 'Work tube material', 'Atmosphere'],
    'related'  => [
        ['split-tube-furnaces-single-zone-tshh-11', 'assets/images/products/split-tube-furnaces-single-zone-tshh-11.webp', 'TSHH11', 'Single Zone Horizontal Split Tube Furnace, 1100&deg;C'],
        ['vertical-split-tube-furnaces-single-zone-tsvh-11', 'assets/images/products/vertical-split-tube-furnaces-single-zone-tsvh-11.webp', 'TSVH11', 'Single Zone Vertical Split Tube Furnace, 1100&deg;C'],
        ['vertical-split-tube-furnaces-single-zone-tsvh-12', 'assets/images/products/vertical-split-tube-furnaces-single-zone-tsvh-12.webp', 'TSVH12', 'Single Zone Vertical Split Tube Furnace, 1200&deg;C'],
        ['split-tube-furnaces-single-zone-tshh-12', 'assets/images/products/split-tube-furnaces-single-zone-tshh-12.webp', 'TSHH12', 'Single Zone Horizontal Split Tube Furnace, 1200&deg;C'],
    ],
];

require __DIR__ . '/includes/templates/product.php';
