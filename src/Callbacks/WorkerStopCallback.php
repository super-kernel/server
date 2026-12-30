<?php

declare(strict_types=1);

namespace SuperKernel\Server\Callbacks;

use Psr\EventDispatcher\EventDispatcherInterface;
use SuperKernel\Server\Event\Callbacks\OnWorkerStop;
use Swoole\Server;

/** @internal Adapts Swoole's native callback to the OnWorkerStop event; listen to that event instead. */
final readonly class WorkerStopCallback
{
    public function __construct(private EventDispatcherInterface $eventDispatcher)
    {
    }

    public function __invoke(Server $server, int $workerId): void
    {
        $this->eventDispatcher->dispatch(
            new OnWorkerStop($server, $workerId),
        );
    }
}
