<?php

declare(strict_types=1);

namespace Asseco\JsonQueryBuilder\Tests\Unit\Types;

use Asseco\JsonQueryBuilder\Exceptions\JsonQueryBuilderException;
use Asseco\JsonQueryBuilder\Tests\TestCase;
use Asseco\JsonQueryBuilder\Types\UuidType;
use PHPUnit\Framework\Attributes\DataProvider;

class UuidTypeTest extends TestCase
{
    private const VALID = '9f1c2b3e-4d5a-4b6c-8d7e-0123456789ab';

    public function setUp(): void
    {
        parent::setUp();

        config(['database.default' => 'pgsql']);
    }

    #[\PHPUnit\Framework\Attributes\Test]
    public function valid_uuid_passes_unchanged()
    {
        $this->assertSame([self::VALID], (new UuidType())->prepare([self::VALID]));
    }

    public static function validForms(): array
    {
        return [
            'uppercase' => ['9F1C2B3E-4D5A-4B6C-8D7E-0123456789AB'],
            'no hyphens' => ['9f1c2b3e4d5a4b6c8d7e0123456789ab'],
            'braced' => ['{' . self::VALID . '}'],
            'hyphen every four digits' => ['a0ee-bc99-9c0b-4ef8-bb6d-6bb9-bd38-0a11'],
            'braced, some hyphens' => ['{a0eebc99-9c0b4ef8-bb6d6bb9-bd380a11}'],
        ];
    }

    #[DataProvider('validForms')]
    #[\PHPUnit\Framework\Attributes\Test]
    public function accepted_forms_pass_unchanged(string $value)
    {
        $this->assertSame([$value], (new UuidType())->prepare([$value]));
    }

    public static function invalidValues(): array
    {
        return [
            'not a uuid' => ['ABC-1'],
            'number' => ['12345'],
            'trailing newline' => [self::VALID . "\n"],
            'empty' => [''],
            'opening brace only' => ['{' . self::VALID],
            'closing brace only' => [self::VALID . '}'],
            '31 hex' => ['9f1c2b3e4d5a4b6c8d7e0123456789a'],
            'leading hyphen' => ['-' . self::VALID],
            'trailing hyphen' => [self::VALID . '-'],
            'double hyphen' => ['9f1c2b3e--4d5a-4b6c-8d7e-0123456789ab'],
        ];
    }

    #[DataProvider('invalidValues')]
    #[\PHPUnit\Framework\Attributes\Test]
    public function throws_on_invalid_value(string $value)
    {
        $this->expectException(JsonQueryBuilderException::class);

        (new UuidType())->prepare([$value]);
    }

    #[\PHPUnit\Framework\Attributes\Test]
    public function throws_on_mixed_list()
    {
        $this->expectException(JsonQueryBuilderException::class);

        (new UuidType())->prepare([self::VALID, 'ABC-1']);
    }

    #[\PHPUnit\Framework\Attributes\Test]
    public function like_values_pass_unchanged()
    {
        $this->assertSame(['%9f1c%'], (new UuidType())->prepareLike(['%9f1c%']));
    }

    #[\PHPUnit\Framework\Attributes\Test]
    public function invalid_value_passes_unchanged_outside_postgres()
    {
        config(['database.default' => 'sqlite']);

        $this->assertSame(['ABC-1'], (new UuidType())->prepare(['ABC-1']));
    }
}
