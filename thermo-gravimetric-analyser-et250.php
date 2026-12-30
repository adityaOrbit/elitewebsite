<?php
$page = [
    'title'       => 'TGA et250 Automatic Proximate Analyser | Elite Furnaces',
    'description' => 'TGA et250 measures moisture, ash, volatile matter, fixed carbon and LOI at up to 1100&deg;C. Choose 11, 19 or 23 samples per run. Request a quote.',
    'keywords'    => 'Thermogravimetric analysis, moisture determinator, volatile matter determinator. Thermal Analyser, ash analysis, VM analysis, volatile mater analysis, loss on ignition, TGA test, Thermogravimetric analysers, TGA et250',
    'image'       => 'https://elitefurnaces.com/assets/images/products/thermo-gravimetric-analyser-et250.webp',
];

require_once __DIR__ . '/includes/templates/parts.php';

$product = [
    'code'        => 'TGA et250',
    'h1'          => 'TGA et250 Thermogravimetric Analyser',
    'intro'       => '<p>The TGA et250 is an automatic proximate analyser that heats and weighs a batch of samples in one instrument. It measures moisture, ash, volatile matter, fixed carbon and loss on ignition (LOI) at up to 1100&deg;C.</p>
<p>The TGA et250 is manufactured and supplied by Elite Thermal Systems (Elite Furnaces), an ISO 9001:2015 certified UK furnace manufacturer. It is a macro TGA, which means it takes samples in grams, not milligrams. It has a single carousel, and the crucible lids are handled by hand. To compare models and see the test standards, read about our <a href="advanced-thermo-gravimetric-analyzers">thermogravimetric analysers</a>.</p>',
    'image'       => 'assets/images/products/thermo-gravimetric-analyser-et250.webp',
    'crumbs'      => [
        './'                                    => 'Home',
        'advanced-thermal-analyzers'            => 'Thermal Analysers',
        'advanced-thermo-gravimetric-analyzers' => 'TGA',
    ],
    'facts'       => [
        'Maximum temperature' => '1100&deg;C',
        'Samples per run'     => '11, 19 or 23',
        'Balance resolution'  => '0.1 mg',
    ],
    'tables'      => [
        [
            'TGA et250 Specifications',
            et_table(['Specification', 'TGA et250'], [
            ['Temperature range', 'Programmable from ambient to 1100&deg;C'],
            ['Temperature control and stability', '&plusmn;2&deg;C or &plusmn;2% of set point'],
            ['Ramp rate', 'Programmable, up to 50&deg;C per minute'],
            ['Balance', 'Built in, 0.0001 g (0.1 mg) resolution'],
            ['Weighing precision', '0.02% relative standard deviation (RSD), on inert samples'],
            ['Thermocouples', '2 as standard: one for the furnace, one for the samples'],
            ['Crucible lids', 'Handled by hand'],
            ['Size (H x W x L)', '605 x 665 x 705 mm'],
            ['Weight', 'About 150 kg'],
            ['Datasheet', '<a href="https://elitefurnaces.com/datasheets/tga-et250-12.pdf" target="_blank" rel="noopener">et250, 12 positions (PDF)</a>, <a href="https://elitefurnaces.com/datasheets/tga-et250-20.pdf" target="_blank" rel="noopener">et250, 20 positions (PDF)</a>, <a href="https://elitefurnaces.com/datasheets/tga-et250-24.pdf" target="_blank" rel="noopener">et250, 24 positions (PDF)</a>'],
        ]),
        ],
    ],
    'sections'    => [
        [
            'Which Carousel Do You Need?',
            '<p>Choose the carousel by sample type. Light, bulky samples need larger crucibles, and dense samples need less space. One position in each carousel holds the reference crucible.</p>'
        . et_table(['Carousel', 'Samples per run', 'Sample size', 'Typical samples'], [
            ['12 positions', '11, plus 1 reference', 'Up to 15 g', 'Food, animal feed, cereals'],
            ['20 positions', '19, plus 1 reference', 'Up to 10 g', 'Coal, coke, biomass, solid recovered fuel'],
            ['24 positions', '23, plus 1 reference', 'Up to 2 g', 'Minerals, cement'],
        ])
        . '<p>The sample size you can use depends on the material. Each carousel comes in metal or ceramic.</p>',
            '',
        ],
        [
            'What Your Laboratory Needs to Provide',
            '<p>The TGA et250 needs a 32 A supply, three gases, an external exhaust and a Windows PC. Check these before you order, and ask us whether to include the PC in your quote.</p>'
        . et_table(['Specification', 'What the TGA et250 needs'], [
            ['Power', '230 V (&plusmn;10%), single-phase, 50/60 Hz, 32 A'],
            ['Oxygen', '2 to 3 bar, 99.5% pure'],
            ['Nitrogen', '2 to 3 bar, 99.5% pure'],
            ['Compressed air', '3 to 4 bar, free of oil and water'],
            ['Gas flow', 'Programmable, up to 10 litres per minute'],
            ['Exhaust', 'A vent to an external exhaust, with a duct of 80 mm outside diameter'],
            ['Room', '15 to 35&deg;C, 20 to 80% humidity, no condensation'],
            ['PC', 'Intel Core i7 or better, 16 GB RAM, 256 GB SSD, Windows'],
        ])
        . '<p><strong>Moisture-only work.</strong> A passive connection to a 3-inch duct is acceptable if the furnace stays at or below 150&deg;C. The external exhaust must also be less than 3 metres away. For all other work, ask us about the <a href="https://elitefurnaces.com/datasheets/blower.pdf" target="_blank" rel="noopener">external blower (PDF)</a>.</p>',
            '',
        ],
        [
            'How Does the TGA et250 Run a Test?',
            '<p>The TGA et250 weighs each crucible again and again while the furnace follows your program. The operator loads the samples, and the software records the results.</p>
<ul>
<li><strong>Set the method.</strong> Choose the temperatures, ramp rates and gases for your test.</li>
<li><strong>Load the carousel.</strong> Place the crucibles and samples, and leave the reference crucible in its position. If your method needs lids, the operator handles them by hand.</li>
<li><strong>Heat and weigh.</strong> The carousel turns, lifts and lowers to put each crucible on the built-in balance. A motor turns it and compressed air moves it up and down.</li>
<li><strong>Read the results.</strong> The software works out moisture, volatile matter and LOI from the weight lost, and ash from the weight that remains. Fixed carbon is what remains after moisture, volatile matter and ash are taken away from 100%.</li>
</ul>',
            'How it works',
        ],
        [
            'TGA et250 or TGA et500?',
            '<p>Choose the TGA et250 for routine moisture, ash and LOI tests, and for bulky food and feed samples. Choose the <a href="thermo-gravimetric-analyser-et500">TGA et500</a> if volatile matter is part of your daily work. The et500 has two carousels and places the crucible lids itself.</p>
<p>If you only test moisture in coal or coke, a <a href="minimum-free-space-oven">minimum free space oven</a> may be all you need. For other fuel tests, see our <a href="advanced-coal-coke-testing-equipment">coal and coke testing equipment</a>.</p>',
            '',
        ],
        [
            'TGA et250D: Two Analysers, One PC',
            '<p>The TGA et250D is a dual system with two separate TGA et250 analysers and one PC. It has 24, 40 or 48 positions in total. Each analyser needs its own 32 A supply.</p>
<p><strong>Data sheets (PDF):</strong> <a href="https://elitefurnaces.com/datasheets/tga-et250D-24.pdf" target="_blank" rel="noopener">et250D, 24 positions</a>, <a href="https://elitefurnaces.com/datasheets/tga-et250D-40.pdf" target="_blank" rel="noopener">et250D, 40 positions</a>, <a href="https://elitefurnaces.com/datasheets/tga-et250D-48.pdf" target="_blank" rel="noopener">et250D, 48 positions</a></p>',
            '',
        ],
        [
            'Options and Consumables',
            '<p>Two options must be chosen when you order, because they are fitted or set up with the analyser:</p>
<ul>
<li><strong>Third and fourth thermocouples.</strong> One reads the lower furnace. The other is for checking and calibrating the temperature. Both are fitted at the factory.</li>
<li><strong>Electronic flow controller.</strong> It sets the flow of oxygen, nitrogen and compressed air automatically.</li>
</ul>'
        . et_table(['Item', 'Part number'], [
            ['TGA et250, single analyser', 'TGA et250'],
            ['TGA et250D, two analysers', 'TGA et250D'],
            ['Ceramic crucibles', 'et100-146'],
            ['Ceramic carousel for crucibles, 20 positions', 'et107-373'],
            ['Ceramic carousel for covers, 20 positions', 'et107-321'],
            ['Metal carousel for crucibles, 20 positions', 'et112-255'],
            ['Metal carousel for covers, 20 positions', 'et112-254'],
        ]),
            'Options',
        ],
    ],
    'faq_heading' => 'FAQs &ndash; TGA et250',
    'faqs'        => [
        [
            'What Does the TGA et250 Measure?',
            '<p>The TGA et250 measures moisture, ash, volatile matter, fixed carbon and loss on ignition. It does this by heating a sample and recording how its weight changes. It works with organic, inorganic and synthetic materials, such as coal, biomass, cement, minerals and food.</p>',
        ],
        [
            'How Many Samples Can the TGA et250 Run at Once?',
            '<p>The TGA et250 runs 11, 19 or 23 samples at once, plus one reference crucible. The number depends on whether you choose the 12, 20 or 24-position carousel. The dual et250D system has two analysers, so it doubles these figures.</p>',
        ],
        [
            'How Large Can Each Sample Be?',
            '<p>Each sample can be up to 15 g on the 12-position carousel, 10 g on the 20-position carousel and 2 g on the 24-position carousel. The right amount depends on the material and on the test method you follow.</p>',
        ],
        [
            'Does the TGA et250 Need to Be Vented?',
            '<p>Yes. The TGA et250 must be vented to an external exhaust, using an 80 mm duct. There is a simpler passive connection for moisture-only work at up to 150&deg;C, if the exhaust is less than 3 metres away.</p>',
        ],
        [
            'What Gases Does the TGA et250 Need?',
            '<p>The TGA et250 uses oxygen, nitrogen and compressed air. Oxygen and nitrogen must be 99.5% pure and supplied at 2 to 3 bar. Compressed air must be free of oil and water and supplied at 3 to 4 bar.</p>',
        ],
        [
            'Does the TGA et250 Place the Crucible Lids Itself?',
            '<p>No. The TGA et250 runs the analysis automatically, but the crucible lids are handled by hand. If you test volatile matter often, look at the TGA et500, which places and removes the lids itself.</p>',
        ],
    ],
    'send'        => ['The test and the standard you follow', 'Samples per day', 'Sample type', 'Power supply on site'],
    'related'     => [
        ['thermo-gravimetric-analyser-et500', 'assets/images/products/thermogravimetric-analyser-et500.webp', 'TGA et500', ''],
    ],
];

require __DIR__ . '/includes/templates/product.php';
