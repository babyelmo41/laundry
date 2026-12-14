# Pertemuan 2 — Master Data, Harga Cabang, dan Pelanggan

## Implementasi

- Lima tabel: `service_categories`, `services`, `branch_service_prices`, `payment_methods`, `customers`.
- Model dan relasi kategori-layanan-harga cabang.
- Seeder data dasar dan data tugas.
- Lima area CRUD: kategori layanan, layanan, harga cabang, metode pembayaran, pelanggan.
- `PricingService` dengan fallback harga pusat.
- Validasi harga rupiah sebagai integer.
- Validasi rentang harga cabang agar tidak tumpang tindih.
- Middleware `master.data`: hanya `owner` dan `admin_cabang` boleh mengelola master data.
- Kasir/operator ditolak dari master data dengan HTTP 403.
- Kasir tetap dapat melihat dan membuat pelanggan.

## Data seed

| Data | Jumlah |
|---|---:|
| Kategori layanan | 4 |
| Layanan | 12 |
| Harga khusus SMD | 2 |
| Metode pembayaran | 5 |
| Pelanggan | 6 |

Dua harga khusus SMD:

- `KIL-CS`: Rp8.800
- `SPT-DC`: Rp40.000

Harga pusat `KIL-CS`: Rp8.000. BJM memakai harga pusat karena tidak memiliki override.

## Akses role

- `owner`: semua master data dan semua cabang.
- `admin_cabang`: master data pada cabang yang ditugaskan.
- `kasir`: pelanggan; tidak boleh membuka atau mengubah master data lain.
- `operator`: tidak boleh mengelola master data.

## Verifikasi

```text
php artisan migrate:fresh --seed: berhasil
php artisan test --filter=PricingServiceTest: 4 passed
php artisan test --filter=MasterDataAccessTest: 6 passed
php artisan test: 40 passed, 90 assertions
npm run build: berhasil
PHP syntax check: lulus
```

## Skenario modul yang diuji

- Harga aktif cabang mengalahkan harga pusat.
- Harga tanpa override memakai `base_price`.
- Harga kedaluwarsa diabaikan.
- Harga masa depan diabaikan.
- Kasir BJM mendapat 403 dari kategori layanan.
- Kasir BJM dapat membuat pelanggan.
- Kasir BJM mendapat 403 saat POST metode pembayaran.
- Rentang harga cabang tumpang tindih ditolak.
- Kategori yang masih dipakai layanan tidak dapat dihapus.
- Owner dapat membuka kelima halaman master data.

## Penugasan Modul 2

- Tiga layanan tambahan sudah ditambahkan: Selimut, Tas, dan Gorden.
- Satu pelanggan korporat tambahan sudah ditambahkan: PT Bersih Sejahtera.
- Kasir dapat menambah pelanggan.
- Kasir ditolak dari master data.
