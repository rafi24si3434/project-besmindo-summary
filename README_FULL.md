# SIMOR BMS — Dokumentasi Lengkap

**Sistem Informasi Manajemen Operasi Rig — PT Besmindo Mandiri Sejahtera**

Panduan instalasi, konfigurasi, route, dan troubleshooting.

> Ringkasan fitur & arsitektur: lihat [README.md](README.md)


---

## Daftar Isi

1. [Tentang Aplikasi](#1-tentang-aplikasi)
2. [Fitur Utama](#2-fitur-utama)
3. [Tangkapan Layar Alur](#3-tangkapan-layar-alur)
4. [Persyaratan Sistem](#4-persyaratan-sistem)
5. [Instalasi](#5-instalasi)
6. [Konfigurasi](#6-konfigurasi)
7. [Struktur Proyek](#7-struktur-proyek)
8. [Alur Data Inti](#8-alur-data-inti)
9. [Rumus KPI & Billing](#9-rumus-kpi--billing)
10. [Modul Yearly Maintenance (MTC)](#10-modul-yearly-maintenance-mtc)
11. [Hak Akses](#11-hak-akses)
12. [Daftar Route](#12-daftar-route)
13. [Export Excel](#13-export-excel)
14. [Pengujian](#14-pengujian)
15. [Troubleshooting](#15-troubleshooting)
16. [Catatan Pengembangan](#16-catatan-pengembangan)

---

## 1. Tentang Aplikasi

SIMOR BMS mencatat seluruh aktivitas operasi rig pengeboran dan menerjemahkannya menjadi angka yang bisa ditagihkan.

```
Input log harian  →  Agregasi per sumur  →  Agregasi per bulan  →  Laporan & Invoice
```

Setiap jam dalam sehari (24 jam) harus "dipertanggungjawabkan": masuk sebagai jam kerja berbayar (`MIRU`, `OPS`, `SBWC`), jam tidak berbayar (`UNPAID`), atau jam perawatan tahunan (`YEARLY MTC`). Sisa yang tidak terpakai otomatis dihitung sebagai `UNPAID` dan berdampak langsung ke angka revenue.

**Cakupan:** 18 rig aktif, ±5.000 sumur, ±6.000 log harian, data historis mulai 2026.

---

## 2. Fitur Utama

### Operasional
- **Daily Report** — daftar sumur per rig/bulan dengan KPI ringkas (MIRU, OPS, Downtime, ODR).
- **Log Harian** — input per tanggal: MIRU, OPS, 11 kategori downtime (SBWC & UNPAID), status pekerjaan, upload lampiran wajib.
- **Validasi 24 Jam** — total jam per sumur per tanggal tidak boleh melebihi 24 jam, termasuk cek bentrok dengan sumur lain di rig yang sama.
- **Detail Unit** — timeline pekerjaan, breakdown jam vs revenue, riwayat log, dan lampiran.

### Pelaporan
- **Dashboard** — kartu KPI fleet, grafik tren Chart.js, distribusi jam.
- **Monthly Report** — tabel 18 rig: Reliability, Availability, Utilization, Cycle, revenue target vs aktual.
- **Rekap Tahunan** — 12 bulan × rig, plus rekap NPT tahunan dan tab kronologis.
- **NPT (Non-Productive Time)** — tab harian, bulanan, tahunan, kronologis; dapat diedit dan disinkronkan balik ke log harian.

### Komersial
- **Master Kontrak** — kontrak induk, ODR per rig, riwayat perubahan, anti-jadwal-bentrok.
- **Work Order** — child contract dengan perhitungan `daily_lump_sum` otomatis atau `actual_usage` manual, sampai BAST.
- **Pipeline Invoice** — 7 tahap, revenue bulanan, provisional sum.
- **Bobot SBWC** — 13 kategori dengan versioning historis (berlaku per tanggal).

### Ekspor
- 8 jenis ekspor Excel via PhpSpreadsheet, termasuk paket lengkap `bundle-all`.
- Format mengikuti template kontrak yang disepakati klien.

### Keamanan
- Autentikasi + role-based access (`admin`, `rig_clerk`, `supervisor`, `komersial`).
- Rate limiter login (5 percobaan / 15 menit per IP), firewall, security headers.
- Sesi: timeout 2 jam, rotasi ID 30 menit, binding user-agent.
- Audit log untuk setiap perubahan data.

---

## 3. Tangkapan Layar Alur

```
Login
  └─ Dashboard ────────────────────── KPI fleet + grafik
       ├─ Daily Report  /daily-report/{rig}/{bulan}/{tahun}
       │    └─ Log Harian  /daily-report/log-harian/{rig}/{bulan}/{tahun}
       │         └─ Detail Unit  /daily-report/detail/{well_id}
       ├─ NPT  /npt/{rig}/{bulan}/{tahun}?tab=harian|bulanan|tahunan|chrono
       ├─ Monthly Report  /monthly-report/{bulan}/{tahun}
       ├─ Rekap Tahunan  /rekap-tahunan/{tahun}
       ├─ Master Kontrak  /master-kontrak?tab=...
       └─ Export  /export/{jenis}/...
```

---

## 4. Persyaratan Sistem

| Komponen | Versi Minimum | Catatan |
|---|---|---|
| PHP | 8.2 | Diuji pada 8.4.27 |
| Ekstensi PHP | `intl`, `mbstring`, `json`, `mysqli`, `curl`, `zip`, `gd` | `zip` & `gd` wajib untuk ekspor Excel |
| MySQL / MariaDB | 5.7 / 10.3 | Diuji pada MySQL 8 (XAMPP) |
| Composer | 2.x | Untuk instalasi dependensi |
| Web server | Apache / Nginx | Harus mengarah ke folder `public/` |

> **Penting:** document root web server **wajib** diarahkan ke `public/`, bukan ke root proyek.

---

## 5. Instalasi

### 5.1 Clone / Ekstrak

```bash
# Ekstrak arsip, lalu masuk ke folder proyek
cd SIMOR-BMS
```

### 5.2 Install Dependensi

```bash
composer install
```

> Folder `vendor/` **tidak** disertakan dalam paket ini (ukuran 25 MB). Perintah di atas akan mengunduhnya kembali dari `composer.lock` sehingga versi terjamin identik.

### 5.3 Buat Database

```bash
mysql -u root -p -e "CREATE DATABASE simor_bms CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;"
```

### 5.4 Import Data

Paket ini menyertakan **dua pilihan**:

| File | Isi | Ukuran | Gunakan bila |
|---|---|---|---|
| `docs/simor_bms_full.sql` | Struktur + seluruh data (5.100 sumur, 6.200 log, kontrak, user) | ±6 MB | Ingin langsung melihat aplikasi dengan data nyata |
| Jalankan migrasi saja | Struktur kosong | — | Ingin mulai dari nol |

**Opsi A — dengan data lengkap (disarankan untuk demo):**

```bash
mysql -u root -p simor_bms < docs/simor_bms_full.sql
```

**Opsi B — database kosong:**

```bash
php spark migrate          # buat semua tabel
```

### 5.5 Siapkan Environment

```bash
copy env.example .env      # Windows
cp env.example .env        # Linux / macOS
```

Edit `.env`, minimal baris berikut:

```ini
CI_ENVIRONMENT = development

app.baseURL = 'http://localhost:8080/'

database.default.hostname = localhost
database.default.database = simor_bms
database.default.username = root
database.default.password =
database.default.DBDriver = MySQLi
database.default.port = 3306

session.driver = 'CodeIgniter\Session\Handlers\FileHandler'
session.cookieName = 'simor_session'
session.expiration = 7200
```

### 5.6 Izin Folder

Folder `writable/` harus bisa ditulis oleh web server.

```bash
# Linux / macOS
chmod -R 775 writable/
chown -R www-data:www-data writable/

# Windows (XAMPP) — biasanya sudah bisa, tidak perlu tindakan
```

### 5.7 Jalankan

**Mode pengembangan (paling cepat):**

```bash
php spark serve --port 8080
```

Buka <http://localhost:8080>.

**Mode Apache (XAMPP):**

1. Letakkan folder proyek di `C:\xampp\htdocs\`.
2. Pastikan `mod_rewrite` aktif.
3. Buat VirtualHost yang mengarah ke `.../SIMOR-BMS/public`:

```apache
<VirtualHost *:80>
    ServerName simor.local
    DocumentRoot "C:/xampp/htdocs/SIMOR-BMS/public"
    <Directory "C:/xampp/htdocs/SIMOR-BMS/public">
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
```

4. Tambahkan `127.0.0.1 simor.local` ke `C:\Windows\System32\drivers\etc\hosts`.

### 5.8 Login Pertama

| Username | Password | Role |
|---|---|---|
| `admin` | `admin123` | Administrator |
| `clerk_bms02` | `clerk123` | Rig Clerk (BMS-02) |
| `clerk_bms11` | `clerk123` | Rig Clerk (BMS-11) |

> **Segera ganti password default** setelah login pertama melalui menu **Akun → Ubah Password**. Aplikasi akan menampilkan peringatan selama password masih default.

---

## 6. Konfigurasi

### Environment

| Variabel | Fungsi |
|---|---|
| `CI_ENVIRONMENT` | `development` (tampilkan error) atau `production` (sembunyikan) |
| `app.baseURL` | URL dasar aplikasi — **harus** diakhiri `/` |
| `app.forceGlobalSecureRequests` | `true` bila sudah pakai HTTPS |
| `database.default.*` | Koneksi MySQL |
| `session.expiration` | Idle timeout dalam detik (default 7200 = 2 jam) |
| `session.matchIP` | Binding sesi ke IP (default `false`, aman untuk jaringan dinamis) |

### Konfigurasi Aplikasi

| File | Isi |
|---|---|
| `app/Config/Routes.php` | Seluruh definisi route |
| `app/Config/Filters.php` | Filter global: `SecurityFirewall`, `RateLimiter`, `SecurityHeaders`, `auth` |
| `app/Config/Database.php` | Koneksi DB (nilai aktual diambil dari `.env`) |
| `app/Config/Bobot.php` (via model) | Bobot SBWC & UNPAID, dapat diubah lewat UI |
| `writable/rekap_npt_2026.json` | 2.113 event NPT historis untuk grafik dashboard & tab kronologis |

---

## 7. Struktur Proyek

```
SIMOR-BMS/
├── app/
│   ├── Config/                 # Route, filter, DB, keamanan
│   ├── Controllers/            # 18 controller (lihat tabel)
│   ├── Models/                 # 21 model (lihat tabel)
│   ├── Views/
│   │   ├── daily_report/       # grid, log_harian (215 KB), detail, komponen
│   │   ├── monthly_report/     # tabel rekap 18 rig (162 KB)
│   │   ├── npt/                # 4 tab NPT
│   │   ├── master_kontrak/     # kontrak, komersial, bobot
│   │   ├── dashboard/          # KPI + Chart.js
│   │   └── layouts/            # shell, sidebar, header
│   ├── Database/
│   │   ├── Migrations/         # 18 migrasi
│   │   └── Seeds/              # seeder data awal
│   ├── Filters/                # Auth, SecurityFirewall, RateLimiter, SecurityHeaders
│   ├── Libraries/              # NptRekapExportService
│   └── Helpers/
├── public/                     # ⚠ document root harus ke sini
│   ├── index.php
│   ├── .htaccess
│   └── assets/
├── tests/
│   └── unit/                   # 13 test (38 assertion)
├── writable/                   # runtime: cache, logs, session, uploads
│   └── rekap_npt_2026.json     # data historis NPT
├── docs/
│   └── simor_bms_full.sql      # dump DB lengkap
├── composer.json
├── spark                       # CLI CodeIgniter
├── .env                        # TIDAK disertakan — buat dari env.example
├── AGENTS.md                   # Ringkasan alur sistem (baca ini dulu)
└── PRD_SIMOR_BMS.md            # Dokumen kebutuhan produk lengkap
```

### Controller Utama

| Controller | Tanggung Jawab |
|---|---|
| `Dashboard` | KPI fleet + grafik |
| `DailyReport` | Sumur, log harian, lampiran, rekalkulasi agregat |
| `Npt` | Grid NPT 4 tab, edit, sinkron balik ke log |
| `MonthlyReport` | Tabel rekap bulanan, RAU setting |
| `RekapTahunan` | Rekap 12 bulan, rekap NPT tahunan |
| `MasterKontrak` | Kontrak, ODR, bobot, work order, pipeline, revenue |
| `Export` | 8 jenis ekspor Excel (141 KB — file terbesar) |
| `InvoicingExport` | Ekspor paket invoicing komersial |
| `Auth`, `AuditLog`, `Master`, `BaseController` | Auth, audit trail, master data |

### Model Kunci

| Model | Peran |
|---|---|
| `MonthlySummaryModel` | **Satu-satunya tempat** rumus KPI dihitung (`hitungDanSimpan`) |
| `NptModel` | Sinkronisasi dua arah NPT ↔ log harian |
| `DailyReportModel` | Parent sumur |
| `DailyReportDtModel` | Agregat jam per sumur per kategori |
| `KontrakModel` / `KontrakRigModel` | Kontrak + ODR, sinkron ke semua modul |
| `BobotModel` | Bobot SBWC dengan versioning per tanggal |
| `ContractWorkOrderModel` | Work order + revenue WO |

---

## 8. Alur Data Inti

Rantai data wajib dipahami sebelum mengubah kode:

```
NPT (read-only)  ←→  daily_report_log  →  daily_report (agregat)  +  daily_report_dt
                            │
                            ↓
                       npt_harian            (per kategori, granular per tanggal)
                            │
                            ↓
                    monthly_summary          (hitungDanSimpan)
                            │
                            ↓
        Dashboard / Monthly / Rekap / Export
```

### Alur Simpan Log (urutan wajib)

```
1. Validasi 24-jam (klien + server, termasuk sumur lain di tanggal sama)
2. Validasi lampiran wajib (writable/uploads/report_well)
3. INSERT / UPDATE daily_report_log
4. recalcParentWell()      → agregasi MIRU/OPS/DT ke daily_report + rebuild daily_report_dt
5. syncRigDateToNpt()      → gabung semua sumur rig+tanggal → npt_harian
6. MonthlySummaryModel::hitungDanSimpan()
7. ActivityLogModel::record()
```

Masing-masing langkah memanggil langkah berikutnya. Melewati satu langkah membuat angka KPI tidak konsisten.

### Aturan Emas

> [!WARNING]
> - **Jangan** hitung KPI di controller — selalu lewat `MonthlySummaryModel`.
> - **Jangan** tulis langsung ke `npt_harian` atau `daily_report_log` tanpa memanggil sync + recalc.
> - `daily_report_dt` = agregat per sumur (dibangun ulang oleh `recalcParentWell`).
> - `npt_harian` = granular per tanggal, bukan per sumur.
> - Bulan **sebelum September 2026** bersifat **arsip statis** — `hitungDanSimpan` menolak menimpa bila tidak ada data baru.

---

## 9. Rumus KPI & Billing

Semua rumus hidup di `app/Models/MonthlySummaryModel.php` → `hitungDanSimpan()`.

### Basis Jam

```
total_jam = jam terlapor (fallback: jumlah_hari × 24)
```

`total_jam` **tidak** memasukkan `yearly_jam` — jam MTC tidak boleh menggeser revenue maupun target.

### Empat KPI Utama

| KPI | Rumus |
|---|---|
| **Reliability** | `(total_jam − unpaid) / total_jam` |
| **Availability** | `(total_jam − (unpaid + schedule_mtc)) / total_jam` |
| **Utilization** | `(ops + miru) / total_jam` |
| **Cycle** | `(total_jam − (well − 1)) / well` |

### Revenue

```
Revenue Target = ODR × (total_jam / 24) × rasio_target
```

Rasio target default **92%**; **94%** untuk BMS-10, BMS-11, BMS-15, BMS-17, BMS-18 s.d. BMS-21.

```
Revenue Actual = (OPS × bobot_ops)
               + (MIRU × bobot_miru)
               + (SBWC_rain_road × bobot_rain_road)
               + (SBWC_lainnya × bobot_sbwc_other)
```

Bobot default: OPS `1.00`, MIRU `0.75`, SBWC rain/road `0.75`, SBWC lainnya `0.65`. Semua bobot tersimpan di tabel `master_bobot` dengan versioning per tanggal 15, sehingga perubahan tarif tidak merusak laporan historis.

### ODR

Sumber ODR, berurutan prioritas:
1. Kontrak Sah (`KontrakModel::getKontrakSahByRigAndDate`, acuan tanggal 15)
2. Fallback: `rigs.odr`

### Aturan 24 Jam per Unit

```
Unpaid = max(0, 24 − Total_Paid − Total_Yearly)
```

| Komponen | Berbayar? | Mengurangi kuota 24 jam? |
|---|---|---|
| `MIRU`, `OPS`, `SBWC` | Ya | Ya |
| `YEARLY` (Yearly MTC) | **Tidak** (Rp 0) | Ya |
| `UNPAID` | Tidak | Ya (sisa otomatis) |

---

## 10. Modul Yearly Maintenance (MTC)

Perawatan tahunan rig: alat berhenti untuk maintenance terjadwal. Jamnya dicatat tetapi **tidak ditagihkan** ke klien dan **tidak dihitung sebagai kerugian** (UNPAID).

### Perilaku Billing

| Skenario | Paid | Yearly | Unpaid | Billing |
|---|---|---|---|---|
| 24 jam YEARLY | 0,00 | 24,00 | 0,00 | **Rp 0** |
| 12 jam OPS + 12 jam YEARLY | 12,00 | 12,00 | 0,00 | 12 jam × tarif |
| 12 jam OPS + 6 jam YEARLY + 6 jam BD | 12,00 | 6,00 | 6,00 | 12 jam × tarif |
| Sumur dijadwalkan MTC, 0 jam terlapor | 0,00 | 0,00 | 0,00 | **Rp 0** |

### Implementasi Teknis

| Lapisan | Perubahan |
|---|---|
| DB | Kolom `yearly_jam` di `daily_report_log` (sudah ada), `daily_report`, `monthly_summary` |
| Migrasi | `2026-12-31-000019_AddYearlyJamColumns.php` — non-destruktif, backfill dari log |
| Model | `MonthlySummaryModel`, `DailyReportModel`, `NptModel::getTotalYearly()` |
| Validasi | `yearly_jam` ikut dihitung dalam batas 24 jam |
| NPT | YEARLY **tidak** masuk `npt_harian` → tidak pernah mencemari `UNPAID` / SBWC |
| UI | Tema ungu konsisten: badge, kartu KPI, bar gauge, opsi dropdown, baris tabel |
| Export | Kolom `YEARLY MTC (JAM)` ungu di sheet rekap; pada template kontrak A–X per-rig, jam MTC ditulis di `REMARK NPT` (kolom V) karena template tidak boleh diubah |

> Catatan desain: `YEARLY` bukan kategori `kategori_downtime`. Ia murni field jam di level log, sehingga tidak bisa masuk perhitungan downtime mana pun.

---

## 11. Hak Akses

| Role | Cakupan |
|---|---|
| `admin` | Semua modul, semua rig, termasuk master data & audit log |
| `rig_clerk` | Input log harian untuk rig yang ditugaskan saja |
| `supervisor` | Lihat & validasi, tanpa ubah master data |
| `komersial` | Modul kontrak, work order, pipeline invoice, ekspor invoicing |

---

## 12. Daftar Route

### Publik
```
GET  /login
POST /login
GET  /logout
```

### Dashboard & Akun
```
GET  /                              Dashboard
GET  /dashboard
GET  /akun/password
POST /akun/password
```

### Master Data
```
GET  /master
GET  /master/rig                    + tambah|edit|hapus
GET  /master/kategori               + tambah|edit|hapus
GET  /master/third-party            + tambah|edit|hapus
GET  /master/lokasi                 + tambah|edit|hapus
```

### Kontrak & Komersial
```
GET  /master-kontrak?tab=kontrak|pipeline|revenue|prov-sum|work-order
POST /master-kontrak/{simpan|update|perpanjang|update-odr|pasang-rig|lepas-rig}
GET  /master-kontrak/bobot
POST /master-kontrak/wo/simpan
GET  /master-kontrak/wo/preview-spk/{id}
GET  /master-kontrak/wo/download-spk/{id}
```

### Daily Report
```
GET  /daily-report
GET  /daily-report/{rig}/{bulan}/{tahun}
GET  /daily-report/log-harian/{rig}/{bulan}/{tahun}
POST /daily-report/simpan-log
GET  /daily-report/detail/{well_id}
GET  /daily-report/detail/{kode_rig}/{no_well}
POST /daily-report/upload-lampiran-log-ajax/{log_id}
GET  /daily-report/download-lampiran-log/{log_id}
```

### NPT
```
GET  /npt/{rig}/{bulan}/{tahun}?tab=harian|bulanan|tahunan|chrono
POST /npt/simpan
POST /npt/simpan-event
POST /npt/hapus-event
GET  /npt/data/{rig}/{bulan}/{tahun}
```

### Pelaporan
```
GET  /monthly-report/{bulan}/{tahun}
POST /monthly-report/hitung
POST /monthly-report/update-rau-setting
GET  /rekap-tahunan/{tahun}
GET  /rekap-tahunan/rig/{rig}/{tahun}
GET  /rekap-tahunan/npt/{tahun}
POST /rekap-tahunan/npt/{tahun}/sinkron
```

### Export
```
GET  /export/npt/{rig}/{bulan}/{tahun}
GET  /export/npt-all/{bulan}/{tahun}
GET  /export/daily-report/{rig}/{bulan}/{tahun}
GET  /export/daily-report-all/{bulan}/{tahun}
GET  /export/monthly-report/{bulan}/{tahun}
GET  /export/rekap-tahunan/{tahun}
GET  /export/rekap-npt-tahunan/{tahun}
GET  /export/bundle-all/{bulan}/{tahun}
GET  /export-invoicing[/{bulan}/{tahun}]
```

### Lain-lain
```
GET  /audit-log
```

---

## 13. Export Excel

Semua ekspor memakai PhpSpreadsheet dengan gaya konsisten:

| Elemen | Warna |
|---|---|
| Header tabel | Navy `#002060`, teks putih |
| Angka UNPAID | Merah `FF0000`, tebal |
| Angka YEARLY MTC | Ungu `7030A0`, tebal |
| Baris total | Kuning |
| Baris rata-rata | Gold / oranye |
| Selang-seling baris | Zebra abu muda |

| Ekspor | Isi |
|---|---|
| `npt/{rig}/{bulan}/{tahun}` | Lembar downtime harian sesuai template NPT kontrak |
| `npt-all/{bulan}/{tahun}` | NPT seluruh rig dalam satu bulan |
| `daily-report/{rig}/{bulan}/{tahun}` | Summary per well, template A–X tetap |
| `daily-report-all/{bulan}/{tahun}` | Semua log operasi seluruh rig |
| `monthly-report/{bulan}/{tahun}` | Summary operation + rekap sumur + ringkasan |
| `rekap-tahunan/{tahun}` | 12 bulan × rig |
| `rekap-npt-tahunan/{tahun}` | Rekap NPT setahun |
| `bundle-all/{bulan}/{tahun}` | **Paket lengkap** — 4 sheet sekaligus |

> [!IMPORTANT]
> Template per-rig A–X adalah **kontrak tetap** dengan klien. Kolom tidak boleh digeser. Penambahan kolom baru hanya boleh pada sheet rekap internal yang tidak dikirim ke klien.

---

## 14. Pengujian

```bash
# Semua test unit
php vendor/bin/phpunit tests/unit

# Satu file
php vendor/bin/phpunit tests/unit/YearlyMaintenanceBillingTest.php

# Health check
php vendor/bin/phpunit tests/unit/HealthTest.php
```

Status saat paket dibuat: **13 test, 38 assertion, semua lulus.**

| File Test | Cakupan |
|---|---|
| `YearlyMaintenanceBillingTest.php` | 4 skenario billing MTC + invariant `Unpaid = max(0, 24 − Paid − Yearly)` |
| `ContractWorkOrderTest.php` | Logika work order & lump sum |
| `HealthTest.php` | Bootstrap aplikasi |

> PHPUnit akan keluar dengan kode 1 dan pesan *"No code coverage driver available"* bila ekstensi Xdebug/PCOV tidak terpasang. Ini **bukan** kegagalan test.

---

## 15. Troubleshooting

| Gejala | Penyebab | Solusi |
|---|---|---|
| Halaman putih / error 500 | `vendor/` belum ada | `composer install` |
| `Call to undefined function str_starts_with()` | PHP < 8.0 | Gunakan PHP 8.2+ |
| Tidak bisa connect DB | MySQL mati | Jalankan `mysqld` (XAMPP) |
| Login selalu gagal padahal password benar | Rate limiter kena | Hapus file `writable/cache/throttler_*` atau tunggu 15 menit |
| Angka KPI tidak berubah setelah edit log | Recalc tidak jalan | `POST /monthly-report/hitung` atau simpan ulang log |
| Upload lampiran gagal | Folder tidak writable | `chmod -R 775 writable/uploads` |
| Export Excel error | Ekstensi `zip`/`gd` mati | Aktifkan di `php.ini` |
| CSS/JS tidak muncul | `app.baseURL` salah | Pastikan diakhiri `/` dan sesuai port |
| Data 2026 hilang setelah import | Guard arsip statis | Bulan < 9/2026 tidak dihitung ulang otomatis |

### Perintah Berguna

```bash
php spark migrate           # jalankan migrasi
php spark migrate:status    # cek status migrasi
php spark routes            # daftar semua route
php spark serve             # dev server :8080
```

---

## 16. Catatan Pengembangan

### Konvensi Kode

- Semua route dalam grup `auth` — kecuali `/login`.
- Setiap form POST wajib `csrf_field()`.
- Semua output ke view wajib `esc()`.
- Audit setiap perubahan: `ActivityLogModel::record($modul, $action, $deskripsi, $rigId)`.
- View besar: `log_harian.php` (215 KB), `monthly_report/view.php` (162 KB) — edit dengan hati-hati, gunakan pencarian teks yang unik.

### Jebakan yang Sudah Diketahui

- `daily_report_dt` dan `npt_harian` punya granularitas berbeda (per sumur vs per tanggal). Jangan disamakan.
- Sumur tanpa log harian memakai fallback `syncFromDailyReportSummary`.
- Perubahan ODR lewat `syncOdrKeSemuaModul()` memicu rekalkulasi 12 bulan × 2 tahun — operasi berat, jangan dipanggil di dalam loop.
- Bulan < 9/2026 adalah arsip statis; guard di `hitungDanSimpan` melindunginya.

### Dokumen Wajib Baca

| File | Isi |
|---|---|
| `AGENTS.md` | Peta alur sistem ringkas — **mulai dari sini** |
| `PRD_SIMOR_BMS.md` | Kebutuhan produk lengkap, aturan 24 jam, definisi SBWC/UNPAID, rumus KPI |

### Lisensi

MIT — lihat `LICENSE`.

---

**PT Besmindo Mandiri Sejahtera** · SIMOR BMS · 2026
