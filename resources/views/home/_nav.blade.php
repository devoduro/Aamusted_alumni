<header class="sticky top-0 z-40 border-b border-gray-100 bg-white/95 backdrop-blur">
    <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-3 sm:px-6 lg:px-8">
        <a href="{{ route('home') }}" class="flex items-center gap-3">
            <img src="{{ asset('images/logos/aamusted_logo.jpg') }}" alt="AAMUSTED" class="h-10 w-10 rounded object-contain">
            <span class="text-lg font-extrabold leading-tight maroon">USTED Alumni<span class="block text-xs font-medium text-gray-500">Alumni Association</span></span>
        </a>
        <nav class="flex items-center gap-2 text-sm font-semibold sm:gap-4">
            <a href="{{ route('stories.index') }}" class="hidden text-gray-700 hover:text-gray-900 sm:inline">Stories</a>
            <a href="{{ route('executives.index') }}" class="hidden text-gray-700 hover:text-gray-900 sm:inline">Executives</a>
            <a href="{{ route('jobs.index') }}" class="hidden text-gray-700 hover:text-gray-900 sm:inline">Job Opportunities</a>
            <a href="{{ route('mentors.public') }}" class="hidden text-gray-700 hover:text-gray-900 sm:inline">Mentorship</a>
            <a href="{{ route('login') }}" class="rounded-lg px-4 py-2 text-gray-700 ring-1 ring-gray-300 hover:bg-gray-50">Sign in</a>
            <a href="{{ route('alumni.register') }}" class="rounded-lg bg-maroon px-4 py-2 text-white shadow hover:opacity-90">Register now</a>
        </nav>
    </div>
</header>
