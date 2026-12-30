<?php
$page = [
    'title'         => 'Chamber Furnaces with Embedded Slab Heating Elements - Elite',
    'description'   => 'Furnaces featuring embedded slab heating elements for enhanced thermal efficiency and uniform heat distribution.',
    'keywords'      => 'Chamber Furnace, Embedded Slab Heating, Industrial Furnace',
    'image'         => 'https://elitefurnaces.com/assets/images/products/chamber-furnaces-with-embedded-slab-heating-elements.webp',
    'og_title'      => 'Chamber Furnaces with Embedded Slab Heating Elements - Elite Furnaces',
    'twitter_title' => 'Chamber Furnaces with Embedded Slab Heating Elements - Elite Furnaces',
];

require_once __DIR__ . '/includes/templates/parts.php';

$product = [
    'code'     => 'BSF12',
    'h1'       => 'BSF12 Chamber Furnace with Slab Heating Elements, 1200&deg;C',
    'intro'    => '<p>The BSF12-SY chamber furnace design makes it ideal for treating heavier loads and the processing of material that could contaminate floor mounted heating elements through spillage, and it is available in various capacities ranging from 4 liters to 45 liters in standard versions. Other chamber capacities/volumes are offered in custom-built models.</p>',
    'image'    => 'assets/images/products/general-purpose-chamber-furnaces.webp',
    'crumbs'   => [
        './'                           => 'Home',
        'chamber-heating-solutions'    => 'Chamber Furnaces',
        'laboratory-heating-solutions' => 'Laboratory Furnaces',
    ],
    'facts'    => [
        'Maximum temperature'    => '1200&deg;C',
        'Continuous temperature' => '1150&deg;C',
        'Chamber capacity'       => '4 to 45 litres',
    ],
    'tables'   => [
        [
            'BSF12 sizes and specifications',
            ['Chamber<br>H &times; W &times; D (mm)', 'External<br>H &times; W &times; D (mm)', 'Capacity<br>(litres)', 'Max power<br>(kW)', 'Volts', 'Phase', 'Weight<br>(kg)'],
            [
                ['BSF12/4', 'https://elitefurnaces.com/datasheets/general-purpose-chamber-furnaces-bsf-12-4.pdf', '101 &times; 152 &times; 254', '680 &times; 535 &times; 520', '4', '1.5', '230', '1', '55'],
                ['BSF12/6', 'https://elitefurnaces.com/datasheets/general-purpose-chamber-furnaces-bsf-12-6.pdf', '127 &times; 152 &times; 305', '730 &times; 585 &times; 645', '6', '2.0', '230', '1', '62'],
                ['BSF12/10', 'https://elitefurnaces.com/datasheets/general-purpose-chamber-furnaces-bsf-12-10.pdf', '127 &times; 178 &times; 406', '730 &times; 585 &times; 645', '10', '2.5', '230', '1', '73'],
                ['BSF12/15', 'https://elitefurnaces.com/datasheets/general-purpose-chamber-furnaces-bsf-12-15.pdf', '220 &times; 220 &times; 310', '730 &times; 585 &times; 645', '15', '3.0', '230', '1', '75'],
                ['BSF12/21', 'https://elitefurnaces.com/datasheets/general-purpose-chamber-furnaces-bsf-12-21.pdf', '203 &times; 228 &times; 454', '780 &times; 635 &times; 695', '21', '5.0', '230', '1', '137'],
                ['BSF12/45', 'https://elitefurnaces.com/datasheets/general-purpose-chamber-furnaces-bsf-12-45.pdf', '300 &times; 300 &times; 500', '890 &times; 805 &times; 765', '45', '6.0', '230', '1', '148'],
            ],
        ],
    ],
    'note'     => '<p>Discontinued sizes: BSF12/30.</p>',
    'sections' => [
        [
            'Standard features',
            '<ul><li>BSF models use heating elements embedded in slabs, mounted on two sides, of the chamber.</li> <li>Low thermal mass insulation permits rapid heating and cooling</li> <li>Outer case manufactured from standard steel sheet finished with a tough yet attractive blue epoxy powder paint.</li> <li>Vertically lifting door keeps the hot surface away from the user.</li> <li>Positive break door safety switch isolates heating elements from power supply when door is open.</li> <li>This furnace comes with a high end microprocessor PID controller.</li> <li>Replaceable ceramic hearth tile.</li> <li>A small ceramic chimney is fitted as standard.</li></ul>',
            'Features',
        ],
        [
            'Optional features',
            '<ul><li>4 side heating elements is available for when heavier loads, or metal retorts are fitted.</li> <li>Powered exhaust &amp; Chimney/ Chimney with fan.</li> <li>Temperature Indicator, Overtemperature protection system.</li> <li>Multi segment, multi program storage controllers.</li> <li>Gas Inlet, Flowmeter.</li> <li>Time Switch.</li> <li>Communications Software (I-Tools).</li></ul>',
            'Options',
        ],
        ['Custom designs', '<p>For all Chamber furnaces, Elite Thermal manufactures <a href="custom-chamber-furnaces">custom-built furnaces</a>. Please contact us with your requirement.</p>', ''],
    ],
    'send'     => ['Model or chamber size', 'Maximum temperature', 'What you will heat', 'Atmosphere'],
    'related'  => [
        ['air-re-circulating-furnace-750-c-maximum', 'assets/images/products/air-re-circulating-furnaces.webp', 'BAF7', 'Air Re-circulating Furnace, 750&deg;C'],
        ['economy-chamber-furnaces', 'assets/images/products/economy-chamber-furnaces.webp', 'BCF11', 'Economy Chamber Furnace, 1100&deg;C'],
        ['rapid-heating-chamber-furnaces', 'assets/images/products/rapid-heating-chamber-furnaces.webp', 'BCFR12 and BCFR13', 'Rapid Heating Chamber Furnaces, 1200&deg;C and 1300&deg;C'],
        ['high-temperature-chamber-furnaces', 'assets/images/products/high-temperature-chamber-furnaces.webp', 'BRF14, BRF15 and BRF16', 'High Temperature Chamber Furnaces, 1400&deg;C to 1600&deg;C'],
        ['high-temperature-chamber-furnaces-1700-c-to-1800-c-maximum', 'assets/images/products/high-temperature-chamber-furnaces-1700-c-to-1800-c-maximum.webp', 'BRF17 and BRF18', 'High Temperature Chamber Furnaces, 1700&deg;C and 1800&deg;C'],
        ['top-loading-chamber-furnaces', 'assets/images/products/top-loading-chamber-furnaces.webp', 'TLCF12', 'Top Loading Chamber Furnace, 1200&deg;C'],
        ['bottom-loading-chamber-furnaces', 'assets/images/products/bottom-loading-chamber-furnaces.webp', 'BEB17 and BEB18', 'Bottom Loading Chamber Furnaces, 1700&deg;C and 1800&deg;C'],
    ],
];

require __DIR__ . '/includes/templates/product.php';
