# Ender Doctrine Migrations

Package optionnel **ender/doctrine-migrations** : ender/doctrine-dbal et Doctrine Migrations ^3.9, version verrouillée 3.9.8. L'ORM n'est requis que pour FromEntityManager et la génération depuis les entités.

```php
// Retour de cli-config.php :
return \GalacticShrine\Ender\DoctrineMigrations\MigrationsFactory::FromConnection(
    $Connection,
    ['App\\Migrations' => __DIR__ . '/migrations'],
);
// Ou FromEntityManager($EntityManager, $Directories).
```

La factory retourne une DependencyFactory native sans synchronisation ni migration automatique. La table de suivi par défaut est ender_migration_versions, configurable avec un identifiant SQL simple distinct de ender_documents.

Les classes applicatives peuvent étendre SchemaMigration : transactionnelles sur SQLite, non transactionnelles sur MySQL dont les DDL valident implicitement. Une erreur MySQL peut donc laisser un schéma partiellement modifié. Le mode all_or_nothing est désactivé.

Commandes : migrations:status, migrations:sync-metadata-storage, migrations:diff, migrations:migrate --dry-run et migrations:migrate. Configurer un filtre de tables explicite pour diff sur une base partagée.

Le dry-run peut initialiser le suivi des versions. Il simule addSql, pas les effets de bord arbitraires du PHP de migration. Les migrations sont du code de confiance. Recréer la factory et le plan entre plusieurs exécutions dans un processus : Doctrine fige les instances exécutées.

Ce package gère les schémas SQL ; ender/storage-migration reste le projet distinct de transfert de documents.

[Démo MySQL](https://github.com/Galactic-Shrine/Php-Ender-DemoMySQL) · [Démo SQLite](https://github.com/Galactic-Shrine/Php-Ender-DemoSQLite) — Guide (`Php-Ender-Documentation/DOCTRINE.md`).
