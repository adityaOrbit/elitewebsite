<?php
$page = [
    'title'       => 'About Elite Furnaces | UK Furnace Experts Since 1998',
    'description' => 'UK furnace experts since 1998. Custom industrial & laboratory furnaces, 1000–1800°C. ISO 9001 certified. 40 years engineering. Speak to our team.',
    'keywords'    => 'Elite Furnaces, Precision tube furnaces, Industrial tube furnaces, Industrial tube furnaces, Horizontal Tube furnace, High-quality industrial furnaces, Efficient industrial furnaces, Durable industrial furnaces, Customized heating solutions',
    'image'       => 'https://elitefurnaces.com/assets/images/elitefurnaces-about.webp',
];
ob_start(); ?>
<script type="application/ld+json">{
    "@context": "https://schema.org",
    "@type": "BreadcrumbList",
    "itemListElement": [
        {
            "@type": "ListItem",
            "position": 1,
            "name": "Home",
            "item": "https://elitefurnaces.com/"
        },
        {
            "@type": "ListItem",
            "position": 2,
            "name": "About",
            "item": "https://elitefurnaces.com/about"
        }
    ]
}</script>
<script type="application/ld+json">{
    "@context": "https://schema.org",
    "@type": "AboutPage",
    "name": "About",
    "url": "https://elitefurnaces.com/elitefurnaces-about",
    "description": "Learn about Elite Thermal Systems Ltd, a UK manufacturer of laboratory furnaces, tube furnaces, chamber furnaces, industrial ovens and custom thermal processing solutions.",
    "mainEntity": {
        "@type": "Organization",
        "name": "Elite Thermal Systems Ltd",
        "url": "https://elitefurnaces.com",
        "logo": "https://elitefurnaces.com/assets/images/logo/elitelogo.png"
    }
}</script>
<style>
    .heading-light .heading-title {
    color: #ffffff;
    font-size: 26px;
    text-transform: none;
}
.about-layout1 .about-Text {
    padding: 0px 0 0 50px;
}
.page-title-layout4 .breadcrumb-area {
    padding: 22px 0;
    margin-bottom: 0px;
    border-bottom: 0px solid rgba(132, 142, 159, 0.25);
}


/* MEMBERSHIP SECTION */
.membership-section {
    padding: 5px 0 60px;
    background: #f7f8fa;
}

.membership-heading {
    text-align: center;
    margin-bottom: 35px;
}

.membership-heading h2 {
    color: #183867;
    font-size: 28px;
    font-weight: 400;
    margin-bottom: 12px;
}

.membership-heading p {
    color: #666;
    font-size: 15px;
    font-weight: 400;
    line-height: 1.7;
    max-width: 750px;
    margin: 0 auto;
}

/* CERTIFICATE CARD */
.membership-card {
    background: #fff;
    border: 1px solid #e5e8ed;
    border-radius: 6px;
    padding: 15px;
    margin-bottom: 30px;
    transition: all 0.3s ease;
    height: calc(100% - 30px);
}

.membership-card:hover {
    border-color: #183867;
    box-shadow: 0 5px 18px rgba(0,0,0,0.09);
    transform: translateY(-3px);
}

.membership-image {
    width: 100%;
    height: 240px;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    background: #fff;
}

.membership-image img {
    max-width: 100%;
    max-height: 100%;
    width: 100%;
    height: 100%;
    object-fit: contain;
    display: block;
}

.membership-title {
    text-align: center;
    padding: 14px 5px 5px;
    border-top: 1px solid #eee;
    margin-top: 12px;
}

.membership-title h4 {
    font-size: 15px;
    font-weight: 400;
    color: #183867;
    margin: 0;
}

/* TABLET */
@media (max-width: 991px) {
    .membership-section {
        padding: 40px 0;
    }

    .membership-image {
        height: 210px;
    }
}

/* MOBILE */
@media (max-width: 575px) {
    .membership-heading h2 {
        font-size: 23px;
    }

    .membership-heading p {
        font-size: 14px;
        padding: 0 10px;
    }

    .membership-image {
        height: 190px;
    }

    .membership-card {
        padding: 10px;
    }
}
</style>
<?php
$page['head'] = ob_get_clean();
require __DIR__ . '/includes/header.php';
?>
 
    <!-- ========================
       page title 
    =========================== -->
      <section class="page-title-layout4 py-0" style="background-image:url(assets/images/about-us-banner.webp); background-repeat: no-repeat !important; background-size: cover;">
      <div class="breadcrumb-area">
        <div class="container">
        <div class="row">
        <div class="col-xl-12">
          <div class="inner-content pt-120 pb-120 clearfix">
            <div class="title">
              <h1 style="color:#fff;">Experts in Industrial Heating</h1>
            <p class="mobilehide">Elite Thermal has Set The Standard For High Quality Products Since 1998 for<br /> Standard and Custom-designed Electric Furnaces, Ovens & Thermal Analysers.</p> 
            </div>
             
          </div>
        </div>
      </div>
    <!--  <nav>
            <ol class="breadcrumb mb-0">
              <li class="breadcrumb-item">
                <a href=""  style="color:#fff;"><i class="icon-home"></i> <span>Home</span></a>
              </li>
              
              <li class="breadcrumb-item active" aria-current="page" style="color:#fff;">Services</li>
            </ol>
          </nav>  -->
        </div><!-- /.container -->
      </div><!-- /.breadcrumb-area -->
    </section><!-- /.page-title -->
    
       
   <section class="banner-layout8 elite-about-section pt-40" style="
    background: linear-gradient(120deg, rgb(255 255 255) 0%, rgb(243 233 233) 25% 25%, rgb(244 248 255) 55%, rgb(214 209 209) 100%) !important;
    ">
<div class="container">

<!-- Row 1 : Heading + Image -->
<div class="row text-center mb-40">
<div class="col-12">

<div class="heading-layout2">
<h1 class="heading-title elite-heading">
High-Performance Thermal Solutions for Industry and Research
</h1>
</div>

<div class="banner-image-wrapper mt-30">
<img src="assets/images/about/elite-factory.webp"
alt="Elite Thermal Factory"
class="img-fluid mx-auto d-block">
</div>

</div>
</div>


<!-- Row 2 : Description -->
<div class="row justify-content-center mb-50">
<div class="col-lg-12">

<p class="heading-desc elite-desc">
At Elite Thermal, we specialize in the design, manufacture, and global supply of high-performance Standard and Custom-Designed Electric Furnaces, Ovens, and Thermal Analysers. Since our inception in 1998, we have established ourselves as a cornerstone of the thermal processing industry, delivering reliable solutions for the world’s most demanding laboratory and industrial applications.
</p>

<p class="heading-desc elite-desc">
Our philosophy is simple: uncompromising quality at competitive prices. We don't just supply equipment; we provide end-to-end thermal solutions backed by a dedicated team of experts committed to your operational success.
</p>

</div>
</div>



<!-- Row 3 : Fancybox -->
<div class="row">

<div class="col-lg-6">

<div class="elite-fancybox">

<div class="elite-box">

<div class="elite-icon">
<i class="fas fa-industry"></i>
</div>

<div class="elite-content">
<h4 class="elite-title">40 Years Of Engineering Excellence</h4>
<p>
While founded in 1998, our core design team brings over four decades of collective experience in furnace architecture and heat treatment technology.
</p>
</div>

</div>


<div class="elite-box">

<div class="elite-icon">
<i class="fas fa-fire"></i>
</div>

<div class="elite-content">
<h4 class="elite-title">Bespoke Heating Systems</h4>
<p>
We understand that "standard" isn't always enough. We excel in tailoring custom thermal systems to meet unique research parameters or specific production line requirements.
</p>
</div>

</div>

</div>
</div>



<div class="col-lg-6">

<div class="elite-fancybox">

<div class="elite-box">

<div class="elite-icon">
<i class="fas fa-globe"></i>
</div>

<div class="elite-content">
<h4 class="elite-title">Global Reach</h4>
<p>
Empowering Research & Industry "From university laboratories to global manufacturing floors, our thermal systems bridge the gap between pioneering R&D and industrial-scale production with expert local support."
</p>
</div>

</div>


<div class="elite-box">

<div class="elite-icon">
<i class="fas fa-headset"></i>
</div>

<div class="elite-content">
<h4 class="elite-title">Exceptional Client Service</h4>
<p>
From initial consultation and thermal modeling to post-installation maintenance, our support team ensures your uptime is maximized.
</p>
</div>

</div>

</div>
</div>

</div>

</div>
</section>
   

    
      <section class="page-title-layout4 py-0 pb-20" style="background: linear-gradient(to right, #4b515a, #183867);">   <!-- background: linear-gradient(to right, #8b889b, #1f3c84); -->
      <div class="breadcrumb-area">
        <div class="container">
        <div class="row">
        <div class="col-xl-12">
          <div class="inner-content pt-60 pb-60 clearfix">
            <div class="title">
              <h3 style="color:#fff; text-align:center;">Quality & Certification</h3> <!-- class="mobilehide" -->
            <p style="color:#fff; font-size:17px; text-align:center;">Our commitment to excellence is certified. Our ISO 9001- 2015 certification, the pinnacle of quality assurance standards, means you can trust in the reliability and consistency of every product we manufacture. We are committed to delivering excellence in every thermal solution.</p> 
             <div class="mx-80" align="center"><a href="https://elitefurnaces.com/certificate/Elite-Certificate.pdf" target="_blank" class="btn btn-white btn-xl"><span>View Our Certificate</span></a></div>
            </div>
             
          </div>
        </div>
      </div>
  
        </div> 
      </div> 
    </section> 
    




    <!-- ======================
     fancybox Layout 1 
    ========================= -->
    <section class="fancybox-layout1 pb-20 mb-20">
      <div class="container">
       <!--  <div class="row">
          <div class="col-sm-12 col-md-12 col-lg-6 offset-lg-3">
            <div class="heading text-center mb-50">
              <h2 class="heading-subtitle">Commitment to Quality</h2>
              <h3 class="heading-title">We Bring Diagnostic Testing and Drug Development Together!</h3>
            </div>
          </div> 
        </div> -->
        
        <!-- /.row -->
        <div class="row">
          <!-- fancybox item #1 -->
          <div class="col-sm-6 col-d-4 col-lg-4">
            <div class="fancybox-item">
              <div class="fancybox-icon">
                <i class="icon-archives"></i>
              </div>
              <div class="fancybox-body">
                <h4 class="fancybox-title">Our Story</h4>
                <p class="fancybox-desc">Since its foundation in 1998 Elite has developed an extensive portfolio of Furnaces, Ovens and Thermal Analysers which are used widely throughout the world in diverse thermal applications.</p>
             <!--   <a href="#" class="btn btn-link btn-primary"> 
                  <i class="plus-icon">+</i>
                  <span>Read More</span>
                </a>-->
              </div><!-- /.fancybox-body -->
            </div><!-- /.fancybox-item -->
          </div><!-- /.col-lg-4 -->
          <!-- fancybox item #2 -->
          <div class="col-sm-6 col-d-4 col-lg-4">
            <div class="fancybox-item">
               <div class="fancybox-icon">
                <i class="icon-clothing"></i>
              </div>
              <div class="fancybox-body">
                <h4 class="fancybox-title">Careers</h4>
                <p class="fancybox-desc">Our Leadership team is here to guide your Innovation and Success every step of the way. Explore opportunities on our Careers page now!<br /> <br />  </p>
                
              </div><!-- /.fancybox-body -->
            </div><!-- /.fancybox-item -->
          </div><!-- /.col-lg-4 -->
          <!-- fancybox item #3 -->
          <div class="col-sm-6 col-d-4 col-lg-4">
            <div class="fancybox-item">
              <div class="fancybox-icon">
                <i class="icon-atom"></i>
              </div>
              <div class="fancybox-body">
                <h4 class="fancybox-title">Innovation</h4>
                <p class="fancybox-desc">We are dedicated to develop innovative designs tailored to meet your needs with uncompromising quality.<br /><br /><br /></p>
                 
              </div><!-- /.fancybox-body -->
            </div><!-- /.fancybox-item -->
          </div><!-- /.col-lg-4 -->
          
        </div><!-- /.row -->
         
      </div><!-- /.container -->
    </section><!-- /.fancybox-layout1 -->


<section class="banner-layout3 pb-40 mb-40 py-0">
      <div class="top-shape"></div>
      <div class="container-fluid">
        <div class="row">
          <div class="col-12 col-xl-6 banner-img d-flex align-items-center">
            <div class="bg-img">
            <img src="assets/images/about/33.webp" alt="backgrounds">
            </div>
           <!-- <div class="banner-shape"></div> -->
          </div><!-- /.col-lg-6 -->
          <div class="col-12 col-xl-6 banner-content">
            <div class="banner-text">
              <div class="heading-layout2 heading-light">
                <h4 class="heading-title">By trading with Elite you can be assured that YOU, our customer, will be our main focus of attention.</h4>
                <p class="heading-desc mb-40">Elite recognises the importance of customer trading relationships, we seek to nurture and cultivate them into mutually beneficial long-term partnerships.
                </p>
              </div>
              <div class="fancybox-layout2 fancybox-light">
                <div class="fancybox-item">
                  <div class="fancybox-icon">
                    <i class="icon-class"></i>
                  </div><!-- /.fancybox-icon -->
                  <div class="fancybox-body">
                    <h4 class="fancybox-title">High level customer service</h4>
                    <p class="fancybox-desc">We provide excellent service right from the initial enquiry through to supply & installation of the equipment, and beyond.</p>
                  </div><!-- /.fancybox-body -->
                </div><!-- /.fancybox-item -->
                <div class="fancybox-item">
                  <div class="fancybox-icon">
                    <i class="icon-atom"></i>
                  </div><!-- /.fancybox-icon -->
                  <div class="fancybox-body">
                    <h4 class="fancybox-title">40 years of furnace design</h4>
                    <p class="fancybox-desc">Our vast experience enables us to develop innovative designs tailored to meet the ever-increasing demands of cutting-edge advanced materials research and development.</p>
                  </div><!-- /.fancybox-body -->
                </div><!-- /.fancybox-item -->
              </div><!-- /.fancybox-layout2 -->
              <div class="mx-80 mt-20">
                <a href="https://elitefurnaces.com/products" class="btn btn-white btn-xl">
                  <span>To Know More About Our Products!</span> <i class="icon-arrow-right"></i>
                </a>
              </div>
            </div><!-- /.banner-text -->
          </div><!-- /.col-lg-6 -->
        </div><!-- /.row -->
      </div><!-- /.container -->
    </section>


<!-- MEMBERSHIPS & CERTIFICATIONS SECTION -->
<section class="membership-section" style="display:none;">
    <div class="container">

        <div class="membership-heading">
            <h2>Our Memberships &amp; Certifications</h2>
            <p>
                Our commitment to quality, industry standards and professional
                excellence is reflected through our memberships and certifications.
            </p>
        </div>

        <div class="row">

            <!-- Certificate 1 -->
            <div class="col-lg-4 col-md-4 col-sm-6">
                <div class="membership-card">
                    <div class="membership-image">
                        <img src="assets/images/membership/certificate-1.png"
                             alt="Elite Furnaces Membership Certificate 1"
                             loading="lazy">
                    </div>
                    <div class="membership-title">
                        <h4>Industry Membership</h4>
                    </div>
                </div>
            </div>

            <!-- Certificate 2 -->
            <div class="col-lg-4 col-md-4 col-sm-6">
                <div class="membership-card">
                    <div class="membership-image">
                        <img src="assets/images/membership/certificate-2.png"
                             alt="Elite Furnaces Membership Certificate 2"
                             loading="lazy">
                    </div>
                    <div class="membership-title">
                        <h4>Professional Membership</h4>
                    </div>
                </div>
            </div>

            <!-- Certificate 3 -->
            <div class="col-lg-4 col-md-4 col-sm-6">
                <div class="membership-card">
                    <div class="membership-image">
                        <img src="assets/images/membership/certificate-3.png"
                             alt="Elite Furnaces Membership Certificate 3"
                             loading="lazy">
                    </div>
                    <div class="membership-title">
                        <h4>Quality Certification</h4>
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
