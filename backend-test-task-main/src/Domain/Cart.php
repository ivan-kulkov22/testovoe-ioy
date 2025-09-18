<?php

declare(strict_types = 1);

namespace Raketa\BackendTestTask\Domain;

final class Cart
{
    /**
     * @param CartItem[] $items
     */
    public function __construct(
        private readonly string $uuid,
        private readonly Customer $customer,
        private readonly string $paymentMethod,
        private array $items = [],
    ) {
    }

    public function getUuid(): string
    {
        return $this->uuid;
    }

    public function getCustomer(): Customer
    {
        return $this->customer;
    }

    public function getPaymentMethod(): string
    {
        return $this->paymentMethod;
    }

    /**
     * @return CartItem[]
     */
    public function getItems(): array
    {
        return $this->items;
    }

    public function addItem(CartItem $item): void
    {
        // Check if product already exists in cart and update quantity
        foreach ($this->items as $existingItem) {
            if ($existingItem->getProductUuid() === $item->getProductUuid()) {
                // Update existing item quantity
                $this->items = array_map(
                    fn(CartItem $cartItem) => $cartItem->getProductUuid() === $item->getProductUuid()
                        ? new CartItem(
                            $cartItem->getUuid(),
                            $cartItem->getProductUuid(),
                            $cartItem->getPrice(),
                            $cartItem->getQuantity() + $item->getQuantity()
                        )
                        : $cartItem,
                    $this->items
                );
                return;
            }
        }
        
        // Add new item
        $this->items[] = $item;
    }

    public function removeItem(string $itemUuid): void
    {
        $this->items = array_filter(
            $this->items,
            fn(CartItem $item) => $item->getUuid() !== $itemUuid
        );
        $this->items = array_values($this->items); // Re-index array
    }

    public function getItemsCount(): int
    {
        return array_sum(array_map(fn(CartItem $item) => $item->getQuantity(), $this->items));
    }

    public function getTotalPrice(): float
    {
        return array_sum(array_map(fn(CartItem $item) => $item->getPrice() * $item->getQuantity(), $this->items));
    }
}
