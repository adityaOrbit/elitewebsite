<?php
$page = [
    'title'       => 'Bespoke &amp; Custom Furnaces UK | up to 1800&deg;C | Elite Furnaces',
    'description' => 'UK-built custom furnaces to 1800&deg;C and ovens to 600&deg;C: chamber, tube, rotary and multi-zone builds. ISO 9001:2015. Send your process for a design and quote.',
    'keywords'    => 'Custom-designed furnaces, Elite Furnaces, Tailored heating solutions, Industrial furnaces, Laboratory furnaces',
    'image'       => 'https://elitefurnaces.com/assets/images/products/custom-chamber-furnaces.webp',
];

require_once __DIR__ . '/includes/templates/parts.php';

$category = [
    'name'          => 'Custom Furnaces',
    'h1'            => 'Custom and Bespoke Furnaces Built Around Your Process',
    'intro'         => '<p>A custom furnace is an industrial or laboratory furnace built around one process rather than picked from a standard range. Custom furnaces are also called bespoke furnaces. Elite Thermal Systems (Elite Furnaces) builds custom furnaces up to 1800&deg;C and custom ovens up to 600&deg;C in Market Harborough, UK, under an <a href="https://elitefurnaces.com/certificate/Elite-Certificate.pdf" target="_blank" rel="noopener">ISO 9001:2015-certified</a> quality system.</p>
<p>Where a standard chamber furnace, tube furnace or industrial oven meets your requirements, Elite Thermal can recommend an existing model. For more specialised applications, its engineering team can develop a bespoke solution around your process, operating temperature, load requirements and site conditions.</p>',
    'image'         => 'assets/images/products/custom-chamber-furnaces.webp',
    'crumbs'        => [
        './'               => 'Home',
        'furnace-products' => 'Products',
    ],
    'facts'         => [],
    'range_heading' => 'Custom Furnaces and Ovens by Range',
    'cards'         => [
        ['custom-chamber-furnaces', 'assets/images/products/custom-chamber-furnaces.webp', 'Custom Chamber Furnaces', 'Elite Thermal builds custom chamber furnaces up to 1800&deg;C, including elevator-hearth, twin-door, gas-tight retort and multi-chamber gradient furnaces.'],
        ['precision-custom-tube-furnaces', 'assets/images/products/custom-tube-furnaces.webp', 'Custom Tube Furnaces', 'Elite Thermal builds custom tube furnaces, including multi-zone, split, vertical, rotary reactor and quartz reactor tube furnaces.'],
        ['precision-custom-ovens', 'assets/images/products/custom-ovens.webp', 'Custom Ovens', 'Elite Thermal has built custom ovens up to 600&deg;C, and up to 730 litres at 400&deg;C, with jigs, multiple compartments and corrosion-resistant construction.'],
    ],
    'range_intro'   => '<p>Elite Thermal designs and manufactures bespoke heating equipment across several product categories, with configurations tailored to individual research, testing and industrial applications.</p>',
    'sections'      => [
        [
            'What Can Be Customised on a Furnace?',
            '<p>On an Elite Thermal custom furnace, the chamber, temperature, heating zones, atmosphere, loading, controls and test-rig integration can all be built to suit the process:</p>
<ul>
<li><strong>Chamber or tube size and shape</strong>, from small research furnaces to production chambers</li>
<li><strong>Maximum temperature and heating elements</strong>, up to 1800&deg;C</li>
<li><strong>Number of heating zones</strong>, for an even or a graded temperature profile</li>
<li><strong>Atmosphere</strong>: Air, inert or reducing gas environments using metal retorts (stainless steel up to 1050&deg;C and Inconel up to 1100&deg;C), or vacuum applications using specialist vacuum tube furnace configurations.</li>
<li><strong>Loading</strong>: front door, top loading, bottom elevator hearth, split body, twin doors or a rotating vessel</li>
<li><strong>Controls</strong>: Programmable temperature controllers with multi-zone and multi-segment control capabilities, including Eurotherm instrumentation.</li>
<li><strong>Integration</strong> with test rigs, materials testing probes, and tensile, fatigue and creep testing machines</li>
</ul>',
        ],
        [
            'After-Sales Service and Furnace Support',
            '<p>Elite Thermal offers furnace maintenance contracts, temperature distribution surveys and calibration checks on thermocouples and instrumentation, with certificates traceable to UK national standards. It also offers refurbishment, equipment upgrades, operator training and emergency breakdown attendance. Elite Thermal also repairs and refurbishes furnaces it did not manufacture. See <a href="services">furnace services</a> for details.</p>',
        ],
    ],
    'send'          => ['What you will heat', 'Maximum temperature', 'Load or sample size', 'Atmosphere'],
    'faq_heading'   => 'FAQs &ndash; Custom Furnaces',
    'faqs'          => [
        [
            'What Is a Custom Furnace?',
            '<p>A custom furnace is an industrial or laboratory furnace designed for one process. It is used when the chamber, temperature, atmosphere, loading or controls of a standard model do not fit. Elite Thermal builds custom chamber furnaces, tube furnaces and ovens, with furnaces up to 1800&deg;C and ovens up to 600&deg;C.</p>',
        ],
        [
            'Can Elite Thermal Modify a Standard Furnace Instead of Building a Custom One?',
            '<p>Yes. Elite Thermal can adapt a standard model. Examples include a larger chamber made to the customer&rsquo;s specification, a metal retort for a controlled atmosphere, or independent control of each zone on a three-zone tube furnace. The Elite Thermal TMH12(Z3)/50/610, for instance, is a standard three-zone tube furnace fitted with a 3016CP controller on each of its three zones.</p>',
        ],
        [
            'Who Designs a Custom Furnace at Elite Thermal?',
            '<p>Elite Thermal&rsquo;s own <a href="elitefurnaces-about">design team</a> designs and builds each custom furnace in Market Harborough, UK. The team has over four decades of collective furnace design experience.</p>',
        ],
        [
            'How Do I Start a Custom Furnace Project?',
            '<p>Send Elite Thermal the process, the maximum and working temperatures, the size and weight of the load, the atmosphere and the site power supply. Elite Thermal then sends a design proposal and a quote.</p>',
        ],
        [
            'Does a Custom Furnace Cost More than a Standard Model?',
            '<p>A custom furnace usually costs more than a standard model because it needs design work and non-standard parts. The extra cost depends on how far the design moves from a standard model. Elite Thermal quotes each project once it knows the process details.</p>',
        ],
        [
            'Can Elite Thermal Build a Custom Vacuum Furnace?',
            '<p>Yes, as a vacuum tube furnace. Elite Thermal designs custom <a href="advanced-vacuum-tube-furnaces">vacuum tube furnaces</a> around the tube size, temperature and atmosphere. The standard TSHvc12 and TSHvc15 reach 1200&deg;C and 1500&deg;C (1150&deg;C and 1450&deg;C maximum continuous). With a turbomolecular pump they reach 5 &times; 10&#8315;&#8309; mbar in a clean, empty tube. With a rotary pump they reach 5 &times; 10&#8315;&sup2; mbar.</p>',
        ],
        [
            'Which Companies Make Custom Industrial Furnaces and Ovens in the UK?',
            '<p>Elite Thermal Systems designs and builds custom-designed furnaces and ovens in Market Harborough, UK. The company was founded in 1998, works under an ISO 9001:2015 quality system and supplies custom furnaces to laboratories and industry in the UK and worldwide.</p>',
        ],
    ],
];

require __DIR__ . '/includes/templates/category.php';
