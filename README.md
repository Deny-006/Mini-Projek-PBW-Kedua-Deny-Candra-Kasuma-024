# 🎨 Website Portofolio

Project ini merupakan pengembangan dari Mini Project 1 yang sebelumnya bersifat statis, kini menjadi **website portfolio dinamis** menggunakan **PHP dan MySQL**.

Seluruh data seperti profile, skills, dan projects tidak lagi ditulis langsung di kode, tetapi diambil dari **database**.

# 🎯 Tujuan

Tujuan dari project ini adalah:
- Mengimplementasikan **database ke dalam website**
- Mengubah website statis menjadi **dinamis**
- Menggunakan **PHP sebagai penghubung antara frontend dan database**

# 📂 Struktur Repository

<img width="266" height="175" alt="image" src="https://github.com/user-attachments/assets/a7e41f27-8b85-4146-92af-f3a6b3442c87" />

Penjelasan:
- `images/` → folder gambar
- `index.php` → file utama website (menampilkan data dari database)
- `koneksi.php` → koneksi ke database MySQL
- `style.css` → styling tampilan

# 🗄️ Struktur Database

Database: `portofolio_deny`

### 1. Tabel Profile
| id | name | role | about |
|----|------|------|-------|

### 2. Tabel Skills
| id | name | level |
|----|------|-------|

### 3. Tabel Works
| id | title | category |
|----|-------|----------|

# 📸 Dokumentasi Tampilan Website
- Tampilan Home (Hero Section)

<img width="1919" height="972" alt="image" src="https://github.com/user-attachments/assets/79d393d8-95b6-4c65-b11f-06d045f3e806" />

- Tampilan About Me (Professional Skills)

<img width="1915" height="731" alt="image" src="https://github.com/user-attachments/assets/8d378ef5-e84a-4c51-8431-5b9409765557" />

- Tampilan Certificates (Selected Projects)

<img width="1919" height="971" alt="image" src="https://github.com/user-attachments/assets/7025f8f4-6ef2-4153-b49a-b1f94e8db778" />

# 🖥️ Penjelasan Setiap Section / Fitur

### 1. Navbar

Navbar dibuat menggunakan Bootstrap 5 dengan posisi fixed-top.
Potongan kode:
```php
<a class="navbar-brand logo-text" href="#home">
  <?= $p['name']; ?>
</a>
```
📌 Penjelasan:
- Data nama diambil dari database
- Menggunakan PHP <?= ?> untuk menampilkan data

### 2. Home (Hero Section)
Menampilkan nama, role, dan deskripsi dari database.
```php
<h1><?= $p['name']; ?></h1>
<h4><?= $p['role']; ?></h4>
<p><?= $p['about']; ?></p>
```
📌 Penjelasan:
- Data berasal dari tabel profile
- Tidak lagi hardcode seperti Mini Project 1

### 3. Professional Skills
Menampilkan skill secara dinamis menggunakan perulangan PHP.
```php
<?php while($s = mysqli_fetch_assoc($skills)) : ?>
  <span><?= $s['name']; ?></span>
  <span><?= $s['level']; ?>%</span>
<?php endwhile; ?>
```
📌 Penjelasan:
- Data diambil dari tabel skills
- Ditampilkan menggunakan loop PHP

### 4. Selected Projects
Menampilkan daftar project dari database.
```php
<?php while($w = mysqli_fetch_assoc($works)) : ?>
  <h5><?= $w['title']; ?></h5>
  <small><?= $w['category']; ?></small>
<?php endwhile; ?>
```
📌 Penjelasan:
- Data berasal dari tabel works
- Ditampilkan secara dinamis

# 🔌 Koneksi Database
File koneksi.php digunakan untuk menghubungkan ke database.
```php
<?php
$conn = mysqli_connect("localhost", "root", "", "portfolio_deny");
?>
```

# 🎨 Styling (CSS)
Styling tetap menggunakan style.css dengan peningkatan:
- Dark theme modern
- Gradient color
- Navbar lebih clean & slim
- Animasi hover dan scroll
- Typography lebih rapi dan profesional

# 🛠️ Teknologi yang Digunakan
- `PHP` → Backend (mengambil data dari database)
- `MySQL` → Database
- `HTML5` → Struktur website
- `CSS3` → Styling tampilan
- `Bootstrap` 5 → Layout & responsive design

# 🔄 Perbedaan Mini Project 1 & 2
| Aspek | Mini Project 1 | Mini Project 2 |
|------|---------------|---------------|
| Jenis Website | Statis (hardcode) | Dinamis (database) |
| Teknologi | HTML, CSS, Bootstrap, Vue JS | PHP, MySQL, Bootstrap |
| Pengambilan Data | Ditulis langsung di kode | Diambil dari database |
| Interaksi Data | Tidak ada | Terhubung ke database |
| Kemudahan Update | Harus edit kode | Cukup ubah di database |
| Struktur File | index.html | index.php + koneksi.php |
| Backend | Tidak ada | Menggunakan PHP |
| Fleksibilitas | Terbatas | Lebih fleksibel & scalable |

# 👤 Dibuat Oleh
Nama: Deny Candra Kasuma
Mata Kuliah: Pemrograman Berbasis Web  
Sistem Informasi A
