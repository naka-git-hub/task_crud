<?php

namespace Config;

use PDO;

class Database

{
    private $host = 'localhost';
    private $dbName = 'task_crud_db';
    private $username = 'root';
    private $password = '';
    private $connection;


    public function connect()
    {
        try {

            $this->connection = new PDO(
                "mysql:host={this->host};dbname={this->dbName}",
                $this->username,
                $this->password
            );

            $this->connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE);
            
            return this->connection;

        } catch (PDOException $e) {

            die("Database connection failed: " . $e->getMessage());
        
        }
            
    }


}

