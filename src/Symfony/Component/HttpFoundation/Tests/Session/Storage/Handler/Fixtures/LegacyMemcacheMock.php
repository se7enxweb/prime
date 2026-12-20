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
 * Mockable stand-in for \Memcache on PHP 7 (memcache extension 4.x).
 *
 * The extension's reflection data has no parameter names, which PHPUnit 9
 * cannot generate mock methods from; these declarations give it names for
 * the methods MemcacheSessionHandler calls.
 */
class LegacyMemcacheMock extends \Memcache
{
    public function get($key, &$flags = null, &$cas = null)
    {
        return false;
    }

    public function set($key, $value = null, $flags = null, $exptime = null, $cas = null)
    {
        return false;
    }

    public function delete($key, $exptime = null)
    {
        return false;
    }
}
