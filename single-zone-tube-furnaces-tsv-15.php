<?php
$page = [
    'title'               => 'TSV15 Lab Furnace | High Temp Lab Furnace | Elite Furnaces',
    'description'         => 'TSV15 vertical tube furnace offers 1500°C max with precise PID control and remote console. Contact us today to learn more and get your own custom solution.',
    'keywords'            => 'Single Zone Tube Funaces, TSV15, Elite Thermal ,Vertical Tube furnace, Resistance type tube furnace, Resistance furnaces, Tubular furnace for heat treatment process, Heat treatment furnace, High temperature Vertical tube furnace, Multi position furnace, High temperature furnaces',
    'image'               => 'https://elitefurnaces.com/assets/images/products/single-zone-tube-furnaces-tsv-15.webp',
    'og_title'            => 'Single Zone Tube Funaces TSV15 | Elite Furnaces',
    'og_description'      => 'The TSV15 tube furnace range comes with high-quality heating elements, numerous heated lengths, diameters, innovative thermal insulation design, excellent uniformity and rapid heating rates.',
    'twitter_title'       => 'Single Zone Tube Funaces TSV15 | Elite Furnaces',
    'twitter_description' => 'The TSV15 tube furnace range comes with high-quality heating elements, numerous heated lengths, diameters, innovative thermal insulation design, excellent uniformity and rapid heating rates.',
];
ob_start(); ?>
<script type="application/ld+json">{
    "@context": "https://schema.org",
    "@type": "Product",
    "name": "Single Zone Tube Furnace TSV-15",
    "description": "Vertical single zone tube furnace TSV-15 developed for research, development and industrial processing.",
    "image": [
        "https://elitefurnaces.com/assets/images/products/single-zone-tube-furnaces-tsv-15.webp"
    ],
    "url": "https://elitefurnaces.com/single-zone-tube-furnaces-tsv-15",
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
            "name": "Single Zone Tube Furnace TSV-15",
            "item": "https://elitefurnaces.com/single-zone-tube-furnaces-tsv-15"
        }
    ]
}</script>
<!-- Product Schema End -->
<?php
$page['head'] = ob_get_clean();

require_once __DIR__ . '/includes/templates/parts.php';

$product = [
    'code'     => 'TSV15',
    'h1'       => 'TSV15 Single Zone Vertical Tube Furnace, 1500&deg;C',
    'intro'    => '<p>The TSV15 furnace is a vertical-mounted tube furnace with a separate control console, ideal for most general laboratory thermal processing applications.</p>',
    'image'    => 'assets/images/products/single-zone-tube-furnaces-tsv-15.webp',
    'crumbs'   => [
        './'                                  => 'Home',
        'tube-furnaces'                       => 'Tube Furnaces',
        'precision-single-zone-tube-furnaces' => 'Single Zone',
    ],
    'facts'    => [
        'Maximum temperature'    => '1500&deg;C',
        'Continuous temperature' => '1450&deg;C',
        'Tube diameter'          => '25 to 75 mm',
        'Heated length'          => '180 to 610 mm',
    ],
    'tables'   => [
        [
            'TSV15 sizes and specifications',
            ['Tube diameter<br>ID (mm)', 'Heated length<br>(mm)', 'Nominal power<br>(kW)', 'Volts', 'Phase', 'External<br>H &times; W &times; D (mm)', 'Weight<br>(kg)', 'Short work tube<br>ID &times; length (mm)', 'Long work tube<br>ID &times; length (mm)'],
            [
                ['TSV15/25/180', 'https://elitefurnaces.com/datasheets/single-zone-tube-furnaces-tsv-15-25-180.pdf', '25', '180', '1.5', '230', '1', '610 &times; 585 &times; 415', '22', '25 &times; 600', '25 &times; 750'],
                ['TSV15/50/180', 'https://elitefurnaces.com/datasheets/single-zone-tube-furnaces-tsv-15-50-180.pdf', '50', '180', '1.5', '230', '1', '610 &times; 585 &times; 415', '22', '50 &times; 600', '50 &times; 800'],
                ['TSV15/25/450', 'https://elitefurnaces.com/datasheets/single-zone-tube-furnaces-tsv-15-25-450.pdf', '25', '450', '4.5', '230', '1', '715 &times; 1000 &times; 460', '70', '25 &times; 1050', '25 &times; 1200'],
                ['TSV15/50/450', 'https://elitefurnaces.com/datasheets/single-zone-tube-furnaces-tsv-15-50-450.pdf', '50', '450', '4.5', '230', '1', '715 &times; 1000 &times; 460', '70', '50 &times; 1050', '50 &times; 1200'],
                ['TSV15/75/450', 'https://elitefurnaces.com/datasheets/single-zone-tube-furnaces-tsv-15-75-450.pdf', '75', '450', '4.5', '230', '1', '715 &times; 1000 &times; 460', '70', '75 &times; 1050', '75 &times; 1200'],
                ['TSV15/25/610', 'https://elitefurnaces.com/datasheets/single-zone-tube-furnaces-tsv-15-25-610.pdf', '25', '610', '6.0', '230', '1', '715 &times; 1150 &times; 460', '75', '25 &times; 1200', '25 &times; 1350'],
                ['TSV15/50/610', 'https://elitefurnaces.com/datasheets/single-zone-tube-furnaces-tsv-15-50-610.pdf', '50', '610', '6.0', '230', '1', '715 &times; 1150 &times; 460', '75', '50 &times; 1200', '50 &times; 1350'],
                ['TSV15/75/610', 'https://elitefurnaces.com/datasheets/single-zone-tube-furnaces-tsv-15-75-610.pdf', '75', '610', '7.0', '230', '1', '715 &times; 1150 &times; 460', '75', '75 &times; 1200', '75 &times; 1350'],
            ],
        ],
    ],
    'note'     => '<p><strong>Order a work tube with this furnace.</strong> The work tube is not supplied as an integral part of the furnace and therefore needs to be purchased with the order as it is an essential accessory. See <a href="tube-furnaces-options-and-accessories">tube furnace accessories</a>.</p>',
    'sections' => [
        [
            'Standard features',
            '<ul><li>Low thermal mass insulation is used throughout for rapid response rates and maximum efficiency and stability.</li> <li>This furnace design requires the use of a separate work tube of a grade suitable for the maximum temperature rating of the respective furnace model.</li> <li>A work tube is not supplied as an integral part of the furnace and therefore needs to be purchased with the order as it is an essential accessory.</li> <li>\'R\' type Thermocouple is used in these furnaces.</li> <li>These models are supplied as separate control console remote from furnace, separated by two meters of flexible inter-connecting cable.</li> <li>High end Microprocessor PID controller</li></ul>',
            'Features',
        ],
        [
            'Options',
            '<ul><li>Work tubes of various materials, lengths and diameters for use in the furnace</li> <li>The work tubes are available for containment of atmosphere or protection against process contaminants.</li> <li>A variety of triple flange gas tight end seals for work tubes to allow processing under vacuum or gas atmospheres.</li> <li>Multi segment, multi program storage controllers.</li> <li>Over temperature protection controllers.</li> <li>Thermal Radiation Plugs/Screens/Shields.</li></ul>',
            'Options',
        ],
        ['Heating elements', '<p>High grade silicon carbide rods mounted parallel to the worktube provide an excellent temperature uniformity.</p>', ''],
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
