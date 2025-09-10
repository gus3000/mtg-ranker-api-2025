<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250910172625 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE card (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, scryfall_id CHAR(36) NOT NULL --(DC2Type:guid)
        , lang VARCHAR(255) NOT NULL, oracle_id CHAR(36) NOT NULL --(DC2Type:guid)
        , prints_search_uri VARCHAR(255) NOT NULL, rulings_uri VARCHAR(255) NOT NULL, scryfall_uri VARCHAR(255) NOT NULL, uri VARCHAR(255) NOT NULL, name VARCHAR(255) NOT NULL, cmc INTEGER DEFAULT NULL, keywords CLOB DEFAULT NULL --(DC2Type:simple_array)
        , layout VARCHAR(255) NOT NULL, loyalty INTEGER DEFAULT NULL, mana_cost VARCHAR(255) DEFAULT NULL, oracle_text VARCHAR(1023) DEFAULT NULL, reserved BOOLEAN NOT NULL, artist VARCHAR(255) DEFAULT NULL, booster BOOLEAN NOT NULL, border_color VARCHAR(10) NOT NULL, collector_number VARCHAR(255) NOT NULL, highres_image BOOLEAN NOT NULL, rarity VARCHAR(10) NOT NULL, released_at DATE NOT NULL, reprint BOOLEAN NOT NULL, scryfall_set VARCHAR(10) NOT NULL, arena_id INTEGER DEFAULT NULL, mtgo_id INTEGER DEFAULT NULL, multiverse_ids CLOB DEFAULT NULL --(DC2Type:simple_array)
        , tcgplayer_id INTEGER DEFAULT NULL)');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_161498D3C4213070 ON card (scryfall_id)');
        $this->addSql('CREATE TABLE card_color (card_id INTEGER NOT NULL, color_id INTEGER NOT NULL, PRIMARY KEY(card_id, color_id), CONSTRAINT FK_5E62B92F4ACC9A20 FOREIGN KEY (card_id) REFERENCES card (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE, CONSTRAINT FK_5E62B92F7ADA1FB5 FOREIGN KEY (color_id) REFERENCES color (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('CREATE INDEX IDX_5E62B92F4ACC9A20 ON card_color (card_id)');
        $this->addSql('CREATE INDEX IDX_5E62B92F7ADA1FB5 ON card_color (color_id)');
        $this->addSql('CREATE TABLE color (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, abbr VARCHAR(1) NOT NULL, name VARCHAR(10) NOT NULL)');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_665648E94D4901 ON color (abbr)');
        $this->addSql('CREATE TABLE deck (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, event_id INTEGER NOT NULL, source VARCHAR(255) NOT NULL, external_id INTEGER DEFAULT NULL, CONSTRAINT FK_4FAC363771F7E88B FOREIGN KEY (event_id) REFERENCES event (id) NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('CREATE INDEX IDX_4FAC363771F7E88B ON deck (event_id)');
        $this->addSql('CREATE TABLE event (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, title VARCHAR(255) NOT NULL, stars INTEGER NOT NULL, date DATE NOT NULL)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP TABLE card');
        $this->addSql('DROP TABLE card_color');
        $this->addSql('DROP TABLE color');
        $this->addSql('DROP TABLE deck');
        $this->addSql('DROP TABLE event');
    }
}
