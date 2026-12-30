<?php
$page = [
    'title'       => 'Elite Furnaces | Industrial Furnaces & Heating Solutions',
    'description' => 'Elite Furnaces: UK manufacturer of industrial and laboratory furnaces, ovens and thermal analysers. ISO 9001 certified. Custom builds. Get a quote.',
    'keywords'    => 'High-performance industrial furnaces, Elite Furnaces, Elite thermal, Split tube furnaces, Elite Thermal Systems UK, Industrial Furnaces, furnaces UK',
    'image'       => 'https://elitefurnaces.com/assets/images/sliders/Tube-Furnaces.webp',
];
ob_start(); ?>
<script type="application/ld+json">{
    "@context": "https://schema.org",
    "@type": "LocalBusiness",
    "name": "Elite Thermal Systems Ltd",
    "url": "https://elitefurnaces.com/",
    "image": "https://elitefurnaces.com/assets/images/logo/elitelogo.png",
    "logo": "https://elitefurnaces.com/assets/images/logo/elitelogo.png",
    "description": "Elite Furnaces: UK manufacturer of industrial and laboratory furnaces, ovens and thermal analysers. ISO 9001 certified. Custom builds. Get a quote.",
    "telephone": "+44 (0)7955 405347",
    "email": "contact@elitefurnaces.com",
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
                "Friday"
            ],
            "opens": "08:30",
            "closes": "17:00"
        }
    ],
    "sameAs": [
        "https://www.facebook.com/elitethermalsystems",
        "https://www.linkedin.com/company/elitethermalsystems",
        "https://www.youtube.com/@elitefurnaces"
    ],
    "areaServed": {
        "@type": "Country",
        "name": "United Kingdom"
    },
    "priceRange": "\u00a3\u00a3"
}</script>
<style>
.about-layout1 .about-Text {
    padding: 30px 0 0 0px;
}
.about-layout1 .about-badge {
    position: absolute;
    top: -60px;
    right: -9px;
}
  .bg-secondary {
    background-color: #2c2d78 !important;
}
.features-list-layout2 .feature-item {
    padding: 20px;
    border-radius: 0;
    background: #eef7ff!important;
}  

.slick-slider {
    position: relative;
    display: block;
    margin-bottom: 0px!important;
    padding-bottom:0px !important;
}
.slick-slide { margin: 15px; transition: opacity 0.3s ease, visibility 0.3s ease, box-shadow 0.4s ease; height: 394!important; } 
.bg-overlay-primary-gradient:before {
    opacity: 0.95;
    background-color: #183867;
   background-image: linear-gradient(90deg, rgba(29, 42, 77, 0) 0%, rgba(37, 39, 117, 0) 0%, rgb(15 16 67) 80%)!important;
}
section 
 {
    position: relative;
    padding-top: 80px;
    padding-bottom: 0px!important;
}



/* Footer Strip */
/* SERVICE CARE SECTION */
.service-care-section {
    padding: 30px 0 !important;
}

.service-care-wrapper {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 25px;
    padding: 30px 26px;
    background: linear-gradient(to right, #103451, #153e60, #061f30);
    border-radius: 13px;
    box-shadow: 0 3px 7px rgba(0,0,0,0.18);
}

/* CONTENT */
.service-care-content {
    flex: 1;
    min-width: 0;
}

.service-care-label {
    display: inline-block;
    background: #e40f23;
    color: #ffffff;
    font-size: 9px;
    font-weight: 400;
    padding: 4px 11px;
    border-radius: 5px;
    margin-bottom: 9px;
}

.service-care-content h3 {
    color: #fff;
    font-size: 23px;
    font-weight: 400;
    line-height: 1.3;
    margin: 0 0 8px;
}

.service-care-content p {
    color: #d3dce5;
    font-size: 14px;
    font-weight: 400;
    line-height: 1.7;
    margin: 0;
    max-width: 450px;
}

/* BUTTONS */
.service-care-actions {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 10px;
    flex-shrink: 0;
}

.service-care-actions a {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 11px 14px;
    border-radius: 10px;
    font-size: 12px;
    font-weight: 400;
    text-decoration: none !important;
    white-space: nowrap;
    transition: all 0.3s ease;
}

.service-care-book {
    background: #e40f23;;
    color: #fff !important;
    border: 1px solid #ff9829;
}

.service-care-book:hover {
    background: #fff;
    color: #172b3b !important;
}

.service-care-call {
    background: rgb(24, 56, 103, 0.45);
    border: 1px solid rgba(255,255,255,0.22);
    color: #fff !important;
}

.service-care-call i {
    color: #ffffff;
}

.service-care-call:hover {
    background: rgba(255,255,255,0.20);
    color: #fff !important;
}

/* TABLET */
@media (max-width: 1199px) {
    .service-care-wrapper {
        gap: 18px;
    }

    .service-care-actions {
        flex-wrap: wrap;
    }
}

/* MOBILE */
@media (max-width: 767px) {
    .service-care-section {
        padding: 20px 0 !important;
    }

    .service-care-wrapper {
        display: block;
        padding: 24px 20px;
    }

    .service-care-content h3 {
        font-size: 19px;
    }

    .service-care-content p {
        font-size: 13px;
        max-width: 100%;
    }

    .service-care-actions {
        display: flex;
        flex-direction: column;
        align-items: stretch;
        margin-top: 20px;
    }

    .service-care-actions a {
        width: 100%;
        box-sizing: border-box;
        white-space: normal;
        text-align: center;
        padding: 12px 10px;
        font-size: 11px;
    }
}
</style>
<link rel="stylesheet" href="assets/css/indexwelcome.css">
<?php
$page['head'] = ob_get_clean();
require __DIR__ . '/includes/header.php';
?>
<style>
/* Desktop */
.slider-layout2 .slide-item {
    height: auto;
    padding-top: 50px;
    padding-bottom: 0;
}

/* Mobile */
@media (max-width: 767px) {
    .slider-layout2 .slide-item {
        padding-top: 10px;
        padding-bottom: 150px;
    }
}
</style>
 
  <!-- ============================
        Slider
    ============================== -->
    <section class="slider slider-layout2">
      <div class="slick-carousel carousel-dots-light m-slides-0"
        data-slick='{"slidesToShow": 1,"autoplay": true, "arrows": false, "dots": true, "speed": 4000,"fade": true,"cssEase": "linear"}'> 
        
        <div class="slide-item  align-v-h">   <!-- bg-overlay -->
          <div class="bg-img"><img src="assets/images/sliders/Chamber-Furnaces.webp" alt="Chamber Furnaces" /></div>
          <div class="container">
            <div class="row align-items-center">
              <div class="col-sm-12 col-md-12 col-lg-12 col-xl-7">
                <div class="slide-content">
                  <h2 class="slide-title">Laboratory & Industrial <br />Chamber Furnaces up to 1800&deg;C</h2>
                  <p class="slide-desc">Elite Thermal offers a wide range of Standard and Custom - Designed Chamber Furnaces.</p>
                  <div class="d-flex flex-wrap align-items-center">
                    <a href="https://elitefurnaces.com/chamber-furnaces" class="btn btn-secondary mr-30">  <!-- btn-white btn-white-style2 -->
                      <span>Learn more</span>
                      <i class="icon-arrow-right"></i>
                    </a>
                   
                  </div>
                </div><!-- /.slide-content -->
              </div><!-- /.col-xl-7 -->
            </div><!-- /.row -->
          </div><!-- /.container -->
        </div><!-- /.slide-item bg-overlay-->
        <div class="slide-item  align-v-h">
          <div class="bg-img"><img src="assets/images/sliders/Tube-Furnaces.webp" alt="Tube-Furnaces" /></div>
          <div class="container">
            <div class="row align-items-center">
              <div class="col-sm-12 col-md-12 col-lg-12 col-xl-7">
                <div class="slide-content">
                  <h2 class="slide-title">Horizontal & Vertical <br />Tube Furnaces up to 1850&deg;C</h2>
                  <p class="slide-desc">Standard and Customized Tube Furnaces for research & Industrial Applications.</p>
                  <div class="d-flex flex-wrap align-items-center">
                     <a href="tube-furnaces" class="btn btn-secondary mr-30">  <!-- btn-white btn-white-style2 -->
                      <span>Learn more</span>
                      <i class="icon-arrow-right"></i>
                    </a>
                     
                  </div>
                </div>
              </div> 
            </div> 
          </div> 
        </div> 
        
        
        
        <div class="slide-item  align-v-h">
          <div class="bg-img"><img src="assets/images/sliders/Custom-Designed-Furnaces.webp" alt="Custom Designed Furnaces" /></div>
          <div class="container">
            <div class="row align-items-center">
              <div class="col-sm-12 col-md-12 col-lg-12 col-xl-7">
                <div class="slide-content">
                  <h2 class="slide-title">Custom Designed Furnaces</h2>
                  <p class="slide-desc">Elite Thermal develops Innovative designs to meet Tailor-made client's needs.</p>
                  <div class="d-flex flex-wrap align-items-center">
                    <a href="tailored-custom-furnace-solutions" class="btn btn-secondary mr-30">  <!-- btn-white btn-white-style2 -->
                      <span>Learn more</span>
                      <i class="icon-arrow-right"></i>
                    </a>
                  </div>
                </div>
              </div> 
            </div> 
          </div> 
        </div>
        
        <div class="slide-item  align-v-h">
          <div class="bg-img"><img src="assets/images/sliders/Ovens.webp" alt="Ovens" /></div>
          <div class="container">
            <div class="row align-items-center">
              <div class="col-sm-12 col-md-12 col-lg-12 col-xl-7">
                <div class="slide-content">
                  <h2 class="slide-title">Ovens</h2>
                  <p class="slide-desc">Laboratory Ovens</p>
                  <div class="d-flex flex-wrap align-items-center">
                    <a href="industrial-heating-ovens" class="btn btn-secondary mr-30">  <!-- btn-white btn-white-style2 -->
                      <span>Learn more</span>
                      <i class="icon-arrow-right"></i>
                    </a>
                  </div>
                </div>
              </div> 
            </div> 
          </div> 
        </div>
        
        <div class="slide-item  align-v-h">
          <div class="bg-img"><img src="assets/images/sliders/Ash-Fusion-Determinators.webp" alt="Ash Fusion Determinators" /></div>
          <div class="container">
            <div class="row align-items-center">
              <div class="col-sm-12 col-md-12 col-lg-12 col-xl-7">
                <div class="slide-content">
                  <h2 class="slide-title">Ash Fusion Determinators</h2>
                  <p class="slide-desc">Elite Thermal has been manufacturing Ash Fusion Determinators for over 10 years now.</p>
                  <div class="d-flex flex-wrap align-items-center">
                    <a href="advanced-ash-fusion-testing" class="btn btn-secondary mr-30">  <!-- btn-white btn-white-style2 -->
                      <span>Learn more</span>
                      <i class="icon-arrow-right"></i>
                    </a>
                  </div>
                </div>
              </div> 
            </div> 
          </div> 
        </div>
        
        <div class="slide-item  align-v-h">
          <div class="bg-img"><img src="assets/images/sliders/Thermogravimetric-Analysers.webp" alt="Thermogravimetric Analysers" /></div>
          <div class="container">
            <div class="row align-items-center">
              <div class="col-sm-12 col-md-12 col-lg-12 col-xl-7">
                <div class="slide-content">
                  <h2 class="slide-title">Thermogravimetric Analysers</h2>
                  <p class="slide-desc">Elite's Thermogravimetric Analysers (TGA) are high - performance proximate Analysers.</p>
                  <div class="d-flex flex-wrap align-items-center">
                    <a href="https://elitefurnaces.com/thermo-gravimetric-analyser" class="btn btn-secondary mr-30">  <!-- btn-white btn-white-style2 -->
                      <span>Learn more</span>
                      <i class="icon-arrow-right"></i>
                    </a>
                  </div>
                </div>
              </div> 
            </div> 
          </div> 
        </div>
        
         <div class="slide-item  align-v-h">
          <div class="bg-img"><img src="assets/images/sliders/consumables-and-reference-materials.webp" alt="consumables and reference materials" /></div>
          <div class="container">
            <div class="row align-items-center">
              <div class="col-sm-12 col-md-12 col-lg-12 col-xl-7">
                <div class="slide-content">
                  <h2 class="slide-title">Elite Expands into <br />Certified Reference Materials</h2>
                  <p class="slide-desc">The integration of Sylab France into Elite Thermal Systems Ltd. elevates our global presence and ensures consistent, high-quality CRM solutions.</p>
                  <div class="d-flex flex-wrap align-items-center">
                    <a href="consumables-and-reference-materials" class="btn btn-secondary mr-30">  <!-- btn-white btn-white-style2 -->
                      <span>Learn more</span>
                      <i class="icon-arrow-right"></i>
                    </a>
                  </div>
                </div>
              </div> 
            </div> 
          </div> 
        </div> 
        
        
        
        
        
        
      </div><!-- /.carousel -->
    </section>
    <!-- /.slider -->

<section class="elite-about" style="padding-top:0px;">
  <div class="elite-container">

    <div class="elite-hero">

      <div class="elite-copy">
        <div class="elite-eyebrow">
          <span>ABOUT ELITE THERMAL</span>
          <i></i>
        </div>

        <h1>
          <span>High-Performance</span>
          <span>Thermal Solutions for</span>
          <span>Industry and Research</span>
        </h1>

        <div class="elite-rule"></div>

        <div class="elite-description">
          <p>
            At Elite Thermal, we specialize in the design, manufacture, and global
            supply of high-performance electric furnaces, ovens, and thermal
            analysers. Since our inception in 1998, we have been a trusted partner
            to laboratories and industries worldwide.
          </p>

          <p>
            Our philosophy is simple: uncompromising quality at competitive prices.
            We don't just supply equipment; we deliver end-to-end thermal
            solutions backed by expert support and a commitment to your success.
          </p>
        </div>

        <div class="elite-buttons">
          <a href="furnace-products" class="elite-btn elite-btn-red">
            <span>Explore Our Solutions</span><!-- <b>→</b> -->
          </a>
          <a href="elitefurnaces-about" class="elite-btn elite-btn-white">
            <span>Learn More About Us</span> 
          </a>
        </div>
      </div>

      <div class="elite-photo-wrap">
        <div class="elite-photo">
          <img src="assets/images/office.webp" alt="Elite Thermal office">
        </div>

        <div class="elite-location">
          <div class="elite-pin">●</div>
          <div>
            <strong>Units F1-F2 and F3, Welland Business Park, Valley Way,</strong>
            <span>Market Harborough, Leicestershire LE16 7PS, UK</span>
          </div>
        </div>
      </div>

    </div>

    <div class="elite-features">

      <div class="elite-feature">
        <div class="elite-icon">♙</div>
        <div>
          <h3><span>40+</span><span>Years of Excellence</span></h3>
          <p>Decades of engineering expertise in thermal solutions and furnace design.</p>
        </div>
      </div>

      <div class="elite-feature">
        <div class="elite-icon">◇</div>
        <div>
          <h3><span>High Quality</span><span>Manufacturing</span></h3>
          <p>Built to the highest standards for reliability, durability and performance.</p>
        </div>
      </div>

      <div class="elite-feature">
        <div class="elite-icon">◎</div>
        <div>
          <h3><span>Global Reach</span></h3>
          <p>Empowering research and industry worldwide with innovative and reliable thermal solutions.</p>
        </div>
      </div>

      <div class="elite-feature">
        <div class="elite-icon">♧</div>
        <div>
          <h3><span>Expert Support</span></h3>
          <p>Dedicated team providing end-to-end support from consultation to after-sales service.</p>
        </div>
      </div>

    </div>
  </div>
</section> 





 
 <section class="team-layout1 pb-30">
      <div class="container">
      <div class="row">
          <div class="col-sm-12 col-md-12 col-lg-6 offset-lg-3">
            <div class="heading-layout2 text-center mb-50">
              <h2 class="heading-subtitle">Elite Thermal delivers excellence in</h2>
              <h3 class="heading-title">Laboratory and Industrial Furnaces Ovens  & Thermal Analysers</h3>
            </div>
          </div> 
        </div>
        <div class="row">
          <!-- Member #1 -->
          <div class="col-sm-6 col-md-4 col-lg-4">
            <div class="member">
              <div class="member-img">
                <a href="https://elitefurnaces.com/chamber-furnaces"><img src="assets/images/Chamber-Furnaces.webp" alt="Chamber Furnaces" /></a>
              </div> 
              <div class="member-info"> <!--  d-flex align-items-center justify-content-between -->
                <div>
                  <h5 class="member-name text-center"><a href="https://elitefurnaces.com/chamber-furnaces">Chamber Furnaces</a></h5>
                <!--  <!-- <p class="member-desc">Your focus is on providing patients the best possible care and we’re here to help. </p> 
    <div class="mt-20" align="center"><a href="" class="btn-secondary btn-md mr-30" style="padding:5px; display:block; text-align:center;">View</a></div> -->
                </div>
              <!--  <ul class="social-icons list-unstyled mb-0">
                  <li><a href="/chamber-furnaces"><i class="fa fa-arrow-right"></i></a></li>
                   
                </ul> -->
                </div> 
                
              
            </div> 
          </div>
          
          <div class="col-sm-6 col-md-4 col-lg-4">
            <div class="member">
              <div class="member-img">
                 <a href="tube-furnaces"><img src="assets/images/Tube-Furnaces.webp" alt="Tube Furnaces" /></a>
              </div>
              <div class="member-info">
                <div>
                  <h5 class="member-name text-center"><a href="tube-furnaces">Tube Furnaces</a></h5>
                   <!-- <p class="member-desc">Your focus is on providing patients the best possible care and we’re here to help. </p> -->
                </div>
               <!--  <ul class="social-icons list-unstyled mb-0">
                  <li><a href="/tube-furnaces"><i class="fa fa-arrow-right"></i></a></li>
                   
                </ul> -->
              </div> 
            </div> 
          </div>
          
          
          <div class="col-sm-6 col-md-4 col-lg-4">
            <div class="member">
              <div class="member-img">
                 <a href="industrial-heating-ovens"><img src="assets/images/Ovens.webp" alt="Ovens" /></a>
              </div>
              <div class="member-info">
                <div>
                  <h5 class="member-name text-center"><a href="industrial-heating-ovens">Ovens</a></h5>
                   <!-- <p class="member-desc">Your focus is on providing patients the best possible care and we’re here to help. </p> -->
                </div>
                <!--  <ul class="social-icons list-unstyled mb-0">
                  <li><a href="https://elitefurnaces.com/industrial-heating-ovens"><i class="fa fa-arrow-right"></i></a></li>
                   
                </ul> -->
              </div> 
            </div> 
          </div> 
          
          
       
          
         <div class="col-sm-6 col-md-3 col-lg-3">
            <div class="member">
              <div class="member-img">
                 <a href="tailored-custom-furnace-solutions"><img src="assets/images/Custom-Designed.webp" alt="Custom Designed Furnaces" /></a>
              </div>
              <div class="member-info">
                <div><br />
                  <h5 class="member-name text-center"><a href="tailored-custom-furnace-solutions">Custom Designed Furnaces</a><br /></h5>
                   <!-- <p class="member-desc">Your focus is on providing patients the best possible care and we’re here to help. </p> -->
                </div>
                 <!-- <ul class="social-icons list-unstyled mb-0">
                  <li><a href="https://elitefurnaces.com/tailored-custom-furnace-solutions"><i class="fa fa-arrow-right"></i></a></li>
                   
                </ul> -->
              </div> 
            </div> 
          </div>
          
           <div class="col-sm-6 col-md-3 col-lg-3">
            <div class="member">
              <div class="member-img">
                <a href="advanced-thermal-analyzers"><img src="assets/images/Thermal-Analysers.webp" alt="Thermal Analysers" /></a>
              </div> 
              <div class="member-info">
                <div><br />
                  <h5 class="member-name text-center"><a href="advanced-thermal-analyzers">Thermal Analysers</a><br /></h5><br /><br />
                  <!-- <p class="member-desc">Your focus is on providing patients the best possible care and we’re here to help. </p> -->
                </div>
              <!--   <ul class="social-icons list-unstyled mb-0">
                  <li><a href="https://elitefurnaces.com/advanced-thermal-analyzers"><i class="fa fa-arrow-right"></i></a></li>
                   
                </ul> -->
              </div> 
            </div> 
          </div>
          
          <div class="col-sm-6 col-md-3 col-lg-3">
            <div class="member">
              <div class="member-img">
               <a href="advanced-coal-coke-testing-equipment"> <img src="assets/images/advanced-coal-coke-testing-equipments.webp" alt="Coal, Coke & Mineral Testing Equipments" />  </a>
              </div>
              <div class="member-info">
                <div><br />
                  <h5 class="member-name text-center"><a href="advanced-coal-coke-testing-equipment" >Coal, Coke & Mineral Testing Equipments</a></h5>
               
                </div>
              <!--   <ul class="social-icons list-unstyled mb-0">
                  <li><a href="https://elitefurnaces.com/advanced-coal-coke-testing-equipment"><i class="fa fa-arrow-right"></i></a></li>
                   
                </ul> -->
              </div> 
            </div> 
          </div>
          
          <div class="col-sm-6 col-md-3 col-lg-3">
            <div class="member">
              <div class="member-img">
               <a href="https://elitefurnaces.com/ceramics-and-accessories"> <img src="assets/images/Ceramics-Accessories.webp" alt="Ceramics & Accessories" />  </a>
              </div>
              <div class="member-info">
                <div><br />
                  <h5 class="member-name text-center"><a href="https://elitefurnaces.com/ceramics-and-accessories">Ceramics & Accessories</a><br /><br /></h5>
                  
                </div>
                <!-- <ul class="social-icons list-unstyled mb-0">
                  <li><a href="https://elitefurnaces.com/ceramics-and-accessories"><i class="fa fa-arrow-right"></i></a></li>
                   
                </ul> -->
              </div> 
            </div> 
          </div>
          
         
           
      
          </div>
         <!-- /.row -->
      </div><!-- /.container -->
    </section>
 
  
    <!-- ========================
      FancyBox Layout 4
    =========================== -->
    <section class="fancybox-layout4 bg-overlay bg-overlay-primary-gradient pt-120" >
     <!-- <div class=" bg-img"><img src="assets/images/backgrounds/1.jpg" alt="backgrounds"> -->
      </div>
      <div class="container">
      
        <div class="row heading-layout2 heading-light mb-60">
         
          <div class="col-sm-12 col-md-12 col-lg-5">
            <h3 class="heading-title">Innovative solutions for your Applications</h3>
          </div>
          <div class="col-sm-12 col-md-12 col-lg-6 offset-lg-1">
            
            <h2 class="heading-subtitle" style="color:#fff;">Elite Thermal has Set The Standard For High Quality Products Since 1998</h2>
          
            <p class="heading-desc font-weight-bold mb-20">40 years of furnace design experience enabling it to develop innovative designs tailored to meet the ever increasing demands of cutting-edge advanced materials research and development.</p>
            
             
          </div>
        </div>
        
        <div class="row">
         
            <!--<div class="carousel-wrapper">
              <div class="slick-carousel"
                data-slick='{"slidesToShow": 5, "slidesToScroll": 1, "autoplay": true, "arrows": false, "dots": true, "responsive": [ {"breakpoint": 1100, "settings": {"slidesToShow": 3}},{"breakpoint": 992, "settings": {"slidesToShow": 2}}, {"breakpoint": 767, "settings": {"slidesToShow": 1}}, {"breakpoint": 480, "settings": {"slidesToShow": 1}}]}'>-->
                <!-- fancybox item #1 -->
                 <div class="col-lg-4 col-md-4 mt-20 text-center">
                <div class="fancybox-item">
                  <div class="fancybox-img">
                    <img src="assets/images/applications/research.webp" alt="research" />
                  </div>
                    <div class="fancybox-icon">
                    <img src="assets/images/applications/research.webp" alt="research" />  
                  </div> 
                  <div class="fancybox-body">
                    <h4 class="fancybox-title">Research
                    </h4>
                    
                  </div> 
                </div> 
                </div>
                
                
                 <div class="col-lg-4 col-md-4 mt-20 text-center">
                <div class="fancybox-item">
                  <div class="fancybox-img">
                    <img src="assets/images/applications/superconductivity.webp" alt="Materials Testing" />
                  </div>
                    <div class="fancybox-icon">
                    <img src="assets/images/applications/superconductivity.webp" alt="Materials Testing" />  
                  </div> 
                  <div class="fancybox-body">
                    <h4 class="fancybox-title">Materials Testing
                    </h4>
                    
                  </div> 
                </div> 
                </div>
                
                
                
                 <div class="col-lg-4 col-md-4 mt-20 text-center">
                <div class="fancybox-item">
                  <div class="fancybox-img">
                    <img src="assets/images/applications/educationalinstitutes.webp" alt="Educational Institutes" />
                  </div>
                    <div class="fancybox-icon">
                    <img src="assets/images/applications/educationalinstitutes.webp" alt="Educational Institutes" />  
                  </div> 
                  <div class="fancybox-body">
                    <h4 class="fancybox-title">Educational Institutes
                    </h4>
                    
                  </div> 
                </div> 
                </div>
                
                
                
                
                
                
                
                  <div class="col-lg-4 col-md-4 mt-20 text-center">
                <div class="fancybox-item">
                  <div class="fancybox-img">
                     <img src="assets/images/applications/aerospaces.webp" alt="Aerospace" />
                  </div>
                   <div class="fancybox-icon">
                    <img src="assets/images/applications/aerospaces.webp" alt="Aerospace" />  
                  </div> 
                  <div class="fancybox-body">
                    <h4 class="fancybox-title">Aerospace</h4>
                   <!-- <p class="fancybox-desc">Through our investment in new high volume chemistry tech, we have brought next. Through our investment in new high volume chemistry tech, we have brought next.
                    </p>
                   <a href="blog-single-post.html" class="btn btn-link btn-secondary">
                      <i class="icon-arrow-right icon-filled"></i>
                      <span>Read More</span>
                    </a>-->
                  </div>
                </div> 
                </div>
                
                <!-- fancybox item #2 -->
                 <div class="col-lg-4 col-md-4 mt-20 text-center">
                <div class="fancybox-item">
                  <div class="fancybox-img">
                    <img src="assets/images/applications/automotive.webp" alt="Automotives" />
                  </div>
                    <div class="fancybox-icon">
                    <img src="assets/images/applications/automotive.webp" alt="Automotives" />  
                  </div> 
                  <div class="fancybox-body">
                    <h4 class="fancybox-title">Automotives
                    </h4>
                    
                  </div> 
                </div> 
                </div>
                <!-- fancybox item #3 -->
                 <div class="col-lg-4 col-md-4 mt-20 text-center">
                <div class="fancybox-item">
                  <div class="fancybox-img">
                    <img src="assets/images/applications/ceramics.webp" alt="Glass & Ceramics" />
                  </div>
                   <div class="fancybox-icon">
                    <img src="assets/images/applications/ceramics.webp" alt="Glass & Ceramics" />  
                  </div> 
                  <div class="fancybox-body">
                    <h4 class="fancybox-title">Glass & Ceramics</h4>
                    
                    
                  </div>
                </div> 
                </div>
                <!-- fancybox item #4 -->
                 <div class="col-lg-4 col-md-4 mt-20 text-center">
                <div class="fancybox-item">
                  <div class="fancybox-img">
                  <img src="assets/images/applications/powerplant2.webp" alt="Coal & Power Plants" />  
                  </div>
                  <div class="fancybox-icon">
                  <img src="assets/images/applications/powerplant2.webp" alt="Coal & Power Plants" />  
                  </div> 
                  <div class="fancybox-body">
                    <h4 class="fancybox-title">Coal & Power Plants</h4>
                     
                    
                  </div> 
                </div>
                </div>
                <!-- fancybox item #5 -->
                 <div class="col-lg-4 col-md-4 mt-20 text-center">
                <div class="fancybox-item">
                  <div class="fancybox-img">
                   <img src="assets/images/applications/electronics1.webp" alt="Electronics" />  
                  </div>
                  <div class="fancybox-icon">
                 <img src="assets/images/applications/electronics1.webp" alt="Electronics" />  
                  </div>
                  <div class="fancybox-body">
                    <h4 class="fancybox-title">Electronics</h4>
                   
                  </div> 
                </div> 
                </div>
                <!-- fancybox item #6 -->
                <div class="col-lg-4 col-md-4 mt-20 text-center">
                <div class="fancybox-item">
                  <div class="fancybox-img">
                    <img src="assets/images/applications/steel-and-glass.webp" alt="Steel" />
                  </div>
                  <div class="fancybox-icon">
                   <img src="assets/images/applications/steel-and-glass.webp" alt="Steel" />
                  </div>
                  <div class="fancybox-body">
                    <h4 class="fancybox-title">Metal & Steel Industries</h4>
                    
                    
                  </div> 
                </div> 
              <!--</div> 
            </div> -->
          </div> 
          
        </div><!-- /.row -->
          
      </div><!-- /.container -->
    </section><!-- /.FancyBox Layout 4 -->
    
     
 <div >
      <!-- ======================
       Call to Action
      ========================= -->
     <section class="cta-layout1   bg-overlay bg-overlay-primary-gradient pb-140 pt-60" style="z-index:-99;">
        <div class="container">
        
          <div class="row">
            
          </div><!-- /.row -->
           
        </div><!-- /.container -->
      </section>
      <!-- ======================
       Banner Layout 7
      ========================= -->
       <!-- /.Banner Layout 7 -->
    </div>
 
 
  <style>
    .post-item .post-body {
    position: relative;
    z-index: 3;
    padding: 37px 35px;
    margin-bottom: 5px!important;
    transition: all 0.3sease-in-out 0s;
}
    .post-item .post-meta-cat a {
    position: relative;
    color: #e20118;
    padding-right: 7px;
    font-weight: 600;
    font-size: 11px!important;
}
</style>
 <section class="blog-layout1 pt-50 pb-10">
      <div class="container">
       
        <div class="row">
          <div class="col-sm-12 col-md-12 col-lg-6 offset-lg-3">
            <div class="heading-layout2 text-center mb-50">
             <!-- <h2 class="heading-subtitle">Latest Events</h2> -->
              <h3 class="heading-title">Events</h3>
            </div>
          </div><!-- /.col-lg-6 -->
        </div><!-- /.row -->
<div class="row" style="margin-bottom:30px;">
     <!-- offset-lg-1 -->
         
       
          
          <!-- Post Item #1 -->
     <!--  <div class="col-sm-12 col-md-6 col-lg-4">
            <div class="post-item">
              <div class="post-img">
                <span class="post-meta-date">
                  <span class="day">22<sup>nd</sup></span>
                  <span class="month">October 2026</span>
                </span>
                
                  <img src="assets/images/science-and-technology-solution-exhibition-uk-2026.webp" alt="Science & Technology Solutions" loading="lazy" />
                 
              </div> 
              <div class="post-body">
                <div class="post-meta d-flex align-items-center">
                  <div class="post-meta-cat">
                    <a href="/news-and-events">Science & Technology Solutions</a>
                     
                  </div> 
                  
                </div>
                <p>Elite Thermal Systems is pleased to be exhibiting at the Science & Technology Solutions Exhibition 2026 at STFC Daresbury Laboratory.</p>
                
                <a href="/events" class="btn btn-link btn-primary">
                  <span>Read More</span>
                </a>
                
              </div> 
            </div> 
          </div>  offset-lg-4 -->
        
        
        <!-- Post 3 -->
          <div class="col-sm-12 col-md-6 col-lg-4">
            <div class="post-item">
              <div class="post-img">
                <span class="post-meta-date">
                  <span class="day">1<sup>st</sup></span>
                  <span class="month">December 2026</span>
                </span>
                
                  <img src="assets/images/gsrix-2026.webp" alt="GSRIX Supply Chain Forum 2026" loading="lazy" />
                 
              </div> 
              <div class="post-body">
                <div class="post-meta d-flex align-items-center">
                  <div class="post-meta-cat">
                    <a href="https://elitefurnaces.com/news-and-events">Global Science & Research Infrastructure Exchange 2026</a>
                     
                  </div> 
                  
                </div>
                <p>Elite Thermal Systems is proud to participate in the GSRIX 2026 at the Concorde Conference Centre, Altrincham, UK.</p> 
                
                <a href="events" class="btn btn-link btn-primary">
                  <span>Read More</span>
                </a>
                 
              </div> 
            </div> 
          </div> 
      
<div class="col-sm-12 col-md-6 col-lg-4">
    <div class="post-item">
        <div class="post-img">
            <span class="post-meta-date">
                <span class="day">13<sup>th</sup></span>
                <span class="month">April 2027</span>
            </span>

            <img src="assets/images/iate-2027.webp"
                 alt="IATE 2027"
                 loading="lazy" />
        </div>

        <div class="post-body">
            <div class="post-meta d-flex align-items-center">
                <div class="post-meta-cat">
                    <a href="https://elitefurnaces.com/news-and-events">IATE 2027</a>
                </div>
            </div>

            <p>Elite Thermal Systems will be exhibiting at IATE 2027, connecting with professionals across the instrumentation, analysis, testing ..</p>  

            <a href="events" class="btn btn-link btn-primary">
                <span>Read More</span>
            </a>
        </div>
    </div>
</div>    
          
<div class="col-sm-12 col-md-6 col-lg-4">
    <div class="post-item">
        <div class="post-img">
            <span class="post-meta-date">
                <span class="day">16<sup>th</sup>-17<sup>th</span>
                <span class="month">June 2027</span>
            </span>

            <img src="assets/images/the-advanced-materials-show-27.webp"
                 alt="The Advanced Materials Show 2027" loading="lazy" />
        </div>

        <div class="post-body">
            <div class="post-meta d-flex align-items-center">
                <div class="post-meta-cat">
                    <a href="https://elitefurnaces.com/news-and-events">The Advanced Materials Show 2027</a>
                </div>
            </div>

            <p>Elite Thermal Systems is pleased to return to The Advanced Materials Show 2027, connecting with industry professionals ..</p>

            

            <a href="events" class="btn btn-link btn-primary">
                <span>Read More</span>
            </a>
        </div>
    </div>
</div>

        
      
  </div>         
           
</div>



 <div class="row mb-30">
          <div class="col-12 text-center">
            <a href="events" class="btn btn-link btn-primary">
              <span style="font-size: 18px;">View All Events </span>
              <i class="icon-arrow-right"></i>
            </a>
          </div> 
        </div> 

</div>
</section> 
 
 
 <section class="services-layout2 services-carousel pb-30">
      <div class="container">
        <div class="row">
          <div class="col-12">
            <div class="heading-layout2 mb-50">
              <h3 class="heading-title text-center">What Our Clients Say?</h3>
            </div>
          </div><!-- /.col-lg-12 -->
        </div><!-- /.row -->
        <div class="row">
          <div class="col-12">
            <div class="carousel-wrapper">
              <div class="slick-carousel"
                data-slick='{"slidesToShow": 3, "slidesToScroll": 1, "autoplay": true, "arrows": true, "dots": false, "responsive": [ {"breakpoint": 1100, "settings": {"slidesToShow": 2}},{"breakpoint": 992, "settings": {"slidesToShow": 1}}, {"breakpoint": 767, "settings": {"slidesToShow": 1}}, {"breakpoint": 480, "settings": {"slidesToShow": 1}}]}'>
                <!-- service item #1 -->
                 <div class="service-item">
                    
                  <div class="service-body">
                    <div class="service-category">
                      <a href="">Dr. Simon Gray, PhD Meng</a>
                     </div>
                    <h4 class="service-title">Cranfield University, UK</h4>
                    
                     <p class="service-desc">Elite Thermal Systems have been our go-to supplier for bespoke furnace equipment for over 15 years. Their staff are professional, knowledgeable and reliable and have built a range of equipment for us ranging from tube furnaces to multi-furnace cyclic hot-corrosion rigs that are used to generate critical lifing data for the aerospace industry.
                    </p> 
                      <br /> <br /> <br />  
                  </div> 
                </div> 
                
                <div class="service-item">
                    
                  <div class="service-body">
                    <div class="service-category">
                      <a href="">Stephen Kyle-Henney, Managing Director</a>
                     </div>
                    <h4 class="service-title">TISICS, Aerospace company in Farnborough, England</h4>
                    <p class="service-desc">Elite Furnaces have provided an excellent bespoke service, with approachable, knowledgeable and responsive staff from initial sales enquiry stage through to design, manufacture, commissioning and after-sales care. You have listened and understood our unique and specific requirements and turned them into quality, reliable and competitively priced furnaces. "We would highly recommended Elite to other customers and have passed details to our technology partners and customers"
                    </p>
                     
                  </div> 
                </div> 
                
               
                
                
                <div class="service-item">
                  
                  <div class="service-body">
                    <div class="service-category">
                      <a href="">Prof. Paul A. Bingham</a> 
                    </div>
                    <h4 class="service-title">
                     Professor of Glasses and Ceramics College of Business, Technology and Engineering Sheffield Hallam University City
                    </h4>
                    <p class="service-desc">My extended research group has benefited over the past 15 years from the excellent products and services provided by Elite Thermal Systems. Elite has long been our go-to furnace supplier on the basis of outstanding quality, service and communication, combined with strong cost-effectiveness. We look forward to continuing our strong relationship with Elite into the future.
                    </p>  
                      <br />  
                  </div> 
                </div> 
                
               
                
                <div class="service-item">
                  
                  <div class="service-body">
                    <div class="service-category">
                      <a href="#">Dr. Jonathan Pearce</a> 
                    </div>
                    <h4 class="service-title">
                     Head of Contact Thermometry, Temperature & Humidity Group National Physical Laboratory
                    </h4>
                    <p class="service-desc">Elite have supplied several customized high temperature furnaces over the past 5 years for top-level metrology applications. We have been very impressed with their build quality and the professionalism of the staff​.
                    </p>
                      <br /> <br /> <br /> 
                  </div> 
                </div> 
               
                
                  
                
              </div><!-- /.carousel -->
            </div><!-- /.carousel-wrapper -->
          </div><!-- /.col-12 -->
        </div><!-- /.row -->
      </div><!-- /.container -->
    </section>
    
    
<!-- TECHNICAL SUPPORT SECTION -->
<section class="service-care-section py-0" style="display:none;">
    <div class="container">
        <div class="row">
            <div class="col-xl-12">

                <div class="service-care-wrapper clearfix">

                    <div class="service-care-content">
                        <span class="service-care-label">
                            NATIONWIDE SERVICE CARE
                        </span>

                        <h3>
                            Need Prompt Technical Support or<br>
                            Instrument Service?
                        </h3>

                        <p>
                            Our central technical coordination desk in Hyderabad manages
                            preventive maintenance, hydrotesting dispatch, breakdown
                            tickets, and genuine spares across all Indian states.
                        </p>
                    </div>

                    <div class="service-care-actions">
                        <a href="https://elitefurnaces.com/contact-us" class="service-care-book">
                            <i class="fa fa-file"></i>
                            Book Service / Lodge Complaint
                        </a>

                        <a href="tel:+441858469834" class="service-care-call">
                            <i class="fa fa-phone"></i>
                            Call Service Desk: +44 (0)1858 469834
                        </a>
                    </div>

                </div>

            </div>
        </div>
    </div>
</section>
    
  
 
 
 







 

 <!-- ========================
      Footer
    ========================== -->
    
<?php require __DIR__ . '/includes/footer.php'; ?>
