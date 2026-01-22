# Admin Panel Documentation - Inasoft.id

## Akses Admin Panel

### URL Login
```
http://localhost/inasoft-id/login
```

### Default Credentials
- **Username:** `admin`
- **Password:** `admin123`

---

## Fitur Admin Panel

### 1. Dashboard
- Statistik total Portfolio, Blog, dan Service
- Quick actions untuk navigasi cepat
- Link ke website utama

**Akses:** `http://localhost/inasoft-id/admin`

---

### 2. Portfolio Management

#### Halaman Daftar Portfolio
- **URL:** `http://localhost/inasoft-id/admin/portfolio`
- **Fitur:**
  - Melihat semua portfolio
  - Edit portfolio
  - Hapus portfolio
  - Tambah portfolio baru

#### Tambah Portfolio Baru
- **URL:** `http://localhost/inasoft-id/admin/portfolio/create`
- **Form Fields:**
  - Judul Portfolio
  - Kategori
  - Deskripsi Singkat
  - Deskripsi Lengkap
  - Klien
  - Tahun
  - Durasi Proyek
  - Ukuran Tim
  - Fitur Utama (pisahkan dengan koma)
  - Teknologi (pisahkan dengan koma)
  - Tantangan
  - Solusi
  - Hasil

#### Edit Portfolio
- **URL:** `http://localhost/inasoft-id/admin/portfolio/{id}/edit`
- Form yang sama dengan create

#### Hapus Portfolio
- Klik tombol "Hapus" di halaman daftar
- Akan diminta konfirmasi sebelum dihapus

---

### 3. Blog Management

#### Halaman Daftar Blog
- **URL:** `http://localhost/inasoft-id/admin/blog`
- **Fitur:**
  - Melihat semua blog posts
  - Edit blog
  - Hapus blog
  - Tambah blog baru

#### Tambah Blog Baru
- **URL:** `http://localhost/inasoft-id/admin/blog/create`
- **Form Fields:**
  - Judul Blog
  - Kategori
  - Ringkasan (Excerpt)
  - Konten Blog (mendukung HTML)
  - Penulis
  - Biodata Penulis
  - Tanggal Publikasi
  - Estimasi Waktu Baca
  - Tags (pisahkan dengan koma)

#### Edit Blog
- **URL:** `http://localhost/inasoft-id/admin/blog/{id}/edit`
- Form yang sama dengan create

#### Hapus Blog
- Klik tombol "Hapus" di halaman daftar
- Akan diminta konfirmasi sebelum dihapus

---

### 4. Service Management

#### Halaman Daftar Service
- **URL:** `http://localhost/inasoft-id/admin/service`
- **Fitur:**
  - Melihat semua services
  - Edit service
  - Hapus service
  - Tambah service baru

#### Tambah Service Baru
- **URL:** `http://localhost/inasoft-id/admin/service/create`
- **Form Fields:**
  - Judul Service
  - Deskripsi Service
  - Icon (Font Awesome class)

#### Icon Font Awesome
Gunakan format: `fas fa-[icon-name]`

Contoh:
- `fas fa-code` - Code icon
- `fas fa-mobile-alt` - Mobile icon
- `fas fa-palette` - Design icon
- `fas fa-rocket` - Rocket icon
- `fas fa-chart-line` - Analytics icon

Lihat: https://fontawesome.com/search

#### Edit Service
- **URL:** `http://localhost/inasoft-id/admin/service/{id}/edit`
- Form yang sama dengan create

#### Hapus Service
- Klik tombol "Hapus" di halaman daftar
- Akan diminta konfirmasi sebelum dihapus

---

## Sidebar Navigation

### Menu Items
1. **Dashboard** - Halaman utama admin
2. **Portfolio** - Kelola portfolio
3. **Blog** - Kelola blog posts
4. **Service** - Kelola services
5. **Website** - Link ke website utama (buka di tab baru)

### Admin Info & Logout
- Menampilkan username admin yang login
- Tombol Logout di bawah sidebar

---

## Fitur Keamanan

### Authentication
- Sistem login yang aman dengan session
- Redirect otomatis ke login jika belum authenticated
- Logout menghapus session
- Setiap akses admin route memerlukan login

### Middleware
- Middleware `admin.auth` melindungi semua admin routes
- Jika tidak login, otomatis redirect ke halaman login

---

## Data Management

### Data Storage
Saat ini data disimpan di Session. Untuk production, sebaiknya menggunakan database.

### Backup Data
Data session akan hilang jika server restart. Pastikan untuk backup data penting.

---

## Fitur UI/UX

### Design Features
- Modern dark blue theme (#1E3C9E)
- Responsive design (mobile-friendly)
- Smooth transitions dan animations
- Alert messages untuk feedback
- Confirmation dialogs untuk destructive actions
- Empty state messages

### Browser Support
- Chrome/Chromium ✓
- Firefox ✓
- Safari ✓
- Edge ✓

---

## Tips & Tricks

### Form Entry Tips
1. Untuk features dan technologies, pisahkan dengan koma dan spasi
   - **Contoh:** `Feature 1, Feature 2, Feature 3`

2. Untuk tags blog, pisahkan dengan koma dan spasi
   - **Contoh:** `tag1, tag2, tag3`

3. Konten blog mendukung HTML, gunakan untuk formatting
   - `<strong>` untuk bold
   - `<em>` untuk italic
   - `<h2>` untuk heading
   - dll

4. Tanggal publikasi secara default adalah hari ini
5. Estimasi waktu baca format: `5 menit`, `10 menit`, etc

---

## Troubleshooting

### Login Failed
- Pastikan username dan password benar
- Default: `admin` / `admin123`
- Clear browser cache/cookies jika ada masalah

### Data Not Showing
- Refresh halaman browser
- Cek apakah Anda sudah login
- Clear session jika ada error

### Form Not Submitting
- Pastikan semua field required sudah diisi
- Cek console browser untuk error messages
- Pastikan Laravel session configured dengan baik

---

## Next Steps

### Untuk Production
1. **Gunakan Database:**
   - Setup Laravel migrations
   - Buat models untuk Portfolio, Blog, Service
   - Replace session dengan database queries

2. **Implementasi Auth Proper:**
   - Gunakan Laravel authentication scaffolding
   - Buat User model dengan password hashing
   - Implementasi remember me functionality

3. **Security:**
   - Enable CSRF protection (sudah ada)
   - Implementasi rate limiting
   - Backup database regularly

4. **File Upload:**
   - Implementasi image upload untuk portfolio dan blog
   - Setup file storage

5. **Search & Filter:**
   - Tambahkan search functionality
   - Tambahkan filter by category/date

6. **API:**
   - Buat API endpoints untuk CMS
   - Implementasi API authentication

---

## Support

Untuk bantuan lebih lanjut, hubungi tim development Inasoft.id
