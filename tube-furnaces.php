<?php
$page = [
    'title'       => 'Tube Furnaces 1100&ndash;1850&deg;C | UK Manufacturer | Elite Furnaces',
    'description' => 'UK-manufactured tube furnaces from 1100&deg;C to 1850&deg;C. Single-zone, multi-zone, split and vacuum models, with custom designs available. Request a quote.',
    'keywords'    => 'High-temperature tube furnaces, Tube furnace, Precision tube furnaces, heating elements, types of heating, types of furnace, industrial furnace, industrial furnaces, heating furnace, heating systems, furnace and heating, heating and furnace, furnace for heating, heat and furnace, a heating system, furnace heating element, furnace manufacturer, furnace makers, heating element for a furnace, furnace heater coil, heating filaments, industrial heating elements, industrial heating coils, sealed quench furnace, furnace temperature, temp furnace, furnace price, furnace ceramic, heating equipment, types of heating elements, small furnace, types of industrial furnaces, furnace work, heating work, heater works, types of heat treatment furnaces, hardening furnace, vacuum heating, vertical furnace, calcination furnace, combustion furnace, sealed quench furnace process, horizontal tube furnace, high temperature heating element, horizontal tubular furnace, 1200 degree furnace, furnace in industry, high temperature furnace price, high temperature furnace manufacturers, 1600 degree furnace, heating furnace manufacturers, heating component, heat treat furnace for sale, Industrial tube furnaces, Multi-zone tube furnaces, Horizontal Tube furnace, Industrial furnace heating solutions',
    'image'       => 'https://elitefurnaces.com/assets/images/hero/tube-furnaces.webp',
];

require_once __DIR__ . '/includes/templates/parts.php';

$category = [
    'name'          => 'Tube Furnaces',
    'h1'            => 'Tube Furnaces for Laboratory and Industrial Applications',
    'intro'         => '<p>Elite Thermal Systems manufactures precision laboratory and industrial tube furnaces in the UK, with standard models reaching temperatures up to 1850&deg;C. Designed for controlled heating, heat treatment and materials research, our tube furnaces are available in single-zone, multi-zone, split, vacuum and multi-position configurations.</p>
<p>Established in 1998 and certified to ISO 9001:2015, we supply tube furnaces to universities, research laboratories and industrial manufacturers. Custom designs are also available to meet specific requirements for temperature, tube size, heated length and atmosphere.</p>',
    'image'         => 'assets/images/hero/tube-furnaces.webp',
    'crumbs'        => [
        './'               => 'Home',
        'furnace-products' => 'Products',
    ],
    'facts'         => [
        'Maximum temperature' => '1100 to 1850&deg;C',
        'Tube bore'           => '25 to 110 mm',
        'Heated length'       => '180 to 940 mm',
    ],
    'range_heading' => 'Our Tube Furnace Range',
    'cards'         => [
        [
            'precision-single-zone-tube-furnaces',
            'assets/images/products/single-zone-tube-furnaces.webp',
            'Single-Zone Tube Furnaces up to 1850&deg;C',
            'Single-zone models have one uniform hot zone for annealing, sintering and everyday sample heating, in horizontal or vertical form.',
            [
                'Maximum temperature' => '1200 to 1850&deg;C',
                'Tube diameter'       => '25 to 110 mm',
                'Heated length'       => '180 to 940 mm',
            ],
        ],
        [
            'advanced-multi-zone-tube-furnaces',
            'assets/images/products/multi-zone-tube-furnaces.webp',
            'Multi-Zone Tube Furnaces up to 1800&deg;C',
            'Multi-zone models have three zones. The centre controller sets the two end zones to give a longer uniform zone, and independent zone control is an option for a set temperature gradient.',
            [
                'Maximum temperature' => '1200 to 1800&deg;C',
                'Tube diameter'       => '38 to 100 mm',
                'Heated length'       => '450 to 940 mm',
            ],
        ],
        [
            'high-performance-split-tube-furnaces',
            'assets/images/products/split-tube-furnaces.webp',
            'Split Tube Furnaces up to 1700&deg;C',
            'Split models have a hinged body that opens along its length for quick loading, easy tube changes and fast cooling.',
            [
                'Maximum temperature' => '1100 to 1700&deg;C',
                'Furnace bore'        => '90 mm',
                'Heated length'       => '250 to 940 mm',
            ],
        ],
        [
            'advanced-vacuum-tube-furnaces',
            'assets/images/products/vacuum-tube-furnaces.webp',
            'Vacuum Tube Furnaces up to 1500&deg;C',
            'Vacuum models seal the work tube for clean, oxidation-free heating under vacuum or inert gas.',
            [
                'Maximum temperature' => '1200 or 1500&deg;C',
                'Tube diameter'       => '50 or 75 mm',
                'Heated length'       => '450 or 600 mm',
            ],
        ],
        [
            'versatile-multi-position-tube-furnace',
            'assets/images/products/multi-position-tube-furnace.webp',
            'Multi-Position Tube Furnace up to 1600&deg;C',
            'This model pivots from horizontal to vertical, so one furnace covers several process set-ups.',
            [
                'Maximum temperature' => '1200 or 1600&deg;C',
                'Tube diameter'       => '38 or 50 mm',
                'Heated length'       => '180 to 610 mm',
            ],
        ],
        [
            'advanced-multi-tube-furnaces',
            'assets/images/products/multi-tube-furnace.webp',
            'Multi-Tube / Pre-Heat Furnace up to 1400&deg;C',
            'This furnace holds several work tubes for baking crucibles, samples and fluxes side by side.',
            [
                'Maximum temperature' => '1400&deg;C',
                'Tube diameter'       => '50 mm',
                'Work tubes'          => 'Two or four',
            ],
        ],
        ['precision-custom-tube-furnaces', 'assets/images/products/custom-tube-furnaces.webp', 'Custom Tube Furnaces', 'Custom builds are made around your tube size, heated length, zones, atmosphere and loading arrangement.'],
    ],
    'sections'      => [
        [
            'Which Type of Tube Furnace Do You Need?',
            '<p>The right tube furnace depends on your required temperature, sample size, atmosphere, heated length and whether you need a uniform temperature zone or a controlled temperature gradient.</p>'
        . et_table(['Type', 'Choose it when'], [
            ['Single-zone', 'You heat short samples or need standard heat treatment'],
            ['Multi-zone', 'You need a longer uniform zone or, with independent zone control, a temperature gradient'],
            ['Split', 'You need fast loading or cooling, or the tube has fittings that cannot slide through'],
            ['Vacuum', 'You need a complete system for oxidation-free processing'],
            ['Multi-position', 'You need horizontal and vertical work from one furnace'],
        ]),
        ],
        [
            'What Is a Tube Furnace?',
            '<p>A tube furnace, also called a tubular furnace, is a cylindrical heating chamber with a work tube through its centre. Heating elements sit around or beside the tube, and insulation keeps the heat in. The sample sits in the middle of the tube, often in a ceramic boat, where the temperature is most even. This area is called the uniform zone.</p>
<p>A PID controller reads a thermocouple and adjusts the power to hold the set temperature. With a programmer, the furnace can heat at a set rate, hold, then move to the next step, so every sample gets the same cycle.</p>',
        ],
        [
            'Choose a Tube Furnace by Temperature',
            '<p>Start with the highest temperature your process needs, because it decides the heating element and the work tube. Most standard models run continuously at 50&deg;C below their maximum, so leave a margin.</p>
<p>In the model codes, TSH and TSV are single-zone (horizontal and vertical), TMH and TMV are multi-zone, TSHH and TSVH are split, and TSHvc is vacuum. The number shows the maximum temperature: 12 means 1200&deg;C and 185 means 1850&deg;C.</p>'
        . et_heat(['Maximum temperature', 'Heating element', 'Standard models', 'Typical uses'], [
            ['1100 to 1300&deg;C', 'Resistance wire', 'TSH12, TSH13, TSV12, TSV13, TMH12, TMV12, TSHH11, TSHH12, TSHH13, TSVH11, TSVH12, TSVH13, TSHvc12', 'Annealing, drying, CVD in quartz tubes (within the quartz limit below)'],
            ['1400 to 1600&deg;C', 'Silicon carbide', 'TSH14 to 16, TSV14 to 16, TMH15, TMH16, TMV15, TMV16, TSHvc15', 'Sintering, calcination, technical ceramics'],
            ['1700 to 1850&deg;C', 'Molybdenum disilicide or molybdenum tungsten disilicide', 'TSH17, TSV17, TMH17, TMV17, TSVH17, TSH18, TSV18, TMH18, TMV18, TSH185', 'Advanced ceramics, high-temperature research'],
            ['1750&deg;C', 'Lanthanum chromite', 'TSV175', 'High-temperature research'],
        ], 0, [3, 1, 2])
        . '<p>The TSH185 is the hottest standard tube furnace in the range. Its maximum is 1850&deg;C and its continuous rating is 1800&deg;C.</p>',
        ],
        [
            'Work Tubes and Atmosphere',
            '<p>The work tube sets the limit for gas and vacuum work, and that limit is often lower than the furnace maximum. A quartz tube furnace set-up suits work up to about 1150&deg;C. Hotter processes need a ceramic tube.</p>
<p>Most models are supplied without a work tube, so order one with the furnace. Single-zone and multi-zone 1200&deg;C models have a built-in tube, but still need a separate inner tube for gas or vacuum work. The multi-position tube furnace also has a built-in tube for use up to 1200&deg;C, and hotter work needs a separate work tube.</p>
<p>The table shows the maximum temperature for each tube material. The furnace&rsquo;s own maximum still applies.</p>'
        . et_table(['Work tube', 'Horizontal, in air', 'Vertical, in air', 'Under vacuum'], [
            ['Quartz', '1150&deg;C', '1200&deg;C', '1150&deg;C'],
            ['Impervious aluminous', '1450&deg;C', '1550&deg;C', '1350&deg;C'],
            ['Porous sillimanite', '1500&deg;C', '1600&deg;C', 'Not suitable'],
            ['Recrystallised alumina', '1800&deg;C', '1900&deg;C', '1500&deg;C up to 75 mm diameter; 1450&deg;C from 75 to 88 mm'],
        ])
        . '<p>Gas-tight end seals close the work tube so that nitrogen, argon or a vacuum can replace the air. This keeps samples from oxidising while they are hot. Hydrogen and other flammable gases need extra protection, and Elite Thermal can supply a safety system with timed purging and gas monitoring. Tubes, seals and gas controls are listed under <a href="tube-furnaces-options-and-accessories">tube furnace accessories</a>.</p>',
        ],
        [
            'Horizontal or Vertical Tube Furnace?',
            '<p>Choose a <a href="horizontal-tube-furnaces">horizontal tube furnace</a> for gas-flow work and samples in boats. Choose a <a href="vertical-tube-furnaces">vertical tube furnace</a> for quenching tests or hanging samples. Most horizontal models have their controls in the base, while most vertical models use a separate control console.</p>
<p>Most single-zone and multi-zone models come in both versions. The exceptions are the TSH185, which is horizontal only, and the TSV175, which is vertical only. The split TSVH17 is also vertical only. Standard vacuum systems are horizontal, so ask us if you need a vertical version.</p>',
        ],
        [
            'Laboratory Tube Furnace Specifications',
            et_table(['Feature', 'Standard range'], [
            ['Tube bore', '25 to 110 mm'],
            ['Heated length', '180 to 940 mm'],
            ['Temperature control', 'Microprocessor PID controller; multi-segment programmers optional'],
            ['Over-temperature protection', 'Standard from 1700&deg;C, optional on most other models'],
            ['Other options', 'Thermal radiation plugs, gas-tight end seals, data logging, tube support stands'],
            ['Service', '<a href="services">Servicing, calibration and refurbishment</a>'],
        ]),
        ],
        [
            'Tube Furnace Applications',
            '<p>Laboratories and manufacturers use tube furnaces to make, heat treat and test materials in a controlled atmosphere. These are the main processes:</p>
<ul>
<li><strong>Annealing:</strong> heating a material and then cooling it slowly, to soften it or relieve stress.</li>
<li><strong>Sintering:</strong> heating pressed ceramic or metal powder below its melting point until the particles bond.</li>
<li><strong>Calcination:</strong> heating a solid to drive off water, carbon dioxide or other volatile substances.</li>
<li><strong>Chemical vapour deposition (CVD):</strong> passing a reactive gas over a hot surface to grow a thin film or coating.</li>
<li><strong>Diffusion:</strong> heating a material so that atoms move into it, as in semiconductor doping.</li>
<li><strong>Pyrolysis:</strong> heating a material without oxygen so that it breaks down into gas, oil and char.</li>
<li><strong>Quenching:</strong> cooling a hot sample very quickly to preserve its high-temperature structure.</li>
</ul>
<h3>Tube Furnace Uses by Industry</h3>
<p>Elite Thermal tube furnaces are used for the work below. Many of these furnaces were built to order.</p>'
        . et_table(['Field', 'Use', 'Furnace type'], [
            ['Materials science and ceramics', 'Annealing, sintering and calcination of small samples', 'Single-zone'],
            ['Semiconductors', 'Treating wafers; growing electronic crystals', 'Three-zone; multi-position'],
            ['Catalysis and chemistry', 'Catalyst research in a quartz reactor', 'Three-zone vertical'],
            ['Energy', 'Biomass fuel research', 'Three-zone vertical'],
            ['Nanomaterials', 'Research and production of carbon nanotubes', 'Custom research furnace'],
            ['Metals', 'Annealing fine precious metal wire', 'Twin three-zone vertical'],
            ['Mechanical testing', 'Tensile, fatigue and creep tests', 'Three-zone vertical split'],
            ['Corrosion testing', 'Steam corrosion tests at up to 1200&deg;C', 'Three-zone horizontal split'],
            ['Electrical cables', 'Studying gases released by heated cable insulation', 'Custom special-purpose'],
            ['Recycling', 'Pyrolysis of shredded rubber under nitrogen at up to 750&deg;C', 'Custom rotary build'],
        ]),
        ],
        [
            'Custom Tube Furnaces We Have Built',
            '<p>When a standard model does not fit your process, Elite Thermal designs and builds a <a href="precision-custom-tube-furnaces">custom tube furnace</a> around it. Tube diameter, heated length, number of zones, maximum temperature and orientation are all set to your sample and method. Past builds include a 1500&deg;C horizontal furnace for sintering 3D printed ceramic and polymer parts.</p>
<p><a class="et-btn" href="precision-custom-tube-furnaces">Design Your Custom Tube Furnace</a></p>',
        ],
    ],
    'send'          => ['Maximum temperature', 'Tube size', 'Heated length', 'Atmosphere'],
    'faq_heading'   => 'Tube Furnace FAQs',
    'faqs'          => [
        [
            'What Is a Tube Furnace Used For?',
            '<p>A tube furnace is used for annealing, sintering, calcination, diffusion and material synthesis. Laboratories, universities and industrial R&amp;D teams choose one when a sample needs precise temperature control, or an atmosphere such as inert gas or vacuum.</p>',
        ],
        [
            'What Types of Tube Furnaces Are Available?',
            '<p>Elite Thermal makes single-zone, multi-zone, split, vacuum, multi-position and multi-tube furnaces, plus custom tube furnaces, with maximum temperatures from 1100&deg;C to 1850&deg;C.</p>',
        ],
        [
            'What Is the Maximum Temperature a Tube Furnace Can Reach?',
            '<p>Elite Thermal tube furnaces reach maximum temperatures from 1100&deg;C to 1850&deg;C, depending on the model. Under vacuum the limit is 1500&deg;C or lower, depending on the work tube.</p>',
        ],
        [
            'How Much Does a Tube Furnace Cost?',
            '<p>The cost of a tube furnace depends on its maximum temperature, number of heating zones, tube bore, heated length and atmosphere requirements. Vacuum systems, gas controls, work tubes and programmable controllers can also affect the price.</p>
<p>Elite Thermal Systems manufactures standard and custom tube furnaces to suit different applications. Contact our team with your requirements for a quotation.</p>',
        ],
        [
            'What Are the Advantages of a Tube Furnace?',
            '<p>A tube furnace heats small samples evenly and holds the set temperature closely. The work tube can be sealed, which protects sensitive materials from air and helps make results repeatable.</p>',
        ],
        [
            'Can Tube Furnaces Operate Under Controlled Atmospheres?',
            '<p>Yes. With gas-tight end seals and a suitable work tube, a tube furnace can run with inert gas, reducing gas or vacuum. Flammable gases such as hydrogen also need a gas safety system.</p>',
        ],
        [
            'How Do I Choose the Right Tube Furnace?',
            '<p>Start with the highest temperature you need. Then choose the tube bore, heated length, number of zones and atmosphere. Elite Thermal sales engineers can match these to a standard model or a <a href="precision-custom-tube-furnaces">custom tube furnace</a>.</p>',
        ],
        [
            'Are Custom Tube Furnaces Available?',
            '<p>Yes. Elite Thermal builds custom tube furnaces to suit your sample size, temperature, heated length, zones and atmosphere. Past builds include a 200 mm diameter tube and a four-zone furnace for a 170 mm outer-diameter tube.</p>',
        ],
        [
            'Do Tube Furnaces Require Regular Maintenance?',
            '<p>Yes. Check the work tube, end seals and heating elements for wear, and have the controller and thermocouple calibrated regularly. Elite Thermal offers servicing, calibration and refurbishment.</p>',
        ],
        [
            'What Is the Difference Between a Tube Furnace and a Muffle Furnace?',
            '<p>A tube furnace heats small samples inside a narrow tube and controls the gas around them. A <a href="muffle-furnaces">muffle furnace</a> heats larger samples in a box-shaped chamber, usually in air. For larger loads, see our <a href="chamber-heating-solutions">chamber furnaces</a>.</p>',
        ],
    ],
];

require __DIR__ . '/includes/templates/category.php';
