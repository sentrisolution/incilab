<?php
defined('ROOT') || exit;
/** @var array $team */
$heroTitle = t('team'); $heroKicker = t('team_kicker'); $heroText = t('team_title'); $crumbs = [t('about') => null, t('team') => null];
require ROOT . '/templates/partials/page-hero.php';
?>
<section class="section">
  <div class="container">
    <div class="team-grid">
      <?php foreach ($team as $m) require ROOT . '/templates/partials/member-card.php'; ?>
    </div>
  </div>
</section>
