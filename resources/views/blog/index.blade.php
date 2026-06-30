<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    {{ __('Blog & News') }}
                </h2>
                <p class="text-sm text-gray-500 mt-1">Stay updated with the latest from Fine Air</p>
            </div>
            <div class="flex items-center gap-3">
                <div class="relative">
                    <input type="text" placeholder="Search blog..." 
                           class="text-sm border rounded-lg px-4 py-2 pr-10 focus:outline-none focus:ring-2 focus:ring-blue-500 w-48 sm:w-auto">
                    <svg class="w-4 h-4 text-gray-400 absolute right-3 top-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </div>
                <a href="#" class="text-sm bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
                    Subscribe
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <!-- Featured Blogs - Hero Section -->
            @if(isset($featuredBlogs) && $featuredBlogs->count() > 0)
            <div class="mb-10">
                <div class="flex items-center gap-2 mb-4">
                    <svg class="w-5 h-5 text-yellow-500" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87L18.18 22 12 18.27 5.82 22 7 14.14l-5-4.87 6.91-1.01L12 2z"/></svg>
                    <h3 class="text-xl font-bold text-gray-800">Featured Articles</h3>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    @foreach($featuredBlogs as $featuredBlog)
                        @php
                            $imageUrl = $featuredBlog->featured_image
                                ? asset('storage/' . $featuredBlog->featured_image)
                                : null;
                        @endphp
                        <div class="group bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-2xl transition-all duration-300 hover:-translate-y-1">
                            <div class="relative overflow-hidden bg-gray-100" style="min-height: 224px;">
                                @if($imageUrl)
                                    <img src="{{ $imageUrl }}"
                                         alt="{{ $featuredBlog->title }}"
                                         class="w-full h-56 object-cover group-hover:scale-105 transition duration-500"
                                         onerror="this.onerror=null; this.style.display='none'; this.nextElementSibling.style.display='flex'">
                                    <div class="w-full h-56 bg-gray-100 items-center justify-center text-gray-400 text-sm" style="display:none;">
                                        <span>No image available</span>
                                    </div>
                                @else
                                    <div class="w-full h-56 object-contain bg-white group-hover:scale-105 transition duration-500">
                                        No image available
                                    </div>
                                @endif
                                <div class="absolute top-3 right-3">
                                    <span class="bg-yellow-400 text-yellow-900 text-xs font-bold px-3 py-1 rounded-full shadow-lg flex items-center gap-1">
                                        <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87L18.18 22 12 18.27 5.82 22 7 14.14l-5-4.87 6.91-1.01L12 2z"/></svg>
                                        Featured
                                    </span>
                                </div>
                            </div>
                            <div class="p-6">
                                <div class="flex items-center gap-2 mb-2">
                                    <span class="text-xs font-semibold bg-blue-100 text-blue-700 px-3 py-1 rounded-full">
                                        {{ $featuredBlog->category ?? 'General' }}
                                    </span>
                                    <span class="text-xs text-gray-400">•</span>
                                    <span class="text-xs text-gray-500">{{ $featuredBlog->created_at->diffForHumans() }}</span>
                                </div>
                                <h4 class="text-lg font-bold mb-2 group-hover:text-blue-600 transition line-clamp-2">
                                    <a href="{{ route('blog.show', $featuredBlog->slug) }}">{{ $featuredBlog->title }}</a>
                                </h4>
                                <p class="text-sm text-gray-600 line-clamp-2">{{ Str::limit($featuredBlog->excerpt ?? strip_tags($featuredBlog->content), 120) }}</p>
                                <div class="flex justify-between items-center mt-4 pt-4 border-t">
                                    <div class="flex items-center gap-2">
                                        <div class="w-6 h-6 rounded-full bg-gradient-to-r from-blue-500 to-purple-600 flex items-center justify-center text-white text-xs font-bold">
                                            {{ substr($featuredBlog->author ?? 'A', 0, 1) }}
                                        </div>
                                        <span class="text-xs text-gray-500">{{ $featuredBlog->author ?? 'Admin' }}</span>
                                    </div>
                                    <span class="text-xs text-gray-500 flex items-center gap-1">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                        {{ ceil(str_word_count(strip_tags($featuredBlog->content)) / 200) }} min read
                                    </span>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            @endif

            <!-- Categories Filter -->
            @if(isset($categories) && $categories->count() > 0)
            <div class="mb-8">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="text-sm font-medium text-gray-700 mr-2 flex items-center gap-1"><svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"/></svg> Categories:</span>
                    <a href="{{ route('blog.index') }}" 
                       class="px-4 py-2 bg-blue-600 text-white rounded-full text-sm hover:bg-blue-700 transition shadow-sm hover:shadow-md flex items-center gap-1">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                        All
                    </a>
                    @foreach($categories as $category)
                        <a href="{{ route('blog.category', $category) }}" 
                           class="px-4 py-2 bg-gray-100 text-gray-700 rounded-full text-sm hover:bg-gray-200 hover:text-gray-900 transition flex items-center gap-1 shadow-sm hover:shadow-md">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                            {{ $category }}
                        </a>
                    @endforeach
                </div>
            </div>
            @endif

            <!-- All Blogs Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($blogs as $blog)
                    @php
                        $imageUrl = $blog->featured_image
                            ? asset('storage/' . $blog->featured_image)
                            : null;
                    @endphp
                    <div class="group bg-white rounded-xl shadow-md overflow-hidden hover:shadow-xl transition-all duration-300 hover:-translate-y-1">
                        <div class="relative overflow-hidden bg-gray-100" style="min-height: 192px;">
                            @if($imageUrl)
                                <img src="{{ $imageUrl }}"
                                     alt="{{ $blog->title }}"
                                     class="w-full h-48 object-cover group-hover:scale-105 transition duration-500"
                                     onerror="this.onerror=null; this.style.display='none'; this.nextElementSibling.style.display='flex'">
                                <div class="w-full h-48 bg-gray-100 items-center justify-center text-gray-400 text-sm" style="display:none;">
                                    <span>No image available</span>
                                </div>
                            @else
                                <div class="w-full h-56 object-contain bg-white group-hover:scale-105 transition duration-500">
                                    No image available
                                </div>
                            @endif
                            @if($blog->is_featured)
                                <div class="absolute top-2 right-2">
                                    <span class="bg-yellow-400 text-yellow-900 text-xs font-bold px-2 py-1 rounded-full shadow flex items-center gap-0.5">
                                        <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87L18.18 22 12 18.27 5.82 22 7 14.14l-5-4.87 6.91-1.01L12 2z"/></svg>
                                    </span>
                                </div>
                            @endif
                        </div>
                        <div class="p-5">
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-xs font-semibold bg-blue-50 text-blue-600 px-3 py-1 rounded-full">
                                    {{ $blog->category ?? 'General' }}
                                </span>
                                @if($blog->is_featured)
                                    <span class="text-xs bg-yellow-100 text-yellow-700 px-2 py-1 rounded-full">Featured</span>
                                @endif
                            </div>
                            <h4 class="text-lg font-bold mb-2 group-hover:text-blue-600 transition line-clamp-2">
                                <a href="{{ route('blog.show', $blog->slug) }}">{{ $blog->title }}</a>
                            </h4>
                            <p class="text-sm text-gray-600 line-clamp-2 mb-3">{{ Str::limit($blog->excerpt ?? strip_tags($blog->content), 100) }}</p>
                            <div class="flex justify-between items-center pt-3 border-t">
                                <div class="flex items-center gap-2">
                                    <div class="w-6 h-6 rounded-full bg-gradient-to-r from-blue-500 to-purple-600 flex items-center justify-center text-white text-xs font-bold">
                                        {{ substr($blog->author ?? 'A', 0, 1) }}
                                    </div>
                                    <span class="text-xs text-gray-500">{{ $blog->author ?? 'Admin' }}</span>
                                    <span class="text-xs text-gray-300">•</span>
                                    <span class="text-xs text-gray-500">{{ $blog->created_at->format('M d, Y') }}</span>
                                </div>
                                <span class="text-xs text-gray-500 flex items-center gap-1">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    {{ ceil(str_word_count(strip_tags($blog->content)) / 200) }} min read
                                </span>
                            </div>
                            <div class="mt-3">
                                <a href="{{ route('blog.show', $blog->slug) }}" 
                                   class="text-blue-600 hover:text-blue-800 text-sm font-medium inline-flex items-center gap-1 group-hover:gap-2 transition-all">
                                    Read More 
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-3 text-center py-16">
                        <div class="text-6xl mb-4">🌀</div>
                        <h3 class="text-2xl font-bold text-gray-700 mb-2">No Blog Posts Yet</h3>
                        <p class="text-gray-500">Check back soon for exciting articles and updates about fans!</p>
                    </div>
                @endforelse
            </div>

            <!-- Pagination -->
            @if($blogs->hasPages())
            <div class="mt-8 flex justify-center">
                {{ $blogs->links() }}
            </div>
            @endif

            <!-- Newsletter Section -->
            <div class="mt-12 bg-teal-700 rounded-2xl px-8 py-14 text-white shadow-xl">
                <div class="flex flex-col md:flex-row items-center justify-between gap-6">
                    <div>
                        <h3 class="text-4xl font-bold mb-2 flex items-center gap-2">
                            Subscribe to Our Newsletter
                        </h3>
                        <p class="text-blue-100">Get the latest updates, offers, and fan tips directly in your inbox.</p>
                    </div>
                    <div class="flex w-full md:w-auto gap-3">
                        <input type="email" placeholder="Enter your email" 
                               class="flex-1 md:w-64 px-4 py-3 rounded-lg text-gray-800 focus:outline-none focus:ring-2 focus:ring-white shadow-lg">
                        <button class="bg-white text-blue-600 px-6 py-3 rounded-lg font-semibold hover:bg-blue-50 transition shadow-lg hover:shadow-xl">
                            Subscribe
                        </button>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>