<?php

namespace Coders\Phind\Sources\SQL;

use PDO;
use PDOStatement;

class SQLStatement extends PDOStatement
{

    const FETCH_OBJ = PDO::FETCH_OBJ;
}