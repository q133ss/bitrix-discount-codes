<?php

namespace Oficemag\Discount\Service;

use Oficemag\Discount\Domain\CheckResult;
use Oficemag\Discount\Domain\Discount;
use Oficemag\Discount\Repository\DiscountRepositoryInterface;

/**
 * Бизнес-логика выдачи и проверки скидочных кодов.
 *
 * Правила:
 *  - скидка — случайное целое от 1 до 50;
 *  - повторное нажатие «Получить скидку» в течение часа возвращает
 *    последний код пользователя;
 *  - код живёт 3 часа с момента выдачи;
 *  - проверка чужого или просроченного кода возвращает «недоступно».
 */
final class DiscountService
{
    public const MIN_PERCENT = 1;
    public const MAX_PERCENT = 50;

    /** Окно повторной выдачи: 1 час. */
    public const REUSE_WINDOW_SECONDS = 3600;

    /** Срок жизни кода: 3 часа. */
    public const LIFETIME_SECONDS = 10800;

    private const CODE_GENERATION_ATTEMPTS = 10;

    /** @var DiscountRepositoryInterface */
    private $repository;

    /** @var ClockInterface */
    private $clock;

    /** @var CodeGenerator */
    private $codeGenerator;

    public function __construct(
        DiscountRepositoryInterface $repository,
        ClockInterface $clock,
        CodeGenerator $codeGenerator
    ) {
        $this->repository = $repository;
        $this->clock = $clock;
        $this->codeGenerator = $codeGenerator;
    }

    /**
     * Возвращает активную скидку пользователя или создаёт новую.
     *
     * «Активная» здесь означает выданную менее часа назад: именно
     * этот интервал описан в ТЗ для повторного нажатия кнопки.
     */
    public function getOrCreate(int $userId): Discount
    {
        if ($userId <= 0) {
            throw new \InvalidArgumentException('User ID must be a positive integer.');
        }

        $now = $this->clock->now();
        $latest = $this->repository->findLatestByUser($userId);

        if ($latest !== null
            && $latest->getCreatedAt()->getTimestamp() + self::REUSE_WINDOW_SECONDS > $now->getTimestamp()
        ) {
            return $latest;
        }

        $discount = new Discount(
            null,
            $userId,
            $this->generateUniqueCode(),
            random_int(self::MIN_PERCENT, self::MAX_PERCENT),
            $now,
            $now->modify('+' . self::LIFETIME_SECONDS . ' seconds')
        );

        return $this->repository->save($discount);
    }

    /**
     * Проверяет код для конкретного пользователя.
     *
     * Код ищется глобально: если он принадлежит другому пользователю,
     * возвращаем «недоступно», а не «не найдено». Для пользователя
     * это одинаковый результат, но такая проверка явно покрывает
     * требование ТЗ.
     */
    public function check(int $userId, string $rawCode): CheckResult
    {
        if ($userId <= 0) {
            return CheckResult::unavailable();
        }

        $code = strtoupper(trim($rawCode));

        if ($code === '' || strlen($code) > 32) {
            return CheckResult::unavailable();
        }

        $discount = $this->repository->findByCode($code);

        if ($discount === null) {
            return CheckResult::unavailable();
        }

        if ($discount->getUserId() !== $userId) {
            return CheckResult::unavailable();
        }

        if ($this->clock->now()->getTimestamp() > $discount->getExpiresAt()->getTimestamp()) {
            return CheckResult::unavailable();
        }

        return CheckResult::available($discount);
    }

    private function generateUniqueCode(): string
    {
        for ($attempt = 0; $attempt < self::CODE_GENERATION_ATTEMPTS; $attempt++) {
            $code = $this->codeGenerator->generate();

            if (!$this->repository->codeExists($code)) {
                return $code;
            }
        }

        // Практически недостижимо: 32^12 вариантов. Но лучше явная
        // ошибка, чем тихая вставка дубликата.
        throw new \RuntimeException('Unable to generate a unique discount code.');
    }
}
