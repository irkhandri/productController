<?php

namespace App\Cache;

class FileCache implements CacheInterface
{
    // private string $cacheDir;

    public function __construct(private string $cacheDir)
    {
        $this->cacheDir = rtrim($cacheDir, DIRECTORY_SEPARATOR);

        if (!is_dir($this->cacheDir)) {
            mkdir($this->cacheDir, 0755, true);
        }
    }


    /**
     * Generates a unique file path for a given cache key.
     * @param string $key cache key.
     * @return string full path to the cache file.
     */
    private function path (string $key): string
    {
        return $this->cacheDir . DIRECTORY_SEPARATOR . md5($key) . '.tmp' ;
    }

    /**
     * Retrieves data from a cache file.
     * @param string $key unique identifier for the cached item.
     * * @return mixed|null The deserialized data or null if the file does not exist.
     */
    public function get(string $key)
    {
        $path = $this->path($key);

        $data = file_exists($path) ? file_get_contents($path) : false;

        return (is_string($data) && $data !== '') ? unserialize($data) : null;
    }

    /**
     * Stores data into a cache file using serialization.
     * @param string $key unique identifier for the item.
     * @param mixed $value data to be stored.
     * @return void
     */
    public function set (string $key, $value)
    {
        $data = serialize($value);
        file_put_contents($this->path($key), $data);
    }


}