<?php
$page = [
    'title'               => 'Downloads - Catalogues and other files  | Elite Furnaces',
    'description'         => 'Download Products - Elite Thermal has set the standard since 1998 for high-quality standard and custom-designed electric furnaces, ovens, and thermal analyzers',
    'keywords'            => 'furnaces, elite thermal, elite UK, elite thermal systems uk, tube furnaces, tube furnace, industrial furnaces, laboratory furnaces, muffle furnaces, kilns, laboratory ovens, thermal analysers, coal and coke, elite, furnaces uk',
    'image'               => 'https://elitefurnaces.com/assets/images/downloads.webp',
    'og_description'      => 'Download Products - Elite Thermal has Set The Standard For High Quality Products Since 1998 for Standard and Custom-designed Electric Furnaces, Ovens & Thermal Analysers.',
    'twitter_description' => 'Download Products - Elite Thermal has Set The Standard For High Quality Products Since 1998 for Standard and Custom-designed Electric Furnaces, Ovens & Thermal Analysers.',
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
            "name": "Downloads",
            "item": "https://elitefurnaces.com/downloads"
        }
    ]
}</script>
<script type="application/ld+json">{
    "@context": "https://schema.org",
    "@type": "CollectionPage",
    "name": "Downloads",
    "url": "https://elitefurnaces.com/downloads",
    "description": "Download brochures, product catalogues, technical specifications and furnace documentation from Elite Thermal Systems Ltd.",
    "mainEntity": {
        "@type": "Organization",
        "name": "Elite Thermal Systems Ltd",
        "url": "https://elitefurnaces.com",
        "logo": "https://elitefurnaces.com/assets/images/logo/elitelogo.png"
    }
}</script>
<link rel="stylesheet" href="assets/css/home.css"><link rel="stylesheet" href="assets/css/about-contact.css"><link rel="stylesheet" href="assets/css/inner-pages.css">
<?php
$page['head'] = ob_get_clean();
$img = 'assets/images/';
$pdf = 'https://elitefurnaces.com/pdfbrochure/';
// PDF, cover picture, name, version, words the search box looks in
$files = [
    ['ELITE-Catalogue-Ver-01-26.pdf', 'ELITE-New-Catalogue-Ver-02-25-Catalog.jpg', 'ELITE Catalogue', 'Ver-01.26', 'ELITE New Catalogue Ver 01.26'],
    ['ELITE-Coal-Coke-Thermal-Catalog-Ver-01-26.pdf', 'coal-coke-analysis.jpg', 'ELITE Coal &amp; Coke Thermal Catalogue', 'Ver-01.26', 'ELITE Coal Coke Thermal Catalog Ver 01.26'],
    ['Elite-TGA-et250-Catalog-Ver-01-26.pdf', 'tga-et250.jpg', 'Elite TGA ET250 Catalogue', 'Ver-01.26', 'Elite TGA ET250 Catalog Ver 01.26'],
    ['thermo-gravimetric-analyser-et500-catalogue.pdf', 'tga-et500.jpg', 'Elite TGA ET500 Catalogue', 'Ver-01.26', 'Elite TGA ET500 Catalog Ver 01.26'],
    ['Elite-AFT-EATC16-Series-Catalog.pdf', 'eatc16-series.jpg', 'Elite AFT EATC16 Series Catalogue', 'Ver-01.26', 'Elite AFT EATC16 Series Catalog Ver 01.26'],
    ['Elite-AFT-EATC17-Catalog-Ver-01-26.pdf', 'eatc17.jpg', 'Elite AFT EATC17 Catalogue', 'Ver-01.26', 'Elite AFT EATC17 Catalog Ver 01.26'],
    ['Elite-Thermal-Analyser-Catalog-Ver-01-26.pdf', 'Elite-Thermal-Analyser-Catalog-Ver-01-26.jpg', 'Elite Thermal Analyser Catalogue', 'Ver-01.26', 'Elite Thermal Analyser Catalog Ver 01.26'],
];
require __DIR__ . '/includes/header.php';
?>
<main class="hm">

  <section class="hm-hero hm-hero--video hm-hero--page hm-hero--short in-find in-glow">
    <picture><img class="hm-video" src="<?= $img ?>about/glow.webp" alt=""></picture>
    <?php hero_crumbs('Downloads'); ?>
    <div class="hm-wrap">
      <div class="hm-hero__text"><h1>Downloads</h1></div>
    </div>
  </section>

  <div class="hm-wrap in-search"><label><i class="fas fa-search" aria-hidden="true"></i><input type="search" id="searchBox" placeholder="Search Downloads..." aria-label="Search Downloads"></label></div>

  <section class="hm-sec">
    <div class="hm-wrap">
      <ul class="dl-grid">
<?php foreach ($files as [$file, $cover, $name, $version, $words]): ?>
        <li data-words="<?= $words ?>"><a class="dl-card" href="<?= $pdf . $file ?>" target="_blank" rel="noopener">
          <span class="dl-pic"><img src="<?= $pdf . $cover ?>" alt="" loading="lazy"></span>
          <span class="dl-text"><strong><?= $name ?></strong><span><?= $version ?></span></span>
          <i class="fas fa-download" aria-hidden="true"></i>
        </a></li>
<?php endforeach; ?>
      </ul>
      <p class="in-none" role="status" hidden>No downloads found.</p>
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
<script>
document.getElementById('searchBox').addEventListener('input', function () {
  var v = this.value.trim().toLowerCase(), any = false;
  document.querySelectorAll('.dl-grid li').forEach(function (li) {
    li.hidden = (li.dataset.words + ' ' + li.textContent).toLowerCase().indexOf(v) < 0;
    if (!li.hidden) any = true;
  });
  document.querySelector('.dl-grid').classList.toggle('is-filtered', v !== '');
  document.querySelector('.in-none').hidden = any;
});
</script>
<?php require __DIR__ . '/includes/footer.php'; ?>
