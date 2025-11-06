<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Fixed version
 */
final class Version20251015082731 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Fix Supplier table structure (email, phone, address)';
    }

    public function up(Schema $schema): void
    {
        // ✅ Make sure Supplier table columns exist or are properly configured
        // Remove the DROP statement that causes the error
        $this->addSql('ALTER TABLE supplier 
            CHANGE email email VARCHAR(255) DEFAULT NULL, 
            CHANGE phone phone VARCHAR(20) DEFAULT NULL, 
            CHANGE address address VARCHAR(255) DEFAULT NULL
        ');
    }

    public function down(Schema $schema): void
    {
        // Restore previous column structure (if you roll back)
        $this->addSql('ALTER TABLE supplier 
            CHANGE email email VARCHAR(255) NOT NULL, 
            CHANGE phone phone VARCHAR(50) NOT NULL, 
            CHANGE address address LONGTEXT NOT NULL
        ');
    }
}
