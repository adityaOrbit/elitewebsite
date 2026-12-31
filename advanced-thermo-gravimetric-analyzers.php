<?php
$page = [
    'title'       => 'Thermogravimetric Analyser (Macro TGA) | Elite Furnaces',
    'description' => 'Thermogravimetric analyser for moisture, volatile matter, ash, fixed carbon and LOI testing in coal, biomass, cement and food. Analyse up to 23 samples per run. Request a quote.',
    'keywords'    => 'Thermo-gravimetric analyzer, Elite Furnaces, Weight loss measurements, Thermal analysis equipment',
    'image'       => 'https://elitefurnaces.com/assets/images/products/thermo-gravimetric-analyser.webp',
];

require_once __DIR__ . '/includes/templates/parts.php';

$category = [
    'name'          => 'Thermogravimetric Analysers',
    'h1'            => 'Thermogravimetric Analyser (TGA)',
    'intro'         => '<p>A thermogravimetric analyser (TGA) is a laboratory instrument that measures how a sample&rsquo;s mass changes as it is heated in a controlled atmosphere. Elite Thermal Systems (Elite Furnaces) supplies two macro TGAs, the TGA et250 and TGA et500. Both measure moisture, volatile matter, ash, fixed carbon and loss on ignition (LOI).</p>
<p>Each analyser tests up to 23 samples plus a reference in one run, with samples of up to 10 g and a furnace programmable up to 1100&deg;C. Laboratories use them for <a href="advanced-coal-coke-testing-equipment">coal and coke testing</a>, biomass, cement, minerals, food and animal feed. The analysers combine controlled heating and automated weighing for moisture, volatile matter and ash testing, helping laboratories reduce the need for separate equipment such as drying ovens, muffle furnaces and balances for these procedures.</p>',
    'image'         => 'assets/images/products/thermo-gravimetric-analyser.webp',
    'crumbs'        => [
        './'                         => 'Home',
        'advanced-thermal-analyzers' => 'Thermal Analysers',
    ],
    'facts'         => [
        'Maximum temperature' => '1100&deg;C',
        'Samples per run'     => 'Up to 23',
        'Balance resolution'  => '0.1 mg',
    ],
    'range_heading' => 'Our Thermogravimetric Analysers',
    'cards'         => [
        [
            'thermo-gravimetric-analyser-et250',
            'assets/images/products/thermo-gravimetric-analyser-et250.webp',
            'TGA et250',
            'The TGA et250 is a single-carousel macro TGA with manual crucible lid handling, built for routine laboratory testing.',
            [
                'Maximum furnace temperature' => '1100&deg;C',
                'Carousels'           => '1',
                'Samples per run'     => '11, 19 or 23, plus 1 reference',
                'Results'             => 'moisture, volatile matter, ash, fixed carbon and LOI, as&nbsp;%',
                'Lid handling'        => 'manual',
            ],
        ],
        [
            'thermo-gravimetric-analyser-et500',
            'assets/images/products/thermogravimetric-analyser-et500.webp',
            'TGA et500',
            'The TGA et500 is a dual-carousel macro TGA that places and removes crucible lids automatically, built for precise volatile matter testing.',
            [
                'Maximum furnace temperature' => '1100&deg;C',
                'Carousels'           => '2',
                'Samples per run'     => '19 or 23, plus 1 reference',
                'Results'             => 'moisture, volatile matter, ash, fixed carbon and LOI, as&nbsp;%',
                'Lid handling'        => 'automatic',
            ],
        ],
    ],
    'sections'      => [
        [
            'TGA et250 or TGA et500?',
            '<p>Choose the TGA et250 for routine moisture, ash and LOI testing, and for bulky food and feed samples. Choose the TGA et500 for coal and coke testing where automated crucible lid handling is important for volatile matter determination. Its dual-carousel design places and removes crucible lids automatically during the analysis.</p>'
        . et_table(['Specification', 'TGA et250', 'TGA et500'], [
            ['Crucible lids', 'Placed by hand', 'Placed and removed automatically inside the furnace'],
            ['Carousel positions', '12, 20 or 24', '20 or 24'],
            ['Thermocouples', '2 as standard, up to 4 as a factory option', '4'],
            ['Dual system (two analysers, one PC)', 'et250D: 24, 40 or 48 positions', 'et500D: 40 or 48 positions'],
            ['Best for', 'Routine moisture, ash and LOI; bulky food and feed samples', 'Volatile matter in coal and coke; fuel laboratories that want lid handling automated'],
        ])
        . '<h3>Which Carousel Suits Your Sample?</h3>
<p>The appropriate carousel depends on sample characteristics, crucible capacity and the requirements of the test method. Elite Thermal offers different carousel configurations to accommodate bulky, low-density materials and smaller, denser samples.</p>'
        . et_table(['Carousel', 'Built for', 'Typical samples'], [
            ['12 positions (et250 only)', 'Large crucibles for bulky, low-density samples', 'Flour, cereals, food, feed, biomass'],
            ['20 positions', 'General-purpose fuel testing', 'Coal, coke, biomass, solid recovered fuel (SRF) and refuse-derived fuel (RDF), petroleum coke'],
            ['24 positions', 'Small crucibles for dense samples and the most samples per run', 'Minerals, cement, clinker, graphite, inorganic powders'],
        ]),
        ],
        [
            'Macro TGA vs Micro TGA: What\'s the Difference?',
            '<p>A macro TGA tests gram-sized samples in batches, which suits routine quality control. A micro TGA tests a few milligrams at a time, which suits research into decomposition and thermal stability. The TGA et250 and TGA et500 are both macro TGAs.</p>'
        . et_table(['Specification', 'Macro TGA', 'Micro TGA'], [
            ['Sample size', 'Up to 10 g (et250 and et500)', 'Usually a few milligrams'],
            ['Samples', 'Up to 23 plus a reference in one run', 'Measured one at a time'],
            ['Main use', 'Moisture, volatile matter, ash, fixed carbon and LOI', 'Decomposition, thermal stability, reaction studies'],
            ['Typical user', 'Fuel, cement, mineral and food laboratories', 'Materials and polymer research'],
        ]),
        ],
        [
            'Applications: What Is Thermogravimetric Analysis Used For?',
            '<p>Macro thermogravimetric analysis is used to measure moisture, volatile matter, ash and loss on ignition in solid materials. The table shows the main applications of the TGA et250 and TGA et500.</p>'
        . et_table(['Industry', 'Typical samples', 'What is measured', 'Carousel'], [
            ['Coal and coke', 'Coal, coke, petroleum coke', 'Moisture, volatile matter, ash, fixed carbon', '20'],
            ['Biomass and waste fuels', 'Biomass, SRF, RDF', 'Moisture, volatile matter, ash', '12 or 20'],
            ['Cement and building materials', 'Cement, clinker, raw meal', 'Loss on ignition', '24'],
            ['Minerals and ores', 'Ores, graphite, inorganic powders', 'Loss on ignition', '24'],
            ['Food and feed', 'Flour, cereals, bran, animal feed', 'Moisture, ash', '12 (et250)'],
        ])
        . '<p>The TGA et250 and TGA et500 can also test gypsum, hydrated lime, soil and fertiliser. Tell us about your material and we will suggest a carousel. To test how fuel ash melts, see the <a href="ash-fusion-analyzer">ash fusion analyser</a>.</p>',
        ],
        [
            'How Does a Macro TGA Work?',
            '<p>A macro TGA heats a carousel of crucibles in one furnace and weighs each crucible repeatedly through the run. The mass lost at each stage gives one result. The test method sets the temperatures, hold times and gases.</p>
<ul>
<li><strong>Moisture:</strong> samples dry until their mass is constant.</li>
<li><strong>Volatile matter:</strong> the crucibles are covered and heated further under an inert atmosphere, such as nitrogen, to determine the mass lost through the release of volatile components while minimising oxidation of the sample.</li>
<li><strong>Ash:</strong> the lids come off and the gas switches to air or oxygen. The remaining carbon burns away and leaves the ash, as it would in an <a href="precision-ashing-furnaces">ashing furnace</a>.</li>
<li><strong>Fixed carbon:</strong> Fixed carbon: calculated by difference from moisture, volatile matter and ash, with all values expressed on the same analytical basis.</li>
</ul>',
        ],
        [
            'Key Features and Specifications',
            '<p>The TGA et250 and TGA et500 share the same core analytical specifications, including a programmable furnace temperature up to 1100&deg;C and an integrated balance with 0.1 mg resolution. The balance is thermally isolated from the furnace and has built-in automatic calibration. The software includes 10 ASTM and ISO coal methods, with room for 16 custom methods. An optional mass flow controller adjusts the gas flow from the software.</p>'
        . et_table(['Specification', 'TGA et250 and TGA et500'], [
            ['Temperature range', 'Programmable from ambient to 1100&deg;C'],
            ['Ramp rate', '10 to 50&deg;C per minute'],
            ['Temperature control', '&plusmn;2&deg;C or &plusmn;2% of set point'],
            ['Balance resolution', '0.0001 g (0.1 mg)'],
            ['Weighing precision', '0.02% relative standard deviation (RSD) on inert samples'],
            ['Sample size', 'Up to 10 g, depending on the sample'],
            ['Carousel material', 'Metal or ceramic'],
            ['Power supply', '230 V, single phase, 50/60 Hz, 32 A'],
        ]),
        ],
        [
            'Which Standards Do the TGA et250 and et500 Follow?',
            '<p>The TGA et250 and TGA et500 are designed to support a range of ASTM, ISO and DIN test methods for solid fuels, minerals, biomass and cement. Method suitability depends on the sample type, instrument configuration and test conditions.</p>'
        . et_table(['Standard', 'Material', 'What it covers'], [
            ['ASTM D7582', 'Coal and coke', 'Proximate analysis by macro TGA'],
            ['ISO 11722', 'Hard coal', 'Moisture, by drying in nitrogen'],
            ['ISO 562', 'Hard coal and coke', 'Volatile matter'],
            ['ISO 1171', 'Solid mineral fuels', 'Ash'],
            ['DIN 51718', 'Solid fuels', 'Water content and moisture'],
            ['DIN 51719', 'Solid mineral fuels', 'Ash'],
            ['ASTM D7348', 'Solid combustion residues', 'Loss on ignition'],
            ['ASTM E1755', 'Biomass', 'Ash'],
            ['ASTM C114', 'Hydraulic cement', 'Loss on ignition'],
            ['ISO/TR 18230', 'Non-oxidised iron ores', 'Loss on ignition'],
            ['ISO 806', 'Aluminium oxide', 'Loss of mass at 300&deg;C and 1000&deg;C'],
        ])
        . '<p>For food and cereals, the 12-position carousel gives the larger sample surface area referred to in ISO 712-1 and ISO 2171. If your method is not listed, ask us before you order.</p>',
        ],
    ],
    'send'          => ['The test and the standard you follow', 'Samples per day', 'Sample type', 'Power supply on site'],
    'faq_heading'   => 'FAQs: Thermogravimetric Analysers',
    'faqs'          => [
        [
            'What Thermogravimetric Analysers Does Elite Thermal Offer?',
            '<p>Elite Thermal offers two macro thermogravimetric analysers. The TGA et250 has one carousel with 12, 20 or 24 positions and manual lid handling. The TGA et500 has two carousels with 20 or 24 positions and automatic lid handling.</p>',
        ],
        [
            'How Many Samples Can a TGA et250 or et500 Analyse at Once?',
            '<p>The TGA et250 and TGA et500 analyse up to 23 samples plus 1 reference in one run. The 20-position carousel takes 19 samples and the 24-position carousel takes 23. The 12-position carousel, available on the et250 only, takes 11.</p>',
        ],
        [
            'What Is Proximate Analysis?',
            '<p>Proximate analysis measures four fractions of a solid fuel: moisture, volatile matter, ash and fixed carbon. Laboratories use it to grade coal, coke and biomass. A macro TGA measures the first three in one automated run and calculates fixed carbon by difference.</p>',
        ],
        [
            'How Much Does a TGA Analyser Cost?',
            '<p>The price of a thermogravimetric analyser depends on the model, the number of carousel positions, the carousel material and the options. The TGA et250 has a single carousel with manual lids, and the TGA et500 has two carousels with automatic lids. Options include extra thermocouples for the et250 and a mass flow controller. Tell us your sample types and daily sample count for a quote.</p>',
        ],
    ],
];

require __DIR__ . '/includes/templates/category.php';
