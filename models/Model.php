<?php

require_once __DIR__ . '/../database.php';

class Model
{
    protected $db;
    protected $pdo;

    public function __construct()
    {
        $this->db = new Database();
        $this->pdo = $this->db->getConnection();
    }
}