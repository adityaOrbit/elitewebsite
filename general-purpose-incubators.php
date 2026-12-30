<?php
$page = [
    'title'       => 'General Purpose Incubators to 100&deg;C | GPI | Elite Furnaces',
    'description' => 'General purpose incubators to 100&deg;C, wax incubators and hot air sterilisers to 250&deg;C. Convection or fan, clad or stainless steel chamber. Get a quote.',
    'keywords'    => 'General Purpose Incubators, Convection Oven, Low temperature Ovens, Laboratory Ovens',
    'image'       => 'https://elitefurnaces.com/assets/images/products/general-purpose-incubators.webp',
];

require_once __DIR__ . '/includes/templates/parts.php';

$product = [
    'code'        => 'Incubators and Sterilisers',
    'h1'          => 'General Purpose Incubators',
    'intro'       => '<p>A general purpose incubator is an insulated laboratory cabinet that holds samples at a steady temperature above room temperature. A wax incubator does the same job for melting wax and keeping it liquid. A hot air steriliser is a hotter cabinet that sterilises dry items with heat.</p>
<p>These general purpose incubators, wax incubators and hot air sterilisers are manufactured and supplied by Elite Thermal Systems (Elite Furnaces), an ISO 9001:2015 certified UK furnace manufacturer. The incubators reach 100&deg;C and the steriliser reaches 250&deg;C. They are part of our range of <a href="industrial-heating-ovens">industrial and laboratory ovens</a>.</p>',
    'image'       => 'assets/images/products/general-purpose-incubators.webp',
    'crumbs'      => [
        './'                       => 'Home',
        'industrial-heating-ovens' => 'Industrial Ovens',
    ],
    'facts'       => [
        'Maximum temperature' => '100 or 250&deg;C',
        'Models'              => 'Three',
        'Supply'              => 'Single-phase',
    ],
    'tables'      => [
        [
            'General Purpose Incubator and Steriliser Models',
            '<p>The range has three models: the GPI-100 general purpose incubator, the GPIW-100 wax incubator and the GPIS-250 hot air steriliser. All run on a single-phase supply.</p>'
        . et_table(['Specification', 'GPI-100', 'GPIW-100', 'GPIS-250'], [
            ['Product', 'General purpose incubator', 'Wax incubator', 'Hot air steriliser'],
            ['Temperature range', 'Room temperature +10&deg;C, up to 100&deg;C', 'Room temperature +5&deg;C, up to 100&deg;C', '30 to 250&deg;C'],
            ['Air movement', 'Natural convection; fan option', 'Natural convection; fan option', 'Natural convection; fan option'],
            ['Chamber interior', 'Aluminium-clad; stainless steel option', 'Aluminium-clad; stainless steel option', 'Stainless steel'],
            ['Control', 'Hydraulic thermostat; digital option', 'Hydraulic thermostat; digital option', 'Hydraulic thermostat; digital option'],
            ['Over-temperature protection', 'Thermostat with indicator; digital option', 'Thermostat with indicator; digital option', 'Thermostat with indicator; digital option'],
            ['Supply', '220/230 V single phase', '220/230 V single phase', '220/230 V single phase'],
            ['Quote', '<a href="contactus?product=GPI-100">Get a quote</a>', '<a href="contactus?product=GPIW-100">Get a quote</a>', '<a href="contactus?product=GPIS-250">Get a quote</a>'],
        ])
        . '<p>The lowest setting depends on the room. In a 20&deg;C laboratory, the GPI-100 works from about 30&deg;C and the GPIW-100 from about 25&deg;C. None of the three has cooling, so they cannot hold a temperature below the room.</p>',
        ],
    ],
    'sections'    => [
        [
            'Which Laboratory Incubator or Steriliser Do You Need?',
            '<p>Choose the GPI-100 for keeping samples warm, the GPIW-100 for melting wax and the GPIS-250 for sterilising dry items at high temperature.</p>
<h3>GPI-100 General Purpose Incubator</h3>
<p>The GPI-100 is a laboratory incubator for keeping samples warm at a steady temperature up to 100&deg;C. Choose the fan option if you load several shelves, because moving air evens out the heat.</p>
<h3>GPIW-100 Wax Incubator</h3>
<p>The GPIW-100 is a wax incubator for melting wax and holding it liquid. Set the temperature a little above the melting point given by the wax supplier.</p>
<h3>GPIS-250 Hot Air Steriliser</h3>
<p>The GPIS-250 is a hot air steriliser with a stainless steel chamber and a maximum of 250&deg;C. Dry heat suits glassware and metal tools that can stand high temperatures. It does not suit water-based liquids, most plastics or rubber.</p>',
            'Which one',
        ],
        [
            'Incubator or Laboratory Oven?',
            '<p>Choose an incubator for steady, gentle warmth up to 100&deg;C. Choose a laboratory oven for drying and for higher temperatures.</p>'
        . et_table(['Your need', 'Best starting point'], [
            ['Steady warmth up to 100&deg;C', 'GPI-100 general purpose incubator'],
            ['Melting wax and keeping it liquid', 'GPIW-100 wax incubator'],
            ['Dry heat sterilising up to 250&deg;C', 'GPIS-250 hot air steriliser'],
            ['Drying and heating up to 250 or 300&deg;C', '<a href="general-purpose-ovens">General purpose laboratory oven</a>'],
            ['Work from 300&deg;C to 600&deg;C', '<a href="high-temperature-ovens">High temperature oven</a>'],
        ]),
            '',
        ],
        [
            'Incubator Controls and Options',
            '<p>A hydraulic thermostat is standard on every model, with an over-temperature thermostat and indicator. Options are digital control, digital over-temperature protection and a fan. A stainless steel chamber is an option on the GPI-100 and GPIW-100, and standard on the GPIS-250.</p>
<p>Digital control is the better choice when your method calls for an exact temperature, such as 37&deg;C. To hold 37&deg;C, the GPI-100 needs a room at 27&deg;C or below.</p>',
            'Options',
        ],
    ],
    'faq_heading' => 'FAQs &ndash; General Purpose Incubators',
    'faqs'        => [
        [
            'What Is a General Purpose Incubator Used For?',
            '<p>A general purpose incubator is used to keep laboratory samples at a steady, warm temperature for hours or days. Our GPI-100 incubator works from 10&deg;C above room temperature up to 100&deg;C. It is a heated cabinet only, with no cooling, humidity control or CO2 control.</p>',
        ],
        [
            'What Is the Difference Between an Incubator and an Oven?',
            '<p>An incubator holds a gentle, steady temperature, and ours reach 100&deg;C. A laboratory oven is built for drying and heating, and our <a href="general-purpose-ovens">general purpose ovens</a> reach 250&deg;C or 300&deg;C. Use an incubator for gentle warmth and an oven for drying or higher heat.</p>',
        ],
        [
            'What Is a Wax Incubator?',
            '<p>A wax incubator is a laboratory cabinet that melts wax and keeps it liquid at a set temperature. Our GPIW-100 works from 5&deg;C above room temperature up to 100&deg;C. Choose the fan option if you want more even heat across several shelves.</p>',
        ],
        [
            'How Does a Hot Air Steriliser Work?',
            '<p>A hot air steriliser kills microorganisms with dry heat. The items are heated to the required temperature and kept there for the time your procedure sets. Dry heat is less efficient than steam, so it needs a higher temperature and usually a longer time.</p>',
        ],
    ],
    'send'        => ['Model or volume', 'Maximum temperature', 'What you will heat', 'Power supply on site'],
    'related'     => [
        ['high-temperature-ovens', 'assets/images/products/high-temperature-ovens.webp', 'High Temperature Ovens', ''],
        ['heavy-duty-ovens', 'assets/images/products/heavy-duty-ovens.webp', 'Heavy Duty Ovens', ''],
    ],
];

require __DIR__ . '/includes/templates/product.php';
