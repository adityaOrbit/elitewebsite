<?php
$page = [
    'title'       => 'Custom Tube Furnaces Built in the UK | Elite Furnaces',
    'description' => 'Custom tube furnaces built in the UK, with bespoke horizontal, vertical, split, multi-zone and rotary designs. See builds up to 1700&deg;C and request a quote.',
    'keywords'    => 'Custom tube furnaces, Elite Furnaces, Specific heating needs, Precision tube furnaces, Industrial tube furnaces, Laboratory tube furnaces',
    'image'       => 'https://elitefurnaces.com/assets/images/products/custom-tube-furnaces.webp',
];

require_once __DIR__ . '/includes/templates/parts.php';

$category = [
    'name'          => 'Custom Tube Furnaces',
    'h1'            => 'Custom Tube Furnaces Built for Your Process',
    'intro'         => '<p>A custom tube furnace, or bespoke tube furnace, is a furnace built around your sample and your process. It heats the sample inside a long, round tube, and the tube size, temperature and controls are chosen to suit the job. It can be horizontal, vertical, split (opening along its length) or rotary (turning the material inside).</p>
<p>These custom tube furnaces are manufactured and supplied by Elite Thermal Systems (Elite Furnaces), an ISO 9001:2015 certified UK furnace manufacturer. The furnaces are used in laboratories, universities and industry around the world. If a standard furnace does not fit your process, <a href="contactus">request a quote</a>.</p>',
    'image'         => 'assets/images/products/custom-tube-furnaces.webp',
    'crumbs'        => [
        './'                                => 'Home',
        'tailored-custom-furnace-solutions' => 'Custom Furnaces',
    ],
    'facts'         => [],
    'range_heading' => 'Custom Tube Furnace',
    'cards'         => [
        [
            '',
            'assets/images/products/TSH15-16-125-V1.webp',
            'Horizontal Tube Furnace with Adjustable Vertical Support Bracket',
            'General laboratory and materials processing applications requiring high-temperature heating with adjustable support stand.',
            [
                'Model'               => 'TSH15/16/125-V1',
                'Maximum temperature' => '1500&deg;C',
                'Tube ID'             => '16 mm',
            ],
        ],
        [
            '',
            'assets/images/products/TMH16(Z3)-50-610.webp',
            'Three Zone Horizontal Tube Furnace',
            'High-temperature material processing with precise three-zone temperature control for research and industrial applications.',
            [
                'Model'               => 'TMH16(Z3)/50/610',
                'Maximum temperature' => '1600&deg;C',
                'Tube ID'             => '50 mm',
            ],
        ],
        [
            '',
            'assets/images/products/TSV11-45-380.webp',
            'Single Zone Vertical Tube Furnace with Height Adjustable Stand',
            'Designed for laboratory and research applications with flexible height-adjustable furnace positioning.',
            [
                'Model'               => 'TSV11/45/380',
                'Maximum temperature' => '1100&deg;C',
                'Tube ID'             => '45 mm',
            ],
        ],
        [
            '',
            'assets/images/products/TSHH12-105-305.webp',
            'Split Horizontal Tube Furnace',
            'High-temperature heating and processing of materials with convenient split-body access to the work tube.',
            [
                'Model'               => 'TSHH12/105/305',
                'Maximum temperature' => '1200&deg;C',
                'Furnace Bore'        => 'Up to 105 mm OD',
            ],
        ],
        [
            '',
            'assets/images/products/TMHH12(Z3)-70-600.webp',
            'Three Zone Horizontal Split Tube Furnace',
            'Designed for steam corrosion testing of materials under controlled water vapour atmospheres up to 1200&deg;C.',
            [
                'Model'               => 'TMHH12(Z3)/70/600',
                'Maximum temperature' => '1200&deg;C',
                'Tube'                => '60 mm ID &times; 70 mm OD',
            ],
        ],
        [
            '',
            'assets/images/products/TSV12-38-150.webp',
            'Single Zone Vertical Tube Furnace',
            'Educational and research laboratory heating applications requiring vertical tube furnace configuration.',
            [
                'Model'               => 'TSV12/38/150',
                'Maximum temperature' => '1200&deg;C',
                'Work Tube ID'        => '38 mm',
            ],
        ],
        [
            '',
            'assets/images/products/TSH11-150-750.webp',
            'Single Zone Tube Furnace',
            'High-temperature heat treatment, calcination, sintering, material testing and laboratory research applications.',
            [
                'Model'               => 'TSH11/150/750',
                'Maximum temperature' => '1100&deg;C',
                'Work Tube OD'        => '150 mm',
            ],
        ],
        [
            '',
            'assets/images/products/TMV12-(Z3)-40-400.webp',
            'Three Zone Vertical Tube Furnace',
            'Designed for catalyst research and advanced laboratory applications using an existing quartz reactor.',
            [
                'Model'               => 'TMV12(Z3)/40/400',
                'Maximum temperature' => '1200&deg;C',
                'Work Tube ID'        => '40 mm',
            ],
        ],
        [
            '',
            'assets/images/products/TSHH12-110-900.webp',
            'Single Zone Horizontal Split Furnace',
            'Designed for laboratory and industrial thermal processing applications requiring convenient split furnace construction.',
            [
                'Model'               => 'TSHH12-110-900',
                'Maximum temperature' => '1200&deg;C',
                'Furnace Bore'        => '110 mm',
            ],
        ],
        [
            '',
            'assets/images/products/TSHH11-70-900.webp',
            'Single Zone Horizontal Split Tube Furnace',
            'Horizontal split tube furnace fitted with Eurotherm 3216cc programmable controller.',
            [
                'Model'               => 'TSHH11/70/900',
                'Maximum temperature' => '1100&deg;C',
                'Furnace Bore'        => '70 mm',
            ],
        ],
        [
            '',
            'assets/images/products/TSVH12-45-305.webp',
            'Split Single Zone Vertical Tube Furnace',
            'Designed for customer\'s Probstat Cell and other advanced laboratory material testing applications requiring vertical split furnace access.',
            [
                'Model'               => 'TSVH12/45/305',
                'Maximum temperature' => '1200&deg;C',
                'Furnace Bore'        => '45 mm',
            ],
        ],
        [
            '',
            'assets/images/products/TSVH11-140-3216cp.webp',
            'Single Zone Vertical Split Tube Furnace',
            'Programmable vertical split tube furnace with Eurotherm 3216CP controller for research, materials processing and laboratory heating applications.',
            [
                'Model'               => 'TSVH11/30/140',
                'Maximum temperature' => '1100&deg;C',
                'Tube Capacity'       => 'Suitable for 30 mm Quartz Tube',
            ],
        ],
        [
            '',
            'assets/images/products/multi-position-furnace.webp',
            'Multi-position Furnace',
            'General laboratory use requiring various operating positions',
            [
                'Maximum temperature' => '1100&deg;C',
                'Capacity'            => '50mm diameter x 750mm heated length',
            ],
        ],
        [
            '',
            'assets/images/products/tube-furnaces-with-lift-lower-system.webp',
            'Tube Furnaces with Lift/lower system',
            'For use with proprietary electrical test probe equipment',
            [
                'Maximum temperature' => '1100&deg;C',
            ],
        ],
        [
            '',
            'assets/images/products/tube-furnaces-with-lift-lower-system-with-probe.webp',
            'Tube Furnaces with Lift/lower system with probe',
            'For use with proprietary electrical test probe equipment',
            [
                'Maximum temperature' => '1000&deg;C',
            ],
        ],
        [
            '',
            'assets/images/products/3-zone-vertical-tube-furnace.webp',
            '3 Zone Vertical Tube Furnace',
            'For biomass fuel research',
            [
                'Maximum temperature' => '1500&deg;C',
                'Capacity'            => '65 mm diameter x 610 mm heated length',
            ],
        ],
        [
            '',
            'assets/images/products/research-furnace.webp',
            'Research Furnace',
            'For research and production of carbon nanotubes',
            [
                'Maximum temperature' => '1500&deg;C',
                'Capacity'            => '75 mm diameter x 900 mm heated length',
            ],
        ],
        [
            '',
            'assets/images/products/research-furnace-1200.webp',
            'Research Furnace',
            'Horizontal 4 Zone control tube furnace for general high temperature research',
            [
                'Maximum temperature' => '1200&deg;C',
                'Capacity'            => '170mm outer diameter x 2000mm heated length',
            ],
        ],
        [
            '',
            'assets/images/products/3-zone-tube-furnace.webp',
            '3 Zone Tube Furnace',
            'For treatment of semiconductor wafers',
            [
                'Maximum temperature' => '1300&deg;C',
                'Capacity'            => '200 mm diameter x 600 mm heated length',
            ],
        ],
        [
            '',
            'assets/images/products/split-tube-furnace-with-load-device.webp',
            'Split Tube Furnace with Load Device',
            'Refractory metal reaction vessel for research in use of coal &amp; coke by products',
            [
                'Maximum temperature' => '1050&deg;C',
                'Capacity'            => '15 litres',
            ],
        ],
        [
            '',
            'assets/images/products/vertically-split-furnaces.webp',
            'Vertically Split Furnaces',
            'For use with materials testing probe system',
            [
                'Maximum temperature' => '1200&deg;C',
                'Capacity'            => '50 mm diameter retort x 305 heated height',
            ],
        ],
        [
            '',
            'assets/images/products/rotary-reactor-furnaces.webp',
            'Rotary Reactor Furnaces',
            'Refractory metal reaction vessel for research in use of coal &amp; coke by products.',
            [
                'Maximum temperature' => '1000&deg;C',
                'Capacity'            => '5 Litres',
            ],
        ],
        [
            '',
            'assets/images/products/rotary-reactor-furnaces-1100.webp',
            'Rotary Reactor Furnaces',
            'Quartz reactor for R &amp;D in novel powders',
            [
                'Maximum temperature' => '1100&deg;C',
            ],
        ],
        [
            '',
            'assets/images/products/quartz-reactor-tube-furnace.webp',
            'Quartz Reactor Tube Furnace',
            'Quartz reactor for determination of oxygen content of copper powders',
            [
                'Maximum temperature' => '1200&deg;C',
            ],
        ],
        [
            '',
            'assets/images/products/twin-tube-furnace.webp',
            'Twin Tube Furnace',
            'Twin 3 zone vertical furnaces used with a winding rig for annealing fine precious metal wires.',
            [
                'Maximum temperature' => '1200&deg;C',
            ],
        ],
        [
            '',
            'assets/images/products/3-zone-research-furnace.webp',
            '3 Zone Research Furnace',
            '3 zone horizontal furnace for general high temperature research',
            [
                'Maximum temperature' => '1700&deg;C',
                'Capacity'            => '75 mm diameter x 900 mm heated length',
            ],
        ],
        [
            '',
            'assets/images/products/3-zone-vertical-split-furnace.webp',
            'Vertical Split Tube Furnaces',
            'For general research work',
            [
                'Maximum temperature' => '1100&deg;C',
                'Capacity'            => '75mm diameter x 600mm heated length',
            ],
        ],
        [
            '',
            'assets/images/products/horizontal-split-tube-furnaces.webp',
            'Horizontal Split Tube Furnaces',
            'For general research work',
            [
                'Maximum temperature' => '1100&deg;C',
                'Capacity'            => '75mm diameter x 600mm heated length',
            ],
        ],
        [
            '',
            'assets/images/products/3-zone-vertical-split-furnace.webp',
            '3 Zone Vertical Split Furnace',
            'For use in tensile, fatigue and creep testing equipment',
            [
                'Maximum temperature' => '1200&deg;C',
            ],
        ],
        [
            '',
            'assets/images/products/special-furnaces-for-electrical-cable-insulation.webp',
            'Special Furnaces for Electrical Cable Insulation',
            'For determination of evolved gases from heated electrical cables insulation',
            [
                'Maximum temperature' => '1200&deg;C',
            ],
        ],
        [
            '',
            'assets/images/products/single-zone-multi-position-tube-furnace-1.webp',
            'Single Zone Multi Position Tube Furnace',
            'Laboratory R&amp;D for renewable energy materials.',
            [
                'Model'               => 'TSU12-75-750',
                'Maximum temperature' => '1200&deg;C',
                'Tube ID'             => '75mm Heated Length:750mm',
            ],
        ],
        [
            '',
            'assets/images/products/single-zone-multi-position-tube-furnace-2.webp',
            'Single Zone Multi Position Tube Furnace, photo 2',
            '',
            [
                'Model' => 'TSU12-75-750',
            ],
        ],
        [
            '',
            'assets/images/products/single-zone-multi-position-tube-furnace-3.webp',
            'Single Zone Multi Position Tube Furnace, photo 3',
            '',
            [
                'Model' => 'TSU12-75-750',
            ],
        ],
        [
            '',
            'assets/images/products/three-zone-horizontal-tube-furnace-tmh-15-z3-50-450-3016cp.webp',
            'Three Zone Horizontal Tube Furnace',
            'For precise multi-zone heat treatment and material processing.',
            [
                'Model'               => 'TMH15(Z3)/50/450-3016CP Main Zone Controller, 3216CC End Zone Controllers',
                'Maximum temperature' => '1500&deg;C',
                'Internal Diameter'   => '50 mm',
            ],
        ],
        [
            '',
            'assets/images/products/three-zone-vertical-tube-furnace-tmv12-z3-40-400-3-3016cp.webp',
            'Three Zone Vertical Tube Furnace',
            'Catalyst Research.',
            [
                'Model'               => 'TMV12(Z3)-40-400-3&times;3016CP-Custom',
                'Maximum temperature' => '1200&deg;C',
                'Internal Diameter'   => '40 mm',
            ],
        ],
        [
            '',
            'assets/images/products/rotary-vessel-furnace-1-rtf-10-230-700.webp',
            'Fixed Horizontal Rotary Vessel Furnace with Split Hinged Halves for Loading/Unloading of the Reactor Vessel',
            'Pyrolysis of shredded rubber under a nitrogen atmosphere at temperatures up to 750&deg;C to recover solid char (soot), pyrolysis oil, and combustible gases, with provision for gas extraction and flaring (gas destruction).',
            [
                'Model'                 => 'RTF10/230/700',
                'Maximum temperature'   => '1000&deg;C',
                'Operating temperature' => '750&deg;C',
                'Vessel'                => '230 mm diameter &times; 700 mm heated length',
            ],
        ],
    ],
    'show'          => 6,
    'sections'      => [
        [
            'What Can Be Customised on a Tube Furnace?',
            '<p>A customised tube furnace can differ from a standard model in size, temperature, layout, controls and atmosphere (the gas around the sample). Elite Thermal can change any of these to suit your process:</p>
<ul>
<li><strong>Tube size:</strong> the heated length (the part of the tube that gets hot), and the diameter (width) of the work tube that holds your sample.</li>
<li><strong>Temperature:</strong> the highest temperature you need, and the one you will hold for long runs. Both decide which heating elements (the parts that get hot) are used.</li>
<li><strong>Heating zones:</strong> one, two or more. A zone is a section of the furnace with its own heat control. More zones can keep a longer tube evenly hot, or let you set each section separately.</li>
<li><strong>Layout:</strong> horizontal, vertical, or split so that it opens around a fixed tube or test rig.</li>
<li><strong>Movement:</strong> a vessel (container) that turns to keep loose material moving, or a system that lifts and lowers the furnace.</li>
<li><strong>Atmosphere:</strong> air, water vapour, vacuum (almost no air) or inert gas (gas that does not react with the sample), with a work tube and end seals to suit.</li>
<li><strong>Mounting:</strong> height-adjustable stands and brackets.</li>
<li><strong>Controls:</strong> a controller that follows the heating steps you set, or a PLC (programmable logic controller), an industrial computer that links the furnace to gas or mechanical equipment.</li>
</ul>',
        ],
        [
            'Standard or Custom Tube Furnace?',
            '<p>A standard tube furnace is the simpler choice when its tube size, heated length and temperature fit your work. A custom tube furnace is the better choice when you have a specific need or purpose, such as an unusual sample size or a test rig the furnace must fit. Standard horizontal models have tube inside diameters from 25 to 100 mm and heated lengths from 180 to 940 mm. See the full range of <a href="tube-furnaces">tube furnaces</a> for every standard type, with models up to 1850&deg;C.</p>'
        . et_table(['Your need', 'Best starting point'], [
            ['A standard tube size and one heating zone', 'A standard <a href="precision-single-zone-tube-furnaces">single-zone tube furnace</a>'],
            ['An even temperature over a longer length', 'A standard <a href="advanced-multi-zone-tube-furnaces">three-zone tube furnace</a>'],
            ['Low or high vacuum', 'A <a href="advanced-vacuum-tube-furnaces">vacuum tube furnace</a> system'],
            ['A standard furnace with a non-standard stand or control system', 'A custom tube furnace based on a standard model'],
            ['A non-standard tube size or heated length, a moving vessel, or a fit with your own reactor or test rig', 'A fully custom tube furnace'],
        ])
        . '<p>Elite Thermal also makes chamber furnaces and ovens to order. See <a href="tailored-custom-furnace-solutions">custom furnaces</a>.</p>',
        ],
        [
            'Custom Tube Furnace Builds and Specifications',
            '<p>Elite Thermal has built custom horizontal, vertical, split and rotary tube furnaces, including a custom high-temperature tube furnace that reaches 1700&deg;C. The table shows a selection.</p>
<p>Sizes give the diameter of the tube, or of the furnace opening (the bore), and then the heated length. Temperatures are the highest each furnace can reach, and long runs are usually held a little lower. The work tube may have a lower limit too. For example, a tube made of quartz, a clear glass that resists heat, is rated in air to 1150&deg;C in a horizontal furnace and 1200&deg;C in a vertical one.</p>'
        . et_table(['Type', 'Build and size', 'Max temperature', 'Built for'], [
            ['Horizontal', 'Four-zone, 170 mm outside diameter &times; 2000 mm', '1200&deg;C', 'High-temperature research'],
            ['Horizontal', 'Three-zone, 75 mm &times; 900 mm', '1700&deg;C', 'High-temperature research'],
            ['Horizontal', 'Single-zone, 50 mm inside diameter &times; 450 mm', '1500&deg;C', 'Sintering (heating until the particles join) 3D-printed ceramic and polymer-based parts'],
            ['Vertical', 'Three-zone, 65 mm &times; 610 mm', '1500&deg;C', 'Biomass (plant-based) fuel research'],
            ['Vertical', 'Three-zone, 40 mm inside diameter &times; 400 mm', '1200&deg;C', 'Research on catalysts (which speed up chemical reactions) in an existing quartz reactor'],
            ['Vertical', 'Twin three-zone furnaces, used with a wire winding rig', '1200&deg;C', 'Annealing (softening with heat) fine precious metal wire'],
            ['Horizontal split', 'Three-zone, 70 mm outside diameter &times; 600 mm', '1200&deg;C', 'Steam corrosion tests'],
            ['Vertical split', '45 mm bore &times; 305 mm', '1200&deg;C', 'A customer&rsquo;s ProboStat test cell'],
            ['Vertical split', 'Three-zone', '1200&deg;C', 'Tensile, fatigue and creep tests (pulling, repeated loading and slow stretching)'],
            ['Rotary', 'RTF10/230/700, 230 mm vessel &times; 700 mm', '1000&deg;C (750&deg;C operating)', 'Pyrolysis (breaking down with heat, without oxygen) of shredded rubber'],
            ['Multi-position', 'TSU12-75-750, 75 mm inside diameter &times; 750 mm', '1200&deg;C', 'Renewable energy materials research'],
            ['Special', 'Three-zone, 200 mm &times; 600 mm', '1300&deg;C', 'Treating semiconductor wafers (thin slices used to make computer chips)'],
            ['Special', '75 mm &times; 900 mm', '1500&deg;C', 'Making carbon nanotubes (tiny tubes of carbon)'],
        ])
        . '<p>For standard sizes, see <a href="horizontal-tube-furnaces">horizontal</a>, <a href="vertical-tube-furnaces">vertical</a>, <a href="high-performance-split-tube-furnaces">split</a> and <a href="versatile-multi-position-tube-furnace">multi-position tube furnaces</a>.</p>
<p>Need something that is not listed here? Send your process details and Elite Thermal will propose a design.</p>
<p><a class="et-btn" href="contactus">Request a Custom Tube Furnace Quote</a></p>',
        ],
        [
            'How a Custom Tube Furnace Project Works',
            '<p>A custom tube furnace project starts with your process and ends with a furnace that is ready to run:</p>
<ul>
<li><strong>You send the details.</strong> Say what you will heat, how hot, for how long and in what atmosphere.</li>
<li><strong>Elite Thermal proposes a design.</strong> The proposal comes with a quote.</li>
<li><strong>Elite Thermal builds and tests the furnace.</strong> Each furnace is built in the UK and individually tested with a controller.</li>
<li><strong>Elite Thermal can install the furnace if you need it.</strong> Operator training is also available.</li>
<li><strong>Elite Thermal supports the furnace after delivery.</strong> <a href="services">Furnace services</a> include maintenance contracts, calibration (checking that the temperature reading is right) and refurbishment of older furnaces.</li>
</ul>',
        ],
        [
            'Why Choose Elite Thermal?',
            '<p>Elite Thermal was founded in 1998 and is <a href="https://elitefurnaces.com/certificate/Elite-Certificate.pdf" target="_blank" rel="noopener">ISO 9001:2015 certified</a>. Its core design team has over four decades of combined furnace design experience. Dr Simon Gray of Cranfield University calls Elite Thermal &ldquo;our go-to supplier for bespoke furnace equipment for over 15 years&rdquo;.</p>',
        ],
    ],
    'send'          => ['Maximum temperature', 'Tube size', 'Heated length', 'Atmosphere'],
    'faq_heading'   => 'FAQs &ndash; Custom Tube Furnaces',
    'faqs'          => [
        [
            'What Is a Custom Tube Furnace?',
            '<p>A custom tube furnace heats a sample inside a long, round tube and is made to suit one customer&rsquo;s process. The sample and process decide the tube size, heated length, temperature, number of heating zones and controls. A custom tube furnace can be a new design or a standard model with some changes. Other names are bespoke tube furnace and custom-built tube furnace.</p>',
        ],
        [
            'Who Makes Custom Tube Furnaces in the UK?',
            '<p>Elite Thermal Systems (Elite Furnaces) is a UK manufacturer of custom tube furnaces. Elite Thermal designs and builds horizontal, vertical, split, multi-zone and rotary models. Its customers are laboratories, universities and industry in the UK and worldwide. Elite Thermal was founded in 1998 and is ISO 9001:2015 certified.</p>',
        ],
        [
            'Can a Standard Tube Furnace Be Modified?',
            '<p>Yes. Elite Thermal can modify a standard tube furnace when most of it already suits your work. The change can be as small as a special stand, support bracket or control system. Elite Thermal has also built a vertical furnace with a height-adjustable stand, and a three-zone furnace with a programmable controller on each zone.</p>',
        ],
        [
            'Can a Tube Furnace Be Designed Around an Existing Reactor?',
            '<p>Yes. Elite Thermal can build a custom tube furnace to fit a reactor, test cell or rig that you already have. One past build is a three-zone vertical furnace for catalyst research in an existing quartz reactor. Another is a split furnace for a customer&rsquo;s ProboStat test cell. Send the size, material and highest safe temperature of your reactor with your enquiry.</p>',
        ],
        [
            'What Is the Largest Tube Furnace Elite Thermal Has Built?',
            '<p>The longest custom tube furnace among Elite Thermal&rsquo;s published builds has a 2000 mm heated length. This four-zone furnace takes a tube with a 170 mm outside diameter and reaches 1200&deg;C. Among builds with a fixed tube and a published diameter, the widest is 200 mm, made for treating semiconductor wafers. The RTF10/230/700 rotary furnace is wider still, with a 230 mm vessel.</p>',
        ],
        [
            'When Do You Need a Rotary Tube Furnace?',
            '<p>You need a rotary tube furnace when loose material, such as powder, granules or shredded rubber, must keep moving while it heats. The vessel turns, so the material mixes and heats more evenly. A solid part, or a sample in a small tray called a boat, does not need to turn. The Elite Thermal RTF10/230/700, a rotary vessel furnace, heats shredded rubber at up to 750&deg;C in a 230 mm turning vessel.</p>',
        ],
        [
            'Can a Custom Tube Furnace Run Under Vacuum or Inert Gas?',
            '<p>Yes. A custom tube furnace can run under vacuum, nitrogen or argon if its work tube and end seals are gas-tight. The lower of the furnace limit and the tube limit always applies. Under vacuum, a quartz tube is rated to 1150&deg;C. A recrystallised alumina (ceramic) tube up to 75 mm in diameter is rated to 1500&deg;C under vacuum. Gases that burn, such as hydrogen, also need a gas safety system. See <a href="tube-furnaces-options-and-accessories">tube furnace accessories</a> for work tubes and end seals.</p>',
        ],
        [
            'How Much Does a Custom Tube Furnace Cost?',
            '<p>The cost of a custom tube furnace depends on its size, maximum temperature, number of heating zones and controls. Gas or loading equipment also adds to the cost. A custom furnace usually costs more than a standard model because it needs design work and special parts. Send your requirements through the <a href="contactus">Request a Quote</a> form for a price.</p>',
        ],
    ],
];

require __DIR__ . '/includes/templates/category.php';
