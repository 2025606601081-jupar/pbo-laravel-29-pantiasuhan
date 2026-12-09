# Sistem Manajemen Panti Asuhan & Pengelolaan Anak Asuh

Aplikasi web untuk mengelola data anak asuh, pendidikan, kesehatan, donatur tetap, alokasi donasi, serta kebutuhan dan distribusi logistik.

| Informasi | Keterangan |
|---|---|
| Nama aplikasi | Sistem Manajemen Panti Asuhan & Pengelolaan Anak Asuh |
| Mahasiswa | Muhammad Zufar Ausath (No. 29) |
| Nama repository | `pbo-laravel-29-pantiasuhan` |
| Framework | Laravel 12 |
| PHP minimum | PHP 8.2 |
| Database bawaan | SQLite (dapat dikonfigurasi ke MySQL/MariaDB) |

## Fitur

- Autentikasi session, proteksi CSRF, dan otorisasi berbasis role `admin`, `manager`, dan `caregiver`.
- CRUD anak asuh dengan kode otomatis, pencarian nama/kode, serta filter gender dan status.
- Riwayat pendidikan dan pemeriksaan kesehatan; evaluasi BMI, status imunisasi, dan prioritas tindak lanjut.
- Data donatur dan alokasi berkala (bulanan, triwulanan, tahunan); nominal ekuivalen bulanan tidak dapat melebihi kebutuhan anak.
- Persediaan logistik dengan indikator stok minimum dan transaksi distribusi yang atomik.
- Dashboard ringkasan, laporan cakupan pendanaan, cetak laporan, serta audit trail perubahan data.
- Validasi input dengan FormRequest dan aturan bisnis di kelas domain PHP murni.

### Hak akses

| Role | Hak akses |
|---|---|
| `admin` | Membaca dan mengelola seluruh modul |
| `manager` | Membaca dan mengelola data operasional |
| `caregiver` | Membaca dashboard dan data; tidak dapat mengubah data |

Akun dan role dikelola oleh administrator melalui sistem provisioning aplikasi. Tidak ada pendaftaran publik.

## Menjalankan aplikasi

Prasyarat: PHP 8.2+, Composer, ekstensi PHP `pdo_sqlite` atau `pdo_mysql`, dan Git.

```bash
git clone <URL-REPOSITORY> pbo-laravel-29-pantiasuhan
cd pbo-laravel-29-pantiasuhan
composer install
Copy-Item .env.example .env  # PowerShell (Windows)
# cp .env.example .env       # macOS/Linux
php artisan key:generate
```

SQLite digunakan secara default. Pastikan file `database/database.sqlite` tersedia, lalu jalankan:

```bash
# PowerShell (Windows)
if (!(Test-Path database/database.sqlite)) { New-Item -ItemType File database/database.sqlite }

# macOS/Linux: touch database/database.sqlite
php artisan migrate --seed
php artisan serve
```

Buka `http://127.0.0.1:8000`. Seeder lokal menyediakan akun demonstrasi `admin@panti.test` dengan kata sandi `password`. Ganti/hapus akun demonstrasi dan gunakan kata sandi unik sebelum aplikasi dipublikasikan atau dipasang di server.

### Konfigurasi MySQL/MariaDB (opsional)

Ubah konfigurasi berikut di `.env`, lalu jalankan migrasi:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=pbo_laravel_29_pantiasuhan
DB_USERNAME=root
DB_PASSWORD=
```

```bash
php artisan migrate --seed
```

Buat akun `manager` atau `caregiver` melalui proses provisioning internal/tinker, misalnya:

```bash
php artisan tinker
```

```php
\App\Models\User::create([
    'name' => 'Pengelola Panti',
    'email' => 'pengelola@example.test',
    'password' => 'ganti-dengan-kata-sandi-kuat',
    'role' => 'manager',
]);
```

## Menjalankan pengujian

Pengujian menggunakan SQLite in-memory dan tidak memerlukan database development:

```bash
php artisan test
```

Pemeriksaan format kode:

```bash
vendor/bin/pint --test
```

## Arsitektur

Kode mengikuti pemisahan domain dan HTTP Laravel. Aturan domain tidak bergantung pada request/controller; Service mengoordinasikan model Eloquent, transaksi database, dan kelas domain.

```text
app/
├── Domain/
│   ├── FosterChildren/  # entitas abstrak, balita, usia sekolah
│   ├── Sponsorship/     # kalkulasi alokasi dan jadwal donasi
│   ├── Logistics/       # stok, ambang restok, validasi distribusi
│   └── Health/          # evaluasi gizi, imunisasi, prioritas medis
├── Exceptions/
├── Http/                # controller, middleware role, FormRequest
├── Interfaces/
├── Models/
├── Services/            # mapper dan orkestrasi transaksi
├── Support/
└── Traits/
```

### Penerapan materi PBO pada alur bisnis

1. **Class dan object** — entitas domain digunakan untuk mengevaluasi data konkret anak, stok, dan donasi.
2. **Atribut dan method** — objek domain memiliki state terbatas dan perilaku yang relevan.
3. **Constructor** — state domain dibentuk melalui constructor dengan validasi invariant.
4. **Encapsulation** — properti domain `protected`/`private` diakses melalui method.
5. **Abstraction** — `FosterChild` menetapkan kontrak bersama untuk tipe anak asuh.
6. **Inheritance** — `ToddlerChild` dan `SchoolAgeChild` mewarisi `FosterChild`.
7. **Method overriding** — kelas anak konkret menentukan umur dan kelompok pengasuhan.
8. **Polymorphism** — `FosterChildDomainService` menghasilkan tipe domain berdasarkan umur, lalu dipakai melalui kontrak bersama.
9. **Interface** — `SponsorshipInterface` menjadi kontrak penerima kalkulasi alokasi.
10. **Trait** — format Rupiah dipakai oleh domain; `AuditableActivity` merekam event model ke tabel audit.
11. **Composition** — alokasi sponsorship bergantung pada kontrak anak untuk memeriksa kebutuhan bulanan.
12. **Association/aggregation** — relasi Eloquent anak dengan catatan sekolah, kesehatan, sponsor, dan distribusi.
13. **Static method** — `OrphanageHelper` menyediakan pembentukan kode, umur, serta klasifikasi anak.
14. **Final class dan exception** — helper/domain calculator dibatasi untuk pewarisan yang tidak diperlukan; exception domain menghentikan transaksi alokasi/stok yang tidak valid.

## Skema data

Migrasi menyiapkan tabel `users`, `foster_children`, `education_records`, `health_records`, `sponsors`, `sponsorships`, `logistics_items`, `logistics_distributions`, dan `activity_logs`, beserta tabel pendukung Laravel. Foreign key menjaga integritas relasi dan distribusi stok dijalankan dalam transaksi.

## Catatan publikasi

- Atur `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL`, database, serta kata sandi administrator melalui environment server.
- Jangan commit `.env`, kredensial, atau data pribadi anak sungguhan ke repository.
- Simpan hanya data yang diperlukan, batasi akses sesuai role, dan pastikan backup database terlindungi.
- Sesuaikan ambang evaluasi gizi dengan standar tenaga kesehatan sebelum dipakai untuk keputusan klinis. Indikator aplikasi adalah pengingat operasional, bukan diagnosis medis.
