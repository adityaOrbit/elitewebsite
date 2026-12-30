<?php
$page = [
    'title'               => 'Fusion Furnace for Fire Assay | Elite Furnaces',
    'description'         => 'Explore Elite Thermal fusion furnaces for fire assay applications, featuring efficient high-temperature heating and convenient crucible processing. Custom capacities available on request.',
    'keywords'            => 'Fusion Furnace, Fire Assay Fusion Furnace, Laboratory Fusion Furnace, Precious Metal Fusion Furnace, Assay Fusion Equipment, Twin Chamber Fusion Furnace, Top Loading Fusion Furnace, Crucible Melting Furnace, Gold Assay Furnace, Copper Concentrate Analysis, Lead Oxide Fusion, High Temperature Laboratory Furnace, Metallurgical Testing Equipment, Elite Thermal',
    'image'               => 'https://elitefurnaces.com/assets/images/products/fusion-furnace.webp',
    'og_description'      => 'Elite Thermal fusion furnaces are designed for fire assay applications, with efficient heating, reliable temperature control and configurations to suit laboratory requirements.',
    'twitter_description' => 'Discover high-performance fusion furnaces for fire assay, crucible processing and precious metal analysis from Elite Thermal.',
    'og_type'             => 'product',
    'twitter_card'        => 'summary_large_image',
];
ob_start(); ?>
<script type="application/ld+json">{
    "@context": "https://schema.org",
    "@type": "Product",
    "name": "Fusion Furnace - TLCF14/37x2",
    "description": "High-performance laboratory and industrial chamber furnaces designed for precise heat treatment, material testing, sintering, annealing and thermal processing applications.",
    "image": [
        "https://elitefurnaces.com/assets/images/products/fusion-furnace.webp"
    ],
    "url": "https://elitefurnaces.com/fusion-furnace",
    "category": "Fire Assay Furnaces",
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
            "name": "Fire Assay Furnaces",
            "item": "https://elitefurnaces.com/fire-assay-furnaces"
        },
        {
            "@type": "ListItem",
            "position": 3,
            "name": "Fusion Furnace - TLCF14/37x2",
            "item": "https://elitefurnaces.com/fusion-furnace"
        }
    ]
}</script>
<!-- Product Schema End -->
<style> 
@media (min-width: 1200px) { 
 .slick-slide {
    margin: 15px;
    transition: opacity 0.3s ease, visibility 0.3s ease, box-shadow 0.4s ease;
     height: auto!important; 
} 
}
</style>
<?php
$page['head'] = ob_get_clean();

require_once __DIR__ . '/includes/templates/parts.php';

$product = [
    'code'     => 'TLCF14/37x2',
    'h1'       => 'TLCF14/37x2 Fusion Furnace, 1400&deg;C',
    'intro'    => '<p>The TLCF14/37x2 Fusion Furnace is specifically designed for melting assay charges in crucibles during the fire assay process, which is widely used for precious metal analysis.</p>
<p>Featuring a top-loading, twin-chamber design, the furnace provides efficient heating and convenient batch processing for fire assay fusion applications. Its dual-chamber configuration allows the simultaneous processing of multiple samples under controlled high-temperature conditions.</p>
<p>The furnace accommodates 12 crucibles of 400mL capacity per batch, with six crucibles in each chamber.</p>',
    'image'    => 'assets/images/products/fusion-furnace.webp',
    'crumbs'   => [
        './'                  => 'Home',
        'fire-assay-furnaces' => 'Fire Assay Furnaces',
    ],
    'facts'    => [
        'Maximum temperature'    => '1400&deg;C',
        'Continuous temperature' => '1350&deg;C',
        'Crucibles per batch'    => '12 &times; 400 mL',
        'Loading'                => 'Top, twin chamber',
    ],
    'tables'   => [
        [
            'Models and datasheets',
            [],
            [
                ['TLCF14/37x2', 'https://elitefurnaces.com/datasheets/fusion-furnace-TLCF14-37x2.pdf'],
            ],
        ],
    ],
    'sections' => [
        ['About the TLCF14/37x2', '<p>Other furnace capacities and configurations are also available upon request to meet specific laboratory requirements.</p>', ''],
        [
            'Standard features',
            '<ul><li>Maximum Temperature: 1400&deg;C</li> <li>Maximum Continuous Temperature: 1350&deg;C</li> <li>Internal Chamber dimensions (mm): H x W x D: 200 x 245 x 760 (37 Litres is the each chamber volume approximately)</li> <li>The furnace top is a split design with each door section being counterbalanced for ease opening</li> <li>Furnace has a separate lid for each chamber</li> <li>Each door section has a small chimney for the removal of fumes</li> <li>Specifically designed for fire assay fusion applications, specifically suitable for gold extraction from copper concentrate using lead oxide</li> <li>A safety positive break switch isolated power from the heating elements when door is opened</li> <li>High-grade silicon carbide heating elements are mounted on the front and rear walls of the furnace chamber and are protected by silicon carbide tiles</li> <li>The system is housed in a separate control console with 3meters of connecting cables</li> <li>High-end micro-processor PID controller</li></ul>',
            'Features',
        ],
        [
            'Options',
            '<ul><li>Multi-segment, multi-program controller with programmable temperature profiles and program storage</li> <li>Fusion furnaces with other capacities are also available upon request</li> <li>The necessary tools for handling crucibles, along with lead button moulds for pouring molten contents from fire assay crucibles</li> <li>Over-temperature protection for enhanced operational safety</li> <li>24-hour, 7-day timer for scheduled furnace operation throughout the week</li></ul>',
            'Options',
        ],
    ],
    'send'     => ['Samples per day', 'Ore, concentrate or bullion', 'Crucible or cupel size', 'Power supply on site'],
    'related'  => [
        ['cupellation-furnace-brf12', 'assets/images/products/cupellation-furnace.webp', 'BRF12-17-CF', 'Cupellation Furnace, 1200&deg;C'],
    ],
];

require __DIR__ . '/includes/templates/product.php';
