<?php

declare(strict_types=1);

namespace App\Service;

use App\Interface\ProductRepositoryInterface;
use App\Domain\Product;

class ProductService
{
    private ProductRepositoryInterface $productRepository;
    private DiscountService $discountService;

    public function __construct(
        ProductRepositoryInterface $productRepository,
        DiscountService $discountService
    ) {
        $this->productRepository = $productRepository;
        $this->discountService = $discountService;
    }

    /**
     * @return Product[]
     */
    public function getProducts(?string $category = null, ?int $priceLessThan = null): array
    {
        // Always get products without price filtering first
        $products = $this->fetchProducts($category, null);
        $productsWithDiscounts = $this->discountService->applyDiscountsToCollection($products);

        // Filter by final price if priceLessThan is provided
        if ($priceLessThan !== null) {
            $filteredProducts = array_filter(
                $productsWithDiscounts,
                fn(Product $product) => $product->getPrice()->getFinal() <= $priceLessThan
            );
            $productsWithDiscounts = array_values($filteredProducts);
        }

        return array_slice($productsWithDiscounts, 0, 5);
    }

    /**
     * @return Product[]
     */
    private function fetchProducts(?string $category, ?int $priceLessThan): array
    {
        if ($category && $priceLessThan) {
            return $this->productRepository->findByCategoryAndMaxPrice($category, $priceLessThan);
        }

        if ($category) {
            return $this->productRepository->findByCategory($category);
        }

        if ($priceLessThan) {
            return $this->productRepository->findByMaxPrice($priceLessThan);
        }

        return $this->productRepository->findAll();
    }
}
