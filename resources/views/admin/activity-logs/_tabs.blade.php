<div class="flex flex-wrap gap-2">
    @foreach([['activity-logs.index', 'fa-history', 'Activity'], ['activity-logs.visitors', 'fa-eye', 'Visitors'], ['admin.dues.attempts', 'fa-money-bill-wave', 'Payment attempts']] as [$r, $icon, $label])
        <a href="{{ route($r) }}" class="rounded-lg px-4 py-2 text-sm font-medium {{ request()->routeIs($r) ? 'bg-primary-600 text-white shadow-sm' : 'border border-gray-300 bg-white text-gray-700 hover:bg-gray-50' }}"><i class="fas {{ $icon }} mr-1"></i>{{ $label }}</a>
    @endforeach
</div>
