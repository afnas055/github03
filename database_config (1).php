<?php
// Database Configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'enrollment_system');

// Database Connection Class (Abstraction)
abstract class Database {
    protected $connection;
    
    public function __construct() {
        $this->connect();
    }
    
    protected function connect() {
        $this->connection = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        
        if (!$this->connection) {
            die("Connection failed: " . mysqli_connect_error());
        }
        
        mysqli_set_charset($this->connection, "utf8");
    }
    
    public function getConnection() {
        return $this->connection;
    }
    
    protected function query($sql) {
        $result = mysqli_query($this->connection, $sql);
        if (!$result) {
            die("Query failed: " . mysqli_error($this->connection));
        }
        return $result;
    }
    
    protected function escape($value) {
        return mysqli_real_escape_string($this->connection, $value);
    }
    
    public function __destruct() {
        if ($this->connection) {
            mysqli_close($this->connection);
        }
    }
}
?>