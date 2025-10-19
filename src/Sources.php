<?php

namespace Coders\Phind;

use Coders\Phind\Sources\AbstractDataSource;
use Coders\Phind\Sources\SourceConfig;

class Sources
{

    public static array $sources = [];

    /**
     * Retrieve a source from the static registry.
     * 
     * @param string $name The source name
     * @return AbstractDataSource The data source
     * @throws \InvalidArgumentException When source is not found
     */
    public static function get(string $name): AbstractDataSource
    {
        return self::$sources[$name] ??
            throw new \InvalidArgumentException("Source $name not found.");
    }

    /**
     * Create and store a new source
     */
    public static function create(string $name, SourceConfig $config): AbstractDataSource
    {
        $driverClass = self::getDriverClass($config->driver);
        $connection = new $driverClass($config);
        self::register($name, $connection);
        return $connection;
    }

    /**
     * Store a source instance
     */
    public static function register(string $name, $source): void
    {
        $source->name = $name;
        self::$sources[$name] = $source;
    }

    /**
     * Get the class name for a given driver
     */
    protected static function getDriverClass(string $driver): string
    {
        $class = __NAMESPACE__ . '\\Sources\\' . ucfirst($driver);
        if (!class_exists($class)) {
            throw new \Exception("Driver class $class not found.");
        }
        return $class;
    }
}