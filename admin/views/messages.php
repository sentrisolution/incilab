<?php
defined('ROOT') || exit;
/** @var array $rows @var int $total @var int $p @var int $pages */
?>
<div class="toolbar">
  <span class="muted"><?= $total ?> müraciət</span>
  <a class="btn btn--line" href="<?= e(admin_url('messages', ['export' => 1])) ?>"><?= icon('download') ?>Excel (CSV) yüklə</a>
</div>
<form method="post" class="panel panel--flush">
  <?= csrf_field() ?>
  <div class="table-wrap">
  <table class="table">
    <thead><tr><th class="w-check"><input type="checkbox" class="js-check-all"></th><th>AD</th><th>ƏLAQƏ</th><th>MÖVZU / MESAJ</th><th>DİL</th><th>TARİX</th></tr></thead>
    <tbody>
      <?php if (!$rows): ?><tr><td colspan="6" class="empty">Hələ müraciət yoxdur.</td></tr><?php endif; ?>
      <?php foreach ($rows as $m): $u = admin_url('message', ['id' => $m['id']]); ?>
        <tr class="<?= $m['is_read'] ? '' : 'is-unread' ?>">
          <td><input type="checkbox" name="ids[]" value="<?= (int)$m['id'] ?>"></td>
          <td><a class="cell-link" href="<?= e($u) ?>"><?= e($m['name']) ?></a></td>
          <td><?= e($m['phone']) ?><br><small class="muted"><?= e($m['email']) ?></small></td>
          <td><a href="<?= e($u) ?>"><b><?= e($m['subject']) ?></b> <span class="muted"><?= e(str_limit((string)$m['message'], 80)) ?></span></a></td>
          <td><span class="badge"><?= e(strtoupper($m['lang'])) ?></span></td>
          <td class="nowrap"><?= e(date('d.m.Y H:i', strtotime($m['created_at']))) ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
  </div>
  <div class="table-foot">
    <select name="bulk"><option value="">Seçilənlərlə...</option><option value="read">Oxunmuş et</option><option value="unread">Oxunmamış et</option><option value="delete">Sil</option></select>
    <button class="btn btn--sm btn--line" type="submit" data-confirm-bulk>Tətbiq et</button>
    <?php if ($pages > 1): ?><div class="pager"><?php for ($i = 1; $i <= $pages; $i++): ?><a class="<?= $i === $p ? 'is-active' : '' ?>" href="<?= e(admin_url('messages', ['p' => $i])) ?>"><?= $i ?></a><?php endfor; ?></div><?php endif; ?>
  </div>
</form>
