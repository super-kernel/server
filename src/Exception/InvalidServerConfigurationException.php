<?php

declare(strict_types=1);

namespace SuperKernel\Server\Exception;

use InvalidArgumentException;
use Psr\Container\ContainerExceptionInterface;

/**
 * Reports an application's SwooleServerConfigInterface source that breaks the Server configuration contract.
 */
final class InvalidServerConfigurationException extends InvalidArgumentException implements
    ServerExceptionInterface,
    ContainerExceptionInterface
{
}
