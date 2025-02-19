<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250219161105 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE dossier_medicale DROP patient_id, CHANGE datecreation datecreation DATETIME NOT NULL, CHANGE allergies allergies VARCHAR(255) DEFAULT NULL, CHANGE antecedents_medecaux antecedents_medecaux VARCHAR(255) DEFAULT NULL, CHANGE traitements_actuels traitements_actuels VARCHAR(255) DEFAULT NULL, CHANGE notes notes VARCHAR(255) DEFAULT NULL');
        $this->addSql('ALTER TABLE rapport_medicale DROP medecin_id, CHANGE dossier_medicale_id dossier_medicale_id INT NOT NULL, CHANGE created created DATETIME NOT NULL, CHANGE prescription prescription LONGTEXT NOT NULL, CHANGE diagnostic diagnostic VARCHAR(255) DEFAULT NULL, CHANGE fichier_joint fichier_joint VARCHAR(255) DEFAULT NULL, CHANGE notes_medcin notes_medcin VARCHAR(255) DEFAULT NULL');
        $this->addSql('ALTER TABLE rapport_medicale ADD CONSTRAINT FK_B0D3F935F2C46B04 FOREIGN KEY (dossier_medicale_id) REFERENCES dossier_medicale (id)');
        $this->addSql('ALTER TABLE rapport_medicale RENAME INDEX fk_id_ab TO IDX_B0D3F935F2C46B04');
        $this->addSql('ALTER TABLE reponse ADD CONSTRAINT FK_5FB6DEC71853BCF7 FOREIGN KEY (reclamations_id) REFERENCES reclamation (id)');
        $this->addSql('ALTER TABLE reponse RENAME INDEX fk_id_ab TO IDX_5FB6DEC71853BCF7');
        $this->addSql('ALTER TABLE messenger_messages CHANGE created_at created_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', CHANGE available_at available_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', CHANGE delivered_at delivered_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\'');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE dossier_medicale ADD patient_id INT DEFAULT NULL, CHANGE datecreation datecreation DATE NOT NULL, CHANGE allergies allergies VARCHAR(255) NOT NULL, CHANGE antecedents_medecaux antecedents_medecaux VARCHAR(255) NOT NULL, CHANGE traitements_actuels traitements_actuels VARCHAR(255) NOT NULL, CHANGE notes notes VARCHAR(255) NOT NULL');
        $this->addSql('ALTER TABLE messenger_messages CHANGE created_at created_at DATETIME NOT NULL, CHANGE available_at available_at DATETIME NOT NULL, CHANGE delivered_at delivered_at DATETIME DEFAULT \'NULL\'');
        $this->addSql('ALTER TABLE rapport_medicale DROP FOREIGN KEY FK_B0D3F935F2C46B04');
        $this->addSql('ALTER TABLE rapport_medicale ADD medecin_id INT DEFAULT NULL, CHANGE dossier_medicale_id dossier_medicale_id INT DEFAULT NULL, CHANGE prescription prescription VARCHAR(255) DEFAULT \'NULL\', CHANGE created created DATE NOT NULL, CHANGE diagnostic diagnostic VARCHAR(255) NOT NULL, CHANGE notes_medcin notes_medcin VARCHAR(255) NOT NULL, CHANGE fichier_joint fichier_joint VARCHAR(255) NOT NULL');
        $this->addSql('ALTER TABLE rapport_medicale RENAME INDEX idx_b0d3f935f2c46b04 TO fk_id_ab');
        $this->addSql('ALTER TABLE reponse DROP FOREIGN KEY FK_5FB6DEC71853BCF7');
        $this->addSql('ALTER TABLE reponse RENAME INDEX idx_5fb6dec71853bcf7 TO fk_id_ab');
    }
}
