<?php

declare(strict_types=1);

namespace MauticPlugin\AutomatioResearchBundle\Integration;

use Automatio\Client;
use Mautic\IntegrationsBundle\Exception\IntegrationNotFoundException;
use Mautic\IntegrationsBundle\Helper\IntegrationsHelper;

/** The API key of this Mautic. Mautic keeps the keys of its plugins encrypted. */
final readonly class Settings
{
    public function __construct(
        private IntegrationsHelper $integrations,
    ) {
    }

    /** The key, or an empty string while the plugin is switched off or has none. */
    public function key(): string
    {
        try {
            $configuration = $this->integrations->getIntegration(AutomatioIntegration::NAME)->getIntegrationConfiguration();
        } catch (IntegrationNotFoundException) {
            return '';
        }

        return $configuration->getIsPublished() ? (string) ($configuration->getApiKeys()['api_key'] ?? '') : '';
    }

    public function client(): Client
    {
        return new Client($this->key(), null, 'mautic');
    }
}
