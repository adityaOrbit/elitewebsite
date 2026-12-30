<?php
$page = [
    'title'       => 'High Temperature Ovens 400&ndash;600&deg;C | BAF | Elite Furnaces',
    'description' => 'High temperature ovens to 400, 500 or 600&deg;C with fan air recirculation. BAF series in 30, 50 and 120 litres, 230 V single phase. UK-built. Get a quote.',
    'keywords'    => 'High Temperature Ovens, BAF series, ovens, laboratory ovens,BAF Series High-Temperature Ovens, commerical ovens, High Temperature Commercial Ovens, BAF Series Laboratory Ovens, oven temperature',
    'image'       => 'https://elitefurnaces.com/assets/images/products/high-temperature-ovens.webp',
];

require_once __DIR__ . '/includes/templates/parts.php';

$product = [
    'code'        => 'BAF',
    'h1'          => 'High Temperature Ovens &ndash; BAF Series',
    'intro'       => '<p>A high temperature oven is a laboratory or industrial oven that heats samples and parts well above the range of a standard drying oven, often to 400&deg;C or more. It is also called a high temp oven. Most use a fan to keep hot air moving around the load.</p>
<p>These high temperature ovens are manufactured and supplied by Elite Thermal Systems (Elite Furnaces), an ISO 9001:2015 certified UK furnace manufacturer. The BAF series has maximum temperatures of 400&deg;C, 500&deg;C and 600&deg;C, in 30, 50 and 120-litre sizes. They are front-loading ovens and part of our range of <a href="industrial-heating-ovens">industrial ovens</a>.</p>',
    'image'       => 'assets/images/products/high-temperature-ovens.webp',
    'crumbs'      => [
        './'                       => 'Home',
        'industrial-heating-ovens' => 'Industrial Ovens',
    ],
    'facts'       => [
        'Maximum temperature' => '400, 500 or 600&deg;C',
        'Capacity'            => '30, 50 or 120 litres',
        'Supply'              => '230 V single-phase',
    ],
    'tables'      => [
        [
            'High Temperature Oven Models and Specifications',
            '<p>There are ten BAF models: nine fan ovens and one oven without a fan. Every model works from 40&deg;C and runs on a 230 V single-phase supply.</p>'
        . et_table(['Size', 'Chamber H &times; W &times; D', 'Outside H &times; W &times; D', 'Shelves supplied / positions', 'Maximum load height', 'Weight'], [
            ['30 litres', '250 &times; 250 &times; 500 mm', '777 &times; 635 &times; 1020 mm', '2 / 2', '200 mm', '80 kg'],
            ['50 litres', '350 &times; 320 &times; 450 mm', '892 &times; 805 &times; 1020 mm', '2 / 3', '275 mm', '120 kg'],
            ['120 litres', '500 &times; 480 &times; 500 mm', '1092 &times; 1005 &times; 1020 mm', '3 / 4', '450 mm', '145 kg'],
        ])
        . '<p>Power depends on the chamber size and the maximum temperature. Each link opens the data sheet for that model.</p>'
        . et_table(['Size', 'BAF400, 400&deg;C', 'BAF500, 500&deg;C', 'BAF600, 600&deg;C'], [
            ['30 litres', '<a href="https://elitefurnaces.com/datasheets/high-temperature-ovens-baf-400-30-SS-F-DIG.pdf" target="_blank" rel="noopener">2 kW</a>', '<a href="https://elitefurnaces.com/datasheets/high-temperature-ovens-baf-500-30-SS-F-DIG.pdf" target="_blank" rel="noopener">3 kW</a>', '<a href="https://elitefurnaces.com/datasheets/high-temperature-ovens-baf-600-30-SS-F-DIG.pdf" target="_blank" rel="noopener">3 kW</a>'],
            ['50 litres', '<a href="https://elitefurnaces.com/datasheets/high-temperature-ovens-baf-400-50-SS-F-DIG.pdf" target="_blank" rel="noopener">3 kW</a>', '<a href="https://elitefurnaces.com/datasheets/high-temperature-ovens-baf-500-50-SS-F-DIG.pdf" target="_blank" rel="noopener">4 kW</a>', '<a href="https://elitefurnaces.com/datasheets/high-temperature-ovens-baf-600-50-SS-F-DIG.pdf" target="_blank" rel="noopener">4 kW</a>'],
            ['50 litres, no fan', '<a href="https://elitefurnaces.com/datasheets/high-temperature-ovens-baf-400-50-SS-DIG.pdf" target="_blank" rel="noopener">3 kW</a>', 'Not in the range', 'Not in the range'],
            ['120 litres', '<a href="https://elitefurnaces.com/datasheets/high-temperature-ovens-baf-400-120-SS-F-DIG.pdf" target="_blank" rel="noopener">5 kW</a>', '<a href="https://elitefurnaces.com/datasheets/high-temperature-ovens-baf-500-120-SS-F-DIG.pdf" target="_blank" rel="noopener">6 kW</a>', '<a href="https://elitefurnaces.com/datasheets/high-temperature-ovens-baf-600-120-SS-F-DIG.pdf" target="_blank" rel="noopener">6 kW</a>'],
        ])
        . '<p>The 50-litre fan ovens are rated at &plusmn;5&deg;C temperature uniformity and &plusmn;1&deg;C stability. Uniformity is how even the temperature is across the chamber. Stability is how closely the oven holds its set temperature over time.</p>',
        ],
    ],
    'sections'    => [
        [
            'How Does Air Recirculation Work in a BAF Oven?',
            '<p>In a BAF fan oven, a fan draws air from the rear of the chamber and passes it over heating elements in ducts on each side. The heated air enters at the front, flows over the load and returns to the fan.</p>
<ul>
<li><strong>Heating elements:</strong> Incoloy-sheathed elements sit in the side ducts, outside the chamber.</li>
<li><strong>Vent:</strong> a small part of the air leaves through the top of the chamber, so fumes can go to your own extraction system. The vent is not explosion protection.</li>
<li><strong>Chamber:</strong> the interior is stainless steel.</li>
<li><strong>Door:</strong> heavy duty hinges and catches are standard, with high temperature seals on the door and chamber.</li>
</ul>',
            'How it works',
        ],
        [
            'Fan or No Fan: Which High Temperature Oven Is Better?',
            '<p>A fan oven suits most work, because moving air heats the load faster and more evenly. An oven without a fan suits work where dust must not blow onto the sample.</p>'
        . et_table(['Specification', 'Fan models', 'BAF400/50 without a fan'], [
            ['Best for', 'Even heating of parts and samples', 'Dust-free work'],
            ['Maximum temperature', '400, 500 or 600&deg;C', '400&deg;C'],
            ['Size', '30, 50 or 120 litres', '50 litres'],
            ['Elements', 'In ducts on each side', 'Outside the liner on both sides, top and bottom'],
            ['Interior', 'Stainless steel', 'Fully welded stainless steel, sealed off from insulation fibres'],
        ]),
            '',
        ],
        [
            'Which High Temperature Oven Do You Need?',
            '<p>Start with the highest temperature your process needs, then check the size of the load. A BAF high temperature oven suits loads that fit 30 to 120 litres at up to 600&deg;C.</p>'
        . et_table(['Your need', 'Best starting point'], [
            ['Drying and heating up to 250 or 300&deg;C', '<a href="general-purpose-ovens">General purpose laboratory oven</a>'],
            ['Up to 600&deg;C, with loads that fit 30 to 120 litres', 'BAF high temperature oven'],
            ['Up to 600&deg;C, with loads that need up to 1000 litres', '<a href="heavy-duty-ovens">Heavy duty oven</a>'],
            ['Between 600&deg;C and 700&deg;C', '<a href="air-re-circulating-furnace-750-c-maximum">BAF7 air recirculating furnace</a>, 750&deg;C maximum and 700&deg;C continuous'],
            ['A special size, fixture or layout', '<a href="precision-custom-ovens">Custom oven</a>'],
        ])
        . '<p>Check the load height as well as the volume. The 30-litre oven takes loads up to 200 mm high, and the 120-litre oven takes loads up to 450 mm.</p>',
            '',
        ],
        [
            'Controls and Options for High Temperature Ovens',
            '<p>Every BAF oven has a digital PID controller, which adjusts the power to hold the set temperature. You can add:</p>
<ul>
<li>independent over-temperature protection</li>
<li>a multi-segment controller that stores several heating programs</li>
<li>extra shelves</li>
<li>extra vents</li>
<li>calibration certificates</li>
</ul>
<p>Over-temperature protection is worth adding if the oven will run unattended or hold valuable samples. For the 50-litre fan ovens, we advise heating at 5 to 10&deg;C per minute, because slower heating is kinder to the oven parts.</p>',
            'Options',
        ],
    ],
    'faq_heading' => 'FAQs &ndash; High Temperature Ovens',
    'faqs'        => [
        [
            'What Is a High Temperature Oven Used For?',
            '<p>A high temperature oven is used for drying, curing, ageing and heat treating samples or parts at temperatures a standard laboratory oven cannot reach. Laboratories use one for testing and small batches. Production teams use one for small parts that need even heat.</p>',
        ],
        [
            'Can an Oven Reach 500&deg;C?',
            '<p>Yes. A BAF500 oven reaches 500&deg;C, and a BAF600 oven reaches 600&deg;C. Both come in 30, 50 and 120-litre sizes. Most home ovens stop at around 250&deg;C, so work at 500&deg;C needs a laboratory or industrial oven built for it.</p>',
        ],
        [
            'What Is the Difference Between a High Temperature Oven and a Furnace?',
            '<p>A high temperature oven heats mainly with moving hot air, and our ovens reach 600&deg;C. A furnace is built for higher temperatures, where most of the heat reaches the load as radiation. Our <a href="chamber-heating-solutions">chamber furnaces</a> reach 1800&deg;C.</p>',
        ],
        [
            'What Size Is a High Temperature Laboratory Oven?',
            '<p>BAF high temperature laboratory ovens hold 30, 50 or 120 litres. The 30-litre oven is 777 mm high, 635 mm wide and 1020 mm deep on the outside. The 120-litre oven is 1092 mm high, 1005 mm wide and 1020 mm deep.</p>',
        ],
        [
            'What Power Supply Does a High Temperature Oven Need?',
            '<p>Every BAF high temperature oven runs on a 230 V single-phase supply. Power ranges from 2 kW for the BAF400 30-litre oven to 6 kW for the 120-litre BAF500 and BAF600. The 3 kW models are at the limit of a 13 A socket, and the 4 to 6 kW models need more than one can supply. Ask a qualified electrician about the connection.</p>',
        ],
        [
            'How Much Does a High Temperature Oven Cost?',
            '<p>The price of a high temperature oven depends on its maximum temperature, chamber size and controller. Over-temperature protection, extra shelves and calibration add to the total. Send your process and load size through the <a href="contactus">Request a Quote</a> form for a price.</p>',
        ],
    ],
    'send'        => ['Model or volume', 'Maximum temperature', 'What you will heat', 'Power supply on site'],
    'related'     => [
        ['heavy-duty-ovens', 'assets/images/products/heavy-duty-ovens.webp', 'Heavy Duty Ovens', ''],
    ],
];

require __DIR__ . '/includes/templates/product.php';
