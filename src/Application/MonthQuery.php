<?php

declare(strict_types=1);

namespace Cms89\Events\Application;

use Symfony\Component\Validator\Constraints as Assert;

final readonly class MonthQuery
{
    public const string FORMAT = '/\A[1-9][0-9]{3}-(?:0[1-9]|1[0-2])\z/D';
    public const array PERIODS = ['upcoming', 'today', 'weekend', 'month'];

    public function __construct(
        #[Assert\Regex(self::FORMAT)]
        public ?string $eventsMonth = null,
        #[Assert\Choice(choices: self::PERIODS)]
        public ?string $eventsPeriod = null,
        #[Assert\Length(max: 100)]
        public string $eventsSearch = '',
    ) {
    }
}
