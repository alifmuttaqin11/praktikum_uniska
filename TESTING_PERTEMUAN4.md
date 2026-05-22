# Testing Pertemuan 4 - Validasi, Session, dan Autentikasi

## Persiapan

### 1. Jalankan SQL untuk membuat tabel users
Buka phpMyAdmin dan jalankan file: `database_pertemuan4_users.sql`

### 2. Jalankan Server
```bash
php spark serve
```

Server berjalan di: `http://localhost:8080`

---

## Skenario Testing

### ✅ Test 1: Akses Halaman Tanpa Login
**Langkah:**
1. Buka browser dalam mode incognito/private
2. Akses: `http://localhost:8080/buku/tambah`

**Hasil yang Diharapkan:**
- ✅ Redirect ke `/login`
- ✅ Muncul pesan: "Silakan login terlebih dahulu untuk mengakses halaman ini."

---

### ✅ Test 2: Login dengan Password Salah
**Langkah:**
1. Akses: `http://localhost:8080/login`
2. Username: `admin`
3. Password: `salah123`
4. Klik **Masuk**

**Hasil yang Diharapkan:**
- ✅ Tetap di halaman login
- ✅ Muncul pesan error: "Username/email atau password salah. Silakan coba lagi."
- ✅ Pesan tidak memberi petunjuk apakah username atau password yang salah (security best practice)

---

### ✅ Test 3: Login dengan Username Tidak Ada
**Langkah:**
1. Username: `userpalsu`
2. Password: `password123`
3. Klik **Masuk**

**Hasil yang Diharapkan:**
- ✅ Pesan error sama seperti Test 2 (tidak memberi petunjuk)

---

### ✅ Test 4: Login Sukses sebagai Admin
**Langkah:**
1. Username: `admin`
2. Password: `password123`
3. Klik **Masuk**

**Hasil yang Diharapkan:**
- ✅ Redirect ke `/admin` (Dashboard Admin)
- ✅ Navbar menampilkan nama: "Administrator" dengan badge "admin"
- ✅ Menu "Dashboard Admin" muncul di navbar
- ✅ Dashboard menampilkan statistik: Total Buku, Total Stok, Total Pengguna, Buku Stok Habis

---

### ✅ Test 5: Akses CRUD Buku sebagai Admin
**Langkah:**
1. Login sebagai admin (dari Test 4)
2. Klik menu **Buku**
3. Klik **Tambah Buku**

**Hasil yang Diharapkan:**
- ✅ Form tambah buku dapat diakses
- ✅ Semua tombol Edit dan Hapus tersedia

---

### ✅ Test 6: Logout
**Langkah:**
1. Klik tombol **Logout** di navbar

**Hasil yang Diharapkan:**
- ✅ Redirect ke `/login`
- ✅ Muncul pesan: "Sampai jumpa, Administrator! Anda telah logout."
- ✅ Session hancur (tidak bisa akses halaman yang butuh login)

---

### ✅ Test 7: Login sebagai Anggota Biasa
**Langkah:**
1. Username: `anggota1`
2. Password: `password123`
3. Klik **Masuk**

**Hasil yang Diharapkan:**
- ✅ Redirect ke `/` (Beranda)
- ✅ Navbar menampilkan nama: "Anggota Biasa" dengan badge "anggota"
- ✅ Menu "Dashboard Admin" TIDAK muncul di navbar

---

### ✅ Test 8: Akses CRUD Buku sebagai Anggota
**Langkah:**
1. Login sebagai anggota1 (dari Test 7)
2. Akses langsung: `http://localhost:8080/buku/tambah`

**Hasil yang Diharapkan:**
- ✅ Redirect ke `/` (Beranda)
- ✅ Muncul pesan error: "Halaman ini hanya untuk admin dan petugas."

---

### ✅ Test 9: Akses Dashboard Admin sebagai Petugas
**Langkah:**
1. Logout, lalu login sebagai:
   - Username: `petugas1`
   - Password: `password123`
2. Akses: `http://localhost:8080/admin`

**Hasil yang Diharapkan:**
- ✅ Redirect ke `/` (Beranda)
- ✅ Muncul pesan error: "Anda tidak memiliki izin untuk mengakses halaman ini."
- ✅ Dashboard hanya untuk admin

---

### ✅ Test 10: Registrasi dengan Username Duplikat
**Langkah:**
1. Logout
2. Klik **Daftar** di navbar
3. Isi form:
   - Username: `admin` (sudah ada)
   - Email: `baru@test.com`
   - Nama Lengkap: `User Baru`
   - Password: `password123`
   - Konfirmasi: `password123`
4. Klik **Buat Akun**

**Hasil yang Diharapkan:**
- ✅ Validasi gagal
- ✅ Muncul pesan: 'Username "admin" sudah digunakan.'

---

### ✅ Test 11: Registrasi dengan Password Tidak Cocok
**Langkah:**
1. Username: `userbaru`
2. Email: `userbaru@test.com`
3. Nama Lengkap: `User Baru`
4. Password: `password123`
5. Konfirmasi: `password456` (berbeda)
6. Klik **Buat Akun**

**Hasil yang Diharapkan:**
- ✅ Validasi gagal
- ✅ Muncul pesan: "Konfirmasi password tidak cocok."

---

### ✅ Test 12: Registrasi Sukses
**Langkah:**
1. Username: `userbaru`
2. Email: `userbaru@test.com`
3. Nama Lengkap: `User Baru`
4. Password: `password123`
5. Konfirmasi: `password123`
6. Klik **Buat Akun**

**Hasil yang Diharapkan:**
- ✅ Redirect ke `/login`
- ✅ Muncul pesan sukses: "Akun berhasil dibuat! Silakan login."
- ✅ Bisa login dengan akun baru tersebut

---

### ✅ Test 13: Validasi Form Buku
**Langkah:**
1. Login sebagai admin
2. Klik **Buku** → **Tambah Buku**
3. Kosongkan semua field wajib
4. Klik **Simpan**

**Hasil yang Diharapkan:**
- ✅ Form tidak submit
- ✅ Muncul alert merah dengan daftar error validasi
- ✅ Field yang error ditandai dengan border merah (class `is-invalid`)

---

### ✅ Test 14: Fungsi old() - Input Tetap Terisi
**Langkah:**
1. Isi form tambah buku dengan data lengkap
2. Kosongkan hanya field "Judul"
3. Klik **Simpan**

**Hasil yang Diharapkan:**
- ✅ Validasi gagal untuk field "Judul"
- ✅ Semua field lain yang sudah diisi tetap terisi (tidak hilang)
- ✅ Fungsi `old()` bekerja dengan baik

---

## Checklist Fitur Lengkap

- ✅ Tabel `users` terbuat dengan 3 user (admin, petugas, anggota)
- ✅ Login/Logout berfungsi dengan session
- ✅ Password di-hash dengan bcrypt
- ✅ Registrasi akun baru dengan validasi
- ✅ AuthFilter melindungi route yang butuh login
- ✅ AdminFilter membatasi akses berdasarkan role
- ✅ Dashboard admin menampilkan statistik
- ✅ Navbar menampilkan status login dan role
- ✅ Validasi server-side pada form buku
- ✅ Error validasi ditampilkan dengan informatif
- ✅ Fungsi old() mempertahankan nilai input
- ✅ Flash messages untuk feedback user
- ✅ Session regeneration untuk keamanan

---

## Troubleshooting

### Error: Table 'users' doesn't exist
**Solusi:** Jalankan file `database_pertemuan4_users.sql` di phpMyAdmin

### Error: Class 'App\Filters\AuthFilter' not found
**Solusi:** Pastikan file `app/Filters/AuthFilter.php` dan `AdminFilter.php` sudah dibuat

### Login berhasil tapi tidak redirect
**Solusi:** Cek method `prosesLogin()` di `Auth.php`, pastikan ada redirect berdasarkan role

### Flash message tidak muncul
**Solusi:** Cek `app/Views/layout/main.php` sudah ada kode untuk menampilkan flash message

---

## Password Default untuk Testing

Semua user menggunakan password: **password123**

- **Admin:** username: `admin` / email: `admin@perpus.id`
- **Petugas:** username: `petugas1` / email: `petugas@perpus.id`
- **Anggota:** username: `anggota1` / email: `anggota@perpus.id`

---

**Selamat! Jika semua test berhasil, Pertemuan 4 sudah selesai!** 🎉
