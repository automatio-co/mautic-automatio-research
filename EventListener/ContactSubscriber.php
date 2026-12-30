<?php

declare(strict_types=1);

namespace MauticPlugin\AutomatioResearchBundle\EventListener;

use Mautic\CoreBundle\CoreEvents;
use Mautic\CoreBundle\Event\CustomAssetsEvent;
use Mautic\CoreBundle\Event\CustomContentEvent;
use Mautic\CoreBundle\Security\Permissions\CorePermissions;
use Mautic\InstallBundle\Install\InstallService;
use Mautic\LeadBundle\Entity\CompanyLeadRepository;
use Mautic\LeadBundle\Entity\Lead;
use MauticPlugin\AutomatioResearchBundle\Integration\Settings;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpFoundation\RequestStack;

/** The tab "Web research" of a contact. */
final readonly class ContactSubscriber implements EventSubscriberInterface
{
    private const PAGE = '@MauticLead/Lead/lead.html.twig';

    public function __construct(
        private Settings $settings,
        private CorePermissions $security,
        private InstallService $installer,
        private RequestStack $requests,
        private CompanyLeadRepository $companies,
    ) {
    }

    public static function getSubscribedEvents(): array
    {
        return [
            CoreEvents::VIEW_INJECT_CUSTOM_CONTENT => ['addTab', 0],
            CoreEvents::VIEW_INJECT_CUSTOM_ASSETS  => ['addAssets', 0],
        ];
    }

    public function addTab(CustomContentEvent $event): void
    {
        $context = $event->getContext();
        if (self::PAGE !== $event->getViewName() || !in_array($context, ['tabs', 'tabs.content'], true)) {
            return;
        }
        $lead = $event->getVars()['lead'] ?? null;
        if (!$lead instanceof Lead || '' === $this->settings->key() || !$this->security->isGranted('lead:notes:create')) {
            return;
        }
        $event->addTemplate('@AutomatioResearch/Contact/'.('tabs' === $context ? 'tab' : 'panel').'.html.twig', [
            'leadId'  => $lead->getId(),
            'company' => $this->company($lead),
        ]);
    }

    public function addAssets(CustomAssetsEvent $event): void
    {
        // Only the admin area, not the public pages and forms.
        $path = (string) $this->requests->getCurrentRequest()?->getPathInfo();
        if (!str_starts_with($path, '/s/') || !$this->installer->checkIfInstalled() || '' === $this->settings->key()) {
            return;
        }
        $event->addStylesheet('plugins/AutomatioResearchBundle/Assets/desk.css');
        $event->addScript('plugins/AutomatioResearchBundle/Assets/desk.js');
        $event->addScript('plugins/AutomatioResearchBundle/Assets/panel.js');
    }

    /** What the button puts into the question: the company of the contact, nothing about the person. */
    private function company(Lead $lead): string
    {
        $companies = $this->companies->getCompaniesByLeadId($lead->getId());
        usort($companies, static fn (array $a, array $b): int => (int) $b['is_primary'] <=> (int) $a['is_primary']);
        $company = $companies[0] ?? ['companyname' => $lead->getCompany()];

        return implode(', ', array_filter(array_map(
            static fn (string $field): string => trim((string) ($company[$field] ?? '')),
            ['companyname', 'companywebsite', 'companycity', 'companycountry']
        )));
    }
}
