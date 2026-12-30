<?php

declare(strict_types=1);

// Run in the folder of Mautic: php plugins/AutomatioResearchBundle/Tests/demo.php
// Makes a contact with a company, and a person who may see contacts but not add notes, for the check in a real browser.
use Mautic\LeadBundle\Entity\Company;
use Mautic\LeadBundle\Entity\Lead;
use Mautic\UserBundle\Entity\Role;
use Mautic\UserBundle\Entity\User;

require getcwd().'/autoload.php';
$kernel = new AppKernel('prod', false);
$kernel->boot();
$container = $kernel->getContainer();
$entities  = $container->get('doctrine')->getManager();

$company = new Company();
$company->setName('Bramble Heating Ltd');
$company->addUpdatedField('companyname', 'Bramble Heating Ltd');
$company->addUpdatedField('companywebsite', 'https://bramble-heating.example');
$container->get('mautic.lead.model.company')->saveEntity($company);

$contact = new Lead();
$contact->addUpdatedField('firstname', 'Mia');
$contact->addUpdatedField('lastname', 'Kovac');
$contact->addUpdatedField('email', 'mia@bramble-heating.example');
$container->get('mautic.lead.model.lead')->saveEntity($contact);
$container->get('mautic.lead.model.lead')->addToCompany($contact, $company);
$container->get('mautic.lead.model.lead')->setPrimaryCompany($company->getId(), $contact->getId());

$role = new Role();
$role->setName('Readers');
$role->setIsAdmin(false);
$container->get('mautic.user.model.role')->setRolePermissions($role, ['lead:leads' => ['viewown', 'viewother']]);
$entities->persist($role);

$reader = new User();
$reader->setFirstName('Rea')->setLastName('Reader')->setUsername('reader')->setEmail('reader@example.com')->setRole($role);
$reader->setPassword(password_hash('Automatio-demo-1', PASSWORD_BCRYPT));
$entities->persist($reader);
$entities->flush();

echo 'CONTACT '.$contact->getId().PHP_EOL;
