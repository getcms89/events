<?php

declare(strict_types=1);

namespace Cms89\Events\UI;

use Cms89\Cms\Shared\Error\UserFacingError;
use Cms89\Events\Domain\EventCover;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\CallbackTransformer;
use Symfony\Component\Form\Exception\TransformationFailedException;
use Symfony\Component\Form\Extension\Core\Type\HiddenType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

final class EventCoverPickerType extends AbstractType
{
    public function getParent(): string
    {
        return HiddenType::class;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefault('data_class', null);
    }

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder->addModelTransformer(new CallbackTransformer(
            static fn (?EventCover $cover): string => null === $cover ? 'null' : json_encode([
                'src' => '/media/images/'.$cover->assetId, 'alt' => $cover->alt,
            ], JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES),
            static function (?string $submitted): ?EventCover {
                if (null === $submitted || '' === $submitted || 'null' === $submitted) {
                    return null;
                }
                try {
                    $value = json_decode($submitted, true, 4, JSON_THROW_ON_ERROR);
                    if (!is_array($value) || !is_string($value['src'] ?? null) || !is_string($value['alt'] ?? null)
                        || !preg_match('~\A/media/images/('.EventCover::ID_FORMAT.')\z~', $value['src'], $matches)) {
                        throw new TransformationFailedException('Choose an image from the CMS media library.');
                    }

                    return new EventCover($matches[1], $value['alt']);
                } catch (\JsonException|UserFacingError $error) {
                    throw new TransformationFailedException('Choose an image from the CMS media library.', 0, $error);
                }
            },
        ));
    }
}
