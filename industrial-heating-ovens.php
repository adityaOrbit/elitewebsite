<?php
$page = [
    'title'       => 'High Temperature Industrial Ovens UK | Elite Furnaces',
    'description' => 'High temperature industrial ovens up to 600&deg;C for drying, curing and heat treatment. Capacities up to 1000 litres, with bespoke options. UK manufacturer.',
    'keywords'    => 'industrial ovens, industrial drying oven, used industrial ovens, small industrial oven, industrial convection oven, industrial curing oven, industrial electric oven, large industrial ovens, industrial baking oven, high temperature industrial oven, drying oven industrial, industrial lab oven, industrial oven service, industrial heating oven, oven for industrial use, industrial oven electric, industrial sized oven, industrial oven service near me, heating oven industrial, industrial oven companies, industrial range, industrial hot air oven, industrial small oven, industrial ovens and furnaces, industrial oven temperature, custom industrial ovens
, best industrial ovens, hot air oven industrial, electric oven for industrial use, industrial oven safety, industrial oven baking, used industrial furnaces, best industrial oven cleaner, convection industrial oven, industrial rotary oven, industrial range oven Industrial heat treat, Heavy Duty Ovens, Minimum Free Space Ovens, BAF series, BAF Series Laboratory Ovens, Air Re-circulating Furnace',
    'image'       => 'https://elitefurnaces.com/assets/images/products/high-temperature-ovens.webp',
];

require_once __DIR__ . '/includes/templates/parts.php';

$category = [
    'name'          => 'Industrial Ovens',
    'h1'            => 'High Temperature Industrial Ovens up to 600&deg;C',
    'intro'         => '<p>Elite Thermal Systems (Elite Furnaces) manufactures high-temperature industrial ovens in the UK for drying, curing, tempering, and heat treatment applications. Its industrial heating ovens reach temperatures up to 600&deg;C, with chamber capacities ranging from 30 liters to 1000 liters and bespoke designs available for larger or specialized processes.</p>
<p>The BAF high-temperature oven range offers 400&deg;C, 500&deg;C, and 600&deg;C models in 30, 50, and 120-liter capacities. Heavy-duty industrial ovens are available for larger production loads, while general-purpose ovens, incubators, and custom-built thermal process ovens support a wider range of laboratory and industrial applications.</p>',
    'image'         => 'assets/images/products/high-temperature-ovens.webp',
    'crumbs'        => [
        './'               => 'Home',
        'furnace-products' => 'Products',
    ],
    'facts'         => [
        'Maximum temperature' => 'Up to 600&deg;C',
        'Capacity'            => '30 to 1000 litres',
    ],
    'range_heading' => 'Industrial Ovens from Elite Thermal',
    'cards'         => [
        [
            'high-temperature-ovens',
            'assets/images/products/high-temperature-ovens.webp',
            'High Temperature Ovens (BAF) up to 600&deg;C',
            'Front-loading, fan-recirculated ovens for drying, curing and tempering at 400&deg;C, 500&deg;C or 600&deg;C, in 30, 50 and 120 litres.',
            [
                'Maximum temperature' => '400, 500 or 600&deg;C',
                'Capacity'            => '30, 50 or 120 litres',
                'Supply'              => '230 V single-phase',
            ],
        ],
        [
            'heavy-duty-ovens',
            'assets/images/products/heavy-duty-ovens.webp',
            'Heavy Duty Ovens, 200&deg;C to 600&deg;C',
            'Robust batch ovens up to 1000 litres; larger chambers built to the process.',
            [
                'Maximum temperature' => '200 to 600&deg;C',
                'Capacity'            => 'Up to 1000 litres',
            ],
        ],
        [
            'general-purpose-ovens',
            'assets/images/products/general-purpose-oven.webp',
            'General Purpose Ovens up to 300&deg;C',
            '',
            [
                'Maximum temperature' => '250 or 300&deg;C',
                'Air movement'        => 'Natural or fan',
            ],
        ],
        [
            'general-purpose-incubators',
            'assets/images/products/general-purpose-incubators.webp',
            'Incubators and Hot Air Sterilisers',
            'Incubators and wax incubators to 100&deg;C, hot air sterilisers to 250&deg;C.',
            [
                'Maximum temperature' => '100 or 250&deg;C',
                'Air movement'        => 'Natural or fan',
            ],
        ],
        ['precision-custom-ovens', 'assets/images/products/custom-ovens.webp', 'Custom Ovens', 'Ovens built around the process: chamber size, jigs, compartments, linings and controls.'],
    ],
    'range_after'   => '<h3>Oven Range at a Glance</h3>'
        . et_table(['Oven', 'Temperature', 'Sizes and key specifications'], [
            ['<a href="high-temperature-ovens">BAF high temperature ovens</a>', '400&deg;C, 500&deg;C or 600&deg;C', '30, 50 and 120 litres; load heights of 200, 275 and 450 mm; rated power 2 to 6 kW on a 230 V single-phase supply'],
            ['<a href="heavy-duty-ovens">Heavy duty ovens</a>', '200&deg;C to 600&deg;C', 'Up to 1000 litres; bigger chambers designed to order'],
            ['<a href="general-purpose-ovens">General purpose ovens</a>', 'From 40&deg;C, with models to 250&deg;C and 300&deg;C', 'Natural convection or fan'],
            ['<a href="general-purpose-incubators">General purpose incubators</a>', 'Up to 100&deg;C; hot air steriliser 30&deg;C to 250&deg;C', 'Includes a wax incubator'],
            ['<a href="precision-custom-ovens">Custom ovens</a>', 'To suit the process', 'Chamber size, compartments, jigs and controls built to order'],
        ]),
    'sections'      => [
        [
            'Drying, Curing and Heat Treatment Ovens: Which Do You Need?',
            '<p>Choose an industrial oven by the highest temperature your process needs, then by the size of the load. For processes between 600&deg;C and 700&deg;C, Elite Thermal makes the <a href="air-re-circulating-furnace-750-c-maximum">BAF7 air recirculating furnace</a> (750&deg;C maximum, 700&deg;C continuous). For higher temperatures, Elite Thermal <a href="chamber-heating-solutions">chamber furnaces</a> reach 1800&deg;C.</p>'
        . et_table(['Process', 'Oven maximum temperature', 'Elite Thermal oven'], [
            ['Incubation, including wax incubation', '100&deg;C', 'General purpose incubators'],
            ['Hot air sterilising', '250&deg;C', 'Hot air steriliser'],
            ['Drying and general heating', '250 or 300&deg;C', 'General purpose ovens'],
            ['Drying, curing and heat treatment of small batches', '400, 500 or 600&deg;C', 'BAF high temperature ovens'],
            ['Drying, curing and heat treatment of large batches', '200 to 600&deg;C', 'Heavy duty ovens'],
            ['Coal and coke moisture testing to ISO and ASTM methods (at 105&deg;C)', '210&deg;C', 'Minimum free space oven'],
            ['Lower-temperature annealing, stress relieving, tempering and normalising', '750&deg;C (700&deg;C continuous)', 'BAF7 air recirculating furnace'],
        ]),
        ],
        [
            'What Is an Industrial Oven, and How Does It Work?',
            '<p>An industrial oven is an insulated chamber that heats a load with hot air. Most industrial ovens use a fan to move the air, which engineers call forced convection; some laboratory ovens rely on natural convection. At oven temperatures, the moving air carries heat to every surface of the load, including surfaces the heating elements cannot see. At furnace temperatures, radiation from the elements does more of the work.</p>
<p>In an Elite Thermal BAF fan oven, a fan draws air from the rear of the chamber and passes it over heating elements in ducts on each side. The heated air enters the chamber at the front, flows over the load and returns to the fan. A small part of the air is vented from the top of the chamber, so fumes can go to the customer&rsquo;s extraction system. A microprocessor PID controller holds the set temperature.</p>',
        ],
        [
            'Industrial Oven or Furnace?',
            '<p>Choose an industrial oven for drying, curing and heat treatment up to 600&deg;C, where even heating through the load matters most. Choose a furnace for higher temperatures.</p>
<p>The Elite Thermal BAF7 air recirculating furnace bridges ovens and furnaces. It circulates air like an oven but reaches 750&deg;C, with a maximum continuous temperature of 700&deg;C, for annealing, stress relieving, tempering and normalising.</p>',
        ],
        [
            'Need an Industrial Oven Designed for Your Process?',
            '<p>Tell us your required temperature, chamber size and load specifications. Our team can recommend a standard industrial oven or design a bespoke solution to meet your process requirements.</p>
<p><a class="et-btn" href="contactus">Discuss Your Oven Requirements</a></p>',
        ],
        [
            'Ovens for Laboratories and Coal Testing',
            '<p>For laboratory work, Elite Thermal makes <a href="general-purpose-ovens">laboratory ovens</a> for drying and heating up to 300&deg;C, incubators up to 100&deg;C and BAF high temperature ovens up to 600&deg;C. For coal laboratories, the Elite Thermal <a href="minimum-free-space-oven">minimum free space oven</a> dries coal and coke samples at 105&deg;C for moisture testing. The MFSO-ISO uses nitrogen, to BS ISO 11722 and BS ISO 687. The MFSO-ASTM uses air, to ASTM D3173. Its maximum temperature is 210&deg;C.</p>',
        ],
    ],
    'send'          => ['Maximum temperature', 'Chamber size', 'What you will heat', 'Power supply on site'],
    'faq_heading'   => 'Industrial Oven FAQs',
    'faqs'          => [
        [
            'What Temperature Can an Industrial Oven Reach?',
            '<p>Elite Thermal industrial ovens reach up to 600&deg;C. BAF ovens are built for 400&deg;C, 500&deg;C or 600&deg;C, and heavy duty ovens for 200&deg;C to 600&deg;C. General purpose ovens reach 250&deg;C or 300&deg;C, and incubators 100&deg;C.</p>',
        ],
        [
            'Can an Industrial Oven Reach 1000&deg;C?',
            '<p>Elite Thermal industrial ovens reach temperatures up to 600&deg;C. For applications requiring higher temperatures, the BAF7 air recirculating furnace reaches 750&deg;C, while Elite Thermal chamber furnaces are available up to 1800&deg;C. The appropriate equipment depends on the required temperature and the heat treatment process.</p>',
        ],
        [
            'What Is the Difference Between a Laboratory Oven and an Industrial Oven?',
            '<p>A laboratory oven is a bench or floor-standing oven for samples and small batches. An industrial oven is built for production batches and larger loads. Elite Thermal BAF ovens, from 30 to 120 litres, suit laboratory work, and its heavy duty ovens hold up to 1000 litres for larger loads.</p>',
        ],
        [
            'What Size Industrial Oven Do I Need?',
            '<p>The right industrial oven holds your largest load with space around it for the air to flow. Check the maximum load height as well as the volume: a 120 litre BAF oven takes loads up to 450 mm high.</p>',
        ],
        [
            'How Even Is the Temperature in an Industrial Oven?',
            '<p>Temperature uniformity depends on the oven design, operating temperature, and load arrangement. Elite Thermal\'s BAF high-temperature ovens use air recirculation to promote even heating. The 50-litre BAF fan models are specified with temperature uniformity of &plusmn;5&deg;C. Contact Elite Thermal for the uniformity specifications of other models and configurations.</p>',
        ],
        [
            'Can Industrial Ovens Be Customised?',
            '<p>Yes. Elite Thermal builds ovens to suit the process, with options such as compartments, jigs, rotating fixtures and controls.</p>',
        ],
        [
            'How Much Does an Industrial Oven Cost?',
            '<p>The price of an industrial oven depends on the maximum temperature, the chamber size, the controller and options such as extra shelves or over-temperature protection. Send Elite Thermal your process details for a quote.</p>',
        ],
    ],
];

require __DIR__ . '/includes/templates/category.php';
