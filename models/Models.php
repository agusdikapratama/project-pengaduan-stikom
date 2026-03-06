<?php
namespace App\Models;

/**
 * Interface untuk standarisasi CRUD
 */
interface CrudInterface {
    public function create($data);
    public function read($id = null);
    public function update($id, $data);
    public function delete($id);
}

/**
 * Class User (Parent Class)
 */
class User {
    protected $db;
    public $role = "Guest";

    public function __construct($db) {
        $this->db = $db;
    }

    /**
     * Contoh Polymorphism: Method yang akan di-override
     */
    public function getInfo() {
        return "Akses sistem sebagai Anonim.";
    }
}

/**
 * Class Admin (Inheritance dari User)
 */
class Admin extends User {
    public $role = "Administrator";

    public function __construct($db) {
        parent::__construct($db);
    }

    /**
     * Override Method (Polymorphism)
     */
    public function getInfo() {
        return "Akses sistem sebagai Administrator Kampus.";
    }

    /**
     * Login logic
     */
    public function login($username, $password) {
        $query = "SELECT * FROM admin WHERE username = :username";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':username', $username);
        $stmt->execute();
        $user = $stmt->fetch(\PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
            return $user;
        }
        return false;
    }
}

/**
 * Class Pengaduan (Implements CrudInterface)
 */
class Pengaduan implements CrudInterface {
    private $db;
    private $table = "pengaduan";

    public function __construct($db) {
        $this->db = $db;
    }

    /**
     * Method Overloading (Simulasi di PHP menggunakan default parameter)
     * Digunakan untuk create data dengan atau tanpa file bukti
     */
    public function create($data, $file = null) {
        $query = "INSERT INTO " . $this->table . " (id_kategori, isi_pengaduan, bukti) VALUES (:id_kategori, :isi, :bukti)";
        $stmt = $this->db->prepare($query);
        
        $bukti = ($file !== null) ? $file : 'default.png';
        
        $stmt->bindParam(':id_kategori', $data['id_kategori']);
        $stmt->bindParam(':isi', $data['isi_pengaduan']);
        $stmt->bindParam(':bukti', $bukti);
        
        return $stmt->execute();
    }

    public function read($id = null) {
        if ($id) {
            $query = "SELECT p.*, k.nama_kategori FROM " . $this->table . " p 
                      LEFT JOIN kategori k ON p.id_kategori = k.id_kategori 
                      WHERE p.id_pengaduan = :id";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':id', $id);
            $stmt->execute();
            return $stmt->fetch(\PDO::FETCH_ASSOC);
        } else {
            $query = "SELECT p.*, k.nama_kategori FROM " . $this->table . " p 
                      LEFT JOIN kategori k ON p.id_kategori = k.id_kategori 
                      ORDER BY p.tanggal DESC";
            $stmt = $this->db->prepare($query);
            $stmt->execute();
            return $stmt->fetchAll(\PDO::FETCH_ASSOC);
        }
    }

    public function update($id, $status) {
        $query = "UPDATE " . $this->table . " SET status = :status WHERE id_pengaduan = :id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':status', $status);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }

    public function delete($id) {
        $query = "DELETE FROM " . $this->table . " WHERE id_pengaduan = :id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }
    
    public function getKategori() {
        $query = "SELECT * FROM kategori";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
}