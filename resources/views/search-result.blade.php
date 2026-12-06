<x-layout>
  <!-- Main Editorial Container with high-end print-media font configuration -->
  <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 antialiased font-serif">

    <!-- 12-Column Responsive Layout Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">

      <!-- Left Side: Search Results Column (Spans 8 of 12 columns on desktop) -->
      <div class="lg:col-span-8 min-w-0">
        <!-- Editorial Header Section -->
        <div class="border-b-4 border-black pb-3 mb-10">
          <h1 class="text-2xl sm:text-3xl font-black uppercase tracking-tight text-black font-sans">
            Search Results for: <span class="text-gray-900 font-serif italic normal-case block sm:inline mt-1 sm:mt-0">“{{ $query }}”</span>
          </h1>
        </div>

        <!-- Article Stream Layout -->
        <div class="space-y-8">
          @forelse ($results as $result)
            <article class="group relative flex flex-col justify-between border-b border-gray-200 pb-8 last:border-b-0">
              <div>
                <!-- Title Row -->
                <a href="/articles/{{ $result->slug }}" class="block focus:outline-none">
                  <h2 class="text-xl sm:text-2xl font-bold tracking-tight text-gray-950 group-hover:text-neutral-700 transition-colors duration-150 mb-3 group-hover:underline underline-offset-4 decoration-1">
                    {{ $result->title }}
                  </h2>
<div><img class="w-[140px]" src="{{'storage/' . $result->image}}" alt="{{ $result->title }}"></div>

                <!-- Content Excerpt with clean editorial line-height -->
                <div class="text-gray-800 text-sm leading-relaxed mb-4 line-clamp-3 prose prose-stone prose-sm max-w-none">
                  {!! $result->content !!}
                </div>
              </div>
</a>
              <!-- Metadata Rail -->
              <div class="flex items-center text-gray-500 font-sans text-xs tracking-wider uppercase mt-auto">
                <time datetime="{{ $result->created_at->toIso8601String() }}">
                  {{ $result->created_at->format('F d, Y') }}
                </time>
              </div>
            </article>
          @empty
            <!-- Print Style Empty State -->
            <div class="text-center py-16 bg-neutral-50 border border-gray-200 font-sans">
              <svg class="mx-auto h-10 w-10 text-gray-400 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
              </svg>
              <p class="text-gray-600 text-base font-medium">No articles found matching your search term.</p>
            </div>
          @endforelse
        </div>
      </div>

      <!-- Right Side: Advertisements Column (Spans 4 of 12 columns on desktop) -->
      <aside class="lg:col-span-4 min-w-0 lg:sticky lg:top-6 lg:border-l lg:border-gray-200 lg:pl-8 space-y-8 font-sans">

        <!-- Sidebar Header Rule -->
        <div class="border-b border-black pb-1.5">
          <h2 class="text-xs font-black uppercase tracking-widest text-black">Advertisements</h2>
        </div>

        <!-- Advertisement Banners -->
        <div class="space-y-6">
          @foreach ($advertises as $advertise)
            <div class="group block relative border border-gray-200 p-1 bg-white hover:border-gray-300 transition-colors duration-200">
              <img src="{{ asset('storage/' . $advertise->banner) }}" alt="{{ $advertise->company_name }}" class="w-full h-auto object-cover grayscale opacity-90 group-hover:grayscale-0 group-hover:opacity-100 transition-all duration-300">
              <div class="mt-1 text-[9px] font-bold tracking-wider text-gray-400 uppercase text-center block">Advertisement</div>
            </div>
          @endforeach
        </div>
      </aside>

    </div>
  </main>
</x-layout>
