<?php
$page = [
    'title'       => 'Sylab Division | Elite Furnaces',
    'description' => '',
    'keywords'    => 'Sylab Division Products, Syalb Products, Elite Furnaces UK',
];
ob_start(); ?>
<!-- <meta name="twitter:image" content="/assets/images/consumables/.webp">
<meta property="og:image" content="/assets/images/consumables/.webp"> -->
<script type="application/ld+json">{
    "@context": "https://schema.org",
    "@type": "Product",
    "name": "Sylab Products",
    "description": "Comprehensive range of Sylab laboratory testing equipment, furnaces, analysers, accessories and thermal processing solutions.",
    "image": [
        "https://elitefurnaces.com/assets/images/products/sylab-products.webp"
    ],
    "url": "https://elitefurnaces.com/sylab-products",
    "category": "Furnace Products",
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
            "name": "Furnace Products",
            "item": "https://elitefurnaces.com/furnace-products"
        },
        {
            "@type": "ListItem",
            "position": 3,
            "name": "Sylab Products",
            "item": "https://elitefurnaces.com/sylab-products"
        }
    ]
}</script>
<!-- Product Schema End -->
<?php
$page['head'] = ob_get_clean();

require_once __DIR__ . '/includes/templates/parts.php';

$category = [
    'name'          => 'Sylab Division',
    'close_name'    => 'Sylab Products',
    'h1'            => 'Sylab Division',
    'intro'         => '<p><strong>A new chapter begins: Certified Reference Materials are now part of the Elite family.</strong></p>
<p>Through the integration of Sylab France (Sylab S.A.R.L.) into Elite Thermal Systems Ltd., UK, we are consolidating our capabilities to better support our global customers. This transition reinforces our commitment to exceptional quality, consistent performance, and world-class technical support across our entire CRM range.</p>
<p>For enquiries or further information, please <a href="contactus"><strong>contact us</strong></a> - our team will be happy to assist you.</p>',
    'image'         => 'https://elitefurnaces.com/assets/images/consumables/consumables-and-reference-materials.webp',
    'crumbs'        => [
        './' => 'Home',
    ],
    'facts'         => [],
    'range_heading' => 'Our Range',
    'cards'         => [
        [
            'consumables-and-reference-materials',
            'https://elitefurnaces.com/assets/images/consumables/consumables-and-reference-materials.webp',
            'Consumables &amp; Reference Materials',
            '',
            [],
            'See the range',
        ],
    ],
    'send'          => ['Analyser or test method', 'Product or material', 'Quantity'],
];

require __DIR__ . '/includes/templates/category.php';
