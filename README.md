# SISTEM INFORMASI KONTAK TELEPON

---

## 🏫 Identitas Akademik

**Nama Kampus**   : UNIVERSITAS PELITA BANGSA 

**Program Studi** : TEKNIK INFORMATIKA 

**Mata Kuliah**   : REKAYASA PERANGAKAT LUNAK 

**Dosen Pengampu**: Karina Imelda, S. Kom., M.Kom  \

**Nama Mahasiswa**: Muhammad Aziz Tri Rmadhan 
 
**NIM**           : 312410380 

**Kelas**         : TI.24.A3  \

---

## 📌 Judul Proyek

**Sistem Informasi Manajemen Kontak Telepon Berbasis Web (PHP & MySQL)**

---

## 📝 Deskripsi Umum

Sistem Informasi Kontak Telepon merupakan aplikasi berbasis web yang digunakan untuk mengelola data kontak secara terstruktur. Sistem ini memungkinkan pengguna untuk menyimpan, menampilkan, serta mengelola informasi kontak utama beserta detail pendukung seperti **nomor telepon**, **alamat email**, dan **alamat tempat tinggal**.

Aplikasi dikembangkan menggunakan bahasa pemrograman **PHP** dengan database **MySQL**, serta menerapkan konsep **Master–Detail CRUD** untuk menjaga konsistensi dan integritas data.

---

## 🎯 Tujuan Pembuatan Sistem

* Menerapkan konsep CRUD (Create, Read, Update, Delete)
* Mengimplementasikan relasi database one-to-many
* Membuat aplikasi web dinamis berbasis PHP dan MySQL
* Melatih penerapan struktur folder yang rapi dan modular
* Menyediakan sistem manajemen kontak yang mudah digunakan

---

## 🧩 Fitur Utama Sistem

### 1️⃣ Manajemen Data Kontak (Master)

* Menambahkan data kontak
* Menampilkan daftar kontak
* Mengubah data kontak
* Menghapus data kontak

#### 📸 Data kontak

<img src="data kontak.png">

---

### 2️⃣ Manajemen Nomor Telepon (Detail)

* Menambahkan nomor telepon melalui **modal popup**
* Menampilkan lebih dari satu nomor per kontak
* Menghapus nomor telepon tertentu

#### 📸 Tambah data nomor telepon
<img src="data tambah_nomor.png">



---

### 3️⃣ Manajemen Email (Detail)

* Menambahkan alamat email per kontak
* Menampilkan daftar email
* Menghapus email tertentu

#### 📸 Tambah data email

<img src="tambah email.png">

---

### 4️⃣ Manajemen Alamat (Detail)

* Menambahkan alamat lengkap (alamat & kota)
* Menampilkan lebih dari satu alamat per kontak
* Menghapus alamat tertentu

#### 📸 Tambah data aalamat

<img src="tambah alamat.png">

---

## 🗂️ Struktur Folder Proyek

```
kontak_telepon/
│
├── assets/
│   ├── style.css
│   └── icon.css
│
├── config/
│   └── database.php
│
├── partials/
│   ├── head.php
│   └── navbar.php
│
├── index.php
├── tambah.php
├── edit.php
├── hapus.php
├── nomor.php
├── email.php
└── alamat.php
```

---

## 🗄️ Desain Database & Relasi (ERD)

### 📘 Tabel `kontak`

* id_kontak (Primary Key)
* nama
* tanggal_lahir

### 📘 Tabel `nomor_telepon`

* id_nomor (Primary Key)
* id_kontak (Foreign Key)
* nomor
* jenis

### 📘 Tabel `email`

* id_email (Primary Key)
* id_kontak (Foreign Key)
* email

### 📘 Tabel `alamat`

* id_alamat (Primary Key)
* id_kontak (Foreign Key)
* alamat
* kota

📌 Relasi: **One-to-Many**

* Satu kontak dapat memiliki banyak nomor telepon
* Satu kontak dapat memiliki banyak email
* Satu kontak dapat memiliki banyak alamat

---

## 🧠 Konsep Master–Detail CRUD

Sistem ini menerapkan konsep **Master–Detail CRUD**, di mana:

* Tabel **kontak** berfungsi sebagai data utama (master)
* Tabel **nomor_telepon**, **email**, dan **alamat** berfungsi sebagai data detail

Pengelolaan data detail dilakukan menggunakan **modal Bootstrap**, sehingga pengguna tidak perlu berpindah halaman saat melakukan operasi CRUD.

---

## ⚙️ Teknologi yang Digunakan

* PHP Native
* MySQL
* Bootstrap 5
* HTML & CSS
* Bootstrap Icons

---

