<?php

declare(strict_types=1);

namespace Asseco\JsonQueryBuilder\Types;

use Asseco\JsonQueryBuilder\Exceptions\JsonQueryBuilderException;
use Illuminate\Support\Str;

class UuidType extends AbstractType
{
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
            if (!Str::isUuid($value)) {
                throw new JsonQueryBuilderException('Wrong argument type provided');
            }
        }

        return $values;
    }
}
