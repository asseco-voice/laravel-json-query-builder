<?php

declare(strict_types=1);

namespace Asseco\JsonQueryBuilder\Tests\Unit\Config;

use Asseco\JsonQueryBuilder\Config\TypesConfig;
use Asseco\JsonQueryBuilder\Tests\TestCase;
use Asseco\JsonQueryBuilder\Types\BooleanType;
use Asseco\JsonQueryBuilder\Types\GenericType;
use Asseco\JsonQueryBuilder\Types\GuidType;
use Asseco\JsonQueryBuilder\Types\UuidType;
use Exception;

class TypesConfigTest extends TestCase
{
    #[\PHPUnit\Framework\Attributes\Test]
    public function passes_on_valid_config()
    {
        $typesConfig = new TypesConfig();

        $this->assertNotEmpty($typesConfig->registered);
    }

    #[\PHPUnit\Framework\Attributes\Test]
    public function throws_on_missing_config()
    {
        $this->expectException(Exception::class);

        config(['asseco-json-query-builder' => []]);

        new TypesConfig();
    }

    #[\PHPUnit\Framework\Attributes\Test]
    public function it_returns_type_class()
    {
        $typesConfig = new TypesConfig();

        $this->assertEquals(new BooleanType(),
            $typesConfig->getTypeClassFromTypeName('boolean'));
    }

    #[\PHPUnit\Framework\Attributes\Test]
    public function it_returns_uuid_type()
    {
        $typesConfig = new TypesConfig();

        $this->assertEquals(new UuidType(),
            $typesConfig->getTypeClassFromTypeName('uuid'));
    }

    #[\PHPUnit\Framework\Attributes\Test]
    public function it_returns_guid_type()
    {
        $typesConfig = new TypesConfig();

        $this->assertEquals(new GuidType(),
            $typesConfig->getTypeClassFromTypeName('guid'));
    }

    #[\PHPUnit\Framework\Attributes\Test]
    public function it_returns_generic_type_if_non_existing_type_is_given()
    {
        $typesConfig = new TypesConfig();

        $this->assertEquals(new GenericType(),
            $typesConfig->getTypeClassFromTypeName('test'));
    }

    #[\PHPUnit\Framework\Attributes\Test]
    public function it_throws_exception_if_neither_generic_type_nor_given_type_exist()
    {
        $this->expectException(Exception::class);

        config(['asseco-json-query-builder.types' => []]);

        $typesConfig = new TypesConfig();

        $this->assertEquals(new GenericType(),
            $typesConfig->getTypeClassFromTypeName('test'));
    }
}
