<?php

declare(strict_types=1);

namespace Cms89\Events\Infrastructure;

use App\Content\Contracts\DynamicBlockType;
use App\Content\Contracts\EditorBlockProvider;
use App\Plugins\Contracts\PluginContribution;
use App\Shared\Error\UserFacingError;
use Cms89\Events\EventsPlugin;
use Symfony\Component\DependencyInjection\Attribute\AutoconfigureTag;

#[AutoconfigureTag('app.document_block_type')]
#[AutoconfigureTag('app.editor_block_provider')]
final readonly class CalendarBlock implements DynamicBlockType, EditorBlockProvider, PluginContribution
{
    public const string NAME = 'events.calendar';

    public function name(): string
    {
        return self::NAME;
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
