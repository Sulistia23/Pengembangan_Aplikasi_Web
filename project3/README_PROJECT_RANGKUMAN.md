# Ringkasan README (yang sudah diperbaiki & dimodifikasi)

Repository ini adalah website **Rumah Adat Indonesia** berbasis **CodeIgniter 4**. Fokus perubahan yang sudah dilakukan adalah memperbaiki tampilan halaman **About, Blog, Contact, dan FAQ**, menambahkan gaya UI yang lebih rapi, serta menyiapkan database untuk fitur posting.

---

## 1) Struktur halaman yang dibuat/ditingkatkan

### A. Halaman Home / Blog
- Halaman utama dibuat lebih menarik dengan section pengantar dan kartu-kartu edukasi.
- Halaman **Blog** menampilkan daftar artikel dalam bentuk:
  - badge jumlah artikel
  - kartu per artikel (judul, kutipan singkat, metadata sederhana)
  - tombol “Baca”
  - tombol “Koreksi / Tanya” untuk mengarahkan user ke halaman Contact.

File terkait:
- `app/Views/home.php`
- `app/Views/post.php`

### B. Halaman About
- Halaman **About** sekarang lebih edukatif dengan beberapa section seperti:
  - penjelasan portal
  - “siapa kami”
  - poin nilai yang dipelajari
  - quick map / peta konsep
  - sudut budaya (simbol, material, tata ruang)
  - CTA ke halaman blog & contact

File terkait:
- `app/Views/about.php`

### C. Halaman Contact
- Halaman **Contact** dibuat lebih interaktif (UI lebih lengkap) dengan:
  - “Tiga Jalur Penghubung” (Kolaborasi, Pengajuan Materi, Pertanyaan Umum)
  - bagian alamat, email, dan nomor HP
  - form UI “placeholder” (kalau backend belum tersambung, tampilannya tetap bisa dipakai)
  - daftar etika mengirim pesan

File terkait:
- `app/Views/contact.php`

Catatan:
- Ada versi lain `app/Views/contact2.php` yang lebih sederhana (tampilan card alamat/email/HP). Halaman yang lebih lengkap adalah `contact.php`.

### D. Halaman FAQ
- Halaman **FAQ** menggunakan **Bootstrap Accordion** sehingga pertanyaan lebih rapi dan bisa dibuka/tutup.
- Ditambahkan beberapa pertanyaan utama seputar:
  - definisi rumah adat
  - kenapa rumah adat bisa berbeda-beda
  - apakah masih dihuni
  - cara menjelajah blog
  - sumber informasi dan cara koreksi
- Ada CTA menuju halaman Blog dan Contact.

File terkait:
- `app/Views/faqs.php`

---

## 2) Komponen navigasi & gaya tampilan

### Navbar
- Semua halaman utama menggunakan layout navbar dari:
  - `app/Views/layouts/navbar.php`

Navbar berisi link:
- Home
- About
- Blog
- Contact
- FAQ

### CSS (style UI)
- CSS difokuskan supaya tampilan lebih “brand” dan nyaman dibaca, termasuk:
  - warna utama hijau (brand)
  - gaya tombol `adat-btn`
  - desain card `adat-card`
  - tampilan hero
  - helper layout agar tidak bentrok dengan Bootstrap

File terkait:
- `public/css/style.css`

---

## 3) Database: tabel posts untuk konten blog

Aplikasi menyiapkan struktur database melalui **migration**:

### A. Create table `posts`
- Kolom utama:
  - `id`
  - `title`
  - `author`
  - `content`
  - `status` (enum: `published` / `draft`)
  - `created_at` (default timestamp)

File terkait:
- `app/Database/Migrations/2026-04-14-064050_CreatePostsTable.php`

### B. Tambahan kolom `slug`
- Ditambahkan kolom `slug` yang bersifat unik untuk URL artikel.

File terkait:
- `app/Database/Migrations/2026-04-14-065402_AlterPostsTable.php`

---

## 4) Controller halaman (routing tampilan)

Controller `Page` dipakai untuk menampilkan view halaman statis:
- `about`
- `contact`
- `faqs`

File terkait:
- `app/Controllers/Page.php`

---

## 5) Cara mencoba cepat (endpoint yang umum)

Buka browser dan coba:
- `/about`
- `/post` (halaman daftar artikel/blog)
- `/contact`
- `/faqs`

---

## 6) Catatan penting

- Tampilan sudah dibuat lebih mudah dipahami dan lebih menarik menggunakan Bootstrap + style khusus.
- Form contact di halaman `contact.php` berperan sebagai **UI placeholder** bila backend belum terhubung.
- Fitur artikel bergantung pada data yang dimasukkan ke tabel `posts` (status `published` akan lebih sering tampil).

---

### Ringkasnya:
Website sekarang punya tampilan halaman edukatif yang lebih lengkap:
**Home/Blog → About → Contact → FAQ**, dengan gaya UI yang konsisten dan database `posts` untuk konten artikel.
