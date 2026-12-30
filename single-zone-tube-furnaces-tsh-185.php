<?php
$page = [
    'title'               => 'Single Zone Tube Furnaces TSH-185 | Elite Thermal Furnaces',
    'description'         => 'The Single Zone Horizontal Tube Furnace TSH185 offers precise thermal processing up to 1850°C with rapid response and high efficiency. Contact us for details!',
    'keywords'            => 'Single Zone Tube Furnace, TSH185 Furnace, Horizontal Tube Furnace, Laboratory Tube Furnace, High Temperature Furnace, Thermal Processing Furnace, Molybdenum Tungsten Furnace, Lab Heating Furnace, Industrial Tube Furnace, Precision Tube Furnace, High Efficiency Furnace, Thermal Stability Furnace, Tube Furnace with PID Controller, Over Temperature Protection Furnace',
    'image'               => 'https://elitefurnaces.com/assets/images/products/single-zone-tube-furnaces-tsh-185.webp',
    'og_title'            => '',
    'og_description'      => '',
    'twitter_title'       => '',
    'twitter_description' => '',
];
ob_start(); ?>
<script type="application/ld+json">{
    "@context": "https://schema.org",
    "@type": "Product",
    "name": "Single Zone Tube Furnace TSH-185",
    "description": "The Single Zone Horizontal Tube Furnace TSH185 offers precise thermal processing up to 1850\u00b0C with rapid response and high efficiency. Contact us for details.",
    "image": [
        "https://elitefurnaces.com/assets/images/products/single-zone-tube-furnaces-tsh-185.webp"
    ],
    "url": "https://elitefurnaces.com/single-zone-tube-furnaces-tsh-185",
    "category": "Single Zone Tube Furnaces",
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
            "name": "Single Zone Tube Furnaces",
            "item": "https://elitefurnaces.com/precision-single-zone-tube-furnaces"
        },
        {
            "@type": "ListItem",
            "position": 3,
            "name": "Single Zone Tube Furnace TSH-185",
            "item": "https://elitefurnaces.com/single-zone-tube-furnaces-tsh-185"
        }
    ]
}</script>
<!-- Product Schema End -->
<?php
$page['head'] = ob_get_clean();

require_once __DIR__ . '/includes/templates/parts.php';

$product = [
    'code'     => 'TSH185',
    'h1'       => 'TSH185 Single Zone Horizontal Tube Furnace, 1850&deg;C',
    'intro'    => '<p>The TSH185 furnace is a floor mounted tube furnace ideal for most general laboratory thermal processing applications.</p>',
    'image'    => 'assets/images/products/single-zone-tube-furnaces-tsh-185.webp',
    'crumbs'   => [
        './'                                  => 'Home',
        'tube-furnaces'                       => 'Tube Furnaces',
        'precision-single-zone-tube-furnaces' => 'Single Zone',
    ],
    'facts'    => [
        'Maximum temperature'    => '1850&deg;C',
        'Continuous temperature' => '1800&deg;C',
        'Tube diameter'          => '40 mm',
        'Heated length'          => '300 mm',
    ],
    'tables'   => [
        [
            'TSH185 sizes and specifications',
            ['Tube diameter<br>ID (mm)', 'Heated length<br>(mm)', 'Max power<br>(kW)', 'Volts', 'Phase', 'External<br>H &times; W &times; D (mm)', 'Weight<br>(kg)', 'Extra short work tube<br>ID &times; length (mm)', 'Extra long work tube<br>ID &times; length (mm)'],
            [
                ['TSH185/40/300', 'https://elitefurnaces.com/datasheets/single-zone-tube-furnaces-tsh-185-40-300.pdf', '40', '300', '8.1', '230', '1', '1600 &times; 600 &times; 575', '226', '38 &times; 650', '38 &times; 900'],
            ],
        ],
    ],
    'sections' => [
        [
            'Standard features',
            '<ul><li>These furnaces are constructed using high grade insulation materials throughout for rapid response rates and maximum thermal efficiency and stability.</li> <li>This furnace design requires the use of a separate work tube of a grade suitable for the maximum temperature rating of the respective furnace model.</li> <li>A work tube is not supplied as an integral part of the furnace and therefore needs to be ordered with the furnace as it is an essential accessory.</li> <li>Horizontal models are supplied as standard models are supplied with controls in the base.</li> <li>Platinum 20% Rh/ Platinum 40% Rh Thermocouple is used in these furnaces.</li> <li>High end Microprocessor PID controller is used in these models.</li> <li>Over temperature protection is fitted as a standard.</li> <li>Single, Phase angle fired thyristor unit in conjunction with a low voltage secondary winding isolating transformer providing the correct operating parameters for the heating elements.</li></ul>',
            'Features',
        ],
        [
            'Optional features',
            '<ul><li>Work tubes of various materials, lengths and diameters for use in the furnace</li> <li>The work tubes are available for containment of atmosphere or protection against process contaminants.</li> <li>A variety of triple flange gas tight end seals for work tubes to allow processing under gas atmospheres.</li> <li>Multi segment, multi program storage controllers.</li> <li>Thermal Radiation Plugs/Screens/Shields.</li></ul>',
            'Options',
        ],
        ['Heating elements', '<p>Molybdenum tungsten disilicide elements are specially arranged front and rear walls of the furnace to provide optimum thermal transfer to the worktube.</p>', ''],
        ['Custom designs', '<p><li><strong>Custom Designed</strong> For all Tube furnaces, Elite Thermal manufactures <a href="precision-custom-tube-furnaces">custom-built furnaces</a>. Please write to us with your requirement.</li></p>', ''],
    ],
    'send'     => ['Model or heated length', 'Maximum temperature', 'Work tube material', 'Atmosphere'],
    'related'  => [
        ['single-zone-tube-furnaces-tsh-12', 'assets/images/products/single-zone-tube-furnaces-tsh-12.webp', 'TSH12', 'Single Zone Horizontal Tube Furnace, 1200&deg;C'],
        ['single-zone-tube-furnaces-tsh-14', 'assets/images/products/single-zone-tube-furnaces-tsh-14.webp', 'TSH14', 'Single Zone Horizontal Tube Furnace, 1400&deg;C'],
        ['single-zone-tube-furnaces-tsh-15', 'assets/images/products/single-zone-tube-furnaces-tsh-15.webp', 'TSH15', 'Single Zone Horizontal Tube Furnace, 1500&deg;C'],
        ['single-zone-tube-furnaces-tsh-16', 'assets/images/products/single-zone-tube-furnaces-tsh-16.webp', 'TSH16', 'Single Zone Horizontal Tube Furnace, 1600&deg;C'],
        ['single-zone-tube-furnaces-tsh-17', 'assets/images/products/single-zone-tube-furnaces-tsh-17.webp', 'TSH17', 'Single Zone Horizontal Tube Furnace, 1700&deg;C'],
        ['single-zone-tube-furnaces-tsh-18', 'assets/images/products/single-zone-tube-furnaces-tsh-18.webp', 'TSH18', 'Single Zone Horizontal Tube Furnace, 1800&deg;C'],
    ],
];

require __DIR__ . '/includes/templates/product.php';
