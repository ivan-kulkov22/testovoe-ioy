<?php

declare(strict_types = 1);

namespace Raketa\BackendTestTask\Controller;

use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;
use Raketa\BackendTestTask\View\ProductsView;

readonly class GetProductsController
{
    public function __construct(
        private ProductsView $productsView
    ) {
    }

    public function get(RequestInterface $request): ResponseInterface
    {
        $response = new JsonResponse();

        try {
            $rawRequest = json_decode($request->getBody()->getContents(), true);
            
            if (!$rawRequest || !isset($rawRequest['category'])) {
                $response->getBody()->write(
                    json_encode(
                        ['error' => 'Missing required parameter: category'],
                        JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES
                    )
                );
                
                return $response
                    ->withHeader('Content-Type', 'application/json; charset=utf-8')
                    ->withStatus(400);
            }

            $products = $this->productsView->toArray($rawRequest['category']);
            
            $response->getBody()->write(
                json_encode(
                    $products,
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
