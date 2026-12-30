<?php
$page = [
    'title'               => 'Privacy Policy - Elite Furnaces',
    'description'         => 'Elite Thermal Systems Ltd Privacy Policy explains how the company collects, uses, and protects personal information from customers, clients, and employees.',
    'keywords'            => 'Elite Furnaces Privacy Policy',
    'image'               => 'https://elitefurnaces.com/assets/images/privacy-policy.webp',
    'og_description'      => 'Elite Thermal Systems Ltd privacy policy is a legal document that outlines how an organization manages the information it collects from customers, clients, or employees during its operations.',
    'twitter_description' => 'Elite Thermal Systems Ltd privacy policy is a legal document that outlines how an organization manages the information it collects from customers, clients, or employees during its operations.',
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
            "name": "Privacy Policy",
            "item": "https://elitefurnaces.com/privacy-policy"
        }
    ]
}</script>
<script type="application/ld+json">{
    "@context": "https://schema.org",
    "@type": "WebPage",
    "name": "Privacy Policy",
    "url": "https://elitefurnaces.com/privacy-policy",
    "description": "Read the privacy policy of Elite Thermal Systems Ltd and learn how we collect, store and protect your information.",
    "mainEntity": {
        "@type": "Organization",
        "name": "Elite Thermal Systems Ltd",
        "url": "https://elitefurnaces.com",
        "logo": "https://elitefurnaces.com/assets/images/logo/elitelogo.png"
    }
}</script>
<style>
    h3 {
    font-size: 22px;
    margin-bottom: 0px;
}
</style>
<?php
$page['head'] = ob_get_clean();
require __DIR__ . '/includes/header.php';
?>
 
    <!-- ========================
       page title 
    =========================== -->
    <section class="page-title-layout2 page-title-light text-center pb-0 bg-overlay bg-parallax">
      <div class="bg-img"><img src="assets/images/page-titles/10.webp" alt="background"></div>
      <div class="container">
        <div class="row">
          <div class="col-sm-12 col-md-12 col-lg-12 col-xl-6 offset-xl-3">
            <h1 class="pagetitle-heading">Privacy Policy</h1>
             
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
              <li class="breadcrumb-item active" aria-current="page">Privacy Policy</li>
            </ol>
          </nav>
        </div><!-- /.container -->
      </div><!-- /.breadcrumb-area -->
    </section>
    

 <section class="about-layout2 pt-60 pb-80">
      <div class="container">
        <div class="row">
          <div class="col-sm-12 col-md-10 col-lg-8 col-xl-8 offset-lg-2">
          <!-- <h5 class="text-center mb-60">View our latest Product Catalogue flip book here:</h5> -->
     <h3>Privacy Policy</h3>     
          <p>Elite Thermal Systems Ltd is committed to protecting the privacy of our users. This Privacy Policy outlines the types of personal information that is received and collected by Elite Thermal Systems Ltd and how it is used.</p>

<h3>Information Collection and Use</h3>
<p>Elite Thermal Systems Ltd may collect personal information when you register with our services, use our products, or visit our website. This information may include your name, email address, postal address, phone number, and other relevant details.</p>

<p>We may also collect non-personal information, such as the type of browser you use, your IP address, the pages you visit on our website, and other statistical data. <p>This information is used to improve our services and enhance your user experience.</p>

<h3>Cookies</h3>
<p>Elite Thermal Systems Ltd uses cookies to store information about your preferences, record user-specific information on which pages you access or visit, and customize web page content based on your browser type or other information that you provide.</p>

<h3>Data Security</h3>
<p>Elite Thermal Systems Ltd takes appropriate security measures to protect against unauthorized access, alteration, disclosure, or destruction of your personal information.</p>

<h3>Third-Party Disclosure</h3>
<p>Elite Thermal Systems Ltd does not sell, trade, or otherwise transfer your personal information to outside parties without your consent. This does not include trusted third parties who assist us in operating our website, conducting our business, or servicing you, as long as those parties agree to keep this information confidential.</p>

<h3>Changes to this Privacy Policy</h3>
<p>Elite Thermal Systems Ltd reserves the right to update or change this Privacy Policy at any time. Any changes will be posted on this page, and your continued use of our services after any modifications signify your acceptance of these changes.</p>

<h3>Contact Us</h3>
<p>If you have any questions or concerns about our Privacy Policy, please contact us at <a href="mailto:contact@elitefurnaces.com">contact@elitefurnaces.com</a> </p>
           
          </div>
            
         
       </div>  
      </div> 
    </section> 
 

  
 
 
 







 

 <!-- ========================
      Footer
    ========================== -->
    
<?php require __DIR__ . '/includes/footer.php'; ?>
