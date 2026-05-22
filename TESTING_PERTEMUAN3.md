# Testing Pertemuan 3 - CRUD Buku

## Langkah-langkah Testing

### 1. Persiapan Database
**PENTING**: Sebelum testing, pastikan database sudah dibuat!

1. Buka **phpMyAdmin** di browser: `http://localhost/phpmyadmin`
2. Klik tab **SQL**
3. Copy seluruh isi file `database_pertemuan3.sql`
4. Paste ke SQL editor dan klik **Go**
5. Verifikasi:
   - Database `db_praktikum` sudah dibuat
   - Tabel `kategori` berisi 8 data
   - Tabel `buku` berisi 30+ data

### 2. Jalankan Server
```bash
php spark serve
```

Server akan berjalan di: `http://localhost:8080`

### 3. Testing Fitur CRUD

#### A. Halaman Daftar Buku
- Akses: `http://localhost:8080/buku`
- Cek:
  - ✅ Tabel menampilkan semua buku
  - ✅ Pagination berfungsi (10 data per halaman)
  - ✅ Badge kategori muncul
  - ✅ Badge stok (hijau jika > 0, merah jika 0)

#### B. Fitur Pencarian
- Ketik keyword di form pencarian (contoh: "Laskar")
- Klik tombol **Cari**
- Cek:
  - ✅ Hasil pencarian sesuai keyword
  - ✅ Tombol "Reset Pencarian" muncul
  - ✅ Pencarian bekerja untuk: kode, judul, penulis, penerbit, kategori

#### C. Tambah Buku Baru
- Klik tombol **Tambah Buku**
- Isi form dengan data:
  ```
  Kode Buku: TEST-001
  Judul: Buku Testing
  Penulis: Tester
  Penerbit: Penerbit Test
  Tahun: 2024
  ISBN: 978-1234567890
  Kategori: Pilih salah satu
  Stok: 10
  Deskripsi: Ini adalah buku untuk testing
  ```
- Klik **Simpan**
- Cek:
  - ✅ Redirect ke halaman daftar buku
  - ✅ Flash message sukses muncul
  - ✅ Buku baru muncul di tabel

#### D. Validasi Form
- Klik **Tambah Buku**
- Kosongkan field wajib (Kode, Judul, Penulis, Stok, Kategori)
- Klik **Simpan**
- Cek:
  - ✅ Error validasi muncul
  - ✅ Form tidak submit
  - ✅ Data yang sudah diisi tetap ada (old input)

#### E. Detail Buku
- Klik icon **mata (eye)** pada salah satu buku
- Cek:
  - ✅ Semua informasi buku ditampilkan lengkap
  - ✅ Badge kategori dan stok muncul
  - ✅ Tanggal created_at dan updated_at muncul
  - ✅ Tombol Edit dan Hapus tersedia

#### F. Edit Buku
- Dari halaman detail atau daftar, klik tombol **Edit**
- Ubah beberapa field (contoh: ubah stok atau judul)
- Klik **Update**
- Cek:
  - ✅ Redirect ke halaman daftar
  - ✅ Flash message sukses muncul
  - ✅ Data berhasil diupdate

#### G. Hapus Buku
- Klik tombol **Hapus** (icon trash) pada buku TEST-001
- Konfirmasi dialog muncul
- Klik **OK**
- Cek:
  - ✅ Redirect ke halaman daftar
  - ✅ Flash message sukses muncul
  - ✅ Buku hilang dari tabel

### 4. Testing Edge Cases

#### A. Kode Buku Duplikat
- Tambah buku dengan kode yang sudah ada (contoh: SE-001)
- Cek:
  - ✅ Error validasi: "Kode buku sudah digunakan"

#### B. Stok Negatif
- Tambah/edit buku dengan stok negatif (contoh: -5)
- Cek:
  - ✅ Error validasi: "Stok tidak boleh negatif"

#### C. Field Kosong
- Submit form dengan field wajib kosong
- Cek:
  - ✅ Error validasi muncul untuk setiap field

#### D. Pagination
- Pastikan ada lebih dari 10 buku
- Cek:
  - ✅ Pagination muncul di bawah tabel
  - ✅ Klik halaman 2, 3, dst berfungsi
  - ✅ Nomor urut tetap berurutan

### 5. Checklist Fitur Lengkap

- ✅ **Model**: BukuModel dengan method advanced
- ✅ **Controller**: Buku dengan 7 method (index, tambah, simpan, edit, update, hapus, detail)
- ✅ **View**: 3 file (index, form, detail)
- ✅ **Routes**: 7 route untuk CRUD
- ✅ **Pagination**: Custom Bootstrap 5 template
- ✅ **Validation**: Server-side validation
- ✅ **Flash Messages**: Sukses/error notification
- ✅ **Search**: Pencarian multi-field
- ✅ **Join Table**: Relasi buku-kategori

## Troubleshooting

### Error: Database tidak ditemukan
**Solusi**: Jalankan file `database_pertemuan3.sql` di phpMyAdmin

### Error: Class 'App\Models\BukuModel' not found
**Solusi**: Pastikan file `app/Models/BukuModel.php` sudah dibuat dengan benar

### Pagination tidak muncul
**Solusi**: Pastikan ada lebih dari 10 data buku di database

### Flash message tidak muncul
**Solusi**: Cek file `app/Views/layout/main.php` sudah ada kode untuk menampilkan flash message

### Validasi tidak bekerja
**Solusi**: Cek method `simpan()` dan `update()` di Controller sudah ada validasi rules

## Hasil yang Diharapkan

Setelah semua testing berhasil:
1. ✅ CRUD Buku berfungsi sempurna (Create, Read, Update, Delete)
2. ✅ Pencarian bekerja dengan baik
3. ✅ Pagination menampilkan 10 data per halaman
4. ✅ Validasi form mencegah data invalid
5. ✅ Flash messages memberikan feedback ke user
6. ✅ Relasi kategori-buku berfungsi (join table)
7. ✅ UI responsive dengan Bootstrap 5

## Screenshot yang Perlu Diambil (untuk laporan)

1. Halaman daftar buku dengan pagination
2. Form tambah buku
3. Error validasi
4. Halaman detail buku
5. Form edit buku
6. Flash message sukses setelah tambah/edit/hapus
7. Hasil pencarian buku

---

**Catatan**: Jika semua testing di atas berhasil, maka Langkah C.1 - C.10 sudah selesai! 🎉
