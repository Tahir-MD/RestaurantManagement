<?php
// =============================================
// Database Connection Class
// =============================================

require_once __DIR__ . '/config.php';

class Database {
    private static $instance = null;
    private $connection;
    
    private function __construct() {
        try {
            $this->connection = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
            
            if ($this->connection->connect_error) {
                throw new Exception("Connection failed: " . $this->connection->connect_error);
            }
            
            $this->connection->set_charset("utf8mb4");
        } catch (Exception $e) {
            die("Database Error: " . $e->getMessage());
        }
    }
    
    public static function getInstance() {
        if (self::$instance == null) {
            self::$instance = new Database();
        }
        return self::$instance;
    }
    
    public function getConnection() {
        return $this->connection;
    }
    
    public function prepare($sql) {
        return $this->connection->prepare($sql);
    }
    
    public function escape($string) {
        return $this->connection->real_escape_string($string);
    }
    
    public function lastInsertId() {
        return $this->connection->insert_id;
    }
    
    public function affectedRows() {
        return $this->connection->affected_rows;
    }
    
    public function query($sql) {
        return $this->connection->query($sql);
    }
    
    public function close() {
        if ($this->connection) {
            $this->connection->close();
        }
    }
}

// Helper function
function db() {
    return Database::getInstance()->getConnection();
}

// Test connection on load
$testQuery = db()->query("SELECT 1");
if (!$testQuery) {
    die("Database connection failed. Please check your configuration.");
}
?>