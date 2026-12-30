<?php
$page = [
    'title'       => 'Chamber Furnace Accessories &amp; Options | Elite Furnaces',
    'description' => 'Explore chamber furnace accessories and options from Elite Furnaces, including atmosphere retorts to 1100&deg;C, ceramic liners, hearth tiles, gas safety and data logging.',
    'keywords'    => 'Chamber Furnace Options, Chamber Furnace Accessories, Furnace Components, Elite Furnaces',
    'image'       => 'https://elitefurnaces.com/assets/images/products/metal-atmosphere-retorts.webp',
];

require_once __DIR__ . '/includes/templates/parts.php';

$category = [
    'name'          => 'Chamber Furnace Accessories',
    'h1'            => 'Chamber Furnace Accessories',
    'intro'         => '<p>Chamber furnace accessories and options adapt a furnace to specific heating processes, atmospheres and material requirements. The range includes metal atmosphere retorts, hearth tiles, ceramic liners, gas safety systems, powered exhausts and temperature monitoring equipment. Elite Thermal Systems (Elite Furnaces) manufactures these accessories for its range of <a href="chamber-heating-solutions">chamber furnaces</a>. An ISO 9001:2015 certified UK manufacturer, established in 1998, Elite Thermal also supplies <a href="tube-furnaces-options-and-accessories">tube furnace accessories</a>.</p>',
    'image'         => 'assets/images/products/metal-atmosphere-retorts.webp',
    'crumbs'        => [
        './'                                => 'Home',
        'high-quality-ceramics-accessories' => 'Ceramics and Accessories',
    ],
    'facts'         => [],
    'range_heading' => 'Chamber Furnace Atmosphere, Gas and Fume Control',
    'cards'         => [
        [
            '',
            'assets/images/products/metal-atmosphere-retorts.webp',
            'Metal Atmosphere Retorts',
            'A metal retort seals the load inside the chamber, so it can be heated in nitrogen or argon up to 1100&deg;C. The gas keeps oxygen away from the load, which stops it oxidising or scaling. The retort also protects the furnace insulation and heating elements from chemical attack. Fitting one may need a higher furnace power.',
            [],
            'Ask for a price',
        ],
        [
            '',
            'assets/images/products/flammable-gas-control-safety-system.webp',
            'Flammable Gas Control and Safety System',
            'A full safety system for use with hydrogen and other combustible gases is available, providing timed purging and gas monitoring.',
            [],
            'Ask for a price',
        ],
        [
            '',
            'assets/images/products/powered-exhaust-chimney.webp',
            'Powered Exhaust and Chimney',
            'A Venturi-action chimney draws fumes and burnt-off binders out of the chamber faster than natural venting.',
            [],
            'Ask for a price',
        ],
    ],
    'groups'        => [
        [
            'Hearth Tiles and Ceramic Liners',
            [
                [
                    '',
                    'assets/images/products/hearth-tiles.webp',
                    'Hearth Tiles',
                    'Hearth tiles protect the furnace floor from spills. Removable tiles are available in silicon carbide, cordierite, fibre board, alumina and zirconia, at extra cost.',
                    [],
                    'Ask for a price',
                ],
                [
                    '',
                    'assets/images/products/ceramic-liners.webp',
                    'Ceramic Liners',
                    'Ceramic liners, sometimes called <a href="muffle-furnaces">muffles</a>, are made of silicon carbide, alumina and other ceramics. They shield the heating elements from chemicals and fumes released by the samples and reduce contamination. Liners are not gas-tight; for a sealed atmosphere, use a metal retort.',
                    [],
                    'Ask for a price',
                ],
            ],
        ],
        [
            'Temperature Monitoring, Control and Data Logging',
            [
                [
                    '',
                    'assets/images/products/temperature-indicator.webp',
                    'Temperature Indicator',
                    'An independent digital temperature indicator is built into the control panel and wired to a panel-mounted thermocouple socket. It reads a separate monitor thermocouple.',
                    [],
                    'Ask for a price',
                ],
                [
                    '',
                    'assets/images/products/monitor-thermocouple.webp',
                    'Monitor Thermocouple',
                    'A monitor thermocouple sits near the load and feeds the temperature indicator. This second reading checks the controller for audits and calibration.',
                    [],
                    'Ask for a price',
                ],
                [
                    '',
                    'assets/images/products/digital-communications.webp',
                    'Digital Communications',
                    'Digital communications ports let you program the furnace and log its data on a computer. Options are single-instrument RS232 or RS485, multi-instrument RS485, and Ethernet on some controllers.',
                    [],
                    'Ask for a price',
                ],
                [
                    '',
                    'assets/images/products/digital-communications-software.webp',
                    'Digital Communications Software',
                    'i-Tools software connects a computer to the furnace controllers. From the computer, you can set control parameters, write and run time-temperature programs, and log data from one or more controllers.',
                    [],
                    'Ask for a price',
                ],
                [
                    '',
                    'assets/images/products/chart-recorders.webp',
                    'Chart Recorders',
                    'Chart recorders range from simple single-pen models with 100 mm chart paper to multipoint paperless recorders.',
                    [],
                    'Ask for a price',
                ],
                [
                    '',
                    'assets/images/products/time-switch.webp',
                    'Time Switch',
                    'A digital 7-day, 24-hour time switch turns the furnace on and off on a schedule when a basic temperature controller is fitted. Furnaces with a programmable controller usually don&rsquo;t need one.',
                    [],
                    'Ask for a price',
                ],
                [
                    '',
                    '',
                    'Over-Temperature Protection',
                    'A separate controller guards the furnace and the load if the main control fails.',
                    [],
                    'Ask for a price',
                ],
                [
                    '',
                    '',
                    'Calibration and Furnace Surveys',
                    'Calibration checks that the furnace reads the right temperature. A survey measures the temperature across the chamber.',
                    [],
                    'Ask for a price',
                ],
            ],
        ],
        [
            'Tiles, Trays and Crucibles',
            [
                [
                    '',
                    'assets/images/products/tiles-and-trays.webp',
                    'Tiles and Trays',
                    'Tiles and trays hold samples on the hearth. They come in many shapes and sizes, in ceramic and metal grades.',
                    [],
                    'Ask for a price',
                ],
                ['high-quality-ceramics-accessories', 'assets/images/products/crucibles-boats-ignition-dishes-and-plates.webp', 'Crucibles, Boats, Ignition Dishes and Plates', 'Furnace crucibles, combustion boats, ignition dishes and plates are available in many shapes and sizes, in ceramic and metal grades.'],
            ],
        ],
    ],
    'sections'      => [
        [
            'Chamber Furnace Retorts: Sand-Seal or Gas-Tight',
            '<p>A furnace retort is a metal chamber inside the furnace that holds an inert or reactive gas around the load and protects the insulation and heating elements. Elite Thermal offers two retorts for chamber furnaces, up to 1100&deg;C. Choose a gas-tight retort when the process needs very low oxygen levels.</p>'
        . et_table(['Specification', 'Sand-seal retort', 'Gas-tight retort'], [
            ['Seal', 'Shallow lid in a sand seal; not completely airtight', 'Bolted front plate with a mechanical seal and insulation'],
            ['Best for', 'General inert or reactive atmosphere work where very low oxygen is not needed', 'Non-oxidising atmospheres, set up by evacuation and gas purging before heating'],
            ['Gas connections', 'Front-mounted gas inlet and outlet', 'Inlet and outlet for argon, nitrogen and reactive gases'],
            ['Vacuum connection', '&ndash;', 'Yes, for evacuation and purge cycles before heating'],
            ['Material and max. temperature', 'Stainless steel 1050&deg;C; Inconel 1100&deg;C', 'Stainless steel 1050&deg;C; Inconel 1100&deg;C'],
            ['Other features', 'Type N thermocouple compatible; several sizes on request', 'Furnace: two-side or four-side heating; bench-top or floor-mounted; with or without a vertical lifting door'],
        ])
        . '<p>A sand-seal retort and its furnace must be ordered together, and the furnace is modified for use with or without the retort. Fitting any metal retort may mean increasing the furnace power. On BSF furnaces, four-side heating is offered when heavier loads or metal retorts are fitted.</p>',
        ],
    ],
    'send'          => ['Furnace model', 'Part and size', 'Maximum temperature', 'Quantity'],
    'faq_heading'   => 'FAQs &ndash; Chamber Furnace Accessories',
    'faqs'          => [
        [
            'Which Accessories Does a Chamber Furnace Need?',
            '<p>The accessories a chamber furnace needs depend on its process. Controlled-atmosphere work up to 1100&deg;C uses a metal retort, fumes or binders call for a powered exhaust, and a monitor thermocouple or chart recorder gives a temperature record. A ceramic liner protects the heating elements from chemicals and fumes.</p>',
        ],
        [
            'Can a Chamber Furnace Run Under Nitrogen, Argon or Hydrogen?',
            '<p>Yes. Up to 1100&deg;C, a metal retort holds the gas around the load. The gas-tight retort has an inlet and outlet for argon, nitrogen and reactive gases, and a vacuum connection for purge cycles. Above 1100&deg;C, the BEB17 and BEB18 offer inert gas flow meters and ceramic liners for protective atmospheres, but a liner is not gas-tight. For hydrogen and other combustible gases, Elite Thermal offers a flammable gas control and safety system with timed purging and gas monitoring.</p>',
        ],
        [
            'What Is a Furnace Retort?',
            '<p>A furnace retort is a metal chamber inside the furnace. It keeps an inert or reactive gas around the load and protects the insulation and heating elements from chemicals. Elite Thermal makes sand-seal and gas-tight retorts for its chamber furnaces, in stainless steel to 1050&deg;C or Inconel to 1100&deg;C.</p>',
        ],
        [
            'Sand-Seal or Gas-Tight Retort: Which Should I Choose?',
            '<p>Choose a sand-seal retort for general atmosphere work where very low oxygen levels are not needed. The sand reduces gas leakage, but the seal is not completely airtight. Choose a gas-tight retort, with its bolted front plate, mechanical seal and vacuum connection, for a non-oxidising atmosphere. Both come in stainless steel to 1050&deg;C or Inconel to 1100&deg;C.</p>',
        ],
        [
            'What Does a Powered Exhaust Do on a Chamber Furnace?',
            '<p>A powered exhaust is a Venturi-action chimney system that improves the rate of fume and binder removal from the chamber. Several Elite Thermal chamber furnaces have a small ceramic chimney as standard, and the <a href="precision-ashing-furnaces">ashing furnaces</a> have a large metal chimney.</p>',
        ],
        [
            'Can a Retort Be Added to an Existing Chamber Furnace?',
            '<p>A retort is normally ordered with the furnace. A sand-seal retort and its furnace must be ordered together, and the furnace is modified for use with or without the retort. Fitting a metal retort may also need more furnace power. For an existing furnace, ask Elite Thermal whether it can be modified.</p>',
        ],
        [
            'How Do I Log Chamber Furnace Temperature Data?',
            '<p>Ask for a digital communications port on the chamber furnace controller: single-instrument RS232 or RS485, multi-instrument RS485, or Ethernet on certain controllers. Elite Thermal supplies the i-Tools software to log the data and run programs from a computer, or a chart recorder for a paper or paperless record.</p>',
        ],
    ],
];

require __DIR__ . '/includes/templates/category.php';
