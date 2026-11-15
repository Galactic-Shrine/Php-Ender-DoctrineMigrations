<?php
declare(strict_types=1);
namespace GalacticShrine\Ender\DoctrineMigrations\Tests\Fixtures;
use Doctrine\DBAL\Schema\Schema;
use GalacticShrine\Ender\DoctrineMigrations\SchemaMigration;

final class Version202611150001 extends SchemaMigration
{
    public function up(Schema $Schema): void
    {
        $this->addSql('CREATE TABLE ender_test_migration_items (id INTEGER NOT NULL PRIMARY KEY, label VARCHAR(120) NOT NULL)');
        $this->addSql("INSERT INTO ender_test_migration_items (id, label) VALUES (1, 'preserved')");
    }
    public function down(Schema $Schema): void { $this->addSql('DROP TABLE ender_test_migration_items'); }
}
