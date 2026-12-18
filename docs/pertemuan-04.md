# Pertemuan 4 — Catatan

## Yang sudah selesai
- Tabel `item_status_histories` (audit perubahan status item)
- Kolom `service_categories.production_stages` (JSON)
- ItemStatusService sebagai satu-satunya pintu transisi status
- ProductionController: papan produksi (kanban), detail per order, advance, regress, handover
- Auto: semua item ready → order ready; selain itu in_process
- Papan produksi: kolom per tahap, kartu per item
- Detail produksi: progress bar, timeline histori, tombol advance/regress
- orders.show menampilkan panel status produksi

## Aturan kunci
- Transisi hanya boleh maju 1 atau mundur 1 langkah.
- Regress wajib catatan.
- Order completed tidak ditimpa oleh refresh.
- Handover hanya saat status order = ready.

## TODO pertemuan berikutnya
- Modul pembayaran: DP, pelunasan, status partial/paid
- Sesi kas (buka/tutup)

## Verifikasi

- `php artisan test`: 55 passed, 127 assertions (7 test baru `ProductionWorkflowTest`)
- `npm run build` + `view:cache`: hijau
- 12 skenario manual browser: OK (detail di bawah)

### Skenario manual

| # | Skenario | Hasil |
|---|---|---|
| 1 | Papan Produksi: kolom per tahap, item di received | OK — 9 kolom, 4 kartu di Diterima |
| 2 | Next → item order A | OK — pindah ke Dicuci, order A in_process |
| 3 | Next → Kemeja order B | OK — pindah ke Cek Item (Satuan tanpa drying) |
| 4 | Next → Sepatu order B | OK — pindah ke Cek Item |
| 5 | Prev Kemeja + catatan "salah klik" | OK — kembali received, histori `item_check → received (salah klik)` tercatat |
| 6 | Detail order A, advance sampai ready | OK — Dikeringkan → Disetrika → Packing → QC → Siap Diambil, 6 baris histori |
| 7 | Order A semua item ready → order ready | OK |
| 8 | Handover order A | OK — completed, `completed_at` & `picked_up_at` terisi, hilang dari papan |
| 9 | Kasir SMD akses `/production/orders/1` | OK — 403 "Anda tidak memiliki akses ke order ini." |
| 10 | Kasir SMD `/production` | OK — papan cabang SMD kosong |
| 11 | Lompat received → ready | OK — ditolak `Transisi status tidak valid: Diterima → Siap Diambil` (ValidationException = 422) |
| 12 | Detail order A setelah selesai | OK — item tetap ready, 6 histori utuh |

Data uji manual (3 order + histori) sudah direset dengan `migrate:fresh --seed`.

## Penugasan (untuk pertemuan berikutnya)
- 2 order baru: Kiloan + Satuan (uji tahap berbeda per item); Sepatu + Karpet (uji finishing khusus sepatu)
- Handover salah satu order, screenshot papan produksi sebelum–sesudah
- Uji order 3 item: 2 ready + 1 washing → status order tetap in_process
- Push repo ke GitHub, kirim link ke pengajar
- Baca modul Pertemuan 5: pembayaran (tunai/transfer/QRIS), DP, pelunasan, status pembayaran, sesi kas
