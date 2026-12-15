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

    #[\PHPUnit\Framework\Attributes\Test]
    public function valid_uuid_passes_unchanged()
    {
        $this->assertSame([self::VALID], (new UuidType())->prepare([self::VALID]));
    }

    public static function invalidValues(): array
    {
        return [
            'not a uuid' => ['ABC-1'],
            'number' => ['12345'],
            'empty' => [''],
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
}
