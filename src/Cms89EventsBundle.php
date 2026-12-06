<?php

declare(strict_types=1);

namespace Cms89\Events;

use App\Plugins\Contracts\PluginBundle;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;
use Symfony\Component\HttpKernel\Bundle\AbstractBundle;

final class Cms89EventsBundle extends AbstractBundle implements PluginBundle
{
    public function pluginId(): string
    {
        return EventsPlugin::ID;
    }

    public function prependExtension(ContainerConfigurator $configurator, ContainerBuilder $container): void
    {
        $container->prependExtensionConfig('doctrine', ['orm' => ['mappings' => ['Cms89Events' => [
            'type' => 'attribute',
            'is_bundle' => false,
            'dir' => $this->getPath().'/src/Domain',
            'prefix' => 'Cms89\\Events\\Domain',
        ]]]]);
        $container->prependExtensionConfig('framework', ['rate_limiter' => [
            'cms89_events_cover_uploads' => ['policy' => 'sliding_window', 'limit' => 12, 'interval' => '1 hour'],
        ]]);
        $container->prependExtensionConfig('doctrine_migrations', ['migrations_paths' => [
            'Cms89\\Events\\Migrations' => $this->getPath().'/migrations',
        ]]);
    }

    public function loadExtension(array $config, ContainerConfigurator $configurator, ContainerBuilder $container): void
    {
        $configurator->import('../config/services.php');
    }
}
