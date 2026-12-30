<?php
$page = [
    'title'               => 'Ash Fusion Analyzer EATC17 | Up to 1700°C | Elite Thermal',
    'description'         => 'Ash Fusion Determinator EATC17 by Elite Thermal offers precise ash fusion testing up to 1700°C with high-res camera, programmable furnace, and automated imaging',
    'keywords'            => 'Ash Fusion analyser, Melting behaviour, Melting behaviour of the ash samples, coal ash determinator, Fusion of the Ash Cone, ash cone deformation temperatures,Ash fusibility, ash test, ash tester, EATC17',
    'image'               => 'https://elitefurnaces.com/assets/images/products/ash-fusion-determinator-eatc17.webp',
    'og_description'      => 'EATC17 ash fusion determinator delivers accurate, repeatable ash fusion testing for coal and coke, ensuring compliance with standards and reliable control.',
    'twitter_title'       => 'Ash Fusion Determinator - EATC17 - Elite Furnaces',
    'twitter_description' => 'Elite\'s EATC17 Ash Fusion Determinator, is the High temperature floor-mount model which works similarly to the standard model, but for samples which fuse at higher temperatures.',
];
ob_start(); ?>
<script type="application/ld+json">{
    "@context": "https://schema.org",
    "@type": "Product",
    "name": "Ash Fusion Determinator EATC17",
    "description": "Ash Fusion Determinator EATC17 designed for reliable ash fusion temperature testing in laboratory and industrial environments.",
    "image": [
        "https://elitefurnaces.com/assets/images/products/ash-fusion-determinator-eatc17.webp"
    ],
    "url": "https://elitefurnaces.com/ash-fusion-determinator-eatc17",
    "category": "Ash Fusion Determinators",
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
            "name": "Ash Fusion Determinators",
            "item": "https://elitefurnaces.com/advanced-ash-fusion-testing"
        },
        {
            "@type": "ListItem",
            "position": 3,
            "name": "Ash Fusion Determinator EATC17",
            "item": "https://elitefurnaces.com/ash-fusion-determinator-eatc17"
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
    'code'     => 'EATC17',
    'h1'       => 'EATC17 Ash Fusion Determinator',
    'intro'    => '<p>Elite Thermal&rsquo;s Ash Fusion Determinator, EATC17 is the high-temperature floor-mount model, which works similarly to the EATC16plus, but for samples which fuse at higher temperatures. A maximum temperature of 1700&deg;C can be achieved using heating elements consisting of molybdenum disilicide. The results obtained are similar for both EATC17 and EATC16 plus analysers.</p>',
    'image'    => 'assets/images/products/ash-fusion-determinator-eatc17.webp',
    'crumbs'   => [
        './'                          => 'Home',
        'advanced-thermal-analyzers'  => 'Thermal Analysers',
        'advanced-ash-fusion-testing' => 'Ash Fusion',
    ],
    'facts'    => [
        'Temperature range' => 'Up to 1700&deg;C',
        'Ramp rate'         => '1 to 12&deg;C per minute',
        'Samples per batch' => 'Up to 6',
    ],
    'tables'   => [
        [
            'Models and datasheets',
            [],
            [
                ['EATC17', 'https://elitefurnaces.com/datasheets/ash-fusion-determinator-eatc17.pdf'],
            ],
        ],
    ],
    'sections' => [
        [
            'High Resolution Integrated camera - to capture complete Ash Fusion temperatures',
            '<ul><li>A high resolution camera with a manually adjustable lens is mounted on a suitable arm to capture images of the samples being tested.</li> <li>This setup allows for easy movement away from the furnace, providing convenient access to the work tube.</li> <li>The video image is sent to a high-end computer system where it will be recorded and displayed in a specially created logging program.</li> <li>Grid overlay feature for accurate comparison of sample height and width.</li> <li>Accepts specimen shapes as per standards viz. cylinder, pyramid, upright pyramid &amp; truncated pyramid.</li></ul>',
            '',
        ],
        [
            'Standard features',
            '<ul><li>Precisely controlled high temperature horizontal resistance furnace.</li> <li>Furnace is capable of operating in both oxidizing and reducing atmospheres.</li> <li>Programmable furnace temperature ranges.</li> <li>For each batch up to 6 samples can be analysed.</li> <li>Maximum furnace temperature enabling biomass ash, RDF ash and coal ash testing.</li> <li>Automatic and continuous recording of digital images.</li> <li>Grid overlay feature for accurate comparison of sample height and width.</li> <li>Automated digital image capture of samples.</li> <li>The frequency of images recorded is set by customer preference, from every 1&deg;C increment.</li> <li>Alarms are fitted to indicate when supply gas pressure are running low.</li> <li>Pressure switches are fitted to all three gas lines (CO2, H2 &amp; purge gas).</li></ul>',
            'Features',
        ],
        [
            'Technical details',
            et_table(['General Specifications', 'EATC17'], [
            ['Ash Fusibility Determination', 'Automatic'],
            ['Fusion Points', 'IDT (Initial deformation Temperature), ST (Softening/Sphere Temperature),<br>HT (Hemisphere Temperature) &amp; FT (Fluid/Flow Temperature)'],
            ['Test Method', 'ASTM D 1857; ASTM E953; BS ISO 540; BS ISO 21404, CEN/TS 15370-1; CEN/TR. 15404:2010.<br>DIN 51730; ISO 540; ISO 21404'],
            ['Capable to Analyse', 'Cube/Cylinder, Pyramids/Cone, Upright cone/Upright Pyramid and Truncated cone/Truncated Pyramid.'],
            ['Sample shape identification', 'Automatic - Cube/Cylinder, Pyramids/Cone, Upright cone/Upright<br>Pyramid and Truncated cone/Truncated Pyramid.'],
            ['Analysis atmosphere', 'Oxidizing Atmosphere/Reducing atmosphere'],
            ['<strong>Furnace Specifications</strong>', ''],
            ['Temperature range', 'up to 1700&deg;C'],
            ['Temperature Ramp Rate', 'programmable 1&deg;C to 12&deg;C per minute'],
            ['Temperature precision', '&plusmn;5&deg;C as per standard test methods at 1064 C (99.98% pure gold wire sample melting point)'],
            ['Number of heating elements', '6 nos - High temperature resistance type heating elements'],
            ['Working tube dimensions', '86 x 76 x 675mm'],
            ['Material of construction of working tube', 'High grade RCA Alumina work tube'],
            ['Analysis Time', '4 hours typical cycle time (depending ramp rate and temperature range)'],
            ['<strong>Stand by Temperature</strong>', ''],
            ['Stand by Temperature', 'Room Temperature'],
            ['<strong>Ventilation</strong>', ''],
            ['Ventilation', 'Forced air ventilation'],
            ['Exhaust', 'Pipe to be vented into a separate fume hood'],
            ['CO Monitor (Optional on request)', 'Integrated CO monitor with auditory alarm, Gas flow shut off on alarm.<br>This is factory installed option. Need to order along with main EATC17 Instrument.'],
            ['<strong>Gas requirements</strong>', ''],
            ['Gas requirements', 'Integrated four gas flow meters to enable automatic switching of the gases based on the selected test conditions, such as oxidation or reduction.'],
            ['<strong>Electrical requirements</strong>', ''],
            ['Supply', '380 &ndash; 415 V, 50/60 Hz two phase 25 A'],
            ['Environmental Conditions', ''],
            ['Operating Condition', '15&deg;C to 35&deg;C'],
            ['Relative Humidity', '20% to 80%, non-condensing.'],
            ['<strong>PC specifications</strong>', ''],
            ['Required PC Specifications', 'Processor: i3 or i5, RAM: Minimum 4GB, Memory: 512GB HDD or SSD<br>PCI slots: Minimum 1, PCIe slots: Minimum 1, RS232 Ports: 2<br>OS: Windows XP or higher'],
        ]),
            'Specifications',
        ],
    ],
    'send'     => ['The test and the standard you follow', 'Samples per day', 'Sample type', 'Power supply on site'],
    'related'  => [
        ['ash-fusion-determinator-eatc16', 'assets/images/products/ash-fusion-determinator-eatc16.webp', 'EATC16', 'Series Ash Fusion Determinators'],
    ],
];

require __DIR__ . '/includes/templates/product.php';
