<?php
$page = [
    'title'               => 'Multi Zone Horizontal Tube Furnaces | TMH17 | Elite Furnaces',
    'description'         => 'TMH17 multi-zone tube furnace with 3-zone control, uniform heating to 1700°C, efficient insulation, and safety features. Ideal for lab use. Contact us today!',
    'keywords'            => 'Multi Zone Tube Furnace - TMH17, Three zone tube furnaces, multi zone tube furnaces, Two zone furnace, individually temperature-controlled zones, independent zone temperature furnaces, Three heating zones, High temperature furnace,  multi zone horizontal tube furnace, two zone horizontal tube furnace, 3 zone research furnace, gradient tube furnaces, TMH12, inert gas, inert, inerting gas, high temperature furnaces, Heating elements',
    'image'               => 'https://elitefurnaces.com/assets/images/products/multi-zone-tube-furnaces-tmh-17.webp',
    'og_title'            => 'Multi Zone Tube Furnace - TMH17 | Elite Furnaces',
    'og_description'      => 'The TMH17 is a three-zone high temperature tube furnaces with high-quality heating elements, numerous heated lengths, diameters, high-grade insulation design, excellent uniformity and rapid heating rates.',
    'twitter_title'       => 'Multi Zone Tube Furnace - TMH17 | Elite Furnaces',
    'twitter_description' => 'The TMH17 is a three-zone high temperature tube furnaces with high-quality heating elements, numerous heated lengths, diameters, high-grade insulation design, excellent uniformity and rapid heating rates.',
];
ob_start(); ?>
<script type="application/ld+json">{
    "@context": "https://schema.org",
    "@type": "Product",
    "name": "Multi Zone Tube Furnace TMH-17",
    "description": "Multi zone tube furnace TMH-17 providing accurate temperature distribution and process reliability.",
    "image": [
        "https://elitefurnaces.com/assets/images/products/multi-zone-tube-furnaces-tmh-17.webp"
    ],
    "url": "https://elitefurnaces.com/multi-zone-tube-furnaces-tmh-17",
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
            "name": "Multi Zone Tube Furnace TMH-17",
            "item": "https://elitefurnaces.com/multi-zone-tube-furnaces-tmh-17"
        }
    ]
}</script>
<!-- Product Schema End -->
<?php
$page['head'] = ob_get_clean();

require_once __DIR__ . '/includes/templates/parts.php';

$product = [
    'code'     => 'TMH17(Z3)',
    'h1'       => 'TMH17(Z3) Multi Zone Horizontal Tube Furnace, 1700&deg;C',
    'intro'    => '<p>The TMH17(Z3) furnace is a floor mounted tube furnace ideal for most general laboratory thermal processing applications. May also be available in bench mounting form to special order.</p>',
    'image'    => 'assets/images/products/multi-zone-tube-furnaces-tmh-17.webp',
    'crumbs'   => [
        './'                                => 'Home',
        'tube-furnaces'                     => 'Tube Furnaces',
        'advanced-multi-zone-tube-furnaces' => 'Multi Zone',
    ],
    'facts'    => [
        'Maximum temperature'    => '1700&deg;C',
        'Continuous temperature' => '1650&deg;C',
        'Tube diameter'          => '50 to 75 mm',
        'Heated length'          => '450 to 610 mm',
    ],
    'tables'   => [
        [
            'TMH17(Z3) sizes and specifications',
            ['Tube diameter<br>ID (mm)', 'Heated length<br>(mm)', 'Zone sizes<br>1 &times; 2 &times; 3 (mm)', 'Nominal power<br>(kW)', 'Volts', 'Phase', 'External<br>H &times; W &times; D (mm)', 'Weight<br>(kg)', 'Short work tube<br>ID &times; length (mm)', 'Long work tube<br>ID &times; length (mm)'],
            [
                ['TMH17(Z3)/50/450', 'https://elitefurnaces.com/datasheets/multi-zone-tube-furnaces-tmh-17-(Z3)-50-450.pdf', '50', '450', '100 &times; 250 &times; 100', '9.0', '230', '1', '1550 &times; 835 &times; 650', '280', '50 &times; 900', '50 &times; 1200'],
                ['TMH17(Z3)/75/450', 'https://elitefurnaces.com/datasheets/multi-zone-tube-furnaces-tmh-17-(Z3)-75-450.pdf', '75', '450', '100 &times; 250 &times; 100', '9.0', '230', '1', '1550 &times; 835 &times; 650', '280', '75 &times; 900', '75 &times; 1200'],
                ['TMH17(Z3)/50/610', 'https://elitefurnaces.com/datasheets/multi-zone-tube-furnaces-tmh-17-(Z3)-50-610.pdf', '50', '610', '165 &times; 290 &times; 165', '10.0', '230', '1', '1550 &times; 995 &times; 650', '310', '50 &times; 1200', '50 &times; 1500'],
                ['TMH17(Z3)/75/610', 'https://elitefurnaces.com/datasheets/multi-zone-tube-furnaces-tmh-17-(Z3)-75-610.pdf', '75', '610', '165 &times; 290 &times; 165', '10.0', '230', '1', '1550 &times; 995 &times; 650', '310', '75 &times; 1200', '75 &times; 1500'],
            ],
        ],
    ],
    'note'     => '<p><strong>Order a work tube with this furnace.</strong> The work tube is not supplied as an integral part of the furnace and therefore needs to be purchased with the order as it is an essential accessory. See <a href="tube-furnaces-options-and-accessories">tube furnace accessories</a>.</p><p>For Multi-zone Tube furnaces, we can supply:</p><ul><li>Two or more zones.</li><li>Split-tube furnaces with multi-zone configuration also available.</li><li>Other temperatures that are not specified.</li><li>Other Tube diameters and lengths that are not specified</li></ul>',
    'sections' => [
        [
            'Standard features',
            '<ul><li>The TMH17(Z3) furnaces are designed to give a longer uniform centre zone temperature than that of the single zone tube furnace models of the same length.</li> <li>All TMH17(Z3) models are controlled by retransmission of set point from the centre zone controller to the end zone controllers.</li> <li>Low thermal mass insulation used throughout for maximum thermal efficiency and stability.</li> <li>\'B\' type Thermocouples are used in these furnaces.</li> <li>A work tube is not supplied as an integral part of the furnace and therefore needs to be ordered with the furnace as it is an essential accessory.</li> <li>High end Microprocessor PID controller.</li> <li>Over temperature protection is included in the standard specification.</li> <li>Horizontal models are supplied as standard with controls in the base.</li> <li>Single, Phase angle fired thyristor unit in conjunction with a low voltage secondary winding isolating transformer providing the correct operating parameters for the heating elements.</li></ul>',
            'Features',
        ],
        [
            'Options',
            '<ul><li>Work tubes of various materials, lengths and diameters for use in the furnace</li> <li>Two or more zones are also available</li> <li>Independent control of each zone is also available</li> <li>The work tubes are available for containment of atmosphere or protection against process contaminants</li> <li>A variety of triple flange gas tight end seals for work tubes to allow processing under gas atmospheres</li> <li>Multi segment, multi program storage controller</li> <li>Thermal Radiation Screens/Shields</li></ul>',
            'Options',
        ],
        ['Heating elements', '<p>High-end Molybdenum Disilicide single loop elements mounted along the front and rear walls of the furnace chamber.</p>', ''],
    ],
    'send'     => ['Model or heated length', 'Maximum temperature', 'Work tube material', 'Atmosphere'],
    'related'  => [
        ['multi-zone-tube-furnaces-tmh-12', 'assets/images/products/multi-zone-tube-furnaces-tmh-12.webp', 'TMH12(Z3)', 'Multi Zone Horizontal Tube Furnace, 1200&deg;C'],
        ['multi-zone-tube-furnaces-tmv-12', 'assets/images/products/multi-zone-tube-furnaces-tmv-12.webp', 'TMV12(Z3)', 'Multi Zone Vertical Tube Furnace, 1200&deg;C'],
        ['multi-zone-tube-furnaces-tmh-15', 'assets/images/products/multi-zone-tube-furnaces-tmh-15.webp', 'TMH15(Z3)', 'Multi Zone Horizontal Tube Furnace, 1500&deg;C'],
        ['multi-zone-tube-furnaces-tmv-15', 'assets/images/products/multi-zone-tube-furnaces-tmv-15.webp', 'TMV15(Z3)', 'Multi Zone Vertical Tube Furnace, 1500&deg;C'],
        ['multi-zone-tube-furnaces-tmh-16', 'assets/images/products/multi-zone-tube-furnaces-tmh-16.webp', 'TMH16(Z3)', 'Multi Zone Horizontal Tube Furnace, 1600&deg;C'],
        ['multi-zone-tube-furnaces-tmv-16', 'assets/images/products/multi-zone-tube-furnaces-tmv16.webp', 'TMV16(Z3)', 'Multi Zone Vertical Tube Furnace, 1600&deg;C'],
        ['multi-zone-tube-furnaces-tmv-17', 'assets/images/products/multi-zone-tube-furnaces-tmv-12.webp', 'TMV17(Z3)', 'Multi Zone Vertical Tube Furnace, 1700&deg;C'],
        ['multi-zone-tube-furnaces-tmh-18', 'assets/images/products/multi-zone-tube-furnaces-tmh-18.webp', 'TMH18(Z3)', 'Multi Zone Horizontal Tube Furnace, 1800&deg;C'],
        ['multi-zone-tube-furnaces-tmv-18', 'assets/images/products/multi-zone-tube-furnaces-tmv-12.webp', 'TMV18(Z3)', 'Multi Zone Vertical Tube Furnace, 1800&deg;C'],
    ],
];

require __DIR__ . '/includes/templates/product.php';
