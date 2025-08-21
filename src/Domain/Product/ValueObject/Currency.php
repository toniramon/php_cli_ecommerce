<?php

declare(strict_types=1);

namespace App\Domain\Product\ValueObject;

final class Currency
{
    private const VALID_CURRENCIES = ['EUR', 'USD', 'GBP'];
    
    private string $value;

    public function __construct(string $value)
    {
        $upperValue = strtoupper(trim($value));
        
        if (!in_array($upperValue, self::VALID_CURRENCIES, true)) {
            throw new \InvalidArgumentException(
                sprintf('Invalid currency "%s". Valid currencies are: %s', $value, implode(', ', self::VALID_CURRENCIES))
            );
        }
        
        $this->value = $upperValue;
    }

    public function value(): string
    {
        return $this->value;
    }

    public function equals(Currency $other): bool
    {
        return $this->value === $other->value;
    }

    public function __toString(): string
    {
        return $this->value;
    }
}
