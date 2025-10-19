<?php

namespace Coders\Phind\Sources;

use Coders\Phind\Query;

abstract class AbstractDataSource
{

    protected $connection;
    public string $name;

    /** Establish and return the connection to the data source */
    abstract public function connection(): static;

    /** Store a new record in the source */
    abstract public function store(Query $query): bool;

    /** Retrieve records from the source */
    abstract public function retrieve(Query $query): mixed;

    /** Change existing records in the source */
    abstract public function change(Query $query): bool;

    /** Remove records from the source */
    abstract public function remove(Query $query): bool;
}
