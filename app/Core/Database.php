<?php

namespace App\Core;

use PDO;
use PDOException;
use RuntimeException;

final class Database
{
    private static ?PDO $connection = null;

    public static function connection(): PDO
    {
        if(self::$connection instanceof PDO){
            return self::$connection;
        }

        try{
            self::$connection = new PDO(
                'mysql:host='.HOST.';dbname='.DATABASE.';charset=utf8mb4',
                USER,
                PASSWORD,
                [
                    PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES=>false,
                    PDO::MYSQL_ATTR_INIT_COMMAND=>'SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci'
                ]
            );
        }catch(PDOException $exception){
            throw new RuntimeException('Nao foi possivel conectar ao banco de dados.',0,$exception);
        }

        return self::$connection;
    }
}
