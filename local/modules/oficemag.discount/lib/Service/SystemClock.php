<?php

namespace Oficemag\Discount\Service;

/**
 * Системные часы. Используют таймзону, настроенную в Bitrix.
 */
final class SystemClock implements ClockInterface
{
    public function now(): \DateTimeImmutable
    {
        return new \DateTimeImmutable('now');
    }
}
