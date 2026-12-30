<?php
$page = [
    'title'               => 'Thermal Analyzer | Thermal gravimetric analyzer | Elite',
    'description'         => 'Elite Thermal’s TGA et500 automates precise volatile content analysis for up to 19 samples at temperatures up to 1100°C, with a reliable dual-carousel system.',
    'keywords'            => 'Thermogravimetric analysis, moisture determinator, volatile matter determinator. Thermal Analyser, ash analysis, VM analysis, volatile mater analysis, loss on ignition, TGA test, Thermogravimetric analysers, TGA et500',
    'image'               => 'https://elitefurnaces.com/assets/images/products/thermo-gravimetric-analyser-et500.webp',
    'og_title'            => 'Thermo Gravimetric Analyser - TGA et500 - Elite Furnaces',
    'og_description'      => 'The elite TGA et500 is a dual carousel Macro Thermogravimetric Analysers designed to measure Moisture, Ash, Volatile Matter, Fixed Carbon and Loss-on-Ignition content of various materials using loss on drying technique.',
    'twitter_title'       => 'Thermo Gravimetric Analyser - TGA et500 - Elite Furnaces',
    'twitter_description' => 'The elite TGA et500 is a dual carousel Macro Thermogravimetric Analysers designed to measure Moisture, Ash, Volatile Matter, Fixed Carbon and Loss-on-Ignition content of various materials using loss on drying technique.',
];
ob_start(); ?>
<script type="application/ld+json">{
    "@context": "https://schema.org",
    "@type": "Product",
    "name": "Thermo Gravimetric Analyser ET500",
    "description": "Advanced Thermo Gravimetric Analyser ET500 providing precise thermal analysis for research, quality control and industrial applications.",
    "image": [
        "https://elitefurnaces.com/assets/images/products/thermo-gravimetric-analyser-et500.webp"
    ],
    "url": "https://elitefurnaces.com/thermo-gravimetric-analyser-et500",
    "category": "Thermo Gravimetric Analysers",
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
            "name": "Thermo Gravimetric Analysers",
            "item": "https://elitefurnaces.com/advanced-thermo-gravimetric-analyzers"
        },
        {
            "@type": "ListItem",
            "position": 3,
            "name": "Thermo Gravimetric Analyser ET500",
            "item": "https://elitefurnaces.com/thermo-gravimetric-analyser-et500"
        }
    ]
}</script>
<!-- Product Schema End -->
<?php
$page['head'] = ob_get_clean();

require_once __DIR__ . '/includes/templates/parts.php';

$product = [
    'code'     => 'TGA et500',
    'h1'       => 'TGA et500 Thermogravimetric Analyser',
    'intro'    => '<p>Elite\'s TGA et500 is a Dual Carousel Thermogravimetric Analyser. The unique capability of the TGA et500 involves its control over crucible covers. This thermogravimetric analyser has the ability to both place and remove crucible lids during the analysis process. This functionality enables precise determination of volatile content in substances such as coal and coke, among other applications.</p>',
    'image'    => 'assets/images/products/thermogravimetric-analyser-et500.webp',
    'crumbs'   => [
        './'                                    => 'Home',
        'advanced-thermal-analyzers'            => 'Thermal Analysers',
        'advanced-thermo-gravimetric-analyzers' => 'TGA',
    ],
    'facts'    => [
        'Maximum temperature' => '1100&deg;C',
        'Samples per run'     => '19 + 1 reference',
        'Sample size'         => 'Up to 10 g',
        'Carousels'           => 'Two',
    ],
    'tables'   => [
        [
            'Models and datasheets',
            [],
            [
                ['TGA et500-20 Position', 'https://elitefurnaces.com/datasheets/tga-et500-20-position.pdf'],
                ['TGA et500-24 Position', 'https://elitefurnaces.com/datasheets/tga-et500-24-position.pdf'],
                ['TGA et500D-40 Samples', 'https://elitefurnaces.com/datasheets/tga-et500D-40-samples.pdf'],
                ['TGA et500D-48 Samples', 'https://elitefurnaces.com/datasheets/tga-et500D-48-samples.pdf'],
                ['Blower Elite TGA', 'https://elitefurnaces.com/datasheets/blower.pdf'],
            ],
        ],
    ],
    'sections' => [
        [
            'Standard features',
            '<ul><li>Powerful high performance Thermogravimetric Analyser</li> <li>Fully automated analysis is capable of processing up to 19 samples and one reference.</li> <li>Capable to accept maximum sample weight up to 10 grams based on the sample type and its characteristics.</li> <li>TGA et500 employs a dual carousel design for automatic placement and removal of crucible covers</li> <li>Automatic Positioning and removing of Crucible Covers Operation of the analyser is controlled by a Windows-based application.</li> <li>The TGA et500 instruments are integrated with top loading balance with inbuilt auto calibration facility and the ability to weigh the test specimens and crucibles repeatedly throughout the analysis</li> <li>An integrated balance with a readability of 0.1 mg allows mass determination with high accuracy and reliability.</li> <li>Cooldown process is initiated subsequent to each Analysis Cycle.</li></ul>',
            'Features',
        ],
        [
            'Technical details',
            et_table(['Specifications', 'TGA et500'], [
            ['Temperature Range', 'Programmable from ambient to 1100<strong>&deg;</strong>C'],
            ['Temperature Control Precision', '&plusmn;2 deg C (or) &plusmn;2% of set point temperature'],
            ['Temperature Stability', '&plusmn;2 deg C (or) &plusmn;2% of set point temperature'],
            ['Ramp Rate', 'Programmable from 10&deg;C /minute to 50&deg;C / minute'],
            ['Balance', 'Integrated Balance'],
            ['Balance Resolution', '0.0001g (0.1mg)'],
            ['Balance Readability', '0.0001g (0.1mg)'],
            ['Weight Loss', '0-100%'],
            ['Sample Size', 'Upto 10 grams based onthe sample type and its characteristics'],
            ['Number of Samples', '19 Samples +1 Reference'],
            ['Number of Carousels', 'Two (one for Crucibles, and the other one for Crucible lids)'],
            ['Carousel Material', 'Metal or Ceramic'],
            ['Weighing Precision', '0.02% RSD (on inert Samples)'],
            ['Electrical Power Requirements', '230V (&plusmn; 10%) / single phase / 50/60Hz / 32A'],
            ['Computer', '230V (&plusmn; 10%) / single phase / 50/60Hz / 2A'],
        ]),
            'Specifications',
        ],
        [
            'Order Information Details',
            et_table(['Item Name', 'Part Number'], [
            ['Single Furnace Thermogravimetric Analyser with two carousels', 'TGA et500'],
            ['Double Furnace Thermogravimetric Analyser with four carousels', 'TGA et500D'],
            ['Ceramic Crucibles', 'et100-146'],
            ['Ceramic Crucible Covers', 'et100-147'],
            ['Ceramic Carousel for Crucible Covers, 20 Positions', 'et107-321'],
            ['Ceramic Carousel for Crucibles, 20 positions', 'et107-373'],
            ['Metal Carousel for Crucible Covers, 20 positions', 'et112-254'],
            ['Metal Carousel for Crucibles, 20 positions', 'et112-255'],
        ]),
            '',
        ],
        [
            'Video',
            '<div class="et-video"><iframe src="https://www.youtube.com/embed/hi-X3Ylir5M?si=yg1FwNgXlGgjhlo-" title="TGA et500 video" loading="lazy" allow="accelerometer; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe></div>',
            '',
        ],
    ],
    'send'     => ['The test and the standard you follow', 'Samples per day', 'Sample type', 'Power supply on site'],
    'related'  => [
        ['thermo-gravimetric-analyser-et250', 'assets/images/products/thermo-gravimetric-analyser-et250.webp', 'TGA et250', 'Thermogravimetric Analyser'],
    ],
];

require __DIR__ . '/includes/templates/product.php';
