<?php
// How the Industrial Ovens page draws its sections. The wording comes from industrial-heating-ovens.php.
return [
    0 => static function (array $section): void {
        $photos = ['general-purpose-incubators', 'general-purpose-incubators', 'general-purpose-oven', 'high-temperature-ovens', 'heavy-duty-ovens', 'minimum-free-space-oven-iso', 'air-re-circulating-furnaces'];
        $s = et_split($section[1]);
        $table = $s['tables'][0]; ?>
    <section class="tp-night">
      <div class="container">
        <h2><?= $section[0] ?></h2>
        <p><?= $s['p'][0] ?></p>
        <table class="tp-heatlist">
          <?= et_thead($table['head']) ?>

          <tbody>
<?php foreach ($table['rows'] as $i => $row): preg_match_all('~\d+~', $row[1], $m); // the bar is as long as the highest temperature ?>
            <tr>
              <th scope="row"><?= $row[0] ?></th>
              <td><?= preg_replace('~ (\(.*\))$~', ' <small>$1</small>', $row[1]) ?><i style="--t:<?= round(max($m[0]) / 7.5) ?>%"></i></td>
              <td><div class="tp-cell"><?= et_thumb($photos[$i]) ?><b><?= $row[2] ?></b></div></td>
            </tr>
<?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </section>
<?php },
    1 => static function (array $section): void { ?>
    <section>
      <div class="container tp-half">
        <div>
          <h2><?= $section[0] ?></h2>
          <?= $section[1] ?>

        </div>
        <figure class="tp-diagram">
        <svg viewBox="0 0 640 400" role="img" aria-label="An Elite Thermal BAF fan oven seen from above. A fan at the rear pushes air through ducts on each side, past the heating elements. The hot air enters the chamber at the front, flows over the load and returns to the fan.">
          <defs>
            <linearGradient id="air" x1="0" y1="1" x2="0" y2="0"><stop offset="0" stop-color="#ff8a2b"/><stop offset="1" stop-color="#8e1420"/></linearGradient>
            <marker id="tip" viewBox="0 0 10 10" refX="7" refY="5" markerWidth="4.5" markerHeight="4.5" orient="auto"><path d="M0 0 10 5 0 10z" fill="#fff3df"/></marker>
          </defs>
          <rect x="70" y="20" width="500" height="336" rx="8" fill="#26345a" stroke="#4d5f8d" stroke-width="2"/>
          <rect x="70" y="356" width="500" height="22" rx="4" fill="#4d5f8d"/>
          <rect x="96" y="44" width="448" height="300" rx="4" fill="url(#air)" fill-opacity=".9"/>
          <path d="M190 292V112h84M450 292V112h-84" fill="none" stroke="#26345a" stroke-width="12"/>
          <path d="M143 128l-22 12 44 18-44 18 44 18-44 18 44 18-44 18 22 10M497 128l-22 12 44 18-44 18 44 18-44 18 44 18-44 18 22 10" fill="none" stroke="#ffd9a0" stroke-width="5" stroke-linejoin="round"/>
          <circle cx="320" cy="84" r="31" fill="#101a33"/>
          <path d="M320 84c-4-14 2-24 12-25 3 10-2 20-12 25ZM320 84c14-4 24 2 25 12-10 3-20-2-25-12ZM320 84c4 14-2 24-12 25-3-10 2-20 12-25ZM320 84c-14 4-24-2-25-12 10-3 20 2 25 12Z" fill="#fff3df"/>
          <rect x="262" y="176" width="116" height="84" rx="4" fill="#101a33"/>
          <path d="M282 176v84M302 176v84M322 176v84M342 176v84M362 176v84" stroke="#4d5f8d" stroke-width="3"/>
          <g fill="none" stroke="#fff3df" stroke-width="5" marker-end="url(#tip)">
            <path d="M278 74H156q-13 0-13 13v22"/><path d="M362 74h122q13 0 13 13v22"/>
            <path d="M143 276v32q0 12 12 12h74"/><path d="M497 276v32q0 12-12 12h-74"/>
            <path d="M232 296V160q0-14 14-14h34"/><path d="M408 296V160q0-14-14-14h-34"/>
            <path d="M320 318v-44"/><path d="M320 164v-38"/>
          </g>
        </svg>
        </figure>
      </div>
    </section>
<?php },
    2 => static function (array $section): void {
        $s = et_split($section[1]); ?>
    <section class="tp-tint">
      <div class="container">
        <h2><?= $section[0] ?></h2>
        <div class="tp-versus tp-versus--text">
          <article><?= et_cutout('high-temperature-ovens', 'BAF high temperature oven with the door open') ?><p><?= $s['p'][0] ?></p></article>
          <article><?= et_cutout('air-re-circulating-furnaces', 'BAF7 air recirculating furnace') ?><p><?= $s['p'][1] ?></p></article>
        </div>
      </div>
    </section>
<?php },
    4 => static function (array $section): void { ?>
    <section>
      <div class="container">
        <h2><?= $section[0] ?></h2>
        <div class="tp-duo"><?= et_cutout('general-purpose-oven', 'General purpose laboratory oven') ?><?= et_cutout('minimum-free-space-oven-iso', 'MFSO-ISO minimum free space oven') ?></div>
        <?= $section[1] ?>

      </div>
    </section>
<?php },
];
