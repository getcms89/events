<?php

declare(strict_types=1);

namespace Cms89\Events\Domain;

use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Component\Validator\Context\ExecutionContextInterface;

final class EventDetails
{
    public function __construct(
        #[Assert\NotBlank]
        #[Assert\Length(max: 160)]
        public string $title = '',
        #[Assert\NotBlank]
        #[Assert\Length(max: 5000)]
        public string $description = '',
        #[Assert\NotBlank]
        #[Assert\Length(max: 255)]
        public string $location = '',
        #[Assert\NotNull]
        public ?\DateTimeImmutable $startsAt = null,
        public ?\DateTimeImmutable $endsAt = null,
        #[Assert\Length(max: 2048)]
        #[Assert\Url(protocols: ['http', 'https'])]
        public ?string $url = null,
        public bool $timeUnconfirmed = false,
    ) {
    }

    #[Assert\Callback]
    public function validateDates(ExecutionContextInterface $context): void
    {
        if (null !== $this->startsAt && null !== $this->endsAt && $this->endsAt <= $this->startsAt) {
            $context->buildViolation('The end must be after the start.')->atPath('endsAt')->addViolation();
        }
    }
}
