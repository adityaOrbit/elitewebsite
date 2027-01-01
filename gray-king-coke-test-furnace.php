<?php
$page = [
    'title'       => 'Gray King Coke Test Furnace | GKF - Elite Furnaces',
    'description' => 'The Gray King coke test furnace evaluates the caking properties of coal or coal blends by carbonising them under standard conditions.',
    'keywords'    => 'Gray King Coke Test Furnace',
    'image'       => 'https://elitefurnaces.com/assets/images/products/gray-king-coke-test-furnace.webp',
];
ob_start(); ?>
<script type="application/ld+json">{
    "@context": "https://schema.org",
    "@type": "Product",
    "name": "Gray King Coke Test Furnace, GKF",
    "description": "The Gray King coke test furnace evaluates the caking properties of coal or coal blends by carbonising them under standard conditions.",
    "image": [
        "https://elitefurnaces.com/assets/images/products/gray-king-coke-test-furnace.webp"
    ],
    "url": "https://elitefurnaces.com/gray-king-coke-test-furnace",
    "category": "Coal, Coke and Mineral Testing Equipment",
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
            "name": "Coal, Coke and Mineral Testing Equipment",
            "item": "https://elitefurnaces.com/advanced-coal-coke-testing-equipment"
        },
        {
            "@type": "ListItem",
            "position": 3,
            "name": "Gray King Coke Test Furnace, GKF",
            "item": "https://elitefurnaces.com/gray-king-coke-test-furnace"
        }
    ]
}</script>
<!-- Product Schema End -->
<style>
     .table td, .table th {
    text-align: left !important;
}
 
  .table  {
        overflow-y: scroll;    // use auto; or scroll; to allow vertical scrolling; 
        overflow-x: hidden;    // disable horizontal scroll 
    }
 
.optional-features-images {
  display: flex;
  gap: 20px; /* space between images */
  margin-top: 20px;
}

.optional-features-images img {
  width: 150px; /* or any size you prefer */
  height: auto;
  border-radius: 4px; /* optional for rounded corners */
  border:#e2e2e2 solid 1px;
}


/* Smaller screen adjustments (optional) */
/* @media (max-width: 600px) {
  .optional-features-images img {
    flex: 1 1 calc(50% - 10px);  
    max-width: calc(50% - 10px);
  }
}

@media (max-width: 400px) {
  .optional-features-images img {
    flex: 1 1 100%; 
    max-width: 100%;
  }
}
*/
</style>
<?php
$page['head'] = ob_get_clean();

require_once __DIR__ . '/includes/templates/parts.php';

$product = [
    'code'     => 'GKF',
    'h1'       => 'Gray King Coke Test Furnace, GKF',
    'intro'    => '<p>The Gray King coke test furnace evaluates the caking properties of coal or coal blends by carbonising them under standard conditions.</p>
<p>This test data can be easily compared with industrial practices, allowing for a reliable prediction of how the coal will behave during large-scale carbonisation.</p>
<p>The GKF furnace is designed and complies with standards BS ISO 502:2015, BS 1016-107.2, AS 1038.12.2, IS 1353.</p>
<p>Elite Thermal systems offer the choice of two Gray King coke test furnaces, GKF-1 &amp; GKF-4</p>',
    'image'    => 'assets/images/products/gray-king-coke-test-furnace.webp',
    'crumbs'   => [
        './'                                   => 'Home',
        'advanced-coal-coke-testing-equipment' => 'Coal and Coke Testing',
    ],
    'facts'    => [
        'Continuous temperature' => '600&deg;C',
        'Heating zones'          => 'Two',
        'Retort tubes'           => 'One or four',
    ],
    'tables'   => [
        [
            'Models and datasheets',
            [],
            [
                ['GKF', 'https://elitefurnaces.com/datasheets/gray-king-coke-test-furnace.pdf'],
            ],
        ],
    ],
    'sections' => [
        [
            'Standard features',
            '<ul><li>Continuous operating Temperature: 600 &deg;C</li> <li>Both the models have two zones</li> <li>GKF-1 can hold a single retort tube whilst the GKF-4 can hold up to 4 retort tubes</li> <li>Aluminum bronze stabilisation block which gives improved uniformity of temperature</li> <li>Two thermocouples are located inside the stabilisation block, protected by ceramic sheaths</li> <li>Energy efficient, high quality, low thermal mass insulation</li> <li>High end Microprocessor PID controller &amp; slave controller to maintain the required temperature</li> <li>The furnace is equipped with a wheel and rail system that allows it to be retracted from the retort tubes for cooling, as specified by the Standard</li> <li>Horizontal models are supplied as standard with controls in the base (Retort tubes should be ordered separately)</li> <li>Over temperature protection controller</li></ul>',
            'Features',
        ],
        [
            'Optional features',
            '<ul><li>Multi-segment, multi-program storage controller</li></ul>',
            'Options',
        ],
    ],
    'send'     => ['The test and the standard you follow', 'Samples per day', 'Sample type', 'Power supply on site'],
    'related'  => [
        ['minimum-free-space-oven', 'assets/images/products/minimum-free-space-oven-iso.webp', 'MFSO', 'Minimum Free Space Oven, MFSO-ISO and MFSO-ASTM'],
        ['volatile-matter-furnace-VMF-ASTM-Series', 'assets/images/products/volatile-matter-furnace-VMF-ASTM-Series.webp', 'VMF/ASTM', 'Volatile Matter Furnace, VMF/ASTM'],
        ['volatile-matter-furnace-VMF-ISO', 'assets/images/products/volatile-matter-furnace-VMF-ISO.webp', 'VMF/ISO', 'Volatile Matter Furnace, VMF/ISO'],
        ['free-swelling-index-furnace', 'assets/images/products/free-swelling-index-furnace.webp', 'FSI', 'Free Swelling Index Furnace, FSI'],
        ['co2-reactivity-test-furnace', 'assets/images/products/co2-reactivity-test-furnace.webp', 'CRF/CO<sub>2</sub>', 'CO<sub>2</sub> Reactivity Test Furnace'],
        ['sulphur-chlorine-in-coal-and-coke', 'assets/images/products/sulphur-chlorine-in-coal-and-coke.webp', 'TSH12-CS and TSH14-CS', 'Sulphur &amp; Chlorine in Coal and Coke'],
    ],
];

require __DIR__ . '/includes/templates/product.php';
