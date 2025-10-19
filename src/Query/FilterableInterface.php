<?php

namespace Coders\Phind\Query;

interface FilterableInterface
{
    const EQUALS = 'eq';
    const EQ = 'eq';
    const NOT_EQUALS = 'ne';
    const NE = 'ne';
    const GREATER_THAN = 'gt';
    const GT = 'gt';
    const LESS_THAN = 'lt';
    const LT = 'lt';
    const GREATER_EQUALS = 'gte';
    const GTE = 'gte';
    const LESS_EQUALS = 'lte';
    const LTE = 'lte';
    const LIKE = 'like';
    const IN = 'in';
    const AND = 'and';
    const OR = 'or';
}
