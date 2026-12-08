# Changelog

All notable changes to this project will be documented in this file.

## [2.0.0] - 2026-12-08

### Added
- Support for PHP 8.0–8.3, Symfony 6.4 / 7.4, DBAL 4 and ORM 3.
- GitHub Actions test matrix (PHP 7.4 lowest/highest, 8.1, 8.3, and 8.3 pinned
  to ORM 2 / DBAL 2), with PHPStan, Psalm, PHPCompatibility 7.4–8.3 and
  `composer audit` on PHP 8.3.
- `make phpcompat-83-src` target.
- XML mapping for the `MessageStatus` entity (`src/Resources/config/doctrine`), usable with
  ORM 2 and ORM 3. Annotation mapping is kept for ORM 2 consumers.
- Mapping test that loads the real XML metadata (runs on ORM 2 and ORM 3).

### Fixed
- `MessageStatusDoctrineRepositoryTest` uses a real `ClassMetadata` instead of a mock.

### Changed
- Explicit version constraints instead of open-ended `>=`:
  `php ^7.4 || ^8.0`, `doctrine/dbal ^2.13 || ^3.7 || ^4.0`,
  `doctrine/orm ^2.17 || ^3.0`, `doctrine/doctrine-bundle ^2.7`,
  `doctrine/doctrine-migrations-bundle ^3.2`, `doctrine/migrations ^3.4`,
  `mrandmrssmith/idempotent-consumer-bundle ^1.0 || ^2.0`.
- Explicit Symfony requirements for the components the bundle uses
  (`config`, `dependency-injection`, `http-kernel`): `^5.4 || ^6.4 || ^7.4`
  (previously only pulled in indirectly via DoctrineBundle).
- Docker dev image and pre-commit hook: PHP 7.4 base image, hook runs on PHP 8.3.

### Removed
- Support for PHP 7.2 and 7.3.
- `roave/security-advisories` from require-dev (not installable on PHP 7.4);
  use `composer audit` instead.
