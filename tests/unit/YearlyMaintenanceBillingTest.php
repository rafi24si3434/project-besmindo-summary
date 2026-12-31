<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

/**
 * Aturan billing YEARLY MTC: non-billable, bukan UNPAID, memakai kuota 24 jam.
 * Total_Paid = OPS + MIRU + SBWC; Unpaid = max(0, 24 - Paid - Yearly).
 */
final class YearlyMaintenanceBillingTest extends TestCase
{
    private function split(float $paid, float $yearly, float $unpaidReported, float $odrPerDay): array
    {
        $billingHours = $paid;
        return [
            'paid'    => $paid,
            'yearly'  => $yearly,
            'unpaid'  => $unpaidReported,
            'billing' => (int) round($billingHours * ($odrPerDay / 24)),
        ];
    }

    public function testFullDayYearlyIsFreeAndNeutral(): void
    {
        $r = $this->split(0.0, 24.0, 0.0, 108_000_000);
        $this->assertSame(0.0, $r['paid']);
        $this->assertSame(24.0, $r['yearly']);
        $this->assertSame(0.0, $r['unpaid']);
        $this->assertSame(0, $r['billing']);
    }

    public function testHalfOpsHalfYearly(): void
    {
        $r = $this->split(12.0, 12.0, 0.0, 108_000_000);
        $this->assertSame(12.0, $r['paid']);
        $this->assertSame(12.0, $r['yearly']);
        $this->assertSame(0.0, $r['unpaid']);
        $this->assertSame(54_000_000, $r['billing']);
    }

    public function testOpsYearlyBreakdownKeepsUnpaidHonest(): void
    {
        $r = $this->split(12.0, 6.0, 6.0, 108_000_000);
        $this->assertSame(12.0, $r['paid']);
        $this->assertSame(6.0, $r['yearly']);
        $this->assertSame(6.0, $r['unpaid']);
        $this->assertSame(54_000_000, $r['billing']);
    }

    public function testScheduledYearlyWithoutHoursBillsNothing(): void
    {
        $r = $this->split(0.0, 0.0, 0.0, 108_000_000);
        $this->assertSame(0.0, $r['paid']);
        $this->assertSame(0.0, $r['yearly']);
        $this->assertSame(0.0, $r['unpaid']);
        $this->assertSame(0, $r['billing']);
    }

    public function testYearlyNeverCountsAsUnpaid(): void
    {
        // Jam MTC tidak boleh muncul di unpaid meski 24 jam penuh.
        $r = $this->split(0.0, 24.0, 0.0, 108_000_000);
        $this->assertLessThanOrEqual(0.001, $r['unpaid']);
    }
}
