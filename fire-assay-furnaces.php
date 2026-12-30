<?php
$page = [
    'title'       => 'Fire Assay Furnaces: Fusion and Cupellation | Elite Furnaces',
    'description' => 'Fire assay furnaces for gold, silver and platinum-group metals: twin-chamber fusion furnace to 1400&deg;C and cupellation furnace to 1200&deg;C. UK manufacturer.',
    'keywords'    => 'Fire Assay Furnaces, Fire Assay Furnace Manufacturers, Precious Metal Assay Furnace, Gold Assay Furnace, Silver Assay Furnace, Laboratory Assay Furnace, Fire Assay Equipment, High Temperature Furnace, Metallurgical Testing Furnace, Mining Laboratory Equipment, Precious Metal Analysis, Elite Thermal',
    'image'       => 'https://elitefurnaces.com/assets/images/products/cupellation-furnace.webp',
];

require_once __DIR__ . '/includes/templates/parts.php';

$category = [
    'name'          => 'Fire Assay Furnaces',
    'h1'            => 'Fire Assay Furnaces for Fusion and Cupellation',
    'intro'         => '<p>Fire assay furnaces are used to analyse gold, silver and platinum-group metals in ore, concentrate and bullion samples. The process involves two stages: fusion, which collects precious metals in a lead button, and cupellation, which removes the lead to leave a precious metal bead. Elite Thermal Systems (Elite Furnaces) manufactures dedicated furnaces for both stages.</p>
<p>Based in UK, Elite Thermal is an ISO 9001:2015-certified furnace manufacturer making furnaces since 1998. Its fire assay furnaces feature silicon carbide protection against lead-related fumes, helping protect heating elements and chamber linings.</p>',
    'image'         => 'assets/images/products/cupellation-furnace.webp',
    'crumbs'        => [
        './'               => 'Home',
        'furnace-products' => 'Products',
    ],
    'facts'         => [
        'Fusion'      => 'Up to 1400&deg;C',
        'Cupellation' => 'Up to 1200&deg;C',
    ],
    'range_heading' => 'Fire Assay Furnaces from Elite Thermal',
    'cards'         => [
        [
            'fusion-furnace',
            'assets/images/products/fusion-furnace.webp',
            'Fusion Furnace TLCF14/37x2',
            'The Elite Thermal fusion furnace TLCF14/37x2 is a top-loading, twin-chamber fire assay fusion furnace. The TLCF14/37x2 takes 12 crucibles of 400 mL per batch and reaches 1400&deg;C (1350&deg;C continuous). It suits work such as extracting gold from copper concentrate.',
            [
                'Maximum temperature'    => '1400&deg;C',
                'Continuous temperature' => '1350&deg;C',
                'Crucibles per batch'    => '12 &times; 400 mL',
            ],
        ],
        [
            'cupellation-furnace-brf12',
            'assets/images/products/cupellation-furnace.webp',
            'Cupellation Furnace BRF12-17-CF',
            'The Elite Thermal cupellation furnace BRF12-17-CF is an electric fire assay cupellation furnace. The BRF12-17-CF takes 24 No.8 or 32 No.6 cupels per batch and reaches 1200&deg;C, its continuous limit.',
            [
                'Maximum temperature'   => '1200&deg;C',
                'No.8 cupels per batch' => '24',
                'No.6 cupels per batch' => '32',
            ],
        ],
    ],
    'sections'      => [
        [
            'The Fire Assay Process: Fusion Furnace vs Cupellation Furnace',
            '<p>Fire assay involves two main stages: fusion and cupellation. A fusion furnace melts the prepared sample with litharge and fluxes, allowing precious metals to collect in a lead button. A cupellation furnace then removes the lead through oxidation, leaving a precious metal bead for analysis.</p>
<h3>Fusion: Collecting Precious Metals in a Lead Button</h3>
<p>During fusion, the crushed ore or concentrate sample is mixed with litharge (lead oxide) and fluxes such as borax, soda ash and silica. The mixture is heated in a crucible until molten.</p>
<p>The lead collects the gold, silver and platinum-group metals and settles at the bottom of the crucible, beneath the glassy slag. Once the melt is poured into a cast-iron mould and cooled, the lead button is separated from the slag for the next stage.</p>
<h3>Cupellation: Separating Lead from Precious Metals</h3>
<p>During cupellation, the lead button is placed in a porous cupel, typically made from magnesia or bone ash, and heated in a controlled flow of air.</p>
<p>The lead oxidises to lead oxide (litharge), which is absorbed into the porous cupel, leaving a small precious metal bead. The laboratory weighs the bead or uses acid parting to separate gold from silver before determining the precious metal content.</p>
<p>Fusion typically operates between 1000 and 1200&deg;C, depending on the sample and flux composition, while cupellation generally takes place at around 1000&deg;C. Each stage requires different chamber arrangements, loading methods and airflow, which is why Elite Thermal manufactures separate furnaces for fusion and cupellation.</p>'
        . et_table(['Specification', 'Fusion furnace (TLCF14/37x2)', 'Cupellation furnace (BRF12-17-CF)'], [
            ['Stage', 'Melts the sample with litharge and fluxes; the precious metals collect in a lead button', 'Oxidises the lead out of the button into a cupel, leaving a precious metal bead to weigh'],
            ['Maximum temperature', '1400&deg;C (1350&deg;C continuous)', '1200&deg;C (1200&deg;C continuous)'],
            ['Batch size', '12 crucibles of 400 mL (6 per chamber)', '24 No.8 or 32 No.6 cupels (a larger model takes 47 No.8 or 70 No.6)'],
            ['Internal chamber (H &times; W &times; D)', '200 &times; 245 &times; 760 mm, about 37 litres per chamber', '200 &times; 250 &times; 340 mm'],
            ['Loading', 'Top-loading, two chambers with counterbalanced split lids', 'Vertically lifting door that keeps the hot face away from the operator'],
            ['Protection from lead', 'Silicon carbide elements behind silicon carbide tiles; a chimney on each lid', 'Silicon carbide slab lining; variable preheated airflow out through an insulated chimney; removable container on the chimney that collects condensed lead'],
            ['Control and safety', 'PID controller; door switch cuts power to the elements when a lid opens', 'PID controller; R-type thermocouples; over-temperature protection; door switch cuts power when the door opens'],
            ['Maximum power', '24 kW', '18.8 kW'],
            ['Power supply', '3-phase + N, 380&ndash;415 V, 50 A', '400 V, 3-phase, 32 A, 50 Hz'],
            ['Options', 'Multi-segment programmable controller, over-temperature protection, 7-day timer, crucible tongs, lead button moulds', 'Multi-segment programmable controller, magnesia cupels'],
        ])
        . '<p>(No.6 and No.8 are standard cupel sizes.)</p>',
        ],
    ],
    'send'          => ['Samples per day', 'Ore, concentrate or bullion', 'Crucible or cupel size', 'Power supply on site'],
    'faq_heading'   => 'FAQs &ndash; Fire Assay Furnaces',
    'faqs'          => [
        [
            'What Is a Fire Assay Furnace?',
            '<p>A fire assay furnace is a high-temperature furnace that melts ore or concentrate samples, or cupels bullion, and separates out the precious metals. A lab then measures their gold, silver and platinum-group metal content. Elite Thermal makes a separate fire assay furnace for each stage: a fusion furnace and a cupellation furnace.</p>',
        ],
        [
            'What Is the Difference Between a Fusion Furnace and a Cupellation Furnace?',
            '<p>A fusion furnace melts the sample with litharge and fluxes, and the precious metals collect in a lead button. A cupellation furnace then oxidises the lead, which soaks into a cupel, leaving a precious metal bead. The bead is weighed, or parted in acid to separate gold from silver.</p>',
        ],
        [
            'How Many Samples Can Elite Thermal Fire Assay Furnaces Run per Batch?',
            '<p>The TLCF14/37x2 fusion furnace takes 12 crucibles of 400 mL per batch. The BRF12-17-CF cupellation furnace takes 24 No.8 or 32 No.6 cupels, and a larger model takes 47 No.8 or 70 No.6 cupels. Elite Thermal builds <a href="tailored-custom-furnace-solutions">other capacities as custom furnaces</a> on request.</p>',
        ],
        [
            'Why Do Fire Assay Furnaces Need Special Linings?',
            '<p>Lead oxide fumes attack ordinary furnace linings and heating elements. Elite Thermal protects the fusion furnace elements with silicon carbide tiles, lines the cupellation chamber with silicon carbide slabs, and fits chimneys to draw the fumes out.</p>',
        ],
        [
            'What Temperature Does Fire Assay Run At?',
            '<p>Fusion typically runs between 1000 and 1200&deg;C, depending on the ore, and cupellation at about 1000&deg;C. The Elite Thermal fusion furnace reaches 1400&deg;C, above the fusion range, and the cupellation furnace reaches 1200&deg;C, above the cupellation temperature.</p>',
        ],
        [
            'What Power Supply Does a Fire Assay Furnace Need?',
            '<p>The Elite Thermal TLCF14/37x2 fusion furnace needs a 3-phase + N supply at 380&ndash;415 V and 50 A, with a maximum power of 24 kW. The BRF12-17-CF cupellation furnace needs 400 V, 3-phase, 32 A at 50 Hz, with a maximum power of 18.8 kW.</p>',
        ],
        [
            'How Much Does a Fire Assay Furnace Cost?',
            '<p>The price of a fire assay furnace depends on the stage, batch size, controller and options. Elite Thermal quotes each furnace to order: send your samples per day, crucible and cupel sizes and power supply through the <a href="contactus">enquiry form</a>.</p>',
        ],
    ],
];

require __DIR__ . '/includes/templates/category.php';
