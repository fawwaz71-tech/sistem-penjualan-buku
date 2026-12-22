# Sistem Penjualan Buku

Aplikasi Sistem Penjualan Buku menggunakan CodeIgniter 4 dan PostgreSQL. Struktur halaman dan gaya dasar mengikuti template proyek yang digunakan, dengan modul yang disesuaikan untuk proses penjualan buku.

## Modul

- Dashboard ringkasan buku, kategori, pelanggan, dan transaksi.
- Master data kategori, penulis, penerbit, pelanggan, dan pengguna.
- Data buku dengan relasi kategori, penulis, dan penerbit.
- Transaksi penjualan dengan beberapa item buku.
- Pengurangan stok ketika transaksi dibuat dan pengembalian stok ketika transaksi dibatalkan.

## Persiapan

1. Buat database PostgreSQL bernama `penjualan_buku`.
2. Pastikan 8 tabel sudah tersedia. Struktur referensi ada di `sql/struktur_penjualan_buku.sql` (jalankan hanya pada database kosong).
3. Atur koneksi di `.env`:

   ```ini
   database.default.hostname = localhost
   database.default.database = penjualan_buku
   database.default.username = postgres
   database.default.password = PASSWORD_POSTGRES_KAMU
   database.default.DBDriver = Postgre
   database.default.port = 5432
   database.default.schema = public
   ```

4. Pastikan ekstensi PHP `pdo_pgsql` aktif.
5. Dari folder proyek, jalankan `php spark serve`.
6. Buka `http://localhost:8080/`.
7. Uji koneksi database melalui `http://localhost:8080/testdatabase`.

## Catatan

- Pengguna yang dibuat melalui halaman Pengguna akan disimpan dengan password hash.
- Password pada data pengguna lama yang sebelumnya dimasukkan langsung melalui SQL belum otomatis diubah menjadi hash. Jangan gunakan data password sementara tersebut untuk autentikasi nyata.
- Penghapusan master data akan ditolak oleh database jika data tersebut masih digunakan oleh relasi lain.
- Transaksi penjualan menggunakan transaksi database agar penyimpanan detail, total, dan perubahan stok tetap konsisten.
