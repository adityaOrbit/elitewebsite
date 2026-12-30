<?php
$page = [
    'title'       => 'Laboratory &amp; Industrial Furnaces and Ovens | Elite Furnaces',
    'description' => 'See every Elite Furnaces product group: chamber and tube furnaces, ovens, thermal analysers, coal and fire assay equipment, accessories and custom builds.',
    'keywords'    => 'Elite Furnaces, High-performance furnace products, Tube Furnace, Industrial furnace solutions, Precision tube furnaces, Industrial tube furnaces, Multi-zone tube furnaces, Laboratory furnace applications, Precision and reliability furnaces',
    'image'       => 'https://elitefurnaces.com/assets/images/hero/tube-furnaces.webp',
];

require_once __DIR__ . '/includes/templates/parts.php';

$category = [
    'name'          => 'Products',
    'h1'            => 'Laboratory and Industrial Furnaces and Ovens',
    'intro'         => '<p>These laboratory and industrial furnaces and ovens are manufactured and supplied by <a href="./">Elite Thermal Systems (Elite Furnaces)</a>, an ISO 9001:2015 certified UK furnace manufacturer. This page lists every product group, from standard furnaces to test instruments, accessories and custom builds.</p>',
    'image'         => 'assets/images/hero/tube-furnaces.webp',
    'crumbs'        => [
        './' => 'Home',
    ],
    'facts'         => [],
    'range_heading' => 'Our Product Range',
    'cards'         => [
        [
            'chamber-heating-solutions',
            'assets/images/Chamber-Furnaces.webp',
            'Chamber Furnaces',
            'Laboratory and industrial chamber furnaces up to 1800&deg;C, with front, top or bottom loading.',
            [],
            'See the range',
        ],
        [
            'tube-furnaces',
            'assets/images/hero/tube-furnaces.webp',
            'Tube Furnaces',
            'Horizontal tube furnaces up to 1850&deg;C and vertical up to 1800&deg;C: single zone, multi zone, split and vacuum.',
            [],
            'See the range',
        ],
        [
            'industrial-heating-ovens',
            'assets/images/Ovens.webp',
            'Ovens',
            'Laboratory and industrial ovens up to 600&deg;C for drying, curing and heat treatment.',
            [],
            'See the range',
        ],
        [
            'tailored-custom-furnace-solutions',
            'assets/images/Custom-Designed.webp',
            'Custom Designed Furnaces',
            'Furnaces and ovens built around your process, load and space.',
            [],
            'See the range',
        ],
        [
            'advanced-thermal-analyzers',
            'assets/images/Thermal-Analysers.webp',
            'Thermal Analysers',
            'Thermogravimetric analysers up to 1100&deg;C and ash fusion determinators up to 1700&deg;C.',
            [],
            'See the range',
        ],
        [
            'advanced-coal-coke-testing-equipment',
            'assets/images/advanced-coal-coke-testing-equipments.webp',
            'Coal, Coke and Mineral Testing Equipment',
            'Ovens and furnaces for moisture, volatile matter, swelling index, Gray-King and ashing tests.',
            [],
            'See the range',
        ],
        [
            'high-quality-ceramics-accessories',
            'assets/images/Ceramics-Accessories.webp',
            'Ceramics and Accessories',
            'Work tubes, crucibles, end seals and spare parts for chamber and tube furnaces.',
            [],
            'See the range',
        ],
        [
            'fire-assay-furnaces',
            'assets/images/products/cupellation-furnace.webp',
            'Fire Assay Furnaces',
            'Fusion furnace up to 1400&deg;C and cupellation furnace up to 1200&deg;C for precious metal testing.',
            [],
            'See the range',
        ],
        [
            'consumables-and-reference-materials',
            'https://elitefurnaces.com/assets/images/consumables-and-reference-materials.webp',
            'Consumables and Reference Materials',
            'Certified reference materials and supplies for elemental analysis.',
            [],
            'See the range',
        ],
    ],
    'range_intro'   => '<p>Choose a product group to see its models, sizes and temperatures.</p>',
    'sections'      => [
        [
            'Which Product Do You Need?',
            '<p>Start with the job you need to do, then open the page beside it.</p>'
        . et_table(['What you want to do', 'Go to'], [
            ['Heat treat, sinter or fire parts in a box-shaped chamber', '<a href="chamber-heating-solutions">Chamber furnaces</a>'],
            ['Heat small samples in a tube, in gas or under vacuum', '<a href="tube-furnaces">Tube furnaces</a>'],
            ['Dry, cure or warm at up to 600&deg;C', '<a href="industrial-heating-ovens">Ovens</a>'],
            ['Burn samples to ash', '<a href="precision-ashing-furnaces">Ashing furnaces</a>'],
            ['Measure moisture, volatile matter and ash, or ash melting', '<a href="advanced-thermal-analyzers">Thermal analysers</a>'],
            ['Test coal and coke to a named standard', '<a href="advanced-coal-coke-testing-equipment">Coal and coke testing equipment</a>'],
            ['Test ore for gold, silver or platinum', '<a href="fire-assay-furnaces">Fire assay furnaces</a>'],
            ['Replace a work tube, crucible or seal', '<a href="high-quality-ceramics-accessories">Ceramics and accessories</a>'],
            ['Solve a job that no standard model fits', '<a href="tailored-custom-furnace-solutions">Custom furnaces</a>'],
        ]),
        ],
        [
            'Do You Need a Furnace or an Oven?',
            '<p>Choose an oven for drying, curing and other work up to 600&deg;C. Choose a furnace for hotter work, such as sintering, ashing or fire assay. Our chamber furnaces go up to 1800&deg;C and our tube furnaces up to 1850&deg;C.</p>',
        ],
    ],
    'send'          => ['What you will heat', 'Maximum temperature', 'Load or sample size', 'Atmosphere'],
];

require __DIR__ . '/includes/templates/category.php';
