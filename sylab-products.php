<?php
$page = [
    'title'       => 'Sylab Division | Elite Furnaces',
    'description' => '',
    'keywords'    => 'Sylab Division Products, Syalb Products, Elite Furnaces UK',
];
ob_start(); ?>
<!-- <meta name="twitter:image" content="/assets/images/consumables/.webp">
<meta property="og:image" content="/assets/images/consumables/.webp"> -->
<script type="application/ld+json">{
    "@context": "https://schema.org",
    "@type": "Product",
    "name": "Sylab Products",
    "description": "Comprehensive range of Sylab laboratory testing equipment, furnaces, analysers, accessories and thermal processing solutions.",
    "image": [
        "https://elitefurnaces.com/assets/images/products/sylab-products.webp"
    ],
    "url": "https://elitefurnaces.com/sylab-products",
    "category": "Furnace Products",
    "brand": {
        "@type": "Brand",
        "name": "Elite Thermal Systems Ltd"
    },
    "manufacturer": {
        "@type": "Organization",
        "name": "Elite Thermal Systems Ltd",
        "url": "https://elitefurnaces.com/",
        "telephone": "+44 (0)7955 405347",
        "email": "contact@elitefurnaces.com",
        "logo": "https://elitefurnaces.com/assets/images/logo/elitelogo.png",
        "address": {
            "@type": "PostalAddress",
            "streetAddress": "Units F1-F2 and F3, Welland Business Park, Valley Way",
            "addressLocality": "Market Harborough",
            "addressRegion": "Leicestershire",
            "postalCode": "LE16 7PS",
            "addressCountry": "GB"
        },
        "geo": {
            "@type": "GeoCoordinates",
            "latitude": "52.4825352",
            "longitude": "-0.90331"
        },
        "openingHoursSpecification": [
            {
                "@type": "OpeningHoursSpecification",
                "dayOfWeek": [
                    "Monday",
                    "Tuesday",
                    "Wednesday",
                    "Thursday",
                    "Friday",
                    "Saturday"
                ],
                "opens": "08:30",
                "closes": "17:00"
            }
        ]
    }
}</script>
<script type="application/ld+json">{
    "@context": "https://schema.org",
    "@type": "BreadcrumbList",
    "itemListElement": [
        {
            "@type": "ListItem",
            "position": 1,
            "name": "Home",
            "item": "https://elitefurnaces.com"
        },
        {
            "@type": "ListItem",
            "position": 2,
            "name": "Furnace Products",
            "item": "https://elitefurnaces.com/furnace-products"
        },
        {
            "@type": "ListItem",
            "position": 3,
            "name": "Sylab Products",
            "item": "https://elitefurnaces.com/sylab-products"
        }
    ]
}</script>
<!-- Product Schema End -->
<?php
$page['head'] = ob_get_clean();
require __DIR__ . '/includes/header.php';
?>
    <!-- ========================
       page title 
    =========================== -->
    <section class="page-title-layout2 page-title-light text-center pb-0 bg-overlay bg-parallax">
      <div class="bg-img"><img src="assets/images/page-titles/10.webp" alt="Sylab Products" /></div> 
      <div class="container">
        <div class="row">
          <div class="col-sm-12 col-md-12 col-lg-12 col-xl-6 offset-xl-3">
            <h1 class="pagetitle-heading">Sylab Division</h1>
             
          </div><!-- /.col-xl-6 -->
        </div><!-- /.row -->
      </div><!-- /.container -->
      <div class="breadcrumb-area">
        <div class="container">
          <nav>
            <ol class="breadcrumb justify-content-center mb-0">
              <li class="breadcrumb-item">
                <a href="./"><i class="icon-home"></i> <span>Home</span></a>
              </li>
               
              <li class="breadcrumb-item active" aria-current="page">Sylab Division</li>
            </ol>
          </nav>
        </div><!-- /.container -->
      </div><!-- /.breadcrumb-area -->
    </section><!-- /.page-title -->

    <!-- ========================
        Services Layout 1
    =========================== -->
    <section class="services-layout1">
      <div class="container">
          
          <div class="row">
          <!-- service item #1 -->
          <div class="col-sm-12 col-md-12 col-lg-12 text-center mb-40">
          <p><b>A new chapter begins: Certified Reference Materials are now part of the Elite family.</b></p>
          <p>Through the integration of Sylab France (Sylab S.A.R.L.) into Elite Thermal Systems Ltd., UK, we are consolidating our capabilities to better support our global customers.
This transition reinforces our commitment to exceptional quality, consistent performance, and world-class technical support across our entire CRM range.</p>

<p>For enquiries or further information, please <a href="contactus"><strong>contact us</strong></a> - our team will be happy to assist you.</p>
          </div>
          </div>
          
        <div class="row">
          <!-- service item #1 -->
          <div class="col-sm-12 col-md-6 col-lg-4 offset-lg-4">
            <div class="service-item">
              <div class="service-img">
               <a href="consumables-and-reference-materials"><img src="https://elitefurnaces.com/assets/images/consumables/consumables-and-reference-materials.webp" alt="Thermo Gravimetric Analyser" /></a>
              </div>
              <div class="service-body text-center">
               
                <h4 class="service-title">
                  <a href="consumables-and-reference-materials">Consumables & Reference Materials</a>
                </h4>
                
                             </div> 
            </div> 
          </div> 
          
           <!-- service item #1 -->
          <div class="col-sm-12 col-md-6 col-lg-4 offset-lg-1" style="display:none;">
            <div class="service-item">
              <div class="service-img">
               <a href="ash-fusion-analyzer"><img src="assets/images/products/ash-fusion-analyzer.webp" alt="Ash Fusion Analyzer" /></a>
              </div>
              <div class="service-body text-center">
               
                <h4 class="service-title">
                  <a href="ash-fusion-analyzer">Ash Fusion Analyzer</a>
                </h4>
                
                             </div> 
            </div> 
          </div> 
          
          
         
         </div><!-- /.row -->
       </div><!-- /.container -->
    </section><!-- /.Services Layout 1 -->

 
 
 
 







 

 <!-- ========================
      Footer
    ========================== -->
    
<?php require __DIR__ . '/includes/footer.php'; ?>
