<?php

declare(strict_types=1);

namespace Cms89\Events\Migrations;

use Doctrine\DBAL\Platforms\SQLitePlatform;
use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261203123002 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Allow published calendar dates with an unconfirmed time.';
    }

    public function up(Schema $schema): void
    {
        if (!$this->platform instanceof SQLitePlatform) {
            return; // Other databases get this schema from the baseline migration.
        }
        $this->addSql('ALTER TABLE plugin_events ADD COLUMN time_unconfirmed BOOLEAN DEFAULT 0 NOT NULL');
    }

    public function down(Schema $schema): void
    {
        if (!$this->platform instanceof SQLitePlatform) {
            return; // Other databases get this schema from the baseline migration.
        }
        $this->addSql('CREATE TEMPORARY TABLE __temp__plugin_events AS SELECT id, organizer_reference, organizer_name, title, description, location, starts_at, ends_at, url, cover_asset_id, cover_alt, status, version, updated_at FROM plugin_events');
        $this->addSql('DROP TABLE plugin_events');
        $this->addSql('CREATE TABLE plugin_events (id VARCHAR(32) NOT NULL, organizer_reference VARCHAR(32) DEFAULT NULL, organizer_name VARCHAR(160) NOT NULL, title VARCHAR(160) NOT NULL, description CLOB NOT NULL, location VARCHAR(255) NOT NULL, starts_at DATETIME NOT NULL, ends_at DATETIME DEFAULT NULL, url VARCHAR(2048) DEFAULT NULL, cover_asset_id VARCHAR(69) DEFAULT NULL, cover_alt VARCHAR(255) DEFAULT NULL, status VARCHAR(12) NOT NULL, version INTEGER DEFAULT 1 NOT NULL, updated_at DATETIME NOT NULL, PRIMARY KEY (id))');
        $this->addSql('INSERT INTO plugin_events (id, organizer_reference, organizer_name, title, description, location, starts_at, ends_at, url, cover_asset_id, cover_alt, status, version, updated_at) SELECT id, organizer_reference, organizer_name, title, description, location, starts_at, ends_at, url, cover_asset_id, cover_alt, status, version, updated_at FROM __temp__plugin_events');
        $this->addSql('DROP TABLE __temp__plugin_events');
        $this->addSql('CREATE INDEX events_status_starts ON plugin_events (status, starts_at)');
        $this->addSql('CREATE INDEX events_organizer_starts ON plugin_events (organizer_reference, starts_at)');
        $this->addSql('CREATE INDEX events_cover_asset ON plugin_events (cover_asset_id)');
    }
}
