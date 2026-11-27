<?php
/**
 * Загрузка тестовых данных.
 *
 * Запуск из корня сайта:
 *   php tools/seed.php
 *
 * Скрипт должен выполняться в окружении установленного Bitrix:
 * он подключает prolog_before.php и использует $DB->RunSQLBatch().
 */

define('NO_KEEP_STATISTIC', 'Y');
define('NOT_CHECK_PERMISSIONS', true);
define('BX_CRONTAB', true);

$_SERVER['DOCUMENT_ROOT'] = dirname(__DIR__);

require $_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/prolog_before.php';

$sqlFile = $_SERVER['DOCUMENT_ROOT']
    . '/local/modules/oficemag.discount/install/db/mysql/data.sql';

if (!is_file($sqlFile)) {
    fwrite(STDERR, 'SQL file not found: ' . $sqlFile . PHP_EOL);
    exit(1);
}

global $DB;

$errors = $DB->RunSQLBatch($sqlFile);

if (is_array($errors) && $errors) {
    fwrite(STDERR, implode(PHP_EOL, $errors) . PHP_EOL);
    exit(1);
}

echo 'Test discount data has been loaded.' . PHP_EOL;
