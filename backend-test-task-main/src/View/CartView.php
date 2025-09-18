<?php

declare(strict_types = 1);

namespace Raketa\BackendTestTask\View;

use Raketa\BackendTestTask\Domain\Cart;
use Raketa\BackendTestTask\Repository\ProductRepository;

readonly class CartView
{
    public function __construct(
        private ProductRepository $productRepository
    ) {
    }

    public function toArray(Cart $cart): array
    {
        $data = [
            'uuid' => $cart->getUuid(),
            'customer' => [
                'id' => $cart->getCustomer()->getId(),
                'name' => implode(' ', [
                    $cart->getCustomer()->getLastName(),
                    $cart->getCustomer()->getFirstName(),
                    $cart->getCustomer()->getMiddleName(),
                ]),
                'email' => $cart->getCustomer()->getEmail(),
            ],
            'payment_method' => $cart->getPaymentMethod(),
        ];

        $total = 0;
        $data['items'] = [];
        foreach ($cart->getItems() as $item) {
            $itemTotal = $item->getPrice() * $item->getQuantity();
            $total += $itemTotal;
            
            try {
                $product = $this->productRepository->getByUuid($item->getProductUuid());
                
                $data['items'][] = [
                    'uuid' => $item->getUuid(),
                    'price' => $item->getPrice(),
                    'item_total' => $itemTotal,
                    'quantity' => $item->getQuantity(),
                    'product' => [
                        'id' => $product->getId(),
                        'uuid' => $product->getUuid(),
                        'name' => $product->getName(),
                        'thumbnail' => $product->getThumbnail(),
                        'price' => $product->getPrice(),
                    ],
                ];
            } catch (\Exception $e) {
                // If product not found, still include item but with limited info
                $data['items'][] = [
                    'uuid' => $item->getUuid(),
                    'price' => $item->getPrice(),
                    'item_total' => $itemTotal,
                    'quantity' => $item->getQuantity(),
                    'product' => [
                        'uuid' => $item->getProductUuid(),
                        'name' => 'Product not found',
                        'error' => 'Product no longer available',
                    ],
                ];
            }
        }

        $data['total'] = $total;

        return $data;
    }
}
