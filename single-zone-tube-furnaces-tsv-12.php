<?php
$page = [
    'title'               => 'TSV12 Vertical Tube Furnace for Labs | Elite Thermal System',
    'description'         => 'TSV12 vertical tube furnace with 1200°C max temp for lab heat treatments. Supplied with integral work tube. Multiple sizes, gas seals & options—contact us today',
    'keywords'            => 'Single Zone Tube Funaces, TSV12, Elite Thermal, Vertical Tube furnace, Resistance type tube furnace, Resistance furnaces, Tubular furnace for heat treatment process, Heat treatment furnace, High temperature furnaces, Multi position furnace',
    'image'               => 'https://elitefurnaces.com/assets/images/products/single-zone-tube-furnaces-tsv-12.webp',
    'og_title'            => 'Single Zone Tube Funaces TSV12 | Elite Furnaces',
    'og_description'      => 'The TSV12 tube furnace range come with high-quality heating elements, numerous heated lengths, diameters, innovative thermal insulation design, excellent uniformity and rapid heating rates.',
    'twitter_title'       => 'Single Zone Tube Funaces TSV12 | Elite Furnaces',
    'twitter_description' => 'The TSV12 tube furnace range come with high-quality heating elements, numerous heated lengths, diameters, innovative thermal insulation design, excellent uniformity and rapid heating rates.',
];
ob_start(); ?>
<script type="application/ld+json">{
    "@context": "https://schema.org",
    "@type": "Product",
    "name": "Single Zone Tube Furnace TSV-12",
    "description": "Vertical single zone tube furnace TSV-12 designed for precise temperature control and material processing.",
    "image": [
        "https://elitefurnaces.com/assets/images/products/single-zone-tube-furnaces-tsv-12.webp"
    ],
    "url": "https://elitefurnaces.com/single-zone-tube-furnaces-tsv-12",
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
            "name": "Single Zone Tube Furnace TSV-12",
            "item": "https://elitefurnaces.com/single-zone-tube-furnaces-tsv-12"
        }
    ]
}</script>
<!-- Product Schema End -->
<?php
$page['head'] = ob_get_clean();

require_once __DIR__ . '/includes/templates/parts.php';

$product = [
    'code'     => 'TSV12',
    'h1'       => 'TSV12 Single Zone Vertical Tube Furnace, 1200&deg;C',
    'intro'    => '<p>The TSV12 furnace is a vertical-mounted tube furnace with a separate control console, ideal for most general laboratory thermal processing applications.</p>',
    'image'    => 'assets/images/products/single-zone-tube-furnaces-tsv-12.webp',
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
            'TSV12 sizes and specifications',
            ['Tube diameter<br>ID (mm)', 'Heated length<br>(mm)', 'Max power<br>(kW)', 'Volts', 'Phase', 'External<br>H &times; W &times; D (mm)', 'Weight<br>(kg)', 'Extra short work tube<br>ID &times; length (mm)', 'Extra long work tube<br>ID &times; length (mm)'],
            [
                ['TSV12/25/250', 'https://elitefurnaces.com/datasheets/single-zone-tube-furnaces-tsv-12-25-250.pdf', '25', '250', '0.8', '230', '1', '560 &times; 335 &times; 315', '11', '16 &times; 350', '16 &times; 500'],
                ['TSV12/25/500', 'https://elitefurnaces.com/datasheets/single-zone-tube-furnaces-tsv-12-25-500.pdf', '25', '500', '1.2', '230', '1', '560 &times; 585 &times; 315', '16', '16 &times; 600', '16 &times; 750'],
                ['TSV12/38/250', 'https://elitefurnaces.com/datasheets/single-zone-tube-furnaces-tsv-12-38-250.pdf', '38', '250', '1.0', '230', '1', '560 &times; 335 &times; 315', '12', '25 &times; 350', '25 &times; 500'],
                ['TSV12/38/500', 'https://elitefurnaces.com/datasheets/single-zone-tube-furnaces-tsv-12-38-500.pdf', '38', '500', '1.7', '230', '1', '560 &times; 585 &times; 315', '16', '25 &times; 600', '25 &times; 750'],
                ['TSV12/50/300', 'https://elitefurnaces.com/datasheets/single-zone-tube-furnaces-tsv-12-50-300.pdf', '50', '300', '1.7', '230', '1', '560 &times; 385 &times; 315', '14', '38 &times; 400', '38 &times; 600'],
                ['TSV12/50/610', 'https://elitefurnaces.com/datasheets/single-zone-tube-furnaces-tsv-12-50-610.pdf', '50', '610', '2.0', '230', '1', '620 &times; 700 &times; 330', '21', '38 &times; 700', '38 &times; 900'],
                ['TSV12/75/610', 'https://elitefurnaces.com/datasheets/single-zone-tube-furnaces-tsv-12-75-610.pdf', '75', '610', '2.8', '230', '1', '620 &times; 700 &times; 330', '26', '60 &times; 900', '60 &times; 1050'],
                ['TSV12/75/750', 'https://elitefurnaces.com/datasheets/single-zone-tube-furnaces-tsv-12-75-750.pdf', '75', '750', '3.0', '230', '1', '620 &times; 840 &times; 330', '30', '60 &times; 900', '60 &times; 1050'],
                ['TSV12/100/940', 'https://elitefurnaces.com/datasheets/single-zone-tube-furnaces-tsv-12-100-940.pdf', '100', '940', '4.3', '230', '1', '650 &times; 1025 &times; 370', '45', '75 &times; 1050', '75 &times; 1500'],
            ],
        ],
    ],
    'note'     => '<p><strong>Note:</strong> The TSV12 comes with an integral work tube. The additional worktubes are for use with in the integral work tube.</p>',
    'sections' => [
        [
            'Standard features',
            '<ul><li>The furnace design incorporates an integral elemental tube.</li> <li>Protective outer mesh covers for improved operator safety.</li> <li>Low thermal mass insulation is used throughout for rapid response rates and maximum efficiency and stability.</li> <li>For aggressive processes, a separate work tube is recommended to minimise the risk of contaminating the elemental work tube.</li> <li>A rugged metal sheathed control thermocouple is protected from accidental damage and allows full use of work tube bore.</li> <li>\'N\' Type thermocouple is used in these furnaces.</li> <li>These models are supplied as separate control console remote from furnace, separated by two meters of flexible inter-connecting cable.</li> <li>High end Microprocessor PID controller.</li></ul>',
            'Features',
        ],
        [
            'Options',
            '<ul><li>Work tubes of various materials, lengths and diameters for use in the furnace</li> <li>The work tubes are available for containment of atmosphere or protection against process contaminants.</li> <li>A variety of triple flange gas tight end seals for work tubes to allow processing under vacuum or gas atmospheres.</li> <li>Multi segment, multi program storage controller</li> <li>Over temperature protection controller.</li> <li>Thermal Radiation Plugs/Screens/Shields.</li></ul>',
            'Options',
        ],
        ['Heating elements', '<p>Special arrangement via resistance wire wound onto a ceramic worktube which is an integral part of the furnace gives optimum temperature uniformity throughout the furnace.</p>', ''],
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
