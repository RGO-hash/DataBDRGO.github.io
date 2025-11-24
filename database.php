<?php
require_once 'config.php';

class Database {
    private $conn;
    
    public function __construct() {
        initializeDatabase();
        $this->connect();
    }
    
    private function connect() {
        $this->conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        
        if ($this->conn->connect_error) {
            die("Error de conexión: " . $this->conn->connect_error);
        }
        
        $this->conn->set_charset("utf8");
    }
    
    public function getConnection() {
        return $this->conn;
    }
    
    public function closeConnection() {
        if ($this->conn) {
            $this->conn->close();
        }
    }
    
    // Prevenir inyección SQL
    public function sanitize($data) {
        return $this->conn->real_escape_string(htmlspecialchars(trim($data)));
    }
}
?>