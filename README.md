# Idempotent Consumer Doctrine Persistence Bundle

This bundle provide persistence layer for idempotent consumer using doctrine

## Requirements

| PHP          | Symfony       | Doctrine DBAL | Doctrine ORM |
|--------------|---------------|---------------|--------------|
| 7.4, 8.0–8.3 | 5.4, 6.4, 7.4 | 2.13, 3, 4    | 2.17+, 3     |

Tested in CI with: PHP 7.4 + lowest dependencies (DBAL 2.13, ORM 2.17),
PHP 7.4 + Symfony 5.4, PHP 8.1 + Symfony 6.4, PHP 8.3 + Symfony 7.4
(DBAL 4, ORM 3) and PHP 8.3 + ORM 2 / DBAL 2.

## Installation

Add this package to your project
```shell
composer require mrandmrssmith/idempotent-consumer-doctrine-persistence-bundle
```

## Usage
1. Configure doctrine
    - in your `doctrine.yaml` add mapping for this bundle. XML mapping works with ORM 2 and ORM 3 (recommended):
```yaml
          mms_idempotent_consumer_doctrine_persistence_bundle:
              is_bundle: false
              type: xml
              dir: '%kernel.project_dir%/vendor/mrandmrssmith/idempotent-consumer-doctrine-persistence-bundle/src/Resources/config/doctrine'
              prefix: 'MrAndMrsSmith\IdempotentConsumerDoctrinePersistenceBundle\Entity'
              alias: IdempotentConsumerDoctrinePersistenceBundle
```
    - annotation mapping is still supported on ORM 2 only (ORM 3 removed annotations):
```yaml
          mms_idempotent_consumer_doctrine_persistence_bundle:
              is_bundle: false
              type: annotation
              dir: '%kernel.project_dir%/vendor/mrandmrssmith/idempotent-consumer-doctrine-persistence-bundle/src/Entity'
              prefix: 'MrAndMrsSmith\IdempotentConsumerDoctrinePersistenceBundle\Entity'
              alias: IdempotentConsumerDoctrinePersistenceBundle
```
2. Configure your migrations in `doctrine_migrations.yaml` to `migration_paths` add:
```yaml
        'MrAndMrsSmith\IdempotentConsumerDoctrinePersistenceBundle\Persistence\Migrations': '%kernel.project_dir%/vendor/mrandmrssmith/idempotent-consumer-doctrine-persistence-bundle/src/Persistence/Migrations'
```
3. Run migrations as usual
```shell
  bin/console doctrine:migrations:migrate
```
