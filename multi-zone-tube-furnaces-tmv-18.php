<?php
$page = [
    'title'               => 'TMV18 Multi-Zone Vertical Tube Furnace | Elite Furnaces',
    'description'         => 'The TMV18 furnace provides uniform heating up to 1800°C with advanced PID control, safety covers, and customizable work tubes for various lab applications.',
    'keywords'            => 'Multi Zone Tube Furnace - TMV18, Three zone tube furnaces, multi zone tube furnaces, Two zone furnace, individually temperature-controlled zones, independent zone temperature furnaces, Three heating zones, High temperature furnace,  multi zone horizontal tube furnace, two zone horizontal tube furnace, 3 zone research furnace, gradient tube furnaces, TMH12, inert gas, inert, inerting gas, high temperature furnaces, Heating elements',
    'image'               => 'https://elitefurnaces.com/assets/images/products/multi-zone-tube-furnaces-tmv-18.webp',
    'og_title'            => 'Multi Zone Tube Furnace - TMV18 | Elite Furnaces',
    'og_description'      => 'The TMV18 is a vertical mounted three-zone high temperature tube furnaces with high-quality heating elements, numerous heated lengths, diameters, high-grade insulation design, excellent uniformity and rapid heating rates.',
    'twitter_title'       => 'Multi Zone Tube Furnace - TMV18 | Elite Furnaces',
    'twitter_description' => 'The TMV18 is a vertical mounted three-zone high temperature tube furnaces with high-quality heating elements, numerous heated lengths, diameters, high-grade insulation design, excellent uniformity and rapid heating rates.',
];
ob_start(); ?>
<script type="application/ld+json">{
    "@context": "https://schema.org",
    "@type": "Product",
    "name": "Multi Zone Tube Furnace TMV-18",
    "description": "Vertical multi zone tube furnace TMV-18 designed for demanding research and production environments.",
    "image": [
        "https://elitefurnaces.com/assets/images/products/multi-zone-tube-furnaces-tmv-18.webp"
    ],
    "url": "https://elitefurnaces.com/multi-zone-tube-furnaces-tmv-18",
    "category": "Multi Zone Tube Furnaces",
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
            "name": "Multi Zone Tube Furnaces",
            "item": "https://elitefurnaces.com/advanced-multi-zone-tube-furnaces"
        },
        {
            "@type": "ListItem",
            "position": 3,
            "name": "Multi Zone Tube Furnace TMV-18",
            "item": "https://elitefurnaces.com/multi-zone-tube-furnaces-tmv-18"
        }
    ]
}</script>
<!-- Product Schema End -->
<?php
$page['head'] = ob_get_clean();

require_once __DIR__ . '/includes/templates/parts.php';

$product = [
    'code'     => 'TMV18(Z3)',
    'h1'       => 'TMV18(Z3) Multi Zone Vertical Tube Furnace, 1800&deg;C',
    'intro'    => '<p>The TMV18(Z3) furnace is a vertical-mounted tube furnace with a separate control console, ideal for most general laboratory thermal processing applications.</p>',
    'image'    => 'assets/images/products/multi-zone-tube-furnaces-tmv-12.webp',
    'crumbs'   => [
        './'                                => 'Home',
        'tube-furnaces'                     => 'Tube Furnaces',
        'advanced-multi-zone-tube-furnaces' => 'Multi Zone',
    ],
    'facts'    => [
        'Maximum temperature'    => '1800&deg;C',
        'Continuous temperature' => '1750&deg;C',
        'Tube diameter'          => '50 to 75 mm',
        'Heated length'          => '610 mm',
    ],
    'tables'   => [
        [
            'TMV18(Z3) sizes and specifications',
            ['Tube diameter<br>ID (mm)', 'Heated length<br>(mm)', 'Zone sizes<br>1 &times; 2 &times; 3 (mm)', 'Nominal power<br>(kW)', 'Volts', 'Phase', 'External<br>H &times; W &times; D (mm)', 'Weight<br>(kg)', 'Short work tube<br>ID &times; length (mm)', 'Long work tube<br>ID &times; length (mm)'],
            [
                ['TMV18(Z3)/50/610', 'https://elitefurnaces.com/datasheets/multi-zone-tube-furnaces-tmv-18-(Z3)-50-610.pdf', '50', '610', '165 &times; 290 &times; 165', '8.5', '400', '3+N', '900 &times; 800', '&ndash;', '50 &times; 1200', '50 &times; 1350'],
                ['TMV18(Z3)/75/610', 'https://elitefurnaces.com/datasheets/multi-zone-tube-furnaces-tmv-18-(Z3)-75-610.pdf', '75', '610', '165 &times; 290 &times; 165', '8.5', '400', '3+N', '900 &times; 800', '&ndash;', '75 &times; 1200', '75 &times; 1350'],
            ],
        ],
    ],
    'note'     => '<p><strong>Order a work tube with this furnace.</strong> The work tube is not supplied as an integral part of the furnace and therefore needs to be purchased with the order as it is an essential accessory. See <a href="tube-furnaces-options-and-accessories">tube furnace accessories</a>.</p><p>For Multi-zone Tube furnaces, we can supply:</p><ul><li>Two or more zones.</li><li>Split-tube furnaces with multi-zone configuration also available.</li><li>Other temperatures that are not specified.</li><li>Other Tube diameters and lengths that are not specified</li></ul>',
    'sections' => [
        [
            'Standard features',
            '<ul><li>The TMV18(Z3) furnaces are designed to give a longer uniform centre zone temperature than that of the single zone tube furnace models of the same length.</li> <li>All TMV18(Z3) models are controlled by retransmission of set point from the centre zone controller to the end zone controllers.</li> <li>A work tube is not supplied as an integral part of the furnace and therefore needs to be ordered with the furnace as it is an essential accessory.</li> <li>Protective outer mesh covers for improved operator safety.</li> <li>Low thermal mass insulation used throughout for maximum thermal efficiency and stability.</li> <li>\'B\' type Thermocouples are used in these furnaces.</li> <li>Over temperature protection is included in the standard specification.</li> <li>High end Microprocessor PID controller.</li> <li>Horizontal models are supplied as standard with controls in the base.</li> <li>Single, Phase angle fired thyristor unit in conjunction with a low voltage secondary winding isolating transformer providing the correct operating parameters for the heating elements.</li></ul>',
            'Features',
        ],
        [
            'Options',
            '<ul><li>Work tubes of various materials, lengths and diameters for use in the furnace</li> <li>Two or more zones are also available</li> <li>Independent control of each zone is also available</li> <li>The work tubes are available for containment of atmosphere or protection against process contaminants</li> <li>A variety of triple flange gas tight end seals for work tubes to allow processing under gas atmospheres</li> <li>Multi segment, multi program storage controllers</li> <li>Thermal Radiation Screens/Shields</li> <li>A wide range of furnace mounting configurations, such as Tripod stands, Wall-Mounted Brackets, L-stands, Custom Adjustable Stands, etc.</li></ul>',
            'Options',
        ],
        ['Heating elements', '<p>Molybdenum tungsten Disilicide heating elements are mounted along the front and rear walls of the furnace chamber.</p>', ''],
    ],
    'send'     => ['Model or heated length', 'Maximum temperature', 'Work tube material', 'Atmosphere'],
    'related'  => [
        ['multi-zone-tube-furnaces-tmh-12', 'assets/images/products/multi-zone-tube-furnaces-tmh-12.webp', 'TMH12(Z3)', 'Multi Zone Horizontal Tube Furnace, 1200&deg;C'],
        ['multi-zone-tube-furnaces-tmv-12', 'assets/images/products/multi-zone-tube-furnaces-tmv-12.webp', 'TMV12(Z3)', 'Multi Zone Vertical Tube Furnace, 1200&deg;C'],
        ['multi-zone-tube-furnaces-tmh-15', 'assets/images/products/multi-zone-tube-furnaces-tmh-15.webp', 'TMH15(Z3)', 'Multi Zone Horizontal Tube Furnace, 1500&deg;C'],
        ['multi-zone-tube-furnaces-tmv-15', 'assets/images/products/multi-zone-tube-furnaces-tmv-15.webp', 'TMV15(Z3)', 'Multi Zone Vertical Tube Furnace, 1500&deg;C'],
        ['multi-zone-tube-furnaces-tmh-16', 'assets/images/products/multi-zone-tube-furnaces-tmh-16.webp', 'TMH16(Z3)', 'Multi Zone Horizontal Tube Furnace, 1600&deg;C'],
        ['multi-zone-tube-furnaces-tmv-16', 'assets/images/products/multi-zone-tube-furnaces-tmv16.webp', 'TMV16(Z3)', 'Multi Zone Vertical Tube Furnace, 1600&deg;C'],
        ['multi-zone-tube-furnaces-tmh-17', 'assets/images/products/multi-zone-tube-furnaces-tmh-17.webp', 'TMH17(Z3)', 'Multi Zone Horizontal Tube Furnace, 1700&deg;C'],
        ['multi-zone-tube-furnaces-tmv-17', 'assets/images/products/multi-zone-tube-furnaces-tmv-12.webp', 'TMV17(Z3)', 'Multi Zone Vertical Tube Furnace, 1700&deg;C'],
        ['multi-zone-tube-furnaces-tmh-18', 'assets/images/products/multi-zone-tube-furnaces-tmh-18.webp', 'TMH18(Z3)', 'Multi Zone Horizontal Tube Furnace, 1800&deg;C'],
    ],
];

require __DIR__ . '/includes/templates/product.php';
