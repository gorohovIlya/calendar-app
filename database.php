<?php

class Database
{
    protected $pdo;

    public function __construct() 
    {
        $config = include 'config.php'; 
        try 
        {
            $this->pdo = new PDO(
                "mysql:host={$config['host']};dbname={$config['dbname']};charset={$config['charset']}",
                $config['username'],
                $config['password']
            );
        } 
        catch(PDOException $e) 
        {
            die("Connection failed: " . $e->getMessage());
        }
    }

    public function getConnection() 
    {
        return $this->pdo;
    }
}