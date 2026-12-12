# Pertemuan 1 — Catatan

## Yang sudah selesai

- Instalasi Laravel 13 dan Breeze
- Database MySQL `laundry`
- Tabel `branches`, `roles`, `users`, dan `user_branch`
- Model `Branch`, `Role`, `User`, dan relasi user-cabang
- Seeder `RoleSeeder`, `BranchSeeder`, dan `UserSeeder`
- Role: `owner`, `admin_cabang`, `kasir`, `operator`
- Dua cabang demo: BJM dan BDJ
- Akun demo dan relasi akun-cabang
- Middleware `SetActiveBranch`
- Service `BranchContext`
- Alias middleware `branch.active`
- Layout dengan sidebar, header, role, dan cabang aktif
- Branch selector untuk owner
- Dashboard dasar
- Route `/dashboard` dan `/branch/switch`
- Pembatasan switch cabang dengan HTTP 403
- User nonaktif tidak dapat login
- Feature test `BranchScopeTest`
- Build asset frontend

## Akun demo

| Email | Password | Role | Cabang |
|---|---|---|---|
| `owner@laundry.test` | `password` | owner | BJM, BDJ |
| `admin.bjm@laundry.test` | `password` | admin_cabang | BJM |
| `kasir.bjm@laundry.test` | `password` | kasir | BJM |
| `kasir.bdj@laundry.test` | `password` | kasir | BDJ |
| `operator.bjm@laundry.test` | `password` | operator | BJM |

## Catatan

- `BranchContext::scope()` menjadi dasar pembatasan query transaksi pada pertemuan berikutnya.
- Menu order, produksi, pembayaran, dan laporan masih berupa menu dasar dan diaktifkan pada pertemuan berikutnya.
- Akun demo hanya untuk development lokal.
