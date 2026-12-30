<?php
$page = [
    'title'       => 'Economy Chamber Furnace BCF11, 1100&deg;C | Elite Furnaces',
    'description' => 'Economy chamber furnace for light laboratory work up to 1100&deg;C. The BCF11 comes in 5 and 8 litre bench models with an 8-program controller. Get a quote.',
    'keywords'    => 'Economical Chamber Furnaces, Box Furnace, chamber furnaces, laboratory furnaces, BCF 11',
    'image'       => 'https://elitefurnaces.com/assets/images/products/economy-chamber-furnaces.webp',
];

require_once __DIR__ . '/includes/templates/parts.php';

$product = [
    'code'        => 'BCF11',
    'h1'          => 'Economy Chamber Furnaces BCF11',
    'intro'       => '<p>An economy chamber furnace is a small, front-loading laboratory furnace for light-duty heating. It has a simple box chamber and suits small samples and general firing work.</p>
<p>These economy chamber furnaces are manufactured and supplied by Elite Thermal Systems (Elite Furnaces), an ISO 9001:2015 certified UK furnace manufacturer. The BCF11 comes in 5 and 8 litre bench models. Both reach 1100&deg;C, with a continuous limit of 1050&deg;C, and both have a programmable controller as standard.</p>',
    'image'       => 'assets/images/products/economy-chamber-furnaces.webp',
    'crumbs'      => [
        './'                           => 'Home',
        'chamber-heating-solutions'    => 'Chamber Furnaces',
        'laboratory-heating-solutions' => 'Laboratory Furnaces',
    ],
    'facts'       => [
        'Maximum temperature'    => '1100&deg;C',
        'Continuous temperature' => '1050&deg;C',
        'Chamber capacity'       => '5 or 8 litres',
    ],
    'tables'      => [
        [
            'BCF11 Economy Chamber Furnace Specifications',
            et_table(['Specification', 'BCF11/5', 'BCF11/8'], [
            ['Capacity', '5 litres', '8 litres'],
            ['Maximum temperature', '1100&deg;C', '1100&deg;C'],
            ['Maximum continuous temperature', '1050&deg;C', '1050&deg;C'],
            ['Chamber (H x W x D)', '150 x 150 x 225 mm', '180 x 190 x 235 mm'],
            ['Outside (H x W x D)', '593 x 400 x 505 mm', '680 x 535 x 520 mm'],
            ['Maximum power', '2.0 kW', '2.0 kW'],
            ['Supply', '230 V, 1-phase', '230 V, 1-phase'],
            ['Weight', '36 kg', '41 kg'],
            ['Thermocouple', 'Type N', 'Type N'],
            ['Datasheet', '<a href="https://elitefurnaces.com/datasheets/economy-chamber-furnaces-bcf-11-5.pdf" target="_blank" rel="noopener" aria-label="BCF11/5 datasheet, PDF">PDF</a>', '<a href="https://elitefurnaces.com/datasheets/economy-chamber-furnaces-bcf11-8.pdf" target="_blank" rel="noopener" aria-label="BCF11/8 datasheet, PDF">PDF</a>'],
            ['Quote', '<a href="contactus?product=BCF11%2F5">Get a quote</a>', '<a href="contactus?product=BCF11%2F8">Get a quote</a>'],
        ])
        . '<p>Outside sizes are indicative.</p>',
        ],
    ],
    'sections'    => [
        [
            'What Is an Economy Chamber Furnace Used For?',
            '<p>The BCF11 is used for light-duty, general laboratory firing at up to 1100&deg;C. &ldquo;Light-duty&rdquo; means small samples and small loads, not heavy or production work.</p>
<p>The BCF11 is our light-duty model, but it still has a programmable controller, a door safety switch, a chimney and a hearth tile as standard.</p>
<p>If your test follows a published method, check the temperature, sample size and airflow it asks for before you choose. For ash tests, see our <a href="precision-ashing-furnaces">ashing furnaces</a>.</p>',
            'Which one',
        ],
        [
            'Standard Features',
            '<p>Every BCF11 economy chamber furnace has:</p>
<ul>
<li>heating panels on two sides, with open wire spirals set in grooves in ceramic fibre</li>
<li>low thermal mass insulation, which wastes less energy</li>
<li>a door that lifts vertically and keeps its hot face away from the user</li>
<li>a safety switch that cuts power to the elements when the door is opened</li>
<li>an Elite PID controller that stores 8 programs, each with 8 segments</li>
<li>a small ceramic chimney and a hard ceramic hearth tile</li>
<li>a bench-mounted steel case with a blue epoxy powder finish</li>
</ul>',
            '',
        ],
        [
            'Options',
            '<ul>
<li><strong>Over-temperature protection:</strong> a separate system that guards the furnace and the load.</li>
<li><strong>Controllers:</strong> Eurotherm controllers, or others that store more programs.</li>
<li><strong>Fume removal:</strong> a powered exhaust, or a chimney with a fan.</li>
<li><strong>Gas:</strong> a gas inlet and a flowmeter.</li>
<li><strong>Chamber:</strong> ceramic liners, or an access or viewing port.</li>
<li><strong>Monitoring:</strong> a temperature indicator, a time switch and i-Tools software.</li>
</ul>
<p>The <a href="chamber-furnaces-options-and-accessories">chamber furnace accessories</a> page explains the options.</p>',
            'Options',
        ],
        [
            'Is the BCF11 Right for Your Work?',
            '<p>Choose the BCF11 for small, light loads at up to 1050&deg;C for long periods. Choose another range if you need more heat, faster cycles or a stronger furnace.</p>'
        . et_table(['Your work', 'Furnace to choose'], [
            ['Light, general firing up to 1100&deg;C', 'Economy BCF11'],
            ['General heat treatment up to 1200 or 1300&deg;C', '<a href="general-purpose-chamber-furnaces-bcf">General purpose BCF12 and BCF13</a>'],
            ['Many short cycles with light to medium loads', '<a href="rapid-heating-chamber-furnaces">Rapid heating BCFR12 and BCFR13</a>'],
            ['Work at 1400 to 1600&deg;C', '<a href="high-temperature-chamber-furnaces">High temperature chamber furnaces</a>'],
        ])
        . '<p>For the full choice, see all <a href="laboratory-heating-solutions">laboratory chamber furnaces</a> or every <a href="chamber-heating-solutions">chamber furnace</a> we make.</p>',
            '',
        ],
    ],
    'faq_heading' => 'FAQs &ndash; Economy Chamber Furnaces',
    'faqs'        => [
        [
            'What Is an Economy Chamber Furnace?',
            '<p>An economy chamber furnace is a small bench furnace for light laboratory heating. It has a box-shaped chamber with a door at the front. Our economy model is the BCF11, which reaches 1100&deg;C and comes with a 5 or 8 litre chamber.</p>',
        ],
        [
            'What Temperature Does the BCF11 Reach?',
            '<p>The BCF11 reaches a maximum of 1100&deg;C. Its continuous limit is 1050&deg;C, so use that figure for long holds. If you often work above 1050&deg;C, a general purpose furnace rated to 1200 or 1300&deg;C is a better choice.</p>',
        ],
        [
            'What Sizes Does the BCF11 Come In?',
            '<p>The BCF11 comes in two sizes. The BCF11/5 holds 5 litres, with a chamber 150 mm high, 150 mm wide and 225 mm deep. The BCF11/8 holds 8 litres, with a chamber 180 mm high, 190 mm wide and 235 mm deep.</p>',
        ],
        [
            'Does the BCF11 Come With a Programmable Controller?',
            '<p>Yes. The BCF11 has an Elite PID controller as standard. It stores 8 programs, and each program can have 8 segments, such as a heating step or a timed hold. Eurotherm controllers are available as an alternative.</p>',
        ],
        [
            'Do I Need Over-Temperature Protection?',
            '<p>We suggest over-temperature protection if the furnace runs unattended or the samples are valuable. It is a separate system, so it can still act if the main controller fails. It is an option on the BCF11, so ask for it when you order.</p>',
        ],
    ],
    'send'        => ['Model or chamber size', 'Maximum temperature', 'What you will heat', 'Atmosphere'],
    'related'     => [
        ['air-re-circulating-furnace-750-c-maximum', 'assets/images/products/air-re-circulating-furnaces.webp', 'Air re-circulating furnace, 750&deg;C', ''],
        ['chamber-furnaces-with-embedded-slab-heating-elements', 'assets/images/products/general-purpose-chamber-furnaces.webp', 'Chamber furnaces with slab heating elements', ''],
        ['high-temperature-chamber-furnaces-1700-c-to-1800-c-maximum', 'assets/images/products/high-temperature-chamber-furnaces-1700-c-to-1800-c-maximum.webp', 'Chamber furnaces to 1800&deg;C', ''],
        ['top-loading-chamber-furnaces', 'assets/images/products/top-loading-chamber-furnaces.webp', 'Top loading furnaces', ''],
        ['bottom-loading-chamber-furnaces', 'assets/images/products/bottom-loading-chamber-furnaces.webp', 'Bottom loading furnaces', ''],
    ],
];

require __DIR__ . '/includes/templates/product.php';
