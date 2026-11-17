<?php
declare(strict_types=1);
namespace GalacticShrine\Ender\DoctrineMigrations\Tests;

use GalacticShrine\Ender\DoctrineDbal\ConnectionFactory;
use GalacticShrine\Ender\DoctrineMigrations\MigrationsFactory;
use GalacticShrine\Ender\DoctrineMigrations\Tests\Fixtures\Version202611150001;
use GalacticShrine\Ender\DoctrineMigrations\Tests\Fixtures\Version202611150002;
use Doctrine\Migrations\MigratorConfiguration;
use Doctrine\Migrations\Version\Version;
use PHPUnit\Framework\TestCase;

final class MigrationsFactoryTest extends TestCase
{
    public function testDryRunUpgradeRepeatAndDowngradeWithVersionTracking(): void
    {
        $Connection = ConnectionFactory::Create(['driver' => 'pdo_sqlite', 'memory' => true]);
        $Factory = MigrationsFactory::FromConnection($Connection, [__NAMESPACE__ . '\Fixtures' => __DIR__ . '/Fixtures']);
        self::assertSame([], $Connection->createSchemaManager()->listTableNames());
        self::assertSame(0, $Factory->getMetadataStorage()->getExecutedMigrations()->count());
        $Factory->getMetadataStorage()->ensureInitialized();
        $Plan = $Factory->getMigrationPlanCalculator()->getPlanUntilVersion(new Version(Version202611150002::class));
        self::assertCount(2, $Plan);
        $Factory->getMigrator()->migrate($Plan, (new MigratorConfiguration())->setDryRun(true));
        self::assertFalse($Connection->createSchemaManager()->tablesExist(['ender_test_migration_items']));
        self::assertSame(0, $Factory->getMetadataStorage()->getExecutedMigrations()->count());
        $Factory = MigrationsFactory::FromConnection($Connection, [__NAMESPACE__ . '\Fixtures' => __DIR__ . '/Fixtures']);
        $Plan = $Factory->getMigrationPlanCalculator()->getPlanUntilVersion(new Version(Version202611150002::class));
        $Factory->getMigrator()->migrate($Plan, new MigratorConfiguration());
        self::assertSame('preserved', $Connection->fetchOne('SELECT label FROM ender_test_migration_items WHERE id = 1'));
        self::assertSame(2, $Factory->getMetadataStorage()->getExecutedMigrations()->count());
        self::assertCount(0, $Factory->getMigrationPlanCalculator()->getPlanUntilVersion(new Version(Version202611150002::class)));
        $Factory = MigrationsFactory::FromConnection($Connection, [__NAMESPACE__ . '\Fixtures' => __DIR__ . '/Fixtures']);
        $Down = $Factory->getMigrationPlanCalculator()->getPlanUntilVersion(new Version(Version202611150001::class));
        $Factory->getMigrator()->migrate($Down, new MigratorConfiguration());
        self::assertSame('preserved', $Connection->fetchOne('SELECT label FROM ender_test_migration_items WHERE id = 1'));
        self::assertSame(1, $Factory->getMetadataStorage()->getExecutedMigrations()->count());
        $Factory = MigrationsFactory::FromConnection($Connection, [__NAMESPACE__ . '\Fixtures' => __DIR__ . '/Fixtures']);
        $Zero = $Factory->getMigrationPlanCalculator()->getPlanUntilVersion(new Version('0'));
        $Factory->getMigrator()->migrate($Zero, new MigratorConfiguration());
        self::assertFalse($Connection->createSchemaManager()->tablesExist(['ender_test_migration_items']));
        self::assertSame(0, $Factory->getMetadataStorage()->getExecutedMigrations()->count());
    }


    public function testFailedSqliteMigrationRollsBackSchemaAndDoesNotRecordSuccess(): void
    {
        $Connection = ConnectionFactory::Create(['driver' => 'pdo_sqlite', 'memory' => true]);
        $Factory = MigrationsFactory::FromConnection($Connection, [__NAMESPACE__ . '\FailureFixtures' => __DIR__ . '/FailureFixtures']);
        $Factory->getMetadataStorage()->ensureInitialized();
        $Plan = $Factory->getMigrationPlanCalculator()->getPlanUntilVersion(new Version(__NAMESPACE__ . '\FailureFixtures\Version202611159999'));
        try { $Factory->getMigrator()->migrate($Plan, new MigratorConfiguration()); self::fail('Migration should fail'); }
        catch (\Doctrine\DBAL\Exception) {
            self::assertFalse($Connection->createSchemaManager()->tablesExist(['ender_failed_migration']));
            self::assertSame(0, $Factory->getMetadataStorage()->getExecutedMigrations()->count());
            self::assertFalse($Connection->isTransactionActive());
        }
    }

    public function testInvalidNamespacePathsAndMetadataNamesAreRejected(): void
    {
        $Connection = ConnectionFactory::Create(['driver' => 'pdo_sqlite', 'memory' => true]);
        foreach ([
            fn () => MigrationsFactory::FromConnection($Connection, [], 'ender_documents'),
            fn () => MigrationsFactory::FromConnection($Connection, [], 'a;DROP TABLE b'),
            fn () => MigrationsFactory::FromConnection($Connection, ['Bad Namespace' => __DIR__]),
            fn () => MigrationsFactory::FromConnection($Connection, ['Valid' => __DIR__ . '/missing']),
        ] as $Call) {
            try { $Call(); self::fail('Invalid configuration accepted'); }
            catch (\InvalidArgumentException) { self::assertSame([], $Connection->createSchemaManager()->listTableNames()); }
        }
    }
}
