# Fitur Dashboard Admin & Portal Supplier LogistikKu

## Tampilan baru
- Dashboard Admin: `/admin/dashboard`
- Portal Supplier: `/supplier/portal/{id_supplier}` (contoh `/supplier/portal/1`)

## Cetak laporan PDF
Pada Dashboard Admin atau Portal Supplier, tekan **Cetak / Simpan PDF**. Pada dialog cetak browser pilih printer **Save as PDF / Simpan sebagai PDF**.

## Mengaktifkan WhatsApp LogistikKu
1. Buka file `.env` pada folder project.
2. Tambahkan nomor WhatsApp resmi bagian logistik dengan format internasional tanpa tanda plus, spasi, atau strip:
   `LOGISTIK_WA_NUMBER=62812XXXXXXXX`
3. Simpan file, lalu jalankan `php artisan config:clear`.
4. Tombol WhatsApp pada Portal Supplier akan membuka chat ke nomor tersebut dengan pesan awal yang sudah disiapkan.

Pada Dashboard Admin, tombol WhatsApp di daftar supplier memakai nomor telepon supplier yang tersimpan pada data supplier.

## Menjalankan project
```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
npm run build
php artisan serve
```

Pastikan konfigurasi database di `.env` sudah sesuai. Untuk pengembangan, jalankan `npm run dev` pada terminal terpisah bila diperlukan.

## Catatan akses
Portal supplier pada versi ini menggunakan ID supplier pada URL dan belum dilengkapi autentikasi/otorisasi akun supplier. Sebelum dipakai pada server publik, tambahkan login supplier dan pembatasan akses agar supplier hanya dapat melihat data miliknya.
