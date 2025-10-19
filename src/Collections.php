<?php

namespace Coders\Phind;

use Coders\Phind\Collections\Collection;
use Coders\Phind\Sources\AbstractDataSource;
use InvalidArgumentException;

class Collections
{

    public static array $collections = [];

    /**
     * Retrieve a stored collection instance
     */
    public static function get(string $class): Collection
    {
        return self::$collections[$class] ??
            throw new InvalidArgumentException("Collection not found");
    }

    /**
     * Retrieve a stored collection instance by its entity class name
     */
    public static function getByEntityClass(string $entityClass): Collection
    {
        $collectionClass = str_replace('Entity', 's', $entityClass);
        return self::get($collectionClass);
    }

    /**
     * Create and store a new collection
     * @param AbstractDataSource $source The data source instance
     * @param string|array $name The collection name or names
     */
    public static function create(AbstractDataSource $source, $class): void
    {
        foreach ((array) $class as $c) {
            self::register(new $c($source, $c));
        }
    }

    /**
     * Store a collection instance
     * @param string $name The collection name, will be ignored
     * @param mixed $collection The collection instance
     * @throws InvalidArgumentException When the provided instance is not a Collection
     */
    public static function register(Collection $collection): void
    {
        self::$collections[get_class($collection)] = $collection;
    }
}
