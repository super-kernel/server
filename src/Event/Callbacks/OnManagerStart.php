<?php

declare(strict_types=1);

namespace SuperKernel\Server\Event\Callbacks;

use SuperKernel\Contract\EventInterface;
use Swoole\Server;

/**
 * Handles Swoole's main Server manager-start callback.
 */
final readonly class OnManagerStart implements EventInterface
{
    /**
     * Receives the main Server when its manager starts.
     */
    public function __construct(public Server $server)
    {
    }
}
