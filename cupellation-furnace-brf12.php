<?php
$page = [
    'title'       => 'Cupellation Furnace for Fire Assay, 1200&deg;C | Elite Furnaces',
    'description' => 'Electric cupellation furnace for fire assay of gold and silver. Holds 24 No.8 or 32 No.6 cupels at up to 1200&deg;C, with lead fume control. Request a quote.',
    'keywords'    => 'Cupellation Furnace, BRF12 Cupellation Furnace, BRF12-17-CF, Cupellation Furnace Manufacturers, Fire Assay Cupellation Furnace, Gold Assay Furnace, Silver Assay Furnace, Precious Metal Testing Furnace, Cupel Furnace, Laboratory Cupellation Equipment, Lead Fume Resistant Furnace, Precious Metal Analysis, High Temperature Assay Furnace, Metallurgical Laboratory Equipment, Elite Thermal',
    'image'       => 'https://elitefurnaces.com/assets/images/products/cupellation-furnace.webp',
];

require_once __DIR__ . '/includes/templates/parts.php';

$product = [
    'code'        => 'BRF12-17-CF',
    'h1'          => 'Cupellation Furnace BRF12-17-CF for Fire Assay',
    'intro'       => '<p>A cupellation furnace heats lead that holds precious metal in small porous cups called cupels. The lead turns to lead oxide and soaks into the cupel, and a bead of gold or silver is left to weigh.</p>
<p>These cupellation furnaces are manufactured and supplied by Elite Thermal Systems (Elite Furnaces), an ISO 9001:2015 certified UK furnace manufacturer. The BRF12-17-CF is an electric cupellation furnace that holds 24 No.8 or 32 No.6 cupels. It reaches 1200&deg;C and can run at that temperature continuously.</p>',
    'image'       => 'assets/images/products/cupellation-furnace.webp',
    'crumbs'      => [
        './'                  => 'Home',
        'fire-assay-furnaces' => 'Fire Assay Furnaces',
    ],
    'facts'       => [
        'Maximum temperature'   => '1200&deg;C',
        'No.8 cupels per batch' => '24',
        'No.6 cupels per batch' => '32',
    ],
    'tables'      => [
        [
            'Cupellation Furnace Specifications',
            et_table(['Specification', 'BRF12-17-CF'], [
            ['Maximum temperature', '1200&deg;C'],
            ['Maximum continuous temperature', '1200&deg;C'],
            ['Chamber (H x W x D)', '200 x 250 x 340 mm'],
            ['Outside size (H x W x D)', '1690 x 900 x 1100 mm'],
            ['Thermocouple', 'Type R'],
            ['Power', '18.8 kW maximum, 13 kW average'],
            ['Supply', '400 V, 3-phase, 32 A, 50 Hz'],
            ['Weight', '280 kg'],
            ['Datasheet', '<a href="https://elitefurnaces.com/datasheets/cupellation-furnace-brf12.pdf" target="_blank" rel="noopener" aria-label="Cupellation furnace BRF12-17-CF datasheet, PDF">PDF</a>'],
        ]),
        ],
    ],
    'sections'    => [
        [
            'How Many Cupels Does the Furnace Hold?',
            '<p>The number depends on the cupel size. We make the cupellation furnace with a standard chamber and with a larger one.</p>'
        . et_table(['Cupel size', 'Standard chamber', 'Larger chamber'], [
            ['No.8', '24 cupels', '47 cupels'],
            ['No.6', '32 cupels', '70 cupels'],
        ])
        . '<p>We also make other capacities on request, as part of our <a href="tailored-custom-furnace-solutions">custom furnace work</a>.</p>',
            '',
        ],
        [
            'How Does Cupellation Work?',
            '<p>Cupellation is the second stage of fire assay. In the first stage, a <a href="fusion-furnace">fusion furnace</a> melts the sample and collects the precious metal in a lead button. Bullion samples can go straight to cupellation, wrapped in lead foil. Cupellation then takes the lead away:</p>
<ul>
<li><strong>Heat the cupels.</strong> Empty cupels go into the hot furnace first, to dry them and bring them up to temperature.</li>
<li><strong>Load the lead buttons.</strong> One button goes into each cupel, using tongs or a loader.</li>
<li><strong>Remove the lead.</strong> Air passes over the melted lead and turns it into lead oxide. Most of the oxide soaks into the cupel, and some leaves as fume.</li>
<li><strong>Cool and weigh.</strong> The precious metal stays behind as a bead. The bead is weighed, and can then be treated with acid to separate gold from silver.</li>
</ul>
<p>Cupellation runs at about 1000&deg;C. The BRF12-17-CF has a continuous limit of 1200&deg;C, so it works well inside its range.</p>',
            'How it works',
        ],
        [
            'How the Furnace Handles Lead Fumes',
            '<p>Lead fumes are harmful to people and attack the lining of an ordinary furnace. The BRF12-17-CF is built to resist the fumes and carry them out of the chamber:</p>
<ul>
<li><strong>Silicon carbide lining:</strong> slabs of silicon carbide line the working chamber and stand up to the lead fumes.</li>
<li><strong>Preheated air:</strong> an adjustable air flow is warmed before it enters the chamber.</li>
<li><strong>Insulated chimney:</strong> a large chimney carries the fumes away quickly.</li>
<li><strong>Lead collector:</strong> a removable container on the chimney catches lead as it condenses.</li>
</ul>
<p>Lead fumes also need suitable extraction at your site. Plan this with your safety adviser before the furnace arrives, and ask us for the chimney details.</p>',
            '',
        ],
        [
            'Safety and Control',
            '<ul>
<li><strong>Lifting door:</strong> the door rises vertically and keeps its hot face away from the operator.</li>
<li><strong>Door safety switch:</strong> opening the door cuts the power to the heating elements.</li>
<li><strong>Over-temperature protection:</strong> fitted as standard.</li>
<li><strong>Controller:</strong> a microprocessor PID controller.</li>
<li><strong>Insulation:</strong> dense refractory where strength and corrosion resistance are needed, and low thermal mass material elsewhere to save energy.</li>
</ul>',
            '',
        ],
        [
            'Options and Accessories',
            '<ul>
<li>an electrically operated door</li>
<li>a 24-hour, 7-day timer, so that the furnace is hot when the shift starts</li>
<li>controllers that store several programs with several steps</li>
<li>magnesia cupels in standard sizes, and <a href="high-quality-ceramics-accessories">other furnace accessories</a></li>
<li>cupel trays, tongs and loaders</li>
<li>magnesia blocks with several cavities, assay lead foil and silver for inquartation</li>
</ul>',
            'Options',
        ],
    ],
    'faq_heading' => 'FAQs &ndash; Cupellation Furnaces',
    'faqs'        => [
        [
            'What Is a Cupellation Furnace?',
            '<p>A cupellation furnace is a high temperature furnace that separates precious metals from lead in fire assay. Lead buttons are heated in porous cupels with a flow of air. The lead oxide soaks into the cupel, and the gold and silver stay behind as a bead.</p>',
        ],
        [
            'What Temperature Is Cupellation Done At?',
            '<p>Cupellation runs at about 1000&deg;C. The best setting depends on the metals in the sample and on your method. Too much heat increases the loss of silver, and too little can let the lead freeze before it has gone. The BRF12-17-CF can run continuously at up to 1200&deg;C.</p>',
        ],
        [
            'What Is the Difference Between a Cupellation Furnace and a Fusion Furnace?',
            '<p>A fusion furnace comes first. It melts the sample with fluxes and lead oxide in a crucible, and the precious metal collects in a lead button. A cupellation furnace comes second. It removes the lead from that button and leaves a precious metal bead.</p>',
        ],
        [
            'What Electrical Supply Does the BRF12-17-CF Need?',
            '<p>The BRF12-17-CF needs a 400 V, three-phase, 32 A supply at 50 Hz. Its maximum power is 18.8 kW and its average power is 13 kW. Tell us if your site has a different supply.</p>',
        ],
        [
            'Can You Make a Larger Cupellation Furnace?',
            '<p>Yes. Our larger chamber holds 47 No.8 or 70 No.6 cupels. We can also quote for other capacities. Send us your cupel size, batch size and the number of batches you run each day.</p>',
        ],
    ],
    'send'        => ['Samples per day', 'Ore, concentrate or bullion', 'Crucible or cupel size', 'Power supply on site'],
    'related'     => [
        ['fusion-furnace', 'assets/images/products/fusion-furnace.webp', 'Fusion Furnace', ''],
    ],
];

require __DIR__ . '/includes/templates/product.php';
