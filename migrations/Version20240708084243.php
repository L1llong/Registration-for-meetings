<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20240708084243 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE assistance (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, assistant_id INTEGER NOT NULL, boss_id INTEGER NOT NULL, CONSTRAINT FK_1B4F85F2E05387EF FOREIGN KEY (assistant_id) REFERENCES person (id) NOT DEFERRABLE INITIALLY IMMEDIATE, CONSTRAINT FK_1B4F85F2261FB672 FOREIGN KEY (boss_id) REFERENCES person (id) NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('CREATE INDEX IDX_1B4F85F2E05387EF ON assistance (assistant_id)');
        $this->addSql('CREATE INDEX IDX_1B4F85F2261FB672 ON assistance (boss_id)');
        $this->addSql('CREATE TABLE meeting (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, status_id INTEGER DEFAULT NULL, name VARCHAR(255) DEFAULT NULL, datetime DATETIME DEFAULT NULL, place VARCHAR(255) DEFAULT NULL, CONSTRAINT FK_F515E1396BF700BD FOREIGN KEY (status_id) REFERENCES status (id) NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('CREATE INDEX IDX_F515E1396BF700BD ON meeting (status_id)');
        $this->addSql('CREATE TABLE meeting_work_group (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, meeting_id INTEGER NOT NULL, work_group_id INTEGER NOT NULL, position BIGINT NOT NULL, CONSTRAINT FK_FCABC15467433D9C FOREIGN KEY (meeting_id) REFERENCES meeting (id) NOT DEFERRABLE INITIALLY IMMEDIATE, CONSTRAINT FK_FCABC1542BE1531B FOREIGN KEY (work_group_id) REFERENCES work_group (id) NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('CREATE INDEX IDX_FCABC15467433D9C ON meeting_work_group (meeting_id)');
        $this->addSql('CREATE INDEX IDX_FCABC1542BE1531B ON meeting_work_group (work_group_id)');
        $this->addSql('CREATE TABLE participant (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, person_id INTEGER NOT NULL, work_group_id INTEGER NOT NULL, meeting_id INTEGER NOT NULL, position BIGINT NOT NULL, is_present BOOLEAN DEFAULT NULL, is_replaced BOOLEAN DEFAULT NULL, reason VARCHAR(255) DEFAULT NULL, city VARCHAR(255) DEFAULT NULL, date DATE DEFAULT NULL, comment VARCHAR(255) DEFAULT NULL, CONSTRAINT FK_D79F6B11217BBB47 FOREIGN KEY (person_id) REFERENCES person (id) NOT DEFERRABLE INITIALLY IMMEDIATE, CONSTRAINT FK_D79F6B112BE1531B FOREIGN KEY (work_group_id) REFERENCES work_group (id) NOT DEFERRABLE INITIALLY IMMEDIATE, CONSTRAINT FK_D79F6B1167433D9C FOREIGN KEY (meeting_id) REFERENCES meeting (id) NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('CREATE INDEX IDX_D79F6B11217BBB47 ON participant (person_id)');
        $this->addSql('CREATE INDEX IDX_D79F6B112BE1531B ON participant (work_group_id)');
        $this->addSql('CREATE INDEX IDX_D79F6B1167433D9C ON participant (meeting_id)');
        $this->addSql('CREATE TABLE person (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, name VARCHAR(255) NOT NULL, post VARCHAR(255) NOT NULL)');
        $this->addSql('CREATE TABLE replacement (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, participant_id INTEGER NOT NULL, assistant_id INTEGER NOT NULL, CONSTRAINT FK_54D5F44A9D1C3019 FOREIGN KEY (participant_id) REFERENCES participant (id) NOT DEFERRABLE INITIALLY IMMEDIATE, CONSTRAINT FK_54D5F44AE05387EF FOREIGN KEY (assistant_id) REFERENCES person (id) NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('CREATE INDEX IDX_54D5F44A9D1C3019 ON replacement (participant_id)');
        $this->addSql('CREATE INDEX IDX_54D5F44AE05387EF ON replacement (assistant_id)');
        $this->addSql('CREATE TABLE status (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, name VARCHAR(255) NOT NULL)');
        $this->addSql('CREATE TABLE user (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, login VARCHAR(255) NOT NULL, password VARCHAR(255) NOT NULL)');
        $this->addSql('CREATE TABLE work_group (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, name VARCHAR(255) NOT NULL)');
        $this->addSql('CREATE TABLE messenger_messages (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, body CLOB NOT NULL, headers CLOB NOT NULL, queue_name VARCHAR(190) NOT NULL, created_at DATETIME NOT NULL --(DC2Type:datetime_immutable)
        , available_at DATETIME NOT NULL --(DC2Type:datetime_immutable)
        , delivered_at DATETIME DEFAULT NULL --(DC2Type:datetime_immutable)
        )');
        $this->addSql('CREATE INDEX IDX_75EA56E0FB7336F0 ON messenger_messages (queue_name)');
        $this->addSql('CREATE INDEX IDX_75EA56E0E3BD61CE ON messenger_messages (available_at)');
        $this->addSql('CREATE INDEX IDX_75EA56E016BA31DB ON messenger_messages (delivered_at)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP TABLE assistance');
        $this->addSql('DROP TABLE meeting');
        $this->addSql('DROP TABLE meeting_work_group');
        $this->addSql('DROP TABLE participant');
        $this->addSql('DROP TABLE person');
        $this->addSql('DROP TABLE replacement');
        $this->addSql('DROP TABLE status');
        $this->addSql('DROP TABLE user');
        $this->addSql('DROP TABLE work_group');
        $this->addSql('DROP TABLE messenger_messages');
    }
}
