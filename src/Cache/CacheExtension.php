<?php

declare(strict_types=1);

namespace SiloKit\Cache;

use SiloKit\Contracts\Module\Extension;

/**
 * Registry entry for the cache module: `$kit->extension('cache')`.
 * Skeleton only. Its capabilities come after its contracts are drafted in Silokit/contracts.
 */
final class CacheExtension implements Extension
{
    public static function name(): string
    {
        return 'cache';
    }
}
