<header class="w-full bg-white border-b border-gray-200 sticky top-0 z-50 font-sans">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Main Bar: Logo, Clock, and Search -->
        <div class="flex items-center justify-between h-16 sm:h-20 border-b border-gray-100">

            <!-- Left: Minimalist Date/Time -->
            <div id="realtime-clock" class="hidden md:flex items-center text-xs text-gray-500 font-medium tracking-wide">
                {{ now()->format('D, M j, Y') }}
            </div>

            <!-- Center: Clean Scaling Logo -->
            <div class="flex-1 md:absolute md:left-1/2 md:-translate-x-1/2 flex justify-center">
                <a href="{{ route('home') }}" class="block max-w-[140px] sm:max-w-[180px] transition-opacity hover:opacity-90">
                    <img class="w-full h-auto object-contain" src="https://jawaaf.com/storage/01JTAR172JR8ZT7NTGZQX93FTB.png" alt="Jawaaf Logo">
                </a>
            </div>

            <!-- Right: Premium Compact Search -->
            <div class="ml-auto flex items-center">
                <form action="{{ route('search') }}" method="GET" class="flex items-center bg-gray-50 hover:bg-gray-100 focus-within:bg-white focus-within:ring-1 focus-within:ring-gray-300 rounded-full px-3 py-1.5 transition-all">
                    <label for="header-search" class="sr-only">Search</label>
                    <input id="header-search" type="search" name="query" placeholder="Search..." value="{{ request('query') }}" class="w-28 sm:w-40 bg-transparent text-xs text-gray-800 focus:outline-none placeholder:text-gray-400">
                    <button type="submit" aria-label="Search" class="text-gray-400 hover:text-gray-700 transition-colors ml-1">
                        <i class="fa-solid fa-magnifying-glass text-xs"></i>
                    </button>
                </form>
            </div>
        </div>

        <!-- Navigation Bar: Ultra-Clean Links -->
        <nav class="hidden lg:flex justify-center items-center h-11">
            <ul class="flex items-center gap-8 text-xs font-semibold tracking-wider text-gray-600 uppercase">
                <li class="hover:text-black transition-colors">
                    <a href="{{ route('home') }}">Home</a>
                </li>
                @foreach ($categories as $category)
                    <li class="hover:text-black transition-colors cursor-pointer">
                        <a href="{{ route('category', $category->slug) }}">{{ $category->title }}</a>
                    </li>
                @endforeach
            </ul>
        </nav>

        <details class="relative lg:hidden">
            <summary class="flex cursor-pointer list-none items-center justify-center gap-2 py-3 text-xs font-semibold uppercase tracking-wider text-gray-600 hover:text-black">
                <i class="fa-solid fa-bars" aria-hidden="true"></i>
                <span>Menu</span>
            </summary>
            <nav class="absolute left-0 right-0 z-50 border-t border-gray-100 bg-white shadow-md">
                <ul class="py-2 text-sm font-semibold uppercase tracking-wide text-gray-600">
                    <li><a href="{{ route('home') }}" class="block px-4 py-3 hover:bg-gray-50 hover:text-black">Home</a></li>
                    @foreach ($categories as $category)
                        <li><a href="{{ route('category', $category->slug) }}" class="block px-4 py-3 hover:bg-gray-50 hover:text-black">{{ $category->title }}</a></li>
                    @endforeach
                </ul>
            </nav>
        </details>
    </div>
</header>
