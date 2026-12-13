<?php
declare(strict_types=1);
namespace GalacticShrine\Ender\DoctrineMigrations;

use GalacticShrine\Translation\Contracts\ExceptionMessages;
use Doctrine\DBAL\Connection;
use Doctrine\Migrations\Configuration\Connection\ExistingConnection;
use Doctrine\Migrations\Configuration\EntityManager\ExistingEntityManager;
use Doctrine\Migrations\Configuration\Migration\ConfigurationArray;
use Doctrine\Migrations\DependencyFactory;
use Doctrine\ORM\EntityManagerInterface;

/** Creates native Doctrine Migrations services. No automatic synchronization or migration. */
final class MigrationsFactory
{
    /** @param array<string,string> $Directories namespace => directory */
    public static function FromConnection(
        Connection $Connection,
        array $Directories,
        string $MetadataTable = 'ender_migration_versions',
    ): DependencyFactory {
        return DependencyFactory::fromConnection(self::Configuration($Directories, $MetadataTable), new ExistingConnection($Connection));
    }

    /** Optional ORM integration: install ender/doctrine-orm in the application.
     * @param array<string,string> $Directories namespace => directory */
    public static function FromEntityManager(
        EntityManagerInterface $EntityManager,
        array $Directories,
        string $MetadataTable = 'ender_migration_versions',
    ): DependencyFactory {
        return DependencyFactory::fromEntityManager(self::Configuration($Directories, $MetadataTable), new ExistingEntityManager($EntityManager));
    }

    private static function Configuration(array $Directories, string $MetadataTable): ConfigurationArray
    {
        if (preg_match('/\A[A-Za-z_][A-Za-z0-9_]{0,62}\z/', $MetadataTable) !== 1 || $MetadataTable === 'ender_documents') {
            throw ExceptionMessages::Attach(
                new \InvalidArgumentException('Use a dedicated migration metadata table with a simple SQL identifier.'),
                'ender.doctrine.migration_metadata_invalid',
            );
        }
        $Paths = [];
        foreach ($Directories as $Namespace => $Directory) {
            if (!is_string($Namespace) || preg_match('/\A[A-Za-z_][A-Za-z0-9_]*(?:\\\\[A-Za-z_][A-Za-z0-9_]*)*\z/', $Namespace) !== 1
                || !is_string($Directory) || !is_dir($Directory) || !is_readable($Directory)) {
                throw ExceptionMessages::Attach(
                    new \InvalidArgumentException('Migrations require valid namespace => readable directory mappings.'),
                    'ender.doctrine.migration_locations_invalid',
                );
            }
            $Paths[$Namespace] = realpath($Directory);
        }
        return new ConfigurationArray([
            'migrations_paths' => $Paths,
            'table_storage' => ['table_name' => $MetadataTable],
            'all_or_nothing' => false,
            'check_database_platform' => true,
        ]);
    }
}
