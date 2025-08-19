<?php

declare(strict_types=1);

namespace App\Interface;

use App\Domain\Product;

interface ProductRepositoryInterface
{
    /**
     * @return Product[]
     */
    public function findAll(): array;

    /**
     * @return Product[]
     */
    public function findByCategory(string $category): array;

    /**
     * @return Product[]
     */
    public function findByMaxPrice(int $maxPrice): array;

    /**
     * @return Product[]
     */
    public function findByCategoryAndMaxPrice(string $category, int $maxPrice): array;
}