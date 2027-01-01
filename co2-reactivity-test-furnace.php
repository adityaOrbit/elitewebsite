<?php
$page = [
    'title'       => 'CO2 Reactivity Test Furnace | Petroleum Coke Testing',
    'description' => 'CO2 Reactivity Test Furnace for precise petroleum coke reactivity testing at 1000°C. Complies with ISO 12981-1, ISO 12982-1 and BS 6043 standards.',
    'keywords'    => 'CO2 Reactivity Test Furnace, CRF/CO2',
    'image'       => 'https://elitefurnaces.com/assets/images/products/co2-reactivity-test-furnace.webp',
];

require_once __DIR__ . '/includes/templates/parts.php';

$product = [
    'code'     => 'CRF/CO2',
    'h1'       => 'CO<sub>2</sub> Reactivity Test Furnace, CRF/CO<sub>2</sub>',
    'intro'    => '<p>The CO<sub>2</sub> Reactivity Test Furnace is designed for precise determination of the reactivity of calcined petroleum coke to carbon dioxide, using the loss in mass method. This test is critical in evaluating coke performance for anode production in the aluminium industry.</p>
<p>The system complies with international testing standards including ISO 12981-1, ISO 12982-1, and BS 6043-2.20.1, ensuring reliable and repeatable results for laboratory and industrial applications.</p>',
    'image'    => 'assets/images/products/co2-reactivity-test-furnace.webp',
    'crumbs'   => [
        './'                                   => 'Home',
        'advanced-coal-coke-testing-equipment' => 'Coal and Coke Testing',
    ],
    'facts'    => [
        'Maximum temperature' => '1000&deg;C',
        'Energy rating' => '1.0kW',
        'Power supply' => '230V - 1 Phase',
    ],
    'tables'   => [
        [
            'Models and datasheets',
            [],
            [
                ['CRF/CO<sub>2</sub>', 'https://elitefurnaces.com/datasheets/co2-reactivity-test-furnace.pdf'],
            ],
        ],
    ],
    'sections' => [
        [
            'Standard features',
            '<ul><li>Maximum Temperature: 1000°C</li> <li>Maximum Continuous Temperature: 1000°C</li> <li>Chamber Dimensions: Vacuum-formed chamber with 50 mm diameter × 180 mm height</li> <li>Wire elements in high quality vacuum formed insulation ensure fast heat up, excellent temperature uniformity and short cool down times.</li> <li>Tube Reactor: Consists of two quartz tubes and a cap with ground-glass joints.</li> <li>External Tube: Equipped with a gas inlet at the top to direct CO₂ downwards for preheating before it flows upwards through the coke bed.</li> <li>Thermocouple Protection Tube: Positioned so that the thermocouple tip is 5mm below the fritted disc. The bottom of the protection tube and the gas inlet remain outside the furnace.</li> <li>Inner Reaction Tube: Fitted inside the external tube.</li> <li>Fritted Disc: Pore size of 250–500 mm, positioned so that the coke bed is located at the centre of the heated zone.</li> <li>Cap: Fitted to the top of the inner reaction tube and equipped with a gas outlet.</li> <li>Thermocouple: Type K, 3mm diameter, length of 250 mm.</li> <li>Temperature Controller: Eurotherm 3508P1 programmable controller with a multi-line display and storage for one program with up to 20 segments.</li> <li>A 5g coke sample (1–1.4 mm grain size) is exposed to CO₂ at 50 L/h for approximately 100 minutes at 1,000°C, and the resulting mass loss is measured.</li> <li>Pressure Regulation: Regulate the CO₂ gas pressure to 0.2 MPa and maintain a gas flow rate of 50 L/h.</li> <li>Power Supply: 230V - 1 Phase</li> <li>Energy rating: 1.0kW</li></ul>',
            'Features',
        ],
        [
            'Standard supply',
            '<ul><li>CO<sub>2</sub> Reactivity Test Furnace, 1 No. 2</li> <li>Instructions manual - 1 No.</li></ul>',
            'Supply',
        ],
        [
            'Optional features',
            '<ul><li>Multi-segment, multi-program storage controller</li></ul>',
            'Options',
        ],
    ],
    'send'     => ['The test and the standard you follow', 'Samples per day', 'Sample type', 'Power supply on site'],
    'related'  => [
        ['minimum-free-space-oven', 'assets/images/products/minimum-free-space-oven-iso.webp', 'MFSO', 'Minimum Free Space Oven, MFSO-ISO/MFSO-ASTM'],
        ['volatile-matter-furnace-VMF-ASTM-Series', 'assets/images/products/volatile-matter-furnace-VMF-ASTM-Series.webp', 'VMF/ASTM', 'Volatile Matter Furnaces - VMF/ASTM'],
        ['volatile-matter-furnace-VMF-ISO', 'assets/images/products/volatile-matter-furnace-VMF-ISO.webp', 'VMF/ISO', 'Volatile Matter Furnace, VMF/ISO'],
        ['free-swelling-index-furnace', 'assets/images/products/free-swelling-index-furnace.webp', 'FSI', 'Free Swelling Index Furnace, FSI'],
        ['gray-king-coke-test-furnace', 'assets/images/products/gray-king-coke-test-furnace.webp', 'GKF', 'Gray King Coke Test Furnace, GKF'],
        ['sulphur-chlorine-in-coal-and-coke', 'assets/images/products/sulphur-chlorine-in-coal-and-coke.webp', 'TSH12-CS and TSH14-CS', 'Sulphur &amp; Chlorine in Coal and Coke'],
    ],
];

require __DIR__ . '/includes/templates/product.php';
