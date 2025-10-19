<?php

namespace Coders\Phind\Sources;

class StaticCache extends AbstractKeyValue
{
    protected static array $data = [];
    protected SourceConfig $config;

    /**
     * Constructor
     */
    public function __construct(SourceConfig $config)
    {
        $this->config = $config;
    }

    /**
     * Get the connection (itself in this case)
     */
    public function connection(): self
    {
        return $this;
    }

    /**
     * Retrieve a value from the key-value store
     */
    public function get(string $key, $alternative = null): mixed
    {
        return self::$data[$key] ?? $alternative;
    }

    /**
     * Check if a key exists in the key-value store
     */
    public function has(string $key): bool
    {
        return isset(self::$data[$key]);
    }

    /**
     * Store a value in the key-value store
     */
    public function set(string $key, $value, $expire_at = null): bool
    {
        self::$data[$key] = $value;
        return true;
    }

    /**
     * Remove a value from the key-value store
     */
    public function delete(string $key): bool
    {
        if (isset(self::$data[$key])) {
            unset(self::$data[$key]);
            return true;
        }
        return false;
    }
}