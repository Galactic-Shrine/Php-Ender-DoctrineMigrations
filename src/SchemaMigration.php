<?php
declare(strict_types=1);
namespace GalacticShrine\Ender\DoctrineMigrations;

use Doctrine\DBAL\Platforms\AbstractMySQLPlatform;
use Doctrine\Migrations\AbstractMigration;

/** Base for schema migrations: MySQL DDL commits implicitly, so do not wrap it in a transaction. */
abstract class SchemaMigration extends AbstractMigration
{
    public function isTransactional(): bool
    {
        return !$this->connection->getDatabasePlatform() instanceof AbstractMySQLPlatform;
    }
}
