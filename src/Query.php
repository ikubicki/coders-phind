<?php

namespace Coders\Phind;

use Coders\Phind\Query\AbstractFiltersGroup;
use Coders\Phind\Query\AbstractSort;
use Coders\Phind\Query\AndFilters;
use Coders\Phind\Query\FilterableInterface;

class Query
{
    public string $collection;
    public array $select = [];
    public AbstractFiltersGroup $filters;
    public array $joins = [];
    public array $values = [];
    public array $sort = [];
    public ?int $limit = null;
    public ?int $offset = 0;

    /** 
     * Constructor
     */
    public function __construct(string $collection)
    {
        $this->collection = $collection;
        $this->filters = new AndFilters();
    }

    /** 
     * Specify field or fields to select
     */
    public function select(mixed $fields): self
    {
        $this->select = (array) $fields;
        return $this;
    }

    /** 
     * Add a join to another query 
     */
    public function join(Query $query): self
    {
        $this->joins[] = $query;
        return $this;
    }

    /** 
     * Set one or more values 
     */
    public function set($field, $value = null): self
    {
        if (is_array($field)) {
            foreach ($field as $f => $v) {
                $this->values[$f] = $v;
            }
            return $this;
        }
        $this->values[$field] = $value;
        return $this;
    }

    /** 
     * Add a filter to the query 
     */
    public function filter(FilterableInterface $filter): self
    {
        $this->filters->add($filter);
        return $this;
    }

    /** 
     * Add a sort condition to the query
     */
    public function sortBy(AbstractSort $sort): self
    {
        $this->sort[] = $sort;
        return $this;
    }

    /** 
     * Set the limit for the query
     */
    public function limit(int $limit): self
    {
        $this->limit = $limit;
        return $this;
    }

    /** 
     * Set the offset for the query
     */
    public function offset(int $offset): self
    {
        $this->offset = $offset;
        return $this;
    }
}
