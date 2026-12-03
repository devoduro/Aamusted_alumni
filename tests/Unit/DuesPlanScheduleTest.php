<?php

namespace Tests\Unit;

use App\Models\DuesPlan;
use Illuminate\Support\Carbon;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/** Pure date logic: no framework, no database. */
class DuesPlanScheduleTest extends TestCase
{
    public static function frequencies(): array
    {
        return [
            'monthly adds 1 month' => ['monthly', '2026-12-05', '2027-01-05'],
            'quarterly adds 3 months' => ['quarterly', '2026-12-05', '2027-03-05'],
            'every 6 months' => ['biannual', '2026-12-05', '2027-06-05'],
            'annual adds 12 months' => ['annual', '2026-12-05', '2027-12-05'],
            'month end does not overflow (31 Jan -> 28 Feb)' => ['monthly', '2027-01-31', '2027-02-28'],
            'leap year month end' => ['monthly', '2028-01-31', '2028-02-29'],
        ];
    }

    #[DataProvider('frequencies')]
    public function test_next_send_date_follows_the_reminder_frequency(string $frequency, string $from, string $expected): void
    {
        $plan = new DuesPlan(['reminder_frequency' => $frequency]);

        $this->assertSame($expected, $plan->followingSendDate(Carbon::parse($from))->toDateString());
    }

    public function test_every_admin_selectable_frequency_has_a_schedule(): void
    {
        foreach (array_keys(DuesPlan::FREQUENCIES) as $key) {
            $this->assertGreaterThan(0, (new DuesPlan(['reminder_frequency' => $key]))->monthsBetweenSends(), $key);
        }
    }

    public function test_period_label_matches_the_billing_cycle(): void
    {
        $at = Carbon::parse('2026-12-09');

        $this->assertSame('December 2026', (new DuesPlan(['cycle' => 'monthly']))->periodLabel($at));
        $this->assertSame('2026', (new DuesPlan(['cycle' => 'yearly']))->periodLabel($at));
    }
}
