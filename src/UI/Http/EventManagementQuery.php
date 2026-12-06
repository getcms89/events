<?php

declare(strict_types=1);

namespace Cms89\Events\UI\Http;

use Symfony\Component\Validator\Constraints as Assert;

final readonly class EventManagementQuery
{
    public const array STATUSES = ['all', 'pending', 'published', 'declined', 'cancelled'];

    public function __construct(
        #[Assert\Choice(choices: self::STATUSES)]
        public string $status = 'all',
        #[Assert\Length(max: 100)]
        public string $q = '',
    ) {
    }

    /** @return array<string, string> */
    public function parameters(): array
    {
        return array_filter(['status' => 'all' === $this->status ? '' : $this->status, 'q' => trim($this->q)], static fn (string $value): bool => '' !== $value);
    }
}
