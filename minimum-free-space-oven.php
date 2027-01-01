<?php
$page = [
    'title'       => 'Minimum Free Space Oven for Coal Moisture | Elite Furnaces',
    'description' => 'Minimum free space oven for moisture in coal and coke. MFSO-ISO dries in nitrogen, MFSO-ASTM in air. Preheated gas, 210&deg;C maximum. Request a quote.',
    'keywords'    => 'Minimum Free Space Ovens, laboratory ovens',
    'image'       => 'https://elitefurnaces.com/assets/images/products/minimum-free-space-oven-iso.webp',
];

require_once __DIR__ . '/includes/templates/parts.php';

$product = [
    'code'        => 'MFSO',
    'h1'          => 'Minimum Free Space Oven for Coal and Coke Moisture, MFSO',
    'intro'       => '<p>A minimum free space oven is a laboratory oven that measures moisture in coal and coke. It dries a small sample in a shallow chamber while preheated gas flows over it. The weight lost is the moisture.</p>
<p>These minimum free space ovens are manufactured and supplied by Elite Thermal Systems (Elite Furnaces), an ISO 9001:2015 certified UK furnace manufacturer. There are two versions. The MFSO-ISO dries in nitrogen, and the MFSO-ASTM dries in air. Older documents call this coal moisture oven the MFSU.</p>',
    'image'       => 'assets/images/products/minimum-free-space-oven-iso.webp',
    'crumbs'      => [
        './'                                   => 'Home',
        'advanced-coal-coke-testing-equipment' => 'Coal and Coke Testing',
    ],
    'facts'       => [
        'Maximum temperature' => '210&deg;C',
        'Volume'              => '2.5 litres',
        'Gas'                 => 'Nitrogen or air',
    ],
    'tables'      => [
        [
            'Minimum Free Space Oven Specifications',
            '<p>Both versions share the same chamber, size and power. The gas and the standards are what set them apart.</p>'
        . et_table(['Specification', 'MFSO-ISO and MFSO-ASTM'], [
            ['Maximum temperature', '210&deg;C'],
            ['Maximum continuous temperature', '210&deg;C'],
            ['Chamber (H x W x D)', '43 x 195 x 300 mm'],
            ['Volume', '2.5 litres'],
            ['Outside (H x W x D)', '210 x 465 x 548 mm (indicative)'],
            ['Power', '500 W'],
            ['Supply', '230 V, 1-phase'],
            ['Thermocouple', 'Type K'],
            ['Datasheet', '<a href="https://elitefurnaces.com/datasheets/minimum-free-space-oven-mfso-iso.pdf" target="_blank" rel="noopener">MFSO-ISO (PDF)</a>, <a href="https://elitefurnaces.com/datasheets/minimum-free-space-oven-mfso-astm.pdf" target="_blank" rel="noopener">MFSO-ASTM (PDF)</a>'],
        ]),
        ],
    ],
    'sections'    => [
        [
            'What Does Minimum Free Space Mean?',
            '<p>Minimum free space means the chamber is kept as small as is practical. With less empty space inside, the flowing gas can sweep the moisture away sooner. The name describes the inside of the oven. It does not mean the oven saves bench space.</p>
<p>The MFSO chamber is 43 mm high. An ordinary drying oven is much taller, because it is made to hold shelves and larger items. For that kind of work, see our <a href="general-purpose-ovens">laboratory ovens</a>.</p>',
            '',
        ],
        [
            'MFSO-ISO or MFSO-ASTM?',
            '<p>Choose the version by the standard your laboratory follows.</p>'
        . et_table(['Specification', 'MFSO-ISO', 'MFSO-ASTM'], [
            ['Gas', 'Moisture-free nitrogen', 'Air'],
            ['Hard coal', '<a href="https://www.iso.org/standard/62610.html" target="_blank" rel="noopener">ISO 11722</a>, 105 to 110&deg;C', '<a href="https://store.astm.org/d3173_d3173m-25.html" target="_blank" rel="noopener">ASTM D3173</a>, 105 to 110&deg;C'],
            ['Coke', '<a href="https://www.iso.org/standard/86497.html" target="_blank" rel="noopener">ISO 687</a>, 120 to 200&deg;C', 'Ask us'],
        ])
        . '<p>Standards change, so tell us which edition you work to. The MFSO has a limit of 210&deg;C, so it cannot run methods that dry coke at higher temperatures.</p>',
            '',
        ],
        [
            'How Does the Moisture Test Work?',
            '<p>The test dries a weighed sample until it stops losing weight. The main steps are:</p>
<ul>
<li><strong>Weigh</strong> the empty dish and its lid, add the sample and weigh again.</li>
<li><strong>Dry</strong> the uncovered sample in the oven, with nitrogen or air flowing over it.</li>
<li><strong>Cool</strong> the covered dish to room temperature in a desiccator or cooling vessel.</li>
<li><strong>Weigh</strong> the dish again.</li>
<li><strong>Repeat</strong> the drying if you need to check that the weight is steady.</li>
</ul>
<p>The weight lost, divided by the starting weight of the sample, gives the moisture. Your test standard sets the exact sample size, drying time and gas flow.</p>',
            'How it works',
        ],
        [
            'Standard Features',
            '<p>Every MFSO minimum free space oven has:</p>
<ul>
<li>an aluminium chamber that resists oxidation and corrosion and spreads the heat evenly</li>
<li>a preheating chamber that warms the gas before it reaches the samples</li>
<li>two flow meters, to check the gas flow and the seal of the chamber</li>
<li>a microprocessor PID temperature controller</li>
<li>an aluminium loading tray and a tray puller</li>
</ul>'
        . et_gallery([
            ['assets/images/products/mfso-sample-loading-tray.webp', 'Aluminium loading tray for the MFSO'],
        ]),
            '',
        ],
        [
            'Options',
            '<ul>
<li><strong>Crucibles with lids:</strong> silica or alumina, with lids that fit closely.</li>
<li><strong>Vacuum desiccator:</strong> has a gas inlet and a gas outlet.</li>
<li><strong>Mini-desiccator:</strong> a small cabinet with a gas inlet and outlet, which keeps dried samples free of moisture. See the <a href="https://elitefurnaces.com/datasheets/minimum-free-space-oven-mini-desiccator-with-gas-inlet.pdf" target="_blank" rel="noopener">mini-desiccator data sheet (PDF)</a>.</li>
<li><strong>Programmable controllers:</strong> store several programs, each with several steps.</li>
</ul>'
        . et_gallery([
            ['assets/images/products/msfo-crucibles-lids.webp', 'Crucibles with lids for the MFSO'],
        ]),
            'Options',
        ],
    ],
    'faq_heading' => 'FAQs &ndash; Minimum Free Space Oven',
    'faqs'        => [
        [
            'What Is a Minimum Free Space Oven Used For?',
            '<p>A minimum free space oven is used to measure moisture in small test samples of coal and coke. The result is needed to report other fuel tests, such as ash and volatile matter, on a dry basis. The oven has a shallow chamber and a steady flow of nitrogen or air.</p>',
        ],
        [
            'What Temperature Is Used to Dry Coal?',
            '<p>Coal is dried at 105 to 110&deg;C in the MFSO, for both the ISO and ASTM methods. Coke tested to ISO 687 is dried at 120 to 200&deg;C. The MFSO has a maximum of 210&deg;C, so it covers both ranges.</p>',
        ],
        [
            'Why Is Nitrogen Used?',
            '<p>Nitrogen is used because it does not react with the coal. Some coals take up oxygen when they are heated in air, and that adds weight and hides part of the moisture loss. Nitrogen keeps the oxygen away. It must also be dry, or it would add moisture back.</p>',
        ],
        [
            'Which Version Do I Need for ASTM D3173?',
            '<p>You need the MFSO-ASTM, which runs with a flow of air. The MFSO-ISO runs with nitrogen and is made for ISO 11722 and ISO 687. If your laboratory uses both ISO and ASTM methods, tell us before you order.</p>',
        ],
        [
            'Can the Same Oven Test Coke?',
            '<p>Yes, the MFSO-ISO can test coke as well as coal. ISO 687 dries coke at 120 to 200&deg;C, which is within the oven&rsquo;s 210&deg;C limit. If you test coke to ASTM D3173, ask us to check the method with you first.</p>',
        ],
    ],
    'send'        => ['The test and the standard you follow', 'Samples per day', 'Sample type', 'Power supply on site'],
    'related'     => [
        ['volatile-matter-furnace-VMF-ISO', 'assets/images/products/volatile-matter-furnace-VMF-ISO.webp', 'Volatile matter furnace, VMF/ISO', ''],
        ['volatile-matter-furnace-VMF-ASTM-Series', 'assets/images/products/volatile-matter-furnace-VMF-ASTM-Series.webp', 'Volatile matter furnace, VMF/ASTM', ''],
        ['thermo-gravimetric-analyser-et250', 'assets/images/products/thermo-gravimetric-analyser-et250.webp', 'TGA et250, for moisture, ash and volatile matter', ''],
        ['free-swelling-index-furnace', 'assets/images/products/free-swelling-index-furnace.webp', 'Free swelling index furnace, FSI', ''],
        ['gray-king-coke-test-furnace', 'assets/images/products/gray-king-coke-test-furnace.webp', 'Gray King coke test furnace, GKF', ''],
        ['co2-reactivity-test-furnace', 'assets/images/products/co2-reactivity-test-furnace.webp', 'CO2 reactivity test furnace', 'Tests how fast calcined petroleum coke reacts with carbon dioxide, to ISO 12981-1.'],
        ['sulphur-chlorine-in-coal-and-coke', 'assets/images/products/sulphur-chlorine-in-coal-and-coke.webp', 'Sulphur and chlorine furnaces for coal and coke', 'TSH12-CS and TSH14-CS tube furnaces for sulphur and chlorine content by high-temperature combustion.'],
    ],
];

require __DIR__ . '/includes/templates/product.php';
