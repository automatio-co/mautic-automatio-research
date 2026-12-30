<?php

declare(strict_types=1);

namespace MauticPlugin\AutomatioResearchBundle\Integration\Support;

use Mautic\IntegrationsBundle\DTO\Note;
use Mautic\IntegrationsBundle\Integration\DefaultConfigFormTrait;
use Mautic\IntegrationsBundle\Integration\Interfaces\ConfigFormAuthInterface;
use Mautic\IntegrationsBundle\Integration\Interfaces\ConfigFormInterface;
use Mautic\IntegrationsBundle\Integration\Interfaces\ConfigFormNotesInterface;
use MauticPlugin\AutomatioResearchBundle\Form\Type\KeyType;
use MauticPlugin\AutomatioResearchBundle\Integration\AutomatioIntegration;

final class ConfigSupport extends AutomatioIntegration implements ConfigFormInterface, ConfigFormAuthInterface, ConfigFormNotesInterface
{
    use DefaultConfigFormTrait;

    public function getAuthConfigFormName(): string
    {
        return KeyType::class;
    }

    public function getAuthorizationNote(): ?Note
    {
        return new Note('automatio.settings.note', Note::TYPE_INFO);
    }

    public function getFeaturesNote(): ?Note
    {
        return null;
    }

    public function getFieldMappingNote(): ?Note
    {
        return null;
    }
}
