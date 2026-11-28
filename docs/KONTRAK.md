# KONTRAK ARSITEKTUR — SISTEM INFORMASI INVENTORY GUDANG

Dokumen ini adalah sumber kebenaran tunggal (Single Source of Truth) untuk seluruh pengembangan proyek. Setiap kode, model, controller, view, dan pengujian wajib mengikuti kontrak ini tanpa menyimpang.

## 1. Stack & Lingkungan
- **Framework**: Laravel 11 (PHP 8.x)
- **Database**: MySQL 8.4 (`inventory_gudang`) — **Database-First (Existing Schema)**
- **Frontend**: Blade Templates + Tailwind CSS (atau Bootstrap 5 konsisten di seluruh halaman) + Vite
- **Aturan Kritis**:
  - **DILARANG** menjalankan `php artisan migrate:fresh`, `migrate:reset`, atau mengubah struktur 5 tabel eksisting di database `inventory_gudang`.
  - Pastikan di `.env`: `SESSION_DRIVER=file`, `CACHE_STORE=file`, dan `QUEUE_CONNECTION=sync` (karena database tidak memiliki tabel `sessions`/`cache`/`jobs`).
  - Semua pesan UI, validasi, label, dan notifikasi menggunakan **Bahasa Indonesia**.

## 2. Skema Database Eksisting (5 Tabel)

Semua tabel memakai engine `InnoDB`, collation `utf8mb4_unicode_ci`, dan **TIDAK memiliki `created_at` / `updated_at`** (`public $timestamps = false;` wajib di semua Model).

### 2.1 `pengguna`
| Kolom | Tipe | Keterangan |
|---|---|---|
| `id_user` | `int` (PK, AI) | Primary Key |
| `username` | `varchar(50)` | Unique, Not Null (dipakai untuk login) |
| `password` | `varchar(255)` | Hash Bcrypt (`Hash::make`) |
| `role` | `enum('admin','pimpinan')` | Default `'admin'` |

### 2.2 `barang`
| Kolom | Tipe | Keterangan |
|---|---|---|
| `id_barang` | `int` (PK, AI) | Primary Key |
| `nama_barang` | `varchar(100)` | Not Null (indexed) |
| `kategori` | `varchar(50)` | Not Null (indexed) |
| `stok` | `int` | Default `0` |
| `harga` | `decimal(12,2)` | Not Null (dalam Rupiah) |
| `satuan` | `varchar(20)` | Default `'pcs'` |

### 2.3 `supplier`
| Kolom | Tipe | Keterangan |
|---|---|---|
| `id_supplier` | `int` (PK, AI) | Primary Key |
| `nama_supplier` | `varchar(100)` | Not Null |
| `alamat` | `varchar(255)` | Nullable |
| `no_hp` | `varchar(15)` | Nullable |

### 2.4 `stok_masuk`
| Kolom | Tipe | Keterangan |
|---|---|---|
| `id_masuk` | `int` (PK, AI) | Primary Key |
| `id_barang` | `int` (FK) | Ref `barang.id_barang` (ON UPDATE CASCADE, ON DELETE RESTRICT) |
| `id_supplier` | `int` (FK) | Ref `supplier.id_supplier` (ON UPDATE CASCADE, ON DELETE RESTRICT) |
| `jumlah` | `int` | Not Null, wajib `>= 1` |
| `tgl_masuk` | `date` | Not Null (indexed) |
| `id_user` | `int` (FK) | Default `1`, Ref `pengguna.id_user` (ON UPDATE CASCADE, ON DELETE RESTRICT) |

### 2.5 `stok_keluar`
| Kolom | Tipe | Keterangan |
|---|---|---|
| `id_keluar` | `int` (PK, AI) | Primary Key |
| `id_barang` | `int` (FK) | Ref `barang.id_barang` (ON UPDATE CASCADE, ON DELETE RESTRICT) |
| `jumlah` | `int` | Not Null, wajib `>= 1` |
| `tgl_keluar` | `date` | Not Null (indexed) |
| `keterangan` | `varchar(100)` | Nullable |
| `id_user` | `int` (FK) | Default `1`, Ref `pengguna.id_user` (ON UPDATE CASCADE, ON DELETE RESTRICT) |

## 3. Konvensi Model & Autentikasi
1. **Model**: `Pengguna`, `Barang`, `Supplier`, `StokMasuk`, `StokKeluar`.
2. Setiap model wajib mendefinisikan `$table`, `$primaryKey`, `$fillable`, dan `public $timestamps = false;`.
3. **Autentikasi (`App\Models\Pengguna`)**:
   - Extends `Illuminate\Foundation\Auth\User as Authenticatable`.
   - `config/auth.php` provider `users` diarahkan ke `App\Models\Pengguna::class`.
   - Override `getRememberTokenName()` mengembalikan `null` (tabel `pengguna` tidak punya kolom `remember_token`).
   - Login menggunakan `username` + `password`.
4. **Relasi Eloquent**:
   - `Barang`: `hasMany(StokMasuk::class, 'id_barang')`, `hasMany(StokKeluar::class, 'id_barang')`.
   - `Supplier`: `hasMany(StokMasuk::class, 'id_supplier')`.
   - `Pengguna`: `hasMany(StokMasuk::class, 'id_user')`, `hasMany(StokKeluar::class, 'id_user')`.
   - `StokMasuk`: `belongsTo(Barang::class, 'id_barang')`, `belongsTo(Supplier::class, 'id_supplier')`, `belongsTo(Pengguna::class, 'id_user')`.
   - `StokKeluar`: `belongsTo(Barang::class, 'id_barang')`, `belongsTo(Pengguna::class, 'id_user')`.

## 4. Aturan Bisnis & Integritas Stok
Database `inventory_gudang` memiliki **2 trigger MySQL aktif** pada tabel `stok_keluar`:
- `trg_cek_stok_keluar` (`BEFORE INSERT` on `stok_keluar`): memvalidasi `jumlah > 0` dan `barang.stok >= jumlah` (mengembalikan SQLSTATE `45000` jika gagal).
- `trg_stok_keluar` (`AFTER INSERT` on `stok_keluar`): otomatis menjalankan `UPDATE barang SET stok = stok - NEW.jumlah`.

**Tidak ada trigger** untuk `stok_masuk` maupun operasi `DELETE`. Oleh karena itu, seluruh controller transaksi wajib mengikuti aturan berikut di dalam `DB::transaction()` dengan `lockForUpdate()`:
1. **Simpan `stok_masuk`**:
   - Validasi `jumlah >= 1`.
   - Insert ke `stok_masuk`, lalu Laravel **WAJIB** menambah stok manual: `barang.stok += jumlah`.
2. **Hapus `stok_masuk`**:
   - Validasi `barang.stok >= stok_masuk.jumlah` (tolak jika stok barang saat ini tidak cukup untuk dikurangi kembali).
   - Hapus baris `stok_masuk`, lalu Laravel **WAJIB** mengurangi stok manual: `barang.stok -= jumlah`.
3. **Simpan `stok_keluar`**:
   - Validasi `jumlah >= 1` dan `barang.stok >= jumlah` di Laravel (sekaligus tangkap `QueryException` SQLSTATE `45000` dari trigger agar pesan error tampil rapi di UI).
   - Insert ke `stok_keluar`. **DILARANG** mengubah `barang.stok` secara manual karena sudah otomatis dikurangi oleh trigger `trg_stok_keluar`.
4. **Hapus `stok_keluar`**:
   - Hapus baris `stok_keluar`, lalu Laravel **WAJIB** mengembalikan stok manual: `barang.stok += jumlah`.
5. **Penanganan `ON DELETE RESTRICT`**:
   - Sebelum menghapus `barang`, `supplier`, atau `pengguna`, cek apakah masih memiliki relasi di `stok_masuk`/`stok_keluar` (serta tangkap `QueryException` kode `23000`). Tampilkan pesan flash yang jelas, misal: *"Data tidak dapat dihapus karena masih digunakan pada riwayat transaksi."*
6. **`id_user` Otomatis**:
   - Saat menyimpan `stok_masuk` dan `stok_keluar`, `id_user` diisi otomatis dari `auth()->id()`.

## 5. Hak Akses Berdasarkan Role (RBAC)
Buat middleware role (misal `role:admin` / `role:admin,pimpinan`) yang terdaftar di `bootstrap/app.php`:

| Modul / Fitur | `admin` | `pimpinan` |
|---|---|---|
| Login & Logout | Ya | Ya |
| Dashboard (Ringkasan & Grafik) | Ya | Ya |
| Data Barang | Lihat, Tambah, Edit, Hapus | Lihat & Cari saja |
| Data Supplier | Lihat, Tambah, Edit, Hapus | Lihat & Cari saja |
| Transaksi Stok Masuk | Lihat, Tambah, Hapus | Lihat & Filter saja |
| Transaksi Stok Keluar | Lihat, Tambah, Hapus | Lihat & Filter saja |
| Laporan Stok & Transaksi (Filter Tanggal + Cetak/Print) | Ya | Ya |
| Manajemen Pengguna | Lihat, Tambah, Edit, Hapus | Tidak |

## 6. Seeder Akun Awal
Buat `Database\Seeders\PenggunaSeeder` (gunakan `firstOrCreate` berdasarkan `username` agar aman dijalankan berulang):
- `admin` / password: `password` / role: `admin`
- `pimpinan` / password: `password` / role: `pimpinan`

## 7. Daftar Fase Pengerjaan
- **Fase 1**: Konfigurasi `.env` (file session/cache), 5 Model + Relasi, Auth (`username` + `password`), Middleware Role, Seeder akun awal, dan Layout utama (Sidebar + Topbar).
- **Fase 2**: Dashboard (kartu ringkasan total barang, stok menipis, total masuk/keluar bulan ini, grafik/tabel aktivitas terbaru) + CRUD Master `Barang` & `Supplier`.
- **Fase 3**: Modul Transaksi `Stok Masuk` & `Stok Keluar` (dengan integritas stok atomic & validasi stok tidak cukup).
- **Fase 4**: Modul Laporan (filter rentang tanggal untuk stok masuk, stok keluar, rekap stok barang, tampilan siap cetak) + Manajemen `Pengguna` (khusus `admin`).