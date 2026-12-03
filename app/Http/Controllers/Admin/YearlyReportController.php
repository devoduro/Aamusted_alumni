<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Donation;
use App\Models\DuesInvoice;
use App\Models\FinanceTransaction;
use App\Models\Job;
use App\Models\JobApplication;
use App\Models\Member;
use App\Models\MemberPayment;
use App\Models\Mentorship;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/** One yearly report for admins: members, payments, finances and the indicators that summarise them. */
class YearlyReportController extends Controller
{
    public function index(Request $request)
    {
        $first = (int) (Member::min(DB::raw('YEAR(created_at)')) ?: now()->year);
        $year = (int) ($request->validate(['year' => ['nullable', 'integer', 'min:2000', 'max:' . (now()->year + 1)]])['year'] ?? now()->year);
        $prev = $year - 1;

        $members = $this->members($year, $prev);
        $payments = $this->payments($year, $prev);
        $finance = $this->finance($year, $prev);
        $engagement = $this->engagement($year, $prev);

        return view('admin.reports.yearly', [
            'year' => $year, 'prev' => $prev, 'years' => range(now()->year, min($first, $year)),
            'members' => $members, 'payments' => $payments, 'finance' => $finance, 'engagement' => $engagement,
            'kpis' => $this->kpis($year, $prev, $members, $payments, $finance, $engagement),
        ]);
    }

    private function monthly($query, string $dateCol, ?string $sumCol = null): array
    {
        $agg = $sumCol ? "SUM($sumCol)" : 'COUNT(*)';
        $rows = $query->selectRaw("MONTH($dateCol) m, $agg v")->groupBy('m')->pluck('v', 'm');

        return collect(range(1, 12))->map(fn ($m) => (float) ($rows[$m] ?? 0))->all();
    }

    private function members(int $year, int $prev): array
    {
        $registered = fn (int $y) => Member::whereYear('created_at', $y);
        $totalEnd = fn (int $y) => Member::whereYear('created_at', '<=', $y);
        $total = Member::count();

        return [
            'new' => $registered($year)->count(), 'new_prev' => $registered($prev)->count(),
            'verified_new' => $registered($year)->where('is_verified', true)->count(),
            'pending_now' => Member::where('is_verified', false)->count(),
            'total_end' => $totalEnd($year)->count(), 'total_end_prev' => $totalEnd($prev)->count(),
            'active' => Member::where('is_active', true)->count(), 'total' => $total,
            'with_email' => Member::whereNotNull('email')->where('email', '!=', '')->count(),
            'with_phone' => Member::whereNotNull('phone')->where('phone', '!=', '')->count(),
            'with_photo' => Member::whereNotNull('photo_path')->where('photo_path', '!=', '')->count(),
            'monthly' => $this->monthly($registered($year), 'created_at'),
            'by_year' => Member::selectRaw('YEAR(created_at) y, COUNT(*) n')->groupBy('y')->orderBy('y')->pluck('n', 'y')->all(),
            'by_faculty' => Member::whereNotNull('faculty')->where('faculty', '!=', '')->selectRaw('faculty, COUNT(*) n')->groupBy('faculty')->orderByDesc('n')->limit(8)->pluck('n', 'faculty')->all(),
            'by_chapter' => Member::whereNotNull('chapter')->where('chapter', '!=', '')->selectRaw('chapter, COUNT(*) n')->groupBy('chapter')->orderByDesc('n')->limit(8)->pluck('n', 'chapter')->all(),
            'by_grad' => Member::whereNotNull('graduation_year')->selectRaw('graduation_year g, COUNT(*) n')->groupBy('g')->orderByDesc('g')->limit(10)->pluck('n', 'g')->all(),
            'by_gender' => Member::whereNotNull('gender')->selectRaw('gender, COUNT(*) n')->groupBy('gender')->pluck('n', 'gender')->all(),
        ];
    }

    private function payments(int $year, int $prev): array
    {
        $paid = fn (int $y) => MemberPayment::where('status', 'confirmed')->whereYear('payment_date', $y);
        $dues = fn (int $y) => $paid($y)->where('payment_type', 'alumni_dues');
        $gifts = fn (int $y) => Donation::where('status', 'confirmed')->whereYear('donation_date', $y);
        $invoices = fn (int $y) => DuesInvoice::whereYear('created_at', $y)->where('status', '!=', 'cancelled');

        $issued = $invoices($year)->count();
        $settled = $invoices($year)->where('status', 'paid')->count();

        return [
            'dues' => (float) $dues($year)->sum('amount'), 'dues_prev' => (float) $dues($prev)->sum('amount'),
            'dues_count' => $dues($year)->count(),
            'dues_payers' => $dues($year)->distinct('member_id')->count('member_id'),
            'other' => (float) $paid($year)->where('payment_type', '!=', 'alumni_dues')->sum('amount'),
            'other_prev' => (float) $paid($prev)->where('payment_type', '!=', 'alumni_dues')->sum('amount'),
            'donations' => (float) $gifts($year)->sum('amount'), 'donations_prev' => (float) $gifts($prev)->sum('amount'),
            'donors' => $gifts($year)->whereNotNull('member_id')->distinct('member_id')->count('member_id'),
            'issued' => $issued, 'settled' => $settled,
            'outstanding' => (float) DuesInvoice::outstanding()->sum('amount'), 'outstanding_count' => DuesInvoice::outstanding()->count(),
            'monthly_dues' => $this->monthly($dues($year), 'payment_date', 'amount'),
            'monthly_other' => $this->monthly($paid($year)->where('payment_type', '!=', 'alumni_dues'), 'payment_date', 'amount'),
            'monthly_donations' => $this->monthly($gifts($year), 'donation_date', 'amount'),
            'by_method' => $paid($year)->selectRaw('payment_method, SUM(amount) t, COUNT(*) n')->groupBy('payment_method')->orderByDesc('t')->get()->all(),
            'by_type' => $paid($year)->selectRaw('payment_type, SUM(amount) t, COUNT(*) n')->groupBy('payment_type')->orderByDesc('t')->get()->all(),
            'by_plan' => DuesInvoice::where('status', 'paid')->whereYear('paid_at', $year)->join('dues_plans', 'dues_plans.id', '=', 'dues_invoices.dues_plan_id')
                ->selectRaw('dues_plans.name, SUM(dues_invoices.amount) t, COUNT(*) n')->groupBy('dues_plans.name')->orderByDesc('t')->get()->all(),
            'top_payers' => MemberPayment::where('member_payments.status', 'confirmed')->whereYear('member_payments.payment_date', $year)
                ->join('members', 'members.id', '=', 'member_payments.member_id')
                ->selectRaw("CONCAT(members.first_name,' ',members.last_name) name, SUM(member_payments.amount) t")->groupBy('members.id', 'name')->orderByDesc('t')->limit(5)->get()->all(),
        ];
    }

    private function finance(int $year, int $prev): array
    {
        $tx = fn (int $y, string $type) => FinanceTransaction::approved()->where('type', $type)->whereYear('transaction_date', $y);
        $income = (float) $tx($year, 'income')->sum('amount');
        $expense = (float) $tx($year, 'expense')->sum('amount');
        $byCat = fn (string $type) => FinanceTransaction::approved()->where('finance_transactions.type', $type)->whereYear('transaction_date', $year)
            ->join('finance_categories', 'finance_categories.id', '=', 'finance_transactions.category_id')
            ->selectRaw('finance_categories.name, SUM(finance_transactions.amount) t')->groupBy('finance_categories.name')->orderByDesc('t')->get()->all();

        return [
            'income' => $income, 'income_prev' => (float) $tx($prev, 'income')->sum('amount'),
            'expense' => $expense, 'expense_prev' => (float) $tx($prev, 'expense')->sum('amount'),
            'net' => $income - $expense,
            'pending' => FinanceTransaction::where('status', 'pending')->whereYear('transaction_date', $year)->count(),
            'monthly_income' => $this->monthly($tx($year, 'income'), 'transaction_date', 'amount'),
            'monthly_expense' => $this->monthly($tx($year, 'expense'), 'transaction_date', 'amount'),
            'income_by_cat' => $byCat('income'), 'expense_by_cat' => $byCat('expense'),
        ];
    }

    private function engagement(int $year, int $prev): array
    {
        return [
            'jobs' => Job::whereYear('created_at', $year)->count(), 'jobs_prev' => Job::whereYear('created_at', $prev)->count(),
            'applications' => JobApplication::whereYear('created_at', $year)->count(),
            'mentorships' => Mentorship::whereYear('created_at', $year)->count(), 'mentorships_prev' => Mentorship::whereYear('created_at', $prev)->count(),
            'mentorships_active' => Mentorship::where('status', 'active')->count(),
            'mentors' => Member::where('willing_to_mentor', true)->count(),
        ];
    }

    /** Headline indicators. Each has a value, a prior-year comparison where one exists, and a good/bad direction. */
    private function kpis(int $year, int $prev, array $m, array $p, array $f, array $e): array
    {
        $pct = fn ($num, $den) => $den > 0 ? round($num / $den * 100, 1) : null;
        $money = fn ($v) => 'GH₵ ' . number_format($v, 2);
        $totalReceipts = $p['dues'] + $p['other'] + $p['donations'];
        $totalReceiptsPrev = $p['dues_prev'] + $p['other_prev'] + $p['donations_prev'];

        return [
            ['label' => 'New registrations', 'value' => number_format($m['new']), 'now' => $m['new'], 'prev' => $m['new_prev'], 'hint' => 'Members who joined in ' . $year],
            ['label' => 'Membership at year end', 'value' => number_format($m['total_end']), 'now' => $m['total_end'], 'prev' => $m['total_end_prev'], 'hint' => 'All members registered up to ' . $year],
            ['label' => 'Verification rate', 'value' => $m['new'] ? $pct($m['verified_new'], $m['new']) . '%' : 'n/a', 'now' => null, 'prev' => null, 'hint' => $m['verified_new'] . ' of ' . $m['new'] . ' new members verified; ' . $m['pending_now'] . ' pending overall'],
            ['label' => 'Reachable by SMS', 'value' => ($pct($m['with_phone'], $m['total']) ?? 0) . '%', 'now' => null, 'prev' => null, 'hint' => number_format($m['with_phone']) . ' of ' . number_format($m['total']) . ' have a phone number; pay links and alerts need this', 'warn' => ($pct($m['with_phone'], $m['total']) ?? 0) < 60],
            ['label' => 'Reachable by email', 'value' => ($pct($m['with_email'], $m['total']) ?? 0) . '%', 'now' => null, 'prev' => null, 'hint' => number_format($m['with_email']) . ' of ' . number_format($m['total']) . ' have an email', 'warn' => ($pct($m['with_email'], $m['total']) ?? 0) < 60],
            ['label' => 'Dues collected', 'value' => $money($p['dues']), 'now' => $p['dues'], 'prev' => $p['dues_prev'], 'hint' => $p['dues_count'] . ' payments from ' . $p['dues_payers'] . ' members'],
            ['label' => 'Dues participation', 'value' => $m['active'] ? $pct($p['dues_payers'], $m['active']) . '%' : 'n/a', 'now' => null, 'prev' => null, 'hint' => 'Active members who paid dues in ' . $year, 'warn' => $m['active'] && ($pct($p['dues_payers'], $m['active']) ?? 0) < 30],
            ['label' => 'Pay-link conversion', 'value' => $p['issued'] ? $pct($p['settled'], $p['issued']) . '%' : 'n/a', 'now' => null, 'prev' => null, 'hint' => $p['settled'] . ' of ' . $p['issued'] . ' invoices issued in ' . $year . ' are paid'],
            ['label' => 'Average dues payment', 'value' => $p['dues_count'] ? $money($p['dues'] / $p['dues_count']) : 'n/a', 'now' => null, 'prev' => null, 'hint' => 'Per payment'],
            ['label' => 'Total receipts', 'value' => $money($totalReceipts), 'now' => $totalReceipts, 'prev' => $totalReceiptsPrev, 'hint' => 'Dues + other payments + donations'],
            ['label' => 'Net surplus (ledger)', 'value' => $money($f['net']), 'now' => $f['net'], 'prev' => $f['income_prev'] - $f['expense_prev'], 'hint' => 'Approved income minus expenses', 'warn' => $f['net'] < 0],
            ['label' => 'Expense ratio', 'value' => $f['income'] > 0 ? $pct($f['expense'], $f['income']) . '%' : 'n/a', 'now' => null, 'prev' => null, 'hint' => 'Expenses as a share of income; lower is healthier', 'warn' => $f['income'] > 0 && $f['expense'] > $f['income']],
            ['label' => 'Outstanding dues', 'value' => $money($p['outstanding']), 'now' => null, 'prev' => null, 'hint' => $p['outstanding_count'] . ' unpaid invoices', 'warn' => $p['outstanding_count'] > 0],
        ];
    }
}
