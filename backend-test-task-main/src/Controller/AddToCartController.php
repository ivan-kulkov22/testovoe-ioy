<?php

declare(strict_types = 1);

namespace Raketa\BackendTestTask\Controller;

use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;
use Raketa\BackendTestTask\Domain\CartItem;
use Raketa\BackendTestTask\Domain\Customer;
use Raketa\BackendTestTask\Repository\CartManager;
use Raketa\BackendTestTask\Repository\ProductRepository;
use Raketa\BackendTestTask\View\CartView;
use Ramsey\Uuid\Uuid;

readonly class AddToCartController
{
    public function __construct(
        private ProductRepository $productRepository,
        private CartView $cartView,
        private CartManager $cartManager,
    ) {
    }

    public function post(RequestInterface $request): ResponseInterface
    {
        $response = new JsonResponse();
        
        try {
            $rawRequest = json_decode($request->getBody()->getContents(), true);
            
            // Validate input
            if (!$rawRequest || !isset($rawRequest['productUuid']) || !isset($rawRequest['quantity'])) {
                $response->getBody()->write(
                    json_encode(
                        ['error' => 'Missing required parameters: productUuid, quantity'],
                        JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES
                    )
                );
                
                return $response
                    ->withHeader('Content-Type', 'application/json; charset=utf-8')
                    ->withStatus(400);
            }

            if (!is_int($rawRequest['quantity']) || $rawRequest['quantity'] <= 0) {
                $response->getBody()->write(
                    json_encode(
                        ['error' => 'Quantity must be a positive integer'],
                        JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES
                    )
                );
                
                return $response
                    ->withHeader('Content-Type', 'application/json; charset=utf-8')
                    ->withStatus(400);
            }

            // Get product
            $product = $this->productRepository->getByUuid($rawRequest['productUuid']);

            // Get or create cart
            $cart = $this->cartManager->getCart();
            if (!$cart) {
                // Create a dummy customer for now - in real app this would come from session/auth
                $customer = new Customer(
                    1,
                    'John',
                    'Doe',
                    'Smith',
                    'john.doe@example.com'
                );
                $cart = $this->cartManager->createNewCart($customer);
            }

            // Add item to cart
            $cart->addItem(new CartItem(
                Uuid::uuid4()->toString(),
                $product->getUuid(),
                $product->getPrice(),
                $rawRequest['quantity'],
            ));

            // Save cart
            $this->cartManager->saveCart($cart);

            $response->getBody()->write(
                json_encode(
                    [
                        'status' => 'success',
                        'message' => 'Product added to cart',
                        'cart' => $this->cartView->toArray($cart)
                    ],
                    JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES
                )
            );

            return $response
                ->withHeader('Content-Type', 'application/json; charset=utf-8')
                ->withStatus(200);
                
        } catch (\Exception $e) {
            $response->getBody()->write(
                json_encode(
                    ['error' => 'Internal server error', 'message' => $e->getMessage()],
                    JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES
                )
            );

            return $response
                ->withHeader('Content-Type', 'application/json; charset=utf-8')
                ->withStatus(500);
        }
    }
}
