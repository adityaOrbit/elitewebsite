<?php
$page = [
    'title'       => 'Laboratory Ashing Furnaces to 1200&deg;C | Elite Furnaces',
    'description' => 'Laboratory ashing furnaces to 1200&deg;C from a UK manufacturer, for ash content and loss on ignition (LOI). Eight models, 3 to 45 litres. Get a quote.',
    'keywords'    => 'Elite Furnaces, heating furnace, industrial furnace, gas furnace, high efficiency furnace, furnace service, furnace parts, furnace near me, used furnace, types of furnace, small furnace, furnace system, industrial furnaces, hot air furnace, furnace heater service, furnace heating system, 1800 furnace, industrial heating elements, most efficient furnace, change furnace, muffle furnace specifications, furnace heating element, air furnace, furnace and heating, heating and furnace, efficient furnace, need furnace serviced, buy furnace near me, high temperature heating element, check furnace, used furnace parts near me, good furnace brands, used furnaces near me, service your furnace, sic heater, getting furnace serviced, coal furnace, furnace manufacturer, furnace parts list, high temperature furnace manufacturers, furnace models, silicon carbide heater, types of industrial furnaces, commercial furnaces, furnace components, good furnace, heating furnace parts, different types of furnaces, furnace cold air, furnace for heating, industrial heating furnace, furnace makers, furnace manufacturers list, combustion chamber furnace, atmospheric furnace, furnace information, furnace exhaust, temperature furnace, furnace element, 1200 degree oven, tubular oven, forced hot air furnaces, vacuum furnace heating elements, sic heater element, 1200 degree furnace, furnace specifications, furnace off, heat and furnace, thermal furnace, furnace is off, different kinds of furnaces, coal burning furnace, furnace testing, tube furnace parts, furnace application, furnace safety, industrial furnace temperature, furnace control, tube furnace heating elements, furnace operation, small industrial furnace, your furnace, furnace capacity, furnace rate, checking furnace, combustion furnace, furnace area, furnace assembly, heating furnace manufacturers, furnace makers list, process furnaces, temp furnace, furnace materials, high furnace, heating furnace types, inside furnace, heating element on furnace, need furnace, quality furnace, closed combustion furnace, vacuum furnace operation, universal furnace, furnace burning, single furnace, hot air coal furnace, high temperature elements, high temp heating element, furnace soot, hot furnace, small furnace heater, silicon carbide heating element furnace, us furnace, coal heating system, heating furnace near me, soot furnace, vacuum furnace process, air in furnace, coal forced air furnace, furnace down, in ground furnace, combustion chamber for furnace, heating element metal, basic furnace, name of furnaces, remove furnace, furnace time, furnace hot, forced air furnace parts, furnace load, parts of furnace system, high efficiency furnace parts, exhaust for furnace, vacuum heating, natural furnace, furnace limit, furnace cool air, two furnace system, find furnace parts, air forced furnace, general furnace, carbide heater, Precision heating for ash analysis, Ash Fusion analyzer Reliable industrial furnaces, High-precision ashing equipment',
    'image'       => 'https://elitefurnaces.com/assets/images/products/ashing-furnaces.webp',
];

require_once __DIR__ . '/includes/templates/parts.php';

$category = [
    'name'          => 'Ashing Furnaces',
    'h1'            => 'Laboratory Ashing Furnaces',
    'intro'         => '<p>An ashing furnace is a <a href="chamber-heating-solutions">chamber furnace</a> that burns off the organic part of a sample in a flow of air, so that only the ash is left. Laboratories weigh what is left to find a sample&rsquo;s ash content, or its loss on ignition (LOI, the weight lost on heating). An ashing furnace is also called an ash furnace or ashing oven.</p>
<p>These laboratory ashing furnaces are manufactured and supplied by Elite Thermal Systems (Elite Furnaces), an ISO 9001:2015 certified UK furnace manufacturer. Laboratories use them to test materials such as food, plastics, coal and coke. Depending on the model, they heat up to 1100&deg;C or 1200&deg;C, with chambers from 3 to 45 litres.</p>',
    'image'         => 'assets/images/products/ashing-furnaces.webp',
    'crumbs'        => [
        './'                        => 'Home',
        'chamber-heating-solutions' => 'Chamber Furnaces',
    ],
    'facts'         => [
        'Maximum temperature' => '1100 or 1200&deg;C',
        'Chamber capacity'    => '3 to 45 litres',
        'Standard models'     => 'Eight',
    ],
    'range_heading' => 'Ashing Furnace Range',
    'cards'         => [
        [
            'laboratory-ashing-furnaces-bmf',
            'assets/images/products/muffle-furnaces.webp',
            'BMF11 Ashing Furnaces, 1100&deg;C',
            '',
            [
                'Maximum temperature'    => '1100&deg;C',
                'Continuous temperature' => '1050&deg;C',
                'Chamber capacity'       => '3 to 7 litres',
            ],
        ],
        [
            'laboratory-ashing-furnaces-bsfa',
            'assets/images/products/laboratory-ashing-furnaces.webp',
            'BSF12/A Ashing Furnaces, 1200&deg;C',
            '',
            [
                'Maximum temperature'    => '1200&deg;C',
                'Continuous temperature' => '1150&deg;C',
                'Chamber capacity'       => '4 to 45 litres',
            ],
        ],
    ],
    'range_intro'   => '<p>We make eight standard ashing furnaces: two BMF11 models and six BSF12/A models.</p>',
    'range_after'   => '<h3>Ashing Furnace Sizes and Specifications</h3>'
        . et_table(['Model', 'Max temperature', 'Max continuous temperature', 'Chamber H &times; W &times; D (mm)', 'Capacity', 'Power'], [
            ['BMF11/3', '1100&deg;C', '1050&deg;C', '90 &times; 150 &times; 235', '3 litres', '2.0 kW'],
            ['BMF11/7', '1100&deg;C', '1050&deg;C', '130 &times; 180 &times; 310', '7 litres', '3.0 kW'],
            ['BSF12/4A', '1200&deg;C', '1150&deg;C', '101 &times; 152 &times; 254', '4 litres', '1.5 kW'],
            ['BSF12/6A', '1200&deg;C', '1150&deg;C', '127 &times; 152 &times; 305', '6 litres', '2.0 kW'],
            ['BSF12/10A', '1200&deg;C', '1150&deg;C', '127 &times; 178 &times; 406', '10 litres', '2.5 kW'],
            ['BSF12/15A', '1200&deg;C', '1150&deg;C', '220 &times; 220 &times; 310', '15 litres', '3.0 kW'],
            ['BSF12/21A', '1200&deg;C', '1150&deg;C', '203 &times; 228 &times; 454', '21 litres', '5.0 kW'],
            ['BSF12/45A', '1200&deg;C', '1150&deg;C', '300 &times; 300 &times; 500', '45 litres', '6.0 kW'],
        ]),
    'sections'      => [
        [
            'Which Ashing Furnace Do You Need?',
            '<p>Match the furnace to your sample, the weight of the load and the number of crucibles (small heat-proof cups) in each run:</p>'
        . et_table(['Your need', 'Model'], [
            ['A few small samples per run', 'BMF11/3 or BSF12/4A'],
            ['Coal and coke samples', 'BMF11, or BSF12/A for heavier loads'],
            ['Food, plastics and hydrocarbon materials', 'BSF12/A'],
            ['Samples that could spill onto the heating elements', 'BSF12/A'],
            ['Heavy loads or a metal retort (a metal box inside the chamber)', 'BSF12/A with optional four-side heating. Metal retort limits: 1050&deg;C in stainless steel, 1100&deg;C in Inconel'],
            ['Large batches', 'BSF12/21A or BSF12/45A'],
            ['Work above 1050&deg;C for long periods', 'BSF12/A, up to 1150&deg;C continuous'],
            ['A size not listed here', 'A <a href="custom-chamber-furnaces">custom chamber furnace</a>'],
        ])
        . '<p>Not sure which model fits? <a href="contactus">Send us your sample type, test temperature and crucible size</a>.</p>',
        ],
        [
            'How Does an Ashing Furnace Work?',
            '<p>An ashing furnace works by moving fresh air through a hot chamber while the sample burns. The air supplies oxygen, and the chimney carries away smoke and fumes.</p>
<p>In our ashing furnaces, the process has three steps:</p>
<ul>
<li><strong>Air is heated on the way in.</strong> Pre-heating stops the incoming air from cooling the samples nearest the inlet.</li>
<li><strong>Hot air rises through the chamber.</strong> Natural airflow changes the chamber air 4 to 5 times a minute and helps keep the temperature even.</li>
<li><strong>The chimney draws the fumes out.</strong> As the smoke leaves, fresh air takes its place.</li>
</ul>
<p>To measure ash content, the laboratory weighs the sample, burns it at the method temperature, lets the ash cool and weighs what is left.</p>',
        ],
        [
            'Ashing Furnace vs Muffle Furnace',
            '<p>An ashing furnace is a muffle furnace (a type of chamber furnace) with extra airflow and a larger chimney for burning samples. A general muffle furnace can reach the same temperatures, but it may not clear smoke as well.</p>'
        . et_table(['Specification', 'Ashing furnace', 'General muffle furnace'], [
            ['Main job', 'Burning off organic material', 'Heat treatment, firing and general heating'],
            ['Airflow', 'A steady flow of fresh air through the chamber', 'Little airflow unless a vent or exhaust is fitted'],
            ['Fumes', 'Large chimney as standard', 'Usually a small vent or small chimney'],
            ['Choose it for', 'Regular ash and loss on ignition tests', 'Clean work that gives off little smoke'],
        ]),
        ],
        [
            'Ashing Furnace Applications',
            '<p>Ashing furnaces are used to measure ash content and loss on ignition, and to prepare samples for further analysis:</p>
<ul>
<li><strong>Food and animal feed:</strong> total ash for quality control</li>
<li><strong>Plastics:</strong> filler and other inorganic content</li>
<li><strong>Coal and coke:</strong> ash content, one of several <a href="advanced-coal-coke-testing-equipment">coal and coke tests</a></li>
<li><strong>Sample preparation:</strong> ash for later chemical analysis</li>
</ul>
<h3>Typical Ashing Temperatures</h3>
<p>The test method sets the temperature. These examples show the range:</p>'
        . et_table(['Sample', 'Ashing temperature'], [
            ['Animal feed', '550&deg;C'],
            ['Biomass (wood, crop residues and similar)', '575&deg;C &plusmn; 25&deg;C'],
            ['Solid recovered fuels', '550&deg;C or 815&deg;C'],
            ['Coal and coke', '815&deg;C &plusmn; 10&deg;C'],
        ])
        . '<p>Always follow the current edition of your test method.</p>
<p>To measure moisture, volatile matter (gases given off on heating) and ash in one instrument, see the <a href="advanced-thermo-gravimetric-analyzers">thermogravimetric analyser</a>, which weighs samples as they heat.</p>',
        ],
        [
            'Ashing Furnace Features and Options',
            '<p>Every BMF11 and BSF12/A ashing furnace has:</p>
<ul>
<li>a vertically lifting door that keeps the hot face away from the user</li>
<li>a safety switch that cuts power to the chamber when the door opens</li>
<li>a large metal chimney</li>
<li>a temperature controller: the BMF11 stores 8 programs of 8 steps each, and the BSF12/A heats at one set rate to one set temperature, with a process timer</li>
</ul>
<p>Ashing furnace options include over-temperature protection, a powered exhaust or a chimney with a fan, and multi-program controllers. You can also add a gas inlet with a flowmeter (gas flow gauge), a time switch and i-Tools communications software. Four-side heating is available on the BSF12/A. See <a href="chamber-furnaces-options-and-accessories">chamber furnace accessories</a> for more on powered exhausts, software and other extras.</p>',
        ],
    ],
    'send'          => ['Maximum temperature', 'Chamber size', 'What you will heat', 'Atmosphere'],
    'faq_heading'   => 'FAQs &ndash; Ashing Furnaces',
    'faqs'          => [
        [
            'What Is an Ashing Furnace Used For?',
            '<p>An ashing furnace is used to burn off the organic part of a sample so the remaining ash can be weighed or analysed. Laboratories use ashing furnaces for food, animal feed, plastics, coal, coke and hydrocarbon materials. The same furnace can be used for loss on ignition tests.</p>',
        ],
        [
            'What Temperature Does an Ashing Furnace Need?',
            '<p>The test method sets the ashing temperature. Animal feed is ashed at 550&deg;C under Regulation (EC) No 152/2009, and the 2010 edition of ISO 1171, since replaced, set 815&deg;C for coal and coke. Our ashing furnaces run continuously at up to 1050&deg;C (BMF11) or 1150&deg;C (BSF12/A), so check your method against those limits.</p>',
        ],
        [
            'Can I Use a Muffle Furnace for Ashing?',
            '<p>Yes, if your test method allows it and the muffle furnace has enough airflow and a way to remove smoke. An ashing furnace is the better choice for regular tests, because its steady airflow feeds the burn and its large chimney carries fumes out of the chamber.</p>',
        ],
        [
            'What Size Ashing Furnace Do I Need?',
            '<p>Choose the chamber by the number of crucibles in each run. Lay out the crucibles with space between them for air, then compare that area with the chamber width and depth. Our ashing furnaces range from 3 to 45 litres. Send us your crucible size and the number of crucibles per run for advice.</p>',
        ],
        [
            'Is Loss on Ignition the Same as Ash Content?',
            '<p>No. Loss on ignition (LOI) is the weight a sample loses when it is heated. Ash content is the weight that remains, usually given as a percentage of the original sample. Both come from weighing the sample before and after heating, but each test method sets its own temperature and time.</p>',
        ],
        [
            'How Much Does an Ashing Furnace Cost?',
            '<p>The price of an ashing furnace depends on the chamber size, maximum temperature, controller and options such as a powered exhaust or over-temperature protection. Custom chambers are quoted individually. Send your sample type, temperature and batch size through the <a href="contactus">quote form</a> for a price.</p>',
        ],
    ],
];

require __DIR__ . '/includes/templates/category.php';
