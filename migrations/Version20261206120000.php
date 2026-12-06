<?php

declare(strict_types=1);

namespace Cms89\Events\Migrations;

use Doctrine\DBAL\Platforms\AbstractMySQLPlatform;
use Doctrine\DBAL\Platforms\PostgreSQLPlatform;
use Doctrine\DBAL\Platforms\SQLitePlatform;
use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Creates the events schema in one step on PostgreSQL and MySQL.
 *
 * SQLite installs reach the same schema through the earlier migrations, which only run
 * on SQLite. Later migrations of this plugin must run on every supported database.
 */
final class Version20261206120000 extends AbstractMigration
{
    private const POSTGRESQL = [
        'CREATE TABLE plugin_events (id VARCHAR(32) NOT NULL, organizer_reference VARCHAR(32) DEFAULT NULL, organizer_name VARCHAR(160) NOT NULL, title VARCHAR(160) NOT NULL, description TEXT NOT NULL, location VARCHAR(255) NOT NULL, starts_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, ends_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, time_unconfirmed BOOLEAN DEFAULT false NOT NULL, url VARCHAR(2048) DEFAULT NULL, cover_asset_id VARCHAR(69) DEFAULT NULL, cover_alt VARCHAR(255) DEFAULT NULL, status VARCHAR(12) NOT NULL, version INT DEFAULT 1 NOT NULL, updated_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, PRIMARY KEY (id))',
        'CREATE INDEX events_status_starts ON plugin_events (status, starts_at)',
        'CREATE INDEX events_organizer_starts ON plugin_events (organizer_reference, starts_at)',
        'CREATE INDEX events_cover_asset ON plugin_events (cover_asset_id)',
    ];

    private const MYSQL = [
        'CREATE TABLE plugin_events (id VARCHAR(32) NOT NULL, organizer_reference VARCHAR(32) DEFAULT NULL, organizer_name VARCHAR(160) NOT NULL, title VARCHAR(160) NOT NULL, description LONGTEXT NOT NULL, location VARCHAR(255) NOT NULL, starts_at DATETIME NOT NULL, ends_at DATETIME DEFAULT NULL, time_unconfirmed TINYINT DEFAULT 0 NOT NULL, url VARCHAR(2048) DEFAULT NULL, cover_asset_id VARCHAR(69) DEFAULT NULL, cover_alt VARCHAR(255) DEFAULT NULL, status VARCHAR(12) NOT NULL, version INT DEFAULT 1 NOT NULL, updated_at DATETIME NOT NULL, INDEX events_status_starts (status, starts_at), INDEX events_organizer_starts (organizer_reference, starts_at), INDEX events_cover_asset (cover_asset_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`',
    ];

    /** Dropped in this order, so no table goes before one that references it. */
    private const TABLES = [
        'plugin_events',
    ];

    public function getDescription(): string
    {
        return 'Create the events schema on PostgreSQL and MySQL';
    }

    public function up(Schema $schema): void
    {
        if ($this->platform instanceof SQLitePlatform) {
            return; // SQLite builds this schema through the earlier migrations.
        }
        $this->abortIf(!$this->platform instanceof PostgreSQLPlatform && !$this->platform instanceof AbstractMySQLPlatform, 'CMS89 supports SQLite, PostgreSQL and MySQL.');

        foreach ($this->platform instanceof PostgreSQLPlatform ? self::POSTGRESQL : self::MYSQL as $sql) {
            $this->addSql($sql);
        }
    }

    public function down(Schema $schema): void
    {
        if ($this->platform instanceof SQLitePlatform) {
            return; // SQLite removes this schema through the earlier migrations.
        }

        foreach (self::TABLES as $table) {
            $this->addSql('DROP TABLE '.$table);
        }
    }

    public function isTransactional(): bool
    {
        // MySQL commits after every DDL statement, so a surrounding transaction cannot roll it back.
        return !$this->platform instanceof AbstractMySQLPlatform;
    }
}
