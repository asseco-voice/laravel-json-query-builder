<?php

use Asseco\JsonQueryBuilder\RequestParameters\CountParameter;
use Asseco\JsonQueryBuilder\RequestParameters\DoesntHaveRelationsParameter;
use Asseco\JsonQueryBuilder\RequestParameters\GroupByParameter;
use Asseco\JsonQueryBuilder\RequestParameters\LimitParameter;
use Asseco\JsonQueryBuilder\RequestParameters\OffsetParameter;
use Asseco\JsonQueryBuilder\RequestParameters\OrderByParameter;
use Asseco\JsonQueryBuilder\RequestParameters\RelationsParameter;
use Asseco\JsonQueryBuilder\RequestParameters\ReturnsParameter;
use Asseco\JsonQueryBuilder\RequestParameters\SearchParameter;
use Asseco\JsonQueryBuilder\RequestParameters\SoftDeletedParameter;
use Asseco\JsonQueryBuilder\SearchCallbacks\Between;
use Asseco\JsonQueryBuilder\SearchCallbacks\Contains;
use Asseco\JsonQueryBuilder\SearchCallbacks\EndsWith;
use Asseco\JsonQueryBuilder\SearchCallbacks\Equals;
use Asseco\JsonQueryBuilder\SearchCallbacks\GreaterThan;
use Asseco\JsonQueryBuilder\SearchCallbacks\GreaterThanOrEqual;
use Asseco\JsonQueryBuilder\SearchCallbacks\LessThan;
use Asseco\JsonQueryBuilder\SearchCallbacks\LessThanOrEqual;
use Asseco\JsonQueryBuilder\SearchCallbacks\NotBetween;
use Asseco\JsonQueryBuilder\SearchCallbacks\NotEquals;
use Asseco\JsonQueryBuilder\SearchCallbacks\StartsWith;
use Asseco\JsonQueryBuilder\Types\BooleanType;
use Asseco\JsonQueryBuilder\Types\GenericType;
use Asseco\JsonQueryBuilder\Types\GuidType;
use Asseco\JsonQueryBuilder\Types\UuidType;

return [
    /**
     * Registered request parameters.
     */
    'request_parameters' => [
        SearchParameter::class,
        ReturnsParameter::class,
        OrderByParameter::class,
        RelationsParameter::class,
        LimitParameter::class,
        OffsetParameter::class,
        CountParameter::class,
        GroupByParameter::class,
        SoftDeletedParameter::class,
        DoesntHaveRelationsParameter::class,
    ],

    /**
     * Registered operators/callbacks. Operator order matters!
     * Callbacks having more const OPERATOR characters must come before those with less.
     */
    'operators' => [
        NotBetween::class,
        LessThanOrEqual::class,
        GreaterThanOrEqual::class,
        Between::class,
        NotEquals::class,
        Equals::class,
        LessThan::class,
        GreaterThan::class,
        Contains::class,
        StartsWith::class,
        EndsWith::class,
    ],

    /**
     * Registered types. Generic type is the default one and should be used if
     * no special care for type value is needed.
     */
    'types' => [
        GenericType::class,
        BooleanType::class,
        UuidType::class,
        GuidType::class,
    ],

    /**
     * List of globally forbidden columns to search on.
     * Searching by forbidden columns will throw an exception
     * This takes precedence before other exclusions.
     */
    'global_forbidden_columns' => [
        // 'id', 'created_at' ...
    ],

    /**
     * TODO: these options are currently disabled and will not work
     * Refined options for a single model.
     * Use if you want to enforce rules on a specific model without affecting globally all models.
     */
    'model_options' => [

        /**
         * For real usage, use real models without quotes. This is only meant to show the available options.
         */
        'SomeModel::class' => [
            /**
             * If enabled, this will read from model guarded/fillable properties
             * and decide whether it is allowed to search by these parameters.
             * If guarded property is present, fillable won't be taken. Laravel standard
             * is to use one or the other, not both.
             * This takes precedence before forbidden columns, but if both are used, it
             * will behave like union of columns to be excluded.
             * Searching on forbidden columns will throw an exception.
             */
            'eloquent_exclusion' => false,
            /**
             * Disable search on specific columns. Searching on forbidden columns will throw an exception.
             */
            'forbidden_columns' => ['column', 'column2'],
            /**
             * Array of columns to order by in 'column => direction' format.
             * 'order-by' from query string takes precedence before these values.
             */
            'order_by' => [
                'id' => 'asc',
                'created_at' => 'desc',
            ],
            /**
             * List of columns to return. Return values forwarded within the request will
             * override these values. This acts as a 'SELECT /return only columns/' from.
             * By default, 'SELECT *' will be ran.
             */
            'returns' => ['column', 'column2'],
            /**
             * List of relations to load by default. These will be overridden if provided within query string.
             */
            'relations' => ['rel1', 'rel2'],
            /**
             * Allow aggregations in 'returns', e.g. "count:*", "sum:amount", "count:distinct:name",
             * "year:created_at" or "min:year:created_at". Only real, non-forbidden columns of the
             * model can be used. Off by default.
             */
            'aggregations' => false,

            /**
             * TBD
             * Some column names may be different on frontend than on backend.
             * It is possible to map such columns so that the true ORM
             * property stays hidden.
             */
            'column_mapping' => [
                'frontend_column' => 'backend_column',
            ],
        ],
    ],
];
