<?php

namespace Coders\Phind\Sources;

use Coders\Phind\Query;

abstract class AbstractKeyValue extends AbstractDataSource
{

    /**
     * Store new records in the key-value store
     */
    public function store(Query $query): bool
    {
        return $this->connection()->set($this->key($query), $query->values, time() + 86400);
    }

    /**
     * Retrieve records from the key-value store
     */
    public function retrieve(Query $query): mixed
    {
        return $this->connection()->get($this->key($query));
    }

    /**
     * Change existing records in the key-value store
     */
    public function change(Query $query): bool
    {
        return $this->connection()->set($this->key($query), $query->values, time() + 86400);
    }

    /** 
     * Delete records from the key-value store
     */
    public function remove(Query $query): bool
    {
        return $this->connection()->delete($this->key($query));
    }

    /** Retrieve a value from the key-value store */
    abstract public function get(string $key, $alternative = null): mixed;

    /** Store a value in the key-value store */
    abstract public function set(string $key, $value, $expire_at = null): bool;

    /** Remove a value from the key-value store */
    abstract public function delete(string $key): bool;

    /** Check if a key exists in the key-value store */
    abstract public function has(string $key): bool;

    /** 
     * Generate a unique key for the query 
     */
    protected function key(Query $query): string
    {
        return $query->collection . ':' . ($query->values['_id'] ?? '');
    }
    
}