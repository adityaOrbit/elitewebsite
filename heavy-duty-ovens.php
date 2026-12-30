<?php
$page = [
    'title'       => 'Heavy Duty Industrial Ovens 200&ndash;600&deg;C | Elite Furnaces',
    'description' => 'Heavy duty industrial ovens for large loads and batches, 200 to 600&deg;C and up to 1000 litres, with larger ovens designed to order. Get a quote.',
    'keywords'    => 'Heavy Duty Ovens, High temperature ovens, Industrial ovens, commercial ovens',
    'image'       => 'https://elitefurnaces.com/assets/images/products/heavy-duty-ovens.webp',
];

require_once __DIR__ . '/includes/templates/parts.php';

$product = [
    'code'        => 'Heavy Duty Ovens',
    'h1'          => 'Heavy Duty Industrial Ovens',
    'intro'       => '<p>A heavy duty industrial oven is a strongly built process oven for large or heavy loads. Factories and workshops use one to dry, cure or heat treat parts in batches. It is not a catering oven.</p>
<p>These heavy duty industrial ovens are manufactured and supplied by Elite Thermal Systems (Elite Furnaces), an ISO 9001:2015 certified UK furnace manufacturer. The range covers 200&deg;C to 600&deg;C, in sizes up to 1000 litres. We design larger ovens around the customer&rsquo;s process. See all our <a href="industrial-heating-ovens">industrial ovens</a>.</p>',
    'image'       => 'assets/images/products/heavy-duty-ovens.webp',
    'crumbs'      => [
        './'                       => 'Home',
        'industrial-heating-ovens' => 'Industrial Ovens',
    ],
    'facts'       => [
        'Temperature' => '200 to 600&deg;C',
        'Capacity'    => 'Up to 1000 litres',
    ],
    'tables'      => [
        [
            'Heavy Duty Oven Range',
            et_table(['Specification', 'Heavy duty ovens'], [
            ['Temperature', '200 to 600&deg;C'],
            ['Capacity', 'Up to 1000 litres'],
            ['Larger sizes', 'Designed to suit your process'],
            ['Typical work', 'Drying, curing and heat treating large batches'],
        ])
        . '<p>We confirm the chamber size, outside size and power supply in your quote, once we know the load.</p>',
        ],
    ],
    'sections'    => [
        [
            'What to Decide Before You Order a Heavy Duty Oven',
            '<p>Six decisions shape a heavy duty oven. Settle them early, because each one can change the size and the price.</p>
<ul>
<li><strong>Load size:</strong> measure the largest load, including any rack or trolley. Leave space around it so hot air can reach every side, and tell us how parts will be racked so we can plan the airflow.</li>
<li><strong>Load weight:</strong> give the total weight and the heaviest single part. The shelves, floor and stand must carry both.</li>
<li><strong>Temperature:</strong> give the process temperature, how long it is held and how even it must be across the load.</li>
<li><strong>Fumes:</strong> say whether the parts give off solvent, smoke or moisture. Flammable vapour needs a safety design from the start.</li>
<li><strong>Loading:</strong> decide between loading by hand, trolley, forklift or hoist. The choice affects the door and the floor height.</li>
<li><strong>Site:</strong> check the power supply, floor strength, ceiling height and the width of every door on the way in.</li>
</ul>',
            '',
        ],
        [
            'Heavy Duty, High Temperature or Custom Oven?',
            '<p>Choose by load size first, then by temperature.</p>'
        . et_table(['Your need', 'Best starting point'], [
            ['Up to 600&deg;C, with loads that fit 30 to 120 litres', '<a href="high-temperature-ovens">BAF high temperature oven</a>'],
            ['200 to 600&deg;C, with loads that need up to 1000 litres', 'Heavy duty oven'],
            ['Over 1000 litres', 'Heavy duty oven designed to order'],
            ['Jigs, rotation or several compartments', '<a href="precision-custom-ovens">Custom oven</a>'],
            ['Heat treatment between 600&deg;C and 700&deg;C', '<a href="air-re-circulating-furnace-750-c-maximum">BAF7 air recirculating furnace</a>, with larger units made to order'],
            ['Heat treatment above 700&deg;C', '<a href="industrial-chamber-furnaces">Industrial chamber furnace</a>'],
        ]),
            '',
        ],
    ],
    'faq_heading' => 'FAQs &ndash; Heavy Duty Industrial Ovens',
    'faqs'        => [
        [
            'What Are Large Industrial Ovens Called?',
            '<p>Large industrial ovens are often called batch ovens, box ovens or process ovens. A large industrial oven that people can enter to load is called a walk-in oven. An oven that moves parts through on a belt is called a conveyor or tunnel oven.</p>',
        ],
        [
            'What Is a Heavy Duty Industrial Oven Used For?',
            '<p>A heavy duty industrial oven is used to dry, cure or heat treat large batches of parts. Examples include curing coatings, drying components and heat treating metal parts. Our heavy duty ovens cover work from 200&deg;C to 600&deg;C.</p>',
        ],
        [
            'What Size Is a Heavy Duty Industrial Oven?',
            '<p>Our heavy duty industrial ovens hold up to 1000 litres, and we design larger ones to order. The right size is set by the load, not the volume alone. Allow space around the parts for hot air to move.</p>',
        ],
        [
            'How Hot Does a Heavy Duty Oven Get?',
            '<p>Our heavy duty ovens cover 200&deg;C to 600&deg;C. For work above 600&deg;C, choose a furnace instead. Our <a href="air-re-circulating-furnace-750-c-maximum">BAF7 air recirculating furnace</a> runs continuously at up to 700&deg;C. Our standard <a href="industrial-chamber-furnaces">industrial chamber furnaces</a> have maximum temperatures from 1200&deg;C to 1700&deg;C.</p>',
        ],
    ],
    'send'        => ['Model or volume', 'Maximum temperature', 'What you will heat', 'Power supply on site'],
    'related'     => [
        ['high-temperature-ovens', 'assets/images/products/high-temperature-ovens.webp', 'High Temperature Ovens', ''],
    ],
];

require __DIR__ . '/includes/templates/product.php';
