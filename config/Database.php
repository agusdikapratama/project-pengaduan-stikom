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
     * Mendapatkan koneksi database dan mengatur timezone session
     * @return \PDO Objek koneksi database
     */
    public function getConnection() {
        $this->conn = null;
        try {
            $this->conn = new \PDO("mysql:host=" . $this->host . ";dbname=" . $this->db_name, $this->username, $this->password);
            $this->conn->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_EXCEPTION);
            
            // MEMPERBAIKI WAKTU DATABASE: Mengeset timezone MySQL ke WITA (Bali)
            // +08:00 adalah offset untuk WITA
            $this->conn->exec("SET time_zone = '+08:00'");
            
        } catch(\PDOException $exception) {
            echo "Connection error: " . $exception->getMessage();
        }
        return $this->conn;
    }
}
