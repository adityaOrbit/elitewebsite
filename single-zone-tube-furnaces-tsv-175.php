<?php
$page = [
    'title'               => 'TSV175 Vertical Tube Furnace | Single Zone Vertical Furnace',
    'description'         => 'TSV175 vertical tube furnace with 1750°C max temp, high-grade insulation, PID control, B-type thermocouple, remote console, and gas-tight work tube options.',
    'keywords'            => 'Single Zone Tube Funace, TSV175, Elite Thermal, Vertical Tube furnace, Resistance type tube furnace, Resistance furnaces, Tubular furnace for heat treatment process, Heat treatment furnace, High temperature Vertical tube furnace, Multi position furnace, High temperature furnaces',
    'image'               => 'https://elitefurnaces.com/assets/images/products/single-zone-tube-furnaces-tsv-175.webp',
    'og_title'            => 'Single Zone Tube Funaces TSV175 | Elite Furnaces',
    'og_description'      => 'The TSV175 high temperature tube furnaces comes with high-quality heating elements, numerous heated lengths, diameters, high-grade insulation design, excellent uniformity and rapid heating rates.',
    'twitter_title'       => 'Single Zone Tube Funaces TSV175 | Elite Furnaces',
    'twitter_description' => 'The TSV175 high temperature tube furnaces comes with high-quality heating elements, numerous heated lengths, diameters, high-grade insulation design, excellent uniformity and rapid heating rates.',
];
ob_start(); ?>
<script type="application/ld+json">{
    "@context": "https://schema.org",
    "@type": "Product",
    "name": "Single Zone Tube Furnace TSV-175",
    "description": "Vertical single zone tube furnace TSV-175 engineered for high-temperature laboratory processing.",
    "image": [
        "https://elitefurnaces.com/assets/images/products/single-zone-tube-furnaces-tsv-175.webp"
    ],
    "url": "https://elitefurnaces.com/single-zone-tube-furnaces-tsv-175",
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
            "name": "Single Zone Tube Furnace TSV-175",
            "item": "https://elitefurnaces.com/single-zone-tube-furnaces-tsv-175"
        }
    ]
}</script>
<!-- Product Schema End -->
<?php
$page['head'] = ob_get_clean();

require_once __DIR__ . '/includes/templates/parts.php';

$product = [
    'code'     => 'TSV175',
    'h1'       => 'TSV175 Single Zone Vertical Tube Furnace, 1750&deg;C',
    'intro'    => '<p>The TSV175 furnace is a floor mounted tube furnace ideal for most general laboratory thermal processing applications.</p>',
    'image'    => 'assets/images/products/single-zone-tube-furnaces-tsv-17.webp',
    'crumbs'   => [
        './'                                  => 'Home',
        'tube-furnaces'                       => 'Tube Furnaces',
        'precision-single-zone-tube-furnaces' => 'Single Zone',
    ],
    'facts'    => [
        'Maximum temperature'    => '1750&deg;C',
        'Continuous temperature' => '1750&deg;C',
        'Tube diameter'          => '50 to 110 mm',
        'Heated length'          => '200 to 350 mm',
    ],
    'tables'   => [
        [
            'TSV175 sizes and specifications',
            ['Tube diameter<br>ID (mm)', 'Heated length<br>(mm)', 'Nominal power<br>(kW)', 'Volts', 'Phase', 'External<br>H &times; W &times; D (mm)', 'Weight<br>(kg)', 'Short work tube<br>ID &times; length (mm)', 'Long work tube<br>ID &times; length (mm)'],
            [
                ['TSV175/50/200', 'https://elitefurnaces.com/datasheets/single-zone-tube-furnaces-tsv-175-50-200.pdf', '50', '200', '8.3', '230', '1', '1525 &times; 940 &times; 1000', '100', '50 &times; 900', '50 &times; 1200'],
                ['TSV175/75/350', 'https://elitefurnaces.com/datasheets/single-zone-tube-furnaces-tsv-175-75-350.pdf', '75', '350', '12.0', '400', '3', '1600 &times; 940 &times; 1000', '120', '75 &times; 1000', '75 &times; 1350'],
                ['TSV175/110/350', 'https://elitefurnaces.com/datasheets/single-zone-tube-furnaces-tsv-175-110-350.pdf', '110', '350', '12.0', '400', '3', '1600 &times; 940 &times; 1000', '145', '110 &times; 1000', '110 &times; 1500'],
            ],
        ],
    ],
    'sections' => [
        [
            'Standard features',
            '<ul><li>These furnaces are constructed using high grade insulation materials throughout for rapid response rates and maximum thermal efficiency and stability.</li> <li>This furnace design requires the use of a separate work tube of a grade suitable for the maximum temperature rating of the respective furnace model.</li> <li>A work tube is not supplied as an integral part of the furnace and therefore needs to be ordered with the furnace as it is an essential accessory.</li> <li>\'B\' type Thermocouple is used in these furnaces.</li> <li>Over temperature protection is fitted as a standard.</li> <li>High end Microprocessor PID controller is used in these models.</li> <li>These models are supplied as separate control console remote from furnace, separated by two meters of flexible inter-connecting cable.</li> <li>Phase angle fired thyristor unit operating in conjunction with a low voltage secondary isolating transformer providing the correct operating parameters for the heating elements.</li></ul>',
            'Features',
        ],
        [
            'Options',
            '<ul><li>Work tubes of various materials, lengths and diameters for use in the furnace.</li> <li>The work tubes are available for containment of atmosphere or protection against process contaminants.</li> <li>A variety of trile flange gas tight end seals for work tubes to allow processing under gas atmospheres.</li> <li>Multi segment, multi program storage controllers.</li> <li>Thermal radiation plugs.</li></ul>',
            'Options',
        ],
        ['Heating elements', '<p>TSV175 models are heated by lanthanum chromite elements suspended parallel to the work tube.</p>', ''],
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
