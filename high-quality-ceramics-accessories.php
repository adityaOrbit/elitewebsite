<?php
$page = [
    'title'       => 'Laboratory Furnace Accessories &amp; Ceramics | Elite Furnaces',
    'description' => 'Laboratory furnace accessories and ceramics from a UK furnace maker: crucibles, alumina work tubes to 1800&deg;C, cupels, crucible racks, end seals, spares.',
    'keywords'    => 'Elite Thermal systems provide quality accessories and safety systems for efficient heat treatment—ceramic tubes, seals, valves, timers, and stands for furnaces.',
    'image'       => 'https://elitefurnaces.com/assets/images/products/tube-furnaces-options-and-accessories.webp',
];

require_once __DIR__ . '/includes/templates/parts.php';

$category = [
    'name'          => 'Ceramics and Accessories',
    'h1'            => 'Laboratory Furnace Accessories and Ceramics',
    'intro'         => '<p>Laboratory furnace accessories include the components and consumables used to hold samples, protect the furnace and control operating conditions. These range from crucibles, boats and work tubes to ceramic liners, hearth tiles, gas controls and temperature-monitoring equipment.</p>
<p>Elite Thermal Systems (Elite Furnaces) supplies furnace accessories and laboratory ceramics for its <a href="chamber-heating-solutions">chamber furnaces</a> and <a href="tube-furnaces">tube furnaces</a>, alongside spares and consumables for its fire assay, coal and coke testing, and thermal analysis equipment. An ISO 9001:2015-certified UK furnace manufacturer established in 1998, Elite Thermal provides accessories for laboratory heating and testing applications.</p>',
    'image'         => 'assets/images/products/tube-furnaces-options-and-accessories.webp',
    'crumbs'        => [
        './'               => 'Home',
        'furnace-products' => 'Products',
    ],
    'facts'         => [],
    'range_heading' => 'Chamber and Tube Furnace Accessories',
    'cards'         => [
        ['chamber-furnaces-options-and-accessories', 'assets/images/products/chamber-furnaces-options-and-accessories.webp', 'Chamber Furnace Accessories', 'Retorts, liners, hearth tiles, crucibles, exhaust and controllers for chamber furnaces'],
        ['tube-furnaces-options-and-accessories', 'assets/images/products/tube-furnaces-options-and-accessories.webp', 'Tube Furnace Accessories', 'Work tubes, end seals, gas control, supports and radiation shields for tube furnaces'],
    ],
    'groups'        => [
        [
            'Fire Assay and Coal Test Consumables',
            [
                ['fire-assay-furnaces', 'assets/images/products/fusion-furnace.webp', 'Fire Assay Consumables', 'Elite Thermal supplies fusion crucibles, long-handled crucible tongs, lead button moulds and flux for its fire assay furnaces, plus cupels, magnesia bullion blocks, cupel tongs and cupel trays for cupellation.'],
                ['advanced-coal-coke-testing-equipment', 'assets/images/products/vmaf-crucible-with-lid.webp', 'Coal and Coke Test Crucibles', 'Elite Thermal supplies ISO 562 crucibles and lids for its VMF/ISO volatile matter furnace, plus 4-, 6- and 9-position crucible racks in metal, alumina or quartz, for its coal and coke testing equipment.'],
            ],
        ],
    ],
    'sections'      => [
        [
            'Which Furnace Accessory Does Each Job?',
            '<p>The table groups laboratory furnace accessories by the ten jobs they do, in a chamber furnace and in a tube furnace.</p>'
        . et_table(['Job', 'Chamber furnaces', 'Tube furnaces'], [
            ['Carry the sample', 'Tiles and trays; crucibles, boats, ignition dishes and plates; crucible racks; cupel trays (fire assay)', 'Crucibles, boats, ignition dishes and plates'],
            ['Handle hot samples', 'Crucible tongs, cupel tongs and loaders (fire assay); tray handles for crucible racks (coal testing)', 'Charging tongs, heat-resistant gloves and aprons, safety goggles and safety shield'],
            ['Contain the sample and atmosphere', 'Metal atmosphere retorts, up to 1100&deg;C', 'Work tubes: quartz up to 1150&deg;C, recrystallised alumina up to 1800&deg;C (horizontal, in air)'],
            ['Protect the furnace', 'Hearth tiles, ceramic liners', '&ndash;'],
            ['Support the work tube', '&ndash;', 'Tube supports for extended work tubes and the weight of the end seals'],
            ['Control the gas', 'Flammable gas control and safety system', 'Triple-flange gas-tight end seals, flowmeter, flammable gas control and safety system'],
            ['Hold heat in the hot zone', '&ndash;', 'Insulation end plugs and caps, radiation shields'],
            ['Remove fumes', 'Powered exhaust and chimney', '&ndash;'],
            ['Measure and record', 'Temperature indicator, monitor thermocouple, digital communications and software, chart recorders, time switch', 'Temperature indicator, monitor thermocouple, digital communications and software, chart recorders, time switch'],
            ['Set up safely', '&ndash;', 'Furnace stands'],
        ]),
        ],
        [
            'Ceramic and Metal Materials in Furnace Accessories',
            '<p>High-temperature furnace accessories are made from ceramics, such as alumina, sillimanite and quartz, or from heat-resistant metals, such as stainless steel and Inconel. Labs choose laboratory ceramics by temperature and by the chemicals they meet. The table lists the main materials in Elite Thermal&rsquo;s accessories, what each is used for and, where it applies, its maximum temperature.</p>'
        . et_table(['Material', 'Used for', 'Maximum rated temperature'], [
            ['Recrystallised alumina', 'Work tubes', '1800&deg;C (in air, horizontal)'],
            ['Porous sillimanite', 'Work tubes', '1500&deg;C (in air, horizontal)'],
            ['Impervious aluminous ceramic', 'Work tubes', '1450&deg;C (in air, horizontal)'],
            ['Quartz', 'Work tubes, crucible racks', '1150&deg;C (work tube in air, horizontal)'],
            ['Alumina', 'Hearth tiles, ceramic liners, crucibles, crucible racks, radiation shields', '&ndash;'],
            ['Silicon carbide', 'Hearth tiles, ceramic liners', '&ndash;'],
            ['Cordierite, fibre board, zirconia', 'Hearth tiles', '&ndash;'],
            ['Silica', 'Crucibles and lids', '&ndash;'],
            ['Magnesia (bone ash is also used for cupels)', 'Cupels', '&ndash;'],
            ['Stainless steel', 'Retorts, gas-tight end seals', '1050&deg;C (retort)'],
            ['Inconel', 'Retorts, crucibles', '1100&deg;C (retort)'],
        ])
        . '<p>Of the four work tube materials, recrystallised alumina has the highest rating: 1800&deg;C horizontal in air and 1900&deg;C vertical. Alumina furnace tubes and aluminous tubes are rated lower under vacuum, and porous sillimanite is not suitable for vacuum.</p>
<p>Recrystallised alumina is highly resistant to chemical attack, except by fluorine. Impervious aluminous ceramic tubes resist gases except fluorine, and resist flux and sulphurous or carbonaceous atmospheres. Quartz reacts with sodium, and near its top temperature with metals, carbonates and halides. Vertical and vacuum ratings for every ceramic furnace tube are on the <a href="tube-furnaces-options-and-accessories">tube furnace accessories</a> page.</p>',
        ],
    ],
    'send'          => ['Furnace model', 'Part and size', 'Maximum temperature', 'Quantity'],
    'faq_heading'   => 'FAQs &ndash; Laboratory Furnace Accessories and Ceramics',
    'faqs'          => [
        [
            'What Are Laboratory Furnace Accessories?',
            '<p>Laboratory furnace accessories, also called lab furnace accessories or laboratory furnace parts, are the parts and consumables used with a laboratory furnace. Crucibles, boats and trays hold samples, work tubes and retorts contain an atmosphere, hearth tiles and liners protect the furnace, and thermocouples and recorders measure the temperature.</p>',
        ],
        [
            'What Ceramic Components Are Used in Laboratory Furnaces?',
            '<p>Laboratory furnaces use alumina, quartz and sillimanite work tubes, ceramic hearth tiles and liners, alumina and silica crucibles, boats, ignition dishes, and alumina radiation shields. Elite Thermal supplies ceramic parts for the chamber and tube furnaces it builds, and silica and alumina crucibles for its coal and coke test equipment.</p>',
        ],
        [
            'What Is a Furnace Crucible?',
            '<p>A furnace crucible is a heat-resistant container that holds a sample in a furnace. In fire assay, refractory crucibles hold the sample and flux during fusion. In coal testing, crucibles with lids hold the sample during volatile matter and moisture tests.</p>',
        ],
        [
            'What Are the Different Types of Furnace Crucibles?',
            '<p>Laboratory furnace crucibles are available in different ceramic and metal materials, depending on the sample, temperature and testing application. Common types include alumina, silica and refractory crucibles, as well as metal crucibles made from materials such as Inconel.</p>
<p>Fire assay furnaces use refractory crucibles to hold samples and flux during fusion. Coal testing applications use silica, alumina or Inconel crucibles, depending on the test method. TGA analysers use ceramic crucibles with capacities from 8 to 45 cc. Cupels, used during cupellation to absorb lead oxide, are generally made from magnesia or bone ash.</p>',
        ],
        [
            'What Is a Furnace Work Tube?',
            '<p>A work tube is the tube that holds the sample inside a tube furnace and contains its atmosphere. Quartz tubes reach 1150&deg;C and recrystallised alumina 1800&deg;C in a horizontal furnace in air. Work tubes come closed at one end or open at both ends. Materials, sizes and end seals are compared on the <a href="tube-furnaces-options-and-accessories">tube furnace accessories</a> page.</p>',
        ],
        [
            'What Do Furnace Hearth Tiles and Ceramic Liners Do?',
            '<p>Hearth tiles and ceramic liners are the furnace ceramics that take the spills, chemicals and fumes that would otherwise reach the furnace. Hearth tiles protect the furnace floor from spillage. Removable hearth tiles are available at extra cost, and several Elite Thermal chamber furnaces have a replaceable ceramic hearth tile. Ceramic liners protect the heating elements from chemicals and fumes, but are not completely gas-tight. Hearth tile and liner materials are listed on the <a href="chamber-furnaces-options-and-accessories">chamber furnace accessories</a> page.</p>',
        ],
        [
            'How Do I Choose the Right Furnace Accessory?',
            '<p>Start with the furnace model, because many accessories are sized to it. For a work tube, give its inner and outer diameter, its length and its top temperature. Say whether the furnace is horizontal or vertical, and whether it runs in air, gas or vacuum. Choose crucibles, boats and trays by sample size and temperature, and gas parts by the gas, such as nitrogen, argon or hydrogen.</p>',
        ],
        [
            'Can I Buy Accessories and Spare Parts on Their Own?',
            '<p>Yes. Elite Thermal supplies spares with part numbers for its coal and coke test equipment, such as crucibles, racks, tray handles and a VMF/ISO heating element set, and for its <a href="advanced-thermal-analyzers">TGA analysers</a> and ash fusion determinators. Fire assay consumables can be supplied separately. For other parts, send the furnace model. Elite Thermal also calibrates and replaces thermocouples and <a href="services">refurbishes furnaces</a>, including equipment it did not make.</p>',
        ],
    ],
];

require __DIR__ . '/includes/templates/category.php';
