<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250219175806 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE rapport_medicale DROP FOREIGN KEY FK_B0D3F935F2C46B04');
        $this->addSql('DROP INDEX fk_id_ab ON rapport_medicale');
        $this->addSql('CREATE INDEX IDX_B0D3F935F2C46B04 ON rapport_medicale (dossier_medicale_id)');
        $this->addSql('ALTER TABLE rapport_medicale ADD CONSTRAINT FK_B0D3F935F2C46B04 FOREIGN KEY (dossier_medicale_id) REFERENCES dossier_medicale (id)');
        $this->addSql('ALTER TABLE reclamation ADD image VARCHAR(255) NOT NULL');
        $this->addSql('ALTER TABLE reponse ADD CONSTRAINT FK_5FB6DEC71853BCF7 FOREIGN KEY (reclamations_id) REFERENCES reclamation (id)');
        $this->addSql('DROP INDEX fk_id_ab ON reponse');
        $this->addSql('CREATE INDEX IDX_5FB6DEC71853BCF7 ON reponse (reclamations_id)');
        $this->addSql('ALTER TABLE messenger_messages CHANGE created_at created_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', CHANGE available_at available_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', CHANGE delivered_at delivered_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\'');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE messenger_messages CHANGE created_at created_at DATETIME NOT NULL, CHANGE available_at available_at DATETIME NOT NULL, CHANGE delivered_at delivered_at DATETIME DEFAULT NULL');
        $this->addSql('ALTER TABLE rapport_medicale DROP FOREIGN KEY FK_B0D3F935F2C46B04');
        $this->addSql('DROP INDEX idx_b0d3f935f2c46b04 ON rapport_medicale');
        $this->addSql('CREATE INDEX fk_id_ab ON rapport_medicale (dossier_medicale_id)');
        $this->addSql('ALTER TABLE rapport_medicale ADD CONSTRAINT FK_B0D3F935F2C46B04 FOREIGN KEY (dossier_medicale_id) REFERENCES dossier_medicale (id)');
        $this->addSql('ALTER TABLE reclamation DROP image');
        $this->addSql('ALTER TABLE reponse DROP FOREIGN KEY FK_5FB6DEC71853BCF7');
        $this->addSql('ALTER TABLE reponse DROP FOREIGN KEY FK_5FB6DEC71853BCF7');
        $this->addSql('DROP INDEX idx_5fb6dec71853bcf7 ON reponse');
        $this->addSql('CREATE INDEX fk_id_ab ON reponse (reclamations_id)');
        $this->addSql('ALTER TABLE reponse ADD CONSTRAINT FK_5FB6DEC71853BCF7 FOREIGN KEY (reclamations_id) REFERENCES reclamation (id)');
    }
}
