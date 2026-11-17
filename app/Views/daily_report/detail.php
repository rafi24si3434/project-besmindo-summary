<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="ui-screen ui-screen--operations space-y-5 pb-16">

    <!-- ═══ 1. COMPONENT: HEADER & IDENTITAS PEKERJAAN SUMUR ═══════════════ -->
    <?= $this->include('daily_report/components/_detail_header') ?>

    <!-- ═══ 2. COMPONENT: 3 PILAR RAU, SCHEDULE MTC & EFISIENSI WAKTU ═════ -->
    <?= $this->include('daily_report/components/_detail_rau_kpi') ?>

    <!-- ═══ 3. COMPONENT: DISTRIBUSI PORSI JAM & REVENUE KOMERSIAL ═════════ -->
    <?= $this->include('daily_report/components/_detail_breakdown_jam_revenue') ?>

    <!-- ═══ 4. COMPONENT: KRONOLOGI LOG HARIAN, REMARKS & LAMPIRAN ═════════ -->
    <?= $this->include('daily_report/components/_detail_log_timeline') ?>

</div>
<?= $this->endSection() ?>
