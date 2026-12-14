# Pertemuan 3 — Catatan

## Yang sudah selesai

- Tabel: `order_sequences`, `orders`, `order_items` (dengan snapshot harga)
- Model: `Order`, `OrderItem`, `OrderSequence` (+ relasi `orders()` di `Customer`/`Branch`)
- Service: `OrderNumberGenerator` (row lock, format `LDR-{KODE}-{YYYYMMDD}-{000001}`)
- Controller: `OrderController` (index, create, store, show, print)
- Form Request: `StoreOrderRequest`
- Halaman: daftar order, form order (Alpine.js), detail, cetak nota 58mm
- Validasi server: `minimum_quantity`, `quantity_step`, service aktif
- Pembuatan order dalam `DB::transaction()`
- Feature test: `OrderCreationTest` (7 kasus) — hijau

## Aturan kunci

- Harga dihitung server, bukan browser. Hidden input hanya mengirim `service_id`, `quantity`, `item_notes`.
- Snapshot tersimpan di `order_items` (`service_name_snapshot`, `unit_snapshot`, `unit_price`). Perubahan `services.base_price` tidak mengubah order lama.
- Akses order dibatasi branch scope lewat `guardOrderAccess` (anti-IDOR): user cabang lain mendapat 403 di `show`/`print`.
- Nomor nota pakai tabel `order_sequences` + `lockForUpdate()`, bukan `COUNT(*)+1`; generator wajib dipanggil di dalam `DB::transaction()`.
- `payment_status` selalu `unpaid` pada pertemuan ini; pembayaran DP/lunas menyusul di P5.

## Verifikasi manual browser (12 skenario modul)

| # | Skenario | Hasil |
|---|---|---|
| 1 | Form muncul, cabang BJM, estimasi +48 jam | OK |
| 2 | KIL-CS qty 3 → Rp8.000, subtotal Rp24.000 | OK |
| 3 | + Kemeja qty 2 → subtotal Rp30.000, total Rp54.000 | OK |
| 4 | Simpan → redirect detail, nota `LDR-BJM-YYYYMMDD-000001` | OK |
| 5 | `base_price` → 15000; order lama tetap Rp8.000/unit, total Rp54.000 | OK |
| 6 | Order baru pakai harga Rp15.000 | OK |
| 7 | Qty 1 (min 2) → 422 pesan minimum | OK |
| 8 | Qty 2.25 (step 0.1) → 422 pesan kelipatan | OK |
| 9 | Cetak 58mm tampil rapi, tombol cetak muncul | OK |
| 10 | Kasir SMD akses order BJM → 403 | Terverifikasi via feature test `test_cannot_view_order_from_other_branch` (browser login kasir SMD terblokir: entri vault memakai email `kasir.bdj@` yang tidak ada di database — seeder punya `kasir.smd@laundry.test`) |
| 11 | `customer_id` invalid → redirect balik dengan error validasi | OK |
| 12 | Dua order beruntun → `000001` → `000002` | OK |

Data uji manual (3 order + perubahan `base_price`) sudah direset dengan `migrate:fresh --seed`; `base_price` kembali Rp8.000, order dan sequence kembali 0.

## TODO pertemuan berikutnya

- Status item & antrean produksi (P4)
- Pembayaran DP/pelunasan (P5)

## Penugasan (akan dikerjakan pada P4 sesuai modul §17)

1. Tambah 3 order kombinasi layanan berbeda (kiloan + satuan, sepatu, karpet) dengan snapshot benar.
2. Uji manual ubah `base_price`, dokumentasikan perbandingan total order lama vs baru.
3. Bonus opsional: filter daftar order berdasarkan pelanggan.
4. Push repo ke GitHub, kirim link ke pengajar.
