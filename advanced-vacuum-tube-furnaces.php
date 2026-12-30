<?php
$page = [
    'title'       => 'Vacuum Tube Furnaces to 1500&deg;C | UK Manufacturer | Elite',
    'description' => 'UK-made vacuum tube furnaces to 1200&deg;C and 1500&deg;C. Low vacuum (5 &times; 10&#8315;&sup2; mbar) or high vacuum (5 &times; 10&#8315;&#8309; mbar), 50 and 75 mm tubes. Request a quote.',
    'keywords'    => 'Vacuum tube furnaces, Elite Furnaces, High-precision heating, Vacuum heating applications, vacuum furnace',
    'image'       => 'https://elitefurnaces.com/assets/images/products/vacuum-tube-furnaces.webp',
];

require_once __DIR__ . '/includes/templates/parts.php';

$category = [
    'name'          => 'Vacuum Tube Furnaces',
    'h1'            => 'Vacuum Tube Furnaces up to 1500&deg;C',
    'intro'         => '<p>A vacuum tube furnace heats samples inside a sealed work tube. A pump removes the air first, which helps protect materials that would oxidise. Elite Thermal Systems (Elite Furnaces) makes two standard models for low or high vacuum: the TSHvc12 for up to 1200&deg;C and the TSHvc15 for up to 1500&deg;C.</p>
<p>Both TSHvc models are horizontal laboratory vacuum furnaces with a 50 or 75 mm work tube. These vacuum tube furnaces are manufactured and supplied by Elite Furnaces, an <a href="https://elitefurnaces.com/certificate/Elite-Certificate.pdf" target="_blank" rel="noopener">ISO 9001:2015 certified</a> UK furnace manufacturing company.</p>',
    'image'         => 'assets/images/products/vacuum-tube-furnaces.webp',
    'crumbs'        => [
        './'            => 'Home',
        'tube-furnaces' => 'Tube Furnaces',
    ],
    'facts'         => [
        'Maximum temperature' => '1200 or 1500&deg;C',
        'Tube diameter'       => '50 or 75 mm',
        'Heated length'       => '450 or 600 mm',
    ],
    'range_heading' => 'Vacuum Tube Furnace Range',
    'cards'         => [
        [
            'vacuum-tube-furnaces-tshvc-12',
            'assets/images/products/vacuum-tube-furnaces-tshvc-12.webp',
            'TSHvc12 Vacuum Tube Furnace, 1200&deg;C',
            'The TSHvc12 has resistance wire elements and a 600 mm heated length, for continuous work up to 1150&deg;C.',
            [
                'Maximum temperature'    => '1200&deg;C',
                'Continuous temperature' => '1150&deg;C',
                'Tube diameter'          => '50 to 75 mm',
            ],
        ],
        [
            'vacuum-tube-furnaces-tshvc-15',
            'assets/images/products/vacuum-tube-furnaces-tshvc-15.webp',
            'TSHvc15 Vacuum Tube Furnace, 1500&deg;C',
            'The TSHvc15 has silicon carbide elements and a 450 or 600 mm heated length, for continuous work up to 1450&deg;C.',
            [
                'Maximum temperature'    => '1500&deg;C',
                'Continuous temperature' => '1450&deg;C',
                'Tube diameter'          => '50 to 75 mm',
            ],
        ],
    ],
    'range_intro'   => '<p>The range has two horizontal models, the TSHvc12 and the TSHvc15. Both come in low vacuum and high vacuum versions.</p>',
    'sections'      => [
        [
            'Vacuum Tube Furnace Models and Specifications',
            '<p>The TSHvc12 reaches 1200&deg;C and the TSHvc15 reaches 1500&deg;C. For long runs, choose by the continuous temperature, which is 50&deg;C lower on both models.</p>'
        . et_table(['Model', 'Max temperature', 'Max continuous', 'Tube inside diameter', 'Heated length', 'Heating elements', 'Power'], [
            ['TSHvc12', '1200&deg;C', '1150&deg;C', '50 or 75 mm', '600 mm', 'Resistance wire', '4.0 kW'],
            ['TSHvc15', '1500&deg;C', '1450&deg;C', '50 or 75 mm', '450 mm, or 600 mm with the 75 mm tube', 'Silicon carbide', '5.8 kW'],
        ])
        . '<p>Both models run on a 230 V single-phase supply. Each size comes in a low vacuum version (LV) or a high vacuum version (HV).</p>
<p>Not sure which model you need? Send Elite Thermal your temperature, vacuum level and tube size.</p>
<p><a class="et-btn" href="contactus">Request a Quote</a></p>',
        ],
        [
            'Low or High Vacuum Tube Furnace: Which Do You Need?',
            '<p>Low vacuum is enough when the process only needs most of the air removed. Choose a high vacuum tube furnace when the material reacts with even small traces of oxygen or moisture.</p>'
        . et_table(['Version', 'Pump', 'Ultimate vacuum'], [
            ['Low vacuum (LV)', 'Two-stage rotary vane pump', '5 &times; 10&#8315;&sup2; mbar'],
            ['High vacuum (HV)', 'Turbomolecular pump plus two-stage rotary vane pump', '5 &times; 10&#8315;&#8309; mbar'],
        ])
        . '<p>These figures are for a clean, empty work tube. The high vacuum pressure is 1,000 times lower than the low vacuum pressure. Samples, moisture and residue in the tube release gas, so the vacuum during a run may not reach the same level.</p>',
        ],
        [
            'What Is Included in a Vacuum Tube Furnace System?',
            '<p>A TSHvc system combines the furnace, vacuum pumping and gas control. Standard features are:</p>
<ul>
<li>gas-tight end seals, ready for vacuum</li>
<li>a two-stage rotary vane pump, plus a turbomolecular pump on high vacuum versions</li>
<li>a wide-range Pirani vacuum gauge</li>
<li>a flowmeter, a vacuum-tight valve and gas inlet and outlet valves</li>
<li>thermal radiation plugs, which help keep heat in the hot zone</li>
<li>a microprocessor PID controller and a separate over-temperature controller</li>
</ul>
<p>The TSHvc12 has a built-in ceramic tube, and separate work tubes can be used inside it. The TSHvc15 has no built-in tube, so it needs a separate work tube. When you ask for a quote, confirm which work tube is included, its material and its vacuum limit.</p>
<p>Options include a multi-segment, multi-program controller and semi-automatic or fully automatic vacuum and heating cycles. Low vacuum systems are available with the pump built in or as a separate unit, which gives more choice in where the equipment stands.</p>',
        ],
        [
            'Work Tubes and Temperature Limits Under Vacuum',
            '<p>The work tube can have a lower temperature limit than the furnace. Some tube materials have a lower rating under vacuum than in air:</p>'
        . et_table(['Work tube', 'Maximum under vacuum'], [
            ['Quartz', '1150&deg;C'],
            ['Impervious aluminous', '1350&deg;C'],
            ['Recrystallised alumina', '1500&deg;C up to 75 mm diameter; 1450&deg;C above 75 and up to 88 mm'],
            ['Porous sillimanite', 'Not suitable'],
        ])
        . '<p>The lower limit always applies, whether it comes from the furnace or the tube. For example, an impervious aluminous tube limits the TSHvc15 to 1350&deg;C under vacuum, so continuous work at 1450&deg;C needs a recrystallised alumina tube. Send Elite Thermal your process temperature to confirm the tube material and its vacuum limit, especially above 1450&deg;C. Work tubes, end seals and vacuum flanges are listed under <a href="tube-furnaces-options-and-accessories">tube furnace accessories</a>.</p>',
        ],
        [
            'What Are Vacuum Tube Furnaces Used For?',
            '<p>The purpose of a vacuum furnace is to heat materials that would oxidise or pick up contamination in air. A vacuum tube furnace is a laboratory vacuum furnace for small samples. Typical uses are:</p>
<ul>
<li><strong>Sintering:</strong> bonding metal or ceramic powders in vacuum or inert gas</li>
<li><strong>Annealing and stress relief:</strong> softening metals or reducing internal stress, with less oxidation than in air</li>
<li><strong>Materials synthesis:</strong> making new materials in a controlled atmosphere</li>
<li><strong>Research:</strong> heating small samples in university and materials laboratories</li>
</ul>',
        ],
        [
            'Custom Vacuum Furnaces',
            '<p>Elite Thermal builds custom-designed vacuum furnaces with a tube-shaped heating chamber when a standard TSHvc system does not suit the work. Each custom vacuum furnace can have its own tube size, temperature, heating zones and gas or vacuum equipment. See <a href="precision-custom-tube-furnaces">custom tube furnaces</a> for examples of other tube furnaces built to order.</p>
<p><a class="et-btn" href="contactus">Request a Custom Quote</a></p>',
        ],
    ],
    'send'          => ['Maximum temperature', 'Tube size', 'Heated length', 'Atmosphere'],
    'faq_heading'   => 'FAQs &ndash; Vacuum Tube Furnaces',
    'faqs'          => [
        [
            'How Does a Vacuum Tube Furnace Work?',
            '<p>A vacuum tube furnace, or tubular vacuum furnace, heats a sealed work tube from the outside. The sample goes inside, gas-tight seals close both ends, and a pump removes the air. Heating elements around the tube raise the temperature while a PID controller follows the set point. The tube can stay under vacuum or be filled with an inert gas.</p>',
        ],
        [
            'What Is the Difference Between a Vacuum Tube Furnace and a Standard Tube Furnace?',
            '<p>A vacuum tube furnace is supplied as a system with a pump, a vacuum gauge and gas-tight end seals. A standard <a href="tube-furnaces">tube furnace</a> normally heats samples in air. A standard furnace can also work with inert gas or vacuum if it has a suitable impervious work tube, end seals and a pump.</p>',
        ],
        [
            'What Vacuum Level Can a Vacuum Tube Furnace Reach?',
            '<p>The vacuum level depends mainly on the pump. Elite Thermal low vacuum systems reach 5 &times; 10&#8315;&sup2; mbar with a two-stage rotary vane pump. High vacuum systems reach 5 &times; 10&#8315;&#8309; mbar with a turbomolecular pump. Both figures are for a clean, empty work tube.</p>',
        ],
        [
            'Can a Vacuum Tube Furnace Run with Nitrogen or Argon?',
            '<p>Yes. A vacuum tube furnace also works as a controlled atmosphere tube furnace. The pump removes the air first, then nitrogen or argon enters through the gas inlet and flowmeter. Hydrogen and other flammable gases also need a gas safety system. Elite Thermal offers a safety system with timed purging and gas monitoring.</p>',
        ],
        [
            'Can I Get a Vertical or Multi-Zone Vacuum Tube Furnace?',
            '<p>The standard TSHvc is a horizontal vacuum furnace, so ask Elite Thermal whether a vertical build is possible for your process. Multi-zone vacuum tube furnaces are available on request. If you only need air or inert gas, see the standard <a href="horizontal-tube-furnaces">horizontal tube furnaces</a> and <a href="vertical-tube-furnaces">vertical tube furnaces</a>.</p>',
        ],
        [
            'How Much Does a Vacuum Tube Furnace Cost?',
            '<p>The price of a vacuum tube furnace depends on its maximum temperature, tube size, vacuum level and options such as automatic vacuum cycles or extra heating zones. A high vacuum version also needs a turbomolecular pump, which adds to the cost. Send your requirements through the <a href="contactus">Request a Quote</a> form for a price.</p>',
        ],
    ],
];

require __DIR__ . '/includes/templates/category.php';
