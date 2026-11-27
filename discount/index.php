<?php
/**
 * Публичная страница «Скидка для вас».
 *
 * Размещается в корне сайта: /discount/index.php.
 * Доступна только авторизованным пользователям — проверка
 * выполняется внутри компонента.
 */

require $_SERVER['DOCUMENT_ROOT'] . '/bitrix/header.php';

/** @var CMain $APPLICATION */
$APPLICATION->SetTitle('Скидка для вас');

$APPLICATION->IncludeComponent(
    'oficemag:discount.codes',
    '',
    []
);

require $_SERVER['DOCUMENT_ROOT'] . '/bitrix/footer.php';
