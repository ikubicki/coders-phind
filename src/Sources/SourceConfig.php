<?php

namespace Coders\Phind\Sources;

class SourceConfig
{
    public string $driver = '';
    public string $host = 'localhost';
    public int $port = 0;
    public string $user = '';
    public string $pass = '';
    public string $collection = '';
    public string $prefix = '';
    public array $options = [];

    /**
     * Build the DSN string based on the configuration
     */
    public function buildDsn(): string
    {
        return "{$this->driver}:host={$this->host};port={$this->port};dbname={$this->collection};charset=utf8mb4";
    }
}