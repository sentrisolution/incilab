<?php
defined('ROOT') || exit;
$heroTitle = t('appt_title'); $heroKicker = t('appt_kicker'); $heroText = t('appt_text'); $crumbs = [t('appointment') => null];
require ROOT . '/templates/partials/page-hero.php';
$apptPreset = (string)($_GET['s'] ?? '');
?>
<section class="section">
  <div class="container with-aside">
    <div class="panel-card reveal">
      <?php $apptId = 'page'; require ROOT . '/templates/partials/appointment-form.php'; ?>
    </div>
    <aside class="aside"><?php require ROOT . '/templates/partials/aside-contact.php'; ?></aside>
  </div>
</section>
