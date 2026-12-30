<?php
$page = [
    'title'               => 'Single Zone Horizontal Tube Furnace | TSH17 | Elite Thermal',
    'description'         => 'TSH17 Single Zone Horizontal Tube Furnace offers precise heating to 1700°C with PID control, custom work tubes, and great thermal efficiency. Contact us today!',
    'keywords'            => 'Single Zone Tube Funace, TSH17, Elite Thermal , Horizontal Tube furnace, Resistance type tube furnace, Resistance furnaces, Tubular furnace for heat treatment process, Heat treatment furnace, High temperature horizontal tube furnace, Multi position furnace, High temperature furnaces',
    'image'               => 'https://elitefurnaces.com/assets/images/products/single-zone-tube-furnaces-tsh-17.webp',
    'og_title'            => 'Single Zone Tube Funaces TSH17 | Elite Furnaces',
    'og_description'      => 'The TSH17 high temperature tube furnaces comes with high-quality heating elements, numerous heated lengths, diameters, high-grade insulation design, excellent uniformity and rapid heating rates.',
    'twitter_title'       => 'Single Zone Tube Funaces TSH17 | Elite Furnaces',
    'twitter_description' => 'The TSH17 high temperature tube furnaces comes with high-quality heating elements, numerous heated lengths, diameters, high-grade insulation design, excellent uniformity and rapid heating rates.',
];
ob_start(); ?>
<script type="application/ld+json">{
    "@context": "https://schema.org",
    "@type": "Product",
    "name": "Single Zone Tube Furnace TSH-17",
    "description": "Single zone tube furnace TSH-17 providing accurate temperature control and process consistency.",
    "image": [
        "https://elitefurnaces.com/assets/images/products/single-zone-tube-furnaces-tsh-17.webp"
    ],
    "url": "https://elitefurnaces.com/single-zone-tube-furnaces-tsh-17",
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
            "name": "Single Zone Tube Furnace TSH-17",
            "item": "https://elitefurnaces.com/single-zone-tube-furnaces-tsh-17"
        }
    ]
}</script>
<!-- Product Schema End -->
<?php
$page['head'] = ob_get_clean();

require_once __DIR__ . '/includes/templates/parts.php';

$product = [
    'code'     => 'TSH17',
    'h1'       => 'TSH17 Single Zone Horizontal Tube Furnace, 1700&deg;C',
    'intro'    => '<p>The TSH17 furnace is a floor mounted tube furnace ideal for most general laboratory thermal processing applications.</p>',
    'image'    => 'assets/images/products/single-zone-tube-furnaces-tsh-17.webp',
    'crumbs'   => [
        './'                                  => 'Home',
        'tube-furnaces'                       => 'Tube Furnaces',
        'precision-single-zone-tube-furnaces' => 'Single Zone',
    ],
    'facts'    => [
        'Maximum temperature'    => '1700&deg;C',
        'Continuous temperature' => '1650&deg;C',
        'Tube diameter'          => '75 mm',
        'Heated length'          => '300 to 600 mm',
    ],
    'tables'   => [
        [
            'TSH17 sizes and specifications',
            ['Tube diameter<br>ID (mm)', 'Heated length<br>(mm)', 'Nominal power<br>(kW)', 'Volts', 'Phase', 'External<br>H &times; W &times; D (mm)', 'Weight<br>(kg)', 'Extra short work tube<br>ID &times; length (mm)', 'Extra long work tube<br>ID &times; length (mm)'],
            [
                ['TSH17/75/300', 'https://elitefurnaces.com/datasheets/single-zone-tube-furnaces-tsh-17-75-300.pdf', '75', '300', '6.0', '230', '1', '1500 &times; 625 &times; 650', '220', '75 &times; 700', '75 &times; 1000'],
                ['TSH17/75/450', 'https://elitefurnaces.com/datasheets/single-zone-tube-furnaces-tsh-17-75-450.pdf', '75', '450', '9.0', '230', '1', '1500 &times; 775 &times; 650', '265', '75 &times; 900', '75 &times; 1200'],
                ['TSH17/75/600', 'https://elitefurnaces.com/datasheets/single-zone-tube-furnaces-tsh-17-75-600.pdf', '75', '600', '12.0', '400', '3+N', '1500 &times; 925 &times; 650', '&ndash;', '75 &times; 1100', '75 &times; 1350'],
            ],
        ],
    ],
    'note'     => '<p><strong>Order a work tube with this furnace.</strong> The work tube is not supplied as an integral part of the furnace and therefore needs to be purchased with the order as it is an essential accessory. See <a href="tube-furnaces-options-and-accessories">tube furnace accessories</a>.</p>',
    'sections' => [
        [
            'Standard features',
            '<ul><li>These furnaces are constructed using high grade insulation materials throughout for rapid response rates and maximum thermal efficiency and stability.</li> <li>This furnace design requires the use of a separate work tube of a grade suitable for the maximum temperature rating of the respective furnace model.</li> <li>A work tube is not supplied as an integral part of the furnace and therefore needs to be ordered with the furnace as it is an essential accessory.</li> <li>Horizontal models are supplied as standard with controls in the base.</li> <li>\'B\' type Thermocouple is used in these furnaces.</li> <li>Over temperature protection is fitted as a standard.</li> <li>High end Microprocessor PID controller is used in these models.</li> <li>Phase angle fired thyristor unit operating in conjunction with a low voltage secondary isolating transformer providing the correct operating parameters for the heating elements.</li></ul>',
            'Features',
        ],
        [
            'Options',
            '<ul><li>Work tubes of various materials, lengths and diameters for use in the furnace.</li> <li>The work tubes are available for containment of atmosphere or protection against process contaminants.</li> <li>A variety of trile flange gas tight end seals for work tubes to allow processing under gas atmospheres.</li> <li>Multi segment, multi program storage controllers.</li> <li>Thermal Radiation Plugs/Screens/Shields.</li></ul>',
            'Options',
        ],
        ['Heating elements', '<p>High quality heating elements made of Molybdenum Disilicide single loop arranged along the chamber front and rear walls</p>', ''],
        ['Custom designs', '<p>For all Tube furnaces, Elite Thermal manufactures <a href="precision-custom-tube-furnaces">custom-built furnaces</a>. Please write to us with your requirement.</p>', ''],
    ],
    'send'     => ['Model or heated length', 'Maximum temperature', 'Work tube material', 'Atmosphere'],
    'related'  => [
        ['single-zone-tube-furnaces-tsh-12', 'assets/images/products/single-zone-tube-furnaces-tsh-12.webp', 'TSH12', 'Single Zone Horizontal Tube Furnace, 1200&deg;C'],
        ['single-zone-tube-furnaces-tsh-14', 'assets/images/products/single-zone-tube-furnaces-tsh-14.webp', 'TSH14', 'Single Zone Horizontal Tube Furnace, 1400&deg;C'],
        ['single-zone-tube-furnaces-tsh-15', 'assets/images/products/single-zone-tube-furnaces-tsh-15.webp', 'TSH15', 'Single Zone Horizontal Tube Furnace, 1500&deg;C'],
        ['single-zone-tube-furnaces-tsh-16', 'assets/images/products/single-zone-tube-furnaces-tsh-16.webp', 'TSH16', 'Single Zone Horizontal Tube Furnace, 1600&deg;C'],
        ['single-zone-tube-furnaces-tsh-18', 'assets/images/products/single-zone-tube-furnaces-tsh-18.webp', 'TSH18', 'Single Zone Horizontal Tube Furnace, 1800&deg;C'],
        ['single-zone-tube-furnaces-tsh-185', 'assets/images/products/single-zone-tube-furnaces-tsh-185.webp', 'TSH185', 'Single Zone Horizontal Tube Furnace, 1850&deg;C'],
    ],
];

require __DIR__ . '/includes/templates/product.php';
