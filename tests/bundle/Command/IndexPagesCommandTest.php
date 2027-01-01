<?php

declare(strict_types=1);

namespace Netgen\IbexaSearchExtraBundle\Tests\Command;

use Netgen\Bundle\IbexaSearchExtraBundle\Command\IndexPagesCommand;
use PHPUnit\Framework\TestCase;
use ReflectionClass;
use ReflectionMethod;
use ReflectionProperty;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Command\LazyCommand;
use Symfony\Component\Console\DependencyInjection\AddConsoleCommandPass;
use Symfony\Component\DependencyInjection\ContainerBuilder;

/**
 * The console reads name and description from the attribute and creates the command only when it runs.
 */
final class IndexPagesCommandTest extends TestCase
{
    public function testTheListOfCommandsCreatesNoCommand(): void
    {
        $class = IndexPagesCommand::class;
        $expected = (new ReflectionClass($class))->newInstanceWithoutConstructor();
        (new ReflectionMethod(Command::class, '__construct'))->invoke($expected, (new ReflectionProperty($class, 'defaultName'))->getValue());
        // Without arguments: creating the command would fail
        $container = new ContainerBuilder();
        $container->register($class, $class)->addTag('console.command');
        $container->addCompilerPass(new AddConsoleCommandPass());
        $container->compile();
        $loader = $container->get('console.command_loader');

        self::assertSame([$expected->getName(), ...$expected->getAliases()], $loader->getNames());
        foreach ($loader->getNames() as $name) {
            $command = $loader->get($name);
            self::assertInstanceOf(LazyCommand::class, $command);
            self::assertSame($expected->getName(), $command->getName());
            self::assertSame($expected->getAliases(), $command->getAliases());
            self::assertSame($expected->getDescription(), $command->getDescription());
            self::assertSame($expected->isHidden(), $command->isHidden());
        }
    }
}
