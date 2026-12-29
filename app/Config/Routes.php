<?php

use CodeIgniter\Router\RouteCollection;

/**
 * SIMOR - Sistem Informasi Manajemen Operasi Rig BMS
 * Routes Configuration
 */

/** @var RouteCollection $routes */

// ============================================================
// AUTH ROUTES
// ============================================================
$routes->get('login', 'Auth::index');
$routes->post('login', 'Auth::login');
$routes->get('logout', 'Auth::logout');

// ============================================================
// PROTECTED ROUTES (require login)
// ============================================================
$routes->group('', ['filter' => 'auth'], function ($routes) {

    // Dashboard
    $routes->get('/', 'Dashboard::index');
    $routes->get('dashboard', 'Dashboard::index');

    // Keamanan Akun & Ubah Password
    $routes->get('akun/password', 'Auth::ubahPassword');
    $routes->post('akun/password', 'Auth::simpanPassword');

    // ---- MASTER DATA ----
    $routes->group('master', function ($routes) {
        $routes->get('/', 'Master::index');

        // Rig
        $routes->get('rig', 'Master\Rig::index');
        $routes->get('rig/tambah', 'Master\Rig::tambah');
        $routes->post('rig/simpan', 'Master\Rig::simpan');
        $routes->get('rig/edit/(:num)', 'Master\Rig::edit/$1');
        $routes->post('rig/update/(:num)', 'Master\Rig::update/$1');
        $routes->post('rig/hapus/(:num)', 'Master\Rig::hapus/$1');

        // Kategori Downtime
        $routes->get('kategori', 'Master\KategoriDowntime::index');
        $routes->get('kategori/tambah', 'Master\KategoriDowntime::tambah');
        $routes->post('kategori/simpan', 'Master\KategoriDowntime::simpan');
        $routes->get('kategori/edit/(:num)', 'Master\KategoriDowntime::edit/$1');
        $routes->post('kategori/update/(:num)', 'Master\KategoriDowntime::update/$1');
        $routes->post('kategori/hapus/(:num)', 'Master\KategoriDowntime::hapus/$1');

        // Third Party
        $routes->get('third-party', 'Master\ThirdParty::index');
        $routes->get('third-party/tambah', 'Master\ThirdParty::tambah');
        $routes->post('third-party/simpan', 'Master\ThirdParty::simpan');
        $routes->get('third-party/edit/(:num)', 'Master\ThirdParty::edit/$1');
        $routes->post('third-party/update/(:num)', 'Master\ThirdParty::update/$1');
        $routes->post('third-party/hapus/(:num)', 'Master\ThirdParty::hapus/$1');

        // Lokasi / Sumur
        $routes->get('lokasi', 'Master\Lokasi::index');
        $routes->get('lokasi/tambah', 'Master\Lokasi::tambah');
        $routes->post('lokasi/simpan', 'Master\Lokasi::simpan');
        $routes->get('lokasi/edit/(:num)', 'Master\Lokasi::edit/$1');
        $routes->post('lokasi/update/(:num)', 'Master\Lokasi::update/$1');
        $routes->post('lokasi/hapus/(:num)', 'Master\Lokasi::hapus/$1');
    });

    // ---- MANAJEMEN KONTRAK RIG & SINKRONISASI ODR ----
    $routes->group('master-kontrak', function ($routes) {
        $routes->get('/', 'MasterKontrak::index');
        $routes->post('simpan', 'MasterKontrak::simpan');
        $routes->post('update/(:num)', 'MasterKontrak::updateKontrak/$1');
        $routes->post('perpanjang', 'MasterKontrak::perpanjang');
        $routes->post('update-odr', 'MasterKontrak::updateOdr');
        $routes->post('pasang-rig', 'MasterKontrak::pasangRig');
        $routes->post('lepas-rig', 'MasterKontrak::lepasRig');
        $routes->post('hapus/(:num)', 'MasterKontrak::hapus/$1');
        $routes->get('detail/(:num)', 'MasterKontrak::getDetailAjax/$1');
        $routes->post('arsipkan/(:num)', 'MasterKontrak::arsipkan/$1');
        $routes->post('pulihkan/(:num)', 'MasterKontrak::pulihkan/$1');
        $routes->get('audit-detail/(:num)', 'MasterKontrak::getAuditDetailAjax/$1');
        $routes->get('bobot', 'MasterKontrak::bobot');
        $routes->post('bobot/update', 'MasterKontrak::updateBobot');
        $routes->post('bobot/reset', 'MasterKontrak::resetBobot');
        $routes->post('bobot/simulasi', 'MasterKontrak::ajaxSimulasiBobot');
        $routes->get('export-invoicing', 'InvoicingExport::download');
        $routes->get('export-invoicing/(:num)/(:num)', 'InvoicingExport::download/$1/$2');

        // Work Order (SPK Tambahan - Child Contract)
        $routes->get('contract-rigs/(:num)', 'MasterKontrak::ajaxGetContractRigs/$1');
        $routes->post('wo/simpan', 'MasterKontrak::simpanWorkOrder');
        $routes->post('wo/check-budget', 'MasterKontrak::ajaxCheckBudgetImpact');
        $routes->get('wo/detail/(:num)', 'MasterKontrak::getWorkOrderDetailAjax/$1');
        $routes->post('wo/selesaikan/(:num)', 'MasterKontrak::selesaikanWorkOrder/$1');
        $routes->post('wo/hapus/(:num)', 'MasterKontrak::hapusWorkOrder/$1');
        $routes->post('wo/kirim-pipeline/(:num)', 'MasterKontrak::kirimWorkOrderKePipeline/$1');
        $routes->get('wo/preview-spk/(:num)', 'MasterKontrak::previewSpk/$1');
        $routes->get('wo/download-spk/(:num)', 'MasterKontrak::downloadSpk/$1');
    });

    // ---- MODUL KOMERSIAL & MONITORING INVOICING (ACUAN EXCEL 2026) ----
    $routes->group('invoicing', function ($routes) {
        $routes->get('export', 'InvoicingExport::download');
        $routes->get('export/(:num)/(:num)', 'InvoicingExport::download/$1/$2');
        $routes->get('export/(:num)/(:num)/(:segment)', 'InvoicingExport::download/$1/$2/$3');
        $routes->get('export-info', 'InvoicingExport::info');

        $routes->post('pipeline/simpan', 'MasterKontrak::simpanPipeline');
        $routes->post('pipeline/advance/(:num)', 'MasterKontrak::advancePipelineStage/$1');
        $routes->post('pipeline/hapus/(:num)', 'MasterKontrak::hapusPipeline/$1');

        $routes->post('revenue/simpan', 'MasterKontrak::simpanRevenue');

        $routes->post('prov-sum/simpan', 'MasterKontrak::simpanProvSum');
        $routes->post('prov-sum/hapus/(:num)', 'MasterKontrak::hapusProvSum/$1');
    });

    // ---- NPT HARIAN ----
    $routes->group('npt', function ($routes) {
        $routes->get('/', 'Npt::index');
        $routes->get('(:num)/(:num)/(:num)', 'Npt::grid/$1/$2/$3');           // rig_id/bulan/tahun
        $routes->get('(:num)/(:num)', 'Npt::grid/$1/$2');                     // rig_id/bulan (auto default tahun)
        $routes->post('simpan', 'Npt::simpan');
        $routes->post('simpan-event', 'Npt::simpanEvent');
        $routes->post('hapus-event', 'Npt::hapusEvent');
        $routes->get('data/(:num)/(:num)/(:num)', 'Npt::getData/$1/$2/$3');   // AJAX
        $routes->get('get-rig-sheet/(:num)/(:num)/(:num)', 'Npt::ajaxRigSheet/$1/$2/$3'); // AJAX sheet rig
        $routes->get('get-rig-wells/(:num)/(:num)/(:num)', 'Npt::getRigWells/$1/$2/$3'); // AJAX detail sumur
        $routes->get('get-rig-wells/(:num)/(:num)', 'Npt::getRigWells/$1/$2');           // AJAX detail sumur (default tahun)
    });

    // ---- DAILY REPORT ----
    $routes->group('daily-report', function ($routes) {
        $routes->get('/', 'DailyReport::index');
        $routes->get('(:num)/(:num)/(:num)', 'DailyReport::grid/$1/$2/$3');   // rig_id/bulan/tahun
        $routes->get('tambah/(:num)/(:num)/(:num)', 'DailyReport::tambah/$1/$2/$3');
        $routes->post('simpan', 'DailyReport::simpan');
        $routes->post('simpan-sumur-cepat', 'DailyReport::simpanSumurCepat');
        $routes->get('log-harian', 'DailyReport::logHarianDefault');
        $routes->get('log-harian/(:num)/(:num)/(:num)', 'DailyReport::logHarian/$1/$2/$3');
        $routes->post('simpan-log', 'DailyReport::simpanLog');
        $routes->post('hapus-log/(:num)', 'DailyReport::hapusLog/$1');
        $routes->get('detail/(:segment)/(:segment)', 'DailyReport::detail/$1/$2');
        $routes->get('detail/(:num)', 'DailyReport::detail/$1');
        $routes->get('detail/(:segment)', 'DailyReport::detail/$1');   // mis. /detail/bms03 -> sumur terbaru rig tsb
        $routes->get('edit/(:num)', 'DailyReport::edit/$1');
        $routes->post('update/(:num)', 'DailyReport::update/$1');
        $routes->post('hapus/(:num)', 'DailyReport::hapus/$1');
        $routes->post('simpan-catatan', 'DailyReport::simpanCatatan');
        $routes->post('hapus-catatan', 'DailyReport::hapusCatatan');
        $routes->post('update-odr', 'DailyReport::updateOdr');
        $routes->post('complete/(:num)', 'DailyReport::completeJob/$1');
        $routes->get('download-lampiran/(:num)', 'DailyReport::downloadLampiran/$1');
        $routes->get('view-lampiran/(:num)', 'DailyReport::viewLampiran/$1');
        $routes->post('hapus-lampiran/(:num)', 'DailyReport::hapusLampiran/$1');
        $routes->get('download-lampiran-log/(:num)', 'DailyReport::downloadLampiranLog/$1');
        $routes->get('view-lampiran-log/(:num)', 'DailyReport::viewLampiranLog/$1');
        $routes->post('hapus-lampiran-log/(:num)', 'DailyReport::hapusLampiranLog/$1');
        $routes->post('upload-lampiran-log-ajax/(:num)', 'DailyReport::uploadLampiranLogAjax/$1');
        $routes->post('upload-lampiran-tanggal', 'DailyReport::uploadLampiranTanggal');
        $routes->post('tambah-hari/(:num)', 'DailyReport::tambahHari/$1');
        $routes->post('kurang-hari/(:num)', 'DailyReport::kurangHari/$1');
    });

    // ---- MONTHLY REPORT ----
    $routes->group('monthly-report', function ($routes) {
        $routes->get('/', 'MonthlyReport::index');
        $routes->get('(:num)/(:num)', 'MonthlyReport::view/$1/$2');            // bulan/tahun
        $routes->post('hitung', 'MonthlyReport::hitung');                      // recalculate
        $routes->post('update-rau-setting', 'MonthlyReport::updateRauSetting'); // dynamic target RAU
    });

    // ---- REKAP TAHUNAN ----
    $routes->group('rekap-tahunan', function ($routes) {
        $routes->get('/', 'RekapTahunan::index');
        $routes->get('npt', 'RekapTahunan::npt');
        $routes->get('npt/(:num)', 'RekapTahunan::npt/$1');                   // tahun
        $routes->post('npt/(:num)/sinkron', 'RekapTahunan::sinkronNpt/$1');   // rekalkulasi agregasi
        $routes->get('(:num)', 'RekapTahunan::view/$1');                       // tahun
        $routes->get('rig/(:num)/(:num)', 'RekapTahunan::viewRig/$1/$2');      // rig_id/tahun
    });

    // ---- EXPORT EXCEL ----
    $routes->group('export', function ($routes) {
        $routes->get('npt/(:num)/(:num)/(:num)', 'Export::npt/$1/$2/$3');              // rig_id/bulan/tahun
        $routes->get('npt-all/(:num)/(:num)', 'Export::nptAll/$1/$2');                 // bulan/tahun
        $routes->get('daily-report/(:num)/(:num)/(:num)', 'Export::dailyReport/$1/$2/$3');
        $routes->get('daily-report-all/(:num)/(:num)', 'Export::dailyReportAll/$1/$2');               // All Rigs in Bulan/Tahun
        $routes->get('monthly-report/(:num)/(:num)', 'Export::monthlyReport/$1/$2');
        $routes->get('rekap-tahunan/(:num)', 'Export::rekapTahunan/$1');
        $routes->get('rekap-npt-tahunan/(:num)', 'Export::rekapNptTahunan/$1');
        $routes->get('bundle-all/(:num)/(:num)', 'Export::bundleAll/$1/$2');                          // Complete All-in-One Package
    });

    // ---- AUDIT TRAIL / RIWAYAT AKTIVITAS ----
    $routes->get('audit-log', 'AuditLog::index');
});

// ---- PUBLIC PREVIEW ERROR PAGES (untuk inspeksi visual langsung) ----
$routes->group('errors/preview', function ($routes) {
    $routes->get('404', 'ErrorDemo::show404');
    $routes->get('500', 'ErrorDemo::show500');
    $routes->get('403', 'ErrorDemo::show403');
    $routes->get('400', 'ErrorDemo::show400');
});
