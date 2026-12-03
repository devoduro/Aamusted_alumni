<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex,nofollow">
    <title>Account Statement - {{ $member->first_name }} {{ $member->last_name }}</title>
    <style>
        *{box-sizing:border-box} body{font:14px/1.45 Arial,Helvetica,sans-serif;color:#111;margin:0;background:#f3f4f6}
        .sheet{max-width:860px;margin:0 auto;padding:20px;background:#fff}
        .head{display:flex;align-items:center;gap:14px;border-bottom:3px solid #9E1C60;padding-bottom:12px}
        .head img{width:64px;height:64px;object-fit:contain} h1{margin:0;font-size:20px;color:#9E1C60} .muted{color:#555;font-size:12px}
        h2{font-size:15px;margin:22px 0 6px;color:#9E1C60}
        .grid{display:grid;grid-template-columns:1fr 1fr;gap:4px 24px;margin-top:14px} .grid div{font-size:13px} .grid b{display:inline-block;min-width:110px;color:#555;font-weight:600}
        .bar{display:flex;flex-wrap:wrap;gap:8px;align-items:end;padding:10px;background:#f9fafb;border:1px solid #e5e7eb;border-radius:8px;margin-bottom:14px}
        .bar label{display:flex;flex-direction:column;font-size:12px;gap:2px} .bar input{padding:6px 8px;border:1px solid #ccc;border-radius:6px;font-size:14px}
        .btn{padding:8px 14px;border:0;border-radius:6px;background:#9E1C60;color:#fff;font-size:14px;cursor:pointer;text-decoration:none} .btn.alt{background:#374151}
        .tw{overflow-x:auto} table{width:100%;border-collapse:collapse} th,td{padding:6px 8px;border-bottom:1px solid #e5e7eb;text-align:left;white-space:nowrap} th{background:#f3f4f6;font-size:11px;text-transform:uppercase}
        .n{text-align:right} tfoot td{font-weight:bold;border-top:2px solid #111}
        .sum{display:grid;grid-template-columns:repeat(auto-fit,minmax(160px,1fr));gap:10px;margin:16px 0} .sum div{border:1px solid #e5e7eb;border-radius:8px;padding:10px} .sum b{display:block;font-size:18px}
        .due{background:#fff7ed;border-color:#fdba74!important}
        .foot{margin-top:28px;font-size:11px;color:#666;border-top:1px solid #e5e7eb;padding-top:8px}
        .sig{display:flex;gap:40px;margin-top:40px} .sig div{flex:1;border-top:1px solid #111;padding-top:4px;font-size:12px}
        @media (max-width:560px){.grid{grid-template-columns:1fr}}
        @media print{body{background:#fff}.no-print{display:none!important}.sheet{padding:0;max-width:none}th{background:#eee!important;-webkit-print-color-adjust:exact;print-color-adjust:exact} tr{page-break-inside:avoid} .tw{overflow:visible} @page{margin:14mm}}
    </style>
</head>
@php
    $ghs = fn ($v) => number_format((float) $v, 2);
    $label = fn ($v) => ucfirst(str_replace('_', ' ', (string) $v));
    $ref = 'STM-' . $member->id . '-' . now()->format('Ymd');
@endphp
<body><div class="sheet">
    <form method="GET" class="bar no-print">
        <label>From<input type="date" name="from" value="{{ $from }}"></label>
        <label>To<input type="date" name="to" value="{{ $to }}"></label>
        <button class="btn">Apply</button>
        <button type="button" class="btn alt" onclick="window.print()">Print / save PDF</button>
        <a class="btn alt" href="{{ route('members.show', $member) }}">Back</a>
    </form>

    <div class="head">
        <img src="{{ asset('images/logos/aamusted_logo.jpg') }}" alt="" onerror="this.style.display='none'">
        <div><h1>AAMUSTED Alumni Association</h1><div class="muted">Member account statement · Ref {{ $ref }}</div></div>
    </div>

    <div class="grid">
        <div><b>Name</b>{{ trim($member->first_name . ' ' . $member->middle_name . ' ' . $member->last_name) }}</div>
        <div><b>Index number</b>{{ $member->student_id }}</div>
        <div><b>Member ID</b>{{ $member->member_id }}</div>
        <div><b>Graduation year</b>{{ $member->graduation_year }}</div>
        <div><b>Phone</b>{{ $member->phone }}</div>
        <div><b>Email</b>{{ $member->email }}</div>
        <div><b>Period</b>{{ $from ? \Illuminate\Support\Carbon::parse($from)->format('d M Y') : 'Beginning' }} to {{ \Illuminate\Support\Carbon::parse($to)->format('d M Y') }}</div>
        <div><b>Printed</b>{{ now()->format('d M Y H:i') }}</div>
    </div>

    <div class="sum">
        <div>Dues paid<b>GH₵ {{ $ghs($totals['dues']) }}</b></div>
        <div>Contributions<b>GH₵ {{ $ghs($totals['contributions']) }}</b></div>
        <div>Total paid<b>GH₵ {{ $ghs($totals['dues'] + $totals['contributions']) }}</b></div>
        <div class="{{ $totals['outstanding'] > 0 ? 'due' : '' }}">Dues outstanding<b>GH₵ {{ $ghs($totals['outstanding']) }}</b></div>
    </div>

    <h2>Dues payments</h2>
    <div class="tw"><table>
        <thead><tr><th>Date</th><th>Receipt</th><th>Description</th><th>Method</th><th class="n">Amount (GH₵)</th></tr></thead>
        <tbody>@forelse($dues as $p)
            <tr><td>{{ $p->payment_date->format('d M Y') }}</td><td>{{ $p->receipt_number ?: $p->payment_reference }}</td><td>{{ $p->description ?: 'Alumni dues' }}</td><td>{{ $label($p->payment_method) }}</td><td class="n">{{ $ghs($p->amount) }}</td></tr>
        @empty<tr><td colspan="5" style="text-align:center;padding:14px;color:#666">No dues payments in this period.</td></tr>@endforelse</tbody>
        <tfoot><tr><td colspan="4">Total dues</td><td class="n">{{ $ghs($totals['dues']) }}</td></tr></tfoot>
    </table></div>

    <h2>Contributions and donations</h2>
    <div class="tw"><table>
        <thead><tr><th>Date</th><th>Receipt</th><th>Type / purpose</th><th>Method</th><th class="n">Amount (GH₵)</th></tr></thead>
        <tbody>
        @foreach($otherPayments as $p)
            <tr><td>{{ $p->payment_date->format('d M Y') }}</td><td>{{ $p->receipt_number ?: $p->payment_reference }}</td><td>{{ $label($p->payment_type) }}{{ $p->description ? ': ' . $p->description : '' }}</td><td>{{ $label($p->payment_method) }}</td><td class="n">{{ $ghs($p->amount) }}</td></tr>
        @endforeach
        @foreach($donations as $d)
            <tr><td>{{ $d->donation_date->format('d M Y') }}</td><td>{{ $d->receipt_number ?: $d->donation_number }}</td><td>Donation{{ $d->purpose ? ': ' . $d->purpose : '' }}</td><td>{{ $label($d->payment_method) }}</td><td class="n">{{ $ghs($d->amount) }}</td></tr>
        @endforeach
        @if($otherPayments->isEmpty() && $donations->isEmpty())<tr><td colspan="5" style="text-align:center;padding:14px;color:#666">No contributions in this period.</td></tr>@endif
        </tbody>
        <tfoot><tr><td colspan="4">Total contributions</td><td class="n">{{ $ghs($totals['contributions']) }}</td></tr></tfoot>
    </table></div>

    @if($outstanding->isNotEmpty())
        <h2>Dues outstanding</h2>
        <div class="tw"><table>
            <thead><tr><th>Period</th><th>Plan</th><th>Due date</th><th class="n">Amount (GH₵)</th></tr></thead>
            <tbody>@foreach($outstanding as $i)<tr><td>{{ $i->period_label }}</td><td>{{ $i->plan?->name }}</td><td>{{ $i->due_date?->format('d M Y') }}</td><td class="n">{{ $ghs($i->amount) }}</td></tr>@endforeach</tbody>
            <tfoot><tr><td colspan="3">Total outstanding</td><td class="n">{{ $ghs($totals['outstanding']) }}</td></tr></tfoot>
        </table></div>
    @endif

    <div class="sig"><div>Treasurer / Financial Secretary</div><div>Date</div></div>
    <div class="foot">Only confirmed payments are listed. Generated by the AAMUSTED Alumni system by {{ auth()->guard('web')->check() ? auth()->guard('web')->user()->name : 'the member' }}. Ref {{ $ref }}.</div>
</div></body></html>
