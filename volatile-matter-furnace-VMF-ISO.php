<?php
$page = [
    'title'       => 'Volatile Matter Furnace to ISO 562 | Elite Furnaces',
    'description' => 'Volatile matter furnace for coal and coke testing to ISO 562. 1100&deg;C maximum, 4, 6 or 9 crucible racks and three check points for temperature. Get a quote.',
    'keywords'    => 'Volatile matter in chamber furnace, chamber furnaces',
    'image'       => 'https://elitefurnaces.com/assets/images/products/volatile-matter-furnace-VMF-ISO.webp',
];

require_once __DIR__ . '/includes/templates/parts.php';

$product = [
    'code'        => 'VMF/ISO',
    'h1'          => 'Volatile Matter Furnace VMF/ISO for ISO 562',
    'intro'       => '<p>A volatile matter furnace heats a covered sample of coal or coke without air, so that the laboratory can measure how much weight it loses as gas and vapour. The loss, less the moisture, is the volatile matter.</p>
<p>These volatile matter furnaces are manufactured and supplied by Elite Thermal Systems (Elite Furnaces), an ISO 9001:2015 certified UK furnace manufacturer. The VMF/ISO is a front loading chamber furnace for ISO 562. It reaches 1100&deg;C and can take racks of 4, 6 or 9 crucibles. If you test to ASTM D3175, choose the <a href="volatile-matter-furnace-VMF-ASTM-Series">VMF/ASTM furnace</a>.</p>',
    'image'       => 'assets/images/products/volatile-matter-furnace-VMF-ISO.webp',
    'crumbs'      => [
        './'                                   => 'Home',
        'advanced-coal-coke-testing-equipment' => 'Coal and Coke Testing',
    ],
    'facts'       => [
        'Maximum temperature'    => '1100&deg;C',
        'Continuous temperature' => '1050&deg;C',
        'Test method'            => 'ISO 562',
    ],
    'tables'      => [
        [
            'VMF/ISO Specifications',
            et_table(['Specification', 'VMF/ISO'], [
            ['Maximum temperature', '1100&deg;C'],
            ['Maximum continuous temperature', '1050&deg;C'],
            ['Chamber (H x W x D)', '110 x 200 x 254 mm'],
            ['Outside size (H x W x D)', '727 x 582 x 645 mm (indicative)'],
            ['Heating', 'Open spiral elements in the roof and under the hearth'],
            ['Power', '3000 W'],
            ['Supply', '230 V, 1-phase'],
            ['Temperature check', 'Three positions for external thermocouples'],
            ['Datasheet', '<a href="https://elitefurnaces.com/datasheets/volatile-matter-furnace-vmf-iso.pdf" target="_blank" rel="noopener" aria-label="Volatile matter furnace VMF/ISO datasheet, PDF">PDF</a>'],
        ]),
        ],
    ],
    'sections'    => [
        [
            'How the Furnace Is Designed for ISO 562',
            '<p>ISO 562 heats the sample at 900&deg;C for 7 minutes, out of contact with air. The method also sets rules for the furnace. The table shows the main ones and the matching parts of the VMF/ISO.</p>'
        . et_table(['What ISO 562 asks for', 'What the VMF/ISO has'], [
            ['A steady 900&deg;C', 'A continuous limit of 1050&deg;C, with a PID controller'],
            ['Temperature checked under each crucible position', 'Three positions for external thermocouples, to check the temperature under the crucibles'],
            ['Limited air flow through the furnace', 'A chimney that can be restricted'],
            ['Back to 900&deg;C within 4 minutes of loading a cold rack', 'Elements above and below, in light insulation'],
            ['Fused silica crucibles with close-fitting lids', 'Crucibles and lids to ISO 562, as an option'],
        ])
        . '<p>These points come from the 2010 edition. ISO now lists <a href="https://www.iso.org/standard/86976.html" target="_blank" rel="noopener">ISO 562:2024</a>, so check them against the edition you work to. Ask us about recovery time with a full load, and how the three check positions line up with your chosen rack.</p>
<p>ISO 562 covers hard coal and coke. The scope does not include brown coal or lignite.</p>',
            'How it works',
        ],
        [
            'Crucible Racks and Accessories',
            '<p>Racks let you load and remove several crucibles together, so that they all have the same heating time. We offer:</p>
<ul>
<li>crucible racks with 4, 6 or 9 positions</li>
<li>a tray handle for lifting the rack in and out</li>
<li>crucibles and lids to ISO 562</li>
<li>a calibrated thermocouple probe with a digital display</li>
<li>programmable controllers with an alarm and timer</li>
</ul>
<p>Tell us which rack material you prefer, and we will confirm what is available.</p>'
        . et_gallery([
            ['assets/images/products/vmaf-crucible-with-lid.webp', 'Crucible with lid for ISO 562 volatile matter tests'],
            ['assets/images/products/vmaf-4-position-crucible-rack.webp', 'Four-position crucible rack'],
            ['assets/images/products/vmaf-6-position-crucible-rack.webp', 'Six-position crucible rack'],
            ['assets/images/products/vmaf-9-position-crucible-rack.webp', 'Nine-position crucible rack'],
            ['assets/images/products/vmaf-tray-handle-for-holding-crucible-racks.webp', 'Tray handle for crucible racks'],
        ]),
            '',
        ],
        [
            'ISO 562 or ASTM D3175?',
            '<p>Choose the furnace by the standard your customer or laboratory works to. The two methods use different temperatures and loading, so their results are not interchangeable.</p>'
        . et_table(['Specification', 'ISO 562', 'ASTM D3175'], [
            ['Test temperature', '900&deg;C', '950&deg;C'],
            ['Heating time', '7 minutes', '7 minutes'],
            ['Furnace type', 'Chamber furnace', 'Vertical tube furnace'],
            ['Loading', 'Crucibles on a stand or rack', 'One crucible lowered in on a wire holder'],
            ['Our model', 'VMF/ISO', '<a href="volatile-matter-furnace-VMF-ASTM-Series">VMF/ASTM</a>'],
        ])
        . '<p>If you need moisture, volatile matter and ash from one automatic run, look at our <a href="advanced-thermo-gravimetric-analyzers">thermogravimetric analysers</a>.</p>',
            '',
        ],
        [
            'Standard Features',
            '<p>The VMF/ISO volatile matter furnace has:</p>
<ul>
<li>roof and hearth elements for fast heating</li>
<li>insulation with low thermal mass</li>
<li>a door that lifts vertically and keeps its hot face away from the operator</li>
<li>a door switch that cuts power to the elements when the door opens</li>
<li>a chimney with a means of restricting the air flow</li>
<li>a microprocessor PID controller</li>
</ul>',
            'Features',
        ],
    ],
    'faq_heading' => 'FAQs &ndash; Volatile Matter Furnaces',
    'faqs'        => [
        [
            'What Is Volatile Matter in Coal?',
            '<p>Volatile matter is the part of coal that leaves as gas and vapour when the coal is heated without air. Moisture is measured separately and taken off. Volatile matter is used to rank coals, and it helps to show how a coal will light, burn and form coke.</p>',
        ],
        [
            'What Temperature Is Used for the Volatile Matter Test?',
            '<p>ISO 562 uses 900&deg;C for 7 minutes. ASTM D3175 uses 950&deg;C for 7 minutes. Always give the standard with the result, because the two temperatures can give different figures for the same coal.</p>',
        ],
        [
            'How Is Volatile Matter Calculated?',
            '<p>Weigh the sample before and after heating, and work out the loss as a percentage of the starting weight. Then take off the moisture percentage. For example, a sample that loses 30% in total and holds 2% moisture has 28% volatile matter.</p>',
        ],
        [
            'Why Must the Furnace Regain Its Temperature Quickly?',
            '<p>A cold rack of crucibles cools the furnace when it goes in. The sample is heated for only 7 minutes, so a slow recovery means less time at the right temperature. That is why ISO 562 limits the recovery time.</p>',
        ],
        [
            'How Many Samples Can Be Tested at Once?',
            '<p>The VMF/ISO can take a rack of 4, 6 or 9 crucibles. Tell us how many samples you test each day, and we will suggest a rack.</p>',
        ],
        [
            'Can I Use the Same Furnace for Ash?',
            '<p>ISO 562 and ash tests need different conditions. A volatile matter test keeps air out, while an ash test needs a good air supply. For ash, choose one of our <a href="precision-ashing-furnaces">ashing furnaces</a>.</p>',
        ],
    ],
    'send'        => ['The test and the standard you follow', 'Samples per day', 'Sample type', 'Power supply on site'],
    'related'     => [
        ['minimum-free-space-oven', 'assets/images/products/minimum-free-space-oven-iso.webp', 'Minimum free space oven, MFSO', ''],
        ['free-swelling-index-furnace', 'assets/images/products/free-swelling-index-furnace.webp', 'Free swelling index furnace, FSI', ''],
        ['gray-king-coke-test-furnace', 'assets/images/products/gray-king-coke-test-furnace.webp', 'Gray King coke test furnace, GKF', ''],
        ['co2-reactivity-test-furnace', 'assets/images/products/co2-reactivity-test-furnace.webp', 'CO2 reactivity test furnace', 'Tests how fast calcined petroleum coke reacts with carbon dioxide, to ISO 12981-1.'],
        ['sulphur-chlorine-in-coal-and-coke', 'assets/images/products/sulphur-chlorine-in-coal-and-coke.webp', 'Sulphur and chlorine furnaces for coal and coke', 'TSH12-CS and TSH14-CS tube furnaces for sulphur and chlorine content by high-temperature combustion.'],
    ],
];

require __DIR__ . '/includes/templates/product.php';
