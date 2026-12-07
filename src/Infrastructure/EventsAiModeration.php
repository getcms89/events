<?php

declare(strict_types=1);

namespace Cms89\Events\Infrastructure;

use Cms89\Cms\Plugins\Contracts\AiModerationSubject;
use Cms89\Cms\Plugins\Contracts\AiModerationSubmission;
use Cms89\Cms\Plugins\Contracts\PluginManager;
use Cms89\Events\Domain\Events;
use Cms89\Events\Domain\EventStatus;
use Cms89\Events\EventsPlugin;
use Symfony\Component\DependencyInjection\Attribute\AutoconfigureTag;

#[AutoconfigureTag('app.ai_moderation_subject')]
final readonly class EventsAiModeration implements AiModerationSubject
{
    public function __construct(private Events $events, private PluginManager $plugins)
    {
    }

    public function pluginId(): string
    {
        return EventsPlugin::ID;
    }

    public function reviewRoute(): string
    {
        return 'admin_events_edit';
    }

    public function pending(string $id): ?AiModerationSubmission
    {
        $event = $this->events->fresh($id);
        if (null === $event || EventStatus::Pending !== $event->status()) {
            return null;
        }

        $details = $event->details();

        return new AiModerationSubmission('event submission', $details->title, $event->version(), [
            'Title' => $details->title,
            'Description' => $details->description,
        ], $this->plugins->settings(EventsPlugin::ID)['language']);
    }
}
