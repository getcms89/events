<?php

declare(strict_types=1);

namespace Cms89\Events\Migrations;

use Doctrine\DBAL\Platforms\SQLitePlatform;
use Doctrine\DBAL\Schema\Schema;
use Doctrine\DBAL\Types\Types;
use Doctrine\Migrations\AbstractMigration;

final class Version20261203123000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Allow optional CMS media covers for new and existing events.';
    }

    public function up(Schema $schema): void
    {
        if (!$this->platform instanceof SQLitePlatform) {
            return; // Other databases get this schema from the baseline migration.
        }
        $table = $schema->getTable('plugin_events');
        $table->addColumn('cover_asset_id', Types::STRING, ['length' => 69, 'notnull' => false]);
        $table->addColumn('cover_alt', Types::STRING, ['length' => 255, 'notnull' => false]);
        $table->addIndex(['cover_asset_id'], 'events_cover_asset');
    }

    public function down(Schema $schema): void
    {
        if (!$this->platform instanceof SQLitePlatform) {
            return; // Other databases get this schema from the baseline migration.
        }
        $table = $schema->getTable('plugin_events');
        $table->dropIndex('events_cover_asset');
        $table->dropColumn('cover_alt');
        $table->dropColumn('cover_asset_id');
    }
}
