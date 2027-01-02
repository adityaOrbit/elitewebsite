<?php
// Category page template. The page sets $page (as usual) and $category:
//   name, h1, intro, image, crumbs [href => label], facts [label => value] (kept in the data, not shown),
//   range_heading, cards [[href, image, title, text, specs [label => value], link text]],
//     (href '' is something built before, with a link to ask about it; image, text and specs can be empty)
//   range_intro, range_after (html above and below the cards), show (cards before "Show more"),
//   groups [[heading, cards]] (more ranges under the first one),
//   sections [[heading, html]], send [what to include in an enquiry],
//   faq_heading, faqs [[question, html]]
//   close_name (name in the last question, when it differs from name)
// Sections, faqs and close_name can be left out.
// Found by the page's name: the banner (assets/images/banners/<page>.webp), the drawing in the blue card ($drawing below)
// and an optional diagram beside a section (diagrams/<page>-<section number>.svg).
require_once __DIR__ . '/parts.php';
$c = $category + ['range_intro' => '', 'range_after' => '', 'show' => 0, 'groups' => [], 'sections' => [], 'faqs' => [], 'faq_heading' => 'FAQs'];
$page['head'] = ($page['head'] ?? '') . '<link rel="stylesheet" href="assets/css/home.css"><link rel="stylesheet" href="assets/css/about-contact.css"><link rel="stylesheet" href="assets/css/inner-pages.css"><link rel="stylesheet" href="assets/css/category.css">' . "\n";
// Pages can bring their own structured data in $page['head'].
if (!str_contains($page['head'], 'CollectionPage') && !str_contains($page['head'], 'WebPage')) {
    $items = [];
    foreach (array_merge($c['cards'], ...array_column($c['groups'], 1)) as $card) {
        if ($card[0] !== '') {
            $items[] = ['@type' => 'ListItem', 'position' => count($items) + 1, 'name' => et_plain($card[2]), 'url' => et_address($card[0])];
        }
    }
    $page['head'] .= et_json([
        '@type' => 'CollectionPage',
        'name' => et_plain($page['title']),
        'description' => et_plain($page['description']),
        'url' => et_address(page_slug()),
        'image' => $page['image'] ?? $c['image'],
        'publisher' => ['@type' => 'Organization', 'name' => 'Elite Thermal Systems Ltd', 'url' => et_address('./'), 'telephone' => '+44 (0)1858 469834', 'email' => 'contact@elitefurnaces.com'],
        'mainEntity' => ['@type' => 'ItemList', 'numberOfItems' => count($items), 'itemListElement' => $items],
    ]) . et_trail_json($c['crumbs'], $c['name']);
}
if ($c['faqs'] && !str_contains($page['head'], 'FAQPage')) {
    $page['head'] .= et_faq_json($c['faqs']);
}
$page['quote_url'] = et_quote_url($c['name']); // used by the phone bar in footer.php
require __DIR__ . '/../header.php';
$img = 'assets/images/';
$slug = page_slug();
$banner = $img . "banners/$slug.webp";
$drawing = $img . 'drawings/' . match ($slug) {
    'advanced-ash-fusion-testing' => 'ash-fusion',
    'advanced-coal-coke-testing-equipment', 'muffle-furnaces', 'precision-ashing-furnaces' => 'bench',
    'advanced-thermal-analyzers', 'advanced-thermo-gravimetric-analyzers' => 'tga',
    'fire-assay-furnaces' => 'fire-assay',
    'industrial-heating-ovens', 'precision-custom-ovens' => 'oven',
    'advanced-multi-zone-tube-furnaces' => 'tube-three-zone',
    'advanced-vacuum-tube-furnaces' => 'tube-vacuum',
    'high-performance-split-tube-furnaces' => 'tube-split',
    'vertical-tube-furnaces' => 'tube-vertical',
    'tube-furnaces', 'horizontal-tube-furnaces', 'precision-single-zone-tube-furnaces', 'precision-custom-tube-furnaces' => 'tube-horizontal',
    'high-quality-ceramics-accessories', 'chamber-furnaces-options-and-accessories', 'tube-furnaces-options-and-accessories', 'consumables-and-reference-materials', 'sylab-products' => 'ceramics',
    default => 'chamber',
} . '.svg';

function ca_photo(string $src): string
{
    $cutout = ET_CUT . basename($src);
    return is_file(__DIR__ . "/../../$cutout") ? $cutout : $src;
}

// Two cards in a row. A card without an address is something built before, with a link to ask about it.
function ca_cards(array $cards): void
{ ?>
      <div class="hm-wide">
<?php foreach ($cards as $card):
    [$href, $src, $name, $text] = $card;
    $specs = $card[4] ?? [];
    if ($specs && str_contains($text, '<br>')) { // "Label: value" lines: leave out the ones the specs already give
        $given = et_plain(implode(' | ', $specs));
        $text = implode('<br>', array_filter(explode('<br>', $text), static fn($line) => !str_contains($line, ': ') || !str_contains($given, et_plain(explode(': ', $line, 2)[1]))));
    }
    $tag = $href === '' ? 'div' : 'a';
    $to = $href === '' ? '' : " href=\"$href\"" . (str_contains($href, '://') ? ' target="_blank" rel="noopener"' : ''); ?>
        <<?= $tag ?> class="hm-card hm-card--wide<?= $src === '' ? ' ca-card--text' : '' ?>"<?= $to ?>>
<?php if ($src !== ''): ?>
          <span class="hm-card__pic"><img src="<?= ca_photo($src) ?>" alt="<?= et_plain($name) ?>" loading="lazy"></span>
<?php endif; ?>
          <div class="hm-card__body">
            <h3 class="hm-card__name"><?= $name ?></h3>
<?php if ($text !== ''): ?>
            <span class="hm-card__text"><?= $text ?></span>
<?php endif;
    foreach ($specs as $label => $value): ?>
            <span class="ca-spec"><?= $label ?> <strong><?= $value ?></strong></span>
<?php endforeach;
    if ($href === ''): $ask = et_plain($specs['Model'] ?? $name); $link = $card[5] ?? 'Ask about a similar build'; ?>
            <a class="hm-link ca-similar" href="<?= et_quote_url($ask) ?>" aria-label="<?= $link ?>: <?= htmlspecialchars($ask) ?>"><?= $link ?><i class="fas fa-arrow-right" aria-hidden="true"></i></a>
<?php else: ?>
            <span class="hm-link"><?= $card[5] ?? 'View models' ?><i class="fas fa-arrow-right" aria-hidden="true"></i></span>
<?php endif; ?>
          </div>
        </<?= $tag ?>>
<?php endforeach; ?>
      </div>
<?php }

// Lays out a section's own wording: lists with bold labels become a grid, lists of links a moving row of photos.
function ca_content(string $html, string $quote): string
{
    $html = preg_replace('~<a class="et-btn" href="contactus">.*?</a>~', "<a class=\"hm-btn hm-btn--red ca-ask\" href=\"$quote\">Request a Free Consultation</a>", $html);
    $html = str_replace('class="et-btn"', 'class="hm-btn hm-btn--white"', $html);
    $html = preg_replace_callback('~<ul>(.*?)</ul>~s', static fn($m) =>
        substr_count($m[1], '<li>') > 1 && substr_count($m[1], '<li>') === preg_match_all('~<li>\s*<strong>~', $m[1]) ? "<ul class=\"ca-points\">$m[1]</ul>" : $m[0], $html);
    return preg_replace_callback('~<ul>((?:\s*<li><a href="[^"]+">[^<]+</a>[^<:]*:[^<]*</li>){4,}\s*)</ul>~', static fn($m) => et_slides($m[1]), $html);
}

// The blue card with a drawing.
function ca_navy(string $heading, string $html, string $drawing, string $quote): void
{ ?>
      <section class="ca-navy">
        <div class="ca-navy__text">
          <h2><?= str_replace('Thermogravimetric', 'Thermogravi&shy;metric', $heading) ?></h2>
          <?= ca_content(preg_replace('~\s*<p><a class="et-btn" href="contactus">.*?</a></p>~', '', $html), $quote) ?>

          <a class="hm-btn hm-btn--red ca-ask" href="<?= $quote ?>">Request a Free Consultation</a>
        </div>
        <img src="<?= $drawing ?>" alt="" loading="lazy">
      </section>
<?php }
$custom = array_filter($c['sections'], static fn($s) => et_is_custom(...$s));
$not_sure = ['Not sure which ' . ($c['close_name'] ?? $c['name']) . ' you need?', '<p>Tell us what you need to heat or test, the temperature and the size. Elite Thermal will recommend a standard model or a custom build.</p>'];
$long = mb_strlen(et_plain($c['intro']));
?>
<main class="hm ca<?= $slug === 'industrial-chamber-furnaces' ? ' ca--ink' : '' // colour test, this page only ?>">

  <section class="hm-hero hm-hero--video hm-hero--page hm-hero--short in-lap ca-hero">
    <picture><img class="hm-video" src="<?= $banner ?>" alt=""></picture>
    <?php hero_crumbs($c['name'], $c['crumbs']); ?>
    <div class="hm-wrap">
      <div class="hm-hero__text"><h1><?= $c['h1'] ?></h1></div>
    </div>
  </section>

  <div class="hm-wrap">
    <div class="ca-intro">
      <div class="ca-intro__text<?= $long > 260 ? ' ca-intro__text--two' : '' ?>" id="intro-text"><?= $c['intro'] ?></div>
<?php if ($long > 220): ?>
      <button type="button" class="ca-more" aria-expanded="false" aria-controls="intro-text">Read more</button>
<?php endif; ?>
    </div>
  </div>

  <section class="hm-sec ca-range" id="range">
    <div class="hm-wrap">
<?php foreach ([[$c['range_heading'], $c['cards']], ...$c['groups']] as $i => [$heading, $cards]): ?>
      <div class="ca-group">
      <div class="hm-head ca-prose"><h2><?= $heading ?></h2><?= $i === 0 ? $c['range_intro'] : '' ?></div>
<?php $first = $c['show'] && count($cards) > $c['show'] ? array_slice($cards, 0, $c['show']) : $cards;
    $more = array_slice($cards, count($first));
    ca_cards($first);
    if ($more): ?>
      <details class="ca-showmore">
        <summary class="hm-btn hm-btn--navy">Show <?= count($more) ?> more</summary>
<?php ca_cards($more); ?>
      </details>
<?php endif;
    if ($i === 0 && $c['range_after'] !== ''): ?>
      <div class="ca-prose ca-after"><?= ca_content($c['range_after'], $page['quote_url']) ?></div>
<?php endif; ?>
      </div>
<?php endforeach; ?>
    </div>
  </section>

  <div class="hm-wrap ca-rail<?= $c['sections'] || $c['faqs'] ? '' : ' ca-rail--only' ?>">
    <div class="ca-main ca-prose">
<?php foreach ($c['sections'] as $i => [$heading, $html]):
    if (isset($custom[$i])) {
        ca_navy($heading, $html, $drawing, $page['quote_url']);
        continue;
    }
    $parts = preg_split('~(?=<h3>)~', $html);
    $lead = array_shift($parts);
    if (count($parts) < 2 || str_contains(implode('', $parts), '<table')) { // too much for cards: one under the other
        [$lead, $parts] = [$html, []];
    }
    $diagram = __DIR__ . "/diagrams/$slug-$i.svg"; ?>
      <section>
        <h2><?= $heading ?></h2>
        <?= ca_content($lead, $page['quote_url']) ?>

<?php if ($parts): ?>
        <div class="ca-cards"><?php foreach ($parts as $part): ?><div><?= ca_content($part, $page['quote_url']) ?></div><?php endforeach; ?></div>
<?php endif;
    if (is_file($diagram)): ?>
        <figure class="ca-diagram"><?php readfile($diagram); ?></figure>
<?php endif; ?>
      </section>
<?php endforeach;
if (!$custom) {
    ca_navy($not_sure[0], $not_sure[1], $drawing, $page['quote_url']);
}
if ($c['faqs']): ?>
      <section class="ca-faq" id="faqs">
        <h2><?= $c['faq_heading'] ?></h2>
<?php foreach ($c['faqs'] as $i => [$question, $answer]): ?>
        <details<?= $i === 0 ? ' open' : '' ?>><summary><h3><?= $question ?></h3></summary><div><?= $answer ?></div></details>
<?php endforeach; ?>
      </section>
<?php endif; ?>
    </div>
<?php if ($c['sections'] || $c['faqs']): ?>
    <aside class="ca-box" aria-label="Get a quote">
      <h2>Get a quote</h2>
      <p>Tell us:</p>
      <ul><?php foreach ($c['send'] as $item): ?><li><?= $item ?></li><?php endforeach; ?></ul>
      <a class="hm-btn hm-btn--red" href="<?= $page['quote_url'] ?>">Request a Free Consultation</a>
      <a class="ca-tel" href="tel:+441858469834">+44 (0)1858 469834</a>
      <a class="ca-tel" href="mailto:contact@elitefurnaces.com">contact@elitefurnaces.com</a>
    </aside>
<?php endif; ?>
  </div>

  <section class="hm-close">
    <img src="<?= $img ?>home/building.webp" alt="" loading="lazy">
    <div class="hm-wrap">
      <h2>Tell us what you need to heat or test, the temperature and the size.</h2>
      <p>Elite Thermal will recommend a standard model or a custom build.</p>
      <div class="hm-actions">
        <a class="hm-btn hm-btn--red" href="<?= $page['quote_url'] ?>">Request a Free Consultation</a>
        <a class="hm-btn hm-btn--white" href="tel:+441858469834">Call us</a>
      </div>
    </div>
  </section>

</main>
<script>
document.querySelector('.ca-more')?.addEventListener('click', function () {
  const open = this.previousElementSibling.classList.toggle('is-open');
  this.setAttribute('aria-expanded', open);
  this.textContent = open ? 'Read less' : 'Read more';
});
document.querySelectorAll('.ca-heat').forEach(function (box) {
  const row = box.querySelector('.ca-heat__tabs'), tabs = [...row.children];
  function pick(tab) {
    tabs.forEach(function (t) {
      const on = t === tab;
      t.setAttribute('aria-selected', on);
      t.tabIndex = on ? 0 : -1;
      document.getElementById(t.getAttribute('aria-controls')).hidden = !on;
    });
    row.scrollTo({ left: tab.offsetLeft - (row.clientWidth - tab.offsetWidth) / 2, behavior: 'smooth' });
  }
  tabs.forEach(function (tab, i) {
    tab.addEventListener('click', function () { pick(tab); });
    tab.addEventListener('keydown', function (e) {
      const to = { ArrowRight: i + 1, ArrowLeft: i - 1, Home: 0, End: tabs.length - 1 }[e.key];
      if (to === undefined) return;
      e.preventDefault();
      const next = tabs[(to + tabs.length) % tabs.length];
      pick(next);
      next.focus({ preventScroll: true });
    });
  });
});
</script>
<?php require __DIR__ . '/../footer.php'; ?>
