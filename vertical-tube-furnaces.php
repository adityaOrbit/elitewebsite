<?php
$page = [
    'title'       => 'Vertical Tube Furnaces to 1800&deg;C | UK Made | Elite Furnaces',
    'description' => 'Vertical tube furnaces from 1100&deg;C to 1800&deg;C: single-zone, three-zone, split, multi-position and custom models for hanging, supported or quenched samples.',
    'keywords'    => 'High-temperature tube furnaces, Tube furnace, Precision tube furnaces, heating elements, types of heating, types of furnace, industrial furnace, industrial furnaces, heating furnace, heating systems, furnace and heating, heating and furnace, furnace for heating, heat and furnace, a heating system, furnace heating element, furnace manufacturer, furnace makers, heating element for a furnace, furnace heater coil, heating filaments, industrial heating elements, industrial heating coils, sealed quench furnace, furnace temperature, temp furnace, furnace price, furnace ceramic, heating equipment, types of heating elements, small furnace, types of industrial furnaces, furnace work, heating work, heater works, types of heat treatment furnaces, hardening furnace, vacuum heating, vertical furnace, calcination furnace, combustion furnace, sealed quench furnace process, horizontal tube furnace, high temperature heating element, horizontal tubular furnace, 1200 degree furnace, furnace in industry, high temperature furnace price, high temperature furnace manufacturers, 1600 degree furnace, heating furnace manufacturers, heating component, heat treat furnace for sale, Industrial tube furnaces, Multi-zone tube furnaces, Horizontal Tube furnace, Industrial furnace heating solutions',
    'image'       => 'https://elitefurnaces.com/assets/images/products/single-zone-tube-furnaces-tsv-17.webp',
];

require_once __DIR__ . '/includes/templates/parts.php';

$category = [
    'name'          => 'Vertical Tube Furnaces',
    'h1'            => 'Vertical Tube Furnaces',
    'intro'         => '<p>A vertical tube furnace heats a sample inside an upright work tube, so the sample can hang in the hot zone, stand on a support or drop straight down for quenching. Elite Thermal Systems (Elite Furnaces) builds vertical models from 1100&deg;C to 1800&deg;C in single-zone, three-zone, split and multi-position designs.</p>
<p>Each vertical model has a separate control console, and most single-zone and three-zone models are also built as horizontal <a href="tube-furnaces">tube furnaces</a>. Elite Thermal is an ISO 9001:2015 certified <a href="elitefurnaces-about">UK furnace manufacturer, established in 1998</a>.</p>',
    'image'         => 'assets/images/products/single-zone-tube-furnaces-tsv-17.webp',
    'crumbs'        => [
        './'               => 'Home',
        'furnace-products' => 'Products',
        'tube-furnaces'    => 'Tube Furnaces',
    ],
    'facts'         => [
        'Maximum temperature' => '1100 to 1800&deg;C',
        'Tube bore'           => '25 to 110 mm',
        'Heated height'       => '180 to 940 mm',
    ],
    'range_heading' => 'Vertical Tube Furnace Models',
    'cards'         => [
        [
            'precision-single-zone-tube-furnaces',
            'assets/images/products/single-zone-tube-furnaces-tsv-12.webp',
            'Single-Zone Vertical Tube Furnaces (TSV)',
            'Single-zone models have one uniform hot zone for annealing, sintering and everyday sample heating, in horizontal or vertical form.',
            [
                'Maximum temperature' => '1200 to 1800&deg;C',
                'Tube diameter'       => '25 to 110 mm',
                'Heated length'       => '180 to 940 mm',
            ],
        ],
        [
            'advanced-multi-zone-tube-furnaces',
            'assets/images/products/multi-zone-tube-furnaces-tmv-12.webp',
            'Three-Zone Vertical Tube Furnaces (TMV)',
            'Multi-zone models have three zones. The centre controller sets the two end zones to give a longer uniform zone, and independent zone control is an option for a set temperature gradient.',
            [
                'Maximum temperature' => '1200 to 1800&deg;C',
                'Tube diameter'       => '38 to 100 mm',
                'Heated length'       => '450 to 940 mm',
            ],
        ],
        [
            'high-performance-split-tube-furnaces',
            'assets/images/products/vertical-split-tube-furnaces-single-zone-tsvh-12.webp',
            'Vertical Split Tube Furnaces (TSVH)',
            'Split models have a hinged body that opens along its length for quick loading, easy tube changes and fast cooling.',
            [
                'Maximum temperature' => '1100 to 1700&deg;C',
                'Furnace bore'        => '90 mm',
                'Heated length'       => '250 to 940 mm',
            ],
        ],
        [
            'versatile-multi-position-tube-furnace',
            'assets/images/products/multi-position-tube-furnace.webp',
            'Multi-Position Tube Furnace (TSU)',
            'A universal tube furnace that can be configured in both horizontal and vertical positions. Available in temperature ranges from 1200&deg;C to 1600&deg;C.',
            [
                'Maximum temperature' => '1200 or 1600&deg;C',
                'Tube diameter'       => '38 or 50 mm',
                'Heated length'       => '180 to 610 mm',
            ],
        ],
        ['precision-custom-tube-furnaces', 'assets/images/products/custom-tube-furnaces.webp', 'Custom Vertical Tube Furnaces', 'Built around your tube size, heated length, zones, atmosphere and loading arrangement.'],
    ],
    'sections'      => [
        [
            'Vertical Tube Furnace Specifications',
            '<p>Elite Thermal&rsquo;s vertical models reach 1100&deg;C to 1800&deg;C, with tube bores from 25 mm to 110 mm and heated heights from 180 mm to 940 mm.</p>'
        . et_table(['Series', 'Max temperature', 'Max continuous', 'Tube ID or bore', 'Heated height', 'Heating elements'], [
            ['<a href="single-zone-tube-furnaces-tsv-12">TSV12</a>', '1200&deg;C', '1150&deg;C', '25&ndash;100 mm', '250&ndash;940 mm', 'Wire wound on a built-in ceramic tube'],
            ['<a href="single-zone-tube-furnaces-tsv-14">TSV14</a>, <a href="single-zone-tube-furnaces-tsv-15">TSV15</a>, <a href="single-zone-tube-furnaces-tsv-16">TSV16</a>', '1400&ndash;1600&deg;C', '1350&ndash;1550&deg;C', '25&ndash;75 mm', '180&ndash;610 mm', 'Silicon carbide'],
            ['<a href="single-zone-tube-furnaces-tsv-17">TSV17</a>, <a href="single-zone-tube-furnaces-tsv-18">TSV18</a>', '1700&ndash;1800&deg;C', '1650&ndash;1750&deg;C', '75 mm', '300&ndash;600 mm', 'Molybdenum disilicide or molybdenum tungsten disilicide'],
            ['<a href="single-zone-tube-furnaces-tsv-175">TSV175</a>', '1750&deg;C', '1700&deg;C', '50&ndash;110 mm', '200&ndash;350 mm', 'Lanthanum chromite'],
            ['<a href="multi-zone-tube-furnaces-tmv-12">TMV12</a>, <a href="multi-zone-tube-furnaces-tmv-15">TMV15</a>, <a href="multi-zone-tube-furnaces-tmv-16">TMV16</a>, <a href="multi-zone-tube-furnaces-tmv-17">TMV17</a>, <a href="multi-zone-tube-furnaces-tmv-18">TMV18</a> (three-zone)', '1200&ndash;1800&deg;C', '1150&ndash;1750&deg;C', '38&ndash;100 mm', '450&ndash;940 mm', 'Wire wound on a built-in ceramic tube (TMV12), silicon carbide (TMV15, TMV16), molybdenum disilicide (TMV17), molybdenum tungsten disilicide (TMV18)'],
            ['<a href="vertical-split-tube-furnaces-single-zone-tsvh-11">TSVH11</a>, <a href="vertical-split-tube-furnaces-single-zone-tsvh-12">TSVH12</a> (split)', '1100&ndash;1200&deg;C', '1050&ndash;1150&deg;C', '90 mm bore', '305&ndash;940 mm', 'Resistance wire on ceramic tubes'],
            ['<a href="split-tube-furnaces-single-zone-tsvh-17">TSVH17</a> (split)', '1700&deg;C', '1650&deg;C', '90 mm bore', '250 mm', 'Molybdenum disilicide'],
            ['<a href="versatile-multi-position-tube-furnace">TSU</a> (multi-position)', '1200&ndash;1600&deg;C (by version)', '1150&deg;C (TSU12), 1550&deg;C (TSU16)', '38 mm (TSU12/38/500), 50 mm (TSU16/50/450)', '500 mm (TSU12/38/500), 450 mm (TSU16/50/450)', 'Resistance wire (TSU12)'],
        ])
        . '<p>Every model has a microprocessor PID controller, with multi-segment programmers as an option. Each product page lists the full set of sizes, power ratings and dimensions.</p>',
        ],
        [
            'When to Choose a Vertical Tube Furnace',
            '<p>Choose a vertical model when gravity helps the process. A sample can hang on a wire in the hot zone, sit on a support in an upright tube, or drop straight into a quench bath. Choose a vertical split furnace when the work tube or test rig cannot be removed from its set-up: the furnace opens along its height and closes around it. A vertical model also needs room for its separate control console.</p>
<p>Choose a <a href="horizontal-tube-furnaces">horizontal tube furnace</a> for gas flowing over samples in boats. Most single-zone and three-zone models come in both formats. The TSV175 and TSVH17 are built only as vertical furnaces.</p>',
        ],
        [
            'Work Tubes for Vertical Use',
            '<p>Most vertical tube furnaces require a separate work tube, which should be selected according to the operating temperature, atmosphere and furnace orientation. The TSV12 and TMV12 have a built-in ceramic tube, but gas or vacuum work still needs a separate inner tube. Elite Thermal rates its standard work tubes as below. A tube held upright has a higher rating in air than the same tube laid flat, and every tube has a lower rating under vacuum than upright in air:</p>'
        . et_table(['Work tube', 'Vertical, in air', 'Horizontal, in air', 'Under vacuum'], [
            ['Quartz', '1200&deg;C', '1150&deg;C', '1150&deg;C'],
            ['Impervious aluminous', '1550&deg;C', '1450&deg;C', '1350&deg;C'],
            ['Porous sillimanite', '1600&deg;C', '1500&deg;C', 'Not suitable'],
            ['Recrystallised alumina', '1900&deg;C', '1800&deg;C', '1500&deg;C up to 75 mm diameter; 1450&deg;C from 75 to 88 mm'],
        ])
        . '<p>A work tube&rsquo;s rating never raises the furnace&rsquo;s own maximum temperature. With gas-tight end seals, a vertical furnace can work in inert gas or under vacuum. The highest vacuum rating is 1500&deg;C, for a recrystallised alumina tube up to 75 mm in diameter, and only in a furnace rated that high. Tubes, seals and gas controls are listed under <a href="tube-furnaces-options-and-accessories">tube furnace accessories</a>.</p>',
        ],
        [
            'Vertical Tube Furnace Applications and Uses',
            '<p>A vertical tube furnace is used for quenching, heating hanging samples, running upright reactors and heating test pieces in materials-testing rigs.</p>'
        . et_table(['Application', 'Typical set-up'], [
            ['Quenching tests', 'Multi-position TSU'],
            ['Sintering', 'Multi-position TSU in the vertical position'],
            ['Annealing fine precious metal wire', 'Twin three-zone vertical furnaces with a wire winding rig (custom)'],
            ['Catalyst research in an existing quartz reactor', 'Custom three-zone vertical furnace (1200&deg;C, 40 mm tube ID, 400 mm heated height)'],
            ['Tensile, fatigue and creep tests', 'Custom three-zone vertical split furnace (1200&deg;C) fitted to the test equipment'],
            ['General high-temperature research', 'Single-zone (TSV) or split (TSVH) vertical furnace'],
        ]),
        ],
    ],
    'send'          => ['Maximum temperature', 'Tube size', 'Heated length', 'Atmosphere'],
    'faq_heading'   => 'FAQs &ndash; Vertical Tube Furnaces',
    'faqs'          => [
        [
            'What Is a Vertical Tube Furnace?',
            '<p>A vertical tube furnace is a tube furnace that stands upright, sometimes called a vertical tubular furnace. The sample sits in a vertical work tube, so it can hang in the hot zone, rest on a support or drop out for quenching. Elite Thermal builds single-zone, three-zone, split and multi-position vertical models up to 1800&deg;C.</p>',
        ],
        [
            'What Temperature Can a Vertical Tube Furnace Reach?',
            '<p>Elite Thermal&rsquo;s vertical furnaces reach 1100&deg;C to 1800&deg;C. The heating elements set the limit. Wire-wound TSV12 models reach 1200&deg;C, and silicon carbide TSV14 to TSV16 models reach 1400&deg;C to 1600&deg;C. TSV17 and TSV18 models reach 1700&deg;C and 1800&deg;C. The lanthanum chromite TSV175 reaches 1750&deg;C. Split TSVH models reach 1100&deg;C to 1700&deg;C.</p>',
        ],
        [
            'Can a Vertical Tube Furnace Be Used for Quenching?',
            '<p>Yes. In a vertical furnace, the sample can drop from the hot zone straight into a quench bath below. Elite Thermal&rsquo;s multi-position TSU is used for quenching tests. For other vertical models, describe your quench set-up when you request a quote.</p>',
        ],
        [
            'Can a Vertical Furnace Run Under Vacuum or Inert Gas?',
            '<p>Yes. An impervious work tube with triple-flange gas-tight end seals allows work in inert gas, or under vacuum up to 1500&deg;C with a suitable tube. Elite Thermal&rsquo;s standard vacuum tube furnace systems (TSHvc) are supplied only in horizontal format. Ask us about a vertical build if you need a full vacuum system.</p>',
        ],
        [
            'How Are Vertical Tube Furnaces Mounted?',
            '<p>Most single-zone vertical furnaces up to 1600&deg;C are bench mounted. The TSV12, TSVH11, TSVH12 and TSVH17 come in bench or floor-standing versions. The TSV17, TSV175 and TSV18 stand on the floor, as do most 1700&deg;C and 1800&deg;C three-zone models. Each has a separate control console. The TSU comes on its own pivoting stand, and custom stands are available.</p>',
        ],
        [
            'How Much Does a Vertical Tube Furnace Cost?',
            '<p>The price of a vertical model depends on the maximum temperature, tube size, heated height, number of zones and options such as gas systems. Send your requirements through the <a href="contactus">quote form</a> for a price.</p>',
        ],
        [
            'How Does a Split Model Differ from a Standard Vertical Furnace?',
            '<p>A standard vertical model has a solid body, so the work tube slides in from one end. A vertical split tube furnace opens along its height, so it can close around a tube or test rig that is already fixed in place. Elite Thermal&rsquo;s split models are listed under <a href="high-performance-split-tube-furnaces">split tube furnaces</a>.</p>',
        ],
    ],
];

require __DIR__ . '/includes/templates/category.php';
