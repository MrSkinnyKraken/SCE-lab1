<?php

namespace App\Service;

use Symfony\Component\Cache\Adapter\ApcuAdapter;
use Psr\Log\LoggerInterface;

class CacheManager
{
    private $cacheAdapter;

    public function __construct(private LoggerInterface $logger)
    {
        $this->cacheAdapter = new ApcuAdapter();
    }

    public function get(string $key)
    {
        $this->logger->info('I used the cache memory for key: ' . $key);
        return $this->cacheAdapter->getItem($key)->get();
    }

    public function set(string $key, $value, int $ttl = 3600): void
    {
        $cacheItem = $this->cacheAdapter->getItem($key);
        $cacheItem->set($value);
        $cacheItem->expiresAfter($ttl);
        $this->cacheAdapter->save($cacheItem);
    }
}
