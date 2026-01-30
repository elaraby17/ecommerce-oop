<?php

namespace EcommerceOop\EcommerceOop;

use PDO;
use PDOException;

class Database
{
    private static ?Database $instance = null;
    private PDO $connection;
    private function __construct(array $config)
    {
        try{
        $dns = "mysql:host={$config['db_host']};dbname={$config['db_name']};charset=utf8mb4";
        $this->connection = new PDO($dns, $config['db_user'], $config['db_pass']);
        $this->connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (\PDOException $e) {
            die("Database connection failed: " . $e->getMessage());
        }
    }
    public static function getInstance(array $config): Database
    {
        if (self::$instance === null) {
            self::$instance = new Database($config);
        }
        return self::$instance;
    }
    public function getConnection(): PDO
    {
        return $this->connection;
    }
}
