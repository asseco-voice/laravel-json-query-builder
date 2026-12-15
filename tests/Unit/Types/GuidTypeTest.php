<?php

declare(strict_types=1);

namespace Asseco\JsonQueryBuilder\Tests\Unit\Types;

use Asseco\JsonQueryBuilder\Exceptions\JsonQueryBuilderException;
use Asseco\JsonQueryBuilder\Tests\TestCase;
use Asseco\JsonQueryBuilder\Types\GuidType;

class GuidTypeTest extends TestCase
{
    private const VALID = '9f1c2b3e-4d5a-4b6c-8d7e-0123456789ab';

    public function setUp(): void
    {
        parent::setUp();

        config(['database.default' => 'pgsql']);
    }

    #[\PHPUnit\Framework\Attributes\Test]
    public function name_is_guid()
    {
        $this->assertSame('guid', GuidType::name());
    }

    #[\PHPUnit\Framework\Attributes\Test]
    public function valid_uuid_passes_unchanged()
    {
        $this->assertSame([self::VALID], (new GuidType())->prepare([self::VALID]));
    }

    #[\PHPUnit\Framework\Attributes\Test]
    public function throws_on_invalid_value()
    {
        $this->expectException(JsonQueryBuilderException::class);

        (new GuidType())->prepare(['ABC-1']);
    }
}
