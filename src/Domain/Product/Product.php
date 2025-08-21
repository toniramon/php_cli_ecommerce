<?php

declare(strict_types=1);

namespace App\Domain\Product;

use App\Domain\Product\Event\ProductDiscountApplied;
use App\Domain\Product\ValueObject\Price;

class Product
{
    private string $id;
    private string $name;
    private string $category;
    private Price $price;
    private array $domainEvents = [];

    public function __construct(string $id, string $name, string $category, Price $price)
    {
        $this->validateId($id);
        $this->validateName($name);
        $this->validateCategory($category);
        
        $this->id = $id;
        $this->name = $name;
        $this->category = strtolower(trim($category));
        $this->price = $price;
    }

    public static function create(string $id, string $name, string $category, int $price): self
    {
        return new self($id, $name, $category, Price::fromOriginal($price));
    }

    public function id(): string
    {
        return $this->id;
    }

    public function name(): string
    {
        return $this->name;
    }

    public function category(): string
    {
        return $this->category;
    }

    public function price(): Price
    {
        return $this->price;
    }

    public function applyDiscount(int $discountPercent): self
    {
        $newPrice = $this->price->applyDiscount($discountPercent);
        
        $product = new self($this->id, $this->name, $this->category, $newPrice);
        
        $product->recordEvent(new ProductDiscountApplied(
            $this->id,
            $discountPercent,
            $this->price->original(),
            $newPrice->final()
        ));
        
        return $product;
    }

    public function belongsToCategory(string $category): bool
    {
        return $this->category === strtolower(trim($category));
    }

    public function isPriceLessThanOrEqual(int $maxPrice): bool
    {
        return $this->price->isLessThanOrEqual($maxPrice);
    }

    public function isEligibleForCategoryDiscount(): bool
    {
        return $this->category === 'boots';
    }

    public function isSpecialProduct(): bool
    {
        return $this->id === '000003';
    }

    public function updateName(string $name): void
    {
        $this->validateName($name);
        $this->name = $name;
    }

    public function updateCategory(string $category): void
    {
        $this->validateCategory($category);
        $this->category = strtolower(trim($category));
    }

    public function updatePrice(Price $price): void
    {
        $this->price = $price;
    }

    /**
     * @return array<ProductDiscountApplied>
     */
    public function releaseEvents(): array
    {
        $events = $this->domainEvents;
        $this->domainEvents = [];
        return $events;
    }

    private function recordEvent(ProductDiscountApplied $event): void
    {
        $this->domainEvents[] = $event;
    }

    private function validateId(string $id): void
    {
        if (empty(trim($id))) {
            throw new \InvalidArgumentException('Product ID cannot be empty');
        }
    }

    private function validateName(string $name): void
    {
        $trimmed = trim($name);
        if (empty($trimmed)) {
            throw new \InvalidArgumentException('Product name cannot be empty');
        }
        if (strlen($trimmed) > 255) {
            throw new \InvalidArgumentException('Product name cannot exceed 255 characters');
        }
    }

    private function validateCategory(string $category): void
    {
        if (empty(trim($category))) {
            throw new \InvalidArgumentException('Category cannot be empty');
        }
    }

    public function toArray(): array
    {
        return [
            'sku' => $this->id,
            'name' => $this->name,
            'category' => $this->category,
            'price' => $this->price->toArray()
        ];
    }
}
