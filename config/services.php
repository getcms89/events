<?php

declare(strict_types=1);

use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;

return static function (ContainerConfigurator $container): void {
    $container->services()->defaults()->autowire()->autoconfigure()
        ->load('Cms89\\Events\\', '../src/')
        ->exclude(['../src/Cms89EventsBundle.php', '../src/Domain/', '../src/UI/Http/*Query.php', '../src/Application/MonthQuery.php']);
};
