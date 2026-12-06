<?php

declare(strict_types=1);

namespace Cms89\Events\Domain;

enum EventStatus: string
{
    case Pending = 'pending';
    case Published = 'published';
    case Declined = 'declined';
    case Cancelled = 'cancelled';
}
