<footer class="bg-gray-900 py-10 text-center text-sm text-gray-300">
    <div class="mx-auto max-w-7xl px-4">
        <p class="font-semibold text-white">USTED Alumni Association</p>
        <p class="mt-2 space-x-4">
            <a href="{{ route('alumni.register') }}" class="hover:text-white">Register</a>
            <a href="{{ route('login') }}" class="hover:text-white">Sign in</a>
            <a href="{{ route('executives.index') }}" class="hover:text-white">Executives</a>
            <a href="{{ route('stories.index') }}" class="hover:text-white">Stories</a>
        </p>
        <p class="mt-4 text-gray-500">&copy; {{ date('Y') }} AAMUSTED Alumni. All rights reserved.</p>
    </div>
</footer>
