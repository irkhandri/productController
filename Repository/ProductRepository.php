<?php

namespace App\Repository;

use App\Driver\DatabaseDriverInterface;

class ProductRepository
{
    public function __construct(
        private DatabaseDriverInterface $driver
    )
    {}

    /**
     * Finds a single product by identifier.
     * @param string $id unique identifier of the product.
     * @return array|null product data or null if not found.
     */
    public function find(string $id): ?array
    {
        return $this->driver->getProduct($id);
    }

}