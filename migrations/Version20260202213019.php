<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260202213019 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE artworks (id INT AUTO_INCREMENT NOT NULL, title VARCHAR(255) NOT NULL, description LONGTEXT DEFAULT NULL, image_url VARCHAR(500) DEFAULT NULL, daily_price NUMERIC(10, 2) NOT NULL, status VARCHAR(20) NOT NULL, quality_score INT DEFAULT NULL, quality_issues JSON DEFAULT NULL, quality_suggestions JSON DEFAULT NULL, created_at DATETIME NOT NULL, category1_id INT NOT NULL, category2_id INT NOT NULL, INDEX IDX_A2E004C7987AE85A (category1_id), INDEX IDX_A2E004C78ACF47B4 (category2_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE category1 (id INT AUTO_INCREMENT NOT NULL, name VARCHAR(120) NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE category2 (id INT AUTO_INCREMENT NOT NULL, name VARCHAR(120) NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE rentals (id INT AUTO_INCREMENT NOT NULL, start_at DATE NOT NULL, end_at DATE NOT NULL, status VARCHAR(20) NOT NULL, total_price NUMERIC(10, 2) NOT NULL, created_at DATETIME NOT NULL, artwork_id INT NOT NULL, user_id INT NOT NULL, INDEX IDX_35ACDB48DB8FFA4 (artwork_id), INDEX IDX_35ACDB48A76ED395 (user_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE users (id INT AUTO_INCREMENT NOT NULL, email VARCHAR(180) NOT NULL, password VARCHAR(255) NOT NULL, roles JSON NOT NULL, created_at DATETIME NOT NULL, UNIQUE INDEX UNIQ_1483A5E9E7927C74 (email), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('ALTER TABLE artworks ADD CONSTRAINT FK_A2E004C7987AE85A FOREIGN KEY (category1_id) REFERENCES category1 (id)');
        $this->addSql('ALTER TABLE artworks ADD CONSTRAINT FK_A2E004C78ACF47B4 FOREIGN KEY (category2_id) REFERENCES category2 (id)');
        $this->addSql('ALTER TABLE rentals ADD CONSTRAINT FK_35ACDB48DB8FFA4 FOREIGN KEY (artwork_id) REFERENCES artworks (id)');
        $this->addSql('ALTER TABLE rentals ADD CONSTRAINT FK_35ACDB48A76ED395 FOREIGN KEY (user_id) REFERENCES users (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE artworks DROP FOREIGN KEY FK_A2E004C7987AE85A');
        $this->addSql('ALTER TABLE artworks DROP FOREIGN KEY FK_A2E004C78ACF47B4');
        $this->addSql('ALTER TABLE rentals DROP FOREIGN KEY FK_35ACDB48DB8FFA4');
        $this->addSql('ALTER TABLE rentals DROP FOREIGN KEY FK_35ACDB48A76ED395');
        $this->addSql('DROP TABLE artworks');
        $this->addSql('DROP TABLE category1');
        $this->addSql('DROP TABLE category2');
        $this->addSql('DROP TABLE rentals');
        $this->addSql('DROP TABLE users');
    }
}
