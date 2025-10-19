<?php

namespace Coders\Phind\Sources;

use Coders\Phind\Query;
use Coders\Phind\Query\AbstractFiltersGroup;
use Coders\Phind\Query\FilterableInterface;
use Coders\Phind\Query\OrFilters;

abstract class AbstractNoSQL extends AbstractDataSource
{
    /**
     * Store a new document in the database
     */
    public function store(Query $query): bool
    {
        $values = $this->createDocument($query);
        return $this->connection()->insert($query->collection, $values);
    }

    /**
     * Retrieve documents from the database
     */
    public function retrieve(Query $query): mixed
    {
        $filters = $this->processFindQuery($query);
        return $this->connection()->find($query->collection, $filters);
    }

    /**
     * Change existing documents in the database
     */
    public function change(Query $query): bool
    {
        $filters = $this->processFindQuery($query);
        $values = $this->processUpdateQuery($query);
        return $this->connection()->update($query->collection, $filters, $values);
    }

    /**
     * Remove documents from the database
     */
    public function remove(Query $query): bool
    {
        $filters = $this->processFindQuery($query);
        return $this->connection()->delete($query->collection, $filters);
    }

    /** Retrieve a value from the key-value store */
    abstract public function insert(string $key, $alternative = null): mixed;

    /** Store a value in the key-value store */
    abstract public function find(string $key, $value, $expire_at = null): bool;

    /** Update a value in the key-value store */
    abstract public function update(string $key): bool;

    /** Remove a value from the key-value store */
    abstract public function delete(string $key): bool;

    /** Create a document from the query values */
    protected function createDocument(Query $query): array
    {
        return $query->values;
    }

    /** 
     * Process a find query to generate filters
     */
    protected function processFindQuery(Query $query): array
    {
        return $this->processFilters($query->filters);
    }

    /**
     * Recursively process filters to generate query criteria
     */
    protected function processFilters(AbstractFiltersGroup $filters): array
    {
        $criterias = [];
        foreach ($filters->filters as $filter) {
            if ($filter instanceof AbstractFiltersGroup) {
                $criterias[] = $this->processFilters($filter);
            } else {
                $criterias[] = [$filter->field => $this->processOperator(
                    $filter->operator,
                    $filter->value
                )];
            }
        }
        $operator = $filters instanceof OrFilters ? '$or' : '$and';
        return [$operator => $criterias];
    }

    /**
     * Process an update query to generate update values
     */
    protected function processUpdateQuery(Query $query): array
    {
        return $query->values;
    }

    /**
     * Process an operator to generate query criteria
     */
    protected function processOperator(string $operator, $value): mixed
    {
        switch ($operator) {
            case FilterableInterface::EQUALS:
                return $value;
            case FilterableInterface::NOT_EQUALS:
                return ['$ne' => $value];
            case FilterableInterface::GREATER_THAN:
                return ['$gt' => $value];
            case FilterableInterface::LESS_THAN:
                return ['$lt' => $value];
            case FilterableInterface::GREATER_EQUALS:
                return ['$gte' => $value];
            case FilterableInterface::LESS_EQUALS:
                return ['$lte' => $value];
            case FilterableInterface::LIKE:
                return "/$value/";
            case FilterableInterface::IN:
                return ['$in' => $value];
            default:
                return $value;
        }
    }
}
