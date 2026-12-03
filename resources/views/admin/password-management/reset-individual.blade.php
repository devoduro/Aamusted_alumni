@extends('components.app-layout')

@section('title', 'Reset Member Password')
@section('subtitle', 'Generate a temporary password and send it to the member')

@section('content')
<div class="mx-auto max-w-xl rounded-2xl bg-white p-4 shadow-sm sm:p-6">
    <h2 class="text-lg font-semibold">{{ $member->first_name }} {{ $member->last_name }}</h2>
    <p class="mb-4 text-sm text-gray-500">{{ $member->email ?: 'No email on file' }} · {{ $member->phone ?: 'No phone on file' }}</p>
    @if($errors->any())<div class="mb-3 rounded-lg bg-red-50 p-3 text-sm text-red-700">{{ $errors->first() }}</div>@endif
    <form method="POST" action="{{ route('admin.password-management.reset-individual.process', $member) }}" class="space-y-4" onsubmit="return confirm('Reset this member\'s password now?')">
        @csrf
        <label class="block text-sm font-medium">Send the temporary password by
            <select name="notification_method" class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2">
                <option value="sms" @selected($member->phone)>SMS</option>
                <option value="email" @selected(!$member->phone && $member->email)>Email</option>
                <option value="both">SMS and email</option>
                <option value="none">Do not send (no one sees the password)</option>
            </select>
        </label>
        <label class="block text-sm font-medium">Note (optional)<textarea name="notes" rows="2" maxlength="500" class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2"></textarea></label>
        <p class="rounded-lg bg-amber-50 p-3 text-xs text-amber-800">The member must choose a new password the next time they sign in. The temporary password is not stored anywhere.</p>
        <div class="flex gap-2"><button class="rounded-lg bg-primary-600 px-4 py-2 font-medium text-white hover:bg-primary-700">Reset password</button>
        <a href="{{ route('admin.password-management.index') }}" class="rounded-lg border border-gray-300 px-4 py-2">Cancel</a></div>
    </form>
</div>
@endsection
