<?php
$page = [
    'title'       => 'Free Swelling Index Furnace (FSI / CSN) | Elite Furnaces',
    'description' => 'Free swelling index furnace for the crucible swelling number test on coal, to ISO 501 and ASTM D720. 900&deg;C maximum, crucible and lid included. Get a quote.',
    'keywords'    => 'Free Swelling Index Furnace, Swelling Index Furnace, FSI',
    'image'       => 'https://elitefurnaces.com/assets/images/products/free-swelling-index-furnace.webp',
];

require_once __DIR__ . '/includes/templates/parts.php';

$product = [
    'code'        => 'FSI',
    'h1'          => 'Free Swelling Index Furnace (FSI)',
    'intro'       => '<p>A free swelling index furnace heats a small coal sample in a covered crucible, to show how much the coal swells as it turns to coke. The result is the free swelling index (FSI), also called the crucible swelling number (CSN).</p>
<p>These free swelling index furnaces are manufactured and supplied by Elite Thermal Systems (Elite Furnaces), an ISO 9001:2015 certified UK furnace manufacturer. The FSI is a top opening furnace for the ISO 501 and ASTM D720 tests, and reaches 900&deg;C. A crucible, lid and wire holder come with it.</p>',
    'image'       => 'assets/images/products/free-swelling-index-furnace.webp',
    'crumbs'      => [
        './'                                   => 'Home',
        'advanced-coal-coke-testing-equipment' => 'Coal and Coke Testing',
    ],
    'facts'       => [
        'Maximum temperature'    => '900&deg;C',
        'Continuous temperature' => '850&deg;C',
        'Loading'                => 'Top opening',
    ],
    'tables'      => [
        [
            'FSI Furnace Specifications',
            et_table(['Specification', 'Free swelling index furnace, FSI'], [
            ['Maximum temperature', '900&deg;C'],
            ['Continuous temperature', 'Up to 850&deg;C'],
            ['Standards', 'ISO 501, BS ISO 501, ASTM D720'],
            ['Loading', 'Top opening'],
            ['Thermocouple', 'Type N'],
            ['Outside size (H x W x D)', '555 x 480 x 355 mm (indicative)'],
            ['Net weight', '19 kg'],
            ['Supply', '230 V, 1-phase, 50 Hz'],
            ['Power', '0.5 kVA'],
            ['Datasheet', '<a href="https://elitefurnaces.com/datasheets/free-swelling-index-furnace.pdf" target="_blank" rel="noopener" aria-label="Free swelling index furnace, FSI datasheet, PDF">PDF</a>'],
        ]),
        ],
    ],
    'sections'    => [
        [
            'What Is the Free Swelling Index?',
            '<p>The free swelling index is a number from 0 to 9, in steps of 0.5, that shows how much a coal swells when it is heated in a covered crucible. The heated coal forms a small solid lump called a coke button. Its size and shape are compared with a chart of standard profiles, and the closest match gives the number.</p>
<p>The same test has two names:</p>
<ul>
<li><strong>FSI</strong> means free swelling index. ASTM D720 uses this name.</li>
<li><strong>CSN</strong> means crucible swelling number. ISO 501 uses this name.</li>
</ul>',
            '',
        ],
        [
            'How Does the FSI Test Work?',
            '<p>The FSI test heats a covered crucible of ground coal very quickly, then compares the coke button with standard shapes. The main steps are:</p>
<ul>
<li><strong>Prepare the coal.</strong> Grind it to the size your standard sets, but no finer, and test it soon after. Over-grinding and contact with air can both change the result.</li>
<li><strong>Load the crucible.</strong> Put the weighed sample in the silica crucible and fit the lid.</li>
<li><strong>Heat it.</strong> Lower the crucible into the hot furnace on its wire holder.</li>
<li><strong>Wait for the gases to burn off.</strong> Leave the crucible in place for the time your standard sets.</li>
<li><strong>Cool it and take out the coke button.</strong></li>
<li><strong>Match the button.</strong> Turn it to show its largest outline, and find the closest standard profile.</li>
<li><strong>Repeat the test.</strong> Your standard sets how many buttons to make and how to report the result.</li>
</ul>
<p>In the 1974 edition of ISO 501, the furnace is set so that the inside base of an empty crucible reaches about 800&deg;C in 1.5 minutes and 820&deg;C in 2.5 minutes. Check the exact figures in the edition you work to. ISO lists the current one as <a href="https://www.iso.org/standard/86994.html" target="_blank" rel="noopener">ISO 501:2025</a>.</p>',
            'How it works',
        ],
        [
            'What Does the Result Tell You?',
            '<p>The free swelling index helps to show whether a coal can form coke. A coal that leaves only loose powder scores 0. A coal that melts, swells and sets into a large button scores close to 9.</p>
<p>Steelmakers need coking coal for blast furnace coke, so the swelling index is a useful early check on a coal. It is a small, quick test and does not replace a full coking trial. Many laboratories also run the <a href="gray-king-coke-test-furnace">Gray-King coke test</a> and measure <a href="volatile-matter-furnace-VMF-ISO">volatile matter</a>.</p>
<p>A low result can also be a warning. Coal that has been stored in the open can lose some of its swelling power.</p>',
            '',
        ],
        [
            'Standard Features',
            '<p>The FSI furnace has:</p>
<ul>
<li>a top opening, so the crucible is lowered in and lifted out on its holder</li>
<li>a residual current device (RCD) to help protect the operator</li>
<li>an over-temperature controller</li>
<li>a high power resistance heating element that heats up quickly</li>
<li>a type N thermocouple and a microprocessor PID controller</li>
<li>energy-saving insulation with low thermal mass</li>
</ul>',
            '',
        ],
        [
            'What Is Supplied, and Options',
            '<p>The furnace comes with what you need to hold and heat one sample.</p>'
        . et_table(['Supplied as standard', 'Options'], [
            ['Free swelling index furnace', 'Silica crucible and lid with a hole, for calibration'],
            ['One silica crucible and one lid', 'Ceramic cooling block for hot crucibles'],
            ['One wire crucible holder', ''],
            ['Over-temperature controller', ''],
            ['Instruction manual', ''],
        ])
        . et_gallery([
            ['assets/images/products/fsi-crucible-crucible-lid.webp', 'Silica crucible and lid for the free swelling index test'],
            ['assets/images/products/fsi-inconel-crucible-wire.webp', 'Inconel wire crucible holder for the FSI furnace'],
        ]),
            'Options',
        ],
    ],
    'faq_heading' => 'FAQs &ndash; Free Swelling Index',
    'faqs'        => [
        [
            'What Is the Full Form of CSN in Coal?',
            '<p>CSN stands for crucible swelling number. It is a score from 0 to 9 that shows how much a coal swells when it is heated in a covered crucible. The standard for the test is ISO 501.</p>',
        ],
        [
            'Are FSI and CSN the Same?',
            '<p>FSI and CSN are two names for the same kind of result. ASTM D720 calls it the free swelling index, and ISO 501 calls it the crucible swelling number. Each standard has its own detailed steps, so name the one you used on your report.</p>',
        ],
        [
            'What Temperature Is Used for the Swelling Test?',
            '<p>The swelling test runs at about 820&deg;C. In the 1974 edition of ISO 501, the base of an empty crucible must reach that temperature in 2.5 minutes. Check the figures in the edition you work to. Our FSI furnace has a maximum of 900&deg;C and a continuous limit of 850&deg;C.</p>',
        ],
        [
            'Which Standards Does the FSI Furnace Follow?',
            '<p>The FSI furnace is a top opening furnace for the ISO 501, BS ISO 501 and ASTM D720 swelling tests. Tell us which edition your laboratory works to when you ask for a quote.</p>',
        ],
        [
            'What Is the Difference Between the Swelling Index and the Gray-King Test?',
            '<p>The swelling index heats a small covered sample in a few minutes and scores the coke button from 0 to 9. The Gray-King test heats coal slowly in a horizontal tube and grades the coke by its type. Laboratories often use both to judge a coking coal.</p>',
        ],
    ],
    'send'        => ['The test and the standard you follow', 'Samples per day', 'Sample type', 'Power supply on site'],
    'related'     => [
        ['minimum-free-space-oven', 'assets/images/products/minimum-free-space-oven-iso.webp', 'Minimum free space oven, MFSO', ''],
        ['volatile-matter-furnace-VMF-ISO', 'assets/images/products/volatile-matter-furnace-VMF-ISO.webp', 'Volatile matter furnace, VMF/ISO', ''],
        ['volatile-matter-furnace-VMF-ASTM-Series', 'assets/images/products/volatile-matter-furnace-VMF-ASTM-Series.webp', 'Volatile matter furnace, VMF/ASTM', ''],
        ['gray-king-coke-test-furnace', 'assets/images/products/gray-king-coke-test-furnace.webp', 'Gray King coke test furnace, GKF', ''],
        ['co2-reactivity-test-furnace', 'assets/images/products/co2-reactivity-test-furnace.webp', 'CO2 reactivity test furnace', 'Tests how fast calcined petroleum coke reacts with carbon dioxide, to ISO 12981-1.'],
        ['sulphur-chlorine-in-coal-and-coke', 'assets/images/products/sulphur-chlorine-in-coal-and-coke.webp', 'Sulphur and chlorine furnaces for coal and coke', 'TSH12-CS and TSH14-CS tube furnaces for sulphur and chlorine content by high-temperature combustion.'],
    ],
];

require __DIR__ . '/includes/templates/product.php';
