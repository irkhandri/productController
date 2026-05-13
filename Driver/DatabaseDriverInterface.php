<?php

namespace App\Driver;

interface DatabaseDriverInterface
{

    /**
     * Retrieves a raw record for a specific product from the data source.
     * @param string $id unique identifier of the product.
     * @return array|null array of product data, or null if not found.
     */
    public function getProduct(string $id): ?array;

}