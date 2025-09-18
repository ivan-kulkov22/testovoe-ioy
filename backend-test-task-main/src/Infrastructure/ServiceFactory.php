<?php

declare(strict_types = 1);

namespace Raketa\BackendTestTask\Infrastructure;

use Doctrine\DBAL\Connection;
use Doctrine\DBAL\DriverManager;
use Psr\Log\LoggerInterface;
use Psr\Log\NullLogger;
use Raketa\BackendTestTask\Repository\CartManager;
use Raketa\BackendTestTask\Repository\ProductRepository;
use Raketa\BackendTestTask\View\CartView;
use Raketa\BackendTestTask\View\ProductsView;

/**
 * Simple service factory for dependency injection
 */
class ServiceFactory
{
    private static ?self $instance = null;
    private ?Connection $connection = null;
    private ?LoggerInterface $logger = null;
    private ?ConnectorFacade $connectorFacade = null;
    private ?ProductRepository $productRepository = null;
    private ?CartManager $cartManager = null;
    private ?CartView $cartView = null;
    private ?ProductsView $productsView = null;

    private function __construct() {}

    public static function getInstance(): self
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function getConnection(): Connection
    {
        if ($this->connection === null) {
            // In a real application, these would come from configuration
            $this->connection = DriverManager::getConnection([
                'driver' => 'pdo_mysql',
                'host' => $_ENV['DB_HOST'] ?? 'localhost',
                'dbname' => $_ENV['DB_NAME'] ?? 'test_db',
                'user' => $_ENV['DB_USER'] ?? 'root',
                'password' => $_ENV['DB_PASSWORD'] ?? '',
                'charset' => 'utf8mb4',
            ]);
        }
        return $this->connection;
    }

    public function getLogger(): LoggerInterface
    {
        if ($this->logger === null) {
            // In a real application, this would be a proper logger
            $this->logger = new NullLogger();
        }
        return $this->logger;
    }

    public function getConnectorFacade(): ConnectorFacade
    {
        if ($this->connectorFacade === null) {
            $this->connectorFacade = new ConnectorFacade(
                $_ENV['REDIS_HOST'] ?? 'localhost',
                (int) ($_ENV['REDIS_PORT'] ?? 6379),
                $_ENV['REDIS_PASSWORD'] ?? null,
                (int) ($_ENV['REDIS_DB'] ?? 1)
            );
            
            try {
                $this->connectorFacade->build();
            } catch (ConnectorException $e) {
                $this->getLogger()->error('Failed to connect to Redis', ['error' => $e->getMessage()]);
            }
        }
        return $this->connectorFacade;
    }

    public function getProductRepository(): ProductRepository
    {
        if ($this->productRepository === null) {
            $this->productRepository = new ProductRepository($this->getConnection());
        }
        return $this->productRepository;
    }

    public function getCartManager(): CartManager
    {
        if ($this->cartManager === null) {
            $this->cartManager = new CartManager($this->getConnectorFacade());
            $this->cartManager->setLogger($this->getLogger());
        }
        return $this->cartManager;
    }

    public function getCartView(): CartView
    {
        if ($this->cartView === null) {
            $this->cartView = new CartView($this->getProductRepository());
        }
        return $this->cartView;
    }

    public function getProductsView(): ProductsView
    {
        if ($this->productsView === null) {
            $this->productsView = new ProductsView($this->getProductRepository());
        }
        return $this->productsView;
    }
}
