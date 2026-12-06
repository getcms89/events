<?php

declare(strict_types=1);

namespace Cms89\Events\UI;

use Cms89\Events\Application\CalendarSettings;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\HiddenType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\TimezoneType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * The calendar's plugin settings, plus the version they were loaded at.
 *
 * @extends AbstractType<array<string, mixed>>
 */
final class CalendarSettingsForm extends AbstractType
{
    public function __construct(private readonly CalendarSettings $settings)
    {
    }

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('heading', TextType::class, ['label' => $this->settings->translate('Calendar title'), 'attr' => ['placeholder' => $this->settings->translate('Events')], 'required' => false, 'empty_data' => '', 'constraints' => [new Assert\Length(max: 120)]])
            ->add('organizer', TextType::class, ['label' => $this->settings->translate('Default organizer'), 'attr' => ['placeholder' => $this->settings->defaultOrganizer()], 'required' => false, 'empty_data' => '', 'constraints' => [new Assert\Length(max: 120)]])
            ->add('language', ChoiceType::class, ['label' => $this->settings->translate('Language'), 'choices' => ['English' => 'en', 'Français' => 'fr'], 'choice_translation_domain' => false])
            ->add('timezone', TimezoneType::class, ['label' => $this->settings->translate('Time zone')])
            ->add('version', HiddenType::class, ['constraints' => [new Assert\NotBlank(), new Assert\Regex('/\A\d{1,9}\z/D')]]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['csrf_token_id' => 'events_settings', 'translation_domain' => false]);
    }
}
