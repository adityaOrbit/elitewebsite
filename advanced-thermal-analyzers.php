<?php
$page = [
    'title'       => 'Thermal Analysers: TGA &amp; Ash Fusion | Elite Furnaces',
    'description' => 'Explore laboratory thermal analysers for coal, coke, biomass and mineral testing. UK-made TGA systems to 1100&deg;C and ash fusion determinators to 1700&deg;C.',
    'keywords'    => 'Thermal analyzers, Elite Furnaces, Accurate thermal analysis, Reliable thermal analyzers, Industrial and laboratory thermal analysis',
    'image'       => 'https://elitefurnaces.com/assets/images/products/thermo-gravimetric-analyser.webp',
];

require_once __DIR__ . '/includes/templates/parts.php';

$category = [
    'name'          => 'Thermal Analysers',
    'h1'            => 'Thermal Analysers for Coal, Fuel and Mineral Testing',
    'intro'         => '<p>A thermal analyser measures changes in a sample\'s properties under a controlled temperature programme. Elite Thermal manufactures laboratory thermal analysis equipment for coal, coke, biomass, cement and mineral testing.</p>
<p>Its range includes macro thermogravimetric analysers (TGA) for measuring moisture, volatile matter and ash, and ash fusion determinators for measuring ash deformation, softening and flow temperatures. Elite Thermal also supplies multi-tube pre-heat furnaces for laboratory sample preparation.</p>
<p>Based in the UK, Elite Thermal is an ISO 9001:2015-certified furnace manufacturer with experience dating back to 1998. Its equipment supports testing to recognised ASTM, ISO, DIN and CEN methods.</p>',
    'image'         => 'assets/images/products/thermo-gravimetric-analyser.webp',
    'crumbs'        => [
        './'               => 'Home',
        'furnace-products' => 'Products',
    ],
    'facts'         => [],
    'range_heading' => 'Thermal Analysers and Pre-Heat Furnace from Elite Thermal',
    'cards'         => [
        [
            'advanced-thermo-gravimetric-analyzers',
            'assets/images/products/thermo-gravimetric-analyser.webp',
            'Thermogravimetric Analysers (TGA)',
            '',
            [
                'Maximum temperature' => '1100&deg;C',
                'Samples per run'     => 'Up to 23',
            ],
        ],
        [
            'advanced-ash-fusion-testing',
            'assets/images/products/ash-fusion-determinators.webp',
            'Ash Fusion Determinators (AFT)',
            '',
            [
                'Maximum temperature' => '1600 or 1700&deg;C',
                'Samples per batch'   => 'Up to 6',
            ],
        ],
        [
            'advanced-multi-tube-furnaces',
            'assets/images/products/multi-tube-furnace.webp',
            'Multi-Tube Pre-Heat Furnace (TMTH14)',
            '',
            [
                'Maximum temperature' => '1400&deg;C',
                'Tube diameter'       => '50 mm',
                'Work tubes'          => 'Two or four',
            ],
        ],
    ],
    'sections'      => [
        [
            'Thermal Analyser Specifications',
            et_table(['Model', 'Max temperature', 'Samples per run', 'Key spec'], [
            ['<a href="thermo-gravimetric-analyser-et250">TGA et250</a>', '1100&deg;C', 'Up to 23 samples plus a reference, 10 g each (12-, 20- or 24-position carousel)', 'Balance reading to 0.1 mg weighs every sample throughout the run; manual crucible lid handling'],
            ['<a href="thermo-gravimetric-analyser-et500">TGA et500</a>', '1100&deg;C', 'Up to 23 samples plus a reference, 10 g each (20- or 24-position carousel)', 'Balance reading to 0.1 mg; places and removes crucible lids automatically'],
            ['Dual TGA systems (et250D, et500D)', '1100&deg;C', 'Up to 48 crucible positions in total', 'Two analysers run from one PC'],
            ['<a href="ash-fusion-determinator-eatc16">EATC16 series ash fusion determinator</a>', '1600&deg;C', 'Up to 6 ash samples per batch', 'Initial deformation, softening, hemisphere and flow temperatures (IDT, ST, HT, FT); oxidising or reducing atmosphere; typical cycle about 4 hours, depending on ramp rate and temperature range'],
            ['<a href="ash-fusion-determinator-eatc17">EATC17 ash fusion determinator</a>', '1700&deg;C', 'Up to 6 ash samples per batch', 'Same four temperatures and atmospheres as the EATC16 series'],
            ['<a href="advanced-multi-tube-furnaces">TMTH14 multi-tube pre-heat furnace</a>', '1400&deg;C (continuous 600&deg;C to 1350&deg;C)', 'Two or four 50 mm work tubes (ordered separately)', 'Bakes crucibles, samples and fluxes before analysis to lower blank values'],
        ]),
        ],
        [
            'Which Thermal Analyser for Which Test?',
            '<p>Use a thermogravimetric analyser (TGA) for moisture, volatile matter, ash, fixed carbon and loss on ignition. Use an ash fusion determinator for the temperatures at which fuel ash deforms, softens and flows. The table matches each test to its instrument and standards.</p>'
        . et_table(['Test', 'Instrument', 'Standards'], [
            ['Moisture', 'Thermogravimetric analyser (TGA)', 'ASTM D7582, ISO 11722, DIN 51718'],
            ['Volatile matter', 'Thermogravimetric analyser (TGA)', 'ASTM D7582, ISO 562'],
            ['Ash', 'Thermogravimetric analyser (TGA)', 'ASTM D7582, ISO 1171, DIN 51719'],
            ['Fixed carbon', 'Thermogravimetric analyser (TGA), calculated by difference from moisture, volatile matter and ash', 'ASTM D7582'],
            ['Loss on ignition (hydraulic cement)', 'Thermogravimetric analyser (TGA)', 'ASTM C114'],
            ['Ash fusion temperatures (IDT, ST, HT, FT) of coal and coke ash', 'Ash fusion determinator', 'ASTM D1857 (coal and coke ash), ISO 540 (coal and coke ash), DIN 51730'],
            ['Ash fusion of biomass ash', 'Ash fusion determinator', 'ISO 21404'],
            ['Ash fusion of solid recovered fuel (SRF) and refuse-derived fuel (RDF) ash', 'Ash fusion determinator', 'CEN/TR 15404 (SRF), ASTM E953 (RDF)'],
            ['Baking crucibles and fluxes before analysis (lower blank values)', 'Multi-tube pre-heat furnace (TMTH14)', 'Not applicable'],
        ]),
        ],
    ],
    'send'          => ['The test and the standard you follow', 'Samples per day', 'Sample type', 'Power supply on site'],
    'faq_heading'   => 'FAQs &ndash; Thermal Analysers',
    'faqs'          => [
        [
            'What Is a Thermal Analyser?',
            '<p>A thermal analyser is a laboratory instrument that heats or cools a sample on a controlled temperature programme and measures how one or more of its properties change. On Elite Thermal instruments, that property is the sample&rsquo;s mass (TGA) or the shape of an ash sample (ash fusion). Other thermal analysis instruments measure other properties: differential scanning calorimeters (DSC) measure heat flow, and thermomechanical analysers (TMA) measure changes in size. The US spelling is thermal analyzer.</p>
<p>Elite Thermal&rsquo;s thermal analyser range does not include DSC, simultaneous thermal analysis (STA), dynamic mechanical analysis (DMA) or thermomechanical analysis (TMA) instruments.</p>',
        ],
        [
            'What Is the Difference Between a TGA and an Ash Fusion Determinator?',
            '<p>A thermogravimetric analyser (TGA) measures the moisture, volatile matter and ash in a fuel and calculates fixed carbon by difference. An ash fusion determinator shows how that ash behaves as it melts, by recording the initial deformation, softening, hemisphere and flow temperatures (IDT, ST, HT and FT). Coal, biomass and SRF laboratories often run both. The ash fusion test helps judge the risk of slagging and fouling in boilers.</p>',
        ],
        [
            'What Is Ash Fusion Testing?',
            '<p>Ash fusion testing measures the temperatures at which ash from coal, coke, biomass or refuse-derived fuel deforms, softens and flows under an oxidising or reducing atmosphere. Power and energy-from-waste plants use the results to judge the risk of slagging and fouling in boilers and to choose fuels. See Elite Thermal&rsquo;s <a href="advanced-ash-fusion-testing">ash fusion determinators</a>.</p>',
        ],
        [
            'What Does the Multi-Tube Pre-Heat Furnace Do?',
            '<p>A <a href="advanced-multi-tube-furnaces">multi-tube furnace</a> heats several work tubes at the same time. The Elite Thermal TMTH14 has two or four 50 mm work tubes, reaches 1400&deg;C and operates continuously between 600&deg;C and 1350&deg;C. Laboratories use it to bake crucibles, samples and fluxes before analysis, which removes adsorbed moisture and impurities and lowers blank values.</p>',
        ],
        [
            'How Much Does a Thermal Analyser Cost?',
            '<p>The price of a thermal analyser depends on the instrument and how it is configured. For a TGA, the main factors are the number of sample positions, a single or dual system, and whether crucible lids are handled manually or automatically. For an ash fusion determinator, the main factors are manual or automatic reading, automatic gas switching (EATC16plus and EATC17) and a 1600&deg;C or 1700&deg;C maximum.</p>
<p>Manual reading is available on the 1600&deg;C EATC16 Manual only. Elite Thermal quotes each laboratory thermal analysis system to the tests you run; send your tests, standards and daily sample numbers through the <a href="contactus">enquiry form</a>.</p>',
        ],
    ],
];

require __DIR__ . '/includes/templates/category.php';
