<?php
$page = [
    'title'       => 'Rapid Heating Chamber Furnaces to 1300&deg;C | Elite Furnaces',
    'description' => 'Rapid heating chamber furnaces for small, light loads. BCFR12 to 1200&deg;C and BCFR13 to 1300&deg;C in 5, 15 and 25 litres, with 8-program control. Get a quote.',
    'keywords'    => 'Rapid Heating Furnaces, Fast heating furnace, Muffle furnace, RAPID HEATING, RAPID HEATING CHAMBER FURNACE, BCFR12, BCFR13',
    'image'       => 'https://elitefurnaces.com/assets/images/products/rapid-heating-chamber-furnaces.webp',
];

require_once __DIR__ . '/includes/templates/parts.php';

$product = [
    'code'        => 'BCFR12 and BCFR13',
    'h1'          => 'Rapid Heating Chamber Furnaces BCFR12 and BCFR13',
    'intro'       => '<p>A rapid heating chamber furnace is a laboratory box furnace built to heat and cool quickly. It has light insulation and open wire elements, so little of the heat goes into warming the furnace itself.</p>
<p>These rapid heating chamber furnaces are manufactured and supplied by Elite Thermal Systems (Elite Furnaces), an ISO 9001:2015 certified UK furnace manufacturer. The BCFR12 reaches 1200&deg;C and the BCFR13 reaches 1300&deg;C. Both suit light and medium loads. They are not suitable for large samples with a high mass.</p>',
    'image'       => 'assets/images/products/rapid-heating-chamber-furnaces.webp',
    'crumbs'      => [
        './'                           => 'Home',
        'chamber-heating-solutions'    => 'Chamber Furnaces',
        'laboratory-heating-solutions' => 'Laboratory Furnaces',
    ],
    'facts'       => [
        'Maximum temperature'    => '1200 or 1300&deg;C',
        'Continuous temperature' => '1100 or 1200&deg;C',
        'Chamber capacity'       => '5 to 25 litres',
    ],
    'tables'      => [
        [
            'Rapid Heating Chamber Furnace Specifications',
            '<p>The BCFR12 and BCFR13 differ in their temperature limits. At each capacity, the two models have the same case size, power and weight.</p>'
        . et_table(['Specification', 'BCFR12', 'BCFR13'], [
            ['Maximum temperature', '1200&deg;C', '1300&deg;C'],
            ['Maximum continuous temperature', '1100&deg;C', '1200&deg;C'],
            ['Capacities', '5, 15 and 25 litres', '5, 15 and 25 litres'],
            ['Thermocouple', 'Type R', 'Type R'],
            ['Datasheet', '&ndash;', '&ndash;'],
            ['Quote', '<a href="contactus?product=BCFR12">Get a quote</a>', '<a href="contactus?product=BCFR13">Get a quote</a>'],
        ]),
        ],
        [
            'Models and sizes',
            ['Chamber<br>(H x W x D, mm)', 'Outside<br>(H x W x D, mm)', 'Maximum power', 'Supply', 'Weight'],
            [
                ['BCFR12/5', 'https://elitefurnaces.com/datasheets/rapid-heating-chamber-furnaces-bcfr-12-5.pdf', '150 &times; 150 &times; 255', '680 &times; 535 &times; 520', '2.75 kW', '230 V, 1-phase', '45 kg'],
                ['BCFR12/15', 'https://elitefurnaces.com/datasheets/rapid-heating-chamber-furnaces-bcfr-12-15.pdf', '230 &times; 230 &times; 300', '730 &times; 585 &times; 645', '5.0 kW', '230 V, 1-phase', '58 kg'],
                ['BCFR12/25', 'https://elitefurnaces.com/datasheets/rapid-heating-chamber-furnaces-bcfr-12-25.pdf', '250 &times; 250 &times; 400', '780 &times; 635 &times; 695', '9.0 kW', '400 V, 3-phase', '72 kg'],
                ['BCFR13/5', 'https://elitefurnaces.com/datasheets/rapid-heating-chamber-furnaces-bcfr-13-5.pdf', 'On request', '680 &times; 535 &times; 520', '2.75 kW', '230 V, 1-phase', '45 kg'],
                ['BCFR13/15', 'https://elitefurnaces.com/datasheets/rapid-heating-chamber-furnaces-bcfr-13-15.pdf', '230 &times; 230 &times; 300', '730 &times; 585 &times; 645', '5.0 kW', '230 V, 1-phase', '58 kg'],
                ['BCFR13/25', 'https://elitefurnaces.com/datasheets/rapid-heating-chamber-furnaces-bcfr-13-25.pdf', '250 &times; 250 &times; 400', '780 &times; 635 &times; 695', '9.0 kW', '400 V, 3-phase', '72 kg'],
            ],
        ],
    ],
    'note'        => '<p>Outside sizes are indicative.</p>',
    'sections'    => [
        [
            'How Does a Rapid Heating Chamber Furnace Heat So Quickly?',
            '<p>A rapid heating chamber furnace heats quickly because its walls hold little heat and its elements face the load directly.</p>
<ul>
<li><strong>Low thermal mass insulation.</strong> Light insulation takes less energy to warm than heavy brick. It also has less heat to give up when the cycle ends, so the chamber cools faster.</li>
<li><strong>Open elements on three faces.</strong> Coiled wire elements sit on two sides and the roof of the chamber. They radiate heat straight to the load.</li>
</ul>
<p>Heat-up time still depends on the load. A heavy sample takes longer to heat right through, even in a fast furnace.</p>',
            'How it works',
        ],
        [
            'BCFR12 or BCFR13?',
            '<p>Check two figures: the highest temperature you need, and the temperature you hold for long periods. The BCFR12 has a maximum of 1200&deg;C and runs continuously at up to 1100&deg;C. The BCFR13 has a maximum of 1300&deg;C and runs continuously at up to 1200&deg;C. If you hold samples between 1100 and 1200&deg;C, choose the BCFR13.</p>',
            '',
        ],
        [
            'When Should You Choose a Different Furnace?',
            '<p>Choose a different furnace if your load is heavy, your work is simple, or you need more than 1300&deg;C.</p>'
        . et_table(['Your need', 'Furnace to choose'], [
            ['Light, general firing up to 1100&deg;C', '<a href="economy-chamber-furnaces">Economy chamber furnace BCF11</a>'],
            ['General heat treatment up to 1200 or 1300&deg;C', '<a href="general-purpose-chamber-furnaces-bcf">General purpose BCF12 and BCF13</a>'],
            ['Heavier loads up to 1200&deg;C', '<a href="chamber-furnaces-with-embedded-slab-heating-elements">Chamber furnaces with slab heating elements</a>'],
            ['Work at 1400 to 1600&deg;C', '<a href="high-temperature-chamber-furnaces">High temperature chamber furnaces</a>'],
        ])
        . '<p>You can also compare all <a href="laboratory-heating-solutions">laboratory chamber furnaces</a> or the full <a href="chamber-heating-solutions">chamber furnace range</a>.</p>',
            '',
        ],
        [
            'Standard Features',
            '<p>Every BCFR rapid heating furnace has:</p>
<ul>
<li>open wire elements on two sides and the roof</li>
<li>low thermal mass insulation for fast heating and cooling</li>
<li>an insulated door that opens upwards and outwards, with its hot face away from the operator</li>
<li>a safety switch that cuts power to the elements when the door is opened</li>
<li>an Elite controller that stores 8 programs, each with 8 segments</li>
<li>a chimney</li>
<li>a steel case with a blue epoxy powder finish</li>
</ul>',
            '',
        ],
        [
            'Options',
            '<ul>
<li><strong>Over-temperature protection:</strong> a separate system that guards the furnace and the load.</li>
<li><strong>Timer:</strong> a 7-day, 24-hour timer.</li>
<li><strong>Controllers:</strong> Eurotherm controllers, or others that store more programs.</li>
<li><strong>Fume removal:</strong> a powered exhaust, or a chimney with a fan.</li>
<li><strong>Gas:</strong> a gas inlet and a flowmeter.</li>
<li><strong>Chamber:</strong> ceramic liners, or an access or viewing port.</li>
<li><strong>Monitoring:</strong> a temperature indicator and i-Tools software.</li>
<li><strong>Other sizes:</strong> larger chambers are made to order. See <a href="custom-chamber-furnaces">custom chamber furnaces</a>.</li>
</ul>',
            'Options',
        ],
    ],
    'faq_heading' => 'FAQs &ndash; Rapid Heating Chamber Furnaces',
    'faqs'        => [
        [
            'What Is a Rapid Heating Chamber Furnace?',
            '<p>A rapid heating chamber furnace is a box furnace made for fast heating and cooling cycles. Its light insulation stores little heat, and its wire elements face the load. Our BCFR12 and BCFR13 models do this at up to 1200 and 1300&deg;C, with chambers from 5 to 25 litres.</p>',
        ],
        [
            'What Is the Difference Between the BCFR12 and BCFR13?',
            '<p>The BCFR12 has a maximum of 1200&deg;C and a continuous limit of 1100&deg;C. The BCFR13 has a maximum of 1300&deg;C and a continuous limit of 1200&deg;C. Both come in 5, 15 and 25 litre sizes, with the same power and outside size for each capacity.</p>',
        ],
        [
            'Can It Take a Heavy Load?',
            '<p>No. The BCFR12 and BCFR13 are made for light and medium loads. They are not suitable for a large sample with a high mass. For heavier loads up to 1200&deg;C, look at our chamber furnaces with slab heating elements, or send us the weight for advice.</p>',
        ],
        [
            'Which Sizes Need a Three-Phase Supply?',
            '<p>The 25 litre models need a three-phase supply. The BCFR12/25 and BCFR13/25 use 9.0 kW at 400 V. The 5 and 15 litre models run on 230 V, single-phase. The 15 litre models use 5.0 kW, which is about 22 A, so they need more than a 13 A plug.</p>',
        ],
        [
            'Does the Furnace Also Cool Quickly?',
            '<p>Yes. The BCFR furnaces are designed for fast cooling as well as fast heating. The insulation has a low thermal mass, so it stores less heat to lose when the cycle ends. How long cooling takes depends on the load and the starting temperature.</p>',
        ],
    ],
    'send'        => ['Model or chamber size', 'Maximum temperature', 'What you will heat', 'Atmosphere'],
    'related'     => [
        ['air-re-circulating-furnace-750-c-maximum', 'assets/images/products/air-re-circulating-furnaces.webp', 'Air re-circulating furnace, 750&deg;C', ''],
        ['high-temperature-chamber-furnaces-1700-c-to-1800-c-maximum', 'assets/images/products/high-temperature-chamber-furnaces-1700-c-to-1800-c-maximum.webp', 'Chamber furnaces to 1800&deg;C', ''],
        ['top-loading-chamber-furnaces', 'assets/images/products/top-loading-chamber-furnaces.webp', 'Top loading furnaces', ''],
        ['bottom-loading-chamber-furnaces', 'assets/images/products/bottom-loading-chamber-furnaces.webp', 'Bottom loading furnaces', ''],
    ],
];

require __DIR__ . '/includes/templates/product.php';
