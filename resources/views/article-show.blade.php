<x-layout>
    <!-- Main Editorial Container with high-end print-media font configuration -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 antialiased font-serif">

        <!-- 12-Column Responsive Editorial Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">

            <!-- Left Side: Main Article Container (Spans 8 of 12 columns on desktop) -->
            <article class="lg:col-span-8 min-w-0 border-b border-gray-200 pb-12 lg:border-b-0 lg:pb-0">

                <!-- Article Header Layout -->
                <header class="mb-8">
                    <!-- Premium Editorial Title -->
                    <h1
                        class="text-3xl sm:text-4xl lg:text-5xl font-black text-gray-950 tracking-tight leading-tight mb-6">
                        {{ $article->title }}
                    </h1>

                    <!-- Meta Info Panel: Author & Timestamp Row -->
                    <div
                        class="flex flex-wrap items-center justify-between gap-4 border-y border-gray-200 py-3 font-sans text-xs">
                        <!-- Author Block -->
                        <div class="flex items-center gap-3">
                            <div
                                class="w-7 h-7 rounded-full overflow-hidden bg-gray-100 border border-gray-200 grayscale">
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
                            <span class="text-gray-500 font-medium">By <span
                                    class="text-gray-900 font-bold uppercase tracking-wider">{{ $article->author->name }}</span></span>
                        </div>

                        <!-- Publication Date -->
                        <div class="flex items-center text-gray-500 font-medium">
                            <time datetime="{{ $article->created_at->toIso8601String() }}">
                                {{ $article->created_at->format('F d, Y') }}
                            </time>
                        </div>
                    </div>
                </header>

                <!-- Main Featured Image (Framed layout with subtle borders instead of heavy rounded shapes) -->
                <div class="mb-8 relative bg-gray-50 overflow-hidden border border-black/5">
                    <img class="w-full h-auto max-h-[540px] object-cover object-center mix-blend-multiply"
                        src="{{ asset('storage/' . $article->image) }}" alt="{{ $article->title }}">
                </div>

                <!-- Rich Text Article Content Body optimized for premium reading layout -->
                <div
                    class="prose prose-stone prose-lg max-w-none text-gray-900 leading-relaxed font-normal selection:bg-purple-100 first-letter:text-5xl first-letter:font-bold first-letter:float-left first-letter:mr-3 first-letter:text-[#610461]">
                    {!! $article->content !!}
                </div>
            </article>

            <!-- Right Side: Sidebar Column (Spans 4 of 12 columns on desktop) -->
            <aside
                class="lg:col-span-4 min-w-0 lg:sticky lg:top-6 lg:border-l lg:border-gray-200 lg:pl-8 firs space-y-8 font-sans">

                <!-- Sidebar Title Section -->
                <div class="border-b border-black pb-1.5 flex items-baseline justify-between">
                    <h2 class="text-xs font-black uppercase tracking-widest text-black">Advertisements</h2>
                </div>

                <!-- Advertisement Banner Feed -->
                <div class="space-y-6">
                    @foreach ($advertises as $advertise)
                        <a href="{{ $advertise->redirect_link }}" target="_blank" rel="noopener noreferrer">
                            <div
                                class="group block relative border border-gray-200 p-1 bg-white hover:border-gray-300 transition-colors duration-200 ease">

                                <!-- Image Wrapper for Purple Tint -->
                                <div class="bg-purple-300 overflow-hidden">
                                    <img src="{{ asset('storage/' . $advertise->banner) }}"
                                        alt="{{ $advertise->company_name }}"
                                        class="w-full h-auto object-cover grayscale opacity-90 mix-blend-multiply group-hover:grayscale-0 group-hover:opacity-100 group-hover:mix-blend-normal transition-all duration-300">
                                </div>

                                <!-- Label remains clean and untouched -->
                                <div
                                    class="mt-1 text-[9px] font-bold tracking-wider text-gray-400 uppercase text-center block">
                                    Advertisement
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
            </aside>

        </div>
    </main>
</x-layout>
