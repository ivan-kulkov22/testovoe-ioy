<?php

declare(strict_types = 1);

namespace Raketa\BackendTestTask\Domain;

final readonly class CartItem
{
    public function __construct(
        public string $uuid,
        public string $productUuid,
        public float $price,
        public int $quantity,
    ) {
        if ($this->quantity <= 0) {
            throw new \InvalidArgumentException('Quantity must be greater than 0');
        }
        
        if ($this->price < 0) {
            throw new \InvalidArgumentException('Price cannot be negative');
        }
        
        if (empty($this->uuid) || empty($this->productUuid)) {
            throw new \InvalidArgumentException('UUID and productUuid cannot be empty');
        }
    }

    public function getUuid(): string
    {
        return $this->uuid;
    }

    public function getProductUuid(): string
    {
        return $this->productUuid;
    }

    public function getPrice(): float
    {
        return $this->price;
    }

    public function getQuantity(): int
    {
        return $this->quantity;
    }
}
