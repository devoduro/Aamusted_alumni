<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Activate Your Account - USTED Alumni</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body class="min-h-screen flex items-center justify-center p-4" style="background: linear-gradient(135deg, rgba(158,28,96,.1), rgba(245,173,24,.1));">
    <div class="max-w-md w-full bg-white rounded-2xl shadow-2xl p-8">
        <div class="text-center mb-6">
            <div class="w-20 h-20 rounded-full mx-auto mb-4 flex items-center justify-center shadow-lg" style="background: linear-gradient(135deg,#9E1C60,#F5AD18);">
                <i class="fas fa-user-check text-white text-3xl"></i>
            </div>
            <h1 class="text-2xl font-bold mb-2" style="color:#9E1C60;">Welcome, {{ $member->first_name }}!</h1>
            <p class="text-gray-600">Activate your account to claim this profile</p>
        </div>

        @if(session('success'))<div class="mb-4 p-3 rounded bg-green-50 text-green-800 text-sm">{{ session('success') }}</div>@endif
        @if(session('error'))<div class="mb-4 p-3 rounded bg-red-50 text-red-800 text-sm">{{ session('error') }}</div>@endif

        <div class="border-l-4 p-4 mb-6 rounded text-sm" style="background:rgba(245,173,24,.1);border-color:#F5AD18;color:#9E1C60;">
            To protect alumni profiles, you can add your email, phone number and a new password only after paying the
            <strong>GHS {{ $fee }}</strong> annual dues that activate your account. Payment is by Mobile Money.
        </div>

        <form method="POST" action="{{ route('member.activation.pay') }}">
            @csrf
            <button class="w-full py-3 rounded-lg text-white font-semibold" style="background:#9E1C60;">
                <i class="fas fa-mobile-alt mr-2"></i>Pay GHS {{ $fee }} to activate
            </button>
        </form>

        <form method="POST" action="{{ route('member.logout') }}" class="mt-4 text-center">
            @csrf
            <button class="text-sm text-gray-500 hover:underline">Sign out</button>
        </form>
    </div>
</body>
</html>
