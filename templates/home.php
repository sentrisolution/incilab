<?php
defined('ROOT') || exit;
/** @var array $slides @var array $quicklinks @var array $features @var array $services @var array $team @var array $gallery @var array $testimonials @var array $partners @var array $posts */
$on = fn(string $k) => setting($k, false, '1') === '1';
$stats = site_stats();
$vid = setting('show_video') === '1' ? youtube_id(setting('video_url')) : '';
$aboutPage = DB::row("SELECT * FROM pages WHERE template = 'about' AND status = 1 ORDER BY sort, id LIMIT 1");
?>

<!-- MANŞET: dəyişən şəkillər + sabit əməliyyat paneli -->
<section class="hero" aria-label="<?= e(setting('site_name', true)) ?>">
  <div class="hero__slides" data-slider aria-roledescription="carousel" aria-label="<?= e(t('banner')) ?>">
    <?php foreach ($slides as $k => $s): ?>
      <div class="hero__slide<?= $k === 0 ? ' is-active' : '' ?>" role="group" aria-roledescription="slide" aria-label="<?= $k + 1 ?>/<?= count($slides) ?>">
        <?php if ($s['image']): ?><picture><?php if ($av = img_avif($s['image'])): ?><source type="image/avif" srcset="<?= e($av) ?>"><?php endif; ?><img class="hero__bg" src="<?= e(img_src($s['image'])) ?>" alt="" width="1600" height="900" <?= $k === 0 ? 'fetchpriority="high"' : 'loading="lazy" decoding="async"' ?>></picture><?php endif; ?>
      </div>
    <?php endforeach; ?>
  </div>
  <div class="container hero__in">
    <div class="hero__texts">
      <?php foreach ($slides as $k => $s): ?>
        <div class="hero__text<?= $k === 0 ? ' is-active' : '' ?>" data-slide-text="<?= $k ?>"<?= $k ? ' aria-hidden="true"' : '' ?>>
          <?php if (tr($s, 'kicker')): ?><span class="kicker kicker--light"><?= e(up(tr($s, 'kicker'))) ?></span><?php endif; ?>
          <?php if ($k === 0): ?><h1><?= e(tr($s, 'title')) ?></h1><?php else: ?><p class="h1"><?= e(tr($s, 'title')) ?></p><?php endif; ?>
          <?php if (tr($s, 'subtitle')): ?><p><?= link_services(tr($s, 'subtitle')) ?></p><?php endif; ?>
          <?php if (tr($s, 'button_text')): $bh = resolve_link($s['button_link']); ?>
            <div class="hero__btns"><a class="btn btn--outline-light" href="<?= e($bh) ?>"<?= is_external($bh) ? ' target="_blank" rel="noopener"' : '' ?><?= $k ? ' tabindex="-1"' : '' ?>><?= e(tr($s, 'button_text')) ?><?= icon('arrow-right') ?></a></div>
          <?php endif; ?>
        </div>
      <?php endforeach; ?>
      <?php if (count($slides) > 1): ?>
      <div class="hero__ctrl">
        <button type="button" class="hero__arrow" data-slide="prev" aria-label="<?= e(t('prev')) ?>"><?= icon('arrow-left') ?></button>
        <div class="hero__dots"><?php foreach ($slides as $k => $s): ?><button type="button" class="<?= $k === 0 ? 'is-active' : '' ?>" aria-label="<?= e(t('banner')) ?> <?= $k + 1 ?>"<?= $k === 0 ? ' aria-current="true"' : '' ?>></button><?php endforeach; ?></div>
        <button type="button" class="hero__arrow" data-slide="next" aria-label="<?= e(t('next')) ?>"><?= icon('arrow-right') ?></button>
        <button type="button" class="hero__arrow hero__pause" data-slide-pause aria-pressed="false" aria-label="<?= e(t('pause_banner')) ?>" data-label-play="<?= e(t('play_banner')) ?>" data-label-pause="<?= e(t('pause_banner')) ?>"><?= icon('pause') ?><?= icon('play', 'ic hero__play') ?></button>
      </div>
      <?php endif; ?>
    </div>
  </div>
  <!-- Sabit panel: banner dəyişəndə yerini dəyişmir -->
  <div class="container hero__panel-wrap">
    <div class="hero__panel">
      <div class="hero__search">
        <h2 class="hero__panel-title"><?= icon('search', 'ic') ?><?= e(t('tests_search_label')) ?></h2>
        <?php $tsId = 'ts-home'; $q = ''; require ROOT . '/templates/partials/test-search.php'; ?>
        <p class="tsearch__hint"><?= e(t('tests_examples')) ?>:
          <?php foreach (['TSH', 'Ferritin', 'hs-CRP', 'HbA1c'] as $ex): ?><a href="<?= e(url('tests', null, null, ['q' => $ex])) ?>"><?= e($ex) ?></a><?php endforeach; ?>
        </p>
      </div>
      <?php if ($quicklinks): ?>
      <ul class="hero__actions">
        <?php foreach ($quicklinks as $ql): $qh = resolve_link($ql['link']); $nt = $ql['new_tab'] || is_external($qh); ?>
          <li><a class="hero__action" href="<?= e($qh) ?>"<?= $nt ? ' target="_blank" rel="noopener"' : '' ?> data-track="home_<?= e(slugify(tr($ql, 'title', true, 'az'))) ?>">
            <span class="hero__action-icon"><?= icon($ql['icon'] ?: 'check-circle') ?></span>
            <span><b><?= e(tr($ql, 'title')) ?><?php if ($nt): ?><?= icon('external', 'ic ic--xs') ?><span class="sr-only"> (<?= e(t('new_window')) ?>)</span><?php endif; ?></b><?php if (tr($ql, 'text')): ?><small><?= e(tr($ql, 'text')) ?></small><?php endif; ?></span>
          </a></li>
        <?php endforeach; ?>
      </ul>
      <?php endif; ?>
    </div>
  </div>
</section>

<!-- XİDMƏT SAHƏLƏRİ -->
<?php if ($services && $on('show_services')): ?>
<section class="section services-sec">
  <div class="container">
    <div class="sec-head sec-head--split">
      <div>
        <span class="kicker"><?= e(up(setting('services_kicker', true, t('services_kicker')))) ?></span>
        <h2><?= e(setting('services_title', true, t('services_title'))) ?></h2>
        <?php if (setting('services_text', true)): ?><p class="sec-head__text"><?= link_services(setting('services_text', true)) ?></p><?php endif; ?>
      </div>
      <a class="btn btn--line" href="<?= e(url('services')) ?>"><?= e(t('view_all')) ?><?= icon('arrow-right') ?></a>
    </div>
    <div class="svc-grid svc-grid--rows" id="svcGrid">
      <?php foreach ($services as $s) require ROOT . '/templates/partials/service-card.php'; ?>
    </div>
    <div class="svc-more" hidden><button class="btn btn--line" type="button" data-svc-more aria-controls="svcGrid" aria-expanded="false"><?= e(t('show_more')) ?><?= icon('chevron-down') ?></button></div>
  </div>
</section>
<?php endif; ?>

<!-- HAQQIMIZDA + STATİSTİKA -->
<?php if ($on('show_about')): ?>
<section class="section section--soft about">
  <div class="container about__grid">
    <div class="about__media reveal">
      <?php if (setting('about_image')): ?><img src="<?= e(img_src(setting('about_image'))) ?>"<?= img_wh(setting('about_image')) ?> alt="<?= e(setting('site_name', true)) ?>" loading="lazy"><?php endif; ?>
      <?php $badge = setting('about_badge_value') ?: history_first_year(); if ($badge): ?>
      <div class="about__badge"><b><?= e($badge) ?></b><span><?= e(setting('about_badge_label', true)) ?></span></div>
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
        <a class="lab-photo lab-photo--<?= $i + 1 ?> reveal" href="<?= e(img_src($g['image'])) ?>" data-lightbox="lab" data-caption="<?= e(gallery_caption($g)) ?>">
          <img src="<?= e(img_src($g['image'])) ?>"<?= img_wh($g['image']) ?> alt="<?= e(tr($g, 'alt') ?: tr($g, 'caption')) ?>" loading="lazy" decoding="async">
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
