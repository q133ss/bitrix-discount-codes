<?php

namespace Oficemag\Discount\Tests\Support;

use Oficemag\Discount\Service\ClockInterface;

/**
 * Управляемые часы для проверки временных границ.
 */
final class FixedClock implements ClockInterface
{
    /** @var \DateTimeImmutable */
    private $now;

    public function __construct(string $now = '2026-01-01 12:00:00')
    {
        $this->now = new \DateTimeImmutable($now);
    }

    public function now(): \DateTimeImmutable
    {
        return $this->now;
    }

    public function advance(int $seconds): void
    {
        $this->now = $this->now->modify('+' . $seconds . ' seconds');
    }
}
