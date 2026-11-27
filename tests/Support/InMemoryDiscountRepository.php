<?php

namespace Oficemag\Discount\Tests\Support;

use Oficemag\Discount\Domain\Discount;
use Oficemag\Discount\Repository\DiscountRepositoryInterface;

/**
 * In-memory реализация хранилища для unit-тестов бизнес-логики.
 */
final class InMemoryDiscountRepository implements DiscountRepositoryInterface
{
    /** @var Discount[] */
    private $rows = [];

    /** @var int */
    private $nextId = 1;

    public function findLatestByUser(int $userId): ?Discount
    {
        $latest = null;

        foreach ($this->rows as $discount) {
            if ($discount->getUserId() !== $userId) {
                continue;
            }

            if ($latest === null
                || $discount->getCreatedAt() > $latest->getCreatedAt()
                || ($discount->getCreatedAt() == $latest->getCreatedAt()
                    && $discount->getId() > $latest->getId())
            ) {
                $latest = $discount;
            }
        }

        return $latest;
    }

    public function findByCode(string $code): ?Discount
    {
        return isset($this->rows[$code]) ? $this->rows[$code] : null;
    }

    public function save(Discount $discount): Discount
    {
        $saved = $discount->withId($this->nextId++);
        $this->rows[$saved->getCode()] = $saved;

        return $saved;
    }

    public function codeExists(string $code): bool
    {
        return isset($this->rows[$code]);
    }
}
