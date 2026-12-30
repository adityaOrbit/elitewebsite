<?php
$page = [
    'title'       => 'Laboratory Ovens 40&ndash;300&deg;C | GPO Series | Elite Furnaces',
    'description' => 'General purpose laboratory ovens for drying and heating, from 40 to 300&deg;C, with natural convection or fan. Clad or stainless steel chamber. Get a quote.',
    'image'       => 'https://elitefurnaces.com/assets/images/products/general-purpose-oven.webp',
];

require_once __DIR__ . '/includes/templates/parts.php';

$product = [
    'code'        => 'General Purpose Ovens',
    'h1'          => 'General Purpose Laboratory Ovens',
    'intro'       => '<p>A laboratory oven is an insulated, electrically heated cabinet that dries and heats samples at a controlled temperature. Laboratories also call it a lab oven or drying oven, and use it for jobs such as drying glassware, removing moisture from samples and warming materials.</p>
<p>These general purpose laboratory ovens are manufactured and supplied by Elite Thermal Systems (Elite Furnaces), an ISO 9001:2015 certified UK furnace manufacturer. There are three models. All work from 40&deg;C, with a maximum of 250&deg;C or 300&deg;C, and run on a single-phase supply. They are part of our range of <a href="industrial-heating-ovens">industrial and laboratory ovens</a>.</p>',
    'image'       => 'assets/images/products/general-purpose-oven.webp',
    'crumbs'      => [
        './'                       => 'Home',
        'industrial-heating-ovens' => 'Industrial Ovens',
    ],
    'facts'       => [
        'Maximum temperature' => '250 or 300&deg;C',
        'GPO-250 sizes'       => '20 to 355 litres',
        'Supply'              => 'Single-phase',
    ],
    'tables'      => [
        [
            'Laboratory Oven Models and Specifications',
            '<p>The three models differ in how the air moves, how hot they go and what the chamber is made of.</p>'
        . et_table(['Specification', 'GPO-250', 'GPI-300', 'MEO-250'], [
            ['Temperature range', '40 to 250&deg;C', '40 to 300&deg;C', '40 to 250&deg;C'],
            ['Air movement', 'Natural convection; fan option', 'Fan', 'Fan, with forced extraction as standard'],
            ['Chamber interior', 'Aluminium-clad; stainless steel option', 'Aluminium-clad; stainless steel option', 'Stainless steel'],
            ['Control', 'Hydraulic thermostat; digital option', 'Hydraulic thermostat; digital option', 'Hydraulic thermostat; digital option'],
            ['Over-temperature protection', 'Thermostat with indicator; digital option', 'Thermostat with indicator; digital option', 'Thermostat with indicator; digital option'],
            ['Supply', '220/230 V single phase', '220/230 V single phase', '220/230 V single phase'],
            ['Quote', '<a href="contactus?product=GPO-250">Get a quote</a>', '<a href="contactus?product=GPI-300">Get a quote</a>', '<a href="contactus?product=MEO-250">Get a quote</a>'],
        ])
        . '<p>The GPO-250 comes in sizes from 20 to 355 litres. Tell us the size of your load and we will confirm the chamber size, outside dimensions and power for the model that fits.</p>',
        ],
    ],
    'sections'    => [
        [
            'Natural Convection, Fan or Forced Extraction?',
            '<p>Choose the air movement in a laboratory oven by what the sample can stand and how much moisture it gives off. Natural convection is gentler, moving air is faster, and extraction carries moisture away.</p>
<ul>
<li><strong>Natural convection (GPO-250):</strong> warm air rises gently through the chamber. The gentle air movement suits light powders and samples that a fan could disturb.</li>
<li><strong>Fan (GPI-300, or an option on the GPO-250):</strong> moving air dries faster and spreads the heat more evenly. A fan suits glassware, larger loads and full shelves.</li>
<li><strong>Forced extraction (MEO-250):</strong> a fan circulates the air and moist air is drawn out of the chamber. Extraction suits wet samples, where damp air left inside would slow the drying.</li>
</ul>
<p>Leave space between items on the shelves. Even a fan oven dries slowly if the air cannot reach every surface.</p>',
            '',
        ],
        [
            'Which Laboratory Oven Do You Need?',
            '<p>Match the laboratory oven to your highest temperature first, then to the kind of test.</p>'
        . et_table(['Your need', 'Best starting point'], [
            ['General drying and heating up to 250&deg;C', 'GPO-250'],
            ['Fan oven for work up to 300&deg;C', 'GPI-300'],
            ['Drying wet samples', 'MEO-250'],
            ['Work from 300&deg;C to 600&deg;C', '<a href="high-temperature-ovens">BAF high temperature oven</a>'],
            ['Moisture in coal and coke, to ISO or ASTM methods', '<a href="minimum-free-space-oven">Minimum free space oven</a>'],
            ['Steady, gentle warmth up to 100&deg;C', '<a href="general-purpose-incubators">General purpose incubator</a>'],
            ['A special size, fixture or layout', '<a href="precision-custom-ovens">Custom oven</a>'],
        ]),
            'Which one',
        ],
        [
            'Laboratory Oven Controls and Options',
            '<p>A hydraulic thermostat is standard on every model. An over-temperature thermostat with an indicator is also standard, to protect the oven and the samples from overheating.</p>
<p>Options are:</p>
<ul>
<li>digital temperature control</li>
<li>digital over-temperature protection</li>
<li>a fan on the GPO-250</li>
<li>a stainless steel chamber on the GPO-250 and GPI-300</li>
</ul>
<p>Choose digital control if your method needs you to set and read an exact temperature. Choose stainless steel if samples may spill or the chamber will be cleaned often.</p>',
            'Options',
        ],
    ],
    'faq_heading' => 'FAQs &ndash; Laboratory Ovens',
    'faqs'        => [
        [
            'What Is a Laboratory Oven Used For?',
            '<p>A laboratory oven is used to dry glassware, remove moisture from samples, warm materials and run heat tests. Our general purpose laboratory ovens work from 40&deg;C to 250&deg;C or 300&deg;C, which covers most routine drying. Hotter work needs a high temperature oven.</p>',
        ],
        [
            'How Does a Laboratory Oven Work?',
            '<p>A laboratory oven warms air with electric heating elements inside an insulated cabinet. The warm air passes over the samples by natural convection or with a fan. A thermostat or digital controller switches the heat to hold the set temperature.</p>',
        ],
        [
            'What Are the Different Types of Laboratory Oven?',
            '<p>The main types of laboratory oven are natural convection ovens, fan ovens, vacuum ovens and high temperature ovens. We make natural convection and forced extraction models to 250&deg;C, a fan model to 300&deg;C and BAF high temperature ovens to 600&deg;C.</p>',
        ],
        [
            'What Is the Difference Between a Laboratory Oven and an Incubator?',
            '<p>A laboratory oven dries and heats, and ours reach 250&deg;C or 300&deg;C. An incubator holds samples at a gentle, steady temperature a little above room temperature. Our <a href="general-purpose-incubators">general purpose incubators</a> reach a maximum of 100&deg;C.</p>',
        ],
        [
            'Can I Dry Samples That Contain Solvent?',
            '<p>Do not put samples that contain flammable solvent in a standard laboratory oven, because the vapour can catch fire or explode. This includes the MEO-250, because its extraction is for moist air. Solvent work needs an oven designed for it. Tell us the solvent, the amount and the temperature before you order, and we will advise.</p>',
        ],
        [
            'How Much Does a Laboratory Oven Cost?',
            '<p>The price of a laboratory oven depends on its size, maximum temperature and air movement. A stainless steel chamber or digital control adds to the total. Send your load and temperature through the <a href="contactus">Request a Quote</a> form for a price.</p>',
        ],
    ],
    'send'        => ['Model or volume', 'Maximum temperature', 'What you will heat', 'Power supply on site'],
    'related'     => [
        ['high-temperature-ovens', 'assets/images/products/high-temperature-ovens.webp', 'High Temperature Ovens', ''],
        ['heavy-duty-ovens', 'assets/images/products/heavy-duty-ovens.webp', 'Heavy Duty Ovens', ''],
        ['general-purpose-incubators', 'assets/images/products/general-purpose-incubators.webp', 'General Purpose Incubators', ''],
        ['precision-custom-ovens', 'assets/images/products/custom-ovens.webp', 'Custom Ovens', ''],
    ],
];

require __DIR__ . '/includes/templates/product.php';
