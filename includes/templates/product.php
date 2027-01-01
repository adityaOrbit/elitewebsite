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
$page['head'] = ($page['head'] ?? '') . '<link rel="stylesheet" href="assets/css/templates.css">' . "\n";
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
<?php et_hero($p, $p['code'], $p['h1'], $menu ? "<a class=\"et-btn et-btn--line\" href=\"#$second[0]\">$second[1]</a>" : ''); ?>
<?php et_figures($p['facts']); ?>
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
            <thead role="rowgroup"><tr role="row"><th role="columnheader" scope="col">Model</th><?php foreach ($columns as $column): ?><th role="columnheader" scope="col"><?= $column ?></th><?php endforeach; ?><?php if ($sheets): ?><th role="columnheader" scope="col">Datasheet</th><?php endif; ?><th role="columnheader" scope="col">Quote</th></tr></thead>
            <tbody role="rowgroup">
<?php foreach ($models as $row): $name = array_shift($row); $sheet = array_shift($row); ?>
              <tr role="row"><th role="rowheader" scope="row"><?= $name ?></th><?php foreach ($row as $i => $cell): ?><td role="cell"<?= $wide[$i] ?> data-label="<?= et_label($columns[$i]) ?>"><?= $cell ?></td><?php endforeach; ?><?php if ($sheets): ?><td role="cell" class="et-models__sheet" data-label="Datasheet"><?php if ($sheet !== ''): ?><a href="<?= $sheet ?>" target="_blank" rel="noopener" aria-label="<?= $name ?> datasheet, PDF">PDF</a><?php else: ?>&ndash;<?php endif; ?></td><?php endif; ?><td role="cell" class="et-models__quote"><a class="et-btn et-btn--small" href="<?= et_quote_url(et_plain($name)) ?>" aria-label="Get a quote for <?= $name ?>">Get a quote</a></td></tr>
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
        et_custom($heading, $html, implode(' ', $p['crumbs']) . ' ' . $p['h1'], $id);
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
        <div class="tp-related">
<?php foreach ($p['related'] as [$href, $image, $code, $text]): $cutout = ET_CUT . basename($image); ?>
          <article>
<?php if ($image !== ''): ?>
            <img src="<?= is_file(__DIR__ . "/../../$cutout") ? $cutout : $image ?>" alt="" loading="lazy">
<?php endif; ?>
            <div>
              <h3><a href="<?= $href ?>"><?= $code ?></a></h3>
<?php if ($text !== ''): ?>
              <p><?= $text ?></p>
<?php endif; ?>
            </div>
          </article>
<?php endforeach; ?>
        </div>
      </div>
    </section>
<?php endif; ?>
<?php et_close('Not sure the ' . $p['code'] . (preg_match('/ and |Ovens$/', $p['code']) ? ' are' : ' is') . ' right for you?', $p['code'], $p['send']); ?>
</main>
<?php require __DIR__ . '/../footer.php'; ?>
