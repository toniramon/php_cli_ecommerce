<?php

declare(strict_types=1);

namespace App\Tests\Unit;

use App\Domain\Product\ValueObject\Price;
use App\Domain\Product\Product;
use App\Domain\Product\Repository\ProductRepositoryInterface;
use App\Domain\Product\Service\DiscountService;
use App\Application\Service\ProductApplicationService;
use App\Application\Query\GetProductsQuery;
use App\Controller\ProductController;
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

class EcommerceTest extends TestCase
{
    // Price Value Object Tests

    // Test creating a Price object without discount - should have same original and final prices
    public function testPriceCreationWithoutDiscount(): void
    {
        $price = new Price(10000);

        $this->assertEquals(10000, $price->original());
        $this->assertEquals(10000, $price->final());
        $this->assertNull($price->discountPercentage());
        $this->assertEquals('EUR', $price->currency()->value());
    }

    // Test creating a Price object with discount - should calculate final price and percentage correctly
    public function testPriceCreationWithDiscount(): void
    {
        $price = new Price(10000, 7000, 30);

        $this->assertEquals(10000, $price->original());
        $this->assertEquals(7000, $price->final());
        $this->assertEquals(30, $price->discountPercentage());
        $this->assertEquals('EUR', $price->currency()->value());
    }

    // Test Price object serialization to array format
    public function testPriceToArray(): void
    {
        $price = new Price(10000, 7000, 30);
        $expected = [
            'original' => 10000,
            'final' => 7000,
            'discount_percentage' => '30%',
            'currency' => 'EUR'
        ];

        $this->assertEquals($expected, $price->toArray());
    }

    // Product Entity Tests

    // Test creating a Product object with all required properties
    public function testProductCreation(): void
    {
        $product = Product::create('SKU001', 'Test Product', 'boots', 10000);

        $this->assertEquals('SKU001', $product->id());
        $this->assertEquals('Test Product', $product->name());
        $this->assertEquals('boots', $product->category());
        $this->assertEquals(10000, $product->price()->original());
    }

    // Test applying discount to a product - should return new product instance with discounted price
    public function testProductApplyDiscount(): void
    {
        $product = Product::create('SKU001', 'Test Product', 'boots', 10000);
        $discountedProduct = $product->applyDiscount(30);

        $this->assertEquals(10000, $discountedProduct->price()->original());
        $this->assertEquals(7000, $discountedProduct->price()->final());
        $this->assertEquals(30, $discountedProduct->price()->discountPercentage());

        // Original product should remain unchanged
        $this->assertEquals(10000, $product->price()->final());
        $this->assertNull($product->price()->discountPercentage());
    }

    // Test Product object serialization to array format including nested price data
    public function testProductToArray(): void
    {
        $product = Product::create('SKU001', 'Test Product', 'boots', 10000);
        $expected = [
            'sku' => 'SKU001',
            'name' => 'Test Product',
            'category' => 'boots',
            'price' => [
                'original' => 10000,
                'final' => 10000,
                'discount_percentage' => null,
                'currency' => 'EUR'
            ]
        ];

        $this->assertEquals($expected, $product->toArray());
    }

    // DiscountService Tests

    // Test that DiscountService applies 30% discount to boots category products
    public function testDiscountServiceBootsCategory(): void
    {
        $discountService = new DiscountService();
        $product = Product::create('SKU001', 'Boots Product', 'boots', 10000);

        $discountedProduct = $discountService->applyDiscounts($product);

        $this->assertEquals(7000, $discountedProduct->price()->final());
        $this->assertEquals(30, $discountedProduct->price()->discountPercentage());
    }

    // Test that DiscountService applies 15% discount to special SKU '000003'
    public function testDiscountServiceSpecialSku(): void
    {
        $discountService = new DiscountService();
        $product = Product::create('000003', 'Special Product', 'sandals', 10000);

        $discountedProduct = $discountService->applyDiscounts($product);

        $this->assertEquals(8500, $discountedProduct->price()->final());
        $this->assertEquals(15, $discountedProduct->price()->discountPercentage());
    }

    // Test discount conflict resolution - when product has both category and SKU discount, higher discount wins
    public function testDiscountServiceConflictResolution(): void
    {
        $discountService = new DiscountService();
        // SKU 000003 in boots category - should get 30% (higher) not 15%
        $product = Product::create('000003', 'Special Boots', 'boots', 10000);

        $discountedProduct = $discountService->applyDiscounts($product);

        $this->assertEquals(7000, $discountedProduct->price()->final());
        $this->assertEquals(30, $discountedProduct->price()->discountPercentage());
    }

    // Test that DiscountService leaves product unchanged when no discount rules apply
    public function testDiscountServiceNoDiscount(): void
    {
        $discountService = new DiscountService();
        $product = Product::create('SKU001', 'Regular Product', 'sandals', 10000);

        $discountedProduct = $discountService->applyDiscounts($product);

        $this->assertEquals(10000, $discountedProduct->price()->final());
        $this->assertNull($discountedProduct->price()->discountPercentage());
    }

    // ProductService Tests

    // Test ProductService returns products with discounts applied and limits to 5 items
    public function testProductServiceGetProductsNoFilters(): void
    {
        $mockRepository = $this->createMockRepository();
        $discountService = new DiscountService();
        $productService = new ProductApplicationService($mockRepository, $discountService);

        $query = new GetProductsQuery();
        $products = $productService->getProducts($query);

        $this->assertCount(5, $products); // Should limit to 5
        $this->assertEquals(7000, $products[0]->price()->final()); // Boots discount applied
    }

    // Test ProductService filters by final price after discounts
    public function testProductServiceGetProductsFilterByFinalPrice(): void
    {
        $mockRepository = $this->createMockRepository();
        $discountService = new DiscountService();
        $productService = new ProductApplicationService($mockRepository, $discountService);

        // Filter by final price - should include products with original price 10000 but final price 7000 (boots discount)
        $query = new GetProductsQuery(null, 8000);
        $products = $productService->getProducts($query);

        $this->assertGreaterThan(0, count($products));
        foreach ($products as $product) {
            $this->assertLessThanOrEqual(8000, $product->price()->final());
        }
    }

    // ProductController Tests

    // Test ProductController returns HTTP 200 with JSON product data and full price structure
    public function testProductControllerGetProductsSuccess(): void
    {
        $mockService = $this->createMock(ProductApplicationService::class);
        $mockService->method('getProducts')
            ->willReturn([
                Product::create('SKU001', 'Test Product', 'boots', 10000)
            ]);

        $controller = new ProductController($mockService);
        $request = new Request();

        $response = $controller->getProducts($request);

        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $responseData = json_decode($response->getContent(), true);
        $this->assertCount(1, $responseData);
        $this->assertEquals('SKU001', $responseData[0]['sku']);
        $this->assertIsArray($responseData[0]['price']); // Returns full price object
        $this->assertArrayHasKey('original', $responseData[0]['price']);
        $this->assertArrayHasKey('final', $responseData[0]['price']);
    }

    // Test ProductController returns full price structure for discounted products
    public function testProductControllerGetProductsWithDiscountedPrice(): void
    {
        $mockService = $this->createMock(ProductApplicationService::class);
        $discountedProduct = (Product::create('SKU001', 'Test Product', 'boots', 10000))->applyDiscount(30);
        $mockService->method('getProducts')
            ->willReturn([$discountedProduct]);

        $controller = new ProductController($mockService);
        $request = new Request(['priceLessThan' => '90000']);

        $response = $controller->getProducts($request);

        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $responseData = json_decode($response->getContent(), true);
        $this->assertCount(1, $responseData);
        $this->assertEquals('SKU001', $responseData[0]['sku']);
        $this->assertIsArray($responseData[0]['price']);
        $this->assertEquals(10000, $responseData[0]['price']['original']);
        $this->assertEquals(7000, $responseData[0]['price']['final']);
    }

    // Helper Methods
    private function createMockRepository(): MockObject&ProductRepositoryInterface
    {
        $mockRepository = $this->createMock(ProductRepositoryInterface::class);

        $sampleProducts = [
            Product::create('SKU001', 'Boots 1', 'boots', 10000),
            Product::create('SKU002', 'Boots 2', 'boots', 8000),
            Product::create('SKU003', 'Boots 3', 'boots', 6000),
            Product::create('SKU004', 'Sandals 1', 'sandals', 7000),
            Product::create('SKU005', 'Sandals 2', 'sandals', 5000),
            Product::create('SKU006', 'Sneakers 1', 'sneakers', 9000),
        ];

        $mockRepository->method('findAll')->willReturn($sampleProducts);

        return $mockRepository;
    }
}
