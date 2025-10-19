<?php

use Coders\Phind\Query\Builder;
use Coders\Phind\Sources\AbstractSQL;
use Coders\Phind\Sources\SQL\SQLStatement;

require_once __DIR__ . '/../vendor/autoload.php';

class fakeSQLStatement extends SQLStatement
{
    public function execute(?array $values = null): bool
    {
        print "Executing with values: " . json_encode($values) . "\n";
        return true;
    }
}

class fakeMySQL extends AbstractSQL
{
    public function connection(): static
    {
        return $this;
    }

    public function prepare(string $sql): SQLStatement
    {
        print "Preparing SQL: $sql\n";
        $pdo = new PDO('sqlite::memory:', null, null, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_STATEMENT_CLASS => [fakeSQLStatement::class],
        ]);
        $stmt = $pdo->prepare('select 1');
        return $stmt;
    }
}

$builder = new Builder('users');
$builder->select(['id', 'name'])
    ->where('age', 18, $builder::GTE)
    ->where('status', 'active');

$query = $builder->getQuery();

$mysql = new fakeMySQL();
$mysql->retrieve($query);

$mysql
    ->prepare("SELECT * FROM users WHERE age >= ? AND status = ?")
    ->execute([18, 'active']);
