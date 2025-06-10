<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250610152337 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql(<<<'SQL'
            CREATE TABLE match_result (id INT AUTO_INCREMENT NOT NULL, equipe_domicile_id INT NOT NULL, score_domicile INT NOT NULL, equipe_exterieur_id INT NOT NULL, score_exterieur INT NOT NULL, date_match DATETIME NOT NULL, statut VARCHAR(255) NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB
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
            ALTER TABLE matchs DROP FOREIGN KEY fk_arbitre
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE matchs DROP FOREIGN KEY fk_equipe_domicile
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE matchs DROP FOREIGN KEY fk_equipe_exterieur
        SQL);
        $this->addSql(<<<'SQL'
            DROP TABLE arbitres
        SQL);
        $this->addSql(<<<'SQL'
            DROP TABLE equipes
        SQL);
        $this->addSql(<<<'SQL'
            DROP TABLE historique_modifications
        SQL);
        $this->addSql(<<<'SQL'
            DROP TABLE matchs
        SQL);
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql(<<<'SQL'
            CREATE TABLE arbitres (id INT AUTO_INCREMENT NOT NULL, nom_complet VARCHAR(150) CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_0900_ai_ci`, login VARCHAR(50) CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_0900_ai_ci`, mot_de_passe VARCHAR(255) CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_0900_ai_ci`, UNIQUE INDEX login (login), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_0900_ai_ci` ENGINE = InnoDB COMMENT = '' 
        SQL);
        $this->addSql(<<<'SQL'
            CREATE TABLE equipes (id INT AUTO_INCREMENT NOT NULL, nom VARCHAR(100) CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_0900_ai_ci`, ville VARCHAR(100) CHARACTER SET utf8mb4 DEFAULT NULL COLLATE `utf8mb4_0900_ai_ci`, UNIQUE INDEX nom (nom), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_0900_ai_ci` ENGINE = InnoDB COMMENT = '' 
        SQL);
        $this->addSql(<<<'SQL'
            CREATE TABLE historique_modifications (id INT AUTO_INCREMENT NOT NULL, match_id INT NOT NULL, arbitre_id INT DEFAULT NULL, date_modification DATETIME DEFAULT CURRENT_TIMESTAMP, description TEXT CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_0900_ai_ci`, INDEX fk_hist_arbitre (arbitre_id), INDEX fk_hist_match (match_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_0900_ai_ci` ENGINE = InnoDB COMMENT = '' 
        SQL);
        $this->addSql(<<<'SQL'
            CREATE TABLE matchs (id INT AUTO_INCREMENT NOT NULL, equipe_domicile_id INT NOT NULL, equipe_exterieur_id INT NOT NULL, arbitre_id INT DEFAULT NULL, score_domicile INT DEFAULT 0, score_exterieur INT DEFAULT 0, date_match DATETIME NOT NULL, statut VARCHAR(255) CHARACTER SET utf8mb4 DEFAULT 'A VENIR' COLLATE `utf8mb4_0900_ai_ci`, date_soumission DATETIME DEFAULT CURRENT_TIMESTAMP, INDEX fk_arbitre (arbitre_id), INDEX fk_equipe_domicile (equipe_domicile_id), INDEX fk_equipe_exterieur (equipe_exterieur_id), INDEX idx_date_match (date_match), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_0900_ai_ci` ENGINE = InnoDB COMMENT = '' 
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE historique_modifications ADD CONSTRAINT fk_hist_arbitre FOREIGN KEY (arbitre_id) REFERENCES arbitres (id) ON UPDATE NO ACTION ON DELETE SET NULL
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE historique_modifications ADD CONSTRAINT fk_hist_match FOREIGN KEY (match_id) REFERENCES matchs (id) ON UPDATE NO ACTION ON DELETE CASCADE
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE matchs ADD CONSTRAINT fk_arbitre FOREIGN KEY (arbitre_id) REFERENCES arbitres (id) ON UPDATE NO ACTION ON DELETE SET NULL
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE matchs ADD CONSTRAINT fk_equipe_domicile FOREIGN KEY (equipe_domicile_id) REFERENCES equipes (id) ON UPDATE NO ACTION
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE matchs ADD CONSTRAINT fk_equipe_exterieur FOREIGN KEY (equipe_exterieur_id) REFERENCES equipes (id) ON UPDATE NO ACTION
        SQL);
        $this->addSql(<<<'SQL'
            DROP TABLE match_result
        SQL);
        $this->addSql(<<<'SQL'
            DROP TABLE messenger_messages
        SQL);
    }
}
