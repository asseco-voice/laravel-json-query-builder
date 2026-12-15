<?php

declare(strict_types=1);

namespace Asseco\JsonQueryBuilder\Types;

use Asseco\JsonQueryBuilder\Exceptions\JsonQueryBuilderException;

class UuidType extends AbstractType
{
    protected const PATTERN = '/^(?:[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}|[0-9a-f]{32}|\{[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}\})$/iD';

    public static function name(): string
    {
        return 'uuid';
    }

    /**
     * @param  array  $values
     * @return array
     *
     * @throws JsonQueryBuilderException
     */
    public function prepare(array $values): array
    {
        foreach ($values as $value) {
            if (!preg_match(static::PATTERN, (string) $value)) {
                throw new JsonQueryBuilderException('Wrong argument type provided');
            }
        }

        return $values;
    }
}
