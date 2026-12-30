<?php

declare(strict_types=1);

use Mautic\CoreBundle\DependencyInjection\MauticCoreExtension;
use MauticPlugin\AutomatioResearchBundle\Integration\AutomatioIntegration;
use MauticPlugin\AutomatioResearchBundle\Integration\Support\ConfigSupport;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;

return function (ContainerConfigurator $configurator): void {
    $services = $configurator->services()
        ->defaults()
        ->autowire()
        ->autoconfigure()
        ->public();

    $services->load('MauticPlugin\\AutomatioResearchBundle\\', '../')
        ->exclude('../{'.implode(',', array_merge(MauticCoreExtension::DEFAULT_EXCLUDES, ['lib', 'vendor'])).'}');

    $services->alias('mautic.integration.automatio', AutomatioIntegration::class);
    $services->alias('mautic.integration.automatio.config', ConfigSupport::class);
};
