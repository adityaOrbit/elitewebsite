<?php
$page = [
    'title'       => 'Ash Fusion Analyser | AFT Testing to 1600°C | Elite Furnaces',
    'description' => 'UK-built ash fusion analyser for AFT determination to 1600°C. Automated imaging, ISO 540 compliant. 40 years UK engineering. Free quote in 24 hours.',
    'keywords'    => 'Ash Fusion Analyzer, Ash Fusion Analyser',
    'image'       => 'https://elitefurnaces.com/assets/images/products/ash-fusion-analyzer.webp',
];
ob_start(); ?>
<style>
 .table td, .table th {
    text-align: left !important;
}
 
     .optional-features-images {
  display: flex;
  gap: 20px; /* space between images */
  margin-top: 20px;
}

.optional-features-images img {
  width: 150px; /* or any size you prefer */
  height: auto;
  border-radius: 4px; /* optional for rounded corners */
  border:#e2e2e2 solid 1px;
}
 
 </style>
<?php
$page['head'] = ob_get_clean();

require_once __DIR__ . '/includes/templates/parts.php';

$product = [
    'code'     => 'IF2000G',
    'h1'       => 'IF2000G Series Ash Fusion Analyzer',
    'intro'    => '<p>Sylab Scientific Ash Fusion Analyzer automatically determines four critical temperatures: Deformation Temperature, Softening temperature, Hemispherical Temperature and Fluid Temperatures. It is a Fully automatic instrument for determining the Ash Fusion points by means of Image analysis. Sylab Scientific\'s Ash fusion analyzer uses modern technology for monitoring, computing, and storing results and curves obtained during the test. Up to 6 samples can be analysed in each batch.</p>
<p>Assembled in UK</p>',
    'image'    => 'assets/images/products/ash-fusion-analyzer.webp',
    'crumbs'   => [
        './'             => 'Home',
        'sylab-products' => 'Sylab Division',
    ],
    'facts'    => [
        'Temperature range'    => 'Up to 1600&deg;C',
        'Samples per batch'    => 'Up to 6',
        'Runs per working day' => '3',
    ],
    'sections' => [
        [
            'Highlights of the Ash Fusion Analyzer',
            '<ul><li>Precisely controlled high horizontal static temperature furnace</li> <li>Accepts six samples either cylinder, pyramid or cone</li> <li>High Strength Four element heating furnace</li> <li>Work tube with an integrated light for samples having low initial deformation temperatures</li> <li>Digital over-temperature protection with high alarm relay integrated high-resolution camera which is isolated from the high-temperature area to improve camera life.</li> <li>Capable to record the complete analysis video and digital capture of the images</li> <li>Adjustable grid scale for each test specimen</li> <li>Grid overlay feature for accurate comparison of sample height and width</li> <li>All test results Comply with ASTM, CEN/TS, ISO and DIN test methods. Storage of individual sample pictures (1&deg;C by 1&deg;C)</li> <li>Inbuilt CO/CO2 and CO2/H2 gas mixtures are capable of accepting premixed gases</li> <li>Inbuilt flow meters for oxidising and reducing gas flow</li></ul>',
            'Highlights',
        ],
        [
            'Features',
            '<ul><li>Programmable furnace temperature ranges</li> <li>Maximum furnace temperature:1600&deg;C</li> <li>The furnace is capable to work at both oxidizing and reducing atmospheres</li> <li>Programmable ramp rates from 1 deg per minute to 12 degC per minute</li> <li>Temperature Resolution 1&deg;C</li> <li>Specific temperature determination precision 20&deg;C</li> <li>Temperature is identified by quickly scrolling through the stored image</li> <li>Accepts specimens having Cylinder, Pyramid and Cone shape from 3mm x 3mm to 6mm x 6mm x 19mm dimensions.</li> <li>Direct specimen capturing without using mirrors for accurate and precise fusion temperature measurements.</li> <li>Gases: CO/CO2 &amp; CO2/H2 mixtures ready to use, additional features include CO, CO2 and H2 separate entries, and mixtures automatically made by the analyzer. Oxidizing atmospheres by inbuilt Air Pump (or) External Air Compressor.</li> <li>Automatic airflow cooling for the furnace + CO/CO2/H2/Air exhaust tube to the lab hood.</li></ul>',
            'Features',
        ],
        [
            'Models / Configurations',
            '<p>AFT is available in multiple models based on the application and samples</p>
<ul><li>IF2000G - HDC (Operating temperatures up to 1500&deg;C)</li> <li>IF2000G - HDBM (High temperature furnace with operating temperatures up to 1750&deg;C)</li></ul>',
            '',
        ],
        [
            'Accessories',
            '<ul><li>Long Non porous alumina tube</li> <li>Sliding Tray, Ceramic</li> <li>Ceramic Exhaust tube</li> <li>Ceramic Thermocouple Tube</li> <li>Alumina Fusion Tray</li> <li>Silicon Carbide Heating Element</li> <li>Bronze Mold, AFT, Cylinder</li> <li>Bronze Mold, AFT, Pyramid</li> <li>Agate Mortar and Pestle</li> <li>Ceramic bridge, 6 samples</li> <li>Adaptor, Fusion Tube</li></ul>',
            '',
        ],
        [
            'Certified Reference Material',
            '<p>We can offer CRMs which are compatible with our AFT, from world-renowned manufacturers. Please do contact us for further information.</p>',
            '',
        ],
        [
            'Gallery',
            '<div class="et-photos"><img src="assets/images/ashfusiongallery/aft1.png" alt="" loading="lazy"><img src="assets/images/ashfusiongallery/aft2.png" alt="" loading="lazy"><img src="assets/images/ashfusiongallery/aft3.png" alt="" loading="lazy"><img src="assets/images/ashfusiongallery/aft4.png" alt="" loading="lazy"></div>',
            '',
        ],
        [
            'Software',
            '<ul><li>Sylab Scientific AFT software gives complete solutions for your Ash Fusion analysis.</li> <li>Automatic sample shape identification.</li> <li>Continuous recording of sample images.</li> <li>Real time monitoring of the samples and test process</li> <li>Option to replay the stored images for finding the sample characteristics against temperature raise.</li> <li>Test protocols, as per ISO, ASTM, CEN/TS, DIN,CEN/TR and BIS test methods are included, in addition to simulated analysis features using recorded pictures of a previous analysis.</li> <li>Automatic identification settings are included in the setup, sample shape automatic recognition and computed points are automatically set according to the selected norms.</li> <li>Automatic and continuous high-resolution images of four melting points of each sample at different temperature intervals are set by customer preference on the computer.</li> <li>The image capture rate can be programmable from 1&deg;C per minute to 12&deg;C per minute.</li> <li>Automatic multiple images are stored on a computer in sequence including date, time and batch identified and the temperature at the point of capture.</li></ul>',
            '',
        ],
        [
            'Theory of Operation',
            '<p>During combustion of samples like Coal, Coke, Biomass and Refuse derived fuel, the remaining non-combustible material becomes ash or liquid slag. Ash Fusion Analyzers are used to determine ash cone deformation temperatures. The ash cones change shape in response to increasing heat. Temperatures are recorded for different stages in the shape changes, which, in order of increasing heat, are called : Initial deformation temperature (IT), Softening temperature (ST), Hemispherical Temperature (HT) and Fluid Temperature (FT). The behaviour of the Ash residue at high temperatures is a critical factor in selecting the suitable fuel for boilers and furnaces.</p>
<p>Ash Fusion temperature is measured at 4 points or stages of heating, by observation of the behaviour of triangular Pyramids, Cones, Cylinders prepared from ash when heated at a specific rate in a controlled atmosphere.</p>
<p>The Ash Fusion Analyzer determines the behaviour of fuel ash in combustion, gasification, liquefaction and ash utilization. The characteristics of fuel ash for its tendency to slag and foul have been traditionally related to the bulk chemistry of the ash and ash fusion temperatures. It can cause slagging or clogging problems on combustion chamber and pipe surfaces and decline heat transfer efficiency. It is said that the operating temperature should be below the fluid temperature (FT). Thus, it is necessary to study the Ash Fusion Analyzer not only theoretically, but also for practical application.</p>
<p>The Higher the fusion temperatures of the fuel-ash, the lower the tendency of the ash to slag in the combustion chamber of boilers.</p>
<p>Ash Fusion temperatures are often cited in fuel specifications for boilers, because they are believed to be a measure of the tendency of Coal Ash to form clinkers.</p>',
            '',
        ],
        [
            'Technical details',
            et_table(['Specification', 'Detail'], [
            ['<strong>Ash Fusibility Determination</strong>', 'Automatic'],
            ['<strong>Fusion Points</strong>', 'IT (Initial deformation Temperature),<br>ST (Softening Temperature),<br>HT (Hemisphere Temperature) &amp;<br>FT (Fluid/Flow Temperature)'],
            ['<strong>Maximum Samples per Analysis</strong>', 'Up to 6 samples can be analysed in each batch.'],
            ['<strong>Test Method</strong>', 'IF2000G-HDC complies with ISO 540, ASTM D 1857, CEN/TS 15370-1, CEN/TR 15404.'],
            ['<strong>Analysis Time</strong>', '3 runs per working day'],
            ['<strong>Capable to Analyse</strong>', 'Cube Cylinder, Truncated Pyramid and Upright Pyramid'],
            ['<strong>Analysis atmosphere</strong>', 'Oxidizing Atmosphere/Reducing atmosphere'],
            ['<strong>Sample shape identification</strong>', 'Pyramid, Truncated Cone, Pyramid, Cylinder and Truncated Pyramids are Automatically Identify'],
            ['<strong>Operating Furnace Temperature Range</strong>', 'up to 1600&deg;C'],
            ['<strong>Maximum Furnace Temperature Range</strong>', 'up to 1600&deg;C'],
            ['<strong>Temperature Ramp Rate</strong>', 'Programmable 1&deg;C to 12&deg;C per minute'],
            ['<strong>Heating elements</strong>', 'Silicon carbide'],
            ['<strong>Operating Condition</strong>', '15&deg;C to 35&deg;C 20% to 80%, non-condensing.'],
            ['<strong>Safety</strong>', 'Integrated CO monitor with auditory alarm, gas flow stops on alarm'],
        ])
        . et_table(['Specification', 'Detail'], [
            ['<strong>Ash Fusibility Determination</strong>', 'Automatic'],
            ['<strong>Fusion Points</strong>', 'IT (Initial Deformation Temperature),<br>ST (Softening Temperature),<br>HT (Hemisphere Temperature) &amp;<br>FT (Fluid/Flow Temperature)'],
            ['<strong>Maximum Samples per Analysis</strong>', 'Up to 6 samples can be analysed in each batch.'],
            ['<strong>Test Method</strong>', 'IF2000G-HD/IF2000G-HDBM complies with ISO 540, ASTM D 1857, CEN/TS 15370-1, CEN/TR 15404.'],
            ['<strong>Analysis Time</strong>', '3 runs per working day'],
            ['<strong>Capable to Analyse</strong>', 'Cylinder, Cube, Pyramid, Truncated Pyramid Upright Pyramid'],
            ['<strong>Analysis atmosphere</strong>', 'Oxidizing Atmosphere/Reducing atmosphere'],
            ['<strong>Sample shape identification</strong>', 'Automatic, Pyramid, Truncated Cone, Pyramid and Cylinder'],
            ['<strong>Temperature range</strong>', 'up to 17050&deg;C'],
            ['<strong>Maximum Furnace Temperature</strong>', 'up to 1600&deg;C'],
            ['<strong>Temperature Ramp Rate</strong>', 'programmable 1&deg;C to 12&deg;C per minute'],
            ['<strong>Heating elements</strong>', 'Lanthanum Chromite'],
            ['<strong>Operating Condition</strong>', '15&deg;C to 35&deg;C 20% to 80%, non-condensing.'],
            ['<strong>Safety</strong>', 'Integrated CO monitor with auditory alarm, gas flow stops on alarm'],
        ]),
            'Specifications',
        ],
    ],
    'send'     => ['The test and the standard you follow', 'Samples per day', 'Sample type', 'Power supply on site'],
];

require __DIR__ . '/includes/templates/product.php';
