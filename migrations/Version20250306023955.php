<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250306023955 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE utilisateur DROP is_active, DROP created_at, DROP is_blocked, DROP is_approved, CHANGE confirmation_token confirmation_token VARCHAR(255) NOT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE utilisateur ADD is_active TINYINT(1) NOT NULL, ADD created_at DATETIME DEFAULT NULL, ADD is_blocked TINYINT(1) NOT NULL, ADD is_approved TINYINT(1) NOT NULL, CHANGE confirmation_token confirmation_token VARCHAR(255) DEFAULT NULL');
    }
}
