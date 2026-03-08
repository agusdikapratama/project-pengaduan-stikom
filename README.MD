Sistem Pengaduan Kritik & Saran Anonim (ITB STIKOM)

Sistem ini adalah aplikasi web fullstack yang dirancang untuk memungkinkan mahasiswa menyampaikan aspirasi, kritik, dan saran kepada pihak kampus secara Anonim. Program ini dibangun menggunakan PHP dengan paradigma Pemrograman Berorientasi Objek (OOP) dan database MySQL.

// Fitur Utama

// Mahasiswa (Tanpa Login)

Kirim Pengaduan: Form input pengaduan yang mudah digunakan dan responsif.

Pilih Kategori: Dropdown kategori pengaduan yang dinamis dari database (Fasilitas, Akademik, dll).

Upload Bukti: Fitur opsional untuk melampirkan foto bukti pengaduan.

Anonimitas: Sistem tidak merekam identitas pengguna (IP/User Agent) demi menjaga privasi pelapor.

// Administrator (Login Required)

Login Admin: Autentikasi aman untuk mengakses data internal kampus.

Dashboard Modern: Tampilan manajemen pengaduan yang rapi dengan indikator status berwarna.

Update Status: Kemampuan untuk memperbarui progres penanganan (Baru, Diproses, Selesai).

Delete Data: Menghapus data pengaduan yang sudah tidak relevan atau bersifat spam.

// Teknologi yang Digunakan

Bahasa: PHP 8.x (Menerapkan Standard OOP)

Database: MySQL (MariaDB)

UI Framework: Bootstrap 5 (Responsive Layout)

Icons: FontAwesome 6 (Visual Identifiers)

Fonts: Google Fonts (Poppins)

Library: PDO (PHP Data Objects) untuk keamanan dari SQL Injection.

//Struktur Folder Proyek

pengaduan-stikom/
├── config/
│   └── Database.php      # Kelas koneksi database (PDO)
├── models/
│   └── Models.php        # Logika bisnis (Interface, Parent Class, Inheritance)
├── public/
│   └── uploads/          # Direktori penyimpanan file bukti (image)
├── database.sql          # Skrip SQL untuk struktur tabel dan data awal
└── index.php             # Main router dan antarmuka pengguna


//Cara Instalasi (XAMPP)

Ekstrak/Salin Folder: Letakkan folder proyek di dalam direktori C:\xampp\htdocs\.

Persiapan Database:

Jalankan Apache dan MySQL melalui XAMPP Control Panel.

Buka browser dan akses http://localhost/phpmyadmin/.

Buat database baru dengan nama db_pengaduan_kampus.

Gunakan fitur Import untuk mengunggah file database.sql.

Jalankan Program:

Akses http://localhost/pengaduan-stikom/ pada browser Anda.


// Akses Login Admin

Username: admin

Password: password (Sudah terenkripsi di database menggunakan password_hash)


//Konsep OOP yang Diterapkan

Aplikasi ini memenuhi kriteria kompetensi pemrograman berorientasi objek:

Interface: CrudInterface sebagai kontrak standar operasi data.

Inheritance: class Admin extends User untuk pewarisan sifat.

Polymorphism: Overriding method getInfo() untuk spesialisasi informasi user.

Encapsulation: Penggunaan modifier private, protected, dan public.

Namespace: Organisasi kode ke dalam App\Config dan App\Models.

© 2026 ITB STIKOM - Sistem Pengaduan Anonim
