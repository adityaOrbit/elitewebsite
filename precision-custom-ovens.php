<?php
$page = [
    'title'       => 'Custom Industrial Ovens to 600&deg;C | UK Built | Elite Furnaces',
    'description' => 'Custom industrial and laboratory ovens to 600&deg;C, designed and built in the UK around your load, process and controls. See ovens we have built. Get a quote.',
    'keywords'    => 'Precision ovens from 300°C to 600°C with capacities up to 730L, including compact and multi-compartment options. Contact Elite Furnace for custom solutions!',
    'image'       => 'https://elitefurnaces.com/assets/images/products/custom-ovens.webp',
];

require_once __DIR__ . '/includes/templates/parts.php';

$category = [
    'name'          => 'Custom Ovens',
    'h1'            => 'Custom Industrial Ovens',
    'intro'         => '<p>A custom industrial oven is an oven designed around one load and one process, rather than picked from a standard range. Custom ovens are also called custom-built or bespoke industrial ovens. They are used when the size, shape, fixture or temperature of a job does not suit a standard model.</p>
<p>These custom ovens are designed, manufactured and supplied by Elite Thermal Systems (Elite Furnaces), an ISO 9001:2015 certified UK furnace manufacturer. The custom ovens shown here reach up to 600&deg;C and hold up to 730 litres, for laboratories and industry.</p>',
    'image'         => 'assets/images/products/custom-ovens.webp',
    'crumbs'        => [
        './'                                => 'Home',
        'tailored-custom-furnace-solutions' => 'Custom Furnaces',
    ],
    'facts'         => [
        'Temperatures built' => 'Up to 600&deg;C',
        'Largest shown'      => '730 litres',
    ],
    'range_heading' => 'Custom Industrial Ovens We Have Built',
    'cards'         => [
        [
            '',
            'assets/images/products/4000-c-capacity-730-litres.webp',
            'Custom 400&deg;C oven with a 730-litre chamber on a steel stand, door open',
            '',
            [],
        ],
        [
            '',
            'assets/images/products/4000-c-capacity-27-litres-per-compartment.webp',
            'Custom 400&deg;C curing oven with separate pull-out compartments for powder coated parts',
            '',
            [],
        ],
        [
            '',
            'assets/images/products/4000-c.webp',
            'Custom 400&deg;C oven on wheels with jigs for flow soldering heat sink assemblies',
            '',
            [],
        ],
        [
            '',
            'assets/images/products/600degC-capacity-250-litres.webp',
            'Custom 600&deg;C, 250-litre glass annealing oven with shelves, door open',
            '',
            [],
        ],
        [
            '',
            'assets/images/products/500degc-capacity-610-litres.webp',
            'Custom 500&deg;C, 610-litre ovens for treating glass envelopes',
            '',
            [],
        ],
        [
            '',
            'assets/images/products/300-c-600-c-capacity-610-litres.webp',
            'Dual 300&deg;C and 600&deg;C oven rig for thermal tests on insulation',
            '',
            [],
        ],
        [
            '',
            'assets/images/products/300-c.webp',
            'Custom 300&deg;C oven with a rotating jig for eight acid digestion vessels',
            '',
            [],
        ],
        [
            '',
            'assets/images/products/450-c-capacity-75mm-diameter-500mm-heated-length.webp',
            'Three-zone 450&deg;C tube oven with a loading system for indium wafers',
            '',
            [],
        ],
        [
            '',
            'assets/images/products/air-recirculating-oven-1.webp',
            'BAF250/720 air recirculating oven with the drop-down door open',
            '',
            [],
        ],
        [
            '',
            'assets/images/products/air-recirculating-oven-2.webp',
            'BAF250/720 air recirculating oven with the door closed',
            '',
            [],
        ],
        [
            '',
            'assets/images/products/general-purpose-oven.webp',
            'General purpose oven, 250&deg;C and 350 litres',
            '',
            [],
        ],
        [
            '',
            'assets/images/products/general-purpose-oven-gp-350-ss-250.webp',
            'GP-350-SS-250 general purpose oven, 250&deg;C and 350 litres',
            '',
            [],
        ],
    ],
    'range_intro'   => '<p>Each of these custom ovens was designed for a customer&rsquo;s process. They show what can be changed, not the limits of what we can build.</p>',
    'range_after'   => et_table(['Oven', 'Temperature', 'Size', 'Built for'], [
            ['Large chamber oven', '400&deg;C', '730 litres', 'One customer&rsquo;s process'],
            ['Multi-compartment curing oven', '400&deg;C', '27 litres per compartment', 'Curing powder coated parts'],
            ['Oven with jigs', '400&deg;C', 'Set by the assemblies', 'Flow soldering of heat sink assemblies'],
            ['Glass annealing oven', '600&deg;C', '250 litres', 'Annealing the glass envelopes of thermionic valves'],
            ['Glass treatment oven', '500&deg;C', '610 litres', 'Treating the glass envelopes of thermionic valves'],
            ['Dual oven rig', '300&deg;C and 600&deg;C', 'Samples of 300 &times; 300 mm', 'Thermal performance tests on insulation'],
            ['Oven with a rotating jig', '300&deg;C', '8 acid digestion vessels', 'Turning the vessels at variable speed'],
            ['Three-zone tube oven', '450&deg;C', '75 mm diameter &times; 500 mm heated length', 'Treating indium wafers, with a loading system'],
            ['BAF250/720 air recirculating oven', '250&deg;C', '720 litres', 'Laboratory and light industrial drying and heating'],
            ['General purpose oven', '250&deg;C', '350 litres', 'Laboratory and light industrial drying and heating'],
        ]),
    'show'          => 6,
    'sections'      => [
        [
            'What Can Be Changed on a Custom Oven?',
            '<p>Most parts of a custom oven can be changed to suit the job, including:</p>
<ul>
<li><strong>Chamber size:</strong> from small compartments of 27 litres to a single 730-litre chamber.</li>
<li><strong>Layout:</strong> one chamber, several compartments, or two ovens on one rig at different temperatures.</li>
<li><strong>Fixtures:</strong> jigs that hold assemblies, or a rotating jig with variable speed.</li>
<li><strong>Loading:</strong> pull-out compartments, a drop-down door or a loading system.</li>
<li><strong>Heating:</strong> air recirculation, or three heated zones along a tube.</li>
<li><strong>Controls:</strong> chosen to suit your process.</li>
</ul>
<p>If your process gives off fumes or solvent vapour, tell us at the start. Extraction and safety features have to be part of the design.</p>',
        ],
        [
            'Do You Need a Custom Oven or a Standard One?',
            '<p>Choose a standard oven if the load fits and the temperature is right. Choose a custom oven when the load, the fixture or the space rules that out.</p>'
        . et_table(['Your need', 'Best starting point'], [
            ['Up to 600&deg;C, with loads that fit 30 to 120 litres', '<a href="high-temperature-ovens">BAF high temperature oven</a>'],
            ['200 to 600&deg;C, with loads that need up to 1000 litres', '<a href="heavy-duty-ovens">Heavy duty oven</a>'],
            ['Laboratory drying up to 250 or 300&deg;C', '<a href="general-purpose-ovens">General purpose laboratory oven</a>'],
            ['Jigs, rotation, compartments or an unusual shape', 'Custom oven'],
            ['Between 600&deg;C and 700&deg;C', '<a href="air-re-circulating-furnace-750-c-maximum">BAF7 air recirculating furnace</a>'],
            ['Higher temperatures, or a special furnace', '<a href="tailored-custom-furnace-solutions">Custom furnace</a>'],
        ])
        . '<p>Our full standard range is on the <a href="industrial-heating-ovens">industrial ovens</a> page.</p>',
        ],
    ],
    'send'          => ['Maximum temperature', 'Chamber size', 'What you will heat', 'Power supply on site'],
    'faq_heading'   => 'FAQs &ndash; Custom Industrial Ovens',
    'faqs'          => [
        [
            'What Is a Custom Industrial Oven?',
            '<p>A custom industrial oven is an oven built to order for one process. The chamber size, layout, fixtures, loading and controls are chosen to suit the customer&rsquo;s parts. One example is our 400&deg;C oven with jigs, which holds heat sink assemblies while they are soldered.</p>',
        ],
        [
            'How Hot Can a Custom Oven Go?',
            '<p>The custom ovens shown on this page reach between 250&deg;C and 600&deg;C. Work above 600&deg;C usually needs a furnace instead of an oven. Our custom furnaces reach up to 1800&deg;C, so send us the process temperature and we will advise which one fits.</p>',
        ],
        [
            'How Large Can a Custom Oven Be?',
            '<p>The largest custom oven shown on this page has a 730-litre chamber. Our heavy duty ovens hold up to 1000 litres, and we can design larger ovens to suit a process. Send the size of the load and we will work out the chamber around it.</p>',
        ],
        [
            'What Is the Difference Between a Custom Oven and a Custom Furnace?',
            '<p>A custom oven heats mainly with hot air, and ours reach 600&deg;C. It suits drying, curing and lower temperature annealing. A custom furnace is built for higher temperatures, up to 1800&deg;C, and suits work such as sintering, melting and high temperature testing.</p>',
        ],
        [
            'How Much Does a Custom Oven Cost?',
            '<p>The price of a custom oven depends on its size, maximum temperature, fixtures and controls. The design work for a one-off oven is also part of the price. Send your process through the <a href="contactus">Request a Quote</a> form for a price.</p>',
        ],
    ],
];

require __DIR__ . '/includes/templates/category.php';
