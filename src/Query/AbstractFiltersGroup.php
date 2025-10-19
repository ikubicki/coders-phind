<?php

namespace Coders\Phind\Query;

abstract class AbstractFiltersGroup implements FilterableInterface
{
    /**
     * Constructor
     */
    public function __construct(
        public array $filters = []
    ) {
    }

    /**
     * Add a filter to the group
     */
    public function add(FilterableInterface $filter): self
    {
        $this->filters[] = $filter;
        return $this;
    }
}
