<?php
/**
 * Компонент выдачи и проверки скидочных кодов.
 *
 * Сценарий:
 *   GET  — показать кнопку выдачи и форму проверки;
 *   POST — выполнить действие, сохранить результат в сессию
 *          и сделать redirect (Post/Redirect/Get), чтобы F5
 *          не создавал повторную выдачу кода.
 */

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

use Bitrix\Main\Application;
use Bitrix\Main\Loader;
use Oficemag\Discount\Repository\BitrixDiscountRepository;
use Oficemag\Discount\Service\CodeGenerator;
use Oficemag\Discount\Service\DiscountService;
use Oficemag\Discount\Service\SystemClock;

final class OficemagDiscountCodesComponent extends CBitrixComponent
{
    private const FLASH_KEY = 'OFICEMAG_DISCOUNT_FLASH';

    public function executeComponent()
    {
        global $USER;

        if (!$USER->IsAuthorized()) {
            $authPath = defined('SITE_DIR') ? SITE_DIR . 'auth/' : '/auth/';
            LocalRedirect($authPath . '?backurl=' . urlencode($this->getPageUri()));

            return;
        }

        if (!Loader::includeModule('oficemag.discount')) {
            ShowError('Модуль oficemag.discount не установлен.');

            return;
        }

        $service = new DiscountService(
            new BitrixDiscountRepository(),
            new SystemClock(),
            new CodeGenerator()
        );

        if ($this->getRequest()->isPost()) {
            $this->handlePost($service, (int)$USER->GetID());
        }

        $this->arResult['FLASH'] = $this->pullFlash();
        $this->includeComponentTemplate();
    }

    private function handlePost(DiscountService $service, int $userId): void
    {
        if (!check_bitrix_sessid()) {
            $this->pushFlash(['kind' => 'error']);
            LocalRedirect($this->getPageUri());

            return;
        }

        $action = (string)$this->getRequest()->getPost('action');

        if ($action === 'get') {
            $discount = $service->getOrCreate($userId);

            $this->pushFlash([
                'kind' => 'discount',
                'discount' => $discount->getPercent(),
                'code' => $discount->getCode(),
            ]);
        } elseif ($action === 'check') {
            $result = $service->check(
                $userId,
                (string)$this->getRequest()->getPost('code')
            );

            if ($result->isAvailable()) {
                $discount = $result->getDiscount();

                $this->pushFlash([
                    'kind' => 'check_ok',
                    'discount' => $discount->getPercent(),
                    'code' => $discount->getCode(),
                ]);
            } else {
                $this->pushFlash(['kind' => 'check_fail']);
            }
        } else {
            $this->pushFlash(['kind' => 'error']);
        }

        LocalRedirect($this->getPageUri());
    }

    private function getRequest(): \Bitrix\Main\Request
    {
        return Application::getInstance()->getContext()->getRequest();
    }

    /**
     * Текущий путь без query-строки: безопасен для redirect
     * и не позволяет подменить адрес через параметры запроса.
     */
    private function getPageUri(): string
    {
        global $APPLICATION;

        return (string)$APPLICATION->GetCurPage();
    }

    private function pushFlash(array $data): void
    {
        Application::getInstance()->getSession()->set(self::FLASH_KEY, $data);
    }

    private function pullFlash(): ?array
    {
        $session = Application::getInstance()->getSession();
        $flash = $session->get(self::FLASH_KEY);
        $session->remove(self::FLASH_KEY);

        return is_array($flash) ? $flash : null;
    }
}
