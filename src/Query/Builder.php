<?php

namespace Coders\Phind\Query;

use Coders\Phind\Query;
use InvalidArgumentException;

class Builder implements FilterableInterface
{
    
    public Query $query;

    /**
     * Initialize the query builder with an optional collection name
     */
    public function __construct($collection = '')
    {
        $this->query = new Query($collection);
    }

    /**
     * Set the collection for the query
     */
    public function from(string $collection): self
    {
        $this->query->collection = $collection;
        return $this;
    }

    /**
     * Specify field or fields to select
     */
    public function select(mixed $fields): self
    {
        $this->query->select((array) $fields);
        return $this;
    }

    /**
     * Add a WHERE condition to the query
     */
    public function where(mixed $field, mixed $value, string $operator = Filter::EQUALS): self
    {
        if (empty($this->query->filters)) {
            $this->query->filters = new AndFilters();
        }
        if ($field instanceof self) {
            $this->query->filters->add($field->query->filters);
        }
        else if ($field instanceof FilterableInterface) {
            $this->query->filters->add($field);
        }
        else {
            $this->query->filters->add(new Filter($field, $value, $operator));
        }
        return $this;
    }

    /**
     * Add an OR condition to the query
     */
    public function and(mixed $field, mixed $value, string $operator = Filter::EQUALS): self
    {
        if (!$this->query->filters instanceof AndFilters) {
            $andGroup = new AndFilters();
            $andGroup->filters = $this->query->filters->filters ?? [];
            $this->query->filters = $andGroup;
        }
        if ($field instanceof self) {
            $this->query->filters->add($field->query->filters);
        }
        else if ($field instanceof FilterableInterface) {
            $this->query->filters->add($field);
        }
        else {
            $this->query->filters->add(new Filter($field, $value, $operator));
        }
        return $this;
    }

    /**
     * Add an OR condition to the query
     */
    public function or(mixed $field, mixed $value, string $operator = Filter::EQUALS): self
    {
        if (!$this->query->filters instanceof OrFilters) {
            $orGroup = new OrFilters();
            $orGroup->filters = $this->query->filters->filters ?? [];
            $this->query->filters = $orGroup;
        }
        if ($field instanceof self) {
            $this->query->filters->add($field->query->filters);
        }
        else if ($field instanceof FilterableInterface) {
            $this->query->filters->add($field);
        }
        else {
            $this->query->filters->add(new Filter($field, $value, $operator));
        }
        return $this;
    }

    /**
     * Start a new group of filters
     */
    public function group(): self
    {
        return new self();
    }

    /**
     * Set the limit for the query
     */
    public function limit(int $limit): self
    {
        $this->query->limit($limit);
        return $this;
    }

    /**
     * Add a sort condition to the query
     */
    public function sortBy(string $field, string $direction): self
    {
        switch (strtolower($direction)) {
            case 'asc':
            case 'ascending':
                $sort = new SortAsc($field);
                break;
            case 'desc':
            case 'descending':
                $sort = new SortDesc($field);
                break;
            default:
                throw new InvalidArgumentException("Invalid sort direction: $direction");
        }
        $this->query->sortBy($sort);
        return $this;
    }

    /**
     * Get the built query
     */
    public function getQuery(): Query
    {
        return $this->query;
    }
}
