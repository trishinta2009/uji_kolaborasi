# 🚌 Sistem Manajemen Siswa RPL

Aplikasi web PHP untuk mengelola data siswa jurusan RPL (Rekayasa Perangkat Lunak) dengan fitur lengkap CRUD.

## 📋 Fitur

- ✅ **Dashboard** - Overview statistik siswa
- ✅ **Filter Kelas** - X RPL, XI RPL, XII RPL
- ✅ **Pencarian** - Cari berdasarkan nama atau NIS
- ✅ **CRUD Lengkap** - Create, Read, Update, Delete
- ✅ **Responsive Design** - Tampil optimal di semua device
- ✅ **Modern UI** - Interface yang menarik dan user-friendly

## 🚀 Instalasi & Setup

### 1. Persyaratan Sistem
- PHP 7.4+
- MySQL 5.7+
- Web Server (Apache/Nginx)
- XAMPP/WAMP (untuk development)

### 2. Setup Database
```bash
# Import database
mysql -u root < database.sql
```

### 3. Konfigurasi
- Pastikan file `config.php` mengarah ke database yang benar
- Default: localhost, database `siswaku`, user `root`, password kosong

### 4. Jalankan Aplikasi
```
http://localhost/uji_kolaborasi/dashboard.php
```

## 📁 Struktur File

```
uji_kolaborasi/
├── dashboard.php      # Halaman dashboard utama
├── index.php          # Data siswa dengan filter
├── add.php            # Tambah siswa baru
├── edit.php           # Edit data siswa
├── delete.php         # Hapus siswa
├── logout.php         # Logout (redirect ke dashboard)
├── config.php         # Konfigurasi database
├── database.sql       # Schema & data awal
├── style.css          # Styling CSS
└── README.md          # Dokumentasi ini
```

## 🎯 Cara Penggunaan

### Dashboard
- **Menu Navigasi**: X RPL, XI RPL, XII RPL, Tambah, Logout
- **Statistik**: Total siswa dan breakdown per kelas
- **Class Cards**: Klik untuk melihat siswa per kelas

### Data Siswa
- **Filter**: Klik menu kelas di dashboard
- **Pencarian**: Cari berdasarkan nama atau NIS
- **CRUD**: Tambah, edit, hapus siswa

### Tambah Siswa
- Form input: NIS, Nama, Kelas, No. HP
- Validasi: Semua field wajib diisi
- NIS harus unik

## 🗄️ Struktur Database

### Tabel `siswa`
```sql
CREATE TABLE siswa (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nis VARCHAR(20) NOT NULL UNIQUE,
    nama VARCHAR(100) NOT NULL,
    kelas VARCHAR(20) NOT NULL,
    no_hp VARCHAR(15) NOT NULL
);
```

### Data Sample
- Ahmad Rahman - X RPL
- Siti Nurhaliza - X RPL
- Budi Santoso - XI RPL

## 🔒 Keamanan

- **Prepared Statements** - Mencegah SQL Injection
- **Input Validation** - Validasi dan sanitasi input
- **XSS Protection** - htmlspecialchars() untuk output
- **CSRF Protection** - POST method untuk form

## 📱 Responsive Design

- **Desktop**: Layout penuh dengan sidebar
- **Tablet**: Grid 2 kolom
- **Mobile**: Single column, touch-friendly

## 🎨 Tema & Styling

- **Framework**: Pure CSS (tidak menggunakan Bootstrap)
- **Color Scheme**: Blue gradient (#3498db, #1abc9c)
- **Typography**: Poppins font family
- **Animations**: Smooth transitions dan hover effects

## 🐛 Troubleshooting

### Error: "Connection failed"
- Cek XAMPP Apache & MySQL running
- Verifikasi kredensial database di `config.php`

### Error: "Table doesn't exist"
- Import ulang `database.sql`
- Pastikan database `siswaku` sudah dibuat

### Tidak bisa login (jika ada fitur login)
- Cek hash password di database
- Pastikan MD5 hash benar

## 📞 Support

Untuk pertanyaan atau masalah, silakan cek:
1. File `config.php` untuk konfigurasi database
2. XAMPP Control Panel untuk status server
3. phpMyAdmin untuk cek database

## 📝 Lisensi

Proyek ini dibuat untuk keperluan edukasi dan demonstrasi.
