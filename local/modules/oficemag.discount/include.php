<?php
/**
 * Автозагрузка классов модуля oficemag.discount.
 *
 * Явная карта классов выбрана намеренно: она не зависит от настроек
 * автозагрузчика конкретного проекта и работает одинаково на Bitrix
 * разных версий.
 */

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

\Bitrix\Main\Loader::registerAutoLoadClasses('oficemag.discount', [
    'Oficemag\\Discount\\DiscountCodesTable' => 'lib/DiscountCodesTable.php',

    'Oficemag\\Discount\\Domain\\Discount' => 'lib/Domain/Discount.php',
    'Oficemag\\Discount\\Domain\\CheckResult' => 'lib/Domain/CheckResult.php',

    'Oficemag\\Discount\\Repository\\DiscountRepositoryInterface' => 'lib/Repository/DiscountRepositoryInterface.php',
    'Oficemag\\Discount\\Repository\\BitrixDiscountRepository' => 'lib/Repository/BitrixDiscountRepository.php',

    'Oficemag\\Discount\\Service\\ClockInterface' => 'lib/Service/ClockInterface.php',
    'Oficemag\\Discount\\Service\\SystemClock' => 'lib/Service/SystemClock.php',
    'Oficemag\\Discount\\Service\\CodeGenerator' => 'lib/Service/CodeGenerator.php',
    'Oficemag\\Discount\\Service\\DiscountService' => 'lib/Service/DiscountService.php',
]);
