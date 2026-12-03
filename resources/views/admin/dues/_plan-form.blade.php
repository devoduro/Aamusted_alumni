@php $p = $plan; $v = fn($k, $d = null) => old($k, $p?->{$k} ?? $d); @endphp
<form method="POST" action="{{ $p ? route('admin.dues.plans.update', $p) : route('admin.dues.plans.store') }}" class="grid grid-cols-1 gap-3 rounded-xl bg-gray-50 p-4 sm:grid-cols-2 lg:grid-cols-3">
    @csrf @if($p) @method('PUT') @endif
    <label class="block text-sm">Plan name<input name="name" required maxlength="120" value="{{ $v('name') }}" placeholder="e.g. Annual alumni dues" class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2"></label>
    <label class="block text-sm">Amount (GH₵)<input name="amount" type="number" step="0.01" min="1" required value="{{ $v('amount') }}" class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2"></label>
    <label class="block text-sm">Members pay<select name="cycle" class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2"><option value="monthly" @selected($v('cycle','yearly')==='monthly')>Monthly</option><option value="yearly" @selected($v('cycle','yearly')==='yearly')>Yearly</option></select></label>
    <label class="block text-sm">Send pay link<select name="reminder_frequency" class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2">@foreach(\App\Models\DuesPlan::FREQUENCIES as $k => $l)<option value="{{ $k }}" @selected($v('reminder_frequency','annual')===$k)>{{ $l }}</option>@endforeach</select></label>
    <label class="block text-sm">Who receives it<select name="audience" class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2"><option value="all" @selected($v('audience','all')==='all')>All active alumni</option><option value="verified" @selected($v('audience')==='verified')>Verified alumni only</option></select></label>
    <label class="block text-sm">Next send date<input name="next_send_on" type="date" value="{{ old('next_send_on', $p?->next_send_on?->toDateString() ?? now()->toDateString()) }}" class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2"></label>
    <label class="block text-sm sm:col-span-2 lg:col-span-3">Note shown to admins<input name="description" maxlength="500" value="{{ $v('description') }}" class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2"></label>
    <div class="flex flex-wrap items-center gap-4 text-sm sm:col-span-2 lg:col-span-3">
        <label class="flex items-center gap-2"><input type="checkbox" name="send_email" value="1" @checked(old('send_email', $p?->send_email ?? true))> Email</label>
        <label class="flex items-center gap-2"><input type="checkbox" name="send_sms" value="1" @checked(old('send_sms', $p?->send_sms ?? true))> SMS</label>
        <label class="flex items-center gap-2"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $p?->is_active ?? true))> Active</label>
        <button class="ml-auto rounded-lg bg-primary-600 px-4 py-2 font-medium text-white hover:bg-primary-700">{{ $p ? 'Save changes' : 'Create plan' }}</button>
    </div>
</form>
