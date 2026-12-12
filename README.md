# Pertemuan 12: Integrasi Penuh ShopEase

Malvin Jonathan, 5025241238, Pemrograman Berbasis Kerangka Kerja.

Tahap akhir ShopEase. Kategori menjadi tabel tersendiri, tersedia dasbor untuk tiap peran,
dan alur pesanan dilanjutkan sampai pelanggan mengonfirmasi penerimaan barang.

## Cara Menjalankan

```bash
cp .env.example .env
php spark migrate
php spark db:seed ShopeaseSeeder
php spark serve
```

## Penambahan dari Pertemuan 11

- Tabel `categories` beserta kolom `products.category_id`
- CRUD kategori pada `/admin/kategori` dengan penolakan penghapusan kategori yang masih dipakai
- Dasbor `/dashboard` yang menampilkan isi berbeda untuk admin, operator, dan pelanggan
- Kolom `shipped_at` dan `completed_at` pada tabel `orders`
- Tindakan pengiriman dengan nomor resi oleh admin
- Konfirmasi penerimaan barang oleh pelanggan

## Alur Pesanan Lengkap

`pending_payment` → `waiting_verification` → `paid` → `shipped` → `completed`

Jalur alternatif terjadi ketika admin menolak bukti pembayaran sehingga status menjadi
`rejected` dan pelanggan dapat mengunggah ulang bukti.

## Akun Uji Coba

| Peran | Surat elektronik | Kata sandi |
|---|---|---|
| Admin | `admin@shopease.example` | `rahasia123` |
| Operator | `operator@shopease.example` | `rahasia123` |
| Pelanggan | `bagas@shopease.example` | `rahasia123` |
| Pelanggan | `nadia@shopease.example` | `rahasia123` |
