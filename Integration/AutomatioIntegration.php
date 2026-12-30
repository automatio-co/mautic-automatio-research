<?php

declare(strict_types=1);

namespace MauticPlugin\AutomatioResearchBundle\Integration;

use Mautic\IntegrationsBundle\Integration\BasicIntegration;
use Mautic\IntegrationsBundle\Integration\ConfigurationTrait;
use Mautic\IntegrationsBundle\Integration\Interfaces\BasicInterface;

class AutomatioIntegration extends BasicIntegration implements BasicInterface
{
    use ConfigurationTrait;

    public const NAME = 'automatio';

    public function getName(): string
    {
        return self::NAME;
    }

    public function getDisplayName(): string
    {
        return 'Automatio Research';
    }

    public function getIcon(): string
    {
        return 'plugins/AutomatioResearchBundle/Assets/automatio.png';
    }
}
