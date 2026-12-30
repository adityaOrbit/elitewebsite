<?php
$page = [
    'title'         => 'EATC16 Ash Fusion Determinator | Coal & Biomass Testing UK',
    'description'   => 'The EATC16 is an ash fusion determinator designed to determine the fusibility temperatures of coal ash, coke ash, and biomass ash samples.',
    'keywords'      => 'Ash Fusion analyser, Melting behaviour, Melting behaviour of the ash samples, coal ash determinator, Fusion of the Ash Cone, ash cone deformation temperatures,Ash fusibility, ash test, ash tester, EATC16',
    'image'         => 'https://elitefurnaces.com/assets/images/products/ash-fusion-determinator-eatc16.webp',
    'og_title'      => 'Ash Fusion Determinator - EATC16 - Elite Furnaces',
    'twitter_title' => 'Ash Fusion Determinator - EATC16 - Elite Furnaces',
];
ob_start(); ?>
<script type="application/ld+json">{
    "@context": "https://schema.org",
    "@type": "Product",
    "name": "Ash Fusion Determinator EATC16",
    "description": "Ash Fusion Determinator EATC16 developed for accurate determination of ash fusion characteristics in coal and mineral testing.",
    "image": [
        "https://elitefurnaces.com/assets/images/products/ash-fusion-determinator-eatc16.webp"
    ],
    "url": "https://elitefurnaces.com/ash-fusion-determinator-eatc16",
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
            "name": "Ash Fusion Determinator EATC16",
            "item": "https://elitefurnaces.com/ash-fusion-determinator-eatc16"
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
    'code'        => 'EATC16',
    'h1'          => 'EATC16 Series Ash Fusion Determinators',
    'intro'       => '<p>The Ash Fusion Determinator is designed to determine the fusibility temperatures of coal ash, coke ash, or biomass ash samples. The EATC16 Series instruments, including the EATC16 manual, EATC16, and EATC16plus, comply with various standards such as ISO, ASTM, CEN/TS, DIN, and CEN/TR. These instruments automatically determine four critical temperatures: Initial Deformation Temperature (IDT), Softening Temperature (ST), Hemispherical Temperature (HT), and Fluid Temperature (FT). By observing and comparing the sample deformations with the relevant specification guidelines, specific deformation points can be accurately identified.</p>',
    'image'       => 'assets/images/products/ash-fusion-determinator-eatc16.webp',
    'crumbs'      => [
        './'                          => 'Home',
        'advanced-thermal-analyzers'  => 'Thermal Analysers',
        'advanced-ash-fusion-testing' => 'Ash Fusion',
    ],
    'facts'       => [
        'Temperature range' => 'Up to 1600&deg;C',
        'Ramp rate'         => '1 to 12&deg;C per minute',
        'Models'            => 'Three',
    ],
    'tables'      => [
        [
            'Models and datasheets',
            [],
            [
                ['EATC16', 'https://elitefurnaces.com/datasheets/ash-fusion-determinator-eatc16.pdf'],
                ['EATC16 Manual', 'https://elitefurnaces.com/datasheets/ash-fusion-determinator-eatc16-manual.pdf'],
                ['EATC16 Plus', 'https://elitefurnaces.com/datasheets/ash-fusion-determinator-eatc16-plus.pdf'],
            ],
        ],
    ],
    'sections'    => [
        [
            'High Resolution Integrated camera - to capture complete Ash Fusion temperatures',
            '<ul><li>A high-resolution camera with a manually adjustable lens mounted on a suitable arm is used to view the samples being tested. This allows for easy movement away from the furnace for work tube access.</li> <li>The video image is sent to a high-end computer system where it will be recorded and displayed in a specially created logging program</li> <li>Grid overlay feature for accurate comparison of sample height and width</li> <li>Accepts specimen shapes as per standards viz. cylinder, pyramid, upright pyramid &amp; truncated pyramid</li></ul>',
            '',
        ],
        [
            'Standard features',
            '<ul><li>Bench-mounted Ash Fusion Determinator.</li> <li>Maximum Furnace Temperature: 1600&deg;C.</li> <li>Types of samples: Coal Ash, Coke Ash, Biomass Ash, Refuse-Derived (RDF) Ash, and Solid Biofuel Ash.</li> <li>Analysis parameters: Fusion points (IDT, ST, HT, and FT) of ash samples.</li> <li>Type of analysis: <p>Manual in EATC16 Manual Model.<br>Automatic in EATC16 &amp; EATC16plus.</p> <li>Precisely controlled high-temperature horizontal resistance furnace.</li> <li>Furnace is capable of operating in both oxidising and reducing atmospheres.</li> <li>Programmable temperature ramp rates.</li> <li>Up to 6 samples can be analysed simultaneously for each batch.</li> <li>Capture images of the samples at every 1&deg;C increase temperature in EATC16 &amp; EATC16plus.</li> <li>Grid feature for accurate comparison of sample height and width in EATC16 &amp; EATC16plus.</li> <li>Quick cooling facilitated by low thermal mass insulation allows for the completion of multiple tests within a day.</li> <li>Automatic gas switching between oxidizing and reducing gases based on selected test conditions (Available in EATC16plus).</li></li></ul>',
            'Features',
        ],
        [
            'Technical details',
            et_table(['<strong>General Specifications</strong>', '<strong>EATC16plus</strong>', '<strong>EATC16</strong>', '<strong>EATC16 Manual</strong>'], [
            ['Ash Fusibility Determination', 'Automatic', 'Automatic', 'Manual'],
            ['Fusion Points', ['IDT (Initial deformation Temperature), ST (Softening/Sphere Temperature), HT (Hemisphere Temperature) &amp; FT (Fluid/Flow Temperature)', 3]],
            ['Test Method', ['ASTM D 1857; ASTM E953; BS ISO 540; BS ISO 21404, CEN/TS 15370-1; CEN/TR 15404:2010. DIN 51730; ISO 540; ISO 21404', 3]],
            ['Capable to Analyse', ['Cube/Cylinder, Pyramids/Cone, Upright cone/Upright Pyramid and Truncated cone / Truncated Pyramid.', 3]],
            ['Sample shape identification', ['Automatic - Cube/Cylinder, Pyramids/Cone, Upright cone/Upright Pyramid and Truncated cone / Truncated Pyramid.', 2], 'Manual - Cube/Cylinder, Pyramids/Cone, Upright cone/ Upright Pyramid and Truncated cone / Truncated Pyramid.'],
            ['Analysis atmosphere', ['Oxidizing Atmosphere/Reducing atmosphere.', 3]],
        ])
        . '<h3><strong>Furnace Specifications</strong></h3>'
        . et_table(['<strong>General Specifications</strong>', '<strong>EATC16plus</strong>', '<strong>EATC16</strong>', '<strong>EATC16 Manual</strong>'], [
            ['Temperature range', ['up to 1600 deg C', 3]],
            ['Temperature Ramp Rate', ['programmable 1 deg C to 12 deg C per minute', 3]],
            ['Temperature precision', ['&plusmn;5 deg C as per standard test methods at 1064 deg C (99.98% pure gold wire sample melting point)', 3]],
            ['Number of heating elements', ['6 nos - High temperature resistance type heating elements', 3]],
            ['Working tube dimensions', ['90 x 76 x 675mm', 3]],
            ['Material of construction of working tube', ['High grade RCA Alumina work tube', 3]],
            ['Analysis Time', ['4 hours typical cycle time (depending ramp rate and temperature range)', 3]],
        ])
        . '<h3><strong>Stand by Temperature</strong></h3>'
        . et_table(['<strong>General Specifications</strong>', '<strong>EATC16plus</strong>', '<strong>EATC16</strong>', '<strong>EATC16 Manual</strong>'], [
            ['Stand by Temperature', 'Room Temperature', 'Room Temperature', '815 deg C'],
        ])
        . '<h3><strong>Ventilation</strong></h3>'
        . et_table(['<strong>General Specifications</strong>', '<strong>EATC16plus</strong>', '<strong>EATC16</strong>', '<strong>EATC16 Manual</strong>'], [
            ['Ventilation', ['Forced air ventilation', 3]],
            ['Exhaust', ['Pipe to be vented into a separate fume hood', 3]],
            ['CO Monitor (Optional on request)', ['Integrated CO monitor with auditory alarm, Gas flow shut off on alarm. This is factory installed option. Need to order along with main EATC16 Instrument.', 2], 'Not Available'],
        ])
        . '<h3><strong>Gas Requirements</strong></h3>'
        . et_table(['<strong>General Specifications</strong>', '<strong>EATC16plus</strong>', '<strong>EATC16</strong>', '<strong>EATC16 Manual</strong>'], [
            ['Gas Requirements', 'Integrated four gas flow meters to enable automatic switching of the gases based on the selected test conditions, such as oxidation or reduction.', 'Integrated two gas flow meters to enable automatic switching of the gases based on the selected test conditions, such as oxidation or reduction.<br>Note: At the time of ordering, the user must specify the required gases for their analysis, choosing either CO2 / H2 or CO/CO2 for the reduction mode.', 'Integrated two gas flow meters for manual switching of the gases based on the selected test conditions, such as oxidation or reduction.'],
        ])
        . '<h3><strong>Electrical Requirements</strong></h3>'
        . et_table(['<strong>General Specifications</strong>', '<strong>EATC16plus</strong>', '<strong>EATC16</strong>', '<strong>EATC16 Manual</strong>'], [
            ['<strong>Electrical Requirements</strong>', ['380 &ndash; 415 V, 50/60 Hz two phase 25 A', 3]],
        ])
        . '<h3><strong>Environmental Conditions</strong></h3>'
        . et_table(['<strong>General Specifications</strong>', '<strong>EATC16plus</strong>', '<strong>EATC16</strong>', '<strong>EATC16 Manual</strong>'], [
            ['Operating Condition', ['15 deg C to 35 deg C', 3]],
            ['Relative Humidity', ['20% to 80%, non-condensing', 3]],
        ])
        . '<h3><strong>EATC16 External Dimensions</strong></h3>'
        . et_table(['<strong>General Specifications</strong>', '<strong>EATC16plus</strong>', '<strong>EATC16</strong>', '<strong>EATC16 Manual</strong>'], [
            ['Dimensions- H x W x D in mm', '770mm x 660mm x 1010mm', '700mm x 505mm x 970mm', '700mm x 505mm x 970mm'],
            ['Weight in kg', 'Approx. 160kgs', 'Approx. 95kgs', 'Approx. 90kgs'],
        ])
        . '<h3><strong>PC Specifications</strong></h3>'
        . et_table(['<strong>General Specifications</strong>', '<strong>EATC16plus</strong>', '<strong>EATC16</strong>', '<strong>EATC16 Manual</strong>'], [
            ['Required PC Specifications', ['Processor: i3 or i5, RAM: Minimum 4GB, Memory: 512GB HDD or SSD PCI slots: Minimum 1, PCIe slots: Minimum 1, RS 232 Ports: 2 OS: Windows XP or higher', 2], 'Processor: i3 or i5, RAM: Minimum 4GB, Memory: 512GB HDD or SSD PCIe slots: Minimum 1, RS 232 Ports: 1, OS: Windows XP or higher'],
        ]),
            'Specifications',
        ],
        [
            'Photos',
            et_gallery([
            ['assets/images/products/ash-fusion-determinator-eatc16.webp', 'EATC16'],
            ['assets/images/products/ash-fusion-determinator-eatc16-manual.webp', 'EATC16 Manual'],
            ['assets/images/products/ash-fusion-determinator-eatc16-plus.webp', 'EATC16 plus'],
        ]),
            '',
        ],
    ],
    'faq_heading' => 'FAQs &ndash; Ash Fusion Determinators for Accurate Testing',
    'faqs'        => [
        ['What are Ash Fusion Temperatures (AFT)?', '<p>Ash Fusion Temperatures (AFT) define the key stages at which ash begins to deform and melt under controlled heating conditions.</p>
<p>The main characteristic temperatures measured are:</p>
<ul><li>Initial Deformation Temperature (IDT) - when the ash cone first shows signs of rounding or deformation</li> <li>Softening Temperature (ST) - when edges become noticeably rounded</li> <li>Hemispherical Temperature (HT) - when the ash forms a hemisphere</li> <li>Flow Temperature (FT) - when the ash becomes fluid and collapses</li></ul>
<p>These values help laboratories and plant operators:</p>
<ul><li>Assess slagging and fouling risk</li> <li>Optimise furnace and boiler operating temperatures</li> <li>Evaluate fuel suitability</li> <li>Improve combustion efficiency</li></ul>
<p><a href="ash-fusion-determinator-eatc16">Ash Fusion Determinator EATC16</a></p>'],
        ['How does advanced ash fusion testing work?', '<p>Advanced ash fusion testing involves controlled heating of a prepared ash cone while continuously monitoring shape changes.</p>
<p>The process includes:</p>
<ul><li>Placement of prepared ash cones in a high-temperature furnace</li> <li>Controlled temperature ramping under oxidising or reducing atmosphere</li> <li>Continuous visual monitoring via high-resolution integrated camera</li> <li>Manually adjustable lens on a suitable arm for precise focus &#226;&#8364;&rdquo; the camera arm can be easily moved away from the furnace to access the work tube</li> <li>Automatic switching between gas atmospheres (model dependent)</li> <li>Continuous image recording throughout the test</li> <li>Grid overlay functionality for accurate sample identification</li> <li>Automatic or manual determination of fusion temperatures</li></ul>
<p>Elite EATC16 Series and EATC17 systems are designed for precise, repeatable and standards-compliant ash fusibility testing.</p>
<p><a href="advanced-ash-fusion-testing">Advanced Ash Fusion Testing</a></p>'],
        ['Which materials can be tested with ash fusion analysis?', '<p>Ash fusion analysis is suitable for materials that produce ash during combustion or high-temperature processing.</p>
<p>Commonly tested materials include:</p>
<ul><li>Coal (thermal and coking grades)</li> <li>Coke</li> <li>Biomass (wood pellets, agricultural residues)</li> <li>Solid Recovered Fuel (SRF/RDF)</li> <li>Mineral-rich fuels</li> <li>Industrial residues and waste materials</li></ul>
<p>Testing supports:</p>
<ul><li>Slagging and fouling assessment</li> <li>Fuel performance evaluation</li> <li>Cement kiln optimisation</li> <li>Energy-from-waste plant performance</li> <li>Metallurgical process control</li></ul>
<p><a href="https://elitefurnaces.com/pdfbrochure/Elite-AFT-EATC16-Series-Catalog.pdf" target="_blank" rel="noopener">Elite AFT EATC16 Series Catalog.pdf</a></p>'],
        ['What standards govern ash fusion testing procedures?', '<p>Ash fusion testing follows recognised international standards to ensure repeatability and comparability across laboratories.</p>
<p>Common standards include:</p>
<ul><li>ASTM D1857</li> <li>ISO 540</li> <li>BS ISO 21404</li> <li>DIN 51730</li> <li>ASTM E953</li> <li>CEN/TS 15370-1 and CEN/TR 15404:2010</li></ul>
<p><a href="advanced-ash-fusion-testing">Advanced Ash Fusion Testing</a></p>'],
        ['What ash fusion models are available at Elite Thermal?', '<p>Elite Thermal offers:</p>
<p><strong>EATC16 Series</strong></p>
<p>EATC16 Manual: Manual ash fusibility determination with 2 flow meters, 3 gas connections (CO&#226;&#8218;&#8218;, H&#226;&#8218;&#8218;, purge), and manual interpretation software.</p>
<ul><li>EATC16: Automatic interpretation software, 2 flow meters, 3 gas connections (CO&#226;&#8218;&#8218;, H&#226;&#8218;&#8218;, purge), continuous image capture at every 1 &#194;&deg;C, and the ability to test up to 6 samples simultaneously.</li> <li>EATC16 Plus: Includes all EATC16 features with automatic interpretation, 4 flow meters for automatic switching between oxidising and reducing atmospheres, and 5 gas connections (CO, CO&#226;&#8218;&#8218;, H&#226;&#8218;&#8218;, Air, purge).</li></ul>
<p><strong>EATC17</strong></p>
<ul><li>High-temperature floor-mounted model</li> <li>Maximum temperature up to 1700&#194;&deg;C</li> <li>Suitable for high-fusibility mineral samples</li></ul>
<p>All systems include high-resolution optical monitoring and advanced interpretation software.</p>'],
        ['What standards apply to ash fusion testing in Europe?', '<p>Elite ash fusion systems are designed to comply with:</p>
<ul><li>ISO 540</li> <li>BS ISO standards</li> <li>DIN methods</li> <li>ASTM D1857</li></ul>
<p>This ensures conformity with UK and EU laboratory requirement</p>'],
    ],
    'send'        => ['The test and the standard you follow', 'Samples per day', 'Sample type', 'Power supply on site'],
    'related'     => [
        ['ash-fusion-determinator-eatc17', 'assets/images/products/ash-fusion-determinator-eatc17.webp', 'EATC17', 'Ash Fusion Determinator'],
    ],
];

require __DIR__ . '/includes/templates/product.php';
