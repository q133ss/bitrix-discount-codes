<?php

namespace Oficemag\Discount\Repository;

use Oficemag\Discount\Domain\Discount;

/**
 * Абстракция хранилища.
 *
 * Бизнес-логика не знает, что внутри Bitrix ORM и MySQL,
 * поэтому сервис можно покрывать unit-тестами с in-memory реализацией.
 */
interface DiscountRepositoryInterface
{
    /**
     * Последний по времени создания код пользователя (или null).
     */
    public function findLatestByUser(int $userId): ?Discount;

    /**
     * Поиск кода без привязки к пользователю: проверка владельца
     * выполняется в сервисе, чтобы вернуть корректный ответ
     * для чужого кода.
     */
    public function findByCode(string $code): ?Discount;

    /**
     * Сохраняет новую скидку и возвращает сущность с присвоенным ID.
     */
    public function save(Discount $discount): Discount;

    /**
     * Проверка уникальности кода перед вставкой.
     */
    public function codeExists(string $code): bool;
}
