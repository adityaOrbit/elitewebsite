<?php
// Product page template. The page sets $page (as usual) and $product:
//   code, h1, intro, image, crumbs [href => label], facts [label => value],
//   tables [[heading, columns [], models [[name, datasheet URL or '', cells...]]]],
//     (or [heading, html] for a table that compares specifications side by side)
//   note (html), sections [[heading, html, label in the page menu or '']],
//   faq_heading, faqs [[question, html]], send [], related [[href, image, code, text]]
//   marks [feature number, from 0 => [left %, top %]] (numbers those standard features on the photo)
//   photo (a second photo, shown beside the standard features instead of image)
// Tables, note, sections, faqs, related, marks and photo can be left out.
require_once __DIR__ . '/parts.php';
$p = $product + ['tables' => [], 'note' => '', 'sections' => [], 'faqs' => [], 'faq_heading' => 'FAQs', 'related' => [], 'marks' => [], 'photo' => ''];
$page['head'] = ($page['head'] ?? '') . implode('', array_map(static fn($css) => "<link rel=\"stylesheet\" href=\"assets/css/$css.css\">", ['templates', 'home', 'about-contact', 'inner-pages', 'category', 'product'])) . "\n";
if ($p['faqs'] && !str_contains($page['head'], 'FAQPage')) {
    $page['head'] .= et_faq_json($p['faqs']);
}
if (!str_contains($page['head'], '"Product"')) {
    $page['head'] .= et_json([
        '@type' => 'Product',
        'name' => et_plain($p['h1']),
        'description' => et_plain($page['description']),
        'image' => $page['image'],
        'url' => et_address(page_slug()),
        'brand' => ['@type' => 'Brand', 'name' => 'Elite Thermal Systems Ltd'],
        'manufacturer' => ['@type' => 'Organization', 'name' => 'Elite Thermal Systems Ltd', 'url' => et_address('./'), 'telephone' => '+44 (0)1858 469834', 'email' => 'contact@elitefurnaces.com'],
    ]) . et_trail_json($p['crumbs'], $p['code']);
}
$page['quote_url'] = et_quote_url($p['code']); // used by the phone bar in footer.php
$compare = $p['tables'] && count($p['tables'][0]) === 2;
$sized = $p['tables'] && $p['tables'][0][1]; // the table gives sizes, not just datasheets
$menu = $p['tables'] ? ['models' => $compare ? 'Specifications' : ($sized ? 'Sizes' : 'Datasheets')] : [];
foreach ($p['sections'] as $i => $section) {
    if ($section[2] !== '') {
        $menu["section-$i"] = $section[2];
    }
}
$menu += ($p['faqs'] ? ['faqs' => 'FAQs'] : []) + ($p['related'] ? ['related' => 'Related'] : []);
$second = $p['tables'] ? ['models', $compare ? 'See specifications' : ($sized ? 'Sizes and datasheets' : 'See datasheets')] : [array_key_first($menu), 'See the details'];
require __DIR__ . '/../header.php';
?>
<main class="et tp">
<div class="hm ca pp">
  <section class="hm-hero hm-hero--page hm-hero--short hm-hero--video in-lap ca-hero">
    <?php hero_crumbs($p['code'], array_slice($p['crumbs'], 1)); ?>
    <div class="hm-wrap">
      <div class="hm-hero__text"><h1><?= $p['h1'] ?></h1></div>
    </div>
  </section>
  <div class="container">
    <div class="ca-intro pp-card">
      <div class="pp-photo"><img src="<?= ca_photo($p['image']) ?>" alt="Elite Thermal <?= $p['code'] ?>"></div>
      <div class="pp-info">
        <div class="ca-intro__text" id="intro-text"><?= $p['intro'] ?></div>
<?php if (mb_strlen(et_plain($p['intro'])) > 110 || substr_count($p['intro'], '<p') > 1): ?>
        <button type="button" class="ca-more" aria-expanded="false" aria-controls="intro-text">Read more</button>
<?php endif; ?>
        <div class="et-actions">
          <a class="et-btn et-quote" href="<?= et_quote_url($p['code']) ?>">Request a quote</a>
<?php if ($menu): ?>
          <a class="et-btn et-btn--line" href="#<?= $second[0] ?>"><?= $second[1] ?></a>
<?php endif; ?>
        </div>
      </div>
      <dl class="pp-facts"><?php foreach ($p['facts'] as $label => $value): ?><div><dt><?= $label ?></dt><dd><?= $value ?></dd></div><?php endforeach; ?></dl>
    </div>
  </div>
</div>
<?php if ($menu): ?>
    <nav class="et-tabs" aria-label="On this page">
      <div class="container">
        <ul>
<?php foreach ($menu as $id => $label): ?>
          <li><a href="#<?= $id ?>"><?= $label ?></a></li>
<?php endforeach; ?>
        </ul>
        <a class="et-btn et-btn--small" href="<?= et_quote_url($p['code']) ?>">Request a quote</a>
      </div>
    </nav>
<?php endif; ?>
<?php if ($p['tables']): ?>
    <section id="models">
      <div class="container">
<?php foreach ($p['tables'] as $table):
    if (count($table) === 2): ?>
        <h2><?= $table[0] ?></h2>
        <?= $table[1] ?>

<?php continue; endif;
    [$heading, $columns, $models] = $table;
    $sheets = array_filter(array_column($models, 1));
    $wide = array_map(static fn($i) => max(array_map(static fn($row) => mb_strlen(et_plain($row[$i + 2])), $models)) > 10 ? ' class="et-models__wide"' : '', array_keys($columns)); ?>
        <h2><?= $heading ?></h2>
        <div class="et-scroll et-models<?= $columns ? '' : ' et-models--sheets' ?>" tabindex="0" role="region" aria-label="<?= $heading ?>">
          <table role="table">
            <thead role="rowgroup"><tr role="row"><th role="columnheader" scope="col">Model</th><?php foreach ($columns as $column): ?><th<?= mb_strlen(et_plain($column)) > 26 ? ' class="is-long"' : '' ?> role="columnheader" scope="col"><?= $column ?></th><?php endforeach; ?><?php if ($sheets): ?><th role="columnheader" scope="col">Datasheet</th><?php endif; ?></tr></thead>
            <tbody role="rowgroup">
<?php foreach ($models as $row): $name = array_shift($row); $sheet = array_shift($row); ?>
              <tr role="row"><th role="rowheader" scope="row"><?= $name ?></th><?php foreach ($row as $i => $cell): ?><td role="cell"<?= $wide[$i] ?> data-label="<?= et_label($columns[$i]) ?>"><?= $cell ?></td><?php endforeach; ?><?php if ($sheets): ?><td role="cell" class="et-models__sheet" data-label="Datasheet"><?php if ($sheet !== ''): ?><a href="<?= $sheet ?>" target="_blank" rel="noopener" aria-label="<?= $name ?> datasheet, PDF">PDF</a><?php else: ?>&ndash;<?php endif; ?></td><?php endif; ?></tr>
<?php endforeach; ?>
            </tbody>
          </table>
        </div>
<?php endforeach; ?>
<?php if ($p['note'] !== ''): ?>
        <div class="et-note"><?= $p['note'] ?></div>
<?php endif; ?>
      </div>
    </section>
<?php endif; ?>
<?php $dark = array_search('Heating elements', array_column($p['sections'], 0), true);
$dark = $dark === false ? et_dark($p['sections']) : $dark;
$tint = (bool) $p['tables'];
foreach ($p['sections'] as $i => [$heading, $html]) {
    $id = "section-$i";
    if (et_is_custom($heading, $html)) {
        $drawing = ca_drawing((string) array_key_last($p['crumbs']));
        $drawing = str_contains($p['h1'], 'Vertical') ? str_replace('tube-horizontal', 'tube-vertical', $drawing) : $drawing; ?>
    <div class="hm ca pp-custom" id="<?= $id ?>">
      <div class="container">
<?php ca_navy($heading, $html, $drawing, et_quote_url($p['code']), 'Request a quote'); ?>
      </div>
    </div>
<?php
        $tint = false;
        continue;
    }
    $band = $i === $dark ? 'tp-night' : ($tint ? 'tp-tint' : '');
    $tint = $i === $dark ? false : !$tint;
    $drawing = $heading === 'Heating elements' ? et_elements($html) : '';
    if ($drawing !== '') {
        et_section($heading, $html, $band, $id, 'tp-half', $drawing);
    } elseif (preg_match('~^(standard )?features$~i', $heading) && str_contains($html, '<ul>')) {
        et_section($heading, et_features($html, $p['photo'] ?: $p['image'], 'Elite Thermal ' . $p['code'], $p['marks']), $band, $id);
    } elseif (preg_match('~options~i', $heading)) {
        et_section($heading, et_options($html), $band, $id);
    } else {
        // Text reads best beside its heading; tables and photos take the full width.
        et_section($heading, et_content($html), $band, $id, preg_match('~<table|<img|<iframe|et-columns~', $html) ? '' : 'tp-side');
    }
}
$p['faqs'] && et_faq_section($p['faq_heading'], $p['faqs'], $tint);
$tint = $p['faqs'] ? !$tint : $tint; ?>
<?php if ($p['related']): ?>
    <section<?= $tint ? ' class="tp-tint"' : '' ?> id="related">
      <div class="container">
        <h2>Compare related models</h2>
<?php ob_start();
$slides = count($p['related']) > 3; // four or more move left by themselves
foreach ($p['related'] as [$href, $image, $code, $text]): $cutout = ET_CUT . basename($image); ?>
          <<?= $slides ? 'li' : 'article' ?>>
<?php if ($image !== ''): ?>
            <img src="<?= is_file(__DIR__ . "/../../$cutout") ? $cutout : $image ?>" alt=""<?= $slides ? '' : ' loading="lazy"' ?>>
<?php endif; ?>
            <div>
              <h3><a href="<?= $href ?>"><?= $code ?></a></h3>
<?php if ($text !== ''): ?>
              <p><?= $text ?></p>
<?php endif; ?>
            </div>
          </<?= $slides ? 'li' : 'article' ?>>
<?php endforeach;
$cards = ob_get_clean();
echo $slides ? str_replace('class="tp-slides"', 'class="tp-slides tp-slides--related"', et_slider($cards)) : "        <div class=\"tp-related\">\n$cards        </div>\n"; ?>
      </div>
    </section>
<?php endif; ?>
<div class="hm ca" id="order">
<?php ca_close('Not sure the ' . $p['code'] . (preg_match('/ and |Ovens$/', $p['code']) ? ' are' : ' is') . ' right for you?', 'Tell us what you need to heat or test, the temperature and the size. Elite Thermal will recommend a standard model or a custom build.', et_quote_url($p['code']), 'Request a quote'); ?>
</div>
<script>
(function () { // no button when the whole intro already shows
  const text = document.getElementById('intro-text'), more = document.querySelector('.pp .ca-more'), first = text.querySelector('p');
  function fit() { if (!text.classList.contains('is-open')) { more.hidden = text.querySelectorAll('p').length < 2 && first.scrollHeight <= first.clientHeight + 2; } }
  if (more) { fit(); addEventListener('resize', fit); document.fonts?.ready.then(fit); }
})();
document.querySelector('.pp .ca-more')?.addEventListener('click', function () {
  const open = document.getElementById('intro-text').classList.toggle('is-open');
  this.setAttribute('aria-expanded', open);
  this.textContent = open ? 'Read less' : 'Read more';
});
// Phones and tablets: an arrow at the edge of a size or comparison table while there are more columns to swipe to.
document.querySelectorAll('#models .et-models, .et-scroll:not(.et-models, .et-scroll--pair, .et-scroll--grid)').forEach(function (table) {
  const box = document.createElement('div');
  box.className = 'pp-swipe';
  table.before(box);
  box.append(table);
  function more() { box.style.setProperty('--head', table.querySelector('thead').offsetHeight + 1 + 'px'); box.classList.toggle('has-more', table.scrollWidth - table.clientWidth - table.scrollLeft > 8); }
  more();
  table.addEventListener('scroll', more, { passive: true });
  const size = new ResizeObserver(more);
  size.observe(table);
  size.observe(table.firstElementChild);
});
</script>
</main>
<?php require __DIR__ . '/../footer.php'; ?>
