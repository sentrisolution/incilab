<?php
defined('ROOT') || exit;
/** Randevu forması: ana səhifədə, randevu səhifəsində və xidmət səhifələrində istifadə olunur. @var string|null $apptId */
$fid = $apptId ?? 'ap';
$branchRows = DB::all('SELECT * FROM branches WHERE status = 1 ORDER BY sort, id');
$svcRows = DB::all('SELECT * FROM services WHERE status = 1 ORDER BY sort, id');
$preset = $apptPreset ?? '';
$presetTest = trim(mb_substr((string)($_GET['test'] ?? ''), 0, 150));
$homeOn = !empty($apptHome) || !empty($_GET['home']);
?>
<form class="form form--appt js-ajax-form" method="post" action="<?= e(url('contact')) ?>" novalidate>
  <?= csrf_field() ?>
  <input type="hidden" name="_ts" value="<?= time() ?>">
  <input type="hidden" name="source" value="<?= e($_SERVER['REQUEST_URI'] ?? '') ?>">
  <input type="hidden" name="subject" value="<?= e(t('appt_subject')) ?>">
  <div class="hp" aria-hidden="true"><label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
  <div class="form__msg" role="status" aria-live="polite"></div>
  <div class="form__grid">
    <label class="field field--full">
      <span><?= e(t('form_name')) ?> *</span>
      <input type="text" name="name" id="<?= $fid ?>-name" required maxlength="150" autocomplete="name">
    </label>
    <label class="field field--full">
      <span><?= e(t('form_phone')) ?> *</span>
      <input type="tel" name="phone" id="<?= $fid ?>-phone" maxlength="40" autocomplete="tel" placeholder="+994" required>
    </label>
    <input type="hidden" name="email" value="">
    <?php if ($presetTest !== ''): ?>
    <label class="field field--full">
      <span><?= e(t('appt_test')) ?></span>
      <input type="text" name="appt_test" id="<?= $fid ?>-test" maxlength="150" value="<?= e($presetTest) ?>">
    </label>
    <?php endif; ?>
    <?php if ($branchRows): ?>
    <label class="field">
      <span><?= e(t('appt_branch')) ?></span>
      <select name="appt_branch" id="<?= $fid ?>-branch">
        <option value=""><?= e(t('appt_any')) ?></option>
        <?php foreach ($branchRows as $b): ?><option><?= e(tr($b, 'name')) ?></option><?php endforeach; ?>
      </select>
    </label>
    <?php endif; ?>
    <label class="field">
      <span><?= e(t('appt_date')) ?></span>
      <input type="date" name="appt_date" id="<?= $fid ?>-date" min="<?= date('Y-m-d') ?>">
    </label>
    <label class="field field--full">
      <span><?= e(t('appt_service')) ?></span>
      <select name="appt_service" id="<?= $fid ?>-service">
        <option value=""><?= e(t('appt_any')) ?></option>
        <?php if ($svcRows): ?><optgroup label="<?= e(t('services')) ?>">
          <?php foreach ($svcRows as $s): $v = tr($s, 'title'); ?><option<?= $v === $preset ? ' selected' : '' ?>><?= e($v) ?></option><?php endforeach; ?>
        </optgroup><?php endif; ?>
      </select>
    </label>
    <label class="check field--full"><input type="checkbox" name="appt_home" value="1" data-home-toggle<?= $homeOn ? ' checked' : '' ?>> <span><?= e(t('appt_home')) ?></span></label>
    <label class="field field--full" data-home-field<?= $homeOn ? '' : ' hidden' ?>>
      <span><?= e(t('appt_address')) ?></span>
      <input type="text" name="appt_address" id="<?= $fid ?>-address" maxlength="150" autocomplete="street-address">
    </label>
  </div>
  <button class="btn btn--primary btn--block" type="submit"><?= icon('calendar-check') ?><?= e(t('appt_send')) ?></button>
  <small class="form__note"><?= icon('lock', 'ic ic--xs') ?> <?= e(t('form_privacy')) ?> <?= e(t('form_no_medical')) ?></small>
</form>
