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
    'intro'         => '<p>A custom industrial oven is an oven designed around one load and one process. Custom ovens are also called bespoke industrial ovens or custom-built industrial ovens. Laboratories and factories use them when a standard <a href="industrial-heating-ovens">industrial oven</a> does not suit the size, shape or temperature of the job.</p>
<p>These custom ovens are designed, manufactured and supplied by Elite Thermal Systems (Elite Furnaces), an ISO 9001:2015 certified UK furnace manufacturer.</p>',
    'image'         => 'assets/images/products/custom-ovens.webp',
    'crumbs'        => [
        './'                                => 'Home',
        'tailored-custom-furnace-solutions' => 'Custom Furnaces',
    ],
    'facts'         => [
        'Temperatures built' => 'Up to 600&deg;C',
        'Largest shown'      => '730 litres',
    ],
    'range_heading' => 'Custom Ovens We Have Built',
    'cards'         => [
        [
            '',
            'assets/images/products/4000-c-capacity-730-litres.webp',
            'Large chamber oven, 730 litres, 400&deg;C',
            '',
            [],
        ],
        [
            '',
            'assets/images/products/4000-c-capacity-27-litres-per-compartment.webp',
            'Curing oven for powder coated parts, 27 litres per compartment, 400&deg;C',
            '',
            [],
        ],
        [
            '',
            'assets/images/products/4000-c.webp',
            'Oven with jigs for flow soldering heat sink assemblies, 400&deg;C',
            '',
            [],
        ],
        [
            '',
            'assets/images/products/600degC-capacity-250-litres.webp',
            'Annealing oven for the glass of thermionic valves (vacuum tubes), 250 litres, 600&deg;C',
            '',
            [],
        ],
        [
            '',
            'assets/images/products/300-c.webp',
            'Oven with a variable speed rotating jig for eight acid digestion vessels, 300&deg;C',
            '',
            [],
        ],
        [
            '',
            'assets/images/products/300-c-600-c-capacity-610-litres.webp',
            'Dual oven rig for thermal tests on insulation, 300&deg;C and 600&deg;C',
            '',
            [],
        ],
        [
            '',
            'assets/images/products/500degc-capacity-610-litres.webp',
            'Ovens for treating the glass of thermionic valves (vacuum tubes), 610 litres, 500&deg;C',
            '',
            [],
        ],
        [
            '',
            'assets/images/products/450-c-capacity-75mm-diameter-500mm-heated-length.webp',
            'Three-zone tube oven with a loading system for indium wafers, 75 mm diameter, 450&deg;C',
            '',
            [],
        ],
        [
            '',
            'assets/images/products/air-recirculating-oven-1.webp',
            'Air recirculating oven BAF250/720 with the drop-down door open, 720 litres, 250&deg;C',
            '',
            [],
        ],
        [
            '',
            'assets/images/products/air-recirculating-oven-2.webp',
            'Air recirculating oven BAF250/720 with the door closed, 720 litres, 250&deg;C',
            '',
            [],
        ],
        [
            '',
            'assets/images/products/general-purpose-oven.webp',
            'General purpose oven, 350 litres, 250&deg;C',
            '',
            [],
        ],
        [
            '',
            'assets/images/products/general-purpose-oven-gp-350-ss-250.webp',
            'General purpose oven GP-350-SS-250, 350 litres, 250&deg;C',
            '',
            [],
        ],
    ],
    'range_intro'   => '<p>We have built custom annealing ovens for glass, curing ovens for powder coated parts and test ovens for insulation. The custom ovens below cover 250&deg;C to 600&deg;C, with chambers of up to 730 litres.</p>',
    'show'          => 6,
    'sections'      => [
        [
            'What Can Be Customised on an Industrial Oven?',
            '<p>Your load decides the size and shape of a custom heating oven. Your process decides the temperature, the heating and the controls. We can change one feature or combine several in a new design:</p>
<ul>
<li><strong>Chamber:</strong> the size and shape, with one chamber or several separate compartments</li>
<li><strong>Fixtures:</strong> jigs (frames that hold the parts), including jigs that turn the parts during heating</li>
<li><strong>Loading:</strong> pull-out trays, a drop-down door or a loading system</li>
<li><strong>Heating:</strong> a fan that moves hot air around the load, or three heated zones along a tube</li>
<li><strong>Two ovens in one:</strong> two ovens on one frame, each at its own temperature</li>
</ul>',
        ],
        [
            'How to Choose Between a Standard and a Custom Oven',
            '<p>Choose a standard oven when your load fits and the temperature is right. Choose a custom oven when the load, the fixture or your space needs a different design.</p>'
        . et_table(['What you need', 'Best oven or furnace to choose'], [
            ['To dry or heat laboratory samples at up to 300&deg;C', '<a href="general-purpose-ovens">General purpose laboratory oven</a>'],
            ['To heat loads at up to 600&deg;C in a 30 to 120 litre chamber', '<a href="high-temperature-ovens">High temperature oven</a>'],
            ['To heat large loads at 200&deg;C to 600&deg;C in a chamber of up to 1000 litres', '<a href="heavy-duty-ovens">Heavy duty oven</a>'],
            ['To hold parts in jigs, turn them or heat them in separate compartments', 'Custom industrial oven'],
            ['To heat loads at 600&deg;C to 700&deg;C in a 15 to 45 litre chamber', '<a href="air-re-circulating-furnace-750-c-maximum">Air recirculating furnace</a>'],
            ['To heat loads above 700&deg;C', '<a href="industrial-chamber-furnaces">Industrial chamber furnace</a> or <a href="tailored-custom-furnace-solutions">custom furnace</a>'],
        ]),
        ],
    ],
    'send'          => ['Maximum temperature', 'Chamber size', 'What you will heat', 'Power supply on site'],
    'faq_heading'   => 'FAQs &ndash; Custom Industrial Ovens',
    'faqs'          => [
        [
            'How Large Can a Custom Industrial Oven Be?',
            '<p>We can design custom industrial ovens larger than 1000 litres. The largest one on this page holds 730 litres. The size depends on your load, the space hot air needs around it and the doorways on your site.</p>',
        ],
        [
            'What Is the Difference Between a Custom Oven and a Custom Furnace?',
            '<p>The main difference between a custom oven and a custom furnace is temperature. The custom ovens on this page reach up to 600&deg;C and suit drying, curing and some annealing (heating and slow cooling to reduce stress). Our custom furnaces reach up to 1800&deg;C.</p>',
        ],
        [
            'How Much Does a Custom Industrial Oven Cost?',
            '<p>The price of a custom industrial oven depends on its size, maximum temperature, fixtures and controls. Send us your process, load size and temperature through the <a href="contactus">Request a Quote</a> form for a price.</p>',
        ],
    ],
];

require __DIR__ . '/includes/templates/category.php';
