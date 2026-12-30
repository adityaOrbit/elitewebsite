<?php
$page = [
    'title'       => 'Top Loading Furnaces to 1200&deg;C, 5&ndash;125 L | Elite Furnaces',
    'description' => 'Top loading furnaces for tall crucibles and heavy loads. TLCF12 models from 5 to 125 litres, 1200&deg;C maximum. UK-made, with custom sizes. Request a quote.',
    'keywords'    => 'Top Loading Chamber Furnaces, Heat treatment furnace, Cupellation furnace, Fire assay test, Cupellation, TLCF12',
    'image'       => 'https://elitefurnaces.com/assets/images/products/top-loading-chamber-furnaces.webp',
];

require_once __DIR__ . '/includes/templates/parts.php';

$product = [
    'code'        => 'TLCF12',
    'h1'          => 'Top Loading Furnaces TLCF12',
    'intro'       => '<p>A top loading furnace is a chamber furnace that opens at the top, so the load is lowered in from above. It suits tall crucibles, heavy loads and work where a spill could reach the base of the chamber.</p>
<p>These top loading furnaces are manufactured and supplied by Elite Thermal Systems (Elite Furnaces), an ISO 9001:2015 certified UK furnace manufacturer. The TLCF12 range has four sizes, from 5 to 125 litres. Every model reaches 1200&deg;C, with a continuous limit of 1150&deg;C.</p>',
    'image'       => 'assets/images/products/top-loading-chamber-furnaces.webp',
    'crumbs'      => [
        './'                           => 'Home',
        'chamber-heating-solutions'    => 'Chamber Furnaces',
        'laboratory-heating-solutions' => 'Laboratory Furnaces',
    ],
    'facts'       => [
        'Maximum temperature'    => '1200&deg;C',
        'Continuous temperature' => '1150&deg;C',
        'Chamber capacity'       => '5 to 125 litres',
    ],
    'tables'      => [
        [
            'Top Loading Furnace Specifications',
            ['Capacity', 'Chamber<br>(H x W x D, mm)', 'Outside<br>(H x W x D, mm)', 'Maximum power', 'Supply', 'Weight'],
            [
                ['TLCF12/5', 'https://elitefurnaces.com/datasheets/top-loading-chamber-furnaces-TLCF-12-5.pdf', '5 litres', '260 &times; 155 &times; 130', '670 &times; 550 &times; 425', '2.5 kW', '230 V, 1-phase', '88 kg'],
                ['TLCF12/10', 'https://elitefurnaces.com/datasheets/top-loading-chamber-furnaces-TLCF-12-10.pdf', '10 litres', '365 &times; 185 &times; 155', '770 &times; 575 &times; 450', '3.0 kW', '230 V, 1-phase', '130 kg'],
                ['TLCF12/25', 'https://elitefurnaces.com/datasheets/top-loading-chamber-furnaces-TLCF-12-25.pdf', '25 litres', '450 &times; 250 &times; 225', '875 &times; 625 &times; 550', '6.0 kW', '230 V, 1-phase', 'On request'],
                ['TLCF12/125', 'https://elitefurnaces.com/datasheets/top-loading-chamber-furnaces-TLCF-12-125.pdf', '125 litres', '620 &times; 450 &times; 450', '1175 &times; 950 &times; 950', '18.0 kW', '400 V, 3-phase', 'On request'],
            ],
        ],
    ],
    'note'        => '<p>All four models have a maximum temperature of 1200&deg;C and a maximum continuous temperature of 1150&deg;C. Outside sizes are indicative and are measured with the door closed.</p>',
    'sections'    => [
        [
            'Which Size Do You Need?',
            '<p>Start with the height of your tallest crucible, because height is what sets a top loading furnace apart. Then check the width and the number of crucibles in each batch.</p>
<ul>
<li><strong>Height.</strong> The chambers are 260, 365, 450 and 620 mm high. The crucible must be shorter than the chamber, with room above it for your tongs or lifting tool.</li>
<li><strong>Width and depth.</strong> The smallest chamber is 155 x 130 mm and the largest is 450 x 450 mm. Leave space around the crucible so that heat can reach it from all sides.</li>
<li><strong>Batch size.</strong> Add up the crucibles you want to heat together, and the gaps between them.</li>
<li><strong>Power.</strong> The TLCF12/25 is single-phase, but 6.0 kW is about 26 A at 230 V. That is more than a 13 A plug can carry. The TLCF12/125 needs a three-phase supply.</li>
</ul>
<p>Send us the crucible size and loaded weight, and we will suggest a model.</p>',
            'Which one',
        ],
        [
            'Standard Features',
            '<p>Every TLCF12 top loading furnace has:</p>
<ul>
<li>heating panels on all sides of the chamber, made from cast refractory</li>
<li>high temperature wire elements</li>
<li>energy-saving brick insulation with low thermal mass</li>
<li>a lever that opens and closes the top door</li>
<li>an exhaust port in the door to help remove fumes</li>
<li>a type R thermocouple and a microprocessor PID controller</li>
<li>a floor-mounted steel case with a blue epoxy powder finish</li>
</ul>',
            '',
        ],
        [
            'Options',
            '<ul>
<li><strong>Over-temperature protection:</strong> a separate controller that guards the furnace and the load.</li>
<li><strong>Programmable controllers:</strong> store several programs, each with several heating steps.</li>
<li><strong>Monitoring probes:</strong> extra temperature readings during a run.</li>
<li><strong>Custom sizes:</strong> other chamber sizes are made to order. See <a href="custom-chamber-furnaces">custom chamber furnaces</a>.</li>
</ul>',
            'Options',
        ],
        [
            'Top, Front or Bottom Loading?',
            '<p>Choose the loading type by the shape and weight of the load, and by how you need to move it.</p>'
        . et_table(['Type', 'Best for', 'Our range'], [
            ['Top loading', 'Tall crucibles, heavy loads and spill risks', 'TLCF12, up to 1200&deg;C'],
            ['Front loading', 'Trays, dishes and general heat treatment', '<a href="chamber-heating-solutions">Chamber furnaces</a>'],
            ['Bottom loading', 'Fast loading at high temperature, such as glass melting', '<a href="bottom-loading-chamber-furnaces">Bottom loading furnaces</a>, up to 1800&deg;C'],
        ])
        . '<p>For fire assay, the <a href="fusion-furnace">fusion furnace</a> is a twin-chamber top loading furnace that reaches 1400&deg;C.</p>',
            '',
        ],
    ],
    'faq_heading' => 'FAQs &ndash; Top Loading Furnaces',
    'faqs'        => [
        [
            'What Is a Top Loading Furnace Used For?',
            '<p>A top loading furnace is used to heat samples in tall crucibles, heavy loads and materials that could spill. The operator lowers the load in from above. Our TLCF12 furnaces do this at up to 1200&deg;C, in chambers from 5 to 125 litres.</p>',
        ],
        [
            'What Is the Difference Between a Top Loading and a Front Loading Furnace?',
            '<p>A top loading furnace opens at the top, and a front loading furnace has a door at the front. Top loading makes it easier to lower in a tall or heavy crucible. Front loading is easier for trays, dishes and small samples that slide in on a flat hearth.</p>',
        ],
        [
            'What Is the Difference Between a Top Loading and a Top Hat Furnace?',
            '<p>On a top loading furnace, the lid opens and the load is lowered into a fixed chamber. On a top hat furnace, the whole heated cover lifts off and the load stands on a fixed base. The TLCF12 is a top loading furnace, not a top hat furnace.</p>',
        ],
        [
            'What Temperature Can a TLCF12 Furnace Run At All Day?',
            '<p>The continuous limit is 1150&deg;C on all four TLCF12 models. The maximum is 1200&deg;C. If your process needs to hold above 1150&deg;C for long periods, tell us, so that we can suggest a higher temperature furnace.</p>',
        ],
        [
            'Which Models Run on a Single-Phase Supply?',
            '<p>The TLCF12/5, TLCF12/10 and TLCF12/25 run on 230 V, single-phase. Their maximum power is 2.5, 3.0 and 6.0 kW. The TLCF12/125 needs 400 V, three-phase, and has a maximum power of 18 kW.</p>',
        ],
        [
            'Can You Make a Custom Top Loading Furnace?',
            '<p>Yes. We make custom chamber furnaces, including top loading designs. Tell us the chamber size, temperature and load you have in mind.</p>',
        ],
    ],
    'send'        => ['Model or chamber size', 'Maximum temperature', 'What you will heat', 'Atmosphere'],
    'related'     => [
        ['economy-chamber-furnaces', 'assets/images/products/economy-chamber-furnaces.webp', 'Economy chamber furnaces', ''],
        ['general-purpose-chamber-furnaces-bcf', 'assets/images/products/general-purpose-chamber-furnaces-1200-c-to-1300-c-maximum.webp', 'General purpose chamber furnaces', ''],
        ['chamber-furnaces-with-embedded-slab-heating-elements', 'assets/images/products/general-purpose-chamber-furnaces.webp', 'Chamber furnaces with slab heating elements', ''],
        ['rapid-heating-chamber-furnaces', 'assets/images/products/rapid-heating-chamber-furnaces.webp', 'Rapid heating chamber furnaces', ''],
        ['high-temperature-chamber-furnaces', 'assets/images/products/high-temperature-chamber-furnaces.webp', 'Chamber furnaces to 1600&deg;C', ''],
        ['high-temperature-chamber-furnaces-1700-c-to-1800-c-maximum', 'assets/images/products/high-temperature-chamber-furnaces-1700-c-to-1800-c-maximum.webp', 'Chamber furnaces to 1800&deg;C', ''],
        ['air-re-circulating-furnace-750-c-maximum', 'assets/images/products/air-re-circulating-furnaces.webp', 'Air re-circulating furnace, 750&deg;C', ''],
        ['laboratory-heating-solutions', 'assets/images/products/high-temperature-chamber-furnaces.webp', 'All laboratory furnaces', ''],
    ],
];

require __DIR__ . '/includes/templates/product.php';
