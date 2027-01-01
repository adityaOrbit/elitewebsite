<?php
$page = [
    'title'       => 'Coal and Coke Testing Equipment | ISO, ASTM | Elite Furnaces',
    'description' => 'UK-made coal and coke testing equipment for laboratory analysis. Explore moisture ovens, volatile matter, swelling index, Gray-King, CO2 reactivity and ashing furnaces.',
    'keywords'    => 'Coal and Coke Testing provides fast, accurate ash analysis for coal samples. Ideal for labs, power plants, and mining to ensure fuel quality and efficiency.',
    'image'       => 'https://elitefurnaces.com/assets/images/products/volatile-matter-furnace-VMF-ISO.webp',
];

require_once __DIR__ . '/includes/templates/parts.php';

$category = [
    'name'          => 'Coal and Coke Testing Equipment',
    'h1'            => 'Coal and Coke Testing Equipment',
    'intro'         => '<p>Coal and coke testing equipment includes specialist laboratory ovens, furnaces and analysers used to determine the physical and chemical properties of solid fuels. These instruments measure moisture, volatile matter and ash content, assess the coking and swelling characteristics of coal, and evaluate the reactivity of coke. The results help laboratories assess fuel quality, suitability for industrial applications and compliance with recognised testing standards.</p>
<p>Elite Thermal Systems (Elite Furnaces) is a UK manufacturer of laboratory furnaces and ovens. Established in 1998, the company holds ISO 9001:2015 certification and supplies specialist thermal equipment to laboratories worldwide. Its coal and coke testing range includes instruments designed around recognised ISO, ASTM and national test methods, helping laboratories carry out consistent and repeatable fuel analysis.</p>',
    'image'         => 'assets/images/products/volatile-matter-furnace-VMF-ISO.webp',
    'crumbs'        => [
        './'               => 'Home',
        'furnace-products' => 'Products',
    ],
    'facts'         => [],
    'range_heading' => 'Coal Testing Equipment: Ovens and Furnaces',
    'cards'         => [
        [
            'minimum-free-space-oven',
            'assets/images/products/minimum-free-space-oven-iso.webp',
            'Minimum Free Space Oven, MFSO-ISO/MFSO-ASTM',
            'Moisture at 105&deg;C under nitrogen (ISO 687, ISO 11722) or air (ASTM D3173)',
            [
                'Maximum temperature' => '210&deg;C',
                'Volume'              => '2.5 litres',
                'Gas'                 => 'Nitrogen or air',
            ],
        ],
        [
            'volatile-matter-furnace-VMF-ISO',
            'assets/images/products/volatile-matter-furnace-VMF-ISO.webp',
            'Volatile Matter Furnace, VMF/ISO',
            'Volatile matter to ISO 562, up to 1100&deg;C',
            [
                'Maximum temperature'    => '1100&deg;C',
                'Continuous temperature' => '1050&deg;C',
                'Test method'            => 'ISO 562',
            ],
        ],
        [
            'volatile-matter-furnace-VMF-ASTM-Series',
            'assets/images/products/volatile-matter-furnace-VMF-ASTM-Series.webp',
            'Volatile Matter Furnace, VMF/ASTM',
            'Volatile matter to ASTM D3175, up to 1000&deg;C',
            [
                'Maximum temperature'  => '1000&deg;C',
                'Heat-up to 950&deg;C' => 'Under 20 minutes',
                'Test method'          => 'ASTM D3175',
            ],
        ],
        [
            'free-swelling-index-furnace',
            'assets/images/products/free-swelling-index-furnace.webp',
            'Free Swelling Index Furnace, FSI',
            'Crucible swelling number to ISO 501 and ASTM D720',
            [
                'Maximum temperature'    => '900&deg;C',
                'Continuous temperature' => '850&deg;C',
                'Loading'                => 'Top opening',
            ],
        ],
        [
            'gray-king-coke-test-furnace',
            'assets/images/products/gray-king-coke-test-furnace.webp',
            'Gray King Coke Test Furnace, GKF',
            'Caking properties to ISO 502, BS 1016-107.2 and AS 1038.12.2',
            [
                'Continuous temperature' => '600&deg;C',
                'Heating zones'          => 'Two',
                'Retort tubes'           => 'One or four',
            ],
        ],
        ['co2-reactivity-test-furnace', 'assets/images/products/co2-reactivity-test-furnace.webp', 'CO2 Reactivity Test Furnace, CRF/CO2', 'Tests how fast calcined petroleum coke reacts with carbon dioxide, to ISO 12981-1.', ['Maximum temperature' => '1000&deg;C', 'Chamber' => '50 mm diameter &times; 180 mm height']],
        ['sulphur-chlorine-in-coal-and-coke', 'assets/images/products/sulphur-chlorine-in-coal-and-coke.webp', 'Sulphur and Chlorine Tube Furnaces, TSH-CS', 'TSH12-CS and TSH14-CS tube furnaces for sulphur and chlorine content by high-temperature combustion.', ['Maximum temperature' => '1200 or 1400&deg;C', 'Heated length' => '180 or 300 mm']],
        [
            'precision-ashing-furnaces',
            'assets/images/products/ashing-furnaces.webp',
            'Ashing Furnaces, BMF11 and BSF12/A',
            'Ashing and loss on ignition to British and international standards',
            [
                'Maximum temperature' => '1100 or 1200&deg;C',
                'Chamber capacity'    => '3 to 45 litres',
            ],
        ],
    ],
    'sections'      => [
        [
            'Coal Testing vs Coke Testing: What Is the Difference?',
            '<p>Coal testing evaluates the properties of raw coal, including moisture, volatile matter, ash content and its ability to form coke. Coke testing focuses on the properties of the carbonised product, including moisture, ash, sulphur content and reactivity.</p>
<p>Some testing equipment can be used for both materials, while other instruments are designed for specific tests or sample types. The applicable ISO, ASTM or national standard determines the required testing procedure and equipment configuration.</p>',
        ],
        [
            'Which Coal or Coke Test Needs Which Instrument?',
            '<p>Each coal and coke analysis method follows a standard that fixes the temperature, time and equipment, so most tests need their own oven or furnace.</p>'
        . et_table(['Test', 'What it shows', 'Standards', 'Elite Thermal instrument'], [
            ['Moisture', 'Water content, which lowers calorific value and adds weight', 'ISO 11722, ASTM D3173 (coke: ISO 687)', 'Minimum free space oven (MFSO-ISO, MFSO-ASTM)'],
            ['Volatile matter', 'Gas released on heating without air; used to rank coal', 'ISO 562, ASTM D3175', 'Volatile matter furnace (VMF/ISO, VMF/ASTM)'],
            ['Free swelling index (crucible swelling number)', 'Whether a coal can form coke; the coke button is compared with standard profiles to give an index from 0 to 9 in steps of 0.5', 'ISO 501, ASTM D720', 'Free swelling index furnace (FSI)'],
            ['Gray-King coke type', 'Caking behaviour when the coal is carbonised', 'ISO 502, AS 1038.12.2, IS 1353', 'Gray King coke test furnace (GKF)'],
            ['CO2 reactivity', 'How fast calcined petroleum coke reacts with carbon dioxide', 'ISO 12981-1', 'CO2 reactivity test furnace (CRF/CO2)'],
            ['Sulphur (sulfur) and chlorine', 'Sulphur and chlorine content by combustion', 'High-temperature combustion methods', 'Sulphur and chlorine tube furnaces (TSH12-CS, TSH14-CS)'],
            ['Ash', 'Mineral residue left after burning', 'ISO 1171', 'Ashing furnaces (BMF11, BSF12/A) or a thermogravimetric analyser'],
            ['Proximate analysis', 'Moisture, volatile matter, ash and fixed carbon in one automated run', 'ASTM D7582', '<a href="advanced-thermo-gravimetric-analyzers">Thermogravimetric analyser (TGA)</a>'],
            ['Ash fusion temperatures', 'How the ash softens and melts; slagging risk in boilers', 'ISO 540, ASTM D1857, DIN 51730', '<a href="advanced-ash-fusion-testing">Ash fusion determinator</a>'],
        ]),
        ],
    ],
    'send'          => ['The test and the standard you follow', 'Samples per day', 'Sample type', 'Power supply on site'],
    'faq_heading'   => 'FAQs &ndash; Coal and Coke Testing Equipment',
    'faqs'          => [
        [
            'What Is Coal and Coke Testing Equipment?',
            '<p>Coal and coke testing equipment covers the laboratory ovens, furnaces and analysers that measure fuel quality: moisture, volatile matter, ash, swelling and coking behaviour, reactivity and ash fusion. Most instruments are built to a standard that fixes the test temperature, time and sample arrangement.</p>',
        ],
        [
            'What Equipment Does a Coal Testing Laboratory Need?',
            '<p>A coal testing laboratory usually needs a minimum free space oven for moisture, a volatile matter furnace, and an ashing furnace or thermogravimetric analyser for ash. Coking coal labs add a free swelling index furnace and a Gray-King furnace. Many labs also run a sulphur and chlorine tube furnace, an ash fusion determinator and a bomb calorimeter for calorific value. Elite Thermal supplies specialist coal analysis equipment covering these thermal testing requirements, excluding bomb calorimeters.</p>',
        ],
        [
            'Which Standards Apply to Coal and Coke Testing?',
            '<p>Each coal and coke test has its own ISO or ASTM standard. Coal moisture follows ISO 11722 or ASTM D3173, and coke moisture ISO 687. Volatile matter follows ISO 562 or ASTM D3175, and the swelling index ISO 501 or ASTM D720. ISO 502 covers the Gray-King test, ISO 1171 ash, and ISO 540 or ASTM D1857 ash fusion. Calcined petroleum coke reactivity to CO2 follows ISO 12981-1. Australian laboratories also use AS 1038.</p>',
        ],
        [
            'What Is Volatile Matter in Coal?',
            '<p>Volatile matter is the share of a coal&rsquo;s mass released as gas when it is heated without air. ISO 562 heats the sample at 900&deg;C for 7 minutes; ASTM D3175 at 950&deg;C for 7 minutes. High-volatile coals ignite easily. Low-volatile coals are harder to ignite, and low-volatile coking coals are valued in coking blends.</p>',
        ],
        [
            'Why Are There Separate ISO and ASTM Volatile Matter Furnaces?',
            '<p>ISO 562 and ASTM D3175 set different temperatures and sample arrangements. The Elite Thermal <a href="volatile-matter-furnace-VMF-ISO">VMF/ISO</a> is a chamber furnace built to ISO 562, with optional crucible racks of 4, 6 or 9 positions. The <a href="volatile-matter-furnace-VMF-ASTM-Series">VMF/ASTM</a> is a top-opening furnace built to ASTM D3175, with a single crucible on a wire holder.</p>',
        ],
        [
            'How Is Moisture in Coal Measured?',
            '<p>Moisture in the coal analysis sample is measured by drying it at 105&deg;C in a <a href="minimum-free-space-oven">minimum free space oven</a>, an oven with the smallest practical chamber volume. The Elite Thermal MFSO-ISO uses a flow of dry nitrogen, as ISO 11722 requires; the MFSO-ASTM uses air to ASTM D3173.</p>',
        ],
        [
            'Which Test Is Used for Petroleum Coke in Aluminium Production?',
            '<p>Calcined petroleum coke for aluminium anodes is tested for reactivity to carbon dioxide by the loss in mass method of ISO 12981-1. Elite Thermal makes the CRF/CO2 reactivity test furnace for this test.</p>',
        ],
        [
            'Does Elite Thermal Sell Coke Strength (CRI and CSR) Test Equipment?',
            '<p>Elite Thermal&rsquo;s laboratory coke testing equipment does not yet include drum, CRI (coke reactivity index) or CSR (coke strength after reaction) test equipment for blast-furnace coke.</p>',
        ],
    ],
];

require __DIR__ . '/includes/templates/category.php';
