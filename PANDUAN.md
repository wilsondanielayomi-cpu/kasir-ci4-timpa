# KASIR CI4 – Versi Lengkap

Aplikasi kasir (Point of Sale) berbasis CodeIgniter 4.7 + MySQL. **Bisa dipakai offline** (Bootstrap, ikon, dan grafik sudah ikut di paket).

## Isi paket
Hanya file milik aplikasi (folder `app`, `public`, dan `.env`). Framework (`vendor`, `system`, `spark`, dll.) dipasang oleh Composer.

## Cara pasang

1. Buat project CI4 baru (satu perintah per baris):
   ```
   composer create-project codeigniter4/appstarter kasir-ci4
   cd kasir-ci4
   ```
2. Salin **isi** folder paket ini (`app`, `public`, `.env`) ke dalam folder `kasir-ci4`, pilih **Replace / Timpa**. Pastikan `.env` berada sejajar dengan file `spark`.
3. Nyalakan MySQL (XAMPP), lalu buat database kosong bernama `kasir_ci4` di phpMyAdmin
   (atau pakai database lama kamu — datanya aman, lihat bagian "Upgrade").
4. Jalankan:
   ```
   php spark migrate
   php spark db:seed DatabaseSeeder
   php spark serve
   ```
5. Buka **http://localhost:8080** lalu login.

| Peran | Username | Password |
|-------|----------|----------|
| Admin | `admin`  | `admin123` |
| Kasir | `kasir`  | `kasir123` |

**Segera ganti password** lewat menu *Profil Saya*.

Opsional – isi data contoh (5 kategori & 12 produk, hanya jika tabel produk kosong):
```
php spark db:seed DemoSeeder
```

## Upgrade dari database lama
Cukup jalankan `php spark migrate`. Kolom baru ditambahkan, dan transaksi lama dihitung ulang
(diskon, pajak, harga modal) sehingga ikut masuk laporan. Tidak ada data yang dihapus.

Kalau akun `admin` lama tidak bisa login (password tersimpan polos):
```
php spark kasir:reset-admin
```
(password menjadi `admin123`; atau `php spark kasir:reset-admin passwordbaru`).

## Fitur

**Kasir (POS)**
- Grid produk + kategori + pencarian; **scan barcode** lalu Enter langsung masuk keranjang
- Qty +/−, diskon (Rp atau %), pajak/PPN dari pengaturan, nama pelanggan, catatan
- Pembayaran **Tunai, Kartu, QRIS, Transfer**; tombol uang cepat (Uang Pas, 50rb, 100rb…); kembalian otomatis
- **Tahan transaksi** lalu lanjutkan nanti; pintasan keyboard: `F2` cari, `F8` uang bayar, `F9` bayar
- Setelah bayar: cetak struk **58 mm / 80 mm / Nota A4** (bisa otomatis, atur di Pengaturan Toko)

**Keamanan transaksi**
- Harga selalu diambil dari database (tidak bisa dimanipulasi dari browser)
- Stok dikunci saat bayar; dua kasir tidak bisa menjual stok terakhir bersamaan; stok tidak pernah minus
- Nomor invoice `INV-YYYYMMDD-0001` unik walau banyak kasir bersamaan
- Pembatalan transaksi (admin) mengembalikan stok otomatis + tercatat alasan & pelaku

**Produk & stok**: CRUD, foto, kode otomatis, stok minimum + peringatan, stok masuk/keluar/koreksi dengan riwayat.

**Laporan (admin)**: Penjualan (omzet, laba kotor, diskon, pajak, per hari/bulan, per metode bayar, per kasir, grafik),
Produk Terjual, Stok Barang. Semua bisa **diekspor ke Excel (.xlsx)** atau **dicetak / disimpan PDF**.

**Lainnya**: manajemen pengguna (admin/kasir), pengaturan toko (nama, alamat, telepon, footer struk, pajak),
profil & ganti password, perlindungan CSRF, pembatas percobaan login, zona waktu WIT (Asia/Jayapura).

**Hak akses**: *Admin* semua menu. *Kasir* hanya Kasir, lihat Produk, dan Riwayat Transaksi miliknya sendiri.

## Troubleshooting
- **Ekspor Excel gagal / pesan "ekstensi zip"** → buka `php.ini`, hapus `;` di depan `extension=zip`, restart.
- **Error `intl` saat composer** → aktifkan `extension=intl` di `php.ini`.
- **Tidak bisa konek database** → cek `.env` (`database.default.*`) dan pastikan MySQL menyala.
- **Pakai XAMPP/Apache tanpa `spark serve`** → arahkan DocumentRoot ke folder `public`, lalu ubah `app.baseURL` di `.env`.
- **Cetak struk thermal** → di dialog cetak browser: margin *None*, matikan *Headers and footers*, pilih printer thermal.
- **Ubah zona waktu** → `app.appTimezone` di `.env`.

## File lama yang boleh dihapus (sisa versi sebelumnya)
`test_db.php`, `check_tables*.php`, `create_*.sql`, `run_*.php`, `run_sql.bat`, `seed_users.php`, `write_sql.php`, `test_*.php`
di folder utama; serta view lama yang tidak terpakai (mis. `app/Views/products/low_stock.php`, `app/Views/transactions/print.php`).
