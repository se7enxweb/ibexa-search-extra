<?php

declare(strict_types=1);

namespace Netgen\IbexaSearchExtra\Tests\Integration\SetupFactory;

use Ibexa\Tests\Integration\Core\Persistence\MongoDb\SetupFactory;
use Symfony\Component\Config\FileLocator;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Loader\YamlFileLoader;

/**
 * Runs the integration tests on MongoDB. DATABASE_URL has to be a mongodb:// address.
 */
class MongoDb extends SetupFactory
{
    protected function externalBuildContainer(ContainerBuilder $containerBuilder): void
    {
        parent::externalBuildContainer($containerBuilder);

        $loader = new YamlFileLoader(
            $containerBuilder,
            new FileLocator(__DIR__ . '/../../../../lib/Resources/config/'),
        );

        // Both, as in an installation: core has to choose the ones for MongoDB
        $loader->load('search/legacy.yaml');
        $loader->load('search/mongodb.yaml');
    }
}
