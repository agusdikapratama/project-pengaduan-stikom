Sistem Pengaduan Kritik & Saran Anonim (ITB STIKOM)

Dokumentasi ini menjelaskan mengenai aplikasi web sistem pengaduan yang dirancang untuk memfasilitasi mahasiswa ITB STIKOM dalam menyampaikan aspirasi secara anonim. Program ini dibangun menggunakan bahasa pemrograman PHP dengan arsitektur Pemrograman Berorientasi Objek (OOP) dan penyimpanan data MySQL.

Fitur Utama

Antarmuka Mahasiswa (Tanpa Login)

Kirim Pengaduan: Formulir input pengaduan yang responsif untuk berbagai perangkat.

Pilih Kategori: Menu dropdown kategori yang bersifat dinamis, diambil langsung dari database (Fasilitas, Akademik, dll).

Upload Bukti: Fitur opsional untuk melampirkan berkas gambar sebagai pendukung laporan.

Anonimitas: Sistem dikembangkan tanpa merekam data identitas personal (seperti IP Address atau User Agent) guna menjaga privasi pelapor.

Panel Administrator (Autentikasi)

Login Admin: Sistem login dengan autentikasi aman untuk membatasi akses ke data internal.

Dashboard Manajemen: Tampilan daftar pengaduan yang terorganisir dengan indikator status berbasis warna.

Update Status: Fitur untuk memperbarui progres penanganan pengaduan (Status: Baru, Diproses, Selesai).

Hapus Data: Otoritas admin untuk menghapus pengaduan yang tidak relevan atau bersifat spam.

Teknologi yang Digunakan

Bahasa Pemrograman: PHP 8.x (Standard OOP)

Basis Data: MySQL / MariaDB

UI Framework: Bootstrap 5 (Responsive Layout)

Ikonografi: FontAwesome 6

Tipografi: Google Fonts (Poppins)

Koneksi Database: PDO (PHP Data Objects) untuk perlindungan dari SQL Injection.

Struktur Folder Proyek

pengaduan-stikom/
├── config/
│   └── Database.php      # Konfigurasi koneksi database menggunakan PDO
├── models/
│   └── Models.php        # Implementasi Logika Bisnis (Interface, Class, Inheritance)
├── public/
│   └── uploads/          # Direktori penyimpanan file bukti pengaduan
├── database.sql          # Struktur tabel dan data awal database
└── index.php             # Router utama dan antarmuka pengguna (View)


Panduan Instalasi (XAMPP)

Salin Direktori: Pindahkan folder proyek ke dalam direktori C:\xampp\htdocs\.

Konfigurasi Database:

Jalankan modul Apache dan MySQL pada XAMPP Control Panel.

Akses http://localhost/phpmyadmin/ melalui browser.

Buat database baru dengan nama db_pengaduan_kampus.

Lakukan Import file database.sql ke dalam database tersebut.

Eksekusi Program:

Buka browser dan akses URL: http://localhost/pengaduan-stikom/.

Akses Login Admin

Username: admin

Password: password (Tersimpan dengan enkripsi password_hash pada database)

Konsep OOP yang Diterapkan

Proyek ini telah menerapkan prinsip-prinsip pemrograman berorientasi objek sebagai berikut:

Interface: Penggunaan CrudInterface sebagai kontrak standar untuk operasi pengolahan data.

Inheritance: Implementasi class Admin extends User untuk pewarisan properti dan metode.

Polymorphism: Overriding metode getInfo() untuk menyesuaikan informasi berdasarkan peran user.

Encapsulation: Penerapan modifier akses private, protected, dan public untuk keamanan data dalam class.

Namespace: Pengorganisasian class ke dalam App\Config dan App\Models guna menghindari konflik penamaan.

© 2026 ITB STIKOM - Sistem Pengaduan Anonim
