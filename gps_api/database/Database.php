<?php

class Database {

    private $connection;

    public function __construct() {

        $host = "localhost";
        $dbName = "geo_tracker";
        $username = "root";
        $password = "";

        try {

            $dsn = "mysql:host=$host;dbname=$dbName;charset=utf8";

            $this->connection = new PDO(
                $dsn,
                $username,
                $password,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
                ]
            );

        } catch (Exception $e) {

            die("Database Connection Error : " . $e->getMessage());
        }
    }

    public function getConnection() {
        return $this->connection;
    }
}