<?php

declare(strict_types=1);

namespace Cms89\Events\UI\Http;

use Cms89\Cms\Content\Contracts\BlockPage;
use Cms89\Cms\Content\Contracts\BlockPages;
use Cms89\Cms\Plugins\Contracts\PluginManager;
use Cms89\Events\Application\Calendar;
use Cms89\Events\Application\CalendarSettings;
use Cms89\Events\Application\MonthQuery;
use Cms89\Events\Domain\Events;
use Cms89\Events\Domain\EventStatus;
use Cms89\Events\EventsPlugin;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapQueryString;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;

final class PublicEventsController extends AbstractController
{
    #[Route('/features/events', name: 'events_index', methods: ['GET'])]
    public function index(
        Calendar $calendar,
        CalendarSettings $settings,
        PluginManager $plugins,
        #[MapQueryString(validationFailedStatusCode: Response::HTTP_BAD_REQUEST)] MonthQuery $query = new MonthQuery(),
    ): Response {
        if (!$plugins->isEnabled(EventsPlugin::ID)) {
            throw $this->createNotFoundException();
        }

        return $this->render('@Cms89Events/index.html.twig', $calendar->present($query, $this->generateUrl('events_index')) + ['heading' => $settings->heading()]);
    }

    #[Route('/events/{id}', name: 'events_detail', requirements: ['id' => '[a-f0-9]{32}'], methods: ['GET'])]
    #[Route('/{pageSlug}/events/{id}', name: 'events_page_detail', requirements: ['pageSlug' => BlockPage::SLUG, 'id' => '[a-f0-9]{32}'], methods: ['GET'])]
    public function detail(
        string $id,
        Events $events,
        CalendarSettings $settings,
        PluginManager $plugins,
        BlockPages $pages,
        ?string $pageSlug = null,
    ): Response {
        if (!$plugins->isEnabled(EventsPlugin::ID) || EventStatus::Published !== ($event = $events->find($id))?->status()) {
            throw $this->createNotFoundException();
        }

        $mount = null === $pageSlug ? null : ($pages->mount($pageSlug, EventsPlugin::CALENDAR_BLOCK) ?? throw $this->createNotFoundException());
        $calendarUrl = $mount->url ?? $this->generateUrl('events_index');
        $canonical = null === $mount
            ? $this->generateUrl('events_detail', ['id' => $id], UrlGeneratorInterface::ABSOLUTE_URL)
            : $this->generateUrl('events_page_detail', ['pageSlug' => $mount->page->slug, 'id' => $id], UrlGeneratorInterface::ABSOLUTE_URL);

        return $this->render('@Cms89Events/detail.html.twig', [
            'event' => $event, 'details' => $event->details(), 'timezone' => $settings->timezone(),
            'language' => $settings->language(), 'calendarUrl' => $calendarUrl, 'canonicalUrl' => $canonical, 'noIndex' => $mount->page->seo['noIndex'] ?? false,
            'breadcrumb_parents' => [['label' => $mount->page->title ?? $settings->heading(), 'url' => $calendarUrl]],
        ]);
    }
}
