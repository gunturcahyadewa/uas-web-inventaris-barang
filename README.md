<div align="center">

# 📦 Inventaris Barang

**Project UAS Pemrograman Web**

![PHP](https://img.shields.io/badge/PHP-8-777BB4?logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-Database-4479A1?logo=mysql&logoColor=white)
![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-Responsive-06B6D4?logo=tailwindcss&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-Fetch_API-F7DF1E?logo=javascript&logoColor=black)

| Nama | NIM | Kelas | Kampus |
|:---:|:---:|:---:|:---:|
| Guntur Cahyadewangga | 312510265 | I251C | Universitas Pelita Bangsa |

</div>

---

## 📑 Daftar Isi
- [Deskripsi](#-deskripsi)
- [Fitur](#-fitur)
- [Hak Akses](#-hak-akses)
- [Struktur Folder](#-struktur-folder)
- [Routing](#-routing)
- [Database](#-database)
- [Cara Kerja](#-cara-kerja)
- [Cara Menjalankan](#-cara-menjalankan)
- [Screenshot](#-screenshot)
- [Tautan](#-tautan)

## 📝 Deskripsi
Inventaris Barang adalah aplikasi web untuk mencatat dan mengelola data barang: nama, kategori, harga beli, harga jual, stok, dan gambar. Aplikasi ini dikembangkan dari project praktikum dengan konsep **OOP**, **modular**, dan **Routing App**.

## ✨ Fitur
| Fitur | Keterangan |
|---|---|
| Login dan Registrasi | Password disimpan dalam bentuk hash |
| Role | Admin dan user |
| CRUD | Tambah, lihat, ubah, dan hapus barang |
| Pencarian | Berdasarkan nama barang, tanpa memuat ulang halaman |
| Filter | Kategori Komputer, Elektronik, dan Hand Phone |
| Pagination | 10 data per halaman |
| Upload Gambar | JPG, PNG, GIF, atau WEBP, maksimal 2 MB |
| Responsive | Mobile first dengan Tailwind CSS |
| Keamanan | Prepared statement, token CSRF, dan output di-escape |

## 🔐 Hak Akses
| Aktivitas | Admin | User |
|---|:---:|:---:|
| Melihat dashboard dan data barang | ✅ | ✅ |
| Mencari dan memfilter barang | ✅ | ✅ |
| Menambah, mengubah, menghapus barang | ✅ | ❌ |

## 📂 Struktur Folder
```
Lab13Web/
├── api/            # data JSON (barang-list.php)
├── assets/js/      # pencarian dan pagination
├── class/          # Auth, Database, Form, Upload
├── gambar/         # hasil upload gambar
├── image/          # screenshot dokumentasi
├── module/
│   ├── admin/
│   ├── auth/       # login, register, logout
│   ├── barang/     # index, tambah, ubah, hapus
│   └── dashboard/
├── template/       # header, sidebar, footer
├── .htaccess       # aturan routing
├── config.php      # pengaturan database
├── database.sql    # struktur tabel
└── index.php       # front controller
```

## 🧭 Routing
Semua alamat diarahkan `.htaccess` ke `index.php`, lalu dicocokkan dengan daftar route.

| Route | Fungsi | Akses |
|---|---|---|
| `/auth/login` | Login | Umum |
| `/auth/register` | Registrasi | Umum |
| `/auth/logout` | Logout | Umum |
| `/dashboard/index` | Dashboard | Admin, User |
| `/barang/index` | Data barang | Admin, User |
| `/barang/tambah` | Tambah barang | Admin |
| `/barang/ubah` | Ubah barang | Admin |
| `/barang/hapus` | Hapus barang (POST) | Admin |

## 🗄 Database
Nama database: `latihan_oop`

| Tabel | Kolom |
|---|---|
| `users` | `id`, `nama`, `email`, `password_hash`, `role` |
| `data_barang` | `id_barang`, `kategori`, `nama`, `gambar`, `harga_beli`, `harga_jual`, `stok` |

## ⚙ Cara Kerja
1. Request masuk ke `index.php` lewat `.htaccess`.
2. Aplikasi memeriksa token CSRF untuk setiap form yang dikirim.
3. Halaman yang dilindungi memeriksa login dan role melalui class `Auth`.
4. Modul yang sesuai dimuat di antara header dan footer.
5. Class `Database` menjalankan query, dan class `Upload` menyimpan gambar.

## 🚀 Cara Menjalankan
1. Salin folder `Lab13Web` ke `htdocs`, lalu nyalakan Apache dan MySQL.
2. Import `database.sql` lewat phpMyAdmin dan sesuaikan `config.php`.
3. Buka `http://localhost/Lab13Web/`, lalu registrasi.
4. Jadikan akun admin:
```sql
UPDATE users SET role='admin' WHERE email='emailkamu@contoh.com';
```

## 📸 Screenshot

### 1. Login
Pengguna masuk dengan email dan password. Password diverifikasi dengan password_verify().

![Login](image/01-login.png)

### 2. Registrasi
Akun baru otomatis mendapat role user. Password disimpan dalam bentuk hash.

![Registrasi](image/02-registrasi.png)

### 3. Dashboard Admin
Menampilkan nama, email, dan role pengguna. Menu Tambah Barang tersedia untuk admin.

![Dashboard Admin](image/03-dashboard-admin.png)

### 4. Data Barang (Read)
Daftar barang beserta harga, stok, serta tombol Ubah dan Hapus untuk admin.

![Data Barang (Read)](image/04-data-barang.png)

### 5. Tambah Barang (Create)
Form berisi nama, kategori, harga, stok, dan gambar opsional dengan validasi di server.

![Tambah Barang (Create)](image/05-tambah-barang.png)

### 6. Tambah Berhasil dengan Gambar
Barang baru tersimpan beserta gambarnya dan muncul pesan berhasil.

![Tambah Berhasil dengan Gambar](image/16-tambah-berhasil.png)

### 7. Ubah Barang (Update)
Form terisi data lama dan dapat disimpan ulang.

![Ubah Barang (Update)](image/06-ubah-barang.png)

### 8. Konfirmasi Hapus (Delete)
Sebelum menghapus, aplikasi meminta konfirmasi.

![Konfirmasi Hapus (Delete)](image/07-konfirmasi-hapus.png)

### 9. Hapus Berhasil
Muncul pesan berhasil dan jumlah data berkurang.

![Hapus Berhasil](image/08-hapus-berhasil.png)

### 10. Pencarian
Data disaring berdasarkan nama barang tanpa memuat ulang halaman.

![Pencarian](image/09-pencarian.png)

### 11. Pagination Halaman 1
Setiap halaman memuat maksimal 10 data.

![Pagination Halaman 1](image/10-pagination-1.png)

### 12. Pagination Halaman 2
Tombol Sebelumnya dan Berikutnya digunakan untuk berpindah halaman.

![Pagination Halaman 2](image/11-pagination-2.png)

### 13. Filter Kategori
Daftar disaring berdasarkan kategori yang dipilih, contohnya Komputer.

![Filter Kategori](image/12-filter-kategori.png)

### 14. Dashboard User
Akun dengan role user tidak memiliki menu Tambah Barang.

![Dashboard User](image/13-dashboard-user.png)

### 15. Data Barang untuk User
User hanya dapat melihat data, tanpa tombol Tambah, Ubah, dan Hapus.

![Data Barang untuk User](image/14-data-barang-user.png)

### 16. Tampilan HP (Responsive)
Pada layar sempit menu berada di atas dan data tampil sebagai kartu.

![Tampilan HP (Responsive)](image/15-tampilan-hp.png)

## 🔗 Tautan
- **Video YouTube:** https://youtu.be/o4Z_9EQJ2Jo
- **Demo:** http://inventarisguntur.site.je
  - Admin: admin@demo.com / AdminDemo2026!
  - User: user@demo.com / UserDemo2026!
