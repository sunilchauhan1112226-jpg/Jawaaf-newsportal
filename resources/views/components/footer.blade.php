<footer class="w-full bg-white border-t border-gray-200 font-sans text-gray-600">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-16">

        <!-- Top Section: Brand & Links Grid -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8 sm:gap-12 pb-10 sm:pb-16 border-b border-gray-100">

            <!-- Column 1: Brand & Logo -->
            <div class="md:col-span-1 flex flex-col items-start gap-4">
                <a href="{{ route('home') }}" class="block max-w-[140px] sm:max-w-[160px] transition-opacity hover:opacity-90">
                    <img class="w-full h-auto object-contain" src="https://jawaaf.com/storage/01JTAR172JR8ZT7NTGZQX93FTB.png" alt="Jawaaf Logo">
                </a>
                <p class="text-xs leading-relaxed text-gray-400">
                    Your premier digital platform bringing you the latest updates, categorized stories, and comprehensive news.
                </p>
            </div>

            <!-- Column 2: Categories -->
            <div class="flex flex-col gap-3">
                <h3 class="text-xs font-bold uppercase tracking-wider text-gray-800">Categories</h3>
                <ul class="flex flex-col gap-2 text-xs font-medium">
                    @foreach ($categories->take(5) as $category)
                        <li class="hover:text-black transition-colors">
                            <a href="{{ route('category', $category->slug) }}">{{ $category->title }}</a>
                        </li>
                    @endforeach
                </ul>
            </div>

            <!-- Column 3: Corporate Info / Pages -->
            <div class="flex flex-col gap-3">
                <h3 class="text-xs font-bold uppercase tracking-wider text-gray-800">Company</h3>
                <ul class="flex flex-col gap-2 text-xs font-medium">
                    <li class="hover:text-black transition-colors"><a href="#">About Us</a></li>
                    <li class="hover:text-black transition-colors"><a href="#">Advertise with us</a></li>
                    <li class="hover:text-black transition-colors"><a href="#">Contact Us</a></li>
                    <li class="hover:text-black transition-colors"><a href="#">Editorial Team</a></li>
                </ul>
            </div>

            <!-- Column 4: Newsletter / Social Connect -->
            <div class="flex flex-col gap-3">
                <h3 class="text-xs font-bold uppercase tracking-wider text-gray-800">Connect</h3>
                <div class="flex items-center gap-4 text-gray-400">
                    <a href="#" class="hover:text-black transition-colors" aria-label="Facebook">
                        <i class="fa-brands fa-facebook-f text-sm"></i>
                    </a>
                    <a href="#" class="hover:text-black transition-colors" aria-label="Twitter">
                        <i class="fa-brands fa-x-twitter text-sm"></i>
                    </a>
                    <a href="#" class="hover:text-black transition-colors" aria-label="Instagram">
                        <i class="fa-brands fa-instagram text-sm"></i>
                    </a>
                    <a href="#" class="hover:text-black transition-colors" aria-label="YouTube">
                        <i class="fa-brands fa-youtube text-sm"></i>
                    </a>
                </div>
                <p class="text-[11px] text-gray-400 mt-1">Stay updated with our latest digital edition releases.</p>
            </div>

        </div>

        <!-- Bottom Section: Copyright & Legal -->
        <div class="pt-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-[11px] font-medium tracking-wide text-gray-400 uppercase">
            <div>
                &copy; {{ now()->year }} Jawaaf. All Rights Reserved.
            </div>
            <div class="flex items-center gap-6">
                <a href="#" class="hover:text-black transition-colors">Privacy Policy</a>
                <a href="#" class="hover:text-black transition-colors">Terms of Service</a>
                <a href="#" class="hover:text-black transition-colors">Cookie Policy</a>
            </div>
        </div>

    </div>
</footer>
