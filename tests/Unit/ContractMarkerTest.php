<?php

declare(strict_types=1);

namespace SuperKernel\Server\Tests\Unit;

use InvalidArgumentException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Psr\Container\ContainerExceptionInterface;
use SuperKernel\Contract\EventInterface;
use SuperKernel\Server\Exception\InvalidServerConfigurationException;
use SuperKernel\Server\Exception\ServerExceptionInterface;

use function basename;
use function glob;
use function is_a;

final class ContractMarkerTest extends TestCase
{
    /** @return iterable<string, array{class-string}> */
    public static function callbackEvents(): iterable
    {
        foreach (glob(__DIR__ . '/../../src/Event/Callbacks/On*.php') ?: [] as $file) {
            $name = basename($file, '.php');

            yield $name => [
                'SuperKernel\Server\Event\Callbacks\\' . $name,
            ];
        }
    }

    /** @return iterable<string, array{class-string}> */
    public static function exceptions(): iterable
    {
        foreach (glob(__DIR__ . '/../../src/Exception/*Exception.php') ?: [] as $file) {
            $name = basename($file, '.php');

            yield $name => [
                'SuperKernel\Server\Exception\\' . $name,
            ];
        }
    }

    /** @param class-string $event */
    #[DataProvider('callbackEvents')]
    public function testEveryCallbackEventIsAFrameworkEvent(string $event): void
    {
        self::assertTrue(is_a($event, EventInterface::class, true));
    }

    /** @param class-string $exception */
    #[DataProvider('exceptions')]
    public function testEveryExceptionImplementsTheMarker(string $exception): void
    {
        self::assertTrue(is_a($exception, ServerExceptionInterface::class, true));
    }

    public function testInvalidConfigurationIsAnInvalidArgumentThatTheContainerPassesThrough(): void
    {
        self::assertTrue(is_a(InvalidServerConfigurationException::class, InvalidArgumentException::class, true));
        self::assertTrue(is_a(InvalidServerConfigurationException::class, ContainerExceptionInterface::class, true));
    }
}
