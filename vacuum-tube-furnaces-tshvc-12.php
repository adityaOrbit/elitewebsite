<?php
$page = [
    'title'          => 'Tube furnace|Vacuum tube furnace|Elite Thermal Systems',
    'description'    => 'The TSHVC12 is a Horizontal tube furnace with an integral vacuum equipment for low vacuum use.',
    'keywords'       => 'Vacuum tube furnace, Rotary reactor tube furnace, Rotary tube furnace, vacuum furnace engineering, vacuum furnace, vacuum pump for vacuum chamber, Turbo Molecular Pump, Vacuum Heat-Treatment Furnaces, quartz reactor furnace, TSHVC12',
    'image'          => 'https://elitefurnaces.com/assets/images/products/vacuum-tube-furnaces-tshvc-12.webp',
    'og_title'       => 'Vacuum Tube Furnace - TSHVC12 | Elite Furnaces',
    'og_description' => 'The TSHvc12 Vacuum Tube Furnace provides precise heating up to 1200°C with high and low vacuum capabilities, advanced PID control, and a safety-focused design.The TSHVC12 is a Horizontal tube furnace with an integral vacuum equipment for low vacuum use.',
    'twitter_title'  => 'Vacuum Tube Furnace - TSHVC12 | Elite Furnaces',
];
ob_start(); ?>
<script type="application/ld+json">{
    "@context": "https://schema.org",
    "@type": "Product",
    "name": "Vacuum Tube Furnace TSHVC-12",
    "description": "Vacuum tube furnace TSHVC-12 engineered for controlled atmosphere processing, sintering and advanced material research.",
    "image": [
        "https://elitefurnaces.com/assets/images/products/vacuum-tube-furnaces-tshvc-12.webp"
    ],
    "url": "https://elitefurnaces.com/vacuum-tube-furnaces-tshvc-12",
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
            "name": "Vacuum Tube Furnace TSHVC-12",
            "item": "https://elitefurnaces.com/vacuum-tube-furnaces-tshvc-12"
        }
    ]
}</script>
<!-- Product Schema End -->
<?php
$page['head'] = ob_get_clean();

require_once __DIR__ . '/includes/templates/parts.php';

$product = [
    'code'     => 'TSHvc12',
    'h1'       => 'TSHvc12 Vacuum Tube Furnace, 1200&deg;C',
    'intro'    => '<p>The TSHvc12 is a horizontal tube furnace equipped with integral vacuum equipment. The Low Vacuum model achieves an ultimate vacuum level up to 5x10<sup>-</sup><sup>2</sup> mbar, while the High Vacuum model features a turbomolecular pump, reaching a vacuum level up to 5x10<sup>-</sup><sup>5</sup> mbar or better, with a clean, empty work tube.</p>
<p>Vertical versions are available which have a separate console.</p>',
    'image'    => 'assets/images/products/vacuum-tube-furnaces-tshvc-12.webp',
    'crumbs'   => [
        './'                            => 'Home',
        'tube-furnaces'                 => 'Tube Furnaces',
        'advanced-vacuum-tube-furnaces' => 'Vacuum',
    ],
    'facts'    => [
        'Maximum temperature'    => '1200&deg;C',
        'Continuous temperature' => '1150&deg;C',
        'Tube diameter'          => '50 to 75 mm',
        'Heated length'          => '600 mm',
    ],
    'tables'   => [
        [
            'TSHvc12 sizes and specifications',
            ['Tube diameter<br>ID (mm)', 'Heated length<br>(mm)', 'Nominal power<br>(kW)', 'Volts', 'Phase', 'External<br>H &times; W &times; D (mm)', 'Weight<br>(kg)', 'Ceramic radiation<br>screens', 'Metallic radiation<br>screens'],
            [
                ['TSHvc12/50/600-HV', '', '50', '600', '4.0', '230', '1', '1450 &times; 1850 &times; 700', '195', '&#10003;', '&#10003;'],
                ['TSHvc12/50/600-LV', '', '50', '600', '4.0', '230', '1', '1450 &times; 1850 &times; 700', '195', '&#10003;', '&#10003;'],
                ['TSHvc12/75/600-HV', '', '75', '600', '4.0', '230', '1', '1450 &times; 1850 &times; 700', '195', '&#10003;', '&#10003;'],
                ['TSHvc12/75/600-LV', '', '75', '600', '4.0', '230', '1', '1450 &times; 1850 &times; 700', '195', '&#10003;', '&#10003;'],
            ],
        ],
    ],
    'note'     => '<ul><li>The TSHvc12 comes with an integral work tube. The additional worktubes are for use with in the integral work tube.</li><li>Vacuum Tube furnaces are available with Multi-zone configuration and will be offered upon request.</li></ul>',
    'sections' => [
        [
            'Standard features',
            '<ul><li>The furnace design incorporates an integral elemental tube.</li> <li>Protective outer mesh covers for improved operator safety.</li> <li>High grade resistance wire wound heating elements.</li> <li>Energy efficient, high quality, low thermal mass insulation.</li> <li>Temperature Sensor: \'N\' Type thermocouple.</li> <li>High end Microprocessor PID controller.</li> <li>Over temperature protection controller included.</li> <li>Ceramic work tube.</li> <li>Vacuum ready end flange gas tight seals.</li> <li>Thermal radiation plugs.</li> <li>Rotary pump-two stage sliding vane type for ultimate vacuum level up to 5x10<sup>-</sup><sup>2</sup> with clean empty work tube.</li> <li>Turbo molecular pump-ultimate vacuum level up to 5x10<sup>-</sup><sup>5</sup> mbar.</li> <li>Pirani gauge-wide range full vacuum monitoring.</li> <li>Flowmeter for control of gas throughput. Vacuum tight valve.</li> <li>Gas in/outlet valve.</li></ul>',
            'Features',
        ],
        [
            'Options',
            '<ul><li>Multi segment, multi program storage controller.</li> <li>Semi-automatic or fully automatic vacuum/heating cycles.</li></ul>',
            'Options',
        ],
        ['Heating elements', '<p>Heating is via a resistance wire element wound onto the ceramic worktube which is an integral part of the furnace</p>', ''],
        ['Custom designs', '<p>For all Tube furnaces, Elite Thermal manufactures <a href="precision-custom-tube-furnaces">custom-built furnaces</a>. Please write to us with your requirement.</p>', ''],
    ],
    'send'     => ['Model or heated length', 'Maximum temperature', 'Work tube material', 'Atmosphere'],
    'related'  => [
        ['vacuum-tube-furnaces-tshvc-15', 'assets/images/products/vacuum-tube-furnaces-tshvc-15.webp', 'TSHvc15', 'Vacuum Tube Furnace, 1500&deg;C'],
    ],
];

require __DIR__ . '/includes/templates/product.php';
