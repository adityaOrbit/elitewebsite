<?php
$page = [
    'title'       => 'Sulphur &amp; Chlorine Furnace for Coal &amp; Coke | Elite Furnaces',
    'description' => 'Tube furnaces for sulphur and chlorine testing in coal and coke to BS 1016 Parts 6 &amp; 7, ASTM D3177 and ISO 351 &amp; 609. UK-built by Elite. Get a quote.',
    'keywords'    => 'Sulphur and Chlorine in Coal and Coke, TSH12-CS, TSH14-CS',
    'image'       => 'https://elitefurnaces.com/assets/images/products/sulphur-chlorine-in-coal-and-coke.webp',
];

require_once __DIR__ . '/includes/templates/parts.php';

$product = [
    'code'     => 'TSH12-CS and TSH14-CS',
    'h1'       => 'Sulphur &amp; Chlorine in Coal and Coke',
    'intro'    => '<p>These tubes furnaces are designed for Sulphur and Chlorine testing in accordance with BS 1016 Parts 6 &amp; 7, ASTM D 3177-75, and ISO 351 &amp; 609 standards. They are also suitable for a wide range of laboratory tube analysis applications.</p>',
    'image'    => 'assets/images/products/sulphur-chlorine-in-coal-and-coke.webp',
    'photo'    => 'assets/images/products/sulphur-chlorine-in-coal-and-coke-with-two-tube.webp',
    'crumbs'   => [
        './'                                   => 'Home',
        'advanced-coal-coke-testing-equipment' => 'Coal and Coke Testing',
    ],
    'facts'    => [
        'Maximum temperature' => '1200 or 1400&deg;C',
        'Heated length' => '180 or 300 mm',
        'Power' => '1.0 or 2.8 kW',
    ],
    'tables'   => [
        [
            'Technical details',
            ['Maximum Temperature (°C)', 'Power (kW)', 'Heated Length (mm)', 'Bore (mm)*'],
            [
                ['TSH12-CS/1', 'https://elitefurnaces.com/datasheets/tsh12-cs-1.pdf', '1200', '1.0', '300', '1×38'],
                ['TSH12-CS/2', 'https://elitefurnaces.com/datasheets/tsh12-cs-2.pdf', '1200', '1.0', '300', '2×38'],
                ['TSH14-CS/1', 'https://elitefurnaces.com/datasheets/tsh14-cs-1.pdf', '1400', '2.8', '180', '1×38'],
                ['TSH14-CS/2', 'https://elitefurnaces.com/datasheets/tsh14-cs-2.pdf', '1400', '2.8', '180', '2×38'],
            ],
        ],
    ],
    'note'     => '<p>* To accept 25mm bore work tubes.</p><p>Note: We also offer models equipped with an auxiliary heater for carbon and hydrogen content tests.</p>',
    'sections' => [
        [
            'Standard features',
            '<ul><li>This is a stylish bench-mounted furnace with integral controls mounted in its base.</li> <li>The combustion tubes are designed with both ends open, allowing easy manual loading of samples from the front and unloading from the rear.</li> <li>Work tubes are not included with the furnace and must be purchased separately, as they are essential accessories.</li> <li>High-quality, high-efficiency insulation ensures faster heating and cooling.</li> <li>Wire elements in high-quality vacuum-formed insulation ensure fast heat-up, excellent temperature uniformity and short cool-down times.</li> <li>High-end microprocessor PID temperature controller.</li></ul>',
            'Features',
        ],
        [
            'Optional features',
            '<ul><li>Work tubes of various materials, lengths and diameters for use in the furnace.</li> <li>Work tubes are available for containing atmospheres or protecting against process contaminants.</li> <li>A variety of triple-flange, gas-tight end seals for work tubes, allowing processing under vacuum or gas atmospheres.</li> <li>Multi-segment, multi-program storage controllers.</li> <li>Over-temperature protection controller.</li> <li>Thermal radiation plugs.</li></ul>',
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
        ['co2-reactivity-test-furnace', 'assets/images/products/co2-reactivity-test-furnace.webp', 'CRF/CO<sub>2</sub>', 'CO<sub>2</sub> Reactivity Test Furnace'],
    ],
];

require __DIR__ . '/includes/templates/product.php';
