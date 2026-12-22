# SIMOR BMS — Peta Alur Sistem

Referensi kerja. Detail lengkap: `PRD_SIMOR_BMS.md`.

## Stack
CI4 / PHP 8, MySQL `simor_bms`, Tailwind + Alpine + Chart.js, PhpSpreadsheet. Dev: `http://localhost:8080`.

## Alur Inti (rantai data)
```
NPT (read-only) ←→ daily_report_log → daily_report (agregat) + daily_report_dt
                        ↓
                   npt_harian  (per kategori, granular per tanggal)
                        ↓
              monthly_summary (hitungDanSimpan) → Dashboard / Monthly / Rekap / Export
```

### 1. Daily Report — STEP 1 (well job)
`/daily-report/{rig}/{bulan}/{tahun}` → `DailyReport::grid`
- Daftar sumur + KPI (MIRU, OPS, DT, ODR).
- Tambah sumur: `tambah` / quick AJAX `simpanSumurCepat` → `daily_report`.
- ODR diambil dari Kontrak Sah (`KontrakModel::getKontrakSahByRigAndDate` tgl 15), fallback `rigs.odr`.

### 2. Log Harian — STEP 2 (sumber kebenaran)
`/daily-report/log-harian/{rig}/{b}/{t}` → `DailyReport::logHarian`, simpan `simpanLog`
- Validasi 24-Hour Balance (klien JS + server: total ≤ 24, plus cek sumur lain di tanggal sama).
- **Wajib upload file laporan per tanggal** (`writable/uploads/report_well`).
- `tanggal_selesai` sumur auto-extend bila log melewati.
- YEARLY MAINTENANCE: lokasi dipaksa YARD BMS (id 1333); lewat `target_hari_yearly`/`tanggal_selesai_jadwal` → MIRU+OPS dipindah ke `dt_rig` (UNPAID 0%).
- Setelah insert/update log:
  1. `recalcParentWell()` — re-agregat MIRU/OPS/DT + rebuild `daily_report_dt` per kategori.
  2. `syncRigDateToNpt()` — gabung semua sumur di rig+tanggal → `NptModel::syncFromDailyLog()` → `upsertNpt()` (jam 0 auto-hapus).
  3. `MonthlySummaryModel::hitungDanSimpan()`.
  4. `ActivityLogModel::record()`.

### 3. NPT
`/npt/{rig}/{b}/{t}?tab=harian|bulanan|tahunan|chrono` → `Npt::grid`
- Tab harian kini read-only analisa; edit lewat `Npt::simpan` (payload JSON `payload_json` agar lolos max_input_vars).
- Simpan NPT → `syncNptBackToDaily()` balik ke `daily_report_log` + `daily_report_dt` + parent → recalc monthly.
- Mapping kategori ID ↔ kolom log: 1 dt_rig, 2 dt_tool, 3 rain, 4 dry_road, 5 dry_pad, 6 daylight, 8 phr_well, 10 3rd_party, 11 trans, 12 foam, 13 phr_op, 14 ce_pe, 15 shutdown.
- JSON `writable/rekap_npt_2026.json` = 2.113 events historis (dipakai Dashboard line chart + tab kronologis).

### 4. Monthly Summary (satu-satunya tempat formula KPI)
`MonthlySummaryModel::hitungDanSimpan($rig, $bulan, $tahun)`
- `total_jam` = jam terlapor; fallback `hari × 24`.
- Reliability = (total_jam − unpaid)/total_jam · Availability = (total_jam − (unpaid + schedule_mtc))/total_jam · Utilization = (OPS+MIRU)/total_jam · Cycle = (total_jam − (well−1))/well.
- ODR: Kontrak Sah > `rigs.odr`. Bobot dari `BobotModel::getBobotForDate(tgl 15)` — historical versioning.
- Revenue target = ODR × (total_jam/24) × rasio target (92% default, 94% untuk BMS10/11/15/17/18–21).
- Revenue actual = OPS×1.0 + MIRU×0.75 + SBWC-rain/road×0.75 + SBWC-other×0.65 (dari `master_bobot`).
- Guard: bulan < 9 2026 = arsip statis, tidak ditimpa bila tidak ada data.
- Dipanggil ulang otomatis saat: simpan log, simpan NPT, ubah ODR (`KontrakRigModel::syncOdrKeSemuaModul`), update bobot.

### 5. Pelaporan
- `Dashboard::index` — KPI cards + Chart.js; hitung hanya rig yang belum punya row summary.
- `MonthlyReport::view` — tabel 18 rig, grand total + rata-rata, revenue ODR + revenue WO (`ContractWorkOrderModel::getMonthlyRevenueByRig`).
- `RekapTahunan::view` / `viewRig` — 12 bulan × rig; generate bila kosong.
- `RekapTahunan::npt` → redirect ke `/npt?tab=tahunan|chrono`.

### 6. Kontrak & Komersial
`/master-kontrak` (`MasterKontrak::index`, tab via `?tab=`)
- Tabel: `kontrak` (induk, punya `is_archived`), `kontrak_rig` (pivot ODR per rig), `kontrak_history` (audit perubahan), `master_bobot` (11 SBWC + 2 UNPAID).
- Anti-bentrok: `KontrakModel::cekJadwalBentrokRig()` saat simpan kontrak.
- `syncOdrKeSemuaModul()` update `rigs.odr` + `kontrak_rig.odr` + history + recalc 12 bulan × 2 tahun.
- Tab komersial: Contract Value (baseline `kontrak_baseline_invoicing`), Pipeline 7 tahap (`invoice_pipeline`), Revenue bulanan 6 periode (`invoice_revenue_monthly`), Prov. Sum / Work Order.
- Work Order (`contract_work_orders`): child contract. Validasi induk aktif + rig terpasang + tanggal di dalam kontrak. `daily_lump_sum` hitung qty dari rentang tanggal; `actual_usage` input manual. Kirim ke pipeline → `sendToPipeline()`. Selesai → `completeWorkOrder()` (BAST + audit lock).
- Export invoicing: `InvoicingExport::download` → `InvoicingExcelExportService` (sheet: contract_value, revenue, pipeline, prov_sum).

### 7. Export Excel
`/export/*` → `Export.php` (141 KB). Header navy `#002060`, UNPAID merah, total kuning, rata-rata gold. `bundle-all/{b}/{t}` = paket lengkap.

### 8. Import
`/import` → `Import::proses`: auto-detect format sheet (monthly report, NPT all rig, rekap NPT tahunan, daily report multi-month, NPT per rig).

## Konvensi
- Filter `auth` untuk semua route dalam group; `SecurityFirewall`, `RateLimiter`, `SecurityHeaders` global.
- Session: idle timeout 2 jam, rotasi ID 30 menit, UA fingerprint binding.
- Semua POST pakai `csrf_field()`; output pakai `esc()`.
- View besar: `log_harian.php` 215 KB, `monthly_report/view.php` 162 KB — edit hati-hati.
- Audit: `ActivityLogModel::record($modul, $action, $deskripsi, $rigId)`.

## Jebakan
- Jangan hitung KPI di controller — selalu lewat `MonthlySummaryModel`.
- Jangan menulis langsung ke `npt_harian`/`daily_report_log` tanpa memanggil sync + recalc.
- `daily_report_dt` = agregat per sumur (dibangun ulang `recalcParentWell`); `npt_harian` = granular per tanggal.
- Sumur tanpa log = fallback `syncFromDailyReportSummary`.
- Bulan < 9/2026 bersifat arsip statis.

## Perintah
```
C:\xampp\php\php.exe spark migrate
C:\xampp\php\php.exe spark serve
vendor\bin\phpunit
```
MySQL lokal sering mati: `C:\xampp\mysql\bin\mysqld` dulu.
