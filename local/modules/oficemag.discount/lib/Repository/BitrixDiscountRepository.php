<?php

namespace Oficemag\Discount\Repository;

use Oficemag\Discount\DiscountCodesTable;
use Oficemag\Discount\Domain\Discount;

/**
 * Реализация хранилища на Bitrix ORM.
 *
 * Вся работа с БД идёт через ORM: значения экранируются и
 * передаются в запрос параметрами, SQL-инъекции невозможны.
 */
final class BitrixDiscountRepository implements DiscountRepositoryInterface
{
    public function findLatestByUser(int $userId): ?Discount
    {
        $row = DiscountCodesTable::getList([
            'filter' => [
                '=USER_ID' => $userId,
            ],
            'order' => [
                'DATE_CREATE' => 'DESC',
                'ID' => 'DESC',
            ],
            'limit' => 1,
        ])->fetch();

        return is_array($row) ? $this->hydrate($row) : null;
    }

    public function findByCode(string $code): ?Discount
    {
        $row = DiscountCodesTable::getList([
            'filter' => [
                '=CODE' => $code,
            ],
            'limit' => 1,
        ])->fetch();

        return is_array($row) ? $this->hydrate($row) : null;
    }

    public function save(Discount $discount): Discount
    {
        $result = DiscountCodesTable::add([
            'USER_ID' => $discount->getUserId(),
            'CODE' => $discount->getCode(),
            'DISCOUNT' => $discount->getPercent(),
            'DATE_CREATE' => \Bitrix\Main\Type\DateTime::createFromTimestamp(
                $discount->getCreatedAt()->getTimestamp()
            ),
            'DATE_EXPIRE' => \Bitrix\Main\Type\DateTime::createFromTimestamp(
                $discount->getExpiresAt()->getTimestamp()
            ),
        ]);

        if (!$result->isSuccess()) {
            throw new \RuntimeException(
                'Unable to save discount code: ' . implode('; ', $result->getErrorMessages())
            );
        }

        return $discount->withId((int)$result->getId());
    }

    public function codeExists(string $code): bool
    {
        $row = DiscountCodesTable::getList([
            'select' => ['ID'],
            'filter' => [
                '=CODE' => $code,
            ],
            'limit' => 1,
        ])->fetch();

        return is_array($row);
    }

    private function hydrate(array $row): Discount
    {
        return new Discount(
            (int)$row['ID'],
            (int)$row['USER_ID'],
            (string)$row['CODE'],
            (int)$row['DISCOUNT'],
            $this->toDateTimeImmutable($row['DATE_CREATE']),
            $this->toDateTimeImmutable($row['DATE_EXPIRE'])
        );
    }

    /**
     * ORM возвращает Bitrix\Main\Type\DateTime; домен работает
     * с DateTimeImmutable, чтобы не зависеть от ядра.
     *
     * @param mixed $value
     */
    private function toDateTimeImmutable($value): \DateTimeImmutable
    {
        if ($value instanceof \Bitrix\Main\Type\Date) {
            $timestamp = $value->getTimestamp();
        } elseif ($value instanceof \DateTimeInterface) {
            $timestamp = $value->getTimestamp();
        } else {
            $timestamp = strtotime((string)$value);
        }

        return (new \DateTimeImmutable())->setTimestamp((int)$timestamp);
    }
}
