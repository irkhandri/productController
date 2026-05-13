<?php

namespace App\Driver;


class FakeDriver implements DatabaseDriverInterface
{

    /**
     * Simulates fetching product data from a database.
     * @param string $id product identifier.
     * @return array|null array simulating a database row, or null.
     */
    public function getProduct(string $id): ?array
    {
         return [
            'id' => $id,
            'name' =>  'I am fake product from fake DB',
            'someting' => 'smth'
         ];
    }
}