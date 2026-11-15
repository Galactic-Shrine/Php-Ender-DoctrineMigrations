<?php
declare(strict_types=1);
namespace GalacticShrine\Ender\DoctrineMigrations\Tests\Fixtures;
use Doctrine\DBAL\Schema\Schema;
use GalacticShrine\Ender\DoctrineMigrations\SchemaMigration;

final class Version202611150002 extends SchemaMigration
{
    public function up(Schema $Schema): void { $this->addSql("ALTER TABLE ender_test_migration_items ADD COLUMN extra VARCHAR(40) DEFAULT NULL"); }
    public function down(Schema $Schema): void { $this->addSql('ALTER TABLE ender_test_migration_items DROP COLUMN extra'); }
}
