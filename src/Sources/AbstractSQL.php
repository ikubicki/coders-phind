<?php

namespace Coders\Phind\Sources;

use Coders\Phind\Query;
use Coders\Phind\Query\AbstractFiltersGroup;
use Coders\Phind\Query\FilterableInterface;
use Coders\Phind\Query\OrFilters;
use Coders\Phind\Query\SortDesc;
use Coders\Phind\Sources\SQL\SQLStatement;

abstract class AbstractSQL extends AbstractDataSource
{

    /**
     * Store a new record in the database
     */
    public function store(Query $query): bool
    {
        [$fields, $placeholders, $values] = $this->processInsertQuery($query);
        $sql = <<<"SQL"
            INSERT INTO {$query->collection} 
            ({$fields})
            VALUES 
            ({$placeholders});
        SQL;
        return $this->run($sql, $values) > 0;
    }

    /**
     * Retrieve records from the database
     */
    public function retrieve(Query $query): mixed
    {
        $fields = '*';
        if (!empty($query->select)) {
            $fields = array_map([$this, 'quoteField'], $query->select);
            $fields = implode(', ', $fields);
        }
        [$placeholders, $values] = $this->processSelectQuery($query);
        $sql = <<<"SQL"
            SELECT $fields 
            FROM {$query->collection}
            WHERE $placeholders
        SQL;
        if (!empty($query->sort)) {
            $sorts = array_map(function ($sort) {
                $direction = $sort instanceof SortDesc ? 'DESC' : 'ASC';
                return "{$this->quoteField($sort->field)} {$direction}";
            }, $query->sort);
            $sql .= " ORDER BY " . implode(', ', $sorts);
        }
        if ($query->limit) {
            $sql .= " LIMIT {$query->limit}";
        }
        if ($query->offset) {
            $sql .= " OFFSET {$query->offset}";
        }
        return $this->all($sql, $values);
    }

    /**
     * Change existing records in the database
     */
    public function change(Query $query): bool
    {
        [$setClause, $setValues] = $this->processUpdateQuery($query);
        [$placeholders, $whereValues] = $this->processSelectQuery($query);
        $values = array_merge($setValues, $whereValues);
        $sql = <<<"SQL"
            UPDATE {$query->collection}
            SET {$setClause}
            WHERE {$placeholders}
        SQL;
        if ($query->limit) {
            $sql .= " LIMIT {$query->limit}";
        }
        return $this->run($sql, $values) > 0;
    }

    /**
     * Remove records from the database
     */
    public function remove(Query $query): bool
    {
        [$placeholders, $values] = $this->processSelectQuery($query);
        $sql = <<<"SQL"
            DELETE FROM {$query->collection}
            WHERE {$placeholders}
        SQL;
        if ($query->limit) {
            $sql .= " LIMIT {$query->limit}";
        }
        return $this->run($sql, $values) > 0;
    }

    /** Prepare a SQL statement for execution */
    abstract public function prepare(string $sql): SQLStatement;

    /**
     * Retrieve a single record from the database
     */
    public function one(string $sql, array $values = []): mixed
    {
        $statement = $this->connection()->prepare($sql);
        $statement->execute($values);
        return $statement->fetchObject();
    }

    /**
     * Retrieve multiple records from the database
     */
    public function all(string $sql, array $values = []): array
    {
        $statement = $this->connection()->prepare($sql);
        $statement->execute($values);
        return $statement->fetchAll(SQLStatement::FETCH_OBJ);
    }

    /**
     * Execute a SQL statement and return the number of affected rows
     */
    public function run(string $sql, array $values = []): int
    {
        $statement = $this->connection()->prepare($sql);
        $statement->execute($values);
        return $statement->rowCount();
    }

    /**
     * Process an insert query to generate SQL parts
     */
    protected function processInsertQuery(Query $query): array
    {
        $fields = array_keys($query->values);
        $fields = array_map([$this, 'quoteField'], $fields);
        $placeholders = array_fill(0, count($fields), '?');
        $placeholders = implode(', ', $placeholders);
        $fields = implode(', ', $fields);
        $values = array_values($query->values);
        return [$fields, $placeholders, $values];
    }

    /**
     * Process an update query to generate SQL parts
     */
    protected function processUpdateQuery(Query $query): array
    {
        $fields = array_keys($query->values);
        $values = array_values($query->values);
        foreach ($fields as &$field) {
            $field = "{$this->quoteField($field)} = ?";
        }
        $fields = implode(', ', $fields);
        return [$fields, $values];
    }

    /**
     * Process a select query to generate SQL parts
     */
    protected function processSelectQuery(Query $query): array
    {
        return $this->processFilters($query->filters);
    }

    /**
     * Recursively process filters to generate SQL parts
     */
    protected function processFilters(AbstractFiltersGroup $filters): array
    {
        $criterias = [];
        $values = [];
        foreach ($filters->filters as $filter) {
            if ($filter instanceof AbstractFiltersGroup) {
                [$subCriteria, $subValues] = $this->processFilters($filter);
                $criterias[] = "($subCriteria)";
                $values = array_merge($values, $subValues);
            } else {
                $criterias[] = "{$this->quoteField($filter->field)} {$this->processOperator($filter->operator)} ?";
                $values[] = $filter->value;
            }
        }
        $operator = $filters instanceof OrFilters ? 'OR' : 'AND';

        return [implode(" $operator ", $criterias), $values];
    }

    /**
     * Process an operator to generate SQL operator
     */
    protected function processOperator(string $operator): string
    {
        switch ($operator) {
            case FilterableInterface::EQUALS:
                return '=';
            case FilterableInterface::NOT_EQUALS:
                return '!=';
            case FilterableInterface::GREATER_THAN:
                return '>';
            case FilterableInterface::LESS_THAN:
                return '<';
            case FilterableInterface::GREATER_EQUALS:
                return '>=';
            case FilterableInterface::LESS_EQUALS:
                return '<=';
            case FilterableInterface::LIKE:
                return 'LIKE';
            default:
                throw new \InvalidArgumentException("Unsupported operator: $operator");
        }
    }

    /**
     * Quote a field name to prevent SQL injection
     */
    protected function quoteField(string $value): string
    {
        return "`$value`";
    }

}
