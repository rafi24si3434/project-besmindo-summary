<?php

namespace Tests\Unit;

use CodeIgniter\Test\CIUnitTestCase;
use App\Models\ContractWorkOrderModel;
use App\Models\MonthlyReport;

/**
 * @internal
 */
final class ContractWorkOrderTest extends CIUnitTestCase
{
    protected ContractWorkOrderModel $model;
    protected $db;

    protected function setUp(): void
    {
        parent::setUp();
        $this->db = \Config\Database::connect('default');
        $this->model = new ContractWorkOrderModel($this->db);
    }

    /**
     * Test 1: Kalkulasi skema Daily Lump Sum (selisih hari inklusif x tarif)
     * Contoh: 01 Nov s/d 15 Nov = 15 hari * Rp 4.350.000 = Rp 65.250.000
     */
    public function testDailyLumpSumCalculation(): void
    {
        $startDate = '2026-11-01';
        $endDate   = '2026-11-15';
        $unitRate  = 4350000.00;

        $calc = $this->model->calculateQtyAndTotal(
            ContractWorkOrderModel::CHARGE_DAILY_LUMP_SUM,
            $unitRate,
            $startDate,
            $endDate
        );

        $this->assertEquals(15.0, $calc['qty_days']);
        $this->assertEquals(65250000.00, $calc['total_value']);
    }

    /**
     * Test 2: Kalkulasi skema Actual Usage (manual qty x tarif)
     * Contoh: 3.5 hari * Rp 2.000.000 = Rp 7.000.000
     */
    public function testActualUsageCalculation(): void
    {
        $startDate = '2026-11-01';
        $endDate   = '2026-11-10';
        $unitRate  = 2000000.00;
        $qtyManual = 3.5;

        $calc = $this->model->calculateQtyAndTotal(
            ContractWorkOrderModel::CHARGE_ACTUAL_USAGE,
            $unitRate,
            $startDate,
            $endDate,
            $qtyManual
        );

        $this->assertEquals(3.5, $calc['qty_days']);
        $this->assertEquals(7000000.00, $calc['total_value']);
    }

    /**
     * Test 3: Validasi Master Contract Boundaries & Active Status
     */
    public function testValidateMasterContractRules(): void
    {
        $db = $this->db;
        $activeContract = $db->table('kontrak')
            ->where('is_archived', 0)
            ->where('status !=', 'Ditutup')
            ->get()->getRowArray();

        if ($activeContract) {
            $cId = (int)$activeContract['id'];
            $kr = $db->table('kontrak_rig')->where('kontrak_id', $cId)->get()->getRowArray();

            if ($kr) {
                $rId = (int)$kr['rig_id'];

                // 3a. Valid case (within contract range)
                $sDate = $activeContract['tanggal_mulai'];
                $eDate = date('Y-m-d', min(strtotime($activeContract['tanggal_selesai']), strtotime($sDate . ' + 10 days')));
                
                $res = $this->model->validateMasterContract($cId, $rId, $sDate, $eDate);
                $this->assertTrue($res['valid'], 'Valid contract & rig should pass validation');

                // 3b. Invalid date range (start > end)
                $resInvalidDate = $this->model->validateMasterContract($cId, $rId, '2026-12-10', '2026-12-01');
                $this->assertFalse($resInvalidDate['valid'], 'start_date > end_date should fail');

                // 3c. Unassigned rig test
                $unassignedRig = $db->table('rigs')
                    ->whereNotIn('id', array_column($db->table('kontrak_rig')->where('kontrak_id', $cId)->get()->getResultArray(), 'rig_id'))
                    ->get()->getRowArray();

                if ($unassignedRig) {
                    $resRig = $this->model->validateMasterContract($cId, (int)$unassignedRig['id'], $sDate, $eDate);
                    $this->assertFalse($resRig['valid'], 'Unassigned rig must be rejected');
                }
            }
        }
    }

    /**
     * Test 4: Budget Impact & Over-Budget Alert Calculation
     */
    public function testBudgetImpactCalculation(): void
    {
        $db = $this->db;
        $activeContract = $db->table('kontrak')
            ->where('is_archived', 0)
            ->where('prov_sum_value >', 0)
            ->get()->getRowArray();

        if ($activeContract) {
            $cId = (int)$activeContract['id'];
            $pagu = (float)$activeContract['prov_sum_value'];

            // Normal amount under budget
            $safeAmount = 1000000.00;
            $impactSafe = $this->model->checkBudgetImpact($cId, $safeAmount);
            $this->assertIsArray($impactSafe);
            $this->assertFalse($impactSafe['is_over_budget'], 'Safe amount should not be over budget');

            // Astronomical amount exceeding pagu
            $crazyAmount = $pagu * 2 + 1000000000.00;
            $impactOver = $this->model->checkBudgetImpact($cId, $crazyAmount);
            $this->assertTrue($impactOver['is_over_budget'], 'Astronomical amount should flag over budget');
            $this->assertGreaterThan(0, $impactOver['over_amount']);
        }
    }

    /**
     * Test 5: Audit Lock: Completed WO or Archived Contract is Read-Only
     */
    public function testAuditLockBehavior(): void
    {
        $db = $this->db;
        $completedWo = $db->table('contract_work_orders')
            ->where('status', ContractWorkOrderModel::STATUS_COMPLETED)
            ->get()->getRowArray();

        if ($completedWo) {
            $lock = $this->model->canEditOrDelete((int)$completedWo['id']);
            $this->assertFalse($lock['allowed'], 'Completed (BAST) WO must be locked from edit or delete');
            $this->assertStringContainsString('Audit Lock', $lock['reason']);
        }
    }

    /**
     * Test 6: Pipeline Invoicing Integration
     */
    public function testSendToPipelineWorkflow(): void
    {
        $db = $this->db;
        $activeWo = $db->table('contract_work_orders')
            ->where('status', ContractWorkOrderModel::STATUS_ACTIVE)
            ->get()->getRowArray();

        if ($activeWo) {
            $woId = (int)$activeWo['id'];
            $res = $this->model->sendToPipeline($woId);
            $this->assertContains($res['status'], ['success', 'info']);

            $pipelineRow = $db->table('invoice_pipeline')
                ->where('wo_id', $woId)
                ->get()->getRowArray();

            $this->assertNotNull($pipelineRow, 'Pipeline record should exist for this WO');
            $this->assertEquals('Provisional Sum / WO', $pipelineRow['item_type']);
            $this->assertEquals((float)$activeWo['total_value'], (float)$pipelineRow['nominal']);
        }
    }
}
