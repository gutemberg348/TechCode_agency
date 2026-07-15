<?php

use App\Core\Database;

final class Mysql
{
    public static function conect(): PDO
    {
        return Database::connection();
    }
}
