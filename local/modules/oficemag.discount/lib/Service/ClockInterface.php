<?php

namespace Oficemag\Discount\Service;

/**
 * Источник текущего времени.
 *
 * Вынесен в интерфейс, чтобы в тестах управлять временем
 * и проверять границы 1 часа / 3 часов без ожидания.
 */
interface ClockInterface
{
    public function now(): \DateTimeImmutable;
}
