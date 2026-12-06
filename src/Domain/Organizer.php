<?php

declare(strict_types=1);

namespace Cms89\Events\Domain;

final readonly class Organizer
{
    public function __construct(public string $reference, public string $name, public string $address)
    {
    }
}
