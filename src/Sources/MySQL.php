<?php

namespace Coders\Phind\Sources;

use Coders\Phind\Sources\SQL\SQLStatement;
use PDO;

class MySQL extends AbstractSQL
{
    private SourceConfig $config;

    /**
     * Constructor
     */
    public function __construct(SourceConfig $config)
    {
        $this->config = $config;
    }

    /**
     * Get the PDO connection, creating it if necessary
     */
    public function connection(): self
    {
        if ($this->connection) {
            return $this;
        }

        $dsn = $this->config->buildDsn();
        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_STATEMENT_CLASS => [SQLStatement::class],
        ] + $this->config->options;

        $this->connection = new PDO($dsn, $this->config->user, $this->config->pass, $options);
        return $this;
    }

    /**
     * Prepare a SQL statement
     */
    public function prepare(string $sql): SQLStatement
    {
        if (!$this->connection) {
            $this->connection();
        }
        return $this->connection->prepare($sql);
    }
}