<?php

declare(strict_types=1);

namespace App\Domain\Product\ValueObject;

final class Price
{
    private int $original;
    private int $final;
    private ?int $discountPercentage;
    private Currency $currency;

    public function __construct(int $originalPrice, int $finalPrice = null, ?int $discountPercentage = null, Currency $currency = null)
    {
        if ($originalPrice < 0) {
            throw new \InvalidArgumentException('Price cannot be negative');
        }
        
        $this->original = $originalPrice;
        $this->final = $finalPrice ?? $originalPrice;
        $this->discountPercentage = $discountPercentage;
        $this->currency = $currency ?? new Currency('EUR');
        
        if ($this->final > $this->original) {
            throw new \InvalidArgumentException('Final price cannot be higher than original price');
        }
    }

    public static function fromOriginal(int $originalPrice, Currency $currency = null): self
    {
        return new self($originalPrice, null, null, $currency);
    }

    public function original(): int
    {
        return $this->original;
    }

    public function final(): int
    {
        return $this->final;
    }

    public function discountPercentage(): ?int
    {
        return $this->discountPercentage;
    }

    public function currency(): Currency
    {
        return $this->currency;
    }

    public function applyDiscount(int $discountPercent): self
    {
        if ($discountPercent <= 0 || $discountPercent > 100) {
            throw new \InvalidArgumentException('Discount percentage must be between 1 and 100');
        }

        $discountedPrice = (int) ($this->original * (100 - $discountPercent) / 100);
        
        return new self($this->original, $discountedPrice, $discountPercent, $this->currency);
    }

    public function hasDiscount(): bool
    {
        return $this->final < $this->original;
    }

    public function isLessThanOrEqual(int $maxPrice): bool
    {
        return $this->final <= $maxPrice;
    }

    public function equals(Price $other): bool
    {
        return $this->original === $other->original
            && $this->final === $other->final
            && $this->discountPercentage === $other->discountPercentage
            && $this->currency->equals($other->currency);
    }

    public function toArray(): array
    {
        return [
            'original' => $this->original,
            'final' => $this->final,
            'discount_percentage' => $this->discountPercentage ? $this->discountPercentage . '%' : null,
            'currency' => $this->currency->value()
        ];
    }
}
