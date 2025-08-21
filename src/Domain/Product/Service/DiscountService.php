<?php

declare(strict_types=1);

namespace App\Domain\Product\Service;

use App\Domain\Product\Product;

class DiscountService
{
    private const BOOTS_DISCOUNT = 30;
    private const SPECIAL_PRODUCT_DISCOUNT = 15;

    public function applyDiscounts(Product $product): Product
    {
        $categoryDiscount = $this->calculateCategoryDiscount($product);
        $specialProductDiscount = $this->calculateSpecialProductDiscount($product);

        $maxDiscount = max($categoryDiscount, $specialProductDiscount);

        if ($maxDiscount === 0) {
            return $product;
        }

        return $product->applyDiscount($maxDiscount);
    }

    /**
     * @param Product[] $products
     * @return Product[]
     */
    public function applyDiscountsToCollection(array $products): array
    {
        return array_map(fn(Product $product) => $this->applyDiscounts($product), $products);
    }

    private function calculateCategoryDiscount(Product $product): int
    {
        return $product->isEligibleForCategoryDiscount() ? self::BOOTS_DISCOUNT : 0;
    }

    private function calculateSpecialProductDiscount(Product $product): int
    {
        return $product->isSpecialProduct() ? self::SPECIAL_PRODUCT_DISCOUNT : 0;
    }
}
