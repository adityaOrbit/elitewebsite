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
<link rel="stylesheet" href="assets/css/home.css"><link rel="stylesheet" href="assets/css/about-contact.css">
<?php
$page['head'] = ob_get_clean();
$img = 'assets/images/';
$points = [
    ['industry', '40 Years Of Engineering Excellence', 'While founded in 1998, our core design team brings over four decades of collective experience in furnace architecture and heat treatment technology.'],
    ['fire', 'Bespoke Heating Systems', 'We understand that "standard" isn\'t always enough. We excel in tailoring custom thermal systems to meet unique research parameters or specific production line requirements.'],
    ['globe', 'Global Reach', 'Empowering Research &amp; Industry "From university laboratories to global manufacturing floors, our thermal systems bridge the gap between pioneering R&amp;D and industrial-scale production with expert local support."'],
    ['headset', 'Exceptional Client Service', 'From initial consultation and thermal modeling to post-installation maintenance, our support team ensures your uptime is maximized.'],
];
$cards = [
    ['book-open', 'Our Story', 'Since its foundation in 1998 Elite has developed an extensive portfolio of Furnaces, Ovens and Thermal Analysers which are used widely throughout the world in diverse thermal applications.'],
    ['users', 'Careers', 'Our Leadership team is here to guide your Innovation and Success every step of the way. Explore opportunities on our <a href="careers">Careers page</a> now!'],
    ['lightbulb', 'Innovation', 'We are dedicated to develop innovative designs tailored to meet your needs with uncompromising quality.'],
];
require __DIR__ . '/includes/header.php';
?>
<main class="hm">

  <section class="hm-hero hm-hero--video hm-hero--page hm-hero--glow">
    <picture><source media="(max-width:767px)" srcset="<?= $img ?>about/glow-small.webp"><img class="hm-video" src="<?= $img ?>about/glow.webp" width="2000" height="1338" alt=""></picture>
    <?php hero_crumbs('About'); ?>
    <div class="hm-wrap">
      <div class="hm-hero__text">
        <h1>Experts in Industrial Heating</h1>
        <p>Elite Thermal has Set The Standard For High Quality Products Since 1998 for Standard and Custom-designed Electric Furnaces, Ovens &amp; Thermal Analysers.</p>
      </div>
    </div>
  </section>

  <div class="hm-wrap hm-facts hm-facts--full">
    <ul>
<?php foreach ($points as [$icon, $name, $text]): ?>
      <li><i class="fas fa-<?= $icon ?>" aria-hidden="true"></i><div><h3><?= $name ?></h3><p><?= $text ?></p></div></li>
<?php endforeach; ?>
    </ul>
  </div>

  <section class="hm-sec ab-intro">
    <div class="hm-wrap">
      <div class="hm-head">
        <h2>High-Performance Thermal Solutions for Industry and Research</h2>
      </div>
      <img class="ab-intro__pic" src="<?= $img ?>home/building-wide.webp" width="2000" height="676" alt="Elite Thermal Factory" loading="lazy">
      <div class="ab-intro__text">
        <p>At Elite Thermal, we specialize in the design, manufacture, and global supply of high-performance Standard and Custom-Designed Electric Furnaces, Ovens, and Thermal Analysers. Since our inception in 1998, we have established ourselves as a cornerstone of the thermal processing industry, delivering reliable solutions for the world’s most demanding laboratory and industrial applications.</p>
        <p>Our philosophy is simple: uncompromising quality at competitive prices. We don't just supply equipment; we provide end-to-end thermal solutions backed by a dedicated team of experts committed to your operational success.</p>
      </div>
    </div>
  </section>

  <section class="hm-sec hm-sec--grey">
    <div class="hm-wrap">
      <div class="hm-head"><h2>Get to Know Elite Thermal</h2></div>
      <ul class="hm-why">
<?php foreach ($cards as [$icon, $name, $text]): ?>
        <li><i class="fas fa-<?= $icon ?>" aria-hidden="true"></i><div><h3><?= $name ?></h3><p><?= $text ?></p></div></li>
<?php endforeach; ?>
      </ul>
    </div>
  </section>

  <section class="hm-sec hm-sec--navy ab-cert">
    <div class="hm-wrap">
      <i class="fas fa-award" aria-hidden="true"></i>
      <h2>Quality &amp; Certification</h2>
      <p>Our commitment to excellence is certified. Our ISO 9001- 2015 certification, the pinnacle of quality assurance standards, means you can trust in the reliability and consistency of every product we manufacture. We are committed to delivering excellence in every thermal solution.</p>
      <a class="hm-btn hm-btn--white" href="https://elitefurnaces.com/certificate/Elite-Certificate.pdf" target="_blank" rel="noopener">View Our Certificate</a>
    </div>
  </section>

  <section class="hm-sec">
    <div class="hm-wrap ab-trade">
      <div class="hm-head">
        <h2>By trading with Elite you can be assured that YOU, our customer, will be our main focus of attention.</h2>
        <p>Elite recognises the importance of customer trading relationships, we seek to nurture and cultivate them into mutually beneficial long-term partnerships.</p>
      </div>
      <ul class="hm-why ab-two">
        <li><i class="fas fa-handshake" aria-hidden="true"></i><div><h3>High level customer service</h3><p>We provide excellent service right from the initial enquiry through to supply &amp; installation of the equipment, and beyond.</p></div></li>
        <li><i class="fas fa-drafting-compass" aria-hidden="true"></i><div><h3>40 years of furnace design</h3><p>Our vast experience enables us to develop innovative designs tailored to meet the ever-increasing demands of cutting-edge advanced materials research and development.</p></div></li>
      </ul>
      <a class="hm-btn hm-btn--red" href="furnace-products">To Know More About Our Products!</a>
    </div>
  </section>

  <section class="hm-close">
    <img src="<?= $img ?>home/building.webp" alt="" loading="lazy">
    <div class="hm-wrap">
      <h2>Tell us what you need to heat or test, the temperature and the size.</h2>
      <p>Elite Thermal will recommend a standard model or a custom build.</p>
      <div class="hm-actions">
        <a class="hm-btn hm-btn--red" href="contactus">Request a Free Consultation</a>
        <a class="hm-btn hm-btn--white" href="tel:+441858469834">Call us</a>
      </div>
    </div>
  </section>

</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
