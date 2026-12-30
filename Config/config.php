<?php

declare(strict_types=1);

return [
    'name'        => 'Automatio Research',
    'description' => 'Ask an AI agent to look something up on the web, next to a contact, and keep the answer as a note.',
    'version'     => '1.0.0',
    'author'      => 'Automatio',
    'routes'      => [
        'main' => [
            'automatio_research_desk' => [
                'path'         => '/automatio/research/{leadId}',
                'controller'   => 'MauticPlugin\AutomatioResearchBundle\Controller\ResearchController::deskAction',
                'method'       => 'POST',
                'requirements' => ['leadId' => '\d+'],
            ],
        ],
    ],
];
