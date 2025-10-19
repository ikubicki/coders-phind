<?php

namespace Coders\Phind\Query;

abstract class AbstractSort
{
    public function __construct(
        public string $field
    ) {
    }
}
