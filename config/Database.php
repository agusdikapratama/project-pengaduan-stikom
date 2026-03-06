<?php
namespace App\Config;

/**
 * Class Database
 * Menangani koneksi ke database menggunakan PDO
 */
class Database {
    private $host = "localhost";
    private $db_name = "db_pengaduan_kampus";
    private $username = "root";
    private $password = "";
    public $conn;

    /**
     * Mendapatkan koneksi database
     * @return \PDO
     */
    public function getConnection() {
        $this->conn = null;
        try {
            $this->conn = new \PDO("mysql:host=" . $this->host . ";dbname=" . $this->db_name, $this->username, $this->password);
            $this->conn->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_EXCEPTION);
        } catch(\PDOException $exception) {
            echo "Connection error: " . $exception->getMessage();
        }
        return $this->conn;
    }
}