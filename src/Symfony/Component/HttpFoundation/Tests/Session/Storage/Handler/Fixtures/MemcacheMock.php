<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Symfony\Component\HttpFoundation\Tests\Session\Storage\Handler\Fixtures;

/**
 * Mockable stand-in for \Memcache with the typed signatures of the PHP 8 memcache extension.
 *
 * Loaded only on PHP 8.0+ (the union types do not parse on PHP 7.4, where \Memcache itself is mocked).
 */
class MemcacheMock extends \Memcache
{
    public function setserverparams(string $host, ?int $tcp_port = null, ?float $timeout = null, ?int $retry_interval = null, ?bool $status = null, $failure_callback = null): bool { return true; }
    public function getserverstatus(string $host, ?int $tcp_port = null): int|bool { return false; }
    public function add(array|string $key, mixed $value = null, ?int $flags = null, ?int $exptime = null, ?int $cas = null): bool { return false; }
    public function set(array|string $key, mixed $value = null, ?int $flags = null, ?int $exptime = null, ?int $cas = null): bool { return false; }
    public function replace(array|string $key, mixed $value = null, ?int $flags = null, ?int $exptime = null, ?int $cas = null): bool { return false; }
    public function cas(array|string $key, mixed $value = null, ?int $flags = null, ?int $exptime = null, ?int $cas = null): bool { return false; }
    public function append(array|string $key, mixed $value = null, ?int $flags = null, ?int $exptime = null, ?int $cas = null): bool { return false; }
    public function prepend(array|string $key, mixed $value = null, ?int $flags = null, ?int $exptime = null, ?int $cas = null): bool { return false; }
    public function delete(array|string $key, ?int $exptime = null): array|bool { return false; }
    public function getstats(?string $type = null, ?int $slabid = null, ?int $limit = null): array|bool { return false; }
    public function getextendedstats(?string $type = null, ?int $slabid = null, ?int $limit = null): array|bool { return false; }
    public function setcompressthreshold(int $threshold, ?float $min_savings = null): bool { return false; }
    public function increment(array|string $key, ?int $value = null, ?int $defval = null, ?int $exptime = null): array|int|bool { return false; }
    public function decrement(array|string $key, ?int $value = null, ?int $defval = null, ?int $exptime = null): array|int|bool { return false; }
    public function flush(?int $delay = null): bool { return false; }
}
