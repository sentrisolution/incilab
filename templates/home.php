<?php
defined('ROOT') || exit;
/** @var array $slides @var array $quicklinks @var array $features @var array $services @var array $team @var array $gallery @var array $testimonials @var array $partners @var array $posts */
$on = fn(string $k) => setting($k, false, '1') === '1';
$stats = [];
for ($i = 1; $i <= 4; $i++) {
    if (setting("stat{$i}_value") !== '') $stats[] = [setting("stat{$i}_value"), setting("stat{$i}_label", true)];
}
$vid = setting('show_video') === '1' ? youtube_id(setting('video_url')) : '';
$aboutPage = DB::row("SELECT * FROM pages WHERE template = 'about' AND status = 1 ORDER BY sort, id LIMIT 1");
?>

<!-- MANŞET: dəyişən şəkillər -->
<section class="hero">
  <div class="hero__slides" data-slider aria-roledescription="carousel">
    <?php foreach ($slides as $k => $s): ?>
      <div class="hero__slide<?= $k === 0 ? ' is-active' : '' ?>" role="group" aria-roledescription="slide" aria-label="<?= $k + 1 ?>/<?= count($slides) ?>">
        <?php if ($s['image']): ?><img class="hero__bg" src="<?= e(media_url($s['image'])) ?>" alt="" <?= $k === 0 ? 'fetchpriority="high"' : 'loading="lazy"' ?>><?php endif; ?>
      </div>
    <?php endforeach; ?>
  </div>
  <div class="container hero__in">
    <div class="hero__texts">
      <?php foreach ($slides as $k => $s): ?>
        <div class="hero__text<?= $k === 0 ? ' is-active' : '' ?>" data-slide-text="<?= $k ?>">
          <?php if (tr($s, 'kicker')): ?><span class="kicker kicker--light"><?= e(up(tr($s, 'kicker'))) ?></span><?php endif; ?>
          <?php if ($k === 0): ?><h1><?= e(tr($s, 'title')) ?></h1><?php else: ?><h2 class="h1"><?= e(tr($s, 'title')) ?></h2><?php endif; ?>
          <?php if (tr($s, 'subtitle')): ?><p><?= e(tr($s, 'subtitle')) ?></p><?php endif; ?>
          <?php if (tr($s, 'button_text')): $bh = resolve_link($s['button_link']); ?>
            <div class="hero__btns"><a class="btn btn--white btn--lg" href="<?= e($bh) ?>"<?= is_external($bh) ? ' target="_blank" rel="noopener"' : '' ?>><?= e(tr($s, 'button_text')) ?><?= icon('arrow-right') ?></a></div>
          <?php endif; ?>
        </div>
      <?php endforeach; ?>
      <?php if (count($slides) > 1): ?>
      <div class="hero__ctrl">
        <button type="button" class="hero__arrow" data-slide="prev" aria-label="<?= e(t('prev')) ?>"><?= icon('arrow-left') ?></button>
        <div class="hero__dots"><?php foreach ($slides as $k => $s): ?><button type="button" class="<?= $k === 0 ? 'is-active' : '' ?>" aria-label="<?= $k + 1 ?>"></button><?php endforeach; ?></div>
        <button type="button" class="hero__arrow" data-slide="next" aria-label="<?= e(t('next')) ?>"><?= icon('arrow-right') ?></button>
      </div>
      <?php endif; ?>
    </div>
  </div>
</section>

<!-- SÜRƏTLİ KEÇİDLƏR -->
<?php if ($quicklinks && $on('show_quicklinks')): ?>
<section class="qlinks">
  <div class="container qlinks__grid">
    <?php foreach ($quicklinks as $q): $qh = resolve_link($q['link']); ?>
      <a class="qlink reveal" href="<?= e($qh) ?>"<?= ($q['new_tab'] || is_external($qh)) ? ' target="_blank" rel="noopener"' : '' ?>>
        <span class="qlink__icon"><?= icon($q['icon'] ?: 'check-circle') ?></span>
        <span><b><?= e(tr($q, 'title')) ?></b><?php if (tr($q, 'text')): ?><small><?= e(tr($q, 'text')) ?></small><?php endif; ?></span>
        <?= icon('arrow-right', 'ic qlink__arrow') ?>
      </a>
    <?php endforeach; ?>
  </div>
</section>
<?php endif; ?>

<!-- XİDMƏT SAHƏLƏRİ -->
<?php if ($services && $on('show_services')): ?>
<section class="section services-sec">
  <div class="container">
    <div class="sec-head sec-head--split">
      <div>
        <span class="kicker"><?= e(up(setting('services_kicker', true, t('services_kicker')))) ?></span>
        <h2><?= e(setting('services_title', true, t('services_title'))) ?></h2>
        <?php if (setting('services_text', true)): ?><p class="sec-head__text"><?= e(setting('services_text', true)) ?></p><?php endif; ?>
      </div>
      <a class="btn btn--line" href="<?= e(url('services')) ?>"><?= e(t('view_all')) ?><?= icon('arrow-right') ?></a>
    </div>
    <div class="svc-grid">
      <?php foreach ($services as $s) require ROOT . '/templates/partials/service-card.php'; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- HAQQIMIZDA + STATİSTİKA -->
<?php if ($on('show_about')): ?>
<section class="section section--soft about">
  <div class="container about__grid">
    <div class="about__media reveal">
      <?php if (setting('about_image')): ?><img src="<?= e(media_url(setting('about_image'))) ?>" alt="<?= e(setting('site_name', true)) ?>" loading="lazy"><?php endif; ?>
      <?php if (setting('about_badge_value')): ?>
      <div class="about__badge"><b><?= e(setting('about_badge_value')) ?></b><span><?= e(setting('about_badge_label', true)) ?></span></div>
      <?php endif; ?>
    </div>
    <div class="about__text reveal">
      <span class="kicker"><?= e(up(setting('about_kicker', true, t('about')))) ?></span>
      <h2><?= e(setting('about_title', true)) ?></h2>
      <p class="lead"><?= nl2br(e(setting('about_text', true))) ?></p>
      <?php $pts = lines_to_array(setting('about_points', true)); if ($pts): ?>
      <ul class="checks checks--2">
        <?php foreach ($pts as $pt): ?><li><?= icon('check') ?><?= e($pt) ?></li><?php endforeach; ?>
      </ul>
      <?php endif; ?>
      <div class="btn-row">
        <?php if ($aboutPage): ?><a class="btn btn--primary" href="<?= e(page_url($aboutPage)) ?>"><?= e(t('read_more')) ?><?= icon('arrow-right') ?></a><?php endif; ?>
        <?php if (setting('hotline')): ?><a class="phone-link" href="<?= e(tel_href(setting('hotline'))) ?>"><span><?= icon('phone') ?></span><small><?= e(t('hotline')) ?></small><b><?= e(setting('hotline')) ?></b></a><?php endif; ?>
      </div>
    </div>
  </div>
  <?php if ($stats): ?>
  <div class="container">
    <div class="stats reveal">
      <?php foreach ($stats as [$v, $lbl]): ?>
        <div class="stat"><b data-count="<?= e($v) ?>"><?= e($v) ?></b><span><?= e($lbl) ?></span></div>
      <?php endforeach; ?>
    </div>
  </div>
  <?php endif; ?>
</section>
<?php endif; ?>

<!-- KOMANDAMIZ -->
<?php if ($team && $on('show_team')): ?>
<section class="section section--soft">
  <div class="container">
    <div class="sec-head sec-head--split">
      <div>
        <span class="kicker"><?= e(up(t('team_kicker'))) ?></span>
        <h2><?= e(t('team_title')) ?></h2>
      </div>
      <a class="btn btn--line" href="<?= e(url('team')) ?>"><?= e(t('view_all')) ?><?= icon('arrow-right') ?></a>
    </div>
    <div class="team-grid">
      <?php foreach ($team as $m) require ROOT . '/templates/partials/member-card.php'; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- SON YENİLİKLƏR -->
<?php if ($posts && $on('show_blog')): ?>
<section class="section">
  <div class="container">
    <div class="sec-head sec-head--split">
      <div>
        <span class="kicker"><?= e(up(t('blog_kicker'))) ?></span>
        <h2><?= e(t('blog_title')) ?></h2>
      </div>
      <a class="btn btn--line" href="<?= e(url('blog')) ?>"><?= e(t('view_all')) ?><?= icon('arrow-right') ?></a>
    </div>
    <div class="post-grid post-grid--4">
      <?php foreach ($posts as $p) require ROOT . '/templates/partials/post-card.php'; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- LABORATORİYAMIZ: üstünlüklər + fotolar -->
<?php if (($features || $gallery) && $on('show_lab')): ?>
<section class="section section--brand lab-sec">
  <div class="container">
    <div class="sec-head sec-head--center">
      <span class="kicker kicker--light"><?= e(up(setting('lab_kicker', true, t('why_us_kicker')))) ?></span>
      <h2><?= e(setting('lab_title', true, t('why_us_title'))) ?></h2>
      <?php if (setting('lab_text', true)): ?><p class="sec-head__text"><?= e(setting('lab_text', true)) ?></p><?php endif; ?>
    </div>
    <?php if ($features): ?>
    <div class="features">
      <?php foreach ($features as $f): ?>
        <div class="feature reveal">
          <span class="feature__icon"><?= icon($f['icon'] ?: 'shield') ?></span>
          <h3><?= e(tr($f, 'title')) ?></h3>
          <?php if (tr($f, 'text')): ?><p><?= e(tr($f, 'text')) ?></p><?php endif; ?>
        </div>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
    <?php if ($gallery): ?>
    <div class="lab-photos">
      <?php foreach ($gallery as $i => $g): ?>
        <a class="lab-photo lab-photo--<?= $i + 1 ?> reveal" href="<?= e(media_url($g['image'])) ?>" data-lightbox="lab">
          <img src="<?= e(media_url($g['image'])) ?>" alt="<?= e(tr($g, 'caption')) ?>" loading="lazy">
          <?php if (tr($g, 'caption')): ?><span><?= e(tr($g, 'caption')) ?></span><?php endif; ?>
        </a>
      <?php endforeach; ?>
    </div>
    <div class="center"><a class="btn btn--outline-light" href="<?= e(url('gallery')) ?>"><?= e(t('gallery')) ?><?= icon('arrow-right') ?></a></div>
    <?php endif; ?>
  </div>
</section>
<?php endif; ?>

<!-- VİDEO -->
<?php if ($vid): ?>
<section class="section section--soft video-sec">
  <div class="container">
    <div class="sec-head sec-head--center">
      <span class="kicker"><?= e(up(setting('site_name', true))) ?></span>
      <h2><?= e(t('video_title')) ?></h2>
    </div>
    <div class="video reveal" data-yt="<?= e($vid) ?>">
      <img src="https://i.ytimg.com/vi/<?= e($vid) ?>/maxresdefault.jpg" alt="<?= e(t('video_title')) ?>" loading="lazy">
      <button class="video__play" type="button" aria-label="Play"><?= icon('play') ?></button>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- RƏYLƏR -->
<?php if ($testimonials && $on('show_testimonials')): ?>
<section class="section testi-sec">
  <div class="container">
    <div class="sec-head sec-head--split">
      <div>
        <span class="kicker"><?= e(up(t('testimonials_kicker'))) ?></span>
        <h2><?= e(t('testimonials_title')) ?></h2>
      </div>
      <div class="carousel-nav">
        <button type="button" class="icon-btn icon-btn--line" data-carousel-prev="testi" aria-label="<?= e(t('prev')) ?>"><?= icon('arrow-left') ?></button>
        <button type="button" class="icon-btn icon-btn--line" data-carousel-next="testi" aria-label="<?= e(t('next')) ?>"><?= icon('arrow-right') ?></button>
      </div>
    </div>
    <div class="testi-track" data-carousel="testi">
      <?php foreach ($testimonials as $tm): ?>
        <figure class="testi">
          <span class="testi__q"><?= icon('quote') ?></span>
          <blockquote><?= e(tr($tm, 'text')) ?></blockquote>
          <figcaption>
            <span class="testi__avatar"><?php if ($tm['logo']): ?><img src="<?= e(media_url($tm['logo'])) ?>" alt="" loading="lazy"><?php else: ?><?= e(mb_substr($tm['name'], 0, 1)) ?><?php endif; ?></span>
            <span><b><?= e($tm['name']) ?></b><small><?= e(tr($tm, 'role') ?: t('client')) ?></small></span>
          </figcaption>
        </figure>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- TƏRƏFDAŞLAR -->
<?php if ($partners): ?>
<section class="partners-sec">
  <div class="container"><h2 class="partners-sec__title"><?= e(up(t('partners_title'))) ?></h2></div>
  <div class="marquee" aria-label="<?= e(t('partners')) ?>">
    <div class="marquee__track">
      <?php for ($rep = 0; $rep < 2; $rep++): foreach ($partners as $pt): ?>
        <span class="marquee__item"<?= $rep ? ' aria-hidden="true"' : '' ?>><img src="<?= e(media_url($pt['logo'])) ?>" alt="<?= $rep ? '' : e($pt['name']) ?>" loading="lazy"></span>
      <?php endforeach; endfor; ?>
    </div>
  </div>
</section>
<?php endif; ?>
