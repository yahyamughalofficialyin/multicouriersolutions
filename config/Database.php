<?php

namespace Config;

use PDO;
use PDOException;

class Database {
    private static $instance = null;
    private $conn;

    private $host = '127.0.0.1';
    private $db_name = 'multicourier_db';
    private $username = 'root';
    private $password = '';

    private function __construct() {
        try {
            $this->conn = new PDO(
                "mysql:host=" . $this->host . ";dbname=" . $this->db_name . ";charset=utf8mb4",
                $this->username,
                $this->password,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false,
                ]
            );
        } catch (PDOException $e) {
            // Halt execution with a clean corporate diagnostics error message
            die("<div style='font-family:sans-serif; text-align:center; padding:5rem;'>
                    <h2 style='color:#1E3A5F;'>Database Connection Failure</h2>
                    <p style='color:#64748B;'>Please ensure MySQL is running in your XAMPP Control Panel and that the database 'multicourier_db' has been imported using <strong>database.sql</strong>.</p>
                    <p style='font-size:0.85rem; color:#EF4444;'>Error Log: " . htmlspecialchars($e->getMessage()) . "</p>
                 </div>");
        }
    }

    public static function getConnection() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance->conn;
    }
}
