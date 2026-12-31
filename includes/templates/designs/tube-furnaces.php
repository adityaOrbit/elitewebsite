<?php
// How the Tube Furnaces page draws its sections. The wording comes from tube-furnaces.php.
$icons = [ // one for each process, in the page's order
    '<path d="M5 41h38M7 35l8-22h8c6 0 8 19 19 22"/>',
    '<circle cx="17" cy="17" r="9"/><circle cx="32" cy="19" r="7"/><circle cx="22" cy="33" r="8"/><circle cx="36" cy="33" r="6"/>',
    '<path d="M8 32h32l-5 11H13zM16 26c-4-5 4-8 0-14M24 26c-4-5 4-8 0-18M32 26c-4-5 4-8 0-14"/>',
    '<path d="M6 36h36M6 42h36M6 12h26m-5-5 5 5-5 5M6 23h36m-5-5 5 5-5 5"/>',
    '<path d="M6 22h36v20H6zM14 5v24m-4-4 4 4 4-4M24 5v30m-4-4 4 4 4-4M34 5v24m-4-4 4 4 4-4"/>',
    '<path d="M24 5c2 9 12 13 12 24a12 12 0 0 1-24 0c0-6 4-9 6-13 2 3 3 4 4 6 2-5 2-11 2-17ZM10 44h28"/>',
    '<path d="M5 41h38M7 35l8-22h14l3 22h10"/>',
];

return [
    0 => static function (array $section): void {
        $s = et_split($section[1]);
        $photos = ['single-zone-tube-furnaces', 'multi-zone-tube-furnaces', 'split-tube-furnaces', 'vacuum-tube-furnaces', 'multi-position-tube-furnace'];
        $links = ['precision-single-zone-tube-furnaces', 'advanced-multi-zone-tube-furnaces', 'high-performance-split-tube-furnaces', 'advanced-vacuum-tube-furnaces', 'versatile-multi-position-tube-furnace']; ?>
    <section>
      <div class="container">
        <h2><?= $section[0] ?></h2>
        <p><?= $s['p'][0] ?></p>
        <ul class="tp-types">
          <li class="tp-types__head"><strong><?= $s['tables'][0]['head'][0] ?></strong><span><?= $s['tables'][0]['head'][1] ?></span></li>
<?php foreach ($s['tables'][0]['rows'] as $i => $row): ?>
          <li><a href="<?= $links[$i] ?>"><?= et_cutout($photos[$i]) ?><strong><?= $row[0] ?></strong><span><?= $row[1] ?></span></a></li>
<?php endforeach; ?>
        </ul>
      </div>
    </section>
<?php },
    1 => static function (array $section): void { ?>
    <section class="tp-tint">
      <div class="container tp-half">
        <div>
          <h2><?= $section[0] ?></h2>
          <?= $section[1] ?>

        </div>
        <figure class="tp-diagram">
        <svg viewBox="0 0 640 410" role="img" aria-label="Cross-section of a tube furnace: a work tube runs through the centre, with heating elements and insulation around it. The sample sits in the uniform zone in the middle of the tube.">
          <defs><radialGradient id="hot" cx=".5" cy=".5" r=".6"><stop offset="0" stop-color="#ffd9a0"/><stop offset=".35" stop-color="#ff8a2b"/><stop offset="1" stop-color="#8e1420"/></radialGradient></defs>
          <rect x="100" y="86" width="440" height="228" rx="8" fill="#26345a" stroke="#4d5f8d" stroke-width="2"/>
          <rect x="128" y="128" width="384" height="144" rx="4" fill="url(#hot)"/>
          <rect x="36" y="170" width="568" height="60" fill="#fff3df" fill-opacity=".28" stroke="#fff3df" stroke-width="3"/>
          <?php foreach (range(152, 488, 48) as $x): ?><circle cx="<?= $x ?>" cy="142" r="9" fill="#fff3df"/><circle cx="<?= $x ?>" cy="258" r="9" fill="#fff3df"/><?php endforeach; ?>

          <path d="M284 206h72l-9 17h-54z" fill="#101a33"/><path d="M292 206q28-17 56 0z" fill="#101a33"/>
          <path d="M224 170v184M416 170v184" stroke="#fff" stroke-width="2" stroke-dasharray="6 6"/>
          <path d="M464 52v112" stroke="#101a33" stroke-width="8"/><path d="M464 52v112" stroke="#fff" stroke-width="4"/>
          <path d="M200 52v80M116 296v48M572 232v112" stroke="#b9c4dc" stroke-width="2"/>
          <g fill="#fff" font-size="21" font-weight="600" text-anchor="middle"><text x="200" y="40">Heating elements</text><text x="464" y="40">Thermocouple</text><text x="100" y="370">Insulation</text><text x="320" y="352">Sample in the</text><text x="320" y="378">uniform zone</text><text x="556" y="370">Work tube</text></g>
        </svg>
        </figure>
      </div>
    </section>
<?php },
    2 => static function (array $section): void {
        $s = et_split($section[1]); ?>
    <section class="tp-night">
      <div class="container">
        <h2><?= $section[0] ?></h2>
        <p><?= $s['p'][0] ?></p>
        <p><?= $s['p'][1] ?></p>
        <ol class="tp-temps">
<?php foreach ($s['tables'][0]['rows'] as $row): ?>
          <li>
            <dl>
<?php foreach ($row as $i => $cell): ?>
              <div<?= $i === 0 ? ' class="tp-temp"' : '' ?>><dt><?= $s['tables'][0]['head'][$i] ?></dt><dd><?= $cell ?></dd></div>
<?php endforeach; ?>
            </dl>
          </li>
<?php endforeach; ?>
        </ol>
        <p class="tp-after"><?= $s['p'][2] ?></p>
      </div>
    </section>
<?php },
    3 => static function (array $section): void {
        $s = et_split($section[1]);
        $table = $s['tables'][0]; ?>
    <section>
      <div class="container">
        <h2><?= $section[0] ?></h2>
        <p><?= $s['p'][0] ?></p>
        <div class="tp-photo">
          <div class="tp-crop"><?= et_cutout('tube-furnaces-options-and-accessories', 'Ceramic work tubes in several sizes') ?></div>
          <div><p><?= $s['p'][1] ?></p><p><?= $s['p'][2] ?></p></div>
        </div>
        <table class="tp-tubes">
          <?= et_thead($table['head']) ?>

          <tbody>
<?php foreach ($table['rows'] as $row): ?>
            <tr><th scope="row"><?= array_shift($row) ?></th><?php foreach ($row as $i => $cell): ?><td data-label="<?= et_label($table['head'][$i + 1]) ?>"<?= str_contains($cell, '&deg;') ? '' : ' class="tp-none"' ?>><?= preg_replace('~^(\d+&deg;C) (.+)$~', '$1 <small>$2</small>', $cell) ?></td><?php endforeach; ?></tr>
<?php endforeach; ?>
          </tbody>
        </table>
        <div class="tp-photo tp-photo--right">
          <div class="tp-crop"><?= et_cutout('triple-flange-gas-tight-end-seals', 'Gas-tight end seal on a work tube') ?></div>
          <div><p><?= $s['p'][3] ?></p></div>
        </div>
      </div>
    </section>
<?php },
    4 => static function (array $section): void {
        $s = et_split($section[1]);
        [$horizontal, $vertical, $rest] = preg_split('~(?<=\.) (?=[A-Z])~', $s['p'][0], 3); ?>
    <section class="tp-tint">
      <div class="container">
        <h2><?= $section[0] ?></h2>
        <div class="tp-versus">
          <article><?= et_cutout('single-zone-tube-furnaces-tsh-15', 'Horizontal tube furnace') ?><p><?= $horizontal ?></p></article>
          <article><?= et_cutout('single-zone-tube-furnaces-tsv-15', 'Vertical tube furnace with a separate control console') ?><p><?= $vertical ?></p></article>
        </div>
        <div class="tp-after"><p><?= $rest ?></p><p><?= $s['p'][1] ?></p></div>
      </div>
    </section>
<?php },
    5 => static function (array $section): void {
        et_section($section[0], $section[1]);
    },
    6 => static function (array $section) use ($icons): void {
        [$processes, $uses] = explode('<h3>', $section[1], 2);
        $s = et_split($processes); ?>
    <section class="tp-tint">
      <div class="container">
        <ul class="tp-processes">
          <li><h2><?= $section[0] ?></h2><p><?= $s['p'][0] ?></p></li>
<?php foreach ($s['li'] as $i => $text): ?>
          <li><svg viewBox="0 0 48 48" aria-hidden="true"><?= $icons[$i] ?? '' ?></svg><p><?= $text ?></p></li>
<?php endforeach; ?>
        </ul>
      </div>
    </section>
    <section>
      <div class="container"><h3 class="tp-h2"><?= $uses ?></div>
    </section>
<?php },
];
