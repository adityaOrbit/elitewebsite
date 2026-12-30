<?php
$page = [
    'title'       => 'Horizontal Tube Furnaces to 1850&deg;C | Elite Furnaces',
    'description' => 'Horizontal tube furnaces to 1850&deg;C for laboratory and industrial research. UK-built single-zone, three-zone, split and vacuum models for gas-flow and thermal processing.',
    'keywords'    => 'High-temperature tube furnaces, Tube furnace, Precision tube furnaces, heating elements, types of heating, types of furnace, industrial furnace, industrial furnaces, heating furnace, heating systems, furnace and heating, heating and furnace, furnace for heating, heat and furnace, a heating system, furnace heating element, furnace manufacturer, furnace makers, heating element for a furnace, furnace heater coil, heating filaments, industrial heating elements, industrial heating coils, sealed quench furnace, furnace temperature, temp furnace, furnace price, furnace ceramic, heating equipment, types of heating elements, small furnace, types of industrial furnaces, furnace work, heating work, heater works, types of heat treatment furnaces, hardening furnace, vacuum heating, vertical furnace, calcination furnace, combustion furnace, sealed quench furnace process, horizontal tube furnace, high temperature heating element, horizontal tubular furnace, 1200 degree furnace, furnace in industry, high temperature furnace price, high temperature furnace manufacturers, 1600 degree furnace, heating furnace manufacturers, heating component, heat treat furnace for sale, Industrial tube furnaces, Multi-zone tube furnaces, Horizontal Tube furnace, Industrial furnace heating solutions',
    'image'       => 'https://elitefurnaces.com/assets/images/products/multi-zone-tube-furnaces.webp',
];

require_once __DIR__ . '/includes/templates/parts.php';

$category = [
    'name'          => 'Horizontal Tube Furnaces',
    'h1'            => 'Horizontal Tube Furnaces',
    'intro'         => '<p>A horizontal tube furnace heats samples inside a work tube positioned horizontally, allowing controlled heating for gas-flow, vacuum and boat-loaded applications. Elite Thermal Systems manufactures horizontal tube furnaces from 1100&deg;C to 1850&deg;C, with single-zone, three-zone, split and vacuum configurations for laboratory research and industrial processes.</p>
<p>Single-zone and three-zone models are available in both horizontal and <a href="vertical-tube-furnaces">vertical tube furnace</a> configurations. Both are part of the Elite Thermal <a href="tube-furnaces">tube furnace</a> range. Established in 1998, Elite Thermal is an ISO 9001:2015 certified <a href="elitefurnaces-about">UK furnace manufacturer</a>.</p>',
    'image'         => 'assets/images/products/multi-zone-tube-furnaces.webp',
    'crumbs'        => [
        './'               => 'Home',
        'furnace-products' => 'Products',
        'tube-furnaces'    => 'Tube Furnaces',
    ],
    'facts'         => [
        'Maximum temperature' => '1100 to 1850&deg;C',
        'Tube bore'           => '25 to 100 mm',
        'Heated length'       => '180 to 940 mm',
    ],
    'range_heading' => 'Horizontal Tube Furnace Models',
    'cards'         => [
        [
            'precision-single-zone-tube-furnaces',
            'assets/images/products/single-zone-tube-furnaces-tsh-12.webp',
            'Single-Zone Horizontal Tube Furnaces (TSH)',
            'Single-zone models have one uniform hot zone for annealing, sintering and everyday sample heating, in horizontal or vertical form.',
            [
                'Maximum temperature' => '1200 to 1850&deg;C',
                'Tube diameter'       => '25 to 100 mm',
                'Heated length'       => '180 to 940 mm',
            ],
        ],
        [
            'advanced-multi-zone-tube-furnaces',
            'assets/images/products/multi-zone-tube-furnaces-tmh-12.webp',
            'Three-Zone Horizontal Tube Furnaces (TMH)',
            'Multi-zone models have three zones. The centre controller sets the two end zones to give a longer uniform zone, and independent zone control is an option for a set temperature gradient.',
            [
                'Maximum temperature' => '1200 to 1800&deg;C',
                'Tube diameter'       => '38 to 100 mm',
                'Heated length'       => '450 to 940 mm',
            ],
        ],
        [
            'high-performance-split-tube-furnaces',
            'assets/images/products/split-tube-furnaces-single-zone-tshh-12.webp',
            'Horizontal Split Tube Furnaces (TSHH)',
            'Split models have a hinged body that opens along its length for quick loading, easy tube changes and fast cooling.',
            [
                'Maximum temperature' => '1100 or 1200&deg;C',
                'Furnace bore'        => '90 mm',
                'Heated length'       => '305 to 940 mm',
            ],
        ],
        [
            'advanced-vacuum-tube-furnaces',
            'assets/images/products/vacuum-tube-furnaces-tshvc-12.webp',
            'Horizontal Vacuum Tube Furnaces (TSHvc)',
            'Vacuum models seal the work tube for clean, oxidation-free heating under vacuum or inert gas.',
            [
                'Maximum temperature' => '1200 or 1500&deg;C',
                'Tube diameter'       => '50 or 75 mm',
                'Heated length'       => '450 or 600 mm',
            ],
        ],
        ['precision-custom-tube-furnaces', 'assets/images/products/custom-tube-furnaces.webp', 'Custom Horizontal Tube Furnaces', 'Built around your tube size, heated length, zones, atmosphere and loading arrangement.'],
    ],
    'sections'      => [
        [
            'Horizontal Tube Furnace Specifications',
            '<p>Standard horizontal tube furnace models reach 1100&deg;C to 1850&deg;C, with tube bores from 25 mm to 100 mm and heated lengths from 180 mm to 940 mm. Larger tube diameters and extended heated lengths are available through custom configurations.</p>'
        . et_table(['Series', 'Max temperature', 'Max continuous', '<strong>Work tube internal diameter / bore</strong>', 'Heated length', 'Heating elements'], [
            ['<a href="single-zone-tube-furnaces-tsh-12">TSH12</a>', '1200&deg;C', '1150&deg;C', '25&ndash;100 mm', '250&ndash;940 mm', 'Wire wound on a built-in ceramic tube'],
            ['<a href="single-zone-tube-furnaces-tsh-14">TSH14</a>, <a href="single-zone-tube-furnaces-tsh-15">TSH15</a>, <a href="single-zone-tube-furnaces-tsh-16">TSH16</a>', '1400&ndash;1600&deg;C', '1350&ndash;1550&deg;C', '25&ndash;75 mm', '180&ndash;610 mm', 'Silicon carbide'],
            ['<a href="single-zone-tube-furnaces-tsh-17">TSH17</a>, <a href="single-zone-tube-furnaces-tsh-18">TSH18</a>', '1700&ndash;1800&deg;C', '1650&ndash;1750&deg;C', '40&ndash;75 mm', '300&ndash;600 mm', 'Molybdenum disilicide or molybdenum tungsten disilicide'],
            ['<a href="single-zone-tube-furnaces-tsh-185">TSH185</a>', '1850&deg;C', '1800&deg;C', '40 mm', '300 mm', 'Molybdenum tungsten disilicide'],
            ['<a href="multi-zone-tube-furnaces-tmh-12">TMH12</a>, <a href="multi-zone-tube-furnaces-tmh-15">TMH15</a>, <a href="multi-zone-tube-furnaces-tmh-16">TMH16</a>, <a href="multi-zone-tube-furnaces-tmh-17">TMH17</a>, <a href="multi-zone-tube-furnaces-tmh-18">TMH18</a> (three-zone)', '1200&ndash;1800&deg;C', '1150&ndash;1750&deg;C', '38&ndash;100 mm', '450&ndash;940 mm', 'Wire wound on a built-in ceramic tube (TMH12), silicon carbide (TMH15, TMH16), molybdenum disilicide (TMH17), molybdenum tungsten disilicide (TMH18)'],
            ['<a href="split-tube-furnaces-single-zone-tshh-11">TSHH11</a>, <a href="split-tube-furnaces-single-zone-tshh-12">TSHH12</a> (split)', '1100&ndash;1200&deg;C', '1050&ndash;1150&deg;C', '90 mm bore', '305&ndash;940 mm', 'Resistance wire on ceramic tubes'],
            ['<a href="vacuum-tube-furnaces-tshvc-12">TSHvc12</a>, <a href="vacuum-tube-furnaces-tshvc-15">TSHvc15</a> (vacuum)', '1200&ndash;1500&deg;C', '1150&ndash;1450&deg;C', '50&ndash;75 mm', '450&ndash;600 mm', 'Wire wound on a built-in ceramic tube (TSHvc12), silicon carbide (TSHvc15)'],
        ])
        . '<p>Models use a microprocessor PID controller, and multi-segment, multi-program controllers are available as an option. Each product page lists the full set of sizes, power ratings and dimensions.</p>',
        ],
        [
            'When to Choose a Horizontal Tube Furnace',
            '<p>Choose a horizontal model when gas has to flow over the sample, or when the sample is a powder or part that sits in a boat. A horizontal split furnace also suits in-line processes, because it opens around a tube that stays in place.</p>
<p>Choose a <a href="vertical-tube-furnaces">vertical tube furnace</a> when the sample hangs in the hot zone, stands on a support or drops out for quenching. Most single-zone and three-zone models come in both formats. The TSH185 and the standard TSHvc vacuum systems are built only as horizontal furnaces.</p>',
        ],
        [
            'Work Tubes for Horizontal Use',
            '<p>Most horizontal models need a separate work tube, ordered with the furnace. The TSHvc12 has a built-in ceramic tube. The TSH12 and TMH12 have a built-in ceramic tube, but a separate work tube is recommended for aggressive processes and is needed for gas or vacuum work. Work tube ratings depend on orientation: Elite Thermal rates each of its standard tubes lower in air when used horizontally than when used vertically. Impervious aluminous and recrystallised alumina tubes have a lower rating again under vacuum:</p>'
        . et_table(['Work tube', 'Horizontal, in air', 'Vertical, in air', 'Under vacuum'], [
            ['Quartz', '1150&deg;C', '1200&deg;C', '1150&deg;C'],
            ['Impervious aluminous', '1450&deg;C', '1550&deg;C', '1350&deg;C'],
            ['Porous sillimanite', '1500&deg;C', '1600&deg;C', 'Not suitable'],
            ['Recrystallised alumina', '1800&deg;C', '1900&deg;C', '1500&deg;C up to 75 mm diameter; 1450&deg;C from 75 to 88 mm'],
        ])
        . '<p>A work tube&rsquo;s rating never raises the furnace&rsquo;s own maximum temperature. Gas-tight end seals allow work in inert gas, or under vacuum up to 1500&deg;C with a suitable tube. Tubes, seals and gas controls are listed under <a href="tube-furnaces-options-and-accessories">tube furnace accessories</a>.</p>',
        ],
        [
            'Horizontal Tube Furnace Applications',
            '<p>Horizontal models suit work where gas flows over the sample, where the furnace sits in line with other equipment, or where the tube holds a vacuum.</p>'
        . et_table(['Application', 'Typical set-up'], [
            ['In-line thermal processes and rapid cooling', 'Horizontal split furnace (TSHH)'],
            ['Processing under high or low vacuum', 'Vacuum tube furnace (TSHvc)'],
            ['Steam corrosion testing under water vapour up to 1200&deg;C', 'Custom three-zone horizontal split furnace, 60 mm tube ID, 600 mm heated length'],
            ['Sintering 3D-printed ceramic and polymer parts made by two-photon polymerisation', 'Custom single-zone horizontal furnace, 1500&deg;C, 50 mm tube ID, 450 mm heated length'],
            ['General high-temperature research', 'Single-zone (TSH) or three-zone (TMH) horizontal furnace'],
            ['Large-diameter, long-length research', 'Custom four-zone horizontal furnace, 1200&deg;C, 170 mm OD tube, 2000 mm heated length'],
        ]),
        ],
    ],
    'send'          => ['Maximum temperature', 'Tube size', 'Heated length', 'Atmosphere'],
    'faq_heading'   => 'FAQs &ndash; Horizontal Tube Furnaces',
    'faqs'          => [
        [
            'What Is a Horizontal Tube Furnace?',
            '<p>A horizontal tube furnace is a tube furnace that holds its work tube level. The sample sits in the hot zone, often in a boat, while gas flows along the tube or sealed end fittings hold a vacuum. The design is also called a horizontal tubular furnace. Elite Thermal builds single-zone, three-zone, split and vacuum horizontal models up to 1850&deg;C.</p>',
        ],
        [
            'What Temperature Can a Horizontal Tube Furnace Reach?',
            '<p>Elite Thermal&rsquo;s horizontal furnaces reach 1100&deg;C to 1850&deg;C, depending on the heating elements. Wire-wound TSH12 models reach 1200&deg;C and silicon carbide TSH14 to TSH16 models 1400&deg;C to 1600&deg;C. TSH17 and TSH18 models reach 1700&deg;C and 1800&deg;C, and the TSH185 1850&deg;C. Split TSHH models reach 1100&deg;C or 1200&deg;C, three-zone TMH models 1200&deg;C to 1800&deg;C and TSHvc vacuum systems 1200&deg;C or 1500&deg;C.</p>',
        ],
        [
            'What Is the Difference Between a Horizontal and a Vertical Tube Furnace?',
            '<p>A horizontal model holds the work tube level, so samples sit in boats and gas flows along the tube. A vertical tube furnace holds the tube upright, so samples can hang, rest on a support or drop for quenching. Elite Thermal&rsquo;s <a href="vertical-tube-furnaces">vertical tube furnaces</a> have a separate control console.</p>',
        ],
        [
            'Can a Horizontal Furnace Run Under Vacuum or Inert Gas?',
            '<p>Yes. An impervious work tube with gas-tight end seals allows work in inert gas, or under vacuum up to 1500&deg;C with a suitable tube. For a complete horizontal vacuum furnace, the TSHvc systems add the pumps and gauges, reaching 5 &times; 10&#8315;&#8309; mbar with a turbomolecular pump and a clean, empty tube.</p>',
        ],
        [
            'Should I Choose a Single-Zone or a Three-Zone Horizontal Furnace?',
            '<p>Choose a single-zone furnace when the sample fits inside one heated zone. Choose a three-zone TMH furnace when you need a longer uniform zone, because the centre zone controller sets both end zones. Independent control of each zone is also available.</p>',
        ],
        [
            'When Should I Choose a Split Horizontal Tube Furnace?',
            '<p>A split model suits in-line processes, quick tube changes or rapid cooling. The TSHH body opens in two halves, so the work tube or a vessel can be fitted without sliding it through the furnace. The TSHH range takes work tubes up to 90 mm outside diameter with reducer inserts.</p>',
        ],
        [
            'How Much Does a Horizontal Tube Furnace Cost?',
            '<p>The price depends on the maximum temperature, tube size, heated length, number of zones and options such as gas systems or vacuum equipment. Send your requirements through the <a href="contactus">quote form</a> for a price.</p>',
        ],
    ],
];

require __DIR__ . '/includes/templates/category.php';
