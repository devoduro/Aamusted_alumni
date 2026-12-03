<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Membership {{ $type === 'dues' ? 'Dues' : ($type === 'contributions' ? 'Contributions' : 'Dues & Contributions') }} Report</title>
    <style>
        *{box-sizing:border-box} body{font:14px/1.45 Arial,Helvetica,sans-serif;color:#111;margin:0;background:#f3f4f6}
        .sheet{max-width:1000px;margin:0 auto;padding:16px;background:#fff}
        h1{margin:0;font-size:20px;color:#9E1C60} h2{font-size:15px;margin:24px 0 8px} .muted{color:#555;font-size:12px}
        .bar{display:flex;flex-wrap:wrap;gap:8px;align-items:end;padding:12px;background:#f9fafb;border:1px solid #e5e7eb;border-radius:8px;margin-bottom:16px}
        .bar label{display:flex;flex-direction:column;font-size:12px;gap:2px} .bar input,.bar select{padding:6px 8px;border:1px solid #ccc;border-radius:6px;font-size:14px}
        .btn{padding:8px 14px;border:0;border-radius:6px;background:#9E1C60;color:#fff;font-size:14px;cursor:pointer;text-decoration:none} .btn.alt{background:#374151}
        .tw{overflow-x:auto} table{width:100%;border-collapse:collapse} th,td{padding:6px 8px;border-bottom:1px solid #e5e7eb;text-align:left;white-space:nowrap} th{background:#f3f4f6;font-size:12px;text-transform:uppercase}
        td.n,th.n{text-align:right} tfoot td{font-weight:bold;border-top:2px solid #111}
        .sum{display:flex;flex-wrap:wrap;gap:12px;margin:12px 0} .sum div{flex:1 1 150px;border:1px solid #e5e7eb;border-radius:8px;padding:10px} .sum b{display:block;font-size:18px}
        @media print{body{background:#fff}.no-print{display:none!important}.sheet{padding:0;max-width:none}th{background:#eee!important;-webkit-print-color-adjust:exact} tr{page-break-inside:avoid} .tw{overflow:visible} @page{margin:14mm}}
    </style>
</head>
<body><div class="sheet">
    <form method="GET" class="bar no-print">
        <label>Report<select name="type">@foreach(['all'=>'Dues & contributions','dues'=>'Dues only','contributions'=>'Contributions only'] as $k=>$l)<option value="{{ $k }}" @selected($type===$k)>{{ $l }}</option>@endforeach</select></label>
        <label>From<input type="date" name="from" value="{{ $from }}"></label>
        <label>To<input type="date" name="to" value="{{ $to }}"></label>
        <label>Chapter<select name="chapter"><option value="">All</option>@foreach($chapters as $c)<option value="{{ $c }}" @selected(($filters['chapter'] ?? '')===$c)>{{ $c }}</option>@endforeach</select></label>
        <label>Graduation year<input type="number" name="graduation_year" value="{{ $filters['graduation_year'] ?? '' }}" style="width:110px"></label>
        <button class="btn">Apply</button>
        <button type="button" class="btn alt" onclick="window.print()">Print</button>
        <a class="btn alt" href="{{ route('admin.dues.index') }}">Back</a>
    </form>

    <h1>USTED Alumni Association</h1>
    <p class="muted">Membership {{ $type === 'dues' ? 'dues' : ($type === 'contributions' ? 'contributions' : 'dues and contributions') }} report · {{ \Illuminate\Support\Carbon::parse($from)->format('d M Y') }} to {{ \Illuminate\Support\Carbon::parse($to)->format('d M Y') }} · printed {{ now()->format('d M Y H:i') }} by {{ auth()->user()->name }}</p>

    <div class="sum">
        @if($type !== 'contributions')<div>Dues collected<b>GH₵ {{ number_format($totals['dues'], 2) }}</b></div>@endif
        @if($type !== 'dues')<div>Contributions<b>GH₵ {{ number_format($totals['contrib'], 2) }}</b></div>@endif
        <div>Members listed<b>{{ $rows->count() }}</b></div>
        @if($type !== 'contributions')<div>Members with no dues paid<b>{{ $unpaid->count() }}</b></div>@endif
    </div>

    <div class="tw"><table>
        <thead><tr><th>#</th><th>Member ID</th><th>Name</th><th>Year</th><th>Chapter</th>@if($type !== 'contributions')<th class="n">Dues (GH₵)</th><th>Last dues</th>@endif @if($type !== 'dues')<th class="n">Contributions (GH₵)</th>@endif</tr></thead>
        <tbody>
        @forelse($rows as $r)
            <tr><td>{{ $loop->iteration }}</td><td>{{ $r['member']->member_id }}</td><td>{{ $r['member']->first_name }} {{ $r['member']->last_name }}</td><td>{{ $r['member']->graduation_year }}</td><td>{{ $r['member']->chapter }}</td>
                @if($type !== 'contributions')<td class="n">{{ number_format($r['dues'], 2) }}</td><td>{{ $r['last'] ? \Illuminate\Support\Carbon::parse($r['last'])->format('d M Y') : '' }}</td>@endif
                @if($type !== 'dues')<td class="n">{{ number_format($r['contrib'], 2) }}</td>@endif</tr>
        @empty
            <tr><td colspan="8" style="text-align:center;padding:24px">No payments in this period.</td></tr>
        @endforelse
        </tbody>
        <tfoot><tr><td colspan="5">Total</td>@if($type !== 'contributions')<td class="n">{{ number_format($totals['dues'], 2) }}</td><td></td>@endif @if($type !== 'dues')<td class="n">{{ number_format($totals['contrib'], 2) }}</td>@endif</tr></tfoot>
    </table></div>

    @if($type !== 'contributions' && $unpaid->isNotEmpty())
        <h2>Members with no dues recorded in this period ({{ $unpaid->count() }})</h2>
        <div class="tw"><table><thead><tr><th>#</th><th>Member ID</th><th>Name</th><th>Year</th><th>Phone</th></tr></thead><tbody>
        @foreach($unpaid as $m)<tr><td>{{ $loop->iteration }}</td><td>{{ $m->member_id }}</td><td>{{ $m->first_name }} {{ $m->last_name }}</td><td>{{ $m->graduation_year }}</td><td>{{ $m->phone }}</td></tr>@endforeach
        </tbody></table></div>
    @endif
</div></body></html>
