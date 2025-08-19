<?php

declare(strict_types=1);

namespace App\Domain;

class Price
{
    private int $original;
    private int $final;
    private ?string $discountPercentage;
    private string $currency;

    public function __construct(int $originalPrice, int $finalPrice = null, ?int $discountPercent = null)
    {
        $this->original = $originalPrice;
        $this->final = $finalPrice ?? $originalPrice;
        $this->discountPercentage = $discountPercent ? $discountPercent . '%' : null;
        $this->currency = 'EUR';
    }

    public function getOriginal(): int
    {
        return $this->original;
    }

    public function getFinal(): int
    {
        return $this->final;
    }

    public function getDiscountPercentage(): ?string
    {
        return $this->discountPercentage;
    }

    public function getCurrency(): string
    {
        return $this->currency;
    }

    public function applyDiscount(int $discountPercent): self
    {
        if ($discountPercent <= 0 || $discountPercent > 100) {
            return $this;
        }

        $discountedPrice = (int) ($this->original * (100 - $discountPercent) / 100);

        return new self($this->original, $discountedPrice, $discountPercent);
    }

    public function toArray(): array
    {
        return [
            'original' => $this->original,
            'final' => $this->final,
            'discount_percentage' => $this->discountPercentage,
            'currency' => $this->currency
        ];
    }
}
