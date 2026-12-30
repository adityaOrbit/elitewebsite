<?php
// Category page template. The page sets $page (as usual) and $category:
//   name, h1, intro, image, crumbs [href => label], facts [label => value],
//   range_heading, cards [[href, image, title, text, specs [label => value], link text]],
//     (href '' is something built before, with a link to ask about it; image, text and specs can be empty)
//   range_intro, range_after (html above and below the cards), show (cards before "Show more"),
//   groups [[heading, cards]] (more ranges under the first one),
//   sections [[heading, html]], send [what to include in an enquiry],
//   faq_heading, faqs [[question, html]]
//   close_name (name in the last question, when it differs from name)
// Sections, faqs and close_name can be left out.
require_once __DIR__ . '/parts.php';
$c = $category + ['range_intro' => '', 'range_after' => '', 'show' => 0, 'groups' => [], 'sections' => [], 'faqs' => [], 'faq_heading' => 'FAQs', 'facts' => []];
$page['head'] = ($page['head'] ?? '') . '<link rel="stylesheet" href="assets/css/templates.css">' . "\n";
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
?>
<main class="et et--category">
<?php et_hero($c, $c['name'], $c['h1'], '<a class="et-btn et-btn--line" href="#range">See the range</a>'); ?>
<?php et_trust(); ?>
    <section class="et-range" id="range">
      <div class="container">
<?php foreach ([[$c['range_heading'], $c['cards']], ...$c['groups']] as $i => [$heading, $cards]): ?>
        <div class="et-group">
          <h2><?= $heading ?></h2>
          <?= $i === 0 ? $c['range_intro'] : '' ?>

<?php $first = $c['show'] && count($cards) > $c['show'] ? array_slice($cards, 0, $c['show']) : $cards;
$more = array_slice($cards, count($first));
et_cards($first);
if ($more): ?>
          <details class="et-showmore">
            <summary>Show <?= count($more) ?> more</summary>
<?php et_cards($more); ?>
          </details>
<?php endif; ?>
          <?= $i === 0 ? $c['range_after'] : '' ?>

        </div>
<?php endforeach; ?>
      </div>
    </section>
<?php if ($c['sections'] || $c['faqs']): ?>
    <section>
      <div class="container et-layout">
        <div class="et-body">
<?php foreach ($c['sections'] as [$heading, $html]): ?>
          <div class="et-block">
            <h2><?= $heading ?></h2>
<?= $html ?>

          </div>
<?php endforeach; ?>
<?php $c['faqs'] && et_faqs($c['faq_heading'], $c['faqs']); ?>
        </div>
<?php et_panel($c['name'], $c['send']); ?>
      </div>
    </section>
<?php endif; ?>
<?php et_close('Not sure which ' . ($c['close_name'] ?? $c['name']) . ' you need?', $c['name']); ?>
</main>
<?php require __DIR__ . '/../footer.php'; ?>
