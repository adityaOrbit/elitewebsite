<?php
$page = [
    'title'       => 'Multi Position Tube Furnace up to 1600&deg;C | Elite Furnaces',
    'description' => 'Multi position tube furnace that works at any angle from horizontal to vertical. TSU models reach 1200&deg;C or 1600&deg;C, with a stand supplied. Request a quote.',
    'keywords'    => 'Multi-position tube furnaces, Versatile heating applications, Durable multi-position tube furnaces, Superior precision tube furnaces',
    'image'       => 'https://elitefurnaces.com/assets/images/products/multi-position-tube-furnace.webp',
];

require_once __DIR__ . '/includes/templates/parts.php';

$product = [
    'code'        => 'TSU',
    'h1'          => 'Multi Position Tube Furnace, TSU Series',
    'intro'       => '<p>A multi position tube furnace is a tube furnace on a pivot, so it can work flat, upright or at any angle between. One furnace can then do jobs that would otherwise need a horizontal and a vertical model.</p>
<p>These multi position tube furnaces are manufactured and supplied by Elite Thermal Systems (Elite Furnaces), an ISO 9001:2015 certified UK furnace manufacturer. The TSU12 reaches 1200&deg;C and the TSU16 reaches 1600&deg;C. Both come with a stand for horizontal and vertical use. This design is also called a universal tube furnace or a tilting tube furnace.</p>',
    'image'       => 'assets/images/products/multi-position-tube-furnace.webp',
    'crumbs'      => [
        './'            => 'Home',
        'tube-furnaces' => 'Tube Furnaces',
    ],
    'facts'       => [
        'Maximum temperature' => '1200 or 1600&deg;C',
        'Tube diameter'       => '38 or 50 mm',
        'Heated length'       => '180 to 610 mm',
    ],
    'tables'      => [
        [
            'TSU12 and TSU16 Tube Furnace Specifications',
            et_table(['Specification', 'TSU12/38/500', 'TSU16/50/450'], [
            ['Maximum temperature', '1200&deg;C', '1600&deg;C'],
            ['Maximum continuous temperature', '1150&deg;C', '1550&deg;C'],
            ['Tube inside diameter', '38 mm, tube built in', '50 mm, work tube bought separately'],
            ['Heated length', '500 mm', '450 mm'],
            ['Other heated lengths in the range', '250 mm', '180 and 610 mm'],
            ['Heating elements', 'Resistance wire', 'Silicon carbide rods'],
            ['Thermocouple', 'Type N', 'Type R'],
            ['Power', '1.7 kW', '5 kW average; ask us about peak load'],
            ['Supply', '230 V, 1-phase', '400 V, 3-phase'],
            ['Working angle', 'Any, from horizontal to vertical', 'Any, from horizontal to vertical'],
            ['Datasheet', '<a href="https://elitefurnaces.com/datasheets/versatile-multi-position-tube-furnace-tsu-12-38-500.pdf" target="_blank" rel="noopener" aria-label="TSU12/38/500 datasheet, PDF">PDF</a>', '<a href="https://elitefurnaces.com/datasheets/versatile-multi-position-tube-furnace-tsu-16-50-450.pdf" target="_blank" rel="noopener" aria-label="TSU16/50/450 datasheet, PDF">PDF</a>'],
            ['Quote', '<a href="contactus?product=TSU12%2F38%2F500">Get a quote</a>', '<a href="contactus?product=TSU16%2F50%2F450">Get a quote</a>'],
        ]),
        ],
    ],
    'sections'    => [
        [
            'Which Position for Which Job?',
            '<p>The best position depends on how the sample must sit and how it goes in and out of the furnace.</p>'
        . et_table(['Position', 'Typical work'], [
            ['Horizontal or at an angle', 'Growing electronic crystals for semiconductor work'],
            ['Vertical', 'Sintering'],
            ['Set to suit the experiment', 'Sample firing, chemical vapour deposition (CVD), quenching tests'],
        ])
        . '<p>A solid stop holds the TSU furnace at the angle you set.</p>',
            'Which one',
        ],
        [
            'Multi Position, Multi Zone or Multi Tube?',
            '<p>These three names sound alike but describe different furnaces.</p>
<ul>
<li><strong>Multi position:</strong> one furnace that changes its angle. This is the TSU.</li>
<li><strong>Multi zone:</strong> one tube heated in several zones along its length, to give a longer even temperature. See <a href="advanced-multi-zone-tube-furnaces">multi zone tube furnaces</a>.</li>
<li><strong>Multi tube:</strong> one furnace that holds several tubes at once. See <a href="advanced-multi-tube-furnaces">multi tube furnaces</a>.</li>
</ul>
<p>The TSU12 and TSU16 are single zone furnaces with one tube. If you only work in one position, a fixed model from our <a href="tube-furnaces">tube furnace range</a> may suit you better.</p>',
            '',
        ],
        [
            'Do You Need a Work Tube?',
            '<p>The TSU12 can run without a separate work tube for simple work in air, but the TSU16 cannot.</p>
<ul>
<li><strong>TSU12:</strong> the element is wound on a tube that is part of the furnace. Add a separate work tube for aggressive processes, so that they do not contaminate the element tube.</li>
<li><strong>TSU16:</strong> the furnace is heated by rods around the tube, so a work tube is essential. It is not included, so order it with the furnace.</li>
</ul>
<p>A work tube also holds a vacuum or gas around the sample when it is fitted with gas-tight end seals. Our <a href="tube-furnaces-options-and-accessories">tube furnace accessories</a> page covers tubes and seals.</p>',
            '',
        ],
        [
            'Standard Features',
            '<p>Every TSU multi position tube furnace has:</p>
<ul>
<li>a pivot that sets the furnace at any angle from horizontal to vertical</li>
<li>a solid stop to hold that angle</li>
<li>a stand for horizontal and vertical use</li>
<li>a separate control console with a PID temperature controller</li>
<li>mesh covers over the outside to help protect the operator</li>
<li>low thermal mass insulation that saves energy</li>
</ul>',
            '',
        ],
        [
            'Options',
            '<ul>
<li><strong>Work tubes:</strong> other materials, lengths and diameters.</li>
<li><strong>End seals:</strong> triple flange gas-tight seals, for work under vacuum or gas.</li>
<li><strong>Rocking device:</strong> an electric drive that keeps the sample moving, with full guards.</li>
<li><strong>Radiation plugs:</strong> for the TSU16.</li>
<li><strong>Over-temperature protection:</strong> a separate controller.</li>
<li><strong>Programmable controllers:</strong> store several programs, each with several steps.</li>
<li><strong>Stands and mounts:</strong> tripod stands, L-stands, wall brackets and adjustable stands.</li>
</ul>
<p>If none of these sizes fits, we also build <a href="precision-custom-tube-furnaces">custom tube furnaces</a>.</p>',
            'Options',
        ],
    ],
    'faq_heading' => 'FAQs &ndash; Multi Position Tube Furnaces',
    'faqs'        => [
        [
            'What Is a Multi Position Tube Furnace?',
            '<p>A multi position tube furnace is a tube furnace that can be used horizontally, vertically or at an angle. The heated body turns on a pivot, and a solid stop holds it at the angle you set. It suits laboratories that run different experiments and do not want to buy two furnaces.</p>',
        ],
        [
            'What Temperature Can a Multi Position Tube Furnace Reach?',
            '<p>Our TSU multi position tube furnaces reach 1200&deg;C or 1600&deg;C. The TSU12 has a continuous limit of 1150&deg;C, and the TSU16 has a continuous limit of 1550&deg;C. Use the continuous figure when you plan long runs.</p>',
        ],
        [
            'Can It Run Under Vacuum or Gas?',
            '<p>Yes, with a work tube and gas-tight end seals, which are both options. The work tube keeps the vacuum or gas around the sample. Tell us the gas or vacuum level you need, so that we can suggest the right tube material and seals.</p>',
        ],
        [
            'Is a Work Tube Included?',
            '<p>A separate work tube is not included with either model. The TSU12 has a built-in tube and can run without one for simple work in air. The TSU16 cannot run without a work tube, so order it at the same time as the furnace.</p>',
        ],
        [
            'How Is It Different From a Standard Tube Furnace?',
            '<p>A standard tube furnace is made for one position, either horizontal or vertical. A multi position tube furnace turns on a pivot and can be fixed at any angle between the two. The heating works in the same way.</p>',
        ],
        [
            'Is Multi Position the Same as Multi Zone?',
            '<p>No. Multi position means the furnace can change its angle. Multi zone means the tube is heated in several zones along its length, to give a longer even temperature. The TSU12 and TSU16 are single zone, multi position furnaces.</p>',
        ],
    ],
    'send'        => ['Model or heated length', 'Maximum temperature', 'Work tube material', 'Atmosphere'],
];

require __DIR__ . '/includes/templates/product.php';
