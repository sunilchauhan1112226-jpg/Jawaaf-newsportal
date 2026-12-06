<x-layout>
  <!-- Main Editorial Container with high-end print-media font configuration -->
  <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 antialiased font-serif">

    <!-- Editorial Section Header -->
    <div class="border-b-4 border-black pb-3 mb-10 flex items-baseline justify-between">
      <h1 class="text-3xl font-black uppercase tracking-tight text-black font-sans">
        Latest Updates
      </h1>
      <span class="text-xs uppercase font-sans font-bold tracking-widest text-gray-500 hidden sm:block">
        {{ now()->format('l, F d, Y') }}
      </span>
    </div>

    <!-- Magazine-Style Asymmetric & Responsive Article Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-x-8 gap-y-12">
      @forelse ($articles as $article)
        <article class="flex flex-col group border-b border-gray-200 pb-8 lg:border-b-0 lg:pb-0">

          <!-- Image Wrapper with high-end luxury frame overlay -->
          <a href="{{ route('articles.show', [$article->category->slug ?? 'article', $article->slug]) }}" class="block overflow-hidden bg-gray-50 mb-4 order-first relative">
            <div class="aspect-[16/10] w-full mix-blend-multiply transition duration-700 ease-in-out group-hover:opacity-90">
              <img class="w-full h-full object-cover filter grayscale-[15%] group-hover:grayscale-0 transition-all duration-700"
                   src="{{ asset('storage/' . $article->image) }}"
                   alt="{{ $article->title }}"
                   loading="lazy">
            </div>
            <!-- Subtle accent border line inside the image frame -->
            <div class="absolute inset-0 border border-black/5 pointer-events-none"></div>
          </a>

          <!-- Meta Category Info -->
          <div class="flex items-center gap-2 mb-2 text-[11px] font-bold font-sans uppercase tracking-widest text-purple-800">
            <span>{{ $article->categories->first()->title }}</span>
            <span class="text-gray-300 font-normal">/</span>
            <time class="text-gray-500 font-medium normal-case">{{ $article->created_at->diffForHumans() }}</time>
          </div>

          <!-- Editorial Title -->
          <h2 class="text-xl sm:text-2xl font-bold tracking-tight text-gray-900 leading-tight mb-3 group-hover:text-purple-900 transition-colors duration-200 decoration-purple-900/20 group-hover:underline underline-offset-4 decoration-1">
            <a href="{{ route('articles.show', [$category->slug ?? 'article', $article->slug]) }}" class="focus:outline-none">
              {{ $article->title }}
            </a>
          </h2>

          <!-- Author Info Section -->
          <div class="flex items-center gap-3 mt-auto pt-4 border-t border-gray-100 font-sans">
            <!-- Author Avatar -->
            <div class="relative w-8 h-8 rounded-full overflow-hidden bg-gray-100 grayscale group-hover:grayscale-0 transition-all duration-300 border border-gray-200">
              @if ($article->author->image)
                <img class="w-full h-full object-cover"
                     src="{{ asset('storage/' . $article->author->image) }}"
                     alt="{{ $article->author->name }}">
              @else
                <img class="w-full h-full object-cover opacity-70"
                     src="{{ asset('storage/user-default.png') }}"
                     alt="{{ $article->author->name }}">
              @endif
            </div>

            <!-- Author Name Block -->
            <div class="text-xs">
              <span class="text-gray-400 block font-medium tracking-normal">By <span class="text-gray-800 font-bold uppercase tracking-wider group-hover:text-purple-800 transition-colors">{{ $article->author->name }}</span></span>
            </div>
          </div>

        </article>
        @empty
        <div class="col-span-full text-center py-16 bg-neutral-50 border border-gray-200 font-sans">
          <svg class="mx-auto h-10 w-10 text-gray-400 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
          </svg>
          <p class="text-gray-600 text-base font-medium">No articles available at the moment.</p>
      @endforelse
    </div>
  </main>
</x-layout>
