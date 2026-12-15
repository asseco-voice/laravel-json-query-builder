<?php

declare(strict_types=1);

namespace Asseco\JsonQueryBuilder\Types;

class GuidType extends UuidType
{
    public static function name(): string
    {
        return 'guid';
    }
}
