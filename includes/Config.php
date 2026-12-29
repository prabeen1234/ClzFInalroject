<?php
class Database {
    private $servername;
    private $username;
    private $password;
    private $database;
    private $port;
    private $con;

    public function __construct() {
        $this->servername = getenv('DB_HOST') ?: 'localhost';
        $this->username   = getenv('DB_USER') ?: 'root';
        $this->password   = getenv('DB_PASSWORD') ?: '';
        $this->database   = getenv('DB_NAME') ?: 'blood';
        $this->port       = (int)(getenv('DB_PORT') ?: 3306);
        $this->connect();
    }

    private function connect() {
        $this->con = new mysqli($this->servername, $this->username, $this->password, $this->database, $this->port);
        if ($this->con->connect_error) {
            die("Database connection failed: " . $this->con->connect_error);
        }
    }

    public function getConnection() {
        return $this->con;
    }

    public function close() {
        $this->con->close();
    }
}
?>