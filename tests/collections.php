<?php

use Coders\Phind\Collections;
use Coders\Phind\Collections\Collection;
use Coders\Phind\Collections\Entity;
use Coders\Phind\Query\Filter;
use Coders\Phind\Sources\AbstractKeyValue;
use Coders\Phind\Sources\AbstractSQL;
use Coders\Phind\Sources\Chain;
use Coders\Phind\Sources\SQL\SQLStatement;

require_once __DIR__ . '/../vendor/autoload.php';

class fakeKeyValue extends AbstractKeyValue {
    public function connection(): static
    {
        return $this;
    }

    public function get(string $key, $alternative = null): mixed
    {
        print "Getting key: $key" . PHP_EOL;
        return $alternative;
    }

    public function set(string $key, $value, $expire_at = null): bool
    {
        print "Setting key: $key to value: " . json_encode($value) . " with expiration: " . ($expire_at ? date('c', $expire_at) : 'none') . PHP_EOL;
        return true;
    }

    public function delete(string $key): bool
    {
        print "Deleting key: $key" . PHP_EOL;
        return true;
    }

    public function has(string $key): bool
    {
        print "Checking existence of key: $key" . PHP_EOL;
        return false;
    }
}

class fakeSQLStatement extends SQLStatement {
    public function execute(?array $values = null): bool
    {
        print "Executing with values: " . json_encode($values) . PHP_EOL;
        return true;
    }

    public function fetchAll(...$args): array
    {
        print "Fetching all results" . PHP_EOL;
        return [
            (object) ['_id' => '1', 'thread_title' => 'Lorem ipsum', 'author_id' => 1],
            (object) ['_id' => '2', 'thread_title' => 'Dolor sit amet', 'author_id' => 1],
        ];
    }

    public function rowCount(): int
    {
        return 1;
    }
}

class fakeMySQL extends AbstractSQL {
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


class Users extends Collection {
    public string $namespace = __NAMESPACE__ . '\\';
}

class Threads extends Collection {
    public string $namespace = __NAMESPACE__ . '\\';

    public function getByAuthorId(string $author_id): array {
        print 'Getting threads by author_id: ' . $author_id . PHP_EOL;
        $query = $this->query()
            ->filter(new Filter('author_id', $author_id));
        return $this->source->retrieve($query);
    }
}

class UserEntity extends Entity {
    public string $name;
    public int $age;
    public string $status;

    public function getThreads(): array {
        /** @var Threads $threads */
        $threads = Collections::get(Threads::class);
        return $threads->getByAuthorId($this->_id);
    }
}

class ThreadEntity extends Entity {
    public int $id;
    public string $title;
    public string $content;
    public int $author_id;
}

$db = new fakeMySQL();
$cache = new fakeKeyValue();
$chain = new Chain([$cache, $db]);

$collections = new Collections();
$collections->create($chain, [
    Users::class,
    Threads::class,
]);

var_dump($collections->get(Users::class));
$e = new UserEntity();
$e->name = 'John Doe';
$e->age = 30;
$e->status = 'active';
var_dump($e->save());

$e->getThreads();
