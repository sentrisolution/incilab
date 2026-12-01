<?php
defined('ROOT') || exit;
/** @var array $defaults @var array $overrides */
?>
<div class="toolbar">
  <div class="search"><?= icon('search') ?><input type="search" id="trFilter" placeholder="Mətnlər arasında axtar..."></div>
  <span class="muted">Boş saxlanılan və ya standartla eyni olan dəyərlər standart mətnə qayıdır.</span>
</div>
<form method="post" class="panel panel--flush">
  <?= csrf_field() ?>
  <div class="table-wrap">
  <table class="table table--tr" id="trTable">
    <thead><tr><th>AÇAR</th><?php foreach (LANGS as $l => $n): ?><th><?= e($n) ?></th><?php endforeach; ?></tr></thead>
    <tbody>
      <?php foreach ($trGroups as $gName => $gKeys): ?>
        <tr class="tr-group"><td colspan="<?= count(LANGS) + 1 ?>"><?= e($gName) ?></td></tr>
      <?php foreach ($gKeys as $k): $vals = $defaults[$k] ?? null; if (!$vals) continue; ?>
        <tr>
          <td><code><?= e($k) ?></code><br><small class="muted"><?= e($vals['az']) ?></small></td>
          <?php foreach (array_keys(LANGS) as $l): $cur = ($overrides[$k][$l] ?? '') !== '' ? $overrides[$k][$l] : ($vals[$l] ?? ''); ?>
            <td><textarea name="tr[<?= e($k) ?>][<?= $l ?>]" rows="<?= mb_strlen($cur) > 60 ? 3 : 1 ?>" class="<?= ($overrides[$k][$l] ?? '') !== '' ? 'is-custom' : '' ?>"><?= e($cur) ?></textarea></td>
          <?php endforeach; ?>
        </tr>
      <?php endforeach; endforeach; ?>
    </tbody>
  </table>
  </div>
  <div class="savebar"><button class="btn btn--primary" type="submit"><?= icon('check') ?>Yadda saxla</button></div>
</form>
