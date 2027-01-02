<?php
require_once __DIR__ . '/includes/config.php';
// The contact form sends people here after Submit. Always kept out of search results.
$page = [
    'title'       => 'Thank You | Elite Furnaces',
    'description' => '',
    'head'        => (NOINDEX ? '' : '<meta name="robots" content="noindex">' . "\n") . '<link rel="stylesheet" href="assets/css/home.css"><link rel="stylesheet" href="assets/css/about-contact.css">' . "\n",
];
$img = 'assets/images/';
require __DIR__ . '/includes/header.php';
?>
<main class="hm">

  <section class="hm-hero hm-hero--video hm-hero--page hm-hero--short">
    <img class="hm-video" src="<?= $img ?>home/custom-furnaces-centre.webp" width="1920" height="1080" alt="">
    <?php hero_crumbs('Thank You'); ?>
    <div class="hm-wrap"><div class="hm-hero__text"><h1>Thank You</h1></div></div>
  </section>

  <section class="ct-main">
    <div class="hm-wrap">
      <div class="ct-thanks">
        <i class="fas fa-check" aria-hidden="true"></i>
        <h2>Thank You for Contacting Us</h2>
        <p>Your enquiry has been successfully submitted. Our team will review your request and get back to you shortly. We appreciate your interest in Elite Thermal.</p>
      </div>
    </div>
  </section>

</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
