<?php
defined('ROOT') || exit;
/** @var array $counts @var int $unread @var array $messages @var array $missing @var array $popular @var array $branchGaps @var array $commonGaps @var array $postGaps */
$labels = ['posts' => ['Xəbərlər', 'pen'], 'services' => ['Xidmət sahələri', 'flask'], 'team' => ['Mütəxəssislərimiz', 'users'], 'branches' => ['Filiallar', 'pin'], 'gallery' => ['Qalereya', 'camera']];
?>
<div class="cards">
  <a class="stat-card stat-card--accent" href="<?= e(admin_url('messages')) ?>"><?= icon('inbox') ?><div><b><?= $unread ?></b><span>Oxunmamış müraciət</span></div></a>
  <?php foreach ($counts as $k => $n): ?>
    <a class="stat-card" href="<?= e(admin_url('list', ['e' => $k])) ?>"><?= icon($labels[$k][1]) ?><div><b><?= $n ?></b><span><?= e($labels[$k][0]) ?></span></div></a>
  <?php endforeach; ?>
</div>

<div class="grid-2">
  <section class="panel">
    <div class="panel__head"><h2>Son müraciətlər</h2><a href="<?= e(admin_url('messages')) ?>">Hamısı</a></div>
    <?php if (!$messages): ?><p class="muted">Hələ müraciət yoxdur.</p><?php endif; ?>
    <ul class="msg-list">
      <?php foreach ($messages as $m): ?>
        <li class="<?= $m['is_read'] ? '' : 'is-unread' ?>"><a href="<?= e(admin_url('message', ['id' => $m['id']])) ?>">
          <b><?= e($m['name']) ?></b><span><?= e($m['phone'] ?: $m['email']) ?></span><small><?= e(date('d.m.Y H:i', strtotime($m['created_at']))) ?> · <?= e(strtoupper($m['lang'])) ?></small>
        </a></li>
      <?php endforeach; ?>
    </ul>
  </section>
  <section class="panel">
    <div class="panel__head"><h2>Tez keçidlər</h2></div>
    <div class="quick">
      <a href="<?= e(admin_url('edit', ['e' => 'posts'])) ?>"><?= icon('plus') ?>Yeni xəbər</a>
      <a href="<?= e(admin_url('edit', ['e' => 'gallery'])) ?>"><?= icon('camera') ?>Qalereyaya şəkil</a>
      <a href="<?= e(admin_url('settings')) ?>"><?= icon('settings') ?>Əlaqə məlumatları</a>
      <a href="<?= e(admin_url('list', ['e' => 'menu_items'])) ?>"><?= icon('menu') ?>Menyunu redaktə et</a>
      <a href="<?= e(admin_url('list', ['e' => 'slides'])) ?>"><?= icon('image') ?>Ana səhifə slayderi</a>
      <a href="<?= e(admin_url('translations')) ?>"><?= icon('translate') ?>İnterfeys mətnləri</a>
      <a href="<?= e(admin_url('edit', ['e' => 'team'])) ?>"><?= icon('users') ?>Yeni həkim</a>
    </div>
    <div class="panel__head" style="margin-top:22px"><h2>Analiz kataloqu</h2></div>
    <p class="muted">Mənbə: <b>test.incilab.az</b> · test sayı: <b><?= count($catalog['items']) ?></b> · son yenilənmə: <b><?= e($catalog['synced_at'] ? date('d.m.Y H:i', strtotime($catalog['synced_at'])) : 'heç vaxt') ?></b><br>
      <small>Saytdakı analiz axtarışı bu məlumatla işləyir. Kataloqda dəyişiklik edildikdən sonra yeniləyin (1-2 dəqiqə çəkir) və ya serverdə cron qurun: <code>php app/catalog_sync.php</code></small></p>
    <form method="post" action="<?= e(admin_url('catalog_sync')) ?>" onsubmit="this.querySelector('button').disabled=true;this.querySelector('button').textContent='Yenilənir...'">
      <?= csrf_field() ?><button class="btn btn--sm" type="submit"><?= icon('refresh') ?>Kataloqu indi yenilə</button>
    </form>
    <?php if ($postGaps): ?>
    <div class="panel__head" style="margin-top:22px"><h2>Elmi yazılarda çatışmayan məlumat</h2><a href="<?= e(admin_url('list', ['e' => 'posts'])) ?>">Xəbərlər</a></div>
    <ul class="muted">
      <?php foreach ($postGaps as $pg): ?><li><a href="<?= e(admin_url('edit', ['e' => 'posts', 'id' => $pg['id']])) ?>"><?= e(str_limit($pg['name'], 60)) ?></a>: <?= e(implode(', ', $pg['gaps'])) ?></li><?php endforeach; ?>
    </ul>
    <?php endif; ?>
    <?php if ($branchGaps || $commonGaps): ?>
    <div class="panel__head" style="margin-top:22px"><h2>Filiallarda təsdiqlənməli məlumat</h2><a href="<?= e(admin_url('list', ['e' => 'branches'])) ?>">Filiallar</a></div>
    <ul class="muted">
      <?php foreach ($branchGaps as $bg): ?><li><a href="<?= e(admin_url('edit', ['e' => 'branches', 'id' => $bg['id']])) ?>"><?= e($bg['name']) ?></a>: <?= e(implode(', ', $bg['gaps'])) ?></li><?php endforeach; ?>
      <?php if ($commonGaps): ?><li><a href="<?= e(admin_url('settings')) ?>">Parametrlər</a>: <?= e(implode(', ', $commonGaps)) ?></li><?php endif; ?>
    </ul>
    <?php endif; ?>
    <div class="panel__head" style="margin-top:22px"><h2>Tərcümə vəziyyəti (xəbərlər)</h2></div>
    <p class="muted">İngilis dilində tərcüməsi olmayan xəbər: <b><?= $missing['en'] ?></b> · Rus dilində: <b><?= $missing['ru'] ?></b><br><small>Tərcüməsi olmayan xəbərlər həmin dilin saytında göstərilmir.</small></p>
    <?php if ($popular): ?>
    <div class="panel__head" style="margin-top:22px"><h2>Ən çox oxunan</h2></div>
    <ol class="pop">
      <?php foreach ($popular as $pp): ?><li><a href="<?= e(admin_url('edit', ['e' => 'posts', 'id' => $pp['id']])) ?>"><?= e(str_limit($pp['title_az'], 70)) ?></a><span><?= (int)$pp['views'] ?></span></li><?php endforeach; ?>
    </ol>
    <?php endif; ?>
  </section>
</div>
