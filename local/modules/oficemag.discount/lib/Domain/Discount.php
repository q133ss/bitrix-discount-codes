<?php

namespace Oficemag\Discount\Domain;

/**
 * Сущность «скидочный код».
 *
 * Не зависит от Bitrix: время представлено DateTimeImmutable,
 * поэтому логику можно тестировать без ядра.
 */
final class Discount
{
    /** @var int|null */
    private $id;

    /** @var int */
    private $userId;

    /** @var string */
    private $code;

    /** @var int */
    private $percent;

    /** @var \DateTimeImmutable */
    private $createdAt;

    /** @var \DateTimeImmutable */
    private $expiresAt;

    public function __construct(
        ?int $id,
        int $userId,
        string $code,
        int $percent,
        \DateTimeImmutable $createdAt,
        \DateTimeImmutable $expiresAt
    ) {
        if ($userId <= 0) {
            throw new \InvalidArgumentException('USER_ID must be a positive integer.');
        }

        if ($percent < 1 || $percent > 50) {
            throw new \InvalidArgumentException('Discount percent must be between 1 and 50.');
        }

        if ($code === '') {
            throw new \InvalidArgumentException('Discount code must not be empty.');
        }

        if ($expiresAt < $createdAt) {
            throw new \InvalidArgumentException('Expiration date must be greater than creation date.');
        }

        $this->id = $id;
        $this->userId = $userId;
        $this->code = $code;
        $this->percent = $percent;
        $this->createdAt = $createdAt;
        $this->expiresAt = $expiresAt;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getUserId(): int
    {
        return $this->userId;
    }

    public function getCode(): string
    {
        return $this->code;
    }

    public function getPercent(): int
    {
        return $this->percent;
    }

    public function getCreatedAt(): \DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function getExpiresAt(): \DateTimeImmutable
    {
        return $this->expiresAt;
    }

    public function withId(int $id): self
    {
        $clone = clone $this;
        $clone->id = $id;

        return $clone;
    }
}
