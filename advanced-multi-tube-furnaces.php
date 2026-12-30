<?php
$page = [
    'title'       => 'Multi Tube Furnace | High-Precision Multi-Zone Heating',
    'description' => 'Explore Elite Furnaces\' multi tube furnaces, designed for efficient multi-zone heating applications, offering precision and versatility for industrial use.',
    'keywords'    => 'Multi-tube furnaces, Elite Furnaces, Multi-zone heating applications, Efficient tube furnaces',
    'image'       => 'https://elitefurnaces.com/assets/images/products/advanced-multi-tube-furnaces.webp',
];
ob_start(); ?>
<script type="application/ld+json">{
    "@context": "https://schema.org",
    "@type": "Product",
    "name": "Multi Tube Furnace",
    "description": "Multi tube furnace engineered for simultaneous processing of multiple samples with consistent temperature control.",
    "image": [
        "https://elitefurnaces.com/assets/images/products/advanced-multi-tube-furnaces.webp"
    ],
    "url": "https://elitefurnaces.com/advanced-multi-tube-furnaces",
    "category": "Thermal Analysers",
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
            "name": "Thermal Analysers",
            "item": "https://elitefurnaces.com/advanced-thermal-analyzers"
        },
        {
            "@type": "ListItem",
            "position": 3,
            "name": "Multi Tube Furnace",
            "item": "https://elitefurnaces.com/advanced-multi-tube-furnaces"
        }
    ]
}</script>
<!-- Product Schema End -->
<style>
     .table td, .table th {
    text-align: left !important;
}
 </style>
<?php
$page['head'] = ob_get_clean();

require_once __DIR__ . '/includes/templates/parts.php';

$product = [
    'code'     => 'TMTH14',
    'h1'       => 'TMTH14 Multi-Tube / Pre-Heat Furnace, 1400&deg;C',
    'intro'    => '<p>Multi Tube/Pre Heat Furnaces with multiple tubes are versatile, energy-efficient, and especially suitable for baking fluxes and crucibles. The baking process reduces contaminants and improves measurement accuracy and precision.</p>
<p>The baking process is simple and easy to implement and it can effectively remove impurities and moisture adsorbed by crucibles, samples and fluxes during storage, reducing the blank value and stabilizing the measured value, improving accuracy and precision of measurement.</p>',
    'image'    => 'assets/images/products/multi-tube-furnace.webp',
    'crumbs'   => [
        './'                         => 'Home',
        'advanced-thermal-analyzers' => 'Thermal Analysers',
    ],
    'facts'    => [
        'Maximum temperature' => '1400&deg;C',
        'Tube diameter'       => '50 mm',
        'Work tubes'          => 'Two or four',
    ],
    'tables'   => [
        [
            'Models and datasheets',
            [],
            [
                ['TMTH14/50x4/350', 'https://elitefurnaces.com/datasheets/advanced-multi-tube-furnaces-tmth14-50x4-350.pdf'],
                ['TMTH14/50x2/350', 'https://elitefurnaces.com/datasheets/advanced-multi-tube-furnaces-tmth14-50x2-350.pdf'],
            ],
        ],
    ],
    'note'     => '<p><strong>Note:</strong> For all multi-tube/pre heat furnaces, Elite Thermal Systems manufactures custom-built solutions. Please contact us with your specific requirements</p>',
    'sections' => [
        ['About the TMTH14', '<p>For consistent and reliable results in various analytical applications, the design of TMTH14 series Multi Tube/Pre Heat Furnaces focuses on precise temperature control and uniform heating.</p>
<p>The TMTH14 series Multi Tube/Pre Heat Furnace offers greater efficiency because it allows the operator to burn off crucibles simultaneously in four combustion tubes, which increases productivity up to four times.</p>', ''],
        [
            'Standard features',
            '<ul><li>Maximum Furnace Temperature: 1400&deg;C Continuous</li> <li>Operating Temperature: 600&deg;C to 1350&deg;C</li> <li>This product is a stylish bench mounted furnace with integral controls mounted in its base, and is fitted with a shelf to store the crucibles</li> <li>Faster heating and cooling with high quality and high efficiency insulation Equipped with high-quality heating elements designed to achieve fast ramp rates</li> <li>Inner diameter of tube is 50mm for crucibles, samples and fluxes baking</li> <li>R-type thermocouple for precise temperature measurement</li> <li>High end microprocessor PID temperature controller</li> <li>Easy to use temperature controller clearly displays set temperature or actual temperature</li> <li>This furnace design requires four separate work tubes, made from a grade suitable for the maximum temperature rating of 1400&deg;C</li> <li>The combustion tubes are designed with both ends open, allowing for easy manual loading of crucibles from the front and unloading from the rear</li> <li>Work tubes are not included with the furnace and must be purchased separately, as they are essential accessories</li> <li>An independent over-temperature controller is fitted as standard</li> <li>Power Supply: 230V - 1 Phase - 50Hz with N &amp; E</li></ul>',
            'Features',
        ],
        [
            'Technical details',
            et_table(['<strong>Item Name</strong>', '<strong>Part Number</strong>'], [
            ['Multi Tube Furnace, Single Zone', 'TMTH14/50x4/350'],
            ['Single Tube Furnace, Single Zone', 'TMTH14/50x2/350'],
        ]),
            'Specifications',
        ],
    ],
    'send'     => ['The test and the standard you follow', 'Samples per day', 'Sample type', 'Power supply on site'],
];

require __DIR__ . '/includes/templates/product.php';
