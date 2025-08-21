<?php

declare(strict_types=1);

namespace App\Infrastructure\Repository;

use App\Domain\Product\Product;
use App\Domain\Product\Repository\ProductRepositoryInterface;
use App\Infrastructure\Persistence\DataLoaderInterface;

class JsonProductRepository implements ProductRepositoryInterface
{
    private DataLoaderInterface $dataLoader;
    private string $jsonFilePath;
    private ?array $products = null;

    public function __construct(DataLoaderInterface $dataLoader, string $jsonFilePath)
    {
        $this->dataLoader = $dataLoader;
        $this->jsonFilePath = $jsonFilePath;
    }

    public function findAll(): array
    {
        return $this->getProducts();
    }

    public function findByCategory(string $category): array
    {
        return array_filter(
            $this->getProducts(),
            fn(Product $product) => $product->belongsToCategory($category)
        );
    }

    public function findById(string $id): ?Product
    {
        foreach ($this->getProducts() as $product) {
            if ($product->id() === $id) {
                return $product;
            }
        }
        
        return null;
    }

    public function save(Product $product): void
    {
        throw new \RuntimeException('Save operation not supported in JSON repository');
    }

    /**
     * @return Product[]
     */
    private function getProducts(): array
    {
        if ($this->products === null) {
            $this->loadProducts();
        }
        
        return $this->products;
    }

    private function loadProducts(): void
    {
        $data = $this->dataLoader->load($this->jsonFilePath);

        if (!isset($data['products']) || !is_array($data['products'])) {
            throw new \RuntimeException("Invalid products data structure in: {$this->jsonFilePath}");
        }

        $this->products = [];
        foreach ($data['products'] as $productData) {
            $this->validateProductData($productData);

            $this->products[] = Product::create(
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
