<?php
// Pieces used by both templates. Text values are HTML, as in $page.
require_once __DIR__ . '/../config.php';

function et_quote_url(string $product): string
{
    return 'contactus?product=' . rawurlencode($product);
}

// A table whose first column names the row. On phones each row becomes a block,
// which uses data-label and needs the explicit roles. Short tables of up to
// four columns (--grid) stay tables. A cell can be [html, columns it spans].
function et_table(array $head, array $rows): string
{
    $longest = max(array_map(static fn($row) => max(array_map(static fn($cell) => strlen(html_entity_decode(is_array($cell) ? $cell[0] : $cell)), array_slice($row, 1))), $rows));
    // Narrowest width of the table: the longest word of every column.
    $words = 0;
    foreach (array_keys($head) as $i) {
        $cells = array_map(static fn($row) => $row[$i] ?? '', [$head, ...$rows]);
        $words += 2 + max(array_map('strlen', preg_split('/\\s+/', et_plain(implode(' ', array_map(static fn($cell) => is_array($cell) ? '' : $cell, $cells))))));
    }
    $class = 'et-scroll' . (count($head) === 2 ? ' et-scroll--pair' : ($longest < 65 ? (count($head) <= 4 && $words <= 42 ? ' et-scroll--grid' : ' et-scroll--short') : ''));
    $html = "<div class=\"$class\"><table role=\"table\">\n<thead role=\"rowgroup\"><tr role=\"row\">";
    foreach ($head as $cell) {
        $html .= "<th role=\"columnheader\" scope=\"col\">$cell</th>";
    }
    $html .= "</tr></thead>\n<tbody role=\"rowgroup\">\n";
    foreach ($rows as $row) {
        $html .= '<tr role="row"><th role="rowheader" scope="row">' . array_shift($row) . '</th>';
        $column = 1;
        foreach ($row as $cell) {
            [$cell, $span] = is_array($cell) ? $cell : [$cell, 1];
            $label = implode(', ', array_map('et_label', array_slice($head, $column, $span)));
            $html .= '<td role="cell"' . ($span > 1 ? " colspan=\"$span\"" : '') . " data-label=\"$label\">$cell</td>";
            $column += $span;
        }
        $html .= "</tr>\n";
    }
    return $html . '</tbody></table></div>';
}

// Phones and tablets get the trimmed, white-background version of a photo from
// assets/images/cutouts/ (same file name) when there is one.
function et_picture(string $src, string $alt, string $media, string $attributes = ''): string
{
    $cutout = 'assets/images/cutouts/' . basename($src);
    $source = is_file(__DIR__ . "/../../$cutout") ? "<source media=\"$media\" srcset=\"$cutout\">" : '';
    return "<picture>$source<img src=\"$src\" alt=\"$alt\" width=\"1000\" height=\"1000\"$attributes></picture>";
}

// Photos with captions: [[image, caption]].
function et_gallery(array $photos): string
{
    $html = '<div class="et-gallery">';
    foreach ($photos as [$src, $caption]) {
        $html .= "<figure><img src=\"$src\" alt=\"$caption\" loading=\"lazy\"><figcaption>$caption</figcaption></figure>";
    }
    return $html . '</div>';
}

// Range cards: [href, image, title, text, specs, link text]. See category.php.
function et_cards(array $cards): void
{ ?>
        <div class="et-cards">
<?php $last = count($cards) - 1;
foreach ($cards as $i => $card):
    [$href, $image, $title, $text] = $card;
    $specs = $card[4] ?? [];
    // A single card left over on the last row fills the row.
    $wide = $i === $last && $last % 3 === 0 && $last > 0;
    $class = 'et-card' . ($wide ? ' et-card--wide' : '') . ($image === '' ? ' et-card--text' : '') . ($text === '' && $specs ? ' et-card--specs' : '');
    $target = str_contains($href, '://') ? ' target="_blank" rel="noopener"' : ''; ?>
          <article class="<?= $class ?>">
<?php if ($image !== ''): ?>
            <?= et_picture($image, $href === '' ? et_plain($title) : '', '(max-width:1100px)', ' loading="lazy"') ?>

<?php endif; ?>
            <div class="et-card__text">
              <h3><?= $href === '' ? $title : "<a href=\"$href\"$target>$title</a>" ?></h3>
<?php if ($text !== ''): ?>
              <p<?= $specs && $href !== '' ? ' class="et-card__about"' : '' ?>><?= $text ?></p>
<?php endif; ?>
<?php if ($specs): ?>
              <dl class="et-card__specs<?= et_long($specs) ? ' et-card__specs--long' : '' ?>">
<?php foreach ($specs as $label => $value): ?>
                <div><dt><?= $label ?></dt><dd><?= $value ?></dd></div>
<?php endforeach; ?>
              </dl>
<?php endif; ?>
<?php if ($href === ''): $ask = et_plain($specs['Model'] ?? $title); $link = $card[5] ?? 'Ask about a similar build'; ?>
              <a class="et-card__more" href="<?= et_quote_url($ask) ?>" aria-label="<?= $link ?>: <?= htmlspecialchars($ask) ?>"><?= $link ?></a>
<?php else: ?>
              <span class="et-card__more" aria-hidden="true"><?= $card[5] ?? 'View models' ?></span>
<?php endif; ?>
            </div>
          </article>
<?php endforeach; ?>
        </div>
<?php }

// Three figures side by side on a phone only fit when they are short.
function et_long(array $values): bool
{
    $values = array_map(static fn($value) => mb_strlen(et_plain($value)), $values);
    return $values && (max($values) > 16 || array_sum($values) > 42);
}

function et_faqs(string $heading, array $faqs): void
{ ?>
          <div class="et-block et-faq" id="faqs">
            <h2><?= $heading ?></h2>
<?php foreach ($faqs as $i => [$question, $answer]): ?>
            <details<?= $i === 0 ? ' open' : '' ?>>
              <summary><h3><?= $question ?></h3></summary>
              <div><?= $answer ?></div>
            </details>
<?php endforeach; ?>
          </div>
<?php }

// Structured data shared by both templates.
function et_address(string $href): string
{
    return str_contains($href, '://') ? $href : SITE_URL . '/' . ltrim($href, './');
}

function et_trail_json(array $crumbs, string $name): string
{
    $trail = [];
    foreach ($crumbs + [page_slug() => $name] as $href => $label) {
        $trail[] = ['@type' => 'ListItem', 'position' => count($trail) + 1, 'name' => et_plain($label), 'item' => et_address($href)];
    }
    return et_json(['@type' => 'BreadcrumbList', 'itemListElement' => $trail]);
}

function et_json(array $data): string
{
    return '<script type="application/ld+json">' . json_encode(['@context' => 'https://schema.org'] + $data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) . "</script>\n";
}

function et_faq_json(array $faqs): string
{
    return et_json(['@type' => 'FAQPage', 'mainEntity' => array_map(static fn($f) => [
        '@type' => 'Question',
        'name' => et_plain($f[0]),
        'acceptedAnswer' => ['@type' => 'Answer', 'text' => et_plain($f[1])],
    ], $faqs)]);
}

function et_plain(string $html): string
{
    return trim(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags(str_replace(['<br', '</p>', '</li>'], [' <br', '</p> ', '</li> '], $html)))));
}

function et_label(string $html): string
{
    return trim(strip_tags(str_replace('<br>', ' ', $html)));
}

function et_hero(array $d, string $name, string $h1, string $second_link): void
{ ?>
    <section class="et-hero">
      <div class="container">
<?php et_crumbs($d['crumbs'], $name); ?>
        <div class="et-hero__grid">
          <div class="et-hero__title"><h1><?= $h1 ?></h1></div>
          <div class="et-hero__photo"><?= et_picture($d['image'], "Elite Thermal $name", '(max-width:991px)') ?></div>
          <div class="et-hero__intro">
<?php // The first sentence leads. Phones and tablets fold the rest.
    preg_match('~^(<p>.+?[.?!])\s+(?=[A-Z])(.+)$~s', $d['intro'], $m) || preg_match('~^(<p>.+?)</p>(.*)$~s', $d['intro'], $m);
    $rest = str_starts_with(trim($m[2]), '<p') || trim($m[2]) === '' ? $m[2] : '<p>' . $m[2]; ?>
            <?= str_replace('<p>', '<p class="et-lead">', $m[1]) ?></p>
<?php if (trim($rest) !== ''): ?>
            <details class="et-fold et-fold--more" open><summary>Read more</summary><?= trim($rest) ?></details>
<?php endif; ?>
          </div>
          <div class="et-actions">
            <a class="et-btn et-quote" href="<?= et_quote_url($name) ?>">Request a quote</a>
            <?= $second_link ?>

          </div>
<?php if ($d['facts']): ?>
          <dl class="et-facts<?= count($d['facts']) < 4 ? ' et-facts--' . count($d['facts']) : '' ?><?= et_long($d['facts']) ? ' et-facts--long' : '' ?>">
<?php foreach ($d['facts'] as $label => $value): ?>
            <div><dt><?= $label ?></dt><dd><?= $value ?></dd></div>
<?php endforeach; ?>
          </dl>
<?php endif; ?>
        </div>
      </div>
    </section>
<?php trim($rest) !== '' && et_fold_script(); }

// The rest of the intro (.et-fold) is open in the HTML. Phones and tablets start
// with it closed, and wider screens show it as plain text, with nothing to click.
function et_fold_script(): void
{ ?>
<script>
(function () {
  var small = matchMedia('(max-width:991px)'), folds = document.querySelectorAll('.et-fold');
  function apply() {
    folds.forEach(function (fold) {
      fold.open = !small.matches;
      fold.firstElementChild.tabIndex = small.matches ? 0 : -1;
    });
  }
  apply();
  small.addEventListener('change', apply);
})();
</script>
<?php }

function et_crumbs(array $crumbs, string $current): void
{ ?>
        <nav aria-label="Breadcrumb">
          <ol class="et-crumbs">
<?php foreach ($crumbs as $href => $label): ?>
            <li><a href="<?= $href ?>"><?= $label ?></a></li>
<?php endforeach; ?>
            <li aria-current="page"><?= $current ?></li>
          </ol>
        </nav>
<?php }

function et_trust(): void
{ ?>
    <section class="et-trust" aria-label="Why Elite Thermal">
      <div class="container">
        <ul>
          <li>Manufactured in the UK</li>
          <li>Established 1998</li>
          <li><a href="https://elitefurnaces.com/certificate/Elite-Certificate.pdf" target="_blank" rel="noopener">ISO 9001:2015 certified</a></li>
          <li>Servicing and calibration</li>
        </ul>
      </div>
    </section>
<?php }

function et_panel(string $product, array $send): void
{ ?>
          <aside class="et-panel" aria-label="Request a quote">
            <h2>Get a quote</h2>
            <p>Tell us:</p>
            <ul>
<?php foreach ($send as $item): ?>
              <li><?= $item ?></li>
<?php endforeach; ?>
            </ul>
            <a class="et-btn" href="<?= et_quote_url($product) ?>">Request a quote</a>
            <div class="et-panel__contact">
              <a href="tel:+441858469834">+44 (0)1858 469834</a>
              <a href="mailto:contact@elitefurnaces.com">contact@elitefurnaces.com</a>
            </div>
          </aside>
<?php }

// The same last section on every page: only the question and the name in it change.
function et_close(string $heading, string $product): void
{ ?>
    <section class="et-close" id="order">
      <div class="container et-close__grid">
        <div>
          <h2><?= $heading ?></h2>
          <p>Tell us what you need to heat or test, the temperature and the size. Elite Thermal will recommend a standard model or a custom build.</p>
        </div>
        <div class="et-actions">
          <a class="et-btn" href="<?= et_quote_url($product) ?>">Request a quote</a>
          <a class="et-btn et-btn--line" href="tel:+441858469834">Call us</a>
        </div>
      </div>
    </section>
<?php }
