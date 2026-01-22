<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260122151510 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE contrato (id INT AUTO_INCREMENT NOT NULL, numero INT NOT NULL, fecha_contrato DATETIME NOT NULL, metodo_pago VARCHAR(255) NOT NULL, num_cuotas INT NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE factura (id INT AUTO_INCREMENT NOT NULL, pago DOUBLE PRECISION NOT NULL, num_cuota_pagada INT NOT NULL, fecha_pago DATETIME NOT NULL, contrato_id INT DEFAULT NULL, INDEX IDX_F9EBA00970AE7BF1 (contrato_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE factura ADD CONSTRAINT FK_F9EBA00970AE7BF1 FOREIGN KEY (contrato_id) REFERENCES contrato (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE factura DROP FOREIGN KEY FK_F9EBA00970AE7BF1');
        $this->addSql('DROP TABLE contrato');
        $this->addSql('DROP TABLE factura');
    }
}
