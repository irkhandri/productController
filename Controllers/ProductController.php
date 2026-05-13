<?php

namespace App\Controller;

use App\Cache\CacheInterface;
use App\Cache\FileCache;
use App\Counter\QueryCounterInterface;
use App\Repository\ProductRepository;
use CachingIterator;

class ProductController
{

    private const CACHE_PREFIX = 'product_';

    public function __construct(
        private ProductRepository $repository,
        private CacheInterface $cache,
        private QueryCounterInterface $queryCounter,
    )
    { }

    /**
     * Retrieves product details, providing caching and view counting.
     * 
     * @param int $id unique product ID.
     * @return string JSON-encoded product data including the current view count..
     */
    public function detail (int $id): string {
        $key = self::CACHE_PREFIX . $id;

        $product = $this->cache->get($key);

        if (!$product) {
            $product = $this->repository->find($id);
            $this->cache->set($key, $product);
        }

        $viewCounter = $this->queryCounter->increment((string)$id);

        if (is_array($product))
            $product['view_count'] = $viewCounter;

        return json_encode ($product);
    }


}
