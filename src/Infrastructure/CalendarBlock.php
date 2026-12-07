<?php

declare(strict_types=1);

namespace Cms89\Events\Infrastructure;

use Cms89\Cms\Content\Contracts\DynamicBlockType;
use Cms89\Cms\Content\Contracts\EditorBlockProvider;
use Cms89\Cms\Plugins\Contracts\PluginContribution;
use Cms89\Cms\Shared\Error\UserFacingError;
use Cms89\Events\EventsPlugin;
use Symfony\Component\DependencyInjection\Attribute\AutoconfigureTag;

#[AutoconfigureTag('app.document_block_type')]
#[AutoconfigureTag('app.editor_block_provider')]
final readonly class CalendarBlock implements DynamicBlockType, EditorBlockProvider, PluginContribution
{
    public function name(): string
    {
        return EventsPlugin::CALENDAR_BLOCK;
    }

    public function pluginId(): string
    {
        return EventsPlugin::ID;
    }

    public function maxInstances(): int
    {
        return 1;
    }

    public function normalize(array $settings): array
    {
        $defaults = ['showGrid' => true];
        if ([] !== array_diff_key($settings, $defaults) || !is_bool(($settings + $defaults)['showGrid'])) {
            throw new UserFacingError('Use valid calendar block settings.');
        }

        return $settings + $defaults;
    }

    public function blocks(): array
    {
        return [[
            'name' => $this->name(), 'plugin' => $this->pluginId(), 'label' => 'Event calendar', 'glyph' => '▦',
            'description' => 'Published events with a monthly calendar and a chronological list.',
            'keywords' => 'events calendar agenda calendrier événements',
            'maxInstances' => $this->maxInstances(), 'defaults' => $this->normalize([]),
            'fields' => [['key' => 'showGrid', 'label' => 'Show monthly grid', 'type' => 'checkbox']],
        ]];
    }
}
