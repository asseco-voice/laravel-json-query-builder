<?php

declare(strict_types=1);

namespace Asseco\JsonQueryBuilder\Tests\Unit\Parsers;

use Asseco\JsonQueryBuilder\CategorizedValues;
use Asseco\JsonQueryBuilder\Exceptions\JsonQueryBuilderException;
use Asseco\JsonQueryBuilder\SearchParser;
use Asseco\JsonQueryBuilder\Tests\TestCase;
use Mockery;
use PHPUnit\Framework\Attributes\DataProvider;

class CategorizedValuesTest extends TestCase
{
    protected SearchParser $searchParser;

    public function setUp(): void
    {
        parent::setUp();

        $this->searchParser = Mockery::mock(SearchParser::class);

        $this->searchParser->type = 'string';
    }

    #[\PHPUnit\Framework\Attributes\Test]
    public function has_null_value()
    {
        $this->searchParser->values = ['123', '456', 'null', '789'];

        $categorizedValues = new CategorizedValues($this->searchParser);

        $this->assertTrue($categorizedValues->null);
    }

    #[\PHPUnit\Framework\Attributes\Test]
    public function has_no_null_value()
    {
        $this->searchParser->values = ['123', '456', '789'];

        $categorizedValues = new CategorizedValues($this->searchParser);

        $this->assertFalse($categorizedValues->null);
    }

    #[\PHPUnit\Framework\Attributes\Test]
    public function has_not_null_value()
    {
        $this->searchParser->values = ['123', '456', '!null', '789'];

        $categorizedValues = new CategorizedValues($this->searchParser);

        $this->assertTrue($categorizedValues->notNull);
    }

    #[\PHPUnit\Framework\Attributes\Test]
    public function has_no_not_null_value()
    {
        $this->searchParser->values = ['123', '456', '789'];

        $categorizedValues = new CategorizedValues($this->searchParser);

        $this->assertFalse($categorizedValues->notNull);
    }

    #[\PHPUnit\Framework\Attributes\Test]
    public function has_not_values()
    {
        $this->searchParser->values = ['123', '!456', '!789'];

        $categorizedValues = new CategorizedValues($this->searchParser);

        $this->assertEquals(['456', '789'], $categorizedValues->not);
    }

    #[\PHPUnit\Framework\Attributes\Test]
    public function has_not_like_values()
    {
        $this->searchParser->values = ['123', '!%456', '!789%'];

        $categorizedValues = new CategorizedValues($this->searchParser);

        $this->assertEquals(['%456', '789%'], $categorizedValues->notLike);
    }

    #[\PHPUnit\Framework\Attributes\Test]
    public function has_and_values()
    {
        $this->searchParser->values = ['123', '456', '!789'];

        $categorizedValues = new CategorizedValues($this->searchParser);

        $this->assertEquals(['123', '456'], $categorizedValues->and);
    }

    #[\PHPUnit\Framework\Attributes\Test]
    public function has_and_like_values()
    {
        $this->searchParser->values = ['123', '%456', '789%'];

        $categorizedValues = new CategorizedValues($this->searchParser);

        $this->assertEquals(['%456', '789%'], $categorizedValues->andLike);
    }

    public static function partialUuidSearches(): array
    {
        return [
            'like both sides' => ['=', '%9f1c%', 'andLike'],
            'like suffix' => ['=', '9f1c%', 'andLike'],
            'negated like' => ['=', '!%9f1c%', 'notLike'],
            'not equals like' => ['!=', '%9f1c%', 'andLike'],
            'contains' => ['contains', '9f1c', 'and'],
            'starts with' => ['starts_with', '9f1c', 'and'],
            'ends with' => ['ends_with', '9f1c', 'and'],
        ];
    }

    #[DataProvider('partialUuidSearches')]
    #[\PHPUnit\Framework\Attributes\Test]
    public function partial_uuid_values_are_not_rejected(string $operator, string $value, string $category)
    {
        config(['database.default' => 'pgsql']);
        $this->searchParser->type = 'uuid';
        $this->searchParser->operator = $operator;
        $this->searchParser->values = [$value];

        $categorizedValues = new CategorizedValues($this->searchParser);

        $this->assertEquals([ltrim($value, '!')], $categorizedValues->{$category});
    }

    #[\PHPUnit\Framework\Attributes\Test]
    public function exact_non_uuid_value_is_rejected_on_postgres()
    {
        config(['database.default' => 'pgsql']);
        $this->searchParser->type = 'uuid';
        $this->searchParser->operator = '=';
        $this->searchParser->values = ['ABC-1'];

        $this->expectException(JsonQueryBuilderException::class);

        new CategorizedValues($this->searchParser);
    }
}
