<?php

namespace App\Counter;

interface QueryCounterInterface
{

    /**
     * Increments the view count for a given product.
     * @param string $productId unique identifier of the product.
     * @return int updated view count after the increment.
     */
    public function increment(string $productId): int;

}