<?php
$page = [
    'title'       => 'Ash Fusion Determinators to 1700&deg;C | Elite Furnaces',
    'description' => 'Ash fusion determinators for coal, coke, biomass and RDF ash. Find IDT, ST, HT and FT to 1600 or 1700&deg;C. Tests to ISO 540, ISO 21404 and ASTM D1857.',
    'keywords'    => 'Ash Fusion Testing with Elite Furnaces evaluates ash behavior in thermal processes for Power Generation, Cement Manufacturing, and more. Get a quote today!',
    'image'       => 'https://elitefurnaces.com/assets/images/products/ash-fusion-determinators.webp',
];

require_once __DIR__ . '/includes/templates/parts.php';

$category = [
    'name'          => 'Ash Fusion Determinators',
    'h1'            => 'Ash Fusion Determinators for Coal and Biomass Ash',
    'intro'         => '<p>An ash fusion determinator is a laboratory instrument that heats shaped ash samples and records the temperatures at which they deform, soften and flow. Fuel laboratories use the results to judge how an ash will behave in a boiler or furnace.</p>
<p>These ash fusion determinators are manufactured and supplied by Elite Thermal Systems (Elite Furnaces), an ISO 9001:2015 certified UK furnace manufacturer. The EATC16 series tests up to 1600&deg;C and the EATC17 up to 1700&deg;C. They are part of our range of <a href="advanced-thermal-analyzers">thermal analysers</a>.</p>',
    'image'         => 'assets/images/products/ash-fusion-determinators.webp',
    'crumbs'        => [
        './'                         => 'Home',
        'advanced-thermal-analyzers' => 'Thermal Analysers',
    ],
    'facts'         => [
        'Maximum temperature' => '1600 or 1700&deg;C',
        'Samples per batch'   => 'Up to 6',
        'Standard models'     => 'Four',
    ],
    'range_heading' => 'Ash Fusion Determinator Range',
    'cards'         => [
        [
            'ash-fusion-determinator-eatc16',
            'assets/images/products/ash-fusion-determinator-eatc16.webp',
            'EATC16 Series Ash Fusion Determinators, 1600&deg;C',
            '',
            [
                'Temperature range' => 'Up to 1600&deg;C',
                'Ramp rate'         => '1 to 12&deg;C per minute',
                'Models'            => 'Three',
            ],
        ],
        [
            'ash-fusion-determinator-eatc17',
            'assets/images/products/ash-fusion-determinator-eatc17.webp',
            'EATC17 Ash Fusion Determinator, 1700&deg;C',
            '',
            [
                'Temperature range' => 'Up to 1700&deg;C',
                'Ramp rate'         => '1 to 12&deg;C per minute',
                'Samples per batch' => 'Up to 6',
            ],
        ],
    ],
    'range_intro'   => '<p>There are four models. Three are bench instruments in the EATC16 series, and the EATC17 is a floor-standing instrument for ash that melts at higher temperatures.</p>',
    'range_after'   => '<p>We also list another instrument, the IF2000G <a href="ash-fusion-analyzer">ash fusion analyser</a>.</p>',
    'sections'      => [
        [
            'What Is Ash Fusion Temperature?',
            '<p>Ash fusion temperature is the temperature at which ash reaches a set stage of melting. Ash does not melt at one point, so an ash fusion test records several stages. These are the four used for coal and coke.</p>'
        . et_table(['Stage', 'Short name', 'What the sample does'], [
            ['Initial deformation temperature', 'IDT', 'The tip or edges first start to round'],
            ['Softening temperature', 'ST', 'The sample slumps into a rounded shape, about as high as it is wide'],
            ['Hemisphere temperature', 'HT', 'The sample forms a half ball, about half as high as it is wide'],
            ['Flow temperature, also called fluid temperature', 'FT', 'The melted ash spreads out in a thin, flat layer'],
        ])
        . '<p>Each standard defines its own stages and exact shapes. Methods for biomass and recovered fuels can use a shrinkage starting temperature in place of ST. Check which stages your report needs, and tell us with your enquiry.</p>
<h3>Why Ash Fusion Temperature Matters</h3>
<p>Ash that melts at too low a temperature sticks to hot surfaces. In a boiler it builds up as slag on the walls and tubes. On a grate it can cool into hard lumps called clinker. Large clinkers can force a plant to stop for cleaning. Ash fusion results help an operator choose fuels and set furnace temperatures.</p>',
        ],
        [
            'Compare Ash Fusion Determinators',
            '<p>Choose first by the highest temperature you need, then by whether the operator or the software reads the four temperatures.</p>'
        . et_table(['Specification', 'EATC16 Manual', 'EATC16', 'EATC16plus', 'EATC17'], [
            ['Maximum temperature', '1600&deg;C', '1600&deg;C', '1600&deg;C', '1700&deg;C'],
            ['How the results are read', 'By the operator', 'Automatically', 'Automatically', 'Automatically'],
            ['Samples per run', 'Up to 6', 'Up to 6', 'Up to 6', 'Up to 6'],
            ['Heating rate', '1 to 12&deg;C a minute', '1 to 12&deg;C a minute', '1 to 12&deg;C a minute', '1 to 12&deg;C a minute'],
            ['Temperature precision', '&plusmn;5&deg;C at 1064&deg;C', '&plusmn;5&deg;C at 1064&deg;C', '&plusmn;5&deg;C at 1064&deg;C', '&plusmn;5&deg;C at 1064&deg;C'],
            ['Position', 'Bench', 'Bench', 'Bench', 'Floor'],
            ['Weight', 'About 90 kg', 'About 95 kg', 'About 160 kg', 'Given with your quote'],
        ])
        . '<p>The precision figure is checked with 99.98% pure gold wire, which melts at 1064&deg;C.</p>
<p>The EATC16plus has four gas flow meters and switches between oxidising and reducing gas automatically. On the EATC16 Manual, the operator changes the gas. If you need automatic gas switching on the EATC16 or EATC17, say so in your enquiry and we will confirm the gas system with your quote.</p>',
        ],
        [
            'Which Standard and Gas Do You Need?',
            '<p>The fuel decides the standard, and the standard sets the gases. Order the instrument for the reducing gas you will use: carbon monoxide with carbon dioxide (CO/CO2), or hydrogen with carbon dioxide (H2/CO2).</p>'
        . et_table(['Ash', 'Standard', 'Reducing gas', 'Oxidising gas'], [
            ['Coal and coke', 'ASTM D1857', 'CO/CO2', 'Air'],
            ['Coal and coke', 'ISO 540', 'CO/CO2 or H2/CO2', 'Air or CO2'],
            ['Fuel ash', 'DIN 51730', 'CO/CO2 or H2/CO2', 'Air'],
            ['Solid biofuels, such as wood pellets', 'ISO 21404', 'CO/CO2 or H2/CO2', 'Air or CO2'],
            ['Solid recovered fuel (SRF)', 'CEN/TR 15404', 'CO/CO2', 'Air or CO2'],
            ['Refuse-derived fuel (RDF)', 'ASTM E953', 'CO/CO2', 'Air, oxygen or CO2'],
        ])
        . '<p>Nitrogen is used to purge the furnace. Tell us your standard, so that we can confirm the gas connections. Check the gas mix against the current edition of your standard before you order.</p>',
        ],
        [
            'How Does an Ash Fusion Test Work?',
            '<p>An ash fusion test heats a small shaped piece of ash at a steady rate while a camera records its outline. The steps are:</p>
<ul>
<li><strong>Make the ash.</strong> Burn the fuel to ash in an <a href="precision-ashing-furnaces">ashing furnace</a>, following your standard.</li>
<li><strong>Shape it.</strong> Press the ash into a cylinder, pyramid or cone. The instruments accept each of these shapes.</li>
<li><strong>Load it.</strong> Place up to six samples in the work tube.</li>
<li><strong>Set the test.</strong> Choose the gas, the heating rate and the end temperature.</li>
<li><strong>Record it.</strong> The EATC16 and EATC16plus take an image at every 1&deg;C rise. The EATC17 can also record at every 1&deg;C.</li>
<li><strong>Read the four temperatures.</strong> The software finds them, or the operator reads them from the images on the EATC16 Manual. On the automatic models, a grid over each image helps to compare height and width.</li>
</ul>',
        ],
        [
            'Gas Safety and Site Needs',
            '<p>Carbon monoxide is poisonous and flammable, and hydrogen is highly flammable, so plan the room before the instrument arrives. Your own gas safety assessment should cover both.</p>
<ul>
<li><strong>Exhaust:</strong> the outlet must be piped to a separate fume hood.</li>
<li><strong>Carbon monoxide monitor:</strong> an option on the EATC16, EATC16plus and EATC17. The monitor sounds an alarm and shuts off the gas. It is fitted in the factory, so order it with the instrument. It is not available on the EATC16 Manual.</li>
<li><strong>Low gas alarm:</strong> the EATC16 Manual and EATC17 warn you when the gas supply pressure is running low. Ask us about the other models.</li>
<li><strong>Power:</strong> 380 to 415 V, two phase, 25 A.</li>
<li><strong>Room:</strong> 15 to 35&deg;C, with 20 to 80% relative humidity and no condensation.</li>
<li><strong>Computer:</strong> a Windows PC runs the software. We will confirm the specification with your quote.</li>
</ul>',
        ],
    ],
    'send'          => ['The test and the standard you follow', 'Samples per day', 'Sample type', 'Power supply on site'],
    'faq_heading'   => 'FAQs &ndash; Ash Fusion Testing',
    'faqs'          => [
        [
            'What Is an Ash Fusion Determinator?',
            '<p>An ash fusion determinator is a high temperature furnace with a camera and software. It heats shaped ash samples and records the temperatures at which they deform, soften, form a half ball and flow. It is also called an ash fusion tester, ash fusibility tester or ash fusion furnace.</p>',
        ],
        [
            'What Is the Ash Fusion Test Method?',
            '<p>In an ash fusion test, ash is pressed into a small shape and heated at a steady rate in an oxidising or reducing gas. A camera follows the shape, and the stages of melting are recorded, usually IDT, ST, HT and FT. ASTM D1857 and ISO 540 cover coal and coke ash, and ISO 21404 covers solid biofuel ash.</p>',
        ],
        [
            'What Do IDT, ST, HT and FT Mean?',
            '<p>IDT is the initial deformation temperature, ST the softening temperature, HT the hemisphere temperature and FT the flow or fluid temperature. They are listed in the order the sample passes through them as it gets hotter.</p>',
        ],
        [
            'What Is the Difference Between an Oxidising and a Reducing Atmosphere?',
            '<p>An oxidising atmosphere is usually air. Some standards also allow carbon dioxide. A reducing atmosphere has very little free oxygen, and contains a gas such as carbon monoxide or hydrogen. Ash that contains iron often melts at a lower temperature in a reducing gas, so many laboratories test in both.</p>',
        ],
        [
            'How Long Does an Ash Fusion Test Take?',
            '<p>A typical cycle on our ash fusion determinators takes about four hours. The time depends on the heating rate and the end temperature. Up to six samples can be tested in the same run.</p>',
        ],
        [
            'Do I Need the 1600&deg;C or the 1700&deg;C Model?',
            '<p>Choose an EATC16 model if your ash flows below 1600&deg;C. Choose the EATC17 if your samples have not reached the flow stage by 1600&deg;C. The EATC17 stands on the floor, so allow space for it.</p>',
        ],
        [
            'Can an Ash Fusion Determinator Test Biomass and RDF Ash?',
            '<p>Yes. The EATC16 series and the EATC17 test biomass and RDF ash as well as coal ash. Biomass ash can start to deform at a much lower temperature than coal ash. Tell us which fuels you test, so that we can confirm the right set-up.</p>',
        ],
    ],
];

require __DIR__ . '/includes/templates/category.php';
