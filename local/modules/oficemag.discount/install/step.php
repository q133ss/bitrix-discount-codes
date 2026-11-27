<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

/** @var CMain $APPLICATION */
?>
<p>Модуль <b>oficemag.discount</b> успешно установлен.</p>
<p>Таблица <code>oficemag_discount_codes</code> создана. Тестовые данные можно
    загрузить скриптом <code>install/db/mysql/data.sql</code>.</p>
<form action="<?= $APPLICATION->GetCurPage() ?>">
    <input type="hidden" name="lang" value="<?= LANGUAGE_ID ?>">
    <input type="submit" value="Вернуться к списку модулей">
</form>
