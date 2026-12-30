<?php
$page = [
    'title'       => 'Vacuum Tube Furnace - TSHVC15 | Elite Furnaces',
    'description' => 'The TSHVC15 is a Horizontal tube furnace with integral vacuum equipment for low vacuum use with an ultimate vacuum level 10 ¯5 mbar nominal.',
    'keywords'    => 'Vacuum tube furnace, Rotary reactor tube furnace, Rotary tube furnace, vacuum furnace engineering, vacuum furnace, vacuum pump for vacuum chamber, Turbo Molecular Pump, Vacuum Heat-Treatment Furnaces, quartz reactor furnace, TSHVC15.',
    'image'       => 'https://elitefurnaces.com/assets/images/products/vacuum-tube-furnaces-tshvc-15.webp',
];
ob_start(); ?>
<script type="application/ld+json">{
    "@context": "https://schema.org",
    "@type": "Product",
    "name": "Vacuum Tube Furnace TSHVC-15",
    "description": "Vacuum tube furnace TSHVC-15 designed for high-temperature applications requiring vacuum and inert gas environments.",
    "image": [
        "https://elitefurnaces.com/assets/images/products/vacuum-tube-furnaces-tshvc-15.webp"
    ],
    "url": "https://elitefurnaces.com/vacuum-tube-furnaces-tshvc-15",
    "category": "Vacuum Tube Furnaces",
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
            "name": "Vacuum Tube Furnaces",
            "item": "https://elitefurnaces.com/advanced-vacuum-tube-furnaces"
        },
        {
            "@type": "ListItem",
            "position": 3,
            "name": "Vacuum Tube Furnace TSHVC-15",
            "item": "https://elitefurnaces.com/vacuum-tube-furnaces-tshvc-15"
        }
    ]
}</script>
<!-- Product Schema End -->
<?php
$page['head'] = ob_get_clean();

require_once __DIR__ . '/includes/templates/parts.php';

$product = [
    'code'     => 'TSHvc15',
    'h1'       => 'TSHvc15 Vacuum Tube Furnace, 1500&deg;C',
    'intro'    => '<p>The TSHvc15 is a horizontal tube furnace equipped with integral vacuum equipment. The Low Vacuum model achieves an ultimate vacuum of better than 5x10&#8315;&sup2; mbar, while the High Vacuum model features a turbomolecular pump, reaching a vacuum level of 5x10&#8315;&#8309; mbar or better, with a clean, empty work tube.</p>
<p>Vertical versions are available which have a separate console.</p>',
    'image'    => 'assets/images/products/vacuum-tube-furnaces-tshvc-15.webp',
    'crumbs'   => [
        './'                            => 'Home',
        'tube-furnaces'                 => 'Tube Furnaces',
        'advanced-vacuum-tube-furnaces' => 'Vacuum',
    ],
    'facts'    => [
        'Maximum temperature'    => '1500&deg;C',
        'Continuous temperature' => '1450&deg;C',
        'Tube diameter'          => '50 to 75 mm',
        'Heated length'          => '450 to 600 mm',
    ],
    'tables'   => [
        [
            'TSHvc15 sizes and specifications',
            ['Tube diameter<br>ID (mm)', 'Heated length<br>(mm)', 'Nominal power<br>(kW)', 'Volts', 'Phase', 'External<br>H &times; W &times; D (mm)', 'Weight<br>(kg)', 'Ceramic radiation<br>screens', 'Metallic radiation<br>screens'],
            [
                ['TSHvc15/50/450-HV', '', '50', '450', '5.8', '230', '1', '1500 &times; 1700 &times; 700', '195', '&#10003;', '&#10003;'],
                ['TSHvc15/50/450-LV', '', '50', '450', '5.8', '230', '1', '1500 &times; 1700 &times; 700', '195', '&#10003;', '&#10003;'],
                ['TSHvc15/75/450-HV', '', '75', '450', '5.8', '230', '1', '1500 &times; 1700 &times; 700', '195', '&#10003;', '&#10003;'],
                ['TSHvc15/75/450-LV', '', '75', '450', '5.8', '230', '1', '1500 &times; 1700 &times; 700', '195', '&#10003;', '&#10003;'],
                ['TSHvc15/75/600-HV', '', '75', '600', '5.8', '230', '1', '1500 &times; 1850 &times; 700', '195', '&#10003;', '&#10003;'],
                ['TSHvc15/75/600-LV', '', '75', '600', '5.8', '230', '1', '1500 &times; 1850 &times; 700', '195', '&#10003;', '&#10003;'],
            ],
        ],
    ],
    'note'     => '<ul><li><strong>Order a work tube with this furnace.</strong> The work tube is not supplied as an integral part of the furnace and therefore needs to be purchased with the order as it is an essential accessory. See <a href="tube-furnaces-options-and-accessories">tube furnace accessories</a>.</li><li>Vacuum Tube furnaces are available with Multi-zone configuration and will be offered upon request.</li></ul>',
    'sections' => [
        [
            'Standard features',
            '<ul><li>Heating is via silicon carbide elements.</li> <li>Temperature Sensor: \'R\' typ Thermocouple.</li> <li>Energy efficient, high quality, low thermal mass insulation.</li> <li>Over Temperature protection controller.</li> <li>High end Microprocessor PID controller.</li> <li>Ceramic work tube.</li> <li>Vacuum ready end flange gas tight seals.</li> <li>Thermal radiation plugs.</li> <li>Rotary pump-two stage sliding vane type for ultimate vacuum level up to 5x10<sup>-</sup><sup>2</sup> mbar with clean empty work tube.</li> <li>Turbo molecular pump-ultimate vacuum level up to 5x10<sup>-</sup><sup>5</sup> mbar.</li> <li>Pirani gauge-wide range full vacuum monitoring.</li> <li>Flowmeter for control of gas throughput. Vacuum tight valve.</li> <li>Gas in/outlet valve.</li></ul>',
            'Features',
        ],
        [
            'Optional features',
            '<ul><li>Multi segment, multi program storage controller.</li> <li>Semi-automatic or fully automatic vacuum/heating cycles.</li></ul>',
            'Options',
        ],
        ['Heating elements', '<p>Top grade silicon carbide rods mounted parallel with and equispaced around the furnace tube.</p>', ''],
        [
            'Photos',
            et_gallery([
            ['assets/images/products/vacuum-tube-furnaces-tshvc-15.webp', 'TSHvc15'],
            ['assets/images/products/vacuum-tube-furnaces-tshvc-15-75-600.webp', 'TSHvc15/75/600'],
        ]),
            '',
        ],
        ['Custom designs', '<p>For all Tube furnaces, Elite Thermal manufactures <a href="precision-custom-tube-furnaces">custom-built furnaces</a>. Please write to us with your requirement.</p>', ''],
    ],
    'send'     => ['Model or heated length', 'Maximum temperature', 'Work tube material', 'Atmosphere'],
    'related'  => [
        ['vacuum-tube-furnaces-tshvc-12', 'assets/images/products/vacuum-tube-furnaces-tshvc-12.webp', 'TSHvc12', 'Vacuum Tube Furnace, 1200&deg;C'],
    ],
];

require __DIR__ . '/includes/templates/product.php';
