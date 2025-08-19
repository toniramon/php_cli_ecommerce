<?php

declare(strict_types=1);

namespace App\Service;

use App\Domain\Product;

class DiscountService
{
    private const BOOTS_DISCOUNT = 30;
    private const SKU_003_DISCOUNT = 15;
    private const SPECIAL_SKU = '000003';

    public function applyDiscounts(Product $product): Product
    {
        $categoryDiscount = $this->getCategoryDiscount($product);
        $skuDiscount = $this->getSkuDiscount($product);
        
        $maxDiscount = max($categoryDiscount, $skuDiscount);
        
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

    private function getCategoryDiscount(Product $product): int
    {
        return $product->getCategory() === 'boots' ? self::BOOTS_DISCOUNT : 0;
    }

    private function getSkuDiscount(Product $product): int
    {
        return $product->getSku() === self::SPECIAL_SKU ? self::SKU_003_DISCOUNT : 0;
    }
}