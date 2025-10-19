<?php

namespace Coders\Phind\Query;

class Filter implements FilterableInterface
{

    public function __construct(
        public string $field,
        public mixed $value,
        public string $operator = '='
    ) {
        $this->operator = match ($operator) {
            '=', 'eq' => self::EQUALS,
            '!=', '<>', 'ne' => self::NOT_EQUALS,
            '>', 'gt' => self::GREATER_THAN,
            '<', 'lt' => self::LESS_THAN,
            '>=', 'gte' => self::GREATER_EQUALS,
            '<=', 'lte' => self::LESS_EQUALS,
            'like' => self::LIKE,
            'in' => self::IN,
            default => throw new \InvalidArgumentException("Invalid operator: $operator"),
        };
    }
}
