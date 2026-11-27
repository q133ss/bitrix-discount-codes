<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

/** @var array $arResult */
/** @var CBitrixComponentTemplate $this */

$flash = isset($arResult['FLASH']) && is_array($arResult['FLASH']) ? $arResult['FLASH'] : null;
$kind = isset($flash['kind']) ? (string)$flash['kind'] : '';
$percent = isset($flash['discount']) ? (int)$flash['discount'] : 0;
$code = isset($flash['code']) ? (string)$flash['code'] : '';
$folder = $this->GetFolder();
?>
<link rel="stylesheet" href="<?= htmlspecialcharsbx($folder) ?>/style.css">

<div class="om-discount">
    <div class="om-discount__head">
        <span class="om-discount__badge">OFICEMAG</span>
        <h1 class="om-discount__title"><?= GetMessage('OM_DISCOUNT_TITLE') ?></h1>
        <p class="om-discount__subtitle"><?= GetMessage('OM_DISCOUNT_SUBTITLE') ?></p>
    </div>

    <?php if ($kind === 'discount' && $percent > 0): ?>
        <div class="om-discount__result" role="status" aria-live="polite">
            <span class="om-discount__result-label"><?= GetMessage('OM_DISCOUNT_YOUR_DISCOUNT') ?></span>
            <div class="om-discount__value"><?= $percent ?><span>%</span></div>

            <div class="om-discount__code-box">
                <span class="om-discount__code-label"><?= GetMessage('OM_DISCOUNT_YOUR_CODE') ?></span>
                <code class="om-discount__code"><?= htmlspecialcharsbx($code) ?></code>
                <button type="button"
                        class="om-discount__copy"
                        data-copy="<?= htmlspecialcharsbx($code) ?>"
                        data-copied="<?= htmlspecialcharsbx(GetMessage('OM_DISCOUNT_COPIED')) ?>"><?= GetMessage('OM_DISCOUNT_COPY') ?></button>
            </div>

            <p class="om-discount__hint"><?= GetMessage('OM_DISCOUNT_HINT') ?></p>
        </div>
    <?php elseif ($kind === 'check_ok' && $percent > 0): ?>
        <div class="om-discount__result om-discount__result--success" role="status" aria-live="polite">
            <span class="om-discount__result-label"><?= GetMessage('OM_DISCOUNT_CHECK_OK') ?></span>
            <div class="om-discount__value"><?= $percent ?><span>%</span></div>
            <p class="om-discount__hint">
                <?= GetMessage('OM_DISCOUNT_CODE') ?>:
                <code class="om-discount__code-inline"><?= htmlspecialcharsbx($code) ?></code>
            </p>
        </div>
    <?php elseif ($kind === 'check_fail'): ?>
        <div class="om-discount__alert om-discount__alert--error" role="alert">
            <?= GetMessage('OM_DISCOUNT_CHECK_FAIL') ?>
        </div>
    <?php elseif ($kind === 'error'): ?>
        <div class="om-discount__alert om-discount__alert--error" role="alert">
            <?= GetMessage('OM_DISCOUNT_ERROR') ?>
        </div>
    <?php endif; ?>

    <form class="om-discount__form" method="post" action="">
        <?= bitrix_sessid_post() ?>
        <input type="hidden" name="action" value="get">
        <button class="om-discount__button om-discount__button--primary" type="submit">
            <?= GetMessage('OM_DISCOUNT_GET') ?>
        </button>
    </form>

    <div class="om-discount__divider">
        <span><?= GetMessage('OM_DISCOUNT_DIVIDER') ?></span>
    </div>

    <form class="om-discount__form om-discount__form--check" method="post" action="">
        <?= bitrix_sessid_post() ?>
        <input type="hidden" name="action" value="check">

        <label class="om-discount__label" for="om-discount-code">
            <?= GetMessage('OM_DISCOUNT_CHECK_TITLE') ?>
        </label>

        <div class="om-discount__row">
            <input class="om-discount__input"
                   id="om-discount-code"
                   type="text"
                   name="code"
                   value="<?= $kind === 'discount' ? htmlspecialcharsbx($code) : '' ?>"
                   maxlength="32"
                   placeholder="<?= GetMessage('OM_DISCOUNT_PLACEHOLDER') ?>"
                   autocomplete="off"
                   spellcheck="false"
                   required>
            <button class="om-discount__button" type="submit">
                <?= GetMessage('OM_DISCOUNT_CHECK_BUTTON') ?>
            </button>
        </div>

        <p class="om-discount__hint om-discount__hint--small"><?= GetMessage('OM_DISCOUNT_CHECK_HINT') ?></p>
    </form>
</div>

<script src="<?= htmlspecialcharsbx($folder) ?>/script.js" defer></script>
