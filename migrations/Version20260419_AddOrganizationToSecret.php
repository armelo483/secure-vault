<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20260419_AddOrganizationToSecret extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Add organization_id directly on secret table for multi-tenant SQL filter';
    }

    public function up(Schema $schema): void
    {
        // SQLite: ajout de la colonne avec un DEFAULT temporaire (obligatoire en SQLite pour NOT NULL)
        $this->addSql('ALTER TABLE secret ADD COLUMN organization_id INTEGER DEFAULT NULL');
        // Remplir à partir du vault parent
        $this->addSql('UPDATE secret SET organization_id = (SELECT organization_id FROM vault WHERE vault.id = secret.vault_id)');
    }

    public function down(Schema $schema): void
    {
        // SQLite ne supporte pas DROP COLUMN avant 3.35 — on recrée la table
        $this->addSql('CREATE TABLE secret_backup AS SELECT id, label, username, encrypted_value, nonce, url, notes, vault_id, created_by_id, created_at, updated_at FROM secret');
        $this->addSql('DROP TABLE secret');
        $this->addSql('ALTER TABLE secret_backup RENAME TO secret');
    }
}
