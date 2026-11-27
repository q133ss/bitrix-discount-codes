<?php

namespace Oficemag\Discount\Tests\Service;

use Oficemag\Discount\Service\CodeGenerator;
use Oficemag\Discount\Service\DiscountService;
use Oficemag\Discount\Tests\Support\FixedClock;
use Oficemag\Discount\Tests\Support\InMemoryDiscountRepository;
use PHPUnit\Framework\TestCase;

/**
 * Unit-тесты бизнес-правил.
 *
 * Bitrix и MySQL не нужны: время управляется FixedClock,
 * хранилище заменено in-memory реализацией.
 */
final class DiscountServiceTest extends TestCase
{
    /** @var FixedClock */
    private $clock;

    /** @var InMemoryDiscountRepository */
    private $repository;

    /** @var DiscountService */
    private $service;

    protected function setUp(): void
    {
        $this->clock = new FixedClock('2026-01-01 12:00:00');
        $this->repository = new InMemoryDiscountRepository();
        $this->service = new DiscountService(
            $this->repository,
            $this->clock,
            new CodeGenerator()
        );
    }

    public function testCreatesDiscountWithinAllowedRange(): void
    {
        $discount = $this->service->getOrCreate(1);

        $this->assertGreaterThanOrEqual(DiscountService::MIN_PERCENT, $discount->getPercent());
        $this->assertLessThanOrEqual(DiscountService::MAX_PERCENT, $discount->getPercent());
        $this->assertMatchesRegularExpression(
            '/^OM-[A-Z0-9]{4}-[A-Z0-9]{4}-[A-Z0-9]{4}$/',
            $discount->getCode()
        );
        $this->assertSame(
            $discount->getCreatedAt()->getTimestamp() + DiscountService::LIFETIME_SECONDS,
            $discount->getExpiresAt()->getTimestamp()
        );
    }

    public function testReturnsTheSameDiscountWithinOneHour(): void
    {
        $first = $this->service->getOrCreate(1);

        $this->clock->advance(DiscountService::REUSE_WINDOW_SECONDS - 1);
        $second = $this->service->getOrCreate(1);

        $this->assertSame($first->getId(), $second->getId());
        $this->assertSame($first->getCode(), $second->getCode());
        $this->assertSame($first->getPercent(), $second->getPercent());
    }

    public function testCreatesNewDiscountAfterOneHour(): void
    {
        $first = $this->service->getOrCreate(1);

        $this->clock->advance(DiscountService::REUSE_WINDOW_SECONDS);
        $second = $this->service->getOrCreate(1);

        $this->assertNotSame($first->getId(), $second->getId());
        $this->assertNotSame($first->getCode(), $second->getCode());
        $this->assertSame(1, $second->getUserId());
    }

    public function testPreviousCodeStaysValidWhileNewOneIsIssued(): void
    {
        $first = $this->service->getOrCreate(1);

        // Через 2 часа окно повторной выдачи уже закрыто,
        // но старый код ещё не истёк (живёт 3 часа).
        $this->clock->advance(7200);
        $second = $this->service->getOrCreate(1);

        $this->assertNotSame($first->getCode(), $second->getCode());
        $this->assertTrue($this->service->check(1, $first->getCode())->isAvailable());
        $this->assertTrue($this->service->check(1, $second->getCode())->isAvailable());
    }

    public function testCheckReturnsOwnValidCode(): void
    {
        $discount = $this->service->getOrCreate(1);

        $this->clock->advance(100);
        $result = $this->service->check(1, $discount->getCode());

        $this->assertTrue($result->isAvailable());
        $this->assertNotNull($result->getDiscount());
        $this->assertSame($discount->getPercent(), $result->getDiscount()->getPercent());
    }

    public function testCheckRejectsCodeOfAnotherUser(): void
    {
        $discount = $this->service->getOrCreate(1);
        $this->service->getOrCreate(2);

        $result = $this->service->check(2, $discount->getCode());

        $this->assertFalse($result->isAvailable());
        $this->assertNull($result->getDiscount());
    }

    public function testCheckAllowsCodeExactlyThreeHoursOld(): void
    {
        $discount = $this->service->getOrCreate(1);

        $this->clock->advance(DiscountService::LIFETIME_SECONDS);

        $this->assertTrue($this->service->check(1, $discount->getCode())->isAvailable());
    }

    public function testCheckRejectsCodeOlderThanThreeHours(): void
    {
        $discount = $this->service->getOrCreate(1);

        $this->clock->advance(DiscountService::LIFETIME_SECONDS + 1);

        $this->assertFalse($this->service->check(1, $discount->getCode())->isAvailable());
    }

    public function testCheckIsCaseInsensitiveAndTrimsSpaces(): void
    {
        $discount = $this->service->getOrCreate(1);

        $result = $this->service->check(1, '  ' . strtolower($discount->getCode()) . '  ');

        $this->assertTrue($result->isAvailable());
    }

    public function testCheckRejectsUnknownAndEmptyCodes(): void
    {
        $this->assertFalse($this->service->check(1, 'OM-AAAA-BBBB-CCCC')->isAvailable());
        $this->assertFalse($this->service->check(1, '')->isAvailable());
        $this->assertFalse($this->service->check(1, '   ')->isAvailable());
    }
}
