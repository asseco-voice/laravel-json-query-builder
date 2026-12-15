<?php

declare(strict_types=1);

namespace Asseco\JsonQueryBuilder\Types;

use Asseco\JsonQueryBuilder\Exceptions\JsonQueryBuilderException;
use Illuminate\Support\Facades\DB;

class UuidType extends AbstractType
{
    protected const PATTERN = '/^(\{)?[0-9a-f]{4}(?:-?[0-9a-f]{4}){7}(?(1)\})$/iD';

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
        if (DB::connection()->getDriverName() !== 'pgsql') {
            return $values;
        }

        foreach ($values as $value) {
            if (!preg_match(static::PATTERN, (string) $value)) {
                throw new JsonQueryBuilderException('Wrong argument type provided');
            }
        }

        return $values;
    }

    /**
     * @param  array  $values
     * @return array
     */
    public function prepareLike(array $values): array
    {
        return $values;
    }
}
