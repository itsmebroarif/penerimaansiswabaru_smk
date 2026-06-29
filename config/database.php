<?php
/**
 * Database connection configuration using PDO
 */
class Database {
    private $host = "localhost";
    private $db_name = "saw_smk";
    private $username = "root";
    private $password = "";
    public $conn;

    public function getConnection() {
        $this->conn = null;
        try {
            // First connect to MySQL server without selecting db name in case it doesn't exist
            $this->conn = new PDO(
                "mysql:host=" . $this->host . ";charset=utf8mb4",
                $this->username,
                $this->password
            );
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

            // Create database if not exists
            $this->conn->exec("CREATE DATABASE IF NOT EXISTS `" . $this->db_name . "` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
            $this->conn->exec("USE `" . $this->db_name . "`");

            // Self-healing check: check if students table exists and has less than 5 records
            $runMigration = false;
            try {
                $check = $this->conn->query("SELECT COUNT(*) as count FROM students")->fetch();
                if ($check['count'] < 5) {
                    $runMigration = true;
                }
            } catch (PDOException $e) {
                // Table doesn't exist
                $runMigration = true;
            }

            if ($runMigration) {
                // Table doesn't exist or needs seed refresh, read database.sql
                $sqlPath = __DIR__ . '/../database.sql';
                if (file_exists($sqlPath)) {
                    $sqlContent = file_get_contents($sqlPath);
                    // Split queries by semicolon to execute them robustly one-by-one
                    $queries = explode(';', $sqlContent);
                    foreach ($queries as $q) {
                        $trimmedQuery = trim($q);
                        if (!empty($trimmedQuery)) {
                            $this->conn->exec($trimmedQuery);
                        }
                    }
                }
            }
        } catch (PDOException $exception) {
            die("Database Connection Error: " . $exception->getMessage() . ". Silakan pastikan MySQL server di Laragon / XAMPP sudah menyala.");
        }
        return $this->conn;
    }
}
