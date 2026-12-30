<?php

declare(strict_types=1);

namespace SuperKernel\Server\Callbacks;

use Psr\EventDispatcher\EventDispatcherInterface;
use SuperKernel\Server\Event\Callbacks\OnBeforeReload;
use Swoole\Server;

/** @internal Adapts Swoole's native callback to the OnBeforeReload event; listen to that event instead. */
final readonly class BeforeReloadCallback
{
    public function __construct(private EventDispatcherInterface $eventDispatcher)
    {
    }

    public function __invoke(Server $server): void
    {
        $this->eventDispatcher->dispatch(
            new OnBeforeReload($server),
        );
    }
}
