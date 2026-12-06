<?php

declare(strict_types=1);

namespace Cms89\Events\Migrations;

use Doctrine\DBAL\Platforms\SQLitePlatform;
use Doctrine\DBAL\Schema\Schema;
use Doctrine\DBAL\Types\Types;
use Doctrine\Migrations\AbstractMigration;

final class Version20261202223512 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Create the event calendar and its publication and organizer indexes.';
    }

    public function up(Schema $schema): void
    {
        if (!$this->platform instanceof SQLitePlatform) {
            return; // Other databases get this schema from the baseline migration.
        }
        $table = $schema->createTable('plugin_events');
        $table->addColumn('id', Types::STRING, ['length' => 32]);
        $table->addColumn('organizer_reference', Types::STRING, ['length' => 32, 'notnull' => false]);
        $table->addColumn('organizer_name', Types::STRING, ['length' => 160]);
        $table->addColumn('title', Types::STRING, ['length' => 160]);
        $table->addColumn('description', Types::TEXT);
        $table->addColumn('location', Types::STRING, ['length' => 255]);
        $table->addColumn('starts_at', Types::DATETIME_IMMUTABLE);
        $table->addColumn('ends_at', Types::DATETIME_IMMUTABLE, ['notnull' => false]);
        $table->addColumn('url', Types::STRING, ['length' => 2048, 'notnull' => false]);
        $table->addColumn('status', Types::STRING, ['length' => 12]);
        $table->addColumn('version', Types::INTEGER, ['default' => 1]);
        $table->addColumn('updated_at', Types::DATETIME_IMMUTABLE);
        $table->setPrimaryKey(['id']);
        $table->addIndex(['status', 'starts_at'], 'events_status_starts');
        $table->addIndex(['organizer_reference', 'starts_at'], 'events_organizer_starts');
    }

    public function down(Schema $schema): void
    {
        if (!$this->platform instanceof SQLitePlatform) {
            return; // Other databases get this schema from the baseline migration.
        }
        $schema->dropTable('plugin_events');
    }
}
