<div align="center">

<img src="public/assets/img/logo_besmindo.png" alt="Besmindo" width="150">

# SIMOR BMS

**Sistem Informasi Manajemen Operasi Rig**

Mengubah catatan operasi harian lapangan menjadi angka yang bisa ditagihkan —
otomatis, tervalidasi, dan siap serah ke klien.

<br>

![PHP](https://img.shields.io/badge/PHP-8.2%2B-777BB4?style=for-the-badge&logo=php&logoColor=white)
![CodeIgniter](https://img.shields.io/badge/CodeIgniter-4.7.4-EF4223?style=for-the-badge&logo=codeigniter&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-8.0-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![Tailwind](https://img.shields.io/badge/Tailwind-3.x-06B6D4?style=for-the-badge&logo=tailwindcss&logoColor=white)
![Alpine](https://img.shields.io/badge/Alpine.js-3.x-8BC0D0?style=for-the-badge&logo=alpinedotjs&logoColor=white)

![Tests](https://img.shields.io/badge/tests-13%20passing-22C55E?style=flat-square)
![Lines](https://img.shields.io/badge/PHP-45.470%20baris-6366F1?style=flat-square)
![Modules](https://img.shields.io/badge/modul-9%20utama-F59E0B?style=flat-square)
![License](https://img.shields.io/badge/license-MIT-64748B?style=flat-square)

</div>

---

## Daftar Isi

**Pengenalan** · [Kenapa SIMOR](#kenapa-simor) · [Sekilas Angka](#sekilas-angka) · [Fitur](#fitur)

**Teknis** · [Stack](#stack) · [Arsitektur Data](#arsitektur-data) · [Rumus KPI](#rumus-kpi)

**Operasional** · [Quick Start](#quick-start) · [Modul Yearly MTC](#modul-yearly-mtc) · [Struktur Proyek](#struktur-proyek)

**Referensi** · [Dokumentasi](#dokumentasi) · [Testing](#testing) · [Roadmap](#roadmap)

---

## Kenapa SIMOR

Satu rig beroperasi 24 jam sehari. Setiap jam **harus** dipertanggungjawabkan — masuk sebagai jam kerja berbayar, jam tidak berbayar, atau jam perawatan tahunan. Sisa yang tidak terpakai langsung memotong revenue.

Sebelumnya: rekap manual di Excel, rumus tersebar di puluhan sheet, versi tarif tercampur antar tahun, dan jam downtime sering hilang di tengah jalan.

**SIMOR BMS** menutup celah itu dengan satu rantai data yang tidak bisa dilompati:

```mermaid
flowchart LR
    A["📝 Log Harian<br/><small>input lapangan</small>"] --> B["🔁 Agregasi Sumur<br/><small>daily_report_dt</small>"]
    B --> C["📊 Agregasi Bulanan<br/><small>monthly_summary</small>"]
    C --> D["💰 Laporan & Invoice<br/><small>Excel siap kirim</small>"]

    style A fill:#1e293b,stroke:#6366f1,stroke-width:2px,color:#f1f5f9
    style B fill:#1e293b,stroke:#8b5cf6,stroke-width:2px,color:#f1f5f9
    style C fill:#1e293b,stroke:#a855f7,stroke-width:2px,color:#f1f5f9
    style D fill:#1e293b,stroke:#22c55e,stroke-width:2px,color:#f1f5f9
```

Setiap langkah memicu langkah berikutnya secara otomatis. Tidak ada angka yang dihitung di dua tempat berbeda.

---

## Sekilas Angka

<table>
<tr>
<td align="center"><h3>18</h3><sub>Rig Aktif</sub></td>
<td align="center"><h3>5.100+</h3><sub>Sumur Terdata</sub></td>
<td align="center"><h3>6.200+</h3><sub>Log Harian</sub></td>
<td align="center"><h3>13</h3><sub>Kategori Downtime</sub></td>
<td align="center"><h3>8</h3><sub>Jenis Export</sub></td>
<td align="center"><h3>45K</h3><sub>Baris Kode</sub></td>
</tr>
</table>

---

## Fitur

### 🛢️ Operasional Lapangan

| Fitur | Deskripsi |
|---|---|
| **Daily Report** | Daftar sumur per rig/bulan dengan KPI ringkas: MIRU, OPS, Downtime, ODR |
| **Log Harian** | Input per tanggal — MIRU, OPS, 11 kategori downtime, status pekerjaan, lampiran wajib |
| **Validasi 24 Jam** | Total jam per sumur per tanggal ≤ 24, termasuk cek bentrok dengan sumur lain di rig yang sama |
| **Detail Unit** | Timeline pekerjaan, breakdown jam vs revenue, riwayat log, lampiran |
| **Anti-Overlap** | Satu unit tidak bisa dipakai di dua pekerjaan pada jam yang sama |

### 📈 Pelaporan & Kontrak

| Fitur | Deskripsi |
|---|---|
| **Dashboard** | KPI fleet + grafik tren Chart.js + distribusi jam |
| **Monthly Report** | 18 rig × Reliability, Availability, Utilization, Cycle, revenue target vs aktual |
| **NPT** | 4 tab: harian, bulanan, tahunan, kronologis — bisa diedit & sinkron balik ke log |
| **Rekap Tahunan** | 12 bulan × rig, plus rekap NPT setahun |
| **Master Kontrak** | Kontrak induk, ODR per rig, riwayat perubahan, anti-bentrok jadwal |
| **Work Order** | Child contract dengan `daily_lump_sum` otomatis atau `actual_usage`, sampai BAST |
| **Pipeline Invoice** | 7 tahap tagihan, revenue bulanan, provisional sum |
| **Bobot SBWC** | 13 kategori dengan **versioning historis** — tarif baru tidak merusak laporan lama |

### 📤 Export Excel

8 jenis ekspor PhpSpreadsheet, termasuk paket lengkap `bundle-all`:

```
📦 bundle-all/{bulan}/{tahun}
   ├── 1. Summary Operation      KPI 18 rig
   ├── 2. Summary Per Well       detail sumur
   ├── 3. Rekap Seluruh Rig      semua sumur
   └── 4. Log Operasi Lengkap    granular per tanggal
```

Format mengikuti template kontrak klien: header navy `#002060`, UNPAID merah, total kuning, rata-rata gold, YEARLY MTC ungu.

### 🔐 Keamanan

| Lapis | Implementasi |
|---|---|
| Autentikasi | 4 role: `admin`, `rig_clerk`, `supervisor`, `komersial` |
| Rate limiting | 5 percobaan login / 15 menit per IP |
| Sesi | Timeout 2 jam, rotasi ID 30 menit, binding user-agent |
| Proteksi global | `SecurityFirewall`, `RateLimiter`, `SecurityHeaders` |
| Audit | Setiap perubahan tercatat di `activity_logs` |
| Output | Escaping wajib (`esc()`) + CSRF token di semua form POST |

---

## Stack

| Backend | Frontend | Tooling |
|---|---|---|
| PHP 8.2+ *(diuji 8.4.27)* | Tailwind CSS 3.x | Composer 2.x |
| CodeIgniter 4.7.4 | Alpine.js 3.x | PHPUnit 10.5 |
| MySQL 8.0 | Chart.js | `php spark serve` |
| PhpSpreadsheet 5.9 | View PHP native | Apache / Nginx |

---

## Arsitektur Data

Tiga tingkat agregasi. Masing-masing punya tanggung jawab yang tidak boleh dicampur.

```mermaid
flowchart TD
    LOG["<b>daily_report_log</b><br/>granular per sumur per tanggal<br/><small>MIRU · OPS · 11 downtime · yearly</small>"]
    PAR["<b>daily_report</b><br/>agregat per sumur<br/><small>total_miru · total_ops · total_dt</small>"]
    DT["<b>daily_report_dt</b><br/>agregat per sumur per kategori"]
    NPT["<b>npt_harian</b><br/>granular per tanggal per kategori"]
    SUM["<b>monthly_summary</b><br/>per rig per bulan<br/><small>Reliability · Availability · Utilization · Revenue</small>"]

    LOG -->|recalcParentWell| PAR
    LOG -->|recalcParentWell| DT
    LOG -->|syncRigDateToNpt| NPT
    PAR -->|hitungDanSimpan| SUM
    NPT -->|hitungDanSimpan| SUM

    style LOG fill:#312e81,stroke:#6366f1,stroke-width:2px,color:#f1f5f9
    style PAR fill:#4c1d95,stroke:#8b5cf6,stroke-width:2px,color:#f1f5f9
    style DT fill:#4c1d95,stroke:#8b5cf6,stroke-width:2px,color:#f1f5f9
    style NPT fill:#4c1d95,stroke:#8b5cf6,stroke-width:2px,color:#f1f5f9
    style SUM fill:#166534,stroke:#22c55e,stroke-width:2px,color:#f1f5f9
```

### Urutan Simpan Log — Wajib Berurutan

```mermaid
sequenceDiagram
    autonumber
    participant U as User
    participant C as DailyReport Controller
    participant M as Model
    participant S as MonthlySummaryModel

    U->>C: POST /daily-report/simpan-log
    C->>C: Validasi 24 jam (klien + server)
    C->>C: Validasi lampiran wajib
    C->>M: INSERT / UPDATE daily_report_log
    C->>M: recalcParentWell()
    C->>M: syncRigDateToNpt()
    C->>S: hitungDanSimpan()
    C->>M: ActivityLogModel::record()
    C-->>U: Redirect + notifikasi
```

> [!WARNING]
> Melewati satu langkah membuat angka KPI tidak konsisten dan sulit dilacak. Semua rumus KPI **hanya** ada di `MonthlySummaryModel::hitungDanSimpan()` — tidak boleh diduplikasi di controller.

---

## Rumus KPI

Basis jam:

```math
\text{total\_jam} = \text{jam terlapor} \quad(\text{fallback: hari} \times 24)
```

`total_jam` sengaja **tidak** memasukkan `yearly_jam` — jam perawatan tahunan tidak boleh menggeser revenue maupun target.

<table>
<tr><th>KPI</th><th>Rumus</th></tr>
<tr><td><b>Reliability</b></td><td><code>(total_jam − unpaid) / total_jam</code></td></tr>
<tr><td><b>Availability</b></td><td><code>(total_jam − (unpaid + schedule_mtc)) / total_jam</code></td></tr>
<tr><td><b>Utilization</b></td><td><code>(ops + miru) / total_jam</code></td></tr>
<tr><td><b>Cycle</b></td><td><code>(total_jam − (well − 1)) / well</code></td></tr>
</table>

**Revenue**

```math
\text{Target} = ODR \times \frac{total\_jam}{24} \times rasio\_target
```

Rasio target default **92%** — naik jadi **94%** untuk BMS-10, 11, 15, 17, 18 s.d. 21.

```math
\text{Aktual} = \sum (\text{jam} \times \text{bobot})
```

| Komponen | Bobot |
|---|---|
| OPS | `1.00` |
| MIRU | `0.75` |
| SBWC rain / road | `0.75` |
| SBWC lainnya | `0.65` |
| UNPAID | `0.00` |

Bobot tersimpan di `master_bobot` dengan versioning per tanggal 15, sehingga perubahan tarif tidak merusak laporan historis.

### Aturan Emas 24 Jam

```math
\text{Unpaid} = \max(0,\ 24 - \text{Paid} - \text{Yearly})
```

| Komponen | Berbayar? | Pakai kuota 24 jam? |
|---|:---:|:---:|
| MIRU · OPS · SBWC | ✅ | ✅ |
| **YEARLY** (MTC) | ❌ Rp 0 | ✅ |
| UNPAID | ❌ | ✅ *(sisa otomatis)* |

---

## Quick Start

```bash
# 1. Dependensi
composer install

# 2. Database
mysql -u root -p -e "CREATE DATABASE simor_bms CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;"

# 3. Struktur tabel
php spark migrate

# 4. Environment
cp env.example .env      # Windows: copy env.example .env
#    → sesuaikan app.baseURL dan kredensial database

# 5. Jalankan
php spark serve --port 8080
```

Buka **http://localhost:8080** · login `admin` / `admin123`

> [!IMPORTANT]
> Document root web server **wajib** diarahkan ke folder `public/`, bukan root proyek. Lihat [README lengkap](README_FULL.md) untuk konfigurasi VirtualHost.

---

## Modul Yearly MTC

> Perawatan tahunan rig: alat berhenti terjadwal. Jamnya dicatat, **tidak ditagihkan** ke klien, dan **tidak dihitung sebagai kerugian**.

Modul ini contoh nyata bagaimana aturan bisnis diterjemahkan ke kode tanpa merusak data historis.

<table>
<tr><th>Skenario</th><th>Paid</th><th>Yearly</th><th>Unpaid</th><th>Billing</th></tr>
<tr><td>24 jam YEARLY</td><td>0,00</td><td>24,00</td><td>0,00</td><td align="right"><b>Rp 0</b></td></tr>
<tr><td>12 jam OPS + 12 jam YEARLY</td><td>12,00</td><td>12,00</td><td>0,00</td><td align="right">12 jam × tarif</td></tr>
<tr><td>12 jam OPS + 6 jam YEARLY + 6 jam BD</td><td>12,00</td><td>6,00</td><td>6,00</td><td align="right">12 jam × tarif</td></tr>
<tr><td>Dijadwalkan MTC, 0 jam terlapor</td><td>0,00</td><td>0,00</td><td>0,00</td><td align="right"><b>Rp 0</b></td></tr>
</table>

**Keputusan desain:**

- `YEARLY` bukan kategori `kategori_downtime` — murni field jam di level log (`yearly_jam`), sehingga **mustahil** masuk perhitungan downtime.
- Sengaja **tidak** menyentuh `npt_harian`, jadi tidak akan pernah mencemari `UNPAID` atau SBWC.
- Migrasi non-destruktif + backfill dari log lama. Data 2026 yang sudah ada tidak tersentuh.
- Tema ungu `#7030A0` konsisten di seluruh UI dan export.

---

## Struktur Proyek

```text
SIMOR-BMS/
│
├── app/
│   ├── Controllers/          18 controller · 9.133 baris
│   ├── Models/               21 model · 3.273 baris
│   ├── Views/                56 view · 25.601 baris
│   ├── Database/
│   │   ├── Migrations/       18 migrasi
│   │   └── Seeds/
│   ├── Filters/              4 filter keamanan
│   ├── Libraries/            NptRekapExportService
│   └── Config/               Route, filter, DB
│
├── public/                   ⚠ document root ke sini
├── tests/unit/               13 test · 38 assertion
├── writable/                 cache · logs · session · uploads
│
├── AGENTS.md                 peta alur sistem ← mulai dari sini
├── PRD_SIMOR_BMS.md          kebutuhan produk lengkap
└── spark                     CLI CodeIgniter
```

### Controller Inti

<table>
<tr><th>Controller</th><th>Tanggung Jawab</th></tr>
<tr><td><code>DailyReport</code></td><td>Sumur, log harian, lampiran, rekalkulasi agregat</td></tr>
<tr><td><code>Npt</code></td><td>Grid NPT 4 tab, edit, sinkron balik ke log</td></tr>
<tr><td><code>MonthlyReport</code></td><td>Tabel rekap bulanan, RAU setting</td></tr>
<tr><td><code>RekapTahunan</code></td><td>Rekap 12 bulan + rekap NPT tahunan</td></tr>
<tr><td><code>MasterKontrak</code></td><td>Kontrak, ODR, bobot, work order, pipeline, revenue</td></tr>
<tr><td><code>Export</code></td><td>8 jenis ekspor Excel</td></tr>
<tr><td><code>InvoicingExport</code></td><td>Paket invoicing komersial</td></tr>
</table>

### Model Kunci

<table>
<tr><th>Model</th><th>Peran</th></tr>
<tr><td><code>MonthlySummaryModel</code></td><td>🔴 <b>Satu-satunya</b> tempat rumus KPI hidup</td></tr>
<tr><td><code>NptModel</code></td><td>Sinkronisasi dua arah NPT ↔ log harian</td></tr>
<tr><td><code>DailyReportDtModel</code></td><td>Agregat jam per sumur per kategori</td></tr>
<tr><td><code>KontrakModel</code> / <code>KontrakRigModel</code></td><td>Kontrak + ODR, sinkron ke semua modul</td></tr>
<tr><td><code>BobotModel</code></td><td>Bobot SBWC dengan versioning per tanggal</td></tr>
<tr><td><code>ContractWorkOrderModel</code></td><td>Work order + revenue WO</td></tr>
</table>

---

## Testing

```bash
# Seluruh test
php vendor/bin/phpunit tests/unit

# Satu file
php vendor/bin/phpunit tests/unit/YearlyMaintenanceBillingTest.php
```

<table>
<tr><th>File</th><th>Cakupan</th></tr>
<tr><td><code>YearlyMaintenanceBillingTest</code></td><td>4 skenario billing MTC + invariant <code>Unpaid = max(0, 24 − Paid − Yearly)</code></td></tr>
<tr><td><code>ContractWorkOrderTest</code></td><td>Logika work order &amp; lump sum</td></tr>
<tr><td><code>HealthTest</code></td><td>Bootstrap aplikasi</td></tr>
</table>

<div align="center">

**13 test · 38 assertion · semua lulus** ✅

</div>

> PHPUnit keluar dengan kode 1 + pesan *"No code coverage driver available"* bila Xdebug/PCOV tidak terpasang. Ini **bukan** kegagalan test.

---

## Dokumentasi

| Dokumen | Isi |
|---|---|
| **[README lengkap](README_FULL.md)** | Panduan instalasi detail, konfigurasi, route, troubleshooting |
| **[AGENTS.md](AGENTS.md)** | Peta alur sistem ringkas — **baca ini dulu** sebelum menyentuh kode |
| **[PRD_SIMOR_BMS.md](PRD_SIMOR_BMS.md)** | Kebutuhan produk, aturan 24 jam, definisi SBWC/UNPAID |

### Konvensi Pengembangan

- Semua route dalam grup `auth` — kecuali `/login`
- Form POST wajib `csrf_field()`
- Output wajib `esc()`
- Audit setiap perubahan lewat `ActivityLogModel::record()`
- KPI **hanya** di `MonthlySummaryModel`
- Bulan < 9/2026 = arsip statis, dilindungi guard di `hitungDanSimpan`

---

## Roadmap

- [x] Yearly Maintenance (MTC) billing non-billable
- [x] Bobot SBWC dengan versioning historis
- [x] Work Order + pipeline invoice 7 tahap
- [x] Export paket lengkap `bundle-all`
- [ ] REST API untuk aplikasi lapangan
- [ ] Dashboard mobile-first
- [ ] Notifikasi otomatis bila log belum lengkap

---

<div align="center">

**PT Besmindo Mandiri Sejahtera**

SIMOR BMS · 2026

<br>

<sub>Dibangun dengan CodeIgniter 4 · Dilindungi MIT License</sub>

</div>
