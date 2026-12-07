# Analisis, ERD & Struktur Database – Inventori Multi Cabang

## Kebutuhan fungsional
| Kode | Kebutuhan |
|---|---|
| F1 | Master data: barang, kategori, supplier, cabang (Admin) |
| F2 | Transaksi barang masuk (receiving) dan keluar (picking/penjualan) per cabang; stok keluar tidak boleh melebihi stok |
| F3 | Monitoring stok real-time (polling JavaScript 5 detik) dan peringatan stok minimum (baris merah, banner, toast) |
| F4 | Laporan per cabang (masuk, keluar, stok akhir) dan laporan konsolidasi semua cabang, unduh CSV (PHP) |
| F5 | Autentikasi dan 2 peran: Admin (master data) dan Staf (transaksi, laporan) |
| F6 | Antarmuka responsif (HTML & CSS) |

Non-fungsional: prepared statement, `htmlspecialchars`, token CSRF, bcrypt, transaksi database + `FOR UPDATE` agar stok konsisten.

## ERD
```mermaid
erDiagram
 CATEGORIES ||--o{ ITEMS : mengelompokkan
 SUPPLIERS ||--o{ ITEMS : memasok
 ITEMS ||--o{ STOCKS : "disimpan di"
 BRANCHES ||--o{ STOCKS : menyimpan
 ITEMS ||--o{ TRANSACTIONS : dicatat
 BRANCHES ||--o{ TRANSACTIONS : terjadi
 USERS ||--o{ TRANSACTIONS : mencatat
 ITEMS { int id PK
  varchar code UK
  varchar name
  int category_id FK
  int supplier_id FK
  varchar unit
  int min_stock }
 STOCKS { int item_id PK
  int branch_id PK
  int qty }
 TRANSACTIONS { int id PK
  int item_id FK
  int branch_id FK
  enum type
  int qty
  varchar note
  int user_id FK
  timestamp created_at }
 BRANCHES { int id PK
  varchar name
  varchar address }
 CATEGORIES { int id PK
  varchar name }
 SUPPLIERS { int id PK
  varchar name
  varchar phone }
 USERS { int id PK
  varchar email UK
  varchar password
  enum role }
```

## Penjelasan struktur database
| Tabel | Fungsi | Catatan desain |
|---|---|---|
| `users` | Akun dan peran (Admin/Staf) | Sandi di-hash bcrypt |
| `branches` | Master cabang | Dasar skenario multi cabang |
| `categories`, `suppliers` | Master pengelompokan dan pemasok | Direferensikan oleh `items` |
| `items` | Master barang | `code` unik, `min_stock` batas peringatan, berlaku sama untuk semua cabang |
| `stocks` | Saldo stok per barang per cabang | Kunci primer gabungan (`item_id`,`branch_id`) sehingga satu barang punya satu saldo per cabang; pembacaan cepat untuk monitoring |
| `transactions` | Riwayat masuk/keluar | Hanya tambah data (jejak audit); dasar laporan masuk/keluar; mencatat pelaku dan waktu |

Alur transaksi: dalam satu transaksi database, saldo `stocks` dikunci (`FOR UPDATE`), dicek (keluar tidak boleh melebihi saldo), diperbarui, lalu dicatat ke `transactions`. Bila gagal, semuanya dibatalkan (rollback).

Alur monitoring: `app.js` memanggil `api.php` (JSON) tiap 5 detik; barang dengan `qty <= min_stock` ditandai merah, dihitung di kartu, dan memunculkan toast saat baru jatuh di bawah batas.

## Use Case & Activity
```mermaid
flowchart LR
 S([Staf]) --> U1(Lihat monitoring stok) & U2(Catat barang masuk/keluar) & U3(Lihat & unduh laporan)
 A([Admin]) --> U1 & U2 & U3 & M1(Kelola master data)
```
```mermaid
flowchart TD
 S((Mulai)) --> F[Isi form transaksi] --> T{Jenis}
 T -->|Masuk| P[Tambah stok cabang] --> R[Catat riwayat] --> E((Selesai))
 T -->|Keluar| C{Stok cukup?}
 C -->|Ya| Q[Kurangi stok] --> R
 C -->|Tidak| X[Tolak, tampilkan pesan] --> E
 R --> W{Stok <= minimum?} -->|Ya| N[Peringatan di monitoring] --> E
 W -->|Tidak| E
```
