<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250614181455 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql(<<<'SQL'
            ALTER TABLE matchs DROP FOREIGN KEY fk_arbitre
        SQL);
        $this->addSql(<<<'SQL'
            CREATE TABLE messenger_messages (id BIGINT AUTO_INCREMENT NOT NULL, body LONGTEXT NOT NULL, headers LONGTEXT NOT NULL, queue_name VARCHAR(190) NOT NULL, created_at DATETIME NOT NULL COMMENT '(DC2Type:datetime_immutable)', available_at DATETIME NOT NULL COMMENT '(DC2Type:datetime_immutable)', delivered_at DATETIME DEFAULT NULL COMMENT '(DC2Type:datetime_immutable)', INDEX IDX_75EA56E0FB7336F0 (queue_name), INDEX IDX_75EA56E0E3BD61CE (available_at), INDEX IDX_75EA56E016BA31DB (delivered_at), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE historique_modifications DROP FOREIGN KEY fk_hist_arbitre
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE historique_modifications DROP FOREIGN KEY fk_hist_match
        SQL);
        $this->addSql(<<<'SQL'
            DROP TABLE arbitres
        SQL);
        $this->addSql(<<<'SQL'
            DROP TABLE historique_modifications
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE equipes DROP ville, CHANGE nom nom VARCHAR(255) NOT NULL
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE equipes RENAME INDEX nom TO UNIQ_76F7625A6C6E55B5
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX fk_arbitre ON matchs
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX idx_date_match ON matchs
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE matchs DROP arbitre_id, DROP date_match, DROP date_soumission, CHANGE score_domicile score_domicile INT NOT NULL, CHANGE score_exterieur score_exterieur INT NOT NULL, CHANGE statut statut VARCHAR(255) NOT NULL
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE matchs RENAME INDEX fk_equipe_domicile TO IDX_6B1E60415FE1AEAD
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE matchs RENAME INDEX fk_equipe_exterieur TO IDX_6B1E604121ECD755
        SQL);
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql(<<<'SQL'
            CREATE TABLE arbitres (id INT AUTO_INCREMENT NOT NULL, nom_complet VARCHAR(150) CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_0900_ai_ci`, login VARCHAR(50) CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_0900_ai_ci`, mot_de_passe VARCHAR(255) CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_0900_ai_ci`, UNIQUE INDEX login (login), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_0900_ai_ci` ENGINE = InnoDB COMMENT = '' 
        SQL);
        $this->addSql(<<<'SQL'
            CREATE TABLE historique_modifications (id INT AUTO_INCREMENT NOT NULL, match_id INT NOT NULL, arbitre_id INT DEFAULT NULL, date_modification DATETIME DEFAULT CURRENT_TIMESTAMP, description TEXT CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_0900_ai_ci`, INDEX fk_hist_match (match_id), INDEX fk_hist_arbitre (arbitre_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_0900_ai_ci` ENGINE = InnoDB COMMENT = '' 
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE historique_modifications ADD CONSTRAINT fk_hist_arbitre FOREIGN KEY (arbitre_id) REFERENCES arbitres (id) ON UPDATE NO ACTION ON DELETE SET NULL
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE historique_modifications ADD CONSTRAINT fk_hist_match FOREIGN KEY (match_id) REFERENCES matchs (id) ON UPDATE NO ACTION ON DELETE CASCADE
        SQL);
        $this->addSql(<<<'SQL'
            DROP TABLE messenger_messages
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE equipes ADD ville VARCHAR(100) DEFAULT NULL, CHANGE nom nom VARCHAR(100) NOT NULL
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE equipes RENAME INDEX uniq_76f7625a6c6e55b5 TO nom
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE matchs ADD arbitre_id INT DEFAULT NULL, ADD date_match DATETIME NOT NULL, ADD date_soumission DATETIME DEFAULT CURRENT_TIMESTAMP, CHANGE score_domicile score_domicile INT DEFAULT 0, CHANGE score_exterieur score_exterieur INT DEFAULT 0, CHANGE statut statut VARCHAR(20) DEFAULT NULL
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE matchs ADD CONSTRAINT fk_arbitre FOREIGN KEY (arbitre_id) REFERENCES arbitres (id) ON UPDATE NO ACTION ON DELETE SET NULL
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX fk_arbitre ON matchs (arbitre_id)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX idx_date_match ON matchs (date_match)
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE matchs RENAME INDEX idx_6b1e60415fe1aead TO fk_equipe_domicile
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE matchs RENAME INDEX idx_6b1e604121ecd755 TO fk_equipe_exterieur
        SQL);
    }
}
