<?php

declare(strict_types=1);

namespace MauticPlugin\AutomatioResearchBundle\Form\Type;

use Automatio\AutomatioException;
use Automatio\Client;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\FormEvent;
use Symfony\Component\Form\FormEvents;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\Callback;
use Symfony\Component\Validator\Context\ExecutionContextInterface;

/**
 * @extends AbstractType<array<mixed>>
 */
final class KeyType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $saved = (string) ($options['integration']->getIntegrationConfiguration()->getApiKeys()['api_key'] ?? '');

        $builder->add('api_key', PasswordType::class, [
            'label'       => 'automatio.settings.key',
            'label_attr'  => ['class' => 'form-label'],
            'required'    => false,
            'attr'        => [
                'class'        => 'form-control',
                'autocomplete' => 'new-password',
                'placeholder'  => '' === $saved ? 'aut_...' : 'automatio.settings.key.saved',
            ],
            'constraints' => [
                new Callback(static function (?string $key, ExecutionContextInterface $context) use ($saved): void {
                    if (null === $key || '' === $key) {
                        $context->buildViolation('automatio.settings.key.missing')->addViolation();

                        return;
                    }
                    if ($key === $saved) {
                        return;
                    }
                    try {
                        (new Client($key, null, 'mautic'))->key();
                    } catch (AutomatioException $e) {
                        $context->buildViolation($e->getMessage())->addViolation();
                    }
                }),
            ],
        ]);

        // The saved key is never sent to the browser. An empty field keeps it.
        $builder->addEventListener(FormEvents::PRE_SUBMIT, static function (FormEvent $event) use ($saved): void {
            $data            = (array) $event->getData();
            $typed           = trim((string) ($data['api_key'] ?? ''));
            $data['api_key'] = '' === $typed ? $saved : $typed;
            $event->setData($data);
        });
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setRequired(['integration']);
    }
}
