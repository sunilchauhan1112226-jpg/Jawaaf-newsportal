<x-layout>
  <main class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-12 bg-[#fcfcfc] text-[#121212] font-serif">

    <!-- Category Header -->
    <header class="border-b-2 border-black pb-2 mb-8 text-center md:text-left">
      <h1 class="text-4xl md:text-5xl font-black tracking-tight uppercase font-serif font-bold">
        {{ $category->title }}
      </h1>
      <p class="text-xs font-sans tracking-widest text-gray-500 uppercase mt-2">
        {{ now()->format('l, F j, Y') }}
      </p>
    </header>

    <!-- Editorial Article Grid -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 divide-y md:divide-y-0 md:divide-x divide-gray-200">
      @foreach ($articles as $article)
        <article class="pt-6 md:pt-0 md:px-4 first:pl-0 last:pr-0 flex flex-col justify-between group">
          <div>
            <!-- Article Image -->
            @if($article->image)
              <div class="mb-4 overflow-hidden bg-gray-100">
                <img src="{{ asset('storage/' . $article->image) }}"
                     alt="{{ $article->title }}"
                     class="w-full h-auto object-cover grayscale-[20%] hover:grayscale-0 transition duration-300">
              </div>
            @endif

            <!-- Article Headline -->
            <h2 class="text-2xl font-bold leading-tight tracking-tight text-[#121212] hover:text-[#5c065c] mb-2 font-serif">
              <a href="{{ route('articles.show', [$article->category->slug ?? 'article', $article->slug]) }}">
                {{ $article->title }}
              </a>
            </h2>

            <!-- Excerpt -->
            <p class="text-sm leading-relaxed text-[#333333] font-serif mb-4">
              {{ Str::limit(strip_tags($article->content), 150) }}
            </p>
          </div>

          <!-- Read More / Inline Link -->
          <div class="mt-auto pt-2">
            <a href="{{ route('articles.show', [$article->category->slug ?? 'article', $article->slug]) }}"
               class="font-sans text-xs font-bold uppercase tracking-wider text-[#121212] group-hover:underline">
              Read Full Article <span class="text-xs">→</span>
            </a>
          </div>
        </article>
      @endforeach
    </div>

  </main>
</x-layout>
