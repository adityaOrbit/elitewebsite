<?php
$page = [
    'title'       => 'ASTM D3175 Volatile Matter Furnace | Elite Furnaces',
    'description' => 'ASTM D3175 volatile matter furnace for coal and coke. Reaches 950&deg;C in under 20 minutes, with Inconel crucible, lid and holder included. Request a quote.',
    'keywords'    => 'Volatile matter in coal, Volatile matter by top loading furnace',
    'image'       => 'https://elitefurnaces.com/assets/images/products/volatile-matter-furnace-VMF-ASTM-Series.webp',
];

require_once __DIR__ . '/includes/templates/parts.php';

$product = [
    'code'        => 'VMF/ASTM',
    'h1'          => 'Volatile Matter Furnace VMF/ASTM for ASTM D3175',
    'intro'       => '<p>An ASTM D3175 volatile matter furnace is a small vertical furnace that heats one covered crucible of coal or coke at 950&deg;C. The weight lost, less the moisture, is the volatile matter.</p>
<p>These ASTM D3175 volatile matter furnaces are manufactured and supplied by Elite Thermal Systems (Elite Furnaces), an ISO 9001:2015 certified UK furnace manufacturer. The VMF/ASTM is a bench-mounted, top opening furnace that heats from room temperature to 950&deg;C in under 20 minutes. If you test to ISO 562, choose the <a href="volatile-matter-furnace-VMF-ISO">VMF/ISO furnace</a>.</p>',
    'image'       => 'assets/images/products/volatile-matter-furnace-VMF-ASTM-Series.webp',
    'crumbs'      => [
        './'                                   => 'Home',
        'advanced-coal-coke-testing-equipment' => 'Coal and Coke Testing',
    ],
    'facts'       => [
        'Maximum temperature'  => '1000&deg;C',
        'Heat-up to 950&deg;C' => 'Under 20 minutes',
        'Test method'          => 'ASTM D3175',
    ],
    'tables'      => [
        [
            'VMF/ASTM Specifications',
            et_table(['Specification', 'VMF/ASTM'], [
            ['Maximum temperature', '1000&deg;C'],
            ['Maximum continuous temperature', '1000&deg;C'],
            ['Heat-up time', 'Under 20 minutes from room temperature to 950&deg;C'],
            ['Tube inside diameter', '50 mm'],
            ['Heated height', '140 mm'],
            ['Outside size (H x W x D)', '375 x 480 x 357 mm, without the furnace lid, cable gland or optional flow meter knob'],
            ['Thermocouple', 'Type N, in a metal sheath'],
            ['Power', '950 W'],
            ['Supply', '230 V, 1-phase, 50 Hz'],
            ['Datasheet', '<a href="https://elitefurnaces.com/datasheets/volatile-matter-furnace-vmf-astm.pdf" target="_blank" rel="noopener" aria-label="Volatile matter furnace VMF/ASTM datasheet, PDF">PDF</a>'],
        ]),
        ],
    ],
    'sections'    => [
        [
            'How Does the ASTM D3175 Test Work?',
            '<p>ASTM D3175 heats 1 g of ground coal or coke in a covered crucible for 7 minutes at 950&deg;C, with a tolerance of 20&deg;C either way. The main steps are:</p>
<ul>
<li><strong>Weigh</strong> the empty crucible and lid, then add the sample and weigh again.</li>
<li><strong>Close the crucible</strong> with a lid that fits well, to keep air out.</li>
<li><strong>Lower it</strong> into the 950&deg;C zone of the furnace on its wire holder.</li>
<li><strong>Check the lid</strong> once the fast release of gas has finished.</li>
<li><strong>Take it out</strong> after 7 minutes in total, and let it cool with the lid on. Cool coke in a desiccator.</li>
<li><strong>Weigh it</strong> as soon as it is cold. Work out the loss and take off the moisture.</li>
</ul>
<p>Some fuels throw out sparks when they are heated fast. The standard has a separate procedure for them.</p>
<p>These figures come from the 2020 edition. BSI lists <a href="https://knowledge.bsigroup.com/products/standard-test-method-for-volatile-matter-in-the-analysis-sample-of-coal-and-coke-6" target="_blank" rel="noopener">ASTM D3175-26</a> as current, so check them against the edition you work to.</p>
<h3>Which Crucible Should You Use?</h3>
<p>The VMF/ASTM comes with an Inconel crucible, which is a nickel-chromium alloy. ASTM D3175-20 treats platinum as the reference crucible, and requires it when the result is used to classify coal by rank. For other work, it allows nickel-chromium crucibles if they are heated at 500&deg;C for 4 hours before first use. Your laboratory must also check whether they give a different result from platinum, and correct for it.</p>',
            'How it works',
        ],
        [
            'Standard Features',
            '<p>The VMF/ASTM volatile matter furnace has:</p>
<ul>
<li>a top opening, so the crucible is lowered straight into the hot zone</li>
<li>a residual current device (RCD) to help protect the operator</li>
<li>vacuum-formed heating elements that spread the heat evenly</li>
<li>a metal-sheathed thermocouple that is protected from knocks and leaves the full tube width free</li>
<li>a microprocessor PID controller</li>
<li>insulation with low thermal mass</li>
</ul>',
            '',
        ],
        [
            'What Is Supplied, and Options',
            '<p>The furnace comes with the parts you need to hold and heat one sample.</p>'
        . et_table(['Supplied as standard', 'Options'], [
            ['VMF/ASTM furnace', 'Nitrogen port with a flow meter'],
            ['Inconel crucible and lid', 'Ceramic cooling block for hot crucibles'],
            ['Wire crucible holder', ''],
        ])
        . et_gallery([
            ['assets/images/products/vmf-astm-standard-model-instrument.webp', 'VMF/ASTM volatile matter furnace, standard model'],
            ['assets/images/products/vmf-Inconel-crucible-with-lid.webp', 'Inconel crucible with lid for the VMF/ASTM'],
            ['assets/images/products/vmf-Inconel-crucible-wire.webp', 'Inconel wire crucible holder'],
            ['assets/images/products/vmf-ceramic-cooling-block.webp', 'Ceramic cooling block for crucibles'],
        ]),
            'Options',
        ],
        [
            'VMF/ASTM or VMF/ISO?',
            '<p>Choose the VMF/ASTM if your results must follow ASTM D3175, and the VMF/ISO if they must follow ISO 562. The ISO test runs at 900&deg;C, and the VMF/ISO takes a rack of up to 9 crucibles. The <a href="volatile-matter-furnace-VMF-ISO">VMF/ISO page</a> compares the two methods in a table.</p>',
            '',
        ],
    ],
    'faq_heading' => 'FAQs &ndash; ASTM D3175 Volatile Matter Furnace',
    'faqs'        => [
        [
            'What Does ASTM D3175 Measure?',
            '<p>ASTM D3175 measures the volatile matter in coal and coke. That is the weight lost as gas and vapour when a covered sample is heated, not counting moisture. The result helps to show how a coal will burn and how much coke it will give. It is also used to rank coal, which needs a platinum crucible.</p>',
        ],
        [
            'What Temperature Does ASTM D3175 Use?',
            '<p>ASTM D3175 uses 950&deg;C, plus or minus 20&deg;C, for 7 minutes. The VMF/ASTM has a maximum and continuous limit of 1000&deg;C, so it can hold the test temperature all day.</p>',
        ],
        [
            'How Long Does the Furnace Take to Heat Up?',
            '<p>The VMF/ASTM heats from room temperature to 950&deg;C in under 20 minutes. After that it can stay at temperature between samples.</p>',
        ],
        [
            'What Comes With the Furnace?',
            '<p>The VMF/ASTM comes with one Inconel crucible, its lid and a wire crucible holder. A ceramic cooling block and a nitrogen port with a flow meter are options.</p>',
        ],
        [
            'When Do I Need the Nitrogen Port?',
            '<p>Order the nitrogen port if your own test method calls for nitrogen in the furnace. The gas helps to keep air away from the sample, and the flow meter lets you set the flow. In ASTM D3175, the close-fitting lid is what keeps air out of the crucible.</p>',
        ],
    ],
    'send'        => ['The test and the standard you follow', 'Samples per day', 'Sample type', 'Power supply on site'],
    'related'     => [
        ['free-swelling-index-furnace', 'assets/images/products/free-swelling-index-furnace.webp', 'Free swelling index furnace, FSI', ''],
        ['minimum-free-space-oven', 'assets/images/products/minimum-free-space-oven-iso.webp', 'Minimum free space oven, MFSO', ''],
        ['gray-king-coke-test-furnace', 'assets/images/products/gray-king-coke-test-furnace.webp', 'Gray King coke test furnace, GKF', ''],
        ['co2-reactivity-test-furnace', 'assets/images/products/co2-reactivity-test-furnace.webp', 'CO2 reactivity test furnace', 'Tests how fast calcined petroleum coke reacts with carbon dioxide, to ISO 12981-1.'],
        ['sulphur-chlorine-in-coal-and-coke', 'assets/images/products/sulphur-chlorine-in-coal-and-coke.webp', 'Sulphur and chlorine furnaces for coal and coke', 'TSH12-CS and TSH14-CS tube furnaces for sulphur and chlorine content by high-temperature combustion.'],
        ['advanced-thermo-gravimetric-analyzers', 'assets/images/products/thermo-gravimetric-analyser.webp', 'Thermogravimetric analysers', ''],
    ],
];

require __DIR__ . '/includes/templates/product.php';
