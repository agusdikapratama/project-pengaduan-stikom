<?php
/**
 * BUKTI POIN I: Penggunaan Namespace untuk mengorganisir class
 */
namespace App\Models;

/**
 * BUKTI POIN H: Interface - Menentukan standar metode (kontrak) 
 * yang wajib diimplementasikan oleh class lain.
 */
interface CrudInterface {
    public function create($data);
    public function read($id = null);
    public function update($id, $data);
    public function delete($id);
}

/**
 * BUKTI POIN H: Class User (Parent Class)
 * Berfungsi sebagai dasar untuk pewarisan (Inheritance).
 */
class User {
    /**
     * BUKTI POIN H: Properti dengan Hak Akses 'protected' (Encapsulation)
     * Properti ini hanya bisa diakses oleh class ini dan class turunannya.
     */
    protected $db;
    public $role = "Guest";

    public function __construct($db) {
        $this->db = $db;
    }

    /**
     * BUKTI POIN H: Contoh Polymorphism (Method Overriding)
     * Method ini akan diubah isinya di dalam child class (Admin).
     */
    public function getInfo() {
        return "Akses sistem sebagai Anonim.";
    }
}

/**
 * BUKTI POIN H: Class Admin (Inheritance / Pewarisan)
 * Menggunakan keyword 'extends' untuk mengambil sifat dari parent class (User).
 */
class Admin extends User {
    public $role = "Administrator";

    public function __construct($db) {
        // Memanggil konstruktor milik parent class
        parent::__construct($db);
    }

    /**
     * BUKTI POIN H: Penerapan Polymorphism (Overriding)
     * Mengubah isi method getInfo() agar sesuai dengan konteks Admin.
     */
    public function getInfo() {
        return "Akses sistem sebagai Administrator Kampus.";
    }

    /**
     * Logika autentikasi Admin
     */
    public function login($username, $password) {
        $query = "SELECT * FROM admin WHERE username = :username";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':username', $username);
        $stmt->execute();
        $user = $stmt->fetch(\PDO::FETCH_ASSOC);

        // Verifikasi password yang sudah di-hash
        if ($user && password_verify($password, $user['password'])) {
            return $user;
        }
        return false;
    }
}

/**
 * BUKTI POIN H: Class Pengaduan (Implements Interface)
 * Mengimplementasikan CrudInterface untuk menjamin adanya fungsi CRUD.
 */
class Pengaduan implements CrudInterface {
    /**
     * BUKTI POIN H: Hak Akses 'private' (Encapsulation)
     * Data internal class yang tidak bisa diakses langsung dari luar.
     */
    private $db;
    private $table = "pengaduan";

    public function __construct($db) {
        $this->db = $db;
    }

    /**
     * BUKTI POIN H: Method Overloading (Simulasi PHP via Default Parameter)
     * Parameter $file bersifat opsional (default null).
     * Memungkinkan method dipanggil dengan create($data) atau create($data, $file).
     */
    public function create($data, $file = null) {
        $query = "INSERT INTO " . $this->table . " (id_kategori, isi_pengaduan, bukti) VALUES (:id_kategori, :isi, :bukti)";
        $stmt = $this->db->prepare($query);
        
        // Logika pengisian nilai default jika file tidak diunggah
        $bukti = ($file !== null) ? $file : 'default.png';
        
        $stmt->bindParam(':id_kategori', $data['id_kategori']);
        $stmt->bindParam(':isi', $data['isi_pengaduan']);
        $stmt->bindParam(':bukti', $bukti);
        
        return $stmt->execute();
    }

    /**
     * BUKTI POIN K: Membaca data menggunakan SELECT dengan Join Table
     */
    public function read($id = null) {
        if ($id) {
            // Membaca satu data pengaduan spesifik
            $query = "SELECT p.*, k.nama_kategori FROM " . $this->table . " p 
                      LEFT JOIN kategori k ON p.id_kategori = k.id_kategori 
                      WHERE p.id_pengaduan = :id";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':id', $id);
            $stmt->execute();
            return $stmt->fetch(\PDO::FETCH_ASSOC);
        } else {
            // Membaca seluruh data pengaduan dengan pengurutan terbaru
            $query = "SELECT p.*, k.nama_kategori FROM " . $this->table . " p 
                      LEFT JOIN kategori k ON p.id_kategori = k.id_kategori 
                      ORDER BY p.tanggal DESC";
            $stmt = $this->db->prepare($query);
            $stmt->execute();
            return $stmt->fetchAll(\PDO::FETCH_ASSOC);
        }
    }

    /**
     * Memperbarui status pengaduan
     */
    public function update($id, $status) {
        $query = "UPDATE " . $this->table . " SET status = :status WHERE id_pengaduan = :id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':status', $status);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }

    /**
     * Menghapus data pengaduan
     */
    public function delete($id) {
        $query = "DELETE FROM " . $this->table . " WHERE id_pengaduan = :id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }
    
    /**
     * Mengambil daftar kategori untuk menu dropdown
     */
    public function getKategori() {
        $query = "SELECT * FROM kategori";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
}
