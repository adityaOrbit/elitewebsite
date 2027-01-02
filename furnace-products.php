<?php
$page = [
    'title'       => 'Laboratory &amp; Industrial Furnaces and Ovens | Elite Furnaces',
    'description' => 'See every Elite Furnaces product group: chamber and tube furnaces, ovens, thermal analysers, coal and fire assay equipment, accessories and custom builds.',
    'keywords'    => 'Elite Furnaces, High-performance furnace products, Tube Furnace, Industrial furnace solutions, Precision tube furnaces, Industrial tube furnaces, Multi-zone tube furnaces, Laboratory furnace applications, Precision and reliability furnaces',
    'image'       => 'https://elitefurnaces.com/assets/images/hero/tube-furnaces.webp',
];

require_once __DIR__ . '/includes/templates/parts.php';
$img = 'assets/images/';
// [page, photo, name, text]
$groups = [
    ['chamber-heating-solutions', 'cutouts/Chamber-Furnaces.webp', 'Chamber Furnaces',
     'Laboratory and industrial chamber furnaces up to 1800&deg;C, with front, top or bottom loading.'],
    ['tube-furnaces', 'cutouts/tube-furnaces.webp', 'Tube Furnaces',
     'Horizontal tube furnaces up to 1850&deg;C and vertical up to 1800&deg;C: single zone, multi zone, split and vacuum.'],
    ['industrial-heating-ovens', 'cutouts/Ovens.webp', 'Ovens',
     'Laboratory and industrial ovens up to 600&deg;C for drying, curing and heat treatment.'],
    ['tailored-custom-furnace-solutions', 'cutouts/Custom-Designed.webp', 'Custom Designed Furnaces',
     'Furnaces and ovens built around your process, load and space.'],
    ['advanced-thermal-analyzers', 'cutouts/Thermal-Analysers.webp', 'Thermal Analysers',
     'Thermogravimetric analysers up to 1100&deg;C and ash fusion determinators up to 1700&deg;C.'],
    ['advanced-coal-coke-testing-equipment', 'cutouts/advanced-coal-coke-testing-equipments.webp', 'Coal, Coke and Mineral Testing Equipment',
     'Ovens and furnaces for moisture, volatile matter, swelling index, Gray-King and ashing tests.'],
    ['high-quality-ceramics-accessories', 'cutouts/Ceramics-Accessories.webp', 'Ceramics and Accessories',
     'Work tubes, crucibles, end seals and spare parts for chamber and tube furnaces.'],
    ['fire-assay-furnaces', 'cutouts/cupellation-furnace.webp', 'Fire Assay Furnaces',
     'Fusion furnace up to 1400&deg;C and cupellation furnace up to 1200&deg;C for precious metal testing.'],
    ['consumables-and-reference-materials', 'home/consumables.webp', 'Consumables and Reference Materials',
     'Certified reference materials and supplies for elemental analysis.'],
];
$items = [];
foreach ($groups as $i => [$href, , $name]) {
    $items[] = ['@type' => 'ListItem', 'position' => $i + 1, 'name' => et_plain($name), 'url' => et_address($href)];
}
$page['head'] = et_json([
    '@type' => 'CollectionPage',
    'name' => et_plain($page['title']),
    'description' => et_plain($page['description']),
    'url' => et_address(page_slug()),
    'image' => $page['image'],
    'publisher' => ['@type' => 'Organization', 'name' => 'Elite Thermal Systems Ltd', 'url' => et_address('./'), 'telephone' => '+44 (0)1858 469834', 'email' => 'contact@elitefurnaces.com'],
    'mainEntity' => ['@type' => 'ItemList', 'numberOfItems' => count($items), 'itemListElement' => $items],
]) . et_trail_json(['./' => 'Home'], 'Products')
    . '<link rel="stylesheet" href="assets/css/home.css"><link rel="stylesheet" href="assets/css/about-contact.css"><link rel="stylesheet" href="assets/css/inner-pages.css">' . "\n";
$page['quote_url'] = et_quote_url('Products'); // used by the phone bar in footer.php
require __DIR__ . '/includes/header.php';
?>
<main class="hm">

  <section class="hm-hero hm-hero--video hm-hero--page hm-hero--short pr-hero">
    <picture><img class="hm-video" src="<?= $img ?>home/custom-furnaces-centre.webp" alt=""></picture>
    <?php hero_crumbs('Products'); ?>
    <div class="hm-wrap">
      <div class="hm-hero__text">
        <h1>Laboratory and Industrial Furnaces and Ovens</h1>
        <p>These laboratory and industrial furnaces and ovens are manufactured and supplied by <a href="./">Elite Thermal Systems (Elite Furnaces)</a>, an ISO 9001:2015 certified UK furnace manufacturer. This page lists every product group, from standard furnaces to test instruments, accessories and custom builds.</p>
      </div>
    </div>
  </section>

  <section class="hm-sec hm-sec--grey">
    <div class="hm-wrap">
      <div class="hm-head"><h2>Our Product Range</h2></div>
      <div class="hm-main">
<?php foreach ($groups as [$href, $src, $name, $text]): ?>
        <a class="hm-card" href="<?= $href ?>">
          <span class="hm-card__pic"><img src="<?= $img . $src ?>" alt="<?= $name ?>" loading="lazy"></span>
          <span class="hm-card__body">
            <h3 class="hm-card__name"><?= $name ?></h3>
            <span class="hm-card__text"><?= $text ?></span>
          </span>
        </a>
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
