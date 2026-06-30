<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ $blog->title }}
            </h2>
            <div class="flex items-center gap-3">
                <a href="{{ route('blog.index') }}" 
                   class="text-sm text-gray-600 hover:text-blue-600 flex items-center gap-1">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Back to Blog
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
                
                <!-- Featured Image -->
                @php
                    $imageUrl = $blog->featured_image
                        ? asset('storage/' . $blog->featured_image)
                        : null;
                @endphp

                @if($imageUrl)
                <div class="relative bg-gray-100">
                    <img src="{{ $imageUrl }}"
                         alt="{{ $blog->title }}"
                         class="w-full h-[400px] object-contain bg-white"
                         onerror="this.onerror=null; this.style.display='none'; this.nextElementSibling.style.display='flex'">
                    <div class="w-full h-[400px] bg-gray-100 items-center justify-center text-gray-400 text-sm" style="display:none;">
                        <span>No image available</span>
                    </div>
                    @if($blog->is_featured)
                        <div class=\"absolute top-4 right-4 bg-yellow-500 text-white px-4 py-2 rounded-lg font-semibold shadow-lg flex items-center gap-2\">
                            <svg class=\"w-4 h-4\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                                <path d=\"M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.286 3.957a1 1 0 00.95.69h4.162c.969 0 1.371 1.24.588 1.81l-3.37 2.448a1 1 0 00-.364 1.118l1.287 3.957c.3.922-.755 1.688-1.54 1.118l-3.37-2.448a1 1 0 00-1.175 0l-3.37 2.448c-.784.57-1.838-.197-1.539-1.118l1.287-3.957a1 1 0 00-.364-1.118L2.05 9.384c-.783-.57-.38-1.81.588-1.81h4.162a1 1 0 00.95-.69l1.286-3.957z\"/>
                            </svg>
                        </div>
                    @endif
                </div>
                @endif

                <div class="p-8 md:p-12">
                    <!-- Meta Info -->
                    <div class="flex flex-wrap items-center gap-2 text-sm text-gray-500 mb-6">
                        <span class="bg-blue-100 text-blue-700 px-4 py-1.5 rounded-full font-medium">
                            {{ $blog->category ?? 'General' }}
                        </span>
                        <span class="text-gray-300">•</span>
                        <span class="flex items-center gap-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                            {{ $blog->created_at->format('M d, Y') }}
                        </span>
                        <span class="text-gray-300">•</span>
                        <span class="flex items-center gap-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                            </svg>
                            {{ ceil(str_word_count(strip_tags($blog->content)) / 200) }} min read
                        </span>
                        <span class="text-gray-300">•</span>
                        <span class="flex items-center gap-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                            </svg>
                            {{ $blog->views }} views
                        </span>
                    </div>

                    <!-- Title -->
                    <h1 class="text-4xl md:text-5xl font-bold text-gray-900 mb-6 leading-tight">
                        {{ $blog->title }}
                    </h1>

                    <!-- Author -->
                    <div class="flex items-center gap-4 mb-8 p-4 bg-gray-50 rounded-xl">
                        <div class="w-14 h-14 bg-gradient-to-r from-blue-500 to-purple-600 rounded-full flex items-center justify-center text-white text-xl font-bold">
                            {{ substr($blog->author ?? 'Admin', 0, 1) }}
                        </div>
                        <div>
                            <p class="font-semibold text-gray-800">{{ $blog->author ?? 'Admin' }}</p>
                            <p class="text-sm text-gray-500">Published on {{ $blog->created_at->format('F d, Y') }}</p>
                        </div>
                    </div>

                    <!-- Content -->
                    <div class="prose prose-lg max-w-none prose-headings:text-gray-800 prose-a:text-blue-600 prose-img:rounded-xl">
                        {!! $blog->content !!}
                    </div>

                    <!-- Share Buttons -->
                    <div class="mt-10 pt-8 border-t">
                        <p class="text-sm font-semibold text-gray-700 mb-4">Share this article:</p>
                        <div class="flex flex-wrap gap-3">
                            <a href="https://twitter.com/intent/tweet?text={{ urlencode($blog->title) }}&url={{ urlencode(url()->current()) }}" 
                               target="_blank" 
                               class="bg-[#1DA1F2] hover:bg-[#1a8cd8] text-white px-5 py-2.5 rounded-lg text-sm font-medium transition flex items-center gap-2">
                                <svg class=\"w-4 h-4\" fill=\"currentColor\" viewBox=\"0 0 24 24\"><path d=\"M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z\"/></svg>
                               Twitter
                            </a>
                            <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}" 
                               target="_blank" 
                               class="bg-[#1877F2] hover:bg-[#166fe5] text-white px-5 py-2.5 rounded-lg text-sm font-medium transition flex items-center gap-2">
                                <svg class=\"w-4 h-4\" fill=\"currentColor\" viewBox=\"0 0 24 24\"><path d=\"M22.675 0H1.325C.593 0 0 .593 0 1.325v21.351C0 23.407.593 24 1.325 24H12.82v-9.294H9.692v-3.622h3.128V8.413c0-3.1 1.893-4.788 4.659-4.788 1.325 0 2.463.099 2.795.143v3.24l-1.918.001c-1.504 0-1.795.715-1.795 1.763v2.313h3.587l-.467 3.622h-3.12V24h6.116C23.407 24 24 23.407 24 22.676V1.325C24 .593 23.407 0 22.675 0z\"/></svg>
                               Facebook
                            </a>
                            <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode(url()->current()) }}" 
                               target="_blank" 
                               class="bg-[#0A66C2] hover:bg-[#0958a8] text-white px-5 py-2.5 rounded-lg text-sm font-medium transition flex items-center gap-2">
                                <svg class=\"w-4 h-4\" fill=\"currentColor\" viewBox=\"0 0 24 24\"><path d=\"M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 01-2.063-2.065 2.063 2.063 0 112.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z\"/></svg>
                               LinkedIn
                            </a>
                            <a href="https://api.whatsapp.com/send?text={{ urlencode($blog->title . ' - ' . url()->current()) }}" 
                               target="_blank" 
                               class="bg-[#25D366] hover:bg-[#20bd5a] text-white px-5 py-2.5 rounded-lg text-sm font-medium transition flex items-center gap-2">
                                <svg class=\"w-4 h-4\" fill=\"currentColor\" viewBox=\"0 0 24 24\"><path d=\"M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z\"/></svg>
                                WhatsApp
                            </a>
                    
                        </div>
                    </div>
                </div>
            </div>

            <!-- Related Posts -->
            @if(isset($relatedBlogs) && $relatedBlogs->count() > 0)
            <div class="mt-12">
                <h3 class="text-2xl font-bold text-gray-800 mb-6 flex items-center gap-2">
                    <svg class=\"w-6 h-6 text-blue-600\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                        <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25\"></path>
                    </svg>
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    @foreach($relatedBlogs as $related)
                        @php
                            $relatedImageUrl = $related->featured_image
                                ? asset('storage/' . $related->featured_image)
                                : null;
                        @endphp
                        <div class="group bg-white rounded-xl shadow-md overflow-hidden hover:shadow-xl transition">
                            @if($relatedImageUrl)
                                <img src="{{ $relatedImageUrl }}"
                                     alt="{{ $related->title }}"
                                     class="w-full h-40 object-contain bg-white group-hover:scale-105 transition duration-500"
                                     onerror="this.onerror=null; this.style.display='none'; this.nextElementSibling.style.display='flex'">
                                <div class="w-full h-40 bg-gray-100 items-center justify-center text-gray-400 text-sm" style="display:none;">
                                    <span>No image</span>
                                </div>
                            @else
                                <div class="w-full h-40 flex items-center justify-center bg-gray-100 text-gray-400 text-sm">
                                    No image available
                                </div>
                            @endif
                            <div class="p-4">
                                <h4 class="font-bold group-hover:text-blue-600 transition">
                                    <a href="{{ route('blog.show', $related->slug) }}">{{ $related->title }}</a>
                                </h4>
                                <p class="text-xs text-gray-500 mt-1">{{ $related->created_at->format('M d, Y') }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            @endif

        </div>
    </div>
</x-app-layout>