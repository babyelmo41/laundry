# Pertemuan 5 — Catatan

## Yang sudah selesai
- Tabel: `cash_sessions`, `payment_sequences`, `payments`
- Model: `CashSession`, `Payment`, `PaymentSequence`
- `PaymentNumberGenerator` (`PAY-{KODE}-{YYYYMMDD}-{NNNNNN}`)
- `PaymentService`: `recordPayment` (lockForUpdate, idempotency, anti-overpayment), `refreshPaymentStatus`
- `CashSessionService`: `openSession`, `closeSession`, `requireOpenSession`
- Controller: `PaymentController`, `CashSessionController`, `StorePaymentRequest`
- Views: form pembayaran, halaman Sesi Kas, form tutup kasir
- Order show: panel pembayaran + riwayat
- Handover: gate lunas
- Feature test: 9 kasus (`PaymentFlowTest`)

## Aturan kunci
- Status pembayaran order dihitung dari jumlah payments sukses.
- Idempotency key mencegah duplikasi pada retry.
- Cash payment wajib sesi kas terbuka.
- Transfer/QRIS tidak butuh sesi kas.
- Overpayment ditolak.
- Hanya pemilik sesi yang boleh menutup.

## Verifikasi

- `php artisan test`: 64 passed, 151 assertions (9 test baru `PaymentFlowTest`)
- `npm run build` + `view:cache`: hijau
- 14 skenario manual browser: OK (detail di bawah)
- Catatan: test P04 `test_handover_marks_order_completed` diperbarui — handover kini butuh lunas, jadi test membayar dulu sebelum handover.

### Skenario manual

| # | Skenario | Hasil |
|---|---|---|
| 1 | Buka Sesi Kas Rp 100.000 | OK — sesi #1 aktif tampil |
| 2 | DP tunai (lebih kecil dari total) | OK — `PAY-…-000001` Rp 10.000, `partial`, sisa Rp 14.000 |
| 3 | Pelunasan QRIS = sisa | OK — `PAY-…-000002` Rp 14.000, `paid` |
| 4 | Coba catat pembayaran lagi | OK — tombol hilang (sisa = 0) |
| 5 | Bayar melebihi sisa | OK — "Nominal melebihi sisa tagihan (Rp 24.000).", 0 baris terbuat |
| 6 | Operator BJM bayar tunai tanpa sesi | OK — "Buka kasir terlebih dahulu sebelum menerima pembayaran tunai." |
| 7 | Tutup kasir, fisik = expected | OK — "Selisih: cocok." |
| 8 | Sesi baru + 1 tunai, tutup fisik ≠ expected | OK — "Selisih: kurang Rp 500.", `difference_amount = -500` |
| 9 | Serahkan order belum lunas | OK — "Order belum lunas. Catat pelunasan terlebih dahulu." |
| 10 | Lunasi lalu serahkan | OK — `completed`, `picked_up_at` terisi |
| 11 | Kasir SMD buka form bayar order BJM | OK — 403 "Anda tidak memiliki akses ke order ini." |
| 12 | Kasir SMD POST bayar order BJM | OK — 403, tidak ada baris baru |
| 13 | Dua POST `idempotency_key` sama | OK — hanya 1 baris payments |
| 14 | Kasir BJM POST tutup sesi kasir lain | OK — 403, sesi tetap terbuka |

Data uji manual direset dengan `migrate:fresh --seed`.

## Penugasan (untuk pertemuan berikutnya)
- Buat 3 order (A, B, C) dengan kombinasi pembayaran:
  - A: DP tunai lalu lunas tunai.
  - B: DP transfer lalu lunas QRIS.
  - C: lunas langsung tunai.
- Tutup sesi kas dan laporkan selisih uang fisik vs expected (boleh simulasi).
- Tantangan bonus: tampilkan di `cash-sessions.index` total pembayaran tunai sesi ini, total non-tunai sesi ini, dan jumlah transaksi.
- Push repo, kirim link ke pengajar.
- Baca modul Pertemuan 6: Laporan penjualan (harian/mingguan/bulanan), penjualan per layanan, per cabang, per metode bayar, piutang sederhana, dashboard owner/cabang.
