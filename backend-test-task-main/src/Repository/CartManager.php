<?php

declare(strict_types = 1);

namespace Raketa\BackendTestTask\Repository;

use Psr\Log\LoggerInterface;
use Raketa\BackendTestTask\Domain\Cart;
use Raketa\BackendTestTask\Domain\Customer;
use Raketa\BackendTestTask\Infrastructure\ConnectorException;
use Raketa\BackendTestTask\Infrastructure\ConnectorFacade;
use Raketa\BackendTestTask\Infrastructure\SessionManager;
use Ramsey\Uuid\Uuid;

class CartManager
{
    private ConnectorFacade $connectorFacade;
    private ?LoggerInterface $logger = null;

    public function __construct(ConnectorFacade $connectorFacade)
    {
        $this->connectorFacade = $connectorFacade;
    }

    public function setLogger(LoggerInterface $logger): void
    {
        $this->logger = $logger;
    }

    public function saveCart(Cart $cart): void
    {
        try {
            if ($this->connectorFacade->connector) {
                $this->connectorFacade->connector->set($this->getCartKey(), $cart);
            }
        } catch (ConnectorException $e) {
            $this->logger?->error('Failed to save cart', [
                'error' => $e->getMessage(),
                'cart_uuid' => $cart->getUuid(),
            ]);
            throw $e;
        }
    }

    public function getCart(): ?Cart
    {
        try {
            if ($this->connectorFacade->connector) {
                return $this->connectorFacade->connector->get($this->getCartKey());
            }
        } catch (ConnectorException $e) {
            $this->logger?->error('Failed to get cart', [
                'error' => $e->getMessage(),
                'session_id' => $this->getCartKey(),
            ]);
        }

        return null;
    }

    public function createNewCart(Customer $customer, string $paymentMethod = 'card'): Cart
    {
        return new Cart(
            Uuid::uuid4()->toString(),
            $customer,
            $paymentMethod,
            []
        );
    }

    private function getCartKey(): string
    {
        return 'cart:' . SessionManager::getId();
    }
}
