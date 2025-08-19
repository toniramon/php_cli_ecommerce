<?php

declare(strict_types=1);

namespace App\Repository;

use App\Interface\ProductRepositoryInterface;
use App\Domain\Product;

class ProductRepository implements ProductRepositoryInterface
{
    private array $products;

    public function __construct(string $jsonFilePath)
    {
        $this->loadProducts($jsonFilePath);
    }

    public function findAll(): array
    {
        return $this->products;
    }

    public function findByCategory(string $category): array
    {
        return array_filter($this->products, fn(Product $product) => $product->getCategory() === $category);
    }

    public function findByMaxPrice(int $maxPrice): array
    {
        return array_filter($this->products, fn(Product $product) => $product->getPrice()->getOriginal() <= $maxPrice);
    }

    public function findByCategoryAndMaxPrice(string $category, int $maxPrice): array
    {
        return array_filter(
            $this->products,
            fn(Product $product) => $product->getCategory() === $category && $product->getPrice()->getOriginal() <= $maxPrice
        );
    }

    private function loadProducts(string $jsonFilePath): void
    {
        if (!file_exists($jsonFilePath)) {
            throw new \RuntimeException("Products file not found: {$jsonFilePath}");
        }

        $jsonContent = file_get_contents($jsonFilePath);
        if ($jsonContent === false) {
            throw new \RuntimeException("Could not read products file: {$jsonFilePath}");
        }

        $data = json_decode($jsonContent, true, 512, JSON_THROW_ON_ERROR);

        if (!isset($data['products']) || !is_array($data['products'])) {
            throw new \RuntimeException("Invalid products data structure in: {$jsonFilePath}");
        }

        $this->products = [];
        foreach ($data['products'] as $productData) {
            $this->validateProductData($productData);

            $this->products[] = new Product(
                $productData['sku'],
                $productData['name'],
                $productData['category'],
                $productData['price']
            );
        }
    }

    private function validateProductData(mixed $productData): void
    {
        if (!is_array($productData)) {
            throw new \RuntimeException("Invalid product data: must be an array");
        }

        $requiredFields = ['sku', 'name', 'category', 'price'];
        foreach ($requiredFields as $field) {
            if (!isset($productData[$field])) {
                throw new \RuntimeException("Missing required field: {$field}");
            }
        }

        if (!is_int($productData['price']) || $productData['price'] < 0) {
            throw new \RuntimeException("Price must be a non-negative integer");
        }
    }
}