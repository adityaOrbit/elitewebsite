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
    // Two columns share the width by how much text each one holds.
    $first = '';
    if (count($head) === 2) {
        $length = static fn($column) => max(array_map(static fn($row) => mb_strlen(et_plain($row[$column] ?? '')), $rows)) ?: 1;
        $first = ' style="--first:' . max(34, min(56, (int) round(100 * $length(0) / ($length(0) + $length(1))))) . '%"';
    }
    $html = "<div class=\"$class\"$first><table role=\"table\">\n<thead role=\"rowgroup\"><tr role=\"row\">";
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
            // On phones a cell is a grid: keep text and links together as one item.
            $cell = str_contains($cell, '<') ? "<div>$cell</div>" : $cell;
            $html .= '<td role="cell"' . ($span > 1 ? " colspan=\"$span\"" : '') . " data-label=\"$label\">$cell</td>";
            $column += $span;
        }
        $html .= "</tr>\n";
    }
    return $html . '</tbody></table></div>';
}

// "Pick a temperature": the same data as et_table(), one row at a time. Without the script every row shows.
function et_heat(array $head, array $rows, int $first = 1, array $order = [2, 1, 3]): string
{
    $tabs = $panels = '';
    [$a, $b, $c] = $order; // columns for: the line in large type, the line under it, the list
    foreach ($rows as $i => $row) {
        [$temperature, $work, $element, $links] = [$row[0], $row[$a], $row[$b], $row[$c]];
        $on = $i === $first;
        $name = preg_replace('~ (\(.*\))$~', ' <span>$1</span>', $temperature);
        $list = '<p>' . $links . '</p>';
        if (preg_match_all('~(<a [^>]*>)(.*?)</a>~', $links, $m, PREG_SET_ORDER)) {
            $list = '<ul>' . implode('', array_map(static fn($l) => "<li>$l[1]<span>$l[2]</span><i class=\"fas fa-arrow-right\" aria-hidden=\"true\"></i></a></li>", $m)) . '</ul>';
        }
        $tabs .= '<button type="button" role="tab" id="heat-tab-' . $i . '" aria-controls="heat-' . $i . '" aria-selected="' . ($on ? 'true' : 'false') . '"' . ($on ? '' : ' tabindex="-1"') . '>' . $name . '</button>';
        $panels .= '<div class="ca-heat__panel" role="tabpanel" id="heat-' . $i . '" aria-labelledby="heat-tab-' . $i . '"' . ($on ? '' : ' hidden') . '>'
            . '<div><span class="ca-heat__label">' . $head[$a] . '</span><p class="ca-heat__work">' . $work . '</p><span class="ca-heat__label">' . $head[$b] . '</span><p>' . $element . '</p></div>'
            . '<div><span class="ca-heat__label">' . $head[$c] . '</span>' . $list . '</div></div>';
    }
    return '<div class="ca-heat" style="--n:' . count($rows) . '"><div class="ca-heat__tabs" role="tablist" aria-label="' . $head[0] . '">' . $tabs . '</div>' . $panels . '</div>'
        . '<noscript><style>.hm .ca-heat__panel[hidden]{display:grid}</style></noscript>';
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
<?php foreach ($cards as $card):
    [$href, $image, $title, $text] = $card;
    $specs = $card[4] ?? [];
    $class = 'et-card' . ($image === '' ? ' et-card--text' : '') . ($text === '' && $specs ? ' et-card--specs' : '');
    $target = str_contains($href, '://') ? ' target="_blank" rel="noopener"' : ''; ?>
          <article class="<?= $class ?>">
<?php if ($image !== ''): ?>
            <?= et_picture($image, $href === '' ? et_plain($title) : '', 'all', ' loading="lazy"') ?>

<?php endif; ?>
            <div class="et-card__text">
              <h3><?= $href === '' ? $title : "<a href=\"$href\"$target>$title</a>" ?></h3>
<?php if ($text !== ''): ?>
              <p<?= $specs && $href !== '' ? ' class="et-card__about"' : '' ?>><?= $text ?></p>
<?php endif; ?>
<?php if ($specs): ?>
              <dl class="et-card__specs">
<?php foreach ($specs as $label => $value): ?>
                <div><dt><?= $label ?></dt><dd><?= $value ?></dd></div>
<?php endforeach; ?>
              </dl>
<?php endif; ?>
<?php if ($href === ''): $ask = et_plain($specs['Model'] ?? $title); $link = $card[5] ?? 'Ask about a similar build'; ?>
              <a class="et-card__more" href="<?= et_quote_url($ask) ?>" aria-label="<?= $link ?>: <?= htmlspecialchars($ask) ?>"><?= $link ?></a>
<?php else: ?>
              <span class="et-card__more<?= str_ends_with($href, '.pdf') ? ' et-card__more--file' : '' ?>" aria-hidden="true"><?= $card[5] ?? 'View models' ?></span>
<?php endif; ?>
            </div>
          </article>
<?php endforeach; ?>
        </div>
<?php }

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

// Product pages: key figures on the heat line, with the company facts under them.
function et_figures(array $facts): void
{ ?>
    <section class="tp-heat" aria-label="Key figures">
      <div class="tp-heatline"></div>
      <div class="container">
        <dl class="tp-heat__facts">
<?php foreach ($facts as $label => $value): ?>
          <div><dt><?= $label ?></dt><dd><?= $value ?></dd></div>
<?php endforeach; ?>
        </dl>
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
// Product pages also list what to tell us; category pages have that in the quote box.
function et_close(string $heading, string $product, array $send = []): void
{ ?>
    <section class="tp-close<?= $send ? '' : ' tp-close--plain' ?>" id="order">
      <div class="container">
        <div>
          <h2><?= $heading ?></h2>
          <p>Tell us what you need to heat or test, the temperature and the size. Elite Thermal will recommend a standard model or a custom build.</p>
        </div>
<?php if ($send): ?>
        <div class="tp-close__send">
          <p>Tell us:</p>
          <ul>
<?php foreach ($send as $item): ?>
            <li><?= $item ?></li>
<?php endforeach; ?>
          </ul>
        </div>
<?php endif; ?>
        <div class="et-actions">
          <a class="et-btn" href="<?= et_quote_url($product) ?>">Request a quote</a>
          <a class="et-btn et-btn--line" href="tel:+441858469834">Call us</a>
        </div>
      </div>
    </section>
<?php }

// ---- Page sections -------------------------------------------------------
// The page files hold the approved wording. These functions only lay it out:
// they never add, drop or reword text. Drawings and photos have alt text only.

const ET_CUT = 'assets/images/cutouts/';

function et_cutout(string $image, string $alt = ''): string
{
    return '<img src="' . ET_CUT . "$image.webp\" alt=\"$alt\" loading=\"lazy\">";
}

function et_thumb(string ...$images): string
{
    return '<span class="tp-thumb">' . implode('', array_map('et_cutout', $images)) . '</span>';
}

// A section's paragraphs, and the rows of each of its tables.
function et_split(string $html): array
{
    preg_match_all('~<p>(.*?)</p>~s', $html, $p);
    preg_match_all('~<li>(.*?)</li>~s', $html, $li);
    $tables = [];
    preg_match_all('~<table.*?</table>~s', $html, $found);
    foreach ($found[0] as $table) {
        preg_match_all('~<tr[^>]*>(.*?)</tr>~s', $table, $rows);
        $rows = array_map(static function ($row) {
            preg_match_all('~<t[hd][^>]*>(.*?)</t[hd]>~s', $row, $m);
            return $m[1];
        }, $rows[1]);
        $tables[] = ['head' => array_shift($rows), 'rows' => $rows];
    }
    return ['p' => $p[1], 'li' => $li[1], 'tables' => $tables];
}

function et_thead(array $labels): string
{
    return '<thead><tr>' . implode('', array_map(static fn($label) => "<th scope=\"col\">$label</th>", $labels)) . '</tr></thead>';
}

// Puts a product photo beside the links in a table, when most rows of a column link to one page each.
function et_thumbs(string $html): string
{
    static $photos;
    $photos ??= require __DIR__ . '/photos.php';
    $cell = '~<(t[hd])([^>]*)>(.*?)</\1>~s';
    $photo = static fn($text) => preg_match_all('~<a href="([^"]+)"~', $text, $m) === 1 ? $photos[$m[1][0]] ?? '' : '';
    return preg_replace_callback('~<tbody.*?</tbody>~s', static function ($body) use ($cell, $photo) {
        $count = [];
        $rows = preg_match_all('~<tr[^>]*>(.*?)</tr>~s', $body[0], $m);
        foreach ($m[1] as $row) {
            preg_match_all($cell, $row, $cells);
            foreach ($cells[3] as $i => $text) {
                $photo($text) !== '' && $count[$i] = ($count[$i] ?? 0) + 1;
            }
        }
        if ($rows < 2 || !$count || max($count) < $rows * .6) {
            return $body[0];
        }
        $column = array_search(max($count), $count, true);
        return preg_replace_callback('~(<tr[^>]*>)(.*?)</tr>~s', static function ($row) use ($cell, $photo, $column) {
            $i = -1;
            return $row[1] . preg_replace_callback($cell, static function ($c) use (&$i, $photo, $column) {
                if (++$i !== $column) {
                    return $c[0];
                }
                $image = $photo($c[3]);
                $thumb = $image === '' ? '<span class="tp-thumb tp-thumb--none"></span>' : et_thumb(basename($image, '.webp'));
                return "<$c[1]$c[2]><div class=\"tp-cell\">$thumb<span>$c[3]</span></div></$c[1]>";
            }, $row[2]) . '</tr>';
        }, $body[0]);
    }, $html);
}

// Lists whose every point opens with a bold label become a grid; numbered lists become steps.
function et_content(string $html): string
{
    $html = preg_replace_callback('~<ul>(.*?)</ul>~s', static fn($m) =>
        substr_count($m[1], '<li>') > 1 && substr_count($m[1], '<li>') === preg_match_all('~<li>\s*<strong>~', $m[1]) ? "<ul class=\"tp-points\">$m[1]</ul>" : $m[0], $html);
    $html = preg_replace_callback('~<ul>((?:\s*<li><a href="[^"]+">[^<]+</a>[^<:]*:[^<]*</li>){4,}\s*)</ul>~', static fn($m) => et_slides($m[1]), $html);
    return et_thumbs(str_replace('<ol>', '<ol class="tp-steps">', $html));
}

// A list of links to other pages ("Muffle furnaces: what they are for") becomes a row of
// photo cards that moves left by itself. Without the script it is a row to swipe.
function et_slides(string $items): string
{
    $photos = require __DIR__ . '/photos.php';
    $items = preg_replace_callback('~<li><a href="([^"]+)">([^<]+)</a>([^<:]*:)([^<]*)</li>~', static function ($m) use ($photos) {
        $photo = isset($photos[$m[1]]) ? et_cutout(basename($photos[$m[1]], '.webp')) : '';
        return "<li>$photo<strong><a href=\"$m[1]\">$m[2]</a>$m[3]</strong><span>$m[4]</span></li>";
    }, $items);
    return et_slider($items);
}

// The moving row itself; $items are its <li> cards.
function et_slider(string $items): string
{
    ob_start(); ?>
<div class="tp-slides">
<ul tabindex="0"><?= $items ?></ul>
</div>
<script>
(function () {
  var box = document.currentScript.previousElementSibling, row = box.querySelector('ul');
  var cards = Array.from(row.children), wait = 0, over = false, seen = false;
  var still = matchMedia('(prefers-reduced-motion:reduce)').matches, frame = 0;
  // A second set of the cards after the first, so the row never runs out.
  cards.forEach(function (card) {
    var copy = card.cloneNode(true);
    copy.setAttribute('aria-hidden', 'true');
    copy.querySelector('a').tabIndex = -1;
    row.append(copy);
  });
  function step() { return cards[1].getBoundingClientRect().left - cards[0].getBoundingClientRect().left; }
  function move() {
    var whole = step() * cards.length, from = row.scrollLeft, to = (Math.round(from / step()) + 1) * step(), start = 0;
    if (to > whole + 1) { from -= whole; to -= whole; }
    cancelAnimationFrame(frame);
    row.style.scrollSnapType = 'none';
    frame = requestAnimationFrame(function go(now) {
      start = start || now;
      var part = Math.min((now - start) / 600, 1);
      row.scrollLeft = from + (to - from) * (1 - Math.pow(1 - part, 3));
      if (part < 1) { frame = requestAnimationFrame(go); } else { row.style.scrollSnapType = ''; }
    });
  }
  function grab() { cancelAnimationFrame(frame); row.style.scrollSnapType = ''; wait = Date.now() + 6000; }
  row.addEventListener('pointerenter', function (e) { over = e.pointerType === 'mouse'; });
  row.addEventListener('pointerleave', function () { over = false; });
  ['touchstart', 'touchmove', 'wheel', 'keydown'].forEach(function (type) { row.addEventListener(type, grab, { passive: true }); });
  new IntersectionObserver(function (e) { seen = e[0].isIntersecting; }, { threshold: .4 }).observe(row);
  setInterval(function () {
    if (!still && !over && seen && !document.hidden && Date.now() > wait && !row.contains(document.activeElement)) { move(); }
  }, 3000);
})();
</script>
<?php return ob_get_clean();
}

// One full-width band. $aside sits beside the text (a drawing, with the tp-half layout).
function et_section(string $heading, string $html, string $band = '', string $id = '', string $layout = '', string $aside = ''): void
{ ?>
    <section<?= $band === '' ? '' : " class=\"$band\"" ?><?= $id === '' ? '' : " id=\"$id\"" ?>>
      <div class="container<?= $layout === '' ? '' : " $layout" ?>">
<?php if ($layout === 'tp-side'): ?>
        <h2><?= $heading ?></h2>
        <div class="tp-body"><?= $html ?></div>
<?php else: ?>
        <div class="tp-body">
          <h2><?= $heading ?></h2>
          <?= $html ?>

        </div>
<?php endif; ?>
        <?= $aside ?>

      </div>
    </section>
<?php }

function et_faq_section(string $heading, array $faqs, bool $tint): void
{ ?>
    <section<?= $tint ? ' class="tp-tint"' : '' ?>>
      <div class="container tp-faq">
<?php et_faqs($heading, $faqs); ?>
      </div>
    </section>
<?php }

// The blue band about furnaces built to order, with photos of earlier builds.
function et_custom(string $heading, string $html, string $about, string $id = ''): void
{ ?>
    <section class="tp-custom"<?= $id === '' ? '' : " id=\"$id\"" ?>>
      <div class="container">
        <div>
          <h2><?= $heading ?></h2>
          <?= $html ?>

        </div>
<?php et_builds($about); ?>
      </div>
    </section>
<?php }

// Which kind of furnace the page is about, for the photos of earlier custom builds.
function et_builds(string $about): void
{
    [$href, $photos] = match (true) {
        (bool) preg_match('~oven|incubator~i', $about) => ['precision-custom-ovens', ['4000-c-capacity-730-litres' => 'Custom oven with a large front-opening chamber', 'custom-ovens' => 'Custom oven with a rotating fixture', '500degc-capacity-610-litres' => 'Set of custom ovens built for production']],
        (bool) preg_match('~tube~i', $about) => ['precision-custom-tube-furnaces', ['rotary-reactor-furnaces' => 'Rotary reactor furnace', 'twin-tube-furnace' => 'Twin tube furnace', 'tube-furnaces-with-lift-lower-system' => 'Tube furnace with lift/lower system']],
        default => ['custom-chamber-furnaces', ['elevator-hearth-furnaces' => 'Elevator hearth furnace', 'multi-chamber-gradient-furnace' => 'Multi-chamber gradient furnace', 'retort-furnaces' => 'Retort furnace']],
    }; ?>
        <div class="tp-builds">
<?php foreach ($photos as $image => $alt): ?>
          <a href="<?= $href ?>"><?= et_cutout($image, $alt) ?></a>
<?php endforeach; ?>
        </div>
<?php }

// Photos that go with a subject, two side by side: heading pattern => [photo => alt].
function et_photos(string $heading, string $name): string
{
    $pair = match (true) {
        (bool) preg_match('~multi|three~i', $name) => ['multi-zone-tube-furnaces-tmh-15', 'multi-zone-tube-furnaces-tmv-15'],
        (bool) preg_match('~split~i', $name) => ['horizontal-split-tube-furnaces', 'vertically-split-furnaces'],
        default => ['single-zone-tube-furnaces-tsh-15', 'single-zone-tube-furnaces-tsv-15'],
    };
    $photos = match (true) {
        (bool) preg_match('~^Horizontal or Vertical~', $heading) => [$pair[0] => 'Horizontal model', $pair[1] => 'Vertical model'],
        (bool) preg_match('~Work Tube~', $heading) => ['tube-furnaces-options-and-accessories' => 'Ceramic work tubes in several sizes', 'triple-flange-gas-tight-end-seals' => 'Gas-tight end seal on a work tube'],
        (bool) preg_match('~Retort~', $heading) => ['metal-atmosphere-retorts' => 'Metal atmosphere retort', 'flammable-gas-control-safety-system' => 'Gas control system'],
        default => [],
    };
    $photos = array_filter($photos, static fn($image) => is_file(__DIR__ . '/../../' . ET_CUT . "$image.webp"), ARRAY_FILTER_USE_KEY);
    return count($photos) < 2 ? '' : '<div class="tp-duo">' . implode('', array_map('et_cutout', array_keys($photos), $photos)) . '</div>';
}

function et_is_custom(string $heading, string $html): bool
{
    return preg_match('~^(Custom|Need )~', $heading) && !preg_match('~<table|<[uo]l~', $html);
}

// The section to show on a dark band: a short table that is not the first thing on the page.
function et_dark(array $sections): int
{
    foreach ($sections as $i => [, $html]) {
        if (($i > 0 || count($sections) === 2) && substr_count($html, '<table') === 1 && substr_count($html, '<tr') <= 14) {
            return $i;
        }
    }
    return -1;
}

// The product's features beside its photo. Marks ([left %, top %] for a point, counted from 0) number them on the photo.
function et_features(string $html, string $image, string $alt, array $marks = []): string
{
    if (!preg_match('~<ul>(.*?)</ul>~s', $html, $list)) {
        return $html;
    }
    preg_match_all('~<li>(.*?)</li>~s', $list[1], $m);
    $photo = is_file(__DIR__ . '/../../' . ET_CUT . basename($image)) ? ET_CUT . basename($image) : $image;
    $out = "<div class=\"tp-features\"><figure><img src=\"$photo\" alt=\"$alt\" loading=\"lazy\">";
    $n = 0;
    foreach ($marks as [$left, $top]) {
        $out .= "<span style=\"left:$left%;top:$top%\" aria-hidden=\"true\">" . ++$n . '</span>';
    }
    $out .= '</figure>';
    if ($marks) {
        $out .= '<ol>' . implode('', array_map(static fn($i) => "<li>{$m[1][$i]}</li>", array_keys($marks))) . '</ol>';
    }
    $rest = array_diff_key($m[1], $marks);
    $out .= '<ul' . ($marks ? ' class="tp-features__more"' : '') . '><li>' . implode('</li><li>', $rest) . '</li></ul></div>';
    return str_replace($list[0], $out, $html);
}

// Options with a photo of the part come first, the others follow as a list.
function et_options(string $html): string
{
    if (!preg_match('~<ul>(.*?)</ul>~s', $html, $list)) {
        return et_content($html);
    }
    $photos = [
        '~^(separate |<strong>)?work tubes?\b~i' => 'tube-furnaces-options-and-accessories',
        '~gas.?tight~i' => 'triple-flange-gas-tight-end-seals',
        '~radiation screens~i' => 'radiation-shields-or-screens',
        '~radiation plugs~i' => 'insulation-end-plugs',
        '~^(<strong>)?retorts? ~i' => 'metal-atmosphere-retorts',
        '~exhaust~i' => 'powered-exhaust-chimney',
        '~flow ?meter~i' => 'flowmeter',
        '~time switch|timer~i' => 'time-switch',
        '~temperature indicator~i' => 'temperature-indicator',
        '~i-tools~i' => 'digital-communications-software',
        '~monitoring probes~i' => 'monitor-thermocouple',
        '~ceramic liners~i' => 'ceramic-liners',
        '~tripod~i' => 'furnace-stands',
    ];
    preg_match_all('~<li>(.*?)</li>~s', $list[1], $m);
    $cards = $plain = [];
    foreach ($m[1] as $text) {
        $image = '';
        foreach ($photos as $pattern => $file) {
            if (preg_match($pattern, trim($text))) {
                $image = $file;
                break;
            }
        }
        if ($image === '' && isset($cards['tube-furnaces-options-and-accessories']) && preg_match('~^The work tubes are~', $text)) {
            $image = 'tube-furnaces-options-and-accessories';
        }
        $image === '' ? $plain[] = $text : $cards[$image][] = $text;
    }
    if (count($cards) < 2) {
        return et_content($html);
    }
    $out = '<ul class="tp-options' . (count($cards) % 3 === 0 || count($cards) === 5 ? '' : ' tp-options--even') . '">';
    foreach ($cards as $image => $texts) {
        $out .= '<li><div class="tp-crop">' . et_cutout($image) . '</div><div><p>' . implode('</p><p>', $texts) . '</p></div></li>';
    }
    $out .= '</ul>' . ($plain ? '<ul class="tp-lines"><li>' . implode('</li><li>', $plain) . '</li></ul>' : '');
    return str_replace($list[0], $out, $html);
}

// How the elements sit in the furnace, drawn from what the page says about them.
function et_elements(string $text): string
{
    $tube = '<path d="M50 100h540a22 55 0 0 1 0 110H50z" fill="url(#tube)"/><ellipse cx="50" cy="155" rx="22" ry="55" fill="#fff3df"/><ellipse cx="50" cy="155" rx="15" ry="42" fill="#5a1720"/>';
    $glow = static fn($d) => "<g fill=\"none\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><path d=\"$d\" stroke=\"#ff8a2b\" stroke-width=\"11\"/><path d=\"$d\" stroke=\"#ffe0b0\" stroke-width=\"4\"/></g>";
    if (preg_match('~wound~i', $text)) {
        $label = 'Resistance wire wound around a ceramic work tube';
        $drawing = $tube . $glow(implode('', array_map(static fn($x) => "M$x 99q32 50 14 112", range(120, 530, 34))));
    } elseif (preg_match('~(rods|elements) (mounted|suspended) parallel~i', $text)) {
        $label = 'Straight heating elements parallel to the work tube, above and below it';
        $drawing = $glow('M110 42H540M110 268H540') . $tube . $glow('M110 72H540M110 238H540');
    } elseif (preg_match('~front and rear|both sides~i', $text)) {
        $label = 'Looped heating elements hanging on both sides of the work tube';
        $loops = static fn($y) => implode('', array_map(static fn($x) => "M$x 20V$y" . 'q0 18 18 18t18-18V20', range(110, 510, 80)));
        $drawing = $glow($loops(262)) . $tube . $glow($loops(64));
    } else {
        return '';
    }
    return "<figure class=\"tp-diagram\"><svg viewBox=\"0 0 640 300\" role=\"img\" aria-label=\"$label\"><defs><linearGradient id=\"tube\" x2=\"0\" y2=\"1\"><stop offset=\"0\" stop-color=\"#b9ab95\"/><stop offset=\".35\" stop-color=\"#fff3df\"/><stop offset=\"1\" stop-color=\"#8f8371\"/></linearGradient></defs>$drawing</svg></figure>";
}

// ---- Category and product pages ------------------------------------------

// The drawing for the blue card, by category page.
function ca_drawing(string $slug): string
{
    return 'assets/images/drawings/' . match ($slug) {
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
}

function ca_photo(string $src): string
{
    $cutout = ET_CUT . basename($src);
    return is_file(__DIR__ . "/../../$cutout") ? $cutout : $src;
}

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
