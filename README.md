# T4-week10 - Aplikasi CRUD PHP & MySQL

## Identitas

Nama : Muhammad Akbar  
NIM : F1D02410075 (Ganjil)  
Kelas : Pemrograman Web

---

## Deskripsi

Aplikasi ini merupakan implementasi CRUD (Create, Read, Update, Delete) menggunakan PHP dan MySQL.  
Aplikasi digunakan untuk mengelola data buku dalam sistem perpustakaan digital sederhana.

---

## Database

Nama Database : `perpustakaan_db`  
Nama Tabel : `buku`

Struktur tabel meliputi:

- id (Primary Key)
- judul
- pengarang
- penerbit
- tahun_terbit
- stok
- created_at

---

## Cara Menjalankan

1. Aktifkan **Apache** dan **MySQL** di Laragon / XAMPP
2. Import file database:
   - Buka phpMyAdmin
   - Pilih menu Import
   - Upload file `perpustakaan_db.sql`
3. Letakkan folder project di:
   C:\laragon\www\
4. Jalankan di browser:
   http://localhost/T4-week10/

---

## Screenshot

### Halaman Daftar Data

![Daftar Data](screenshot/daftar_data.png)

### Halaman Tambah Data

![Tambah Data](screenshot/create.png)

### ✏️ Halaman Edit Data

![Edit Data](screenshot/edit.png)

### Struktur Database (phpMyAdmin)

![Database](screenshot/database.png)

---

## Fitur Utama

- Menampilkan data buku (READ)
- Menambahkan data buku (CREATE)
- Mengedit data buku (UPDATE)
- Menghapus data buku (DELETE)
- Validasi input
- Keamanan menggunakan prepared statement
- Output aman dengan htmlspecialchars
- Tampilan menggunakan Bootstrap

---

## 📁 Struktur Folder

T4-week10/
├── config/
│ └── database.php
├── screenshot/
│ ├── create.png
| ├── daftar_data.png
│ └── database.png
│ ├── edit.png
│ ├── index.png
├── create.php
├── delete.php
├── edit.php
├── index.php
├── perpustakaan_db.sql
└── README.md

---

## 📝 Catatan

Project ini dibuat untuk memenuhi Tugas 4 Pemrograman Web.  
Fokus utama pada implementasi CRUD, koneksi database, serta keamanan dasar dalam pengolahan data.
