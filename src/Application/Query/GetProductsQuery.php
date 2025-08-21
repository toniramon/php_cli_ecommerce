<?php

declare(strict_types=1);

namespace App\Application\Query;

final class GetProductsQuery
{
    private ?string $category;
    private ?int $priceLessThan;
    private int $limit;

    public function __construct(?string $category = null, ?int $priceLessThan = null, int $limit = 5)
    {
        if ($limit <= 0) {
            throw new \InvalidArgumentException('Limit must be greater than 0');
        }
        
        if ($priceLessThan !== null && $priceLessThan < 0) {
            throw new \InvalidArgumentException('Price filter must be non-negative');
        }
        
        $this->category = $category;
        $this->priceLessThan = $priceLessThan;
        $this->limit = $limit;
    }

    public function category(): ?string
    {
        return $this->category;
    }

    public function priceLessThan(): ?int
    {
        return $this->priceLessThan;
    }

    public function limit(): int
    {
        return $this->limit;
    }
}
