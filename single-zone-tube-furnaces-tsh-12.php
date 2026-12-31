<?php
$page = [
    'title'               => 'TSH12 Single Zone Tube Furnace | Lab Tube Furnace | Elite',
    'description'         => 'High-precision tube furnace with 1500°C max temp, silicon carbide heaters, PID controller & custom work tubes. Ideal for lab thermal applications. Call now!',
    'keywords'            => 'Single Zone Tube Funaces, TSH12, Elite Thermal, Horizontal Tube furnace, Resistance type tube furnace, Resistance furnaces, Tubular furnace for heat treatment process, Heat treatment furnace, High temperature furnaces, Multi position furnace',
    'image'               => 'https://elitefurnaces.com/assets/images/products/single-zone-tube-furnaces-tsh-12.webp',
    'og_title'            => 'Single Zone Tube Funaces TSH12 | Elite Furnaces',
    'og_description'      => 'The TSH12 tube furnace range come with high-quality heating elements, numerous heated lengths, diameters, innovative thermal insulation design, excellent uniformity and rapid heating rates.',
    'twitter_title'       => 'Single Zone Tube Funaces TSH12 | Elite Furnaces',
    'twitter_description' => 'The TSH12 tube furnace range come with high-quality heating elements, numerous heated lengths, diameters, innovative thermal insulation design, excellent uniformity and rapid heating rates.',
];
ob_start(); ?>
<script type="application/ld+json">{
    "@context": "https://schema.org",
    "@type": "Product",
    "name": "Single Zone Tube Furnace TSH-12",
    "description": "Single zone tube furnace TSH-12 for laboratory research, heat treatment and advanced thermal processing applications.",
    "image": [
        "https://elitefurnaces.com/assets/images/products/single-zone-tube-furnaces-tsh-12.webp"
    ],
    "url": "https://elitefurnaces.com/single-zone-tube-furnaces-tsh-12",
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
            "name": "Single Zone Tube Furnace TSH-12",
            "item": "https://elitefurnaces.com/single-zone-tube-furnaces-tsh-12"
        }
    ]
}</script>
<!-- Product Schema End -->
<?php
$page['head'] = ob_get_clean();

require_once __DIR__ . '/includes/templates/parts.php';

$product = [
    'code'     => 'TSH12',
    'h1'       => 'TSH12 Single Zone Horizontal Tube Furnace, 1200&deg;C',
    'intro'    => '<p>The TSH12 furnace is a bench mounted tube furnace ideal for most general laboratory thermal processing applications.</p>',
    'image'    => 'assets/images/products/single-zone-tube-furnaces-tsh-12.webp',
    'crumbs'   => [
        './'                                  => 'Home',
        'tube-furnaces'                       => 'Tube Furnaces',
        'precision-single-zone-tube-furnaces' => 'Single Zone',
    ],
    'facts'    => [
        'Maximum temperature'    => '1200&deg;C',
        'Continuous temperature' => '1150&deg;C',
        'Tube diameter'          => '25 to 100 mm',
        'Heated length'          => '250 to 940 mm',
    ],
    'tables'   => [
        [
            'TSH12 sizes and specifications',
            ['Tube diameter<br>ID (mm)', 'Heated length<br>(mm)', 'Max power<br>(kW)', 'Volts', 'Phase', 'External<br>H &times; W &times; D (mm)', 'Weight<br>(kg)', 'Extra short work tube<br>ID &times; length (mm)', 'Extra long work tube<br>ID &times; length (mm)'],
            [
                ['TSH12/25/250', 'https://elitefurnaces.com/datasheets/single-zone-tube-furnaces-tsh-12-25-250.pdf', '25', '250', '0.8', '230', '1', '560 &times; 335 &times; 315', '11', '16 &times; 350', '16 &times; 500'],
                ['TSH12/25/500', 'https://elitefurnaces.com/datasheets/single-zone-tube-furnaces-tsh-12-25-500.pdf', '25', '500', '1.2', '230', '1', '560 &times; 585 &times; 315', '16', '16 &times; 600', '16 &times; 750'],
                ['TSH12/38/250', 'https://elitefurnaces.com/datasheets/single-zone-tube-furnaces-tsh-12-38-250.pdf', '38', '250', '1.0', '230', '1', '560 &times; 335 &times; 315', '12', '25 &times; 350', '25 &times; 500'],
                ['TSH12/38/500', 'https://elitefurnaces.com/datasheets/single-zone-tube-furnaces-tsh-12-38-500.pdf', '38', '500', '1.7', '230', '1', '560 &times; 585 &times; 315', '16', '25 &times; 600', '25 &times; 750'],
                ['TSH12/50/300', 'https://elitefurnaces.com/datasheets/single-zone-tube-furnaces-tsh-12-50-300.pdf', '50', '300', '1.7', '230', '1', '560 &times; 385 &times; 315', '14', '38 &times; 400', '38 &times; 600'],
                ['TSH12/50/610', 'https://elitefurnaces.com/datasheets/single-zone-tube-furnaces-tsh-12-50-610.pdf', '50', '610', '2.0', '230', '1', '620 &times; 700 &times; 330', '21', '38 &times; 700', '38 &times; 900'],
                ['TSH12/75/610', 'https://elitefurnaces.com/datasheets/single-zone-tube-furnaces-tsh-12-75-610.pdf', '75', '610', '2.8', '230', '1', '620 &times; 700 &times; 330', '26', '60 &times; 900', '60 &times; 1050'],
                ['TSH12/75/750', 'https://elitefurnaces.com/datasheets/single-zone-tube-furnaces-tsh-12-75-750.pdf', '75', '750', '3.0', '230', '1', '620 &times; 840 &times; 330', '30', '60 &times; 900', '60 &times; 1050'],
                ['TSH12/100/940', 'https://elitefurnaces.com/datasheets/single-zone-tube-furnaces-tsh-12-100-940.pdf', '100', '940', '4.3', '230', '1', '650 &times; 1025 &times; 370', '45', '75 &times; 1050', '75 &times; 1500'],
            ],
        ],
    ],
    'note'     => '<p><strong>Note:</strong> The TSH12 comes with an integral work tube. The additional worktubes are for use with in the integral work tube.</p>',
    'marks'       => [0 => [7.5, 28], 1 => [55, 22], 5 => [39, 75], 7 => [53.5, 70.5]],
    'sections' => [
        [
            'Standard features',
            '<ul><li>The furnace design incorporates an integral elemental tube.</li> <li>Protective outer mesh covers for improved operator safety.</li> <li>Low thermal mass insulation is used throughout for rapid response rates and maximum efficiency and stability.</li> <li>For aggressive processes, a separate work tube is recommended to minimise the risk of contaminating the elemental work tube.</li> <li>A rugged metal sheathed control thermocouple is protected from accidental damage and allows full use of work tube bore.</li> <li>Horizontal models are supplied as standard with controls in the base.</li> <li>\'N\' Type thermocouple is used in these furnaces.</li> <li>High end Microprocessor PID controller.</li></ul>',
            'Features',
        ],
        [
            'Options',
            '<ul><li>Work tubes of various materials, lengths and diameters for use in the furnace</li> <li>The work tubes are available for containment of atmosphere or protection against process contaminants.</li> <li>A variety of triple flange gas tight end seals for work tubes to allow processing under vacuum or gas atmospheres.</li> <li>Multi segment, multi program storage controllers.</li> <li>Over temperature protection controllers.</li> <li>Thermal Radiation Plugs/Screens/Shields.</li></ul>',
            'Options',
        ],
        ['Heating elements', '<p>Special arrangement via resistance wire wound onto a ceramic worktube which is an integral part of the furnace gives optimum temperature uniformity throughout the furnace.</p>', ''],
        ['Custom designs', '<p>For all Chamber furnaces, Elite Thermal manufactures <a href="precision-custom-tube-furnaces">custom-built furnaces</a>. Please contact us with your requirement.</p>', ''],
    ],
    'send'     => ['Model or heated length', 'Maximum temperature', 'Work tube material', 'Atmosphere'],
    'related'  => [
        ['single-zone-tube-furnaces-tsh-14', 'assets/images/products/single-zone-tube-furnaces-tsh-14.webp', 'TSH14', 'Single Zone Horizontal Tube Furnace, 1400&deg;C'],
        ['single-zone-tube-furnaces-tsh-15', 'assets/images/products/single-zone-tube-furnaces-tsh-15.webp', 'TSH15', 'Single Zone Horizontal Tube Furnace, 1500&deg;C'],
        ['single-zone-tube-furnaces-tsh-16', 'assets/images/products/single-zone-tube-furnaces-tsh-16.webp', 'TSH16', 'Single Zone Horizontal Tube Furnace, 1600&deg;C'],
        ['single-zone-tube-furnaces-tsh-17', 'assets/images/products/single-zone-tube-furnaces-tsh-17.webp', 'TSH17', 'Single Zone Horizontal Tube Furnace, 1700&deg;C'],
        ['single-zone-tube-furnaces-tsh-18', 'assets/images/products/single-zone-tube-furnaces-tsh-18.webp', 'TSH18', 'Single Zone Horizontal Tube Furnace, 1800&deg;C'],
        ['single-zone-tube-furnaces-tsh-185', 'assets/images/products/single-zone-tube-furnaces-tsh-185.webp', 'TSH185', 'Single Zone Horizontal Tube Furnace, 1850&deg;C'],
    ],
];

require __DIR__ . '/includes/templates/product.php';
