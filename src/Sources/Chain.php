<?php

namespace Coders\Phind\Sources;

use Coders\Phind\Query;
use Coders\Phind\Sources\AbstractDataSource;
use Exception;

class Chain extends AbstractDataSource
{
    /** @var AbstractDataSource[] */
    protected array $sources = [];

    /**
     * Constructor
     */
    public function __construct(array $sources)
    {
        $this->sources = $sources;
    }

    /**
     * Chain does not support direct connections
     */
    public function connection(): static
    {
        throw new Exception("Chain does not support direct connections.");
    }

    /**
     * Store a new record in all sources in the chain
     */
    public function store(Query $query): bool
    {
        // reverted order for storing
        foreach (array_reverse($this->sources) as $source) {
            if (!$source->store($query)) {
                return false;
            }
        }
        return true;
    }

    /**
     * Retrieve records from the first source that has them, 
     * and propagate them back to previous sources in the chain
     */
    public function retrieve(Query $query): mixed
    {
        // pull from sources in order
        for ($i = 0; $i < count($this->sources); $i++) {
            $source = $this->sources[$i];
            $results = $source->retrieve($query);
            if ($results) {
                foreach($results as $result) {
                    // propagate data back to previous sources
                    for ($j = $i - 1; $j >= 0; $j--) {
                        
                        $queryClone = clone $query;
                        $queryClone->set((array) $result);
                        $this->sources[$j]->store($queryClone);
                    }
                }
                // @todo handle arrays of results
                return $results;
            }
        }
        return null;
    }

    /**
     * Change existing records in all sources in the chain
     */
    public function change(Query $query): bool
    {
        // reverted order for storing
        foreach (array_reverse($this->sources) as $source) {
            if (!$source->change($query)) {
                return false;
            }
        }
        return true;
    }

    /**
     * Remove records from all sources in the chain
     */
    public function remove(Query $query): bool
    {
        // delete from sources in order
        foreach ($this->sources as $source) {
            if (!$source->remove($query)) {
                return false;
            }
        }
        return true;
    }
}
