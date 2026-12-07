<?php

declare(strict_types=1);

namespace Cms89\Events\Infrastructure;

use Cms89\Cms\Backups\Contracts\RetainedMediaAssets;
use Cms89\Cms\Media\Contracts\MediaUsageProvider;
use Cms89\Cms\Media\Contracts\MediaUse;
use Cms89\Cms\Plugins\Contracts\PluginManager;
use Cms89\Events\Domain\EventStatus;
use Cms89\Events\EventsPlugin;
use Doctrine\DBAL\ArrayParameterType;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Query\QueryBuilder;
use Symfony\Component\DependencyInjection\Attribute\AutoconfigureTag;

#[AutoconfigureTag('app.media_usage_provider')]
#[AutoconfigureTag('app.backup_retained_media')]
final readonly class EventCoverUsage implements MediaUsageProvider, RetainedMediaAssets
{
    public function __construct(private Connection $connection, private PluginManager $plugins)
    {
    }

    public function assetIds(): iterable
    {
        yield from $this->query()->select('DISTINCT cover_asset_id')->executeQuery()->iterateColumn();
    }

    public function all(): array
    {
        return $this->uses($this->query());
    }

    public function forAssets(array $assetIds): array
    {
        return [] === $assetIds ? [] : $this->uses($this->query()->andWhere('cover_asset_id IN (:assets)')
            ->setParameter('assets', $assetIds, ArrayParameterType::STRING));
    }

    public function forContent(string $type, string $id): array
    {
        return 'event' !== $type ? [] : $this->uses($this->query()->andWhere('id = :id')->setParameter('id', $id));
    }

    public function isPublished(string $assetId): bool
    {
        return $this->plugins->isEnabled(EventsPlugin::ID) && false !== $this->query()->select('1')
            ->andWhere('cover_asset_id = :asset')->andWhere('status = :status')
            ->setParameter('asset', $assetId)->setParameter('status', EventStatus::Published->value)
            ->setMaxResults(1)->executeQuery()->fetchOne();
    }

    private function query(): QueryBuilder
    {
        return $this->connection->createQueryBuilder()
            ->select('cover_asset_id', 'id', 'title', 'status')->from('plugin_events')->where('cover_asset_id IS NOT NULL');
    }

    /** @return list<MediaUse> */
    private function uses(QueryBuilder $query): array
    {
        $enabled = $this->plugins->isEnabled(EventsPlugin::ID);

        return array_map(static fn (array $row): MediaUse => new MediaUse(
            $row['cover_asset_id'], 'event', $row['id'], $row['title'], true, $enabled && EventStatus::Published->value === $row['status'],
        ), $query->executeQuery()->fetchAllAssociative());
    }
}
