<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Member;
use App\Models\SiteVisit;
use App\Models\User;
use Illuminate\Http\Request;

/** Admin: what members and staff did (sign-ins etc.) and which pages people visited. */
class ActivityLogController extends Controller
{
    public function index(Request $request)
    {
        $query = ActivityLog::query()
            ->when($request->input('who') === 'members', fn ($q) => $q->where('user_type', Member::class))
            ->when($request->input('who') === 'staff', fn ($q) => $q->where('user_type', User::class))
            ->when($request->filled('action'), fn ($q) => $q->where('action', $request->action))
            ->when($request->filled('from'), fn ($q) => $q->whereDate('created_at', '>=', $request->from))
            ->when($request->filled('to'), fn ($q) => $q->whereDate('created_at', '<=', $request->to))
            ->when($request->filled('q'), function ($q) use ($request) {
                $s = '%' . $request->q . '%';
                $memberIds = Member::where(fn ($m) => $m->where('first_name', 'like', $s)->orWhere('last_name', 'like', $s)->orWhere('email', 'like', $s)->orWhere('phone', 'like', $s))->pluck('id');
                $userIds = User::where(fn ($u) => $u->where('name', 'like', $s)->orWhere('email', 'like', $s))->pluck('id');
                $q->where(fn ($w) => $w->where('description', 'like', $s)->orWhere('ip_address', 'like', $s)
                    ->orWhere(fn ($x) => $x->where('user_type', Member::class)->whereIn('user_id', $memberIds))
                    ->orWhere(fn ($x) => $x->where('user_type', User::class)->whereIn('user_id', $userIds)));
            })
            ->latest('id');

        if ($request->boolean('export')) {
            return $this->csv('activity-log', ['Date', 'Who', 'Type', 'Action', 'Details', 'IP address'], $query, function (ActivityLog $l, array $names) {
                return [$l->created_at?->format('Y-m-d H:i:s'), $names[$l->user_type][$l->user_id] ?? '—', $this->typeLabel($l->user_type), $l->action, $l->description, $l->ip_address];
            });
        }

        $logs = $query->paginate(30)->withQueryString();
        $names = $this->names($logs->getCollection());
        $stats = [
            'today' => ActivityLog::whereDate('created_at', today())->count(),
            'member_logins_today' => ActivityLog::where('user_type', Member::class)->where('action', 'login')->whereDate('created_at', today())->count(),
            'failed_today' => ActivityLog::where('action', 'login_failed')->whereDate('created_at', today())->count(),
            'members_online' => SiteVisit::whereNotNull('member_id')->where('created_at', '>=', now()->subMinutes(15))->distinct()->count('member_id'),
        ];
        $actions = ActivityLog::query()->distinct()->orderBy('action')->pluck('action');

        return view('admin.activity-logs.index', compact('logs', 'names', 'stats', 'actions'));
    }

    public function visitors(Request $request)
    {
        $query = SiteVisit::query()->with(['member:id,first_name,last_name,student_id', 'user:id,name'])
            ->when($request->input('who') === 'members', fn ($q) => $q->whereNotNull('member_id'))
            ->when($request->input('who') === 'staff', fn ($q) => $q->whereNotNull('user_id')->whereNull('member_id'))
            ->when($request->input('who') === 'guests', fn ($q) => $q->whereNull('member_id')->whereNull('user_id'))
            ->when($request->filled('member'), fn ($q) => $q->where('member_id', (int) $request->member))
            ->when($request->filled('from'), fn ($q) => $q->whereDate('created_at', '>=', $request->from))
            ->when($request->filled('to'), fn ($q) => $q->whereDate('created_at', '<=', $request->to))
            ->when($request->filled('q'), function ($q) use ($request) {
                $s = '%' . $request->q . '%';
                $q->where(fn ($w) => $w->where('path', 'like', $s)->orWhere('ip_address', 'like', $s)
                    ->orWhereHas('member', fn ($m) => $m->where('first_name', 'like', $s)->orWhere('last_name', 'like', $s)->orWhere('email', 'like', $s)->orWhere('phone', 'like', $s)));
            })
            ->latest('id');

        if ($request->boolean('export')) {
            return $this->csv('visitor-log', ['Date', 'Visitor', 'Type', 'Page', 'Came from', 'IP address', 'Device'], $query, fn (SiteVisit $v) => [
                $v->created_at?->format('Y-m-d H:i:s'), $this->visitorName($v), $v->visitor_type, $v->path, $v->referrer, $v->ip_address, $v->device,
            ]);
        }

        $today = SiteVisit::whereDate('created_at', today());
        $stats = [
            'views_today' => (clone $today)->count(),
            'visitors_today' => (clone $today)->distinct()->count('visitor'),
            'members_today' => (clone $today)->whereNotNull('member_id')->distinct()->count('member_id'),
            'online_now' => SiteVisit::where('created_at', '>=', now()->subMinutes(15))->distinct()->count('visitor'),
        ];
        $topPages = SiteVisit::where('created_at', '>=', now()->subDays(7))->selectRaw('path, COUNT(*) as views')->groupBy('path')->orderByDesc('views')->limit(8)->get();
        $visits = $query->paginate(40)->withQueryString();

        return view('admin.activity-logs.visitors', compact('visits', 'stats', 'topPages'));
    }

    public function visitorName(SiteVisit $v): string
    {
        return $v->member ? trim($v->member->first_name . ' ' . $v->member->last_name) : ($v->user?->name ?? 'Guest');
    }

    public function typeLabel(?string $type): string
    {
        return $type === Member::class ? 'Member' : ($type === User::class ? 'Staff' : 'System');
    }

    /** Names for a page of logs, looked up per type (user_id points at members or users depending on user_type). */
    private function names($logs): array
    {
        $out = [];
        $ids = $logs->groupBy('user_type')->map(fn ($g) => $g->pluck('user_id')->unique()->filter()->all());
        if ($ids->has(Member::class)) {
            $out[Member::class] = Member::whereIn('id', $ids[Member::class])->get(['id', 'first_name', 'last_name'])->mapWithKeys(fn ($m) => [$m->id => trim("{$m->first_name} {$m->last_name}")])->all();
        }
        if ($ids->has(User::class)) {
            $out[User::class] = User::whereIn('id', $ids[User::class])->pluck('name', 'id')->all();
        }

        return $out;
    }

    private function csv(string $name, array $header, $query, callable $row)
    {
        return response()->streamDownload(function () use ($header, $query, $row) {
            $out = fopen('php://output', 'w');
            fputcsv($out, $header);
            $query->clone()->reorder()->orderByDesc('id')->chunk(500, function ($chunk) use ($out, $row) {
                $names = $chunk->first() instanceof ActivityLog ? $this->names($chunk) : [];
                foreach ($chunk as $item) {
                    fputcsv($out, $row($item, $names));
                }
            });
            fclose($out);
        }, $name . '-' . now()->format('Y-m-d') . '.csv', ['Content-Type' => 'text/csv']);
    }
}
