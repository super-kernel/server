<?php

declare(strict_types=1);

namespace SuperKernel\Server\Event\Callbacks;

use SuperKernel\Contract\EventInterface;
use Swoole\Server;

/**
 * Handles Swoole's main Server shutdown callback.
 */
final readonly class OnShutdown implements EventInterface
{
    /**
     * Receives the main Server after Swoole has shut it down.
     */
    public function __construct(public Server $server)
    {
    }
}
