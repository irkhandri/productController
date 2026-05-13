<?php

namespace App\Cache;

interface CacheInterface
{

    /**
     * Return an item from the cache by its unique key.
     *
     * @param string $key unique identifier for the cached item.
     * * @return mixed|null cached value, or null if the item is not found.
     */
    public function get(string $key);

    /**
     * Set value to cache by key.
     *
     * @param string $key unique identifier for the item being stored.
     * @param mixed $value data to be stored.
     * @return void
     */
    public function set(string $key, $value);


}