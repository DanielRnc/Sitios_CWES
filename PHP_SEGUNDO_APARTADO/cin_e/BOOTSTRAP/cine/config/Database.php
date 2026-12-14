<?php

class Database
{
    private $hots = DB_HOST;
    private $db_name = DB_NAME;
    private $username = DB_USER;
    private $charset = DB_CHARSET;
    private $conn = null;

    public function getConnection()
    {
        if ($this->conn ===null){
            try {
                $dsn = "mysql:host=" . $this->host . ";dbname=" . $this->db_name . ";charset=" . $this->charset; 
                $this->conn = new PDO($dsn, $this->username, $this->password);

                $this->conn->setAttribute(PDO::ATR_ERRMODE, PDO::ERRMODE_EXCEPTION);

                $this->conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
            } catch () {
                error_log("Error de conexión: " . $e->getMessage());
                return null;
            }
            return $this->conn;
        }   
    }
}