<?php

declare(strict_types=1);

namespace Tests\UnitTests\Mapping;

use Doctrine\ORM\Mapping\ClassMetadata;
use Doctrine\ORM\Mapping\Driver\SimplifiedXmlDriver;
use Doctrine\Persistence\Mapping\RuntimeReflectionService;
use MrAndMrsSmith\IdempotentConsumerDoctrinePersistenceBundle\Entity\MessageStatus;
use MrAndMrsSmith\IdempotentConsumerDoctrinePersistenceBundle\Persistence\MessageStatusDoctrineRepository;
use PHPUnit\Framework\TestCase;

/**
 * Loads the real Doctrine XML mapping of MessageStatus, so a broken mapping
 * fails in CI on both ORM 2 and ORM 3 (the other tests only use mocks).
 */
class MessageStatusMappingTest extends TestCase
{
    private const ENTITY_NAMESPACE = 'MrAndMrsSmith\IdempotentConsumerDoctrinePersistenceBundle\Entity';

    public function testXmlMapping(): void
    {
        $driver = new SimplifiedXmlDriver([
            __DIR__ . '/../../../src/Resources/config/doctrine' => self::ENTITY_NAMESPACE,
        ]);

        $metadata = new ClassMetadata(MessageStatus::class);
        $metadata->initializeReflection(new RuntimeReflectionService());
        $driver->loadMetadataForClass(MessageStatus::class, $metadata);

        self::assertSame('idempotent_consumer_doctrine_persistence_messages_statuses', $metadata->getTableName());
        self::assertSame(MessageStatusDoctrineRepository::class, $metadata->customRepositoryClassName);
        self::assertSame(['id'], $metadata->getIdentifierFieldNames());
        self::assertSame(ClassMetadata::GENERATOR_TYPE_AUTO, $metadata->generatorType);

        $expectedColumns = [
            'id' => ['id', 'integer'],
            'messageStatus' => ['message_status', 'string'],
            'messageIdempotentKey' => ['message_idempotent_key', 'string'],
            'name' => ['message_name', 'string'],
        ];
        foreach ($expectedColumns as $field => [$column, $type]) {
            self::assertSame($column, $metadata->getColumnName($field), $field);
            self::assertSame($type, $metadata->getTypeOfField($field), $field);
        }

        foreach (['messageStatus', 'messageIdempotentKey', 'name'] as $field) {
            self::assertFalse($metadata->isNullable($field), $field);
            self::assertSame(255, $metadata->getFieldMapping($field)['length'], $field);
        }
    }
}
