# Panduan Admin Panel - Upload Gambar

## Fitur Upload Gambar

Admin panel sekarang mendukung upload gambar untuk:
- **Portfolio**: Gambar project/portfolio
- **Blog**: Featured image untuk artikel
- **Service**: Gambar layanan/service

## Cara Menggunakan

### 1. Portfolio
- Login ke admin panel
- Navigasi ke menu **Portfolio**
- Klik **Tambah Portfolio** atau edit portfolio yang sudah ada
- Upload gambar di field **Gambar Portfolio**
- Format yang didukung: JPG, PNG, GIF (maksimal 2MB)

### 2. Blog
- Navigasi ke menu **Blog**
- Klik **Tambah Blog** atau edit blog yang sudah ada
- Upload gambar di field **Gambar Featured**
- Format yang didukung: JPG, PNG, GIF (maksimal 2MB)

### 3. Service
- Navigasi ke menu **Services**
- Klik **Tambah Service** atau edit service yang sudah ada
- Upload gambar di field **Gambar Service**
- Anda juga bisa menambahkan **Icon** (Font Awesome) dan **Harga**
- Format yang didukung: JPG, PNG, GIF (maksimal 2MB)

## Struktur Database

### Tabel Portfolios
- `title`: Judul portfolio
- `description`: Deskripsi
- `image`: Path gambar
- `category`: Kategori
- `client`: Nama klien
- `year`: Tahun project
- `technologies`: Teknologi yang digunakan
- `link`: Link project

### Tabel Blogs
- `title`: Judul blog
- `slug`: URL slug (auto-generated)
- `excerpt`: Ringkasan
- `content`: Konten lengkap
- `featured_image`: Path gambar featured
- `category`: Kategori
- `author`: Penulis
- `author_bio`: Bio penulis
- `published_at`: Tanggal publish
- `read_time`: Estimasi waktu baca
- `tags`: Tags

### Tabel Services
- `title`: Nama service
- `slug`: URL slug (auto-generated)
- `description`: Deskripsi
- `icon`: Icon Font Awesome
- `image`: Path gambar
- `price`: Harga (opsional)
- `features`: Fitur-fitur
- `order`: Urutan tampilan
- `is_active`: Status aktif

## Lokasi Penyimpanan Gambar

Gambar disimpan di:
- Portfolio: `storage/app/public/portfolios/`
- Blog: `storage/app/public/blogs/`
- Service: `storage/app/public/services/`

Gambar dapat diakses publik melalui: `public/storage/`

## Catatan Penting

1. Pastikan symbolic link sudah dibuat dengan perintah:
   ```
   php artisan storage:link
   ```

2. Ketika mengedit data, Anda bisa:
   - Membiarkan field gambar kosong untuk mempertahankan gambar yang ada
   - Upload gambar baru untuk mengganti gambar lama (gambar lama akan otomatis dihapus)

3. Ketika menghapus data, gambar terkait akan otomatis dihapus dari storage

## Troubleshooting

Jika gambar tidak muncul:
1. Pastikan `php artisan storage:link` sudah dijalankan
2. Cek permission folder `storage/` dan `public/storage/`
3. Pastikan file gambar ada di `storage/app/public/[portfolios|blogs|services]/`
