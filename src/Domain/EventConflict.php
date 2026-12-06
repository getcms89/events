<?php

declare(strict_types=1);

namespace Cms89\Events\Domain;

/** Someone else changed the event since it was loaded. */
final class EventConflict extends \RuntimeException
{
}
