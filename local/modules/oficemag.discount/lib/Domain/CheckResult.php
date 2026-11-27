<?php

namespace Oficemag\Discount\Domain;

/**
 * Результат проверки скидочного кода.
 *
 * Отдельный объект вместо массива нужен, чтобы компонент не занимался
 * разбором строковых статусов и не мог случайно показать скидку
 * при неуспешной проверке.
 */
final class CheckResult
{
    /** @var bool */
    private $available;

    /** @var Discount|null */
    private $discount;

    private function __construct(bool $available, ?Discount $discount)
    {
        $this->available = $available;
        $this->discount = $discount;
    }

    public static function available(Discount $discount): self
    {
        return new self(true, $discount);
    }

    public static function unavailable(): self
    {
        return new self(false, null);
    }

    public function isAvailable(): bool
    {
        return $this->available;
    }

    /**
     * Возвращает скидку только для успешной проверки.
     */
    public function getDiscount(): ?Discount
    {
        return $this->discount;
    }
}
