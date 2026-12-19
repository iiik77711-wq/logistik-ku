# LogistikKu — Catatan Pengembangan

## Status tahap 1: Data Master

- Kategori: CRUD sudah tersedia.
- Produk: halaman edit ditambahkan; kode produk tetap unik; penghapusan dicegah jika sudah memiliki riwayat transaksi/pergerakan stok. Stok pada halaman edit dibuat hanya-baca agar perubahan stok dilakukan melalui transaksi.
- Gudang: halaman edit ditambahkan; penghapusan dicegah jika gudang sudah digunakan pada transaksi, pengiriman, atau pergerakan stok.
- Pemasok: CRUD lengkap ditambahkan.
- Pelanggan: CRUD lengkap ditambahkan.
- Navigasi sidebar diarahkan ke halaman pemasok dan pelanggan yang memiliki CRUD.

## Menjalankan aplikasi

1. Pastikan PHP 8.3+, Composer, Node.js, dan NPM tersedia.
2. Jalankan `composer install`.
3. Jalankan `npm install`.
4. Salin `.env.example` menjadi `.env` jika `.env` belum ada.
5. Jalankan `php artisan key:generate`.
6. Jalankan `php artisan migrate`.
7. Terminal pertama: `php artisan serve`.
8. Terminal kedua: `npm run dev`.
9. Buka `http://127.0.0.1:8000`.

Project menggunakan SQLite sesuai konfigurasi awal. Jangan jalankan `php artisan migrate:fresh` pada database yang berisi data penting karena perintah tersebut menghapus seluruh tabel.

## Tahapan berikutnya

1. Tahap 2 — transaksi stok masuk/keluar, validasi stok tersedia, dan pencatatan pergerakan stok dalam transaksi database.
2. Tahap 3 — alur pengiriman dan status pengiriman.
3. Tahap 4 — laporan stok, transaksi, pengiriman, dan ekspor.
4. Tahap 5 — autentikasi/otorisasi, notifikasi stok minimum, dan pengujian menyeluruh.

## Catatan validasi

Daftar route Laravel berhasil diperiksa dan file controller PHP lolos pemeriksaan sintaks. Pengujian PHPUnit belum dapat dijalankan pada lingkungan pemeriksaan karena ekstensi PHP DOM tidak tersedia. Build frontend juga belum dapat diverifikasi karena folder dependency yang disertakan dalam arsip awal berisi binary optional dependency untuk platform Windows, bukan Linux. Jalankan `npm install` pada komputer pengembangan sebelum `npm run build`.
