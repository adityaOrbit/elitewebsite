<?php
// Product page template. The page sets $page (as usual) and $product:
//   code, h1, intro, image, crumbs [href => label], facts [label => value],
//   tables [[heading, columns [], models [[name, datasheet URL or '', cells...]]]],
//     (or [heading, html] for a table that compares specifications side by side)
//   note (html), sections [[heading, html, label in the page menu or '']],
//   faq_heading, faqs [[question, html]], send [], related [[href, image, code, text]]
// Tables, note, sections, faqs and related can be left out.
require_once __DIR__ . '/parts.php';
$p = $product + ['tables' => [], 'note' => '', 'sections' => [], 'faqs' => [], 'faq_heading' => 'FAQs', 'related' => []];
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
<main class="et">
<?php et_hero($p, $p['code'], $p['h1'], $menu ? "<a class=\"et-btn et-btn--line\" href=\"#$second[0]\">$second[1]</a>" : ''); ?>
<?php et_trust(); ?>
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
    $sheets = array_filter(array_column($models, 1)); ?>
        <h2><?= $heading ?></h2>
        <div class="et-scroll et-models<?= $columns ? '' : ' et-models--sheets' ?>" tabindex="0" role="region" aria-label="<?= $heading ?>">
          <table role="table">
            <thead role="rowgroup"><tr role="row"><th role="columnheader" scope="col">Model</th><?php foreach ($columns as $column): ?><th role="columnheader" scope="col"><?= $column ?></th><?php endforeach; ?><?php if ($sheets): ?><th role="columnheader" scope="col">Datasheet</th><?php endif; ?><th role="columnheader" scope="col">Quote</th></tr></thead>
            <tbody role="rowgroup">
<?php foreach ($models as $row): $name = array_shift($row); $sheet = array_shift($row); ?>
              <tr role="row"><th role="rowheader" scope="row"><?= $name ?></th><?php foreach ($row as $i => $cell): ?><td role="cell" data-label="<?= et_label($columns[$i]) ?>"><?= $cell ?></td><?php endforeach; ?><?php if ($sheets): ?><td role="cell" data-label="Datasheet"><?php if ($sheet !== ''): ?><a href="<?= $sheet ?>" target="_blank" rel="noopener" aria-label="<?= $name ?> datasheet, PDF">PDF</a><?php else: ?>&ndash;<?php endif; ?></td><?php endif; ?><td role="cell" class="et-models__quote"><a class="et-btn et-btn--small" href="<?= et_quote_url(et_plain($name)) ?>" aria-label="Get a quote for <?= $name ?>">Get a quote</a></td></tr>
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
    <section<?= $p['tables'] ? ' class="et-after-table"' : '' ?>>
      <div class="container et-layout">
        <div class="et-body">
<?php foreach ($p['sections'] as $i => [$heading, $html]): ?>
          <div class="et-block" id="section-<?= $i ?>">
            <h2><?= $heading ?></h2>
            <?= $html ?>

          </div>
<?php endforeach; ?>
<?php $p['faqs'] && et_faqs($p['faq_heading'], $p['faqs']); ?>
        </div>
<?php et_panel($p['code'], $p['send']); ?>
      </div>
    </section>
<?php if ($p['related']): ?>
    <section class="et-range" id="related">
      <div class="container">
        <h2>Compare related models</h2>
        <div class="et-cards et-cards--related">
<?php foreach ($p['related'] as [$href, $image, $code, $text]): ?>
          <article class="et-card<?= $image === '' ? ' et-card--text' : '' ?>">
<?php if ($image !== ''): ?>
            <?= et_picture($image, '', '(max-width:1100px)', ' loading="lazy"') ?>

<?php endif; ?>
            <div class="et-card__text">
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
<?php et_close('Not sure the ' . $p['code'] . (preg_match('/ and |Ovens$/', $p['code']) ? ' are' : ' is') . ' right for you?', $p['code']); ?>
</main>
<?php require __DIR__ . '/../footer.php'; ?>
