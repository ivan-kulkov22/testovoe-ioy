<?php

declare(strict_types = 1);

namespace Raketa\BackendTestTask\Domain;

final readonly class Customer
{
    public function __construct(
        private int $id,
        private string $firstName,
        private string $lastName,
        private string $middleName,
        private string $email,
    ) {
        if ($this->id <= 0) {
            throw new \InvalidArgumentException('Customer ID must be greater than 0');
        }
        
        if (empty($this->firstName) || empty($this->lastName)) {
            throw new \InvalidArgumentException('First name and last name are required');
        }
        
        if (!filter_var($this->email, FILTER_VALIDATE_EMAIL)) {
            throw new \InvalidArgumentException('Invalid email address');
        }
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getFirstName(): string
    {
        return $this->firstName;
    }

    public function getLastName(): string
    {
        return $this->lastName;
    }

    public function getMiddleName(): string
    {
        return $this->middleName;
    }

    public function getEmail(): string
    {
        return $this->email;
    }
}
