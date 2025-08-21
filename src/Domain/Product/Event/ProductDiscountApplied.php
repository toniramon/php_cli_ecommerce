<?php

declare(strict_types=1);

namespace App\Domain\Product\Event;

final class ProductDiscountApplied
{
    private string $productId;
    private int $discountPercentage;
    private int $originalPrice;
    private int $finalPrice;
    private \DateTimeImmutable $occurredAt;

    public function __construct(
        string $productId,
        int $discountPercentage,
        int $originalPrice,
        int $finalPrice
    ) {
        $this->productId = $productId;
        $this->discountPercentage = $discountPercentage;
        $this->originalPrice = $originalPrice;
        $this->finalPrice = $finalPrice;
        $this->occurredAt = new \DateTimeImmutable();
    }

    public function productId(): string
    {
        return $this->productId;
    }

    public function discountPercentage(): int
    {
        return $this->discountPercentage;
    }

    public function originalPrice(): int
    {
        return $this->originalPrice;
    }

    public function finalPrice(): int
    {
        return $this->finalPrice;
    }

    public function occurredAt(): \DateTimeImmutable
    {
        return $this->occurredAt;
    }
}
