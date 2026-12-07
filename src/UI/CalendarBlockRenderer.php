<?php

declare(strict_types=1);

namespace Cms89\Events\UI;

use Cms89\Cms\Content\Contracts\BlockPresentation;
use Cms89\Cms\Content\Contracts\DynamicBlockRenderer;
use Cms89\Events\Application\Calendar;
use Cms89\Events\Application\MonthQuery;
use Cms89\Events\EventsPlugin;
use Symfony\Component\DependencyInjection\Attribute\AutoconfigureTag;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;

#[AutoconfigureTag('app.document_block_renderer')]
final readonly class CalendarBlockRenderer implements DynamicBlockRenderer
{
    public function __construct(
        private Calendar $calendar,
        private RequestStack $requests,
        private UrlGeneratorInterface $urls,
    ) {
    }

    public function name(): string
    {
        return EventsPlugin::CALENDAR_BLOCK;
    }

    /**
     * @param array<string, mixed> $settings
     * @param array<string, mixed> $context
     */
    public function present(array $settings, array $context): BlockPresentation
    {
        $parameters = $this->requests->getMainRequest()?->query->all() ?? [];
        $month = $parameters['eventsMonth'] ?? null;
        $period = $parameters['eventsPeriod'] ?? null;
        $search = $parameters['eventsSearch'] ?? '';
        $query = new MonthQuery(is_string($month) ? $month : null, is_string($period) ? $period : null, is_string($search) ? $search : '');
        $url = $context['paginationUrl'] ?? $this->urls->generate('events_index');

        return new BlockPresentation('@Cms89Events/calendar.html.twig', $this->calendar->present(
            $query, $url, (bool) ($context['mediaPreview'] ?? false), $settings['showGrid'] ?? true, $context['pageSlug'] ?? null,
        ));
    }
}
