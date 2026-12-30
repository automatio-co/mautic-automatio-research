<?php

declare(strict_types=1);

namespace MauticPlugin\AutomatioResearchBundle\Controller;

use Automatio\Desk;
use Mautic\CoreBundle\Controller\CommonController;
use Mautic\CoreBundle\Helper\InputHelper;
use Mautic\LeadBundle\Controller\LeadAccessTrait;
use Mautic\LeadBundle\Entity\Lead;
use Mautic\LeadBundle\Entity\LeadNote;
use Mautic\LeadBundle\Model\NoteModel;
use MauticPlugin\AutomatioResearchBundle\Integration\Settings;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

final class ResearchController extends CommonController
{
    use LeadAccessTrait;

    /** Answers one call of the panel. The panel calls again every few seconds, so no call waits for a task. */
    public function deskAction(Request $request, Settings $settings, NoteModel $notes, int $leadId): Response
    {
        if (!$this->isCsrfTokenValid('mautic_ajax_post', $request->headers->get('X-CSRF-Token'))) {
            return $this->accessDenied();
        }
        $lead = $this->checkLeadAccess($leadId, 'view');
        if (!$lead instanceof Lead) {
            return $lead;
        }
        if ('' === $settings->key() || !$this->security->isGranted('lead:notes:create')) {
            return $this->accessDenied();
        }
        // Other pages of this person must not wait for the answer.
        $request->getSession()->save();

        $person = $this->user->getId().'|'.$leadId;
        $desk   = new Desk($settings->client(), $settings->key(), $person, function (string $title, string $html) use ($lead, $notes): array {
            $note = new LeadNote();
            $note->setLead($lead);
            $note->setType('general');
            $note->setDateTime(new \DateTime());
            $note->setText(InputHelper::html(
                ('Research notes' === $title ? '' : '<h4>'.htmlspecialchars($title).'</h4>')
                .$html
                .'<p><em>'.htmlspecialchars($this->translator->trans('automatio.note.byline')).'</em></p>'
            ));
            $notes->saveEntity($note);

            return [
                'url'     => $this->generateUrl('mautic_contact_action', ['objectAction' => 'view', 'objectId' => $lead->getId()]).'#notes-container',
                'message' => $this->translator->trans('automatio.note.saved'),
            ];
        });

        return new JsonResponse($desk->handle($request->request->all()));
    }
}
