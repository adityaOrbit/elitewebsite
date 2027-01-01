<?php
// Homepage. Styles: assets/css/home.css. Photos and videos: assets/images/home/.
$page = [
    'title'       => 'UK Furnace Manufacturer | Elite Thermal Systems (Elite Furnaces)',
    'description' => 'Elite Thermal Systems (Elite Furnaces) makes laboratory and industrial furnaces, ovens and thermal analysers in the UK. Standard and custom. ISO 9001:2015.',
    'keywords'    => '',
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
        "https://www.linkedin.com/company/elitethermalsystems"
    ],
    "areaServed": {
        "@type": "Country",
        "name": "United Kingdom"
    },
    "priceRange": "\u00a3\u00a3"
}</script>
<link rel="stylesheet" href="assets/css/home.css">
<?php
$page['head'] = ob_get_clean();
$img = 'assets/images/';
$products = [
    ['chamber-heating-solutions', 'cutouts/Chamber-Furnaces.webp', 'Chamber Furnaces'],
    ['tube-furnaces', 'cutouts/Tube-Furnaces.webp', 'Tube Furnaces'],
    ['industrial-heating-ovens', 'cutouts/Ovens.webp', 'Ovens'],
    ['tailored-custom-furnace-solutions', 'cutouts/Custom-Designed.webp', 'Custom Designed Furnaces'],
    ['advanced-thermal-analyzers', 'cutouts/Thermal-Analysers.webp', 'Thermal Analysers'],
    ['advanced-coal-coke-testing-equipment', 'cutouts/advanced-coal-coke-testing-equipments.webp', 'Coal, Coke and Mineral Testing Equipment'],
    ['high-quality-ceramics-accessories', 'cutouts/Ceramics-Accessories.webp', 'Ceramics and Accessories'],
    ['fire-assay-furnaces', 'cutouts/cupellation-furnace.webp', 'Fire Assay Furnaces'],
    ['consumables-and-reference-materials', 'home/consumables.webp', 'Consumables and Reference Materials'],
];
$points = [ // wording from the current homepage
    ['award', '40+ Years Of Excellence', 'Decades of engineering expertise in thermal solutions and furnace design.'],
    ['cogs', 'High Quality Manufacturing', 'Built to the highest standards for reliability, durability and performance.'],
    ['globe', 'Global Reach', 'Empowering research and industry worldwide with innovative and reliable thermal solutions.'],
    ['headset', 'Expert Support', 'Dedicated team providing end-to-end support from consultation to after-sales service.'],
];
$why = [
    ['award', 'Certified quality', 'Elite Thermal holds an <a href="https://elitefurnaces.com/certificate/Elite-Certificate.pdf" target="_blank" rel="noopener">ISO 9001:2015 certificate</a> from the British Assessment Bureau. It covers the design, manufacture and maintenance of standard and custom furnaces, ovens and thermal analysers.'],
    ['cogs', 'Installation and training', 'Elite Thermal can install the equipment and train your operators.'],
    ['headset', 'Service after delivery', 'Elite Thermal\'s <a href="services">furnace services</a> include maintenance contracts, repairs, refurbishment, breakdown visits and calibration checks. Certificates traceable to UK national standards are available.'],
];
$uses = [
    ['research', 'Research'], ['superconductivity', 'Materials Testing'], ['educationalinstitutes', 'Educational Institutes'],
    ['aerospaces', 'Aerospace'], ['automotive', 'Automotive'], ['ceramics', 'Glass &amp; Ceramics'],
    ['powerplant2', 'Coal &amp; Power Plants'], ['electronics1', 'Electronics'], ['steel-and-glass', 'Metal &amp; Steel Industries'],
];
$clients = [
    ['Cranfield University', 'Dr. Simon Gray, PhD MEng', 'Cranfield University, UK', 'Elite Thermal Systems have been our go-to supplier for bespoke furnace equipment for over 15 years. Their staff are professional, knowledgeable and reliable and have built a range of equipment for us ranging from tube furnaces to multi-furnace cyclic hot-corrosion rigs that are used to generate critical lifing data for the aerospace industry.'],
    ['TISICS', 'Stephen Kyle-Henney', 'Managing Director, TISICS, aerospace company in Farnborough, England', 'Elite Furnaces have provided an excellent bespoke service, with approachable, knowledgeable and responsive staff from initial sales enquiry stage through to design, manufacture, commissioning and after-sales care. You have listened and understood our unique and specific requirements and turned them into quality, reliable and competitively priced furnaces. We would highly recommend Elite to other customers and have passed details to our technology partners and customers.'],
    ['Sheffield Hallam University', 'Prof. Paul A. Bingham', 'Professor of Glasses and Ceramics, Sheffield Hallam University', 'My extended research group has benefited over the past 15 years from the excellent products and services provided by Elite Thermal Systems. Elite has long been our go-to furnace supplier on the basis of outstanding quality, service and communication, combined with strong cost-effectiveness. We look forward to continuing our strong relationship with Elite into the future.'],
    ['National Physical Laboratory', 'Dr. Jonathan Pearce', 'Head of Contact Thermometry, Temperature &amp; Humidity Group, National Physical Laboratory', 'Elite have supplied several customized high temperature furnaces over the past 5 years for top-level metrology applications. We have been very impressed with their build quality and the professionalism of the staff.'],
];
// DEMO: dummy clients for the moving strip, [icon, name]. Replace with real client logos before this page goes live.
$logos = [
    ['university', 'Client Name 1'], ['industry', 'Client Name 2'], ['flask', 'Client Name 3'], ['plane', 'Client Name 4'],
    ['atom', 'Client Name 5'], ['cogs', 'Client Name 6'], ['microscope', 'Client Name 7'], ['bolt', 'Client Name 8'],
];
// Latest articles, newest first: [photo, category, title, author, date, page]. First = large card, next three = small rows.
// DEMO: the three "Demo title" rows and every "Author Name" are placeholders. Replace them before this page goes live.
$articles = [
    ['article-1', 'Ashing Furnaces', 'Introduction to Muffle Furnaces', 'Author Name', '09 Sep 2025', 'muffle-furnaces'],
    ['article-2', 'Tube Furnaces', 'Demo title: how to choose a tube furnace for your laboratory', 'Author Name', '', ''],
    ['article-3', 'Services', 'Demo title: when to book a furnace calibration check', 'Author Name', '', ''],
    ['article-4', 'Consumables', 'Demo title: storing consumables and reference materials', 'Author Name', '', ''],
];
$events = [
    ['iate-2027.webp', '13 April 2027', 'IATE 2027', 'Silverstone Race Circuit, UK'],
    ['the-advanced-materials-show-27.webp', '16–17 June 2027', 'The Advanced Materials Show 2027', 'NEC, Birmingham, UK'],
    ['fatigue-27.webp', '13–15 July 2027', 'FATIGUE 2027', 'Jesus College, Cambridge, UK'],
];
require __DIR__ . '/includes/header.php';
?>
<main class="hm">

  <section class="hm-hero hm-hero--video">
    <video class="hm-video" poster="<?= $img ?>home/custom-furnaces-centre.webp" width="1920" height="1080" autoplay muted loop playsinline aria-hidden="true">
      <source media="(max-width:767px)" src="<?= $img ?>home/custom-furnaces-centre-small.mp4" type="video/mp4">
      <source src="<?= $img ?>home/custom-furnaces-centre.mp4" type="video/mp4">
    </video>
    <script>if (matchMedia('(prefers-reduced-motion:reduce)').matches) { var v = document.querySelector('.hm-video'); v.autoplay = false; v.pause(); }</script>
    <div class="hm-wrap">
      <div class="hm-hero__text">
        <h1>Laboratory and Industrial Furnace Manufacturer in the UK</h1>
        <p>Elite Thermal Systems, also known as Elite Furnaces, is a UK furnace manufacturer and supplier based in Market Harborough, Leicestershire. Elite Thermal designs and makes electric <a href="laboratory-heating-solutions">laboratory furnaces</a>, industrial furnaces, ovens and thermal analysers, and supplies them worldwide.</p>
        <div class="hm-actions">
          <a class="hm-btn hm-btn--red" href="contactus">Request a Free Consultation</a>
          <a class="hm-btn hm-btn--white" href="furnace-products">View All Products</a>
        </div>
      </div>
    </div>
  </section>

  <div class="hm-wrap hm-facts">
    <ul>
<?php foreach ($points as [$icon, $name, $text]): ?>
      <li><i class="fas fa-<?= $icon ?>" aria-hidden="true"></i><div><h3><?= $name ?></h3><p><?= $text ?></p></div></li>
<?php endforeach; ?>
    </ul>
  </div>

  <section class="hm-live"><?php // design and wording of the About section on the live homepage ?>

    <div class="hm-wrap">
      <div class="hm-live__text">
        <p class="hm-live__label">About Elite Thermal</p>
        <h2>High-Performance Thermal Solutions for Industry and Research</h2>
        <p>At Elite Thermal, we specialize in the design, manufacture, and global supply of high-performance electric furnaces, ovens, and thermal analysers. Since our inception in 1998, we have been a trusted partner to laboratories and industries worldwide.</p>
        <p>Our philosophy is simple: uncompromising quality at competitive prices. We don't just supply equipment; we deliver end-to-end thermal solutions backed by expert support and a commitment to your success.</p>
        <div class="hm-actions">
          <a class="hm-btn hm-btn--red" href="furnace-products">Explore Our Solutions</a>
          <a class="hm-btn hm-btn--white" href="elitefurnaces-about">Learn More About Us</a>
        </div>
      </div>
      <figure>
        <img src="<?= $img ?>home/building-wide.webp" width="2000" height="676" alt="Elite Thermal office" loading="lazy">
      </figure>
    </div>
  </section>

  <section class="hm-sec hm-sec--grey">
    <div class="hm-wrap">
      <div class="hm-head"><h2>Our Furnaces, Ovens and Thermal Analysers</h2><p>Standard ranges include chamber furnaces with maximum temperatures up to 1800°C and tube furnaces up to 1850°C. When a standard model does not fit the work, Elite Thermal builds a custom one.</p></div>
      <div class="hm-range">
<?php foreach ($products as [$href, $src, $name]): ?>
        <a class="hm-card hm-card--small" href="<?= $href ?>">
          <span class="hm-card__pic"><img src="<?= $img . $src ?>" alt="" loading="lazy"></span>
          <h3 class="hm-card__name"><?= $name ?></h3>
        </a>
<?php endforeach; ?>
      </div>
    </div>
  </section>

  <section class="hm-sec">
    <div class="hm-wrap hm-about hm-custom">
      <figure class="hm-hex">
        <div><img src="<?= $img ?>home/custom-chamber.webp" alt="Custom chamber furnace on wheels" loading="lazy"></div>
        <div><img class="hm-hex__rig" src="<?= $img ?>home/custom-rig.webp" alt="Custom-built rig with two furnaces" loading="lazy"></div>
        <div><img src="<?= $img ?>home/custom-tube.webp" alt="Custom tube furnace, open" loading="lazy"></div>
        <div><img class="hm-hex__oven" src="<?= $img ?>cutouts/custom-ovens.webp" alt="Custom oven with the door open" loading="lazy"></div>
      </figure>
      <div>
        <h2>Custom Furnaces and Ovens Built in the UK</h2>
        <p>Elite Thermal designs <a href="tailored-custom-furnace-solutions">custom furnaces</a> and <a href="precision-custom-ovens">ovens</a> around the customer's process, temperature and load. Elite Thermal has built multi-furnace cyclic hot-corrosion rigs for Cranfield University, which generate component-life data for the aerospace industry.</p>
        <a class="hm-btn hm-btn--red" href="tailored-custom-furnace-solutions">Explore Custom Solutions</a>
      </div>
    </div>
  </section>

  <section class="hm-sec hm-sec--grey">
    <div class="hm-wrap">
      <div class="hm-head"><h2>Why Choose Elite Thermal as Your Furnace Manufacturer?</h2></div>
      <ul class="hm-why">
<?php foreach ($why as [$icon, $name, $text]): ?>
        <li><i class="fas fa-<?= $icon ?>" aria-hidden="true"></i><div><h3><?= $name ?></h3><p><?= $text ?></p></div></li>
<?php endforeach; ?>
      </ul>
    </div>
  </section>

  <section class="hm-sec hm-sec--navy">
    <div class="hm-wrap hm-uses">
      <div>
        <h2>Innovative solutions for your Applications</h2>
        <p class="hm-uses__sub">Elite Thermal has Set The Standard For High Quality Products Since 1998</p>
        <p>40 years of furnace design experience enabling it to develop innovative designs tailored to meet the ever increasing demands of cutting-edge advanced materials research and development.</p>
      </div>
      <ul>
<?php foreach ($uses as [$src, $name]): ?>
        <li><img src="<?= $img ?>applications/<?= $src ?>.webp" alt="" loading="lazy"><span><?= $name ?></span></li>
<?php endforeach; ?>
      </ul>
    </div>
  </section>

  <section class="hm-sec hm-clients">
    <div class="hm-wrap">
      <div class="hm-head"><h2>Our Clients</h2></div>
      <div class="hm-clients__row">
<?php for ($copy = 0; $copy < 2; $copy++): /* second copy makes the loop seamless */ ?>
        <ul<?= $copy ? ' aria-hidden="true"' : '' ?>>
<?php foreach ($logos as [$icon, $name]): ?>
          <li><i class="fas fa-<?= $icon ?>" aria-hidden="true"></i><?= $name ?></li>
<?php endforeach; ?>
        </ul>
<?php endfor; ?>
      </div>
    </div>
  </section>

  <section class="hm-sec hm-sec--grey">
    <div class="hm-wrap">
      <div class="hm-head"><h2>What Our Clients Say</h2></div>
      <div class="hm-quotes" tabindex="0" role="region" aria-label="What Our Clients Say">
<?php foreach ($clients as [, $who, $where, $text]): ?>
        <figure>
          <blockquote><?= $text ?></blockquote>
          <figcaption><strong><?= $who ?></strong><?= $where ?></figcaption>
        </figure>
<?php endforeach; ?>
      </div>
      <div class="hm-arrows">
        <button type="button" aria-label="Previous reviews"><i class="fas fa-arrow-left" aria-hidden="true"></i></button>
        <button type="button" aria-label="Next reviews"><i class="fas fa-arrow-right" aria-hidden="true"></i></button>
      </div>
      <script>
      (function () {
        var row = document.querySelector('.hm-quotes'), b = document.querySelectorAll('.hm-arrows button');
        var calm = matchMedia('(prefers-reduced-motion:reduce)').matches;
        function move(d) { row.scrollBy({ left: d * (row.children[1].offsetLeft - row.children[0].offsetLeft), behavior: calm ? 'auto' : 'smooth' }); }
        function ends() { b[0].disabled = row.scrollLeft < 8; b[1].disabled = row.scrollLeft > row.scrollWidth - row.clientWidth - 8; }
        b[0].onclick = function () { move(-1); }; b[1].onclick = function () { move(1); };
        row.addEventListener('scroll', ends, { passive: true }); addEventListener('resize', ends); ends();
      })();
      </script>
    </div>
  </section>

  <section class="hm-sec">
    <div class="hm-wrap">
      <div class="hm-head hm-head--row"><h2>Events</h2><a class="hm-btn hm-btn--line" href="events">View All Events</a></div>
      <div class="hm-events" tabindex="0" role="region" aria-label="Events">
<?php foreach ($events as [$src, $date, $name, $venue]): ?>
        <a class="hm-card" href="events">
          <span class="hm-card__pic hm-card__pic--full"><img src="<?= $img . $src ?>" alt="" loading="lazy"></span>
          <span class="hm-card__body">
            <span class="hm-date"><?= $date ?></span>
            <span class="hm-card__name"><?= $name ?></span>
            <span class="hm-card__text"><?= $venue ?></span>
          </span>
        </a>
<?php endforeach; ?>
      </div>
    </div>
  </section>

  <section class="hm-sec hm-sec--grey">
    <div class="hm-wrap">
      <div class="hm-head"><h2>Latest Articles</h2></div>
      <div class="hm-posts">
<?php foreach (array_slice($articles, 0, 4) as $n => [$src, $cat, $name, $who, $date, $page]): $tag = $page ? 'a href="' . $page . '"' : 'div'; ?>
        <<?= $tag ?> class="hm-post">
          <span class="hm-post__pic"><img src="<?= $img ?>home/<?= $src ?>.webp" alt="" loading="lazy"><?php if (!$n): ?><span class="hm-post__tag"><?= $cat ?></span><?php endif; ?></span>
          <span class="hm-post__body">
            <?php if ($n): ?><span class="hm-post__cat"><?= $cat ?></span><?php endif; ?><span class="hm-post__name"><?= $name ?></span>
            <span class="hm-post__meta"><span><i class="far fa-user" aria-hidden="true"></i><?= $who ?></span><?php if ($date): ?><span><i class="far fa-calendar-alt" aria-hidden="true"></i><?= $date ?></span><?php endif; ?></span>
          </span>
        </<?= $page ? 'a' : 'div' ?>>
<?php endforeach; ?>
      </div>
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
