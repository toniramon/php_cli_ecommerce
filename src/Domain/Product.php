<?php

declare(strict_types=1);

namespace App\Domain;

class Product
{
    private string $sku;
    private string $name;
    private string $category;
    private Price $price;

    public function __construct(string $sku, string $name, string $category, int $price)
    {
        $this->sku = $sku;
        $this->name = $name;
        $this->category = $category;
        $this->price = new Price($price);
    }

    public function getSku(): string
    {
        return $this->sku;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getCategory(): string
    {
        return $this->category;
    }

    public function getPrice(): Price
    {
        return $this->price;
    }

    public function applyDiscount(int $discountPercent): self
    {
        $product = clone $this;
        $product->price = $this->price->applyDiscount($discountPercent);
        return $product;
    }

    public function toArray(): array
    {
        return [
            'sku' => $this->sku,
            'name' => $this->name,
            'category' => $this->category,
            'price' => $this->price->toArray()
        ];
    }
}