<?php
/**
 * Установщик модуля oficemag.discount.
 *
 * Устанавливается штатным способом Bitrix:
 *   Админка -> Marketplace -> Установленные решения -> Установить
 * либо через ModuleManager::registerModule() из CLI/скрипта.
 */

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

use Bitrix\Main\Localization\Loc;
use Bitrix\Main\ModuleManager;

Loc::loadMessages(__FILE__);

if (class_exists('oficemag_discount')) {
    return;
}

class oficemag_discount extends CModule
{
    public $MODULE_ID = 'oficemag.discount';
    public $MODULE_VERSION;
    public $MODULE_VERSION_DATE;
    public $MODULE_NAME;
    public $MODULE_DESCRIPTION;
    public $PARTNER_NAME;
    public $PARTNER_URI;

    public function __construct()
    {
        $arModuleVersion = [];

        include __DIR__ . '/version.php';

        $this->MODULE_VERSION = $arModuleVersion['VERSION'];
        $this->MODULE_VERSION_DATE = $arModuleVersion['VERSION_DATE'];
        $this->MODULE_NAME = Loc::getMessage('OFICEMAG_DISCOUNT_MODULE_NAME');
        $this->MODULE_DESCRIPTION = Loc::getMessage('OFICEMAG_DISCOUNT_MODULE_DESC');
        $this->PARTNER_NAME = Loc::getMessage('OFICEMAG_DISCOUNT_PARTNER_NAME');
        $this->PARTNER_URI = 'https://github.com/q133ss/bitrix-discount-codes';
    }

    public function DoInstall()
    {
        global $APPLICATION, $USER;

        if (!$USER->IsAdmin()) {
            return false;
        }

        if (!$this->InstallDB()) {
            return false;
        }

        ModuleManager::registerModule($this->MODULE_ID);

        $APPLICATION->IncludeAdminFile(
            Loc::getMessage('OFICEMAG_DISCOUNT_INSTALL_TITLE'),
            __DIR__ . '/step.php'
        );

        return true;
    }

    public function DoUninstall()
    {
        global $APPLICATION, $USER;

        if (!$USER->IsAdmin()) {
            return false;
        }

        $this->UnInstallDB();
        ModuleManager::unRegisterModule($this->MODULE_ID);

        $APPLICATION->IncludeAdminFile(
            Loc::getMessage('OFICEMAG_DISCOUNT_UNINSTALL_TITLE'),
            __DIR__ . '/unstep.php'
        );

        return true;
    }

    /**
     * Создание таблицы oficemag_discount_codes.
     */
    public function InstallDB()
    {
        global $DB;

        $errors = $DB->RunSQLBatch(__DIR__ . '/db/mysql/install.sql');

        if (is_array($errors) && $errors) {
            global $APPLICATION;
            $APPLICATION->ThrowException(implode('<br>', $errors));

            return false;
        }

        return true;
    }

    /**
     * Удаление таблицы. Удаляется только собственная таблица модуля.
     */
    public function UnInstallDB()
    {
        global $DB;

        $DB->RunSQLBatch(__DIR__ . '/db/mysql/uninstall.sql');

        return true;
    }
}
