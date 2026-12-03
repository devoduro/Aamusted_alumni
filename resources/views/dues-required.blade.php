<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dues required | USTED Alumni Association</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="flex min-h-screen items-center justify-center bg-gray-50 px-4" style="font-family:Montserrat,sans-serif">
    <div class="w-full max-w-lg rounded-2xl bg-white p-10 text-center shadow-xl">
        <div class="mx-auto mb-5 flex h-20 w-20 items-center justify-center rounded-full" style="background:rgba(158,28,96,.1)"><i class="fas fa-lock text-3xl" style="color:#9E1C60"></i></div>
        <h1 class="text-2xl font-extrabold text-gray-900">{{ ucfirst($feature) }} are for members who are up to date with dues</h1>
        <p class="mt-3 text-gray-600">Pay your alumni dues to unlock {{ $feature }}. You can pay now or in advance, and anything extra carries forward to your next dues.</p>
        <div class="mt-7 flex flex-col gap-3 sm:flex-row sm:justify-center">
            <a href="{{ $home }}#donate-section" class="rounded-xl px-6 py-3 font-bold text-white" style="background:#9E1C60"><i class="fas fa-credit-card mr-2"></i>Pay dues</a>
            <a href="{{ $home }}" class="rounded-xl bg-gray-100 px-6 py-3 font-semibold text-gray-700 hover:bg-gray-200">Back to dashboard</a>
        </div>
    </div>
</body>
</html>
