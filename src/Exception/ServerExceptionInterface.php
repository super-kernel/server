<?php

declare(strict_types=1);

namespace SuperKernel\Server\Exception;

use Throwable;

/**
 * Marks failures owned by the Server component, so that callers can catch every one of them.
 */
interface ServerExceptionInterface extends Throwable
{
}
