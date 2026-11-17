<?php
declare(strict_types=1);
namespace GalacticShrine\Ender\DoctrineMigrations\Tests\FailureFixtures;
use Doctrine\DBAL\Schema\Schema;
use GalacticShrine\Ender\DoctrineMigrations\SchemaMigration;
final class Version202611159999 extends SchemaMigration
{
    public function up(Schema $Schema): void
    {
        $this->addSql('CREATE TABLE ender_failed_migration (id INTEGER PRIMARY KEY)');
        $this->addSql('INSERT INTO definitely_missing_table (id) VALUES (1)');
    }
    public function down(Schema $Schema): void { $this->addSql('DROP TABLE ender_failed_migration'); }
}
