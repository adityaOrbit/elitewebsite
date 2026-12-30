<?php
$page = [
    'title'               => 'High Temp TSV18 Tube Furnace | Vertical Lab Furnace| Elite',
    'description'         => 'Advanced TSV18 tube furnace with 1800°C max temp. Designed for lab & R&D heat treatment. Multiple sizes, gas options & accessories—speak to our experts today.',
    'keywords'            => 'Single Zone Tube Funace, TSV18, Elite Thermal, Vertical Tube furnace, Resistance type tube furnace, Resistance furnaces, Tubular furnace for heat treatment process, Heat treatment furnace, High temperature Vertical tube furnace, High temperature vertical tube furnace, Multi position furnace,  High temperature furnaces',
    'image'               => 'https://elitefurnaces.com/assets/images/products/single-zone-tube-furnaces-tsv-18.webp',
    'og_title'            => 'Single Zone Tube Funaces TSV18 | Elite Furnaces',
    'og_description'      => 'The TSV18 high temperature tube furnaces comes with high-quality heating elements, numerous heated lengths, diameters, high-grade insulation design, excellent uniformity and rapid heating rates.',
    'twitter_title'       => 'Single Zone Tube Funaces TSV18 | Elite Furnaces',
    'twitter_description' => 'The TSV18 high temperature tube furnaces comes with high-quality heating elements, numerous heated lengths, diameters, high-grade insulation design, excellent uniformity and rapid heating rates.',
];
ob_start(); ?>
<script type="application/ld+json">{
    "@context": "https://schema.org",
    "@type": "Product",
    "name": "Single Zone Tube Furnace TSV-18",
    "description": "Vertical tube furnace TSV-18 designed for precision thermal applications and material analysis.",
    "image": [
        "https://elitefurnaces.com/assets/images/products/single-zone-tube-furnaces-tsv-18.webp"
    ],
    "url": "https://elitefurnaces.com/single-zone-tube-furnaces-tsv-18",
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
            "name": "Single Zone Tube Furnace TSV-18",
            "item": "https://elitefurnaces.com/single-zone-tube-furnaces-tsv-18"
        }
    ]
}</script>
<!-- Product Schema End -->
<?php
$page['head'] = ob_get_clean();

require_once __DIR__ . '/includes/templates/parts.php';

$product = [
    'code'     => 'TSV18',
    'h1'       => 'TSV18 Single Zone Vertical Tube Furnace, 1800&deg;C',
    'intro'    => '<p>The TSV18 furnace is a vertical tube furnace with a separate control panel for most common laboratory thermal processing applications.</p>',
    'image'    => 'assets/images/products/single-zone-tube-furnaces-tsv-18.webp',
    'crumbs'   => [
        './'                                  => 'Home',
        'tube-furnaces'                       => 'Tube Furnaces',
        'precision-single-zone-tube-furnaces' => 'Single Zone',
    ],
    'facts'    => [
        'Maximum temperature'    => '1800&deg;C',
        'Continuous temperature' => '1750&deg;C',
        'Tube diameter'          => '40 to 75 mm',
        'Heated length'          => '300 to 600 mm',
    ],
    'tables'   => [
        [
            'TSV18 sizes and specifications',
            ['Tube diameter<br>ID (mm)', 'Heated length<br>(mm)', 'Nominal power<br>(kW)', 'Volts', 'Phase', 'External<br>H &times; W &times; D (mm)', 'Weight<br>(kg)', 'Short work tube<br>ID &times; length (mm)', 'Long work tube<br>ID &times; length (mm)'],
            [
                ['TSV18/40/300', '', '40', '300', 'On request', '&ndash;', '&ndash;', '&ndash;', '&ndash;', '&ndash;', '&ndash;'],
                ['TSV18/75/300', 'https://elitefurnaces.com/datasheets/single-zone-tube-furnaces-tsv-18-75-300.pdf', '75', '300', '6.0', '230', '1', '1500 &times; 675 &times; 650', '220', '75 &times; 700', '75 &times; 1000'],
                ['TSV18/75/450', 'https://elitefurnaces.com/datasheets/single-zone-tube-furnaces-tsv-18-75-450.pdf', '75', '450', '9.0', '230', '1', '1550 &times; 825 &times; 650', '265', '75 &times; 900', '75 &times; 1200'],
                ['TSV18/75/600', 'https://elitefurnaces.com/datasheets/single-zone-tube-furnaces-tsv-18-75-600.pdf', '75', '600', '12.0', '400', '3', '1500 &times; 975 &times; 650', '&ndash;', '75 &times; 1100', '75 &times; 1350'],
            ],
        ],
    ],
    'note'     => '<p><strong>Order a work tube with this furnace.</strong> The work tube is not supplied as an integral part of the furnace and therefore needs to be purchased with the order as it is an essential accessory. See <a href="tube-furnaces-options-and-accessories">tube furnace accessories</a>.</p>',
    'sections' => [
        [
            'Standard features',
            '<ul><li>These furnaces are constructed using high grade insulation materials throughout for rapid response rates and maximum thermal efficiency and stability.</li> <li>This furnace design requires the use of a separate work tube of a grade suitable for the maximum temperature rating of the respective furnace model.</li> <li>A work tube is not supplied as an integral part of the furnace and therefore needs to be ordered with the furnace as it is an essential accessory.</li> <li>\'B\' type Thermocouple is used in these furnaces.</li> <li>High end Microprocessor PID controller is used in these models.</li> <li>Over temperature protection is fitted as a standard.</li> <li>These models are supplied as separate control console remote from furnace, separated by two meters of flexible inter-connecting cable.</li> <li>Phase angle fired thyristor units operating in conjunction with low voltage secondary isolating transformers provide the correct parameters for the heating elements.</li></ul>',
            'Features',
        ],
        [
            'Options',
            '<ul><li>Work tubes of various materials, lengths and diameters for use in the furnace</li> <li>The work tubes are available for containment of atmosphere or protection against process contaminants.</li> <li>A variety of triple flange gas tight end seals for work tubes to allow processing under gas atmospheres.</li> <li>Multi segment, multi program storage controllers.</li> <li>Thermal Radiation Plugs/Screens/Shields.</li></ul>',
            'Options',
        ],
        ['Heating elements', '<p>Molybdenum tungsten disilicide elements are specially arranged front and rear walls of the furnace to provide optimum thermal transfer to the worktube.</p>', ''],
        ['Custom designs', '<p>For all Tube furnaces, Elite Thermal manufactures <a href="precision-custom-tube-furnaces">custom-built furnaces</a>. Please write to us with your requirement.</p>', ''],
    ],
    'send'     => ['Model or heated length', 'Maximum temperature', 'Work tube material', 'Atmosphere'],
    'related'  => [
        ['single-zone-tube-furnaces-tsh-12', 'assets/images/products/single-zone-tube-furnaces-tsh-12.webp', 'TSH12', 'Single Zone Horizontal Tube Furnace, 1200&deg;C'],
        ['single-zone-tube-furnaces-tsh-14', 'assets/images/products/single-zone-tube-furnaces-tsh-14.webp', 'TSH14', 'Single Zone Horizontal Tube Furnace, 1400&deg;C'],
        ['single-zone-tube-furnaces-tsh-15', 'assets/images/products/single-zone-tube-furnaces-tsh-15.webp', 'TSH15', 'Single Zone Horizontal Tube Furnace, 1500&deg;C'],
        ['single-zone-tube-furnaces-tsh-16', 'assets/images/products/single-zone-tube-furnaces-tsh-16.webp', 'TSH16', 'Single Zone Horizontal Tube Furnace, 1600&deg;C'],
        ['single-zone-tube-furnaces-tsh-17', 'assets/images/products/single-zone-tube-furnaces-tsh-17.webp', 'TSH17', 'Single Zone Horizontal Tube Furnace, 1700&deg;C'],
        ['single-zone-tube-furnaces-tsh-18', 'assets/images/products/single-zone-tube-furnaces-tsh-18.webp', 'TSH18', 'Single Zone Horizontal Tube Furnace, 1800&deg;C'],
        ['single-zone-tube-furnaces-tsh-185', 'assets/images/products/single-zone-tube-furnaces-tsh-185.webp', 'TSH185', 'Single Zone Horizontal Tube Furnace, 1850&deg;C'],
    ],
];

require __DIR__ . '/includes/templates/product.php';
