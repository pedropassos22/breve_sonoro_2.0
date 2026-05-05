<?php

class Database
{
    private static $instance;

    public static function connect()
    {
        if (!self::$instance) {

            $config = require dirname(__DIR__, 2) . '/config/config.php';
            $db = $config['db'];

            self::$instance = new PDO(
                "mysql:host={$db['host']};dbname={$db['name']};charset=utf8mb4",
                $db['user'],
                $db['pass'],
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
                ]
            );
        }

        return self::$instance;
    }
}