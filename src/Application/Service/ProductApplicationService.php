<?php

declare(strict_types=1);

namespace App\Application\Service;

use App\Application\Query\GetProductsQuery;
use App\Domain\Product\Product;
use App\Domain\Product\Repository\ProductRepositoryInterface;
use App\Domain\Product\Service\DiscountService;

class ProductApplicationService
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
    public function getProducts(GetProductsQuery $query): array
    {
        // Always fetch products without price filtering first
        $products = $this->fetchProducts($query);
        $productsWithDiscounts = $this->discountService->applyDiscountsToCollection($products);

        // Filter by final (discounted) price if needed
        if ($query->priceLessThan() !== null) {
            $filteredProducts = array_filter(
                $productsWithDiscounts,
                fn(Product $product) => $product->isPriceLessThanOrEqual($query->priceLessThan())
            );
            $productsWithDiscounts = array_values($filteredProducts);
        }

        return array_slice($productsWithDiscounts, 0, $query->limit());
    }

    /**
     * @return Product[]
     */
    private function fetchProducts(GetProductsQuery $query): array
    {
        if ($query->category()) {
            return $this->productRepository->findByCategory($query->category());
        }

        return $this->productRepository->findAll();
    }
}
