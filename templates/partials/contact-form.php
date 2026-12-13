<?php
defined('ROOT') || exit;
/** @var bool $formCompact  @var array|null $state */
$old = $state['old'] ?? [];
$fid = !empty($formCompact) ? 'cf-m' : 'cf';
?>
<form class="form js-ajax-form" method="post" action="<?= e(url('contact')) ?>" novalidate>
  <?= csrf_field() ?>
  <input type="hidden" name="_ts" value="<?= time() ?>">
  <input type="hidden" name="source" value="<?= e($_SERVER['REQUEST_URI'] ?? '') ?>">
  <div class="hp" aria-hidden="true"><label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
  <?php if (!empty($state['error'])): ?><div class="alert alert--error" role="alert"><?= e($state['error']) ?></div><?php endif; ?>
  <div class="form__msg" role="status" aria-live="polite"></div>
  <div class="form__grid">
    <label class="field">
      <span><?= e(t('form_name')) ?> *</span>
      <input type="text" name="name" id="<?= $fid ?>-name" required maxlength="150" autocomplete="name" value="<?= e($old['name'] ?? '') ?>">
    </label>
    <label class="field">
      <span><?= e(t('form_phone')) ?> *</span>
      <input type="tel" name="phone" id="<?= $fid ?>-phone" maxlength="40" autocomplete="tel" placeholder="+994" value="<?= e($old['phone'] ?? '') ?>">
    </label>
    <label class="field<?= !empty($formCompact) ? ' field--full' : '' ?>">
      <span><?= e(t('form_email')) ?></span>
      <input type="email" name="email" id="<?= $fid ?>-email" maxlength="150" autocomplete="email" value="<?= e($old['email'] ?? '') ?>">
    </label>
    <?php if (!empty($formTopics)): ?>
    <label class="field">
      <span><?= e(t('form_org')) ?></span>
      <input type="text" name="org_name" id="<?= $fid ?>-org" maxlength="150" autocomplete="organization">
    </label>
    <label class="field field--full">
      <span><?= e(t('form_topic')) ?> *</span>
      <select name="subject" id="<?= $fid ?>-subject" required>
        <?php foreach ($formTopics as $tp): ?><option value="<?= e($tp) ?>"><?= e($tp) ?></option><?php endforeach; ?>
      </select>
    </label>
    <?php elseif (empty($formCompact)): ?>
    <label class="field">
      <span><?= e(t('form_subject')) ?></span>
      <input type="text" name="subject" id="<?= $fid ?>-subject" maxlength="250" value="<?= e($old['subject'] ?? ($_GET['subject'] ?? ($formSubject ?? ''))) ?>">
    </label>
    <?php else: ?>
    <input type="hidden" name="subject" value="<?= e(t('contact')) ?>">
    <?php endif; ?>
    <label class="field field--full">
      <span><?= e(t('form_message')) ?></span>
      <textarea name="message" id="<?= $fid ?>-message" rows="<?= !empty($formCompact) ? 3 : 5 ?>" maxlength="5000"><?= e($old['message'] ?? '') ?></textarea>
    </label>
  </div>
  <p class="form__warn"><?= icon('alert', 'ic ic--xs') ?> <?= e(t('form_no_medical')) ?></p>
  <div class="form__foot">
    <small class="muted"><?= icon('lock', 'ic ic--xs') ?> <?= e(t('form_privacy')) ?></small>
    <button class="btn btn--primary" type="submit"><?= e(t('form_send')) ?><?= icon('arrow-right') ?></button>
  </div>
</form>
