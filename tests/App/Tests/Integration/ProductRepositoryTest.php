<?php

declare(strict_types=1);

namespace App\Tests\Integration;

use App\Domain\Product\Product;
use App\Infrastructure\Repository\JsonProductRepository;
use App\Infrastructure\Persistence\JsonDataLoader;
use PHPUnit\Framework\TestCase;

class ProductRepositoryTest extends TestCase
{
    // Test that ProductRepository can filter products by category using real file I/O
    public function testProductRepositoryFindByCategory(): void
    {
        $tempFile = tempnam(sys_get_temp_dir(), 'products');
        $data = [
            'products' => [
                ['sku' => '001', 'name' => 'Boots 1', 'category' => 'boots', 'price' => 10000],
                ['sku' => '002', 'name' => 'Sandals 1', 'category' => 'sandals', 'price' => 8000],
                ['sku' => '003', 'name' => 'Boots 2', 'category' => 'boots', 'price' => 12000]
            ]
        ];
        file_put_contents($tempFile, json_encode($data));

        try {
            $dataLoader = new JsonDataLoader();
            $repository = new JsonProductRepository($dataLoader, $tempFile);
            $bootsProducts = $repository->findByCategory('boots');

            $this->assertCount(2, $bootsProducts);
            foreach ($bootsProducts as $product) {
                $this->assertEquals('boots', $product->category());
            }
        } finally {
            unlink($tempFile);
        }
    }
}