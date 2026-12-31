<?php
// How the Thermal Analysers page draws its sections. The wording comes from advanced-thermal-analyzers.php.
return [
    0 => static function (array $section): void {
        $photos = [['thermo-gravimetric-analyser-et250'], ['thermo-gravimetric-analyser'], ['thermo-gravimetric-analyser-et250', 'thermo-gravimetric-analyser'], ['ash-fusion-determinators'], ['ash-fusion-determinator-eatc17'], ['multi-tube-furnace']];
        $table = et_split($section[1])['tables'][0]; ?>
    <section>
      <div class="container">
        <h2><?= $section[0] ?></h2>
        <table class="tp-models">
          <?= et_thead($table['head']) ?>

          <tbody>
<?php foreach ($table['rows'] as $i => $row): ?>
            <tr>
              <th scope="row"><div class="tp-cell"><?= et_thumb(...$photos[$i]) ?><span><?= $row[0] ?></span></div></th>
              <td data-label="<?= et_label($table['head'][1]) ?>"><?= preg_replace('~ (\(.*\))$~', ' <small>$1</small>', $row[1]) ?></td>
              <td data-label="<?= et_label($table['head'][2]) ?>"><?= $row[2] ?></td>
              <td data-label="<?= et_label($table['head'][3]) ?>"><?= $row[3] ?></td>
            </tr>
<?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </section>
<?php },
    1 => static function (array $section): void {
        $s = et_split($section[1]);
        $table = $s['tables'][0]; ?>
    <section class="tp-night">
      <div class="container">
        <h2><?= $section[0] ?></h2>
        <p><?= $s['p'][0] ?></p>
        <table class="tp-heatlist tp-heatlist--tests">
          <?= et_thead($table['head']) ?>

          <tbody>
<?php foreach ($table['rows'] as $row): $photo = str_starts_with($row[1], 'Thermo') ? 'thermo-gravimetric-analyser' : (str_starts_with($row[1], 'Ash') ? 'ash-fusion-determinators' : 'multi-tube-furnace'); ?>
            <tr>
              <th scope="row"><?= $row[0] ?></th>
              <td><div class="tp-cell"><?= et_thumb($photo) ?><span><?= $row[1] ?></span></div></td>
              <td data-label="<?= et_label($table['head'][2]) ?>"><b><?= $row[2] ?></b></td>
            </tr>
<?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </section>
<?php },
];
