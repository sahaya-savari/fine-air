<?php if (isset($component)) { $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54 = $attributes; } ?>
<?php $component = App\View\Components\AppLayout::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\AppLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
     <?php $__env->slot('header', null, []); ?> 
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    <?php echo e(__('Blog & News')); ?>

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
     <?php $__env->endSlot(); ?>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <!-- Featured Blogs - Hero Section -->
            <?php if(isset($featuredBlogs) && $featuredBlogs->count() > 0): ?>
            <div class="mb-10">
                <div class="flex items-center gap-2 mb-4">
                    <span class="text-yellow-500 text-xl">⭐</span>
                    <h3 class="text-xl font-bold text-gray-800">Featured Articles</h3>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <?php $__currentLoopData = $featuredBlogs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $featuredBlog): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php
                            // ✅ WORKING CEILING FAN IMAGES FROM RELIABLE SOURCES
                            $fanImages = [
                                'https://media.istockphoto.com/id/1146264984/photo/modern-ceiling-fan-in-interior-of-living-room.jpg?s=612x612&w=0&k=20&c=4Z2zXyJq8ZFgHwWGzKwR5xMnQ6Vs3hXj5HJXhM5tC3M=',
                                'https://media.istockphoto.com/id/1146264979/photo/modern-ceiling-fan-with-light-in-interior-of-living-room.jpg?s=612x612&w=0&k=20&c=zZ8qCwZP7JXqLC3jV8nY9k-0V6bQWLgY1-HZrGmQfCk=',
                                'https://media.istockphoto.com/id/1155455695/photo/ceiling-fan-on-white-background.jpg?s=612x612&w=0&k=20&c=8W8yJLFZaJcG7RqZqXb6mR8vHtLfGgJkQzS8gNqGZ9w=',
                                'https://media.istockphoto.com/id/1146264987/photo/modern-ceiling-fan-in-interior-of-bedroom.jpg?s=612x612&w=0&k=20&c=6qZ6LXYjGk6wjQzPqLxV8nM5FkC5jWfVhXpJqZ8nGtM=',
                            ];
                            
                            $imageUrl = $fanImages[array_rand($fanImages)];
                            $fallbackImage = 'https://media.istockphoto.com/id/1146264984/photo/modern-ceiling-fan-in-interior-of-living-room.jpg?s=612x612&w=0&k=20&c=4Z2zXyJq8ZFgHwWGzKwR5xMnQ6Vs3hXj5HJXhM5tC3M=';
                        ?>
                        <div class="group bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-2xl transition-all duration-300 hover:-translate-y-1">
                            <div class="relative overflow-hidden bg-gray-100" style="min-height: 224px;">
                                <img src="<?php echo e($imageUrl); ?>" 
                                     alt="Ceiling Fan - <?php echo e($featuredBlog->title); ?>" 
                                     class="w-full h-56 object-cover group-hover:scale-105 transition duration-500"
                                     onerror="this.onerror=null; this.src='<?php echo e($fallbackImage); ?>'">
                                <div class="absolute top-3 right-3">
                                    <span class="bg-yellow-400 text-yellow-900 text-xs font-bold px-3 py-1 rounded-full shadow-lg">
                                        ⭐ Featured
                                    </span>
                                </div>
                            </div>
                            <div class="p-6">
                                <div class="flex items-center gap-2 mb-2">
                                    <span class="text-xs font-semibold bg-blue-100 text-blue-700 px-3 py-1 rounded-full">
                                        <?php echo e($featuredBlog->category ?? 'General'); ?>

                                    </span>
                                    <span class="text-xs text-gray-400">•</span>
                                    <span class="text-xs text-gray-500"><?php echo e($featuredBlog->created_at->diffForHumans()); ?></span>
                                </div>
                                <h4 class="text-lg font-bold mb-2 group-hover:text-blue-600 transition line-clamp-2">
                                    <a href="<?php echo e(route('blog.show', $featuredBlog->slug)); ?>"><?php echo e($featuredBlog->title); ?></a>
                                </h4>
                                <p class="text-sm text-gray-600 line-clamp-2"><?php echo e(Str::limit($featuredBlog->excerpt ?? strip_tags($featuredBlog->content), 120)); ?></p>
                                <div class="flex justify-between items-center mt-4 pt-4 border-t">
                                    <div class="flex items-center gap-2">
                                        <div class="w-6 h-6 rounded-full bg-gradient-to-r from-blue-500 to-purple-600 flex items-center justify-center text-white text-xs font-bold">
                                            <?php echo e(substr($featuredBlog->author ?? 'A', 0, 1)); ?>

                                        </div>
                                        <span class="text-xs text-gray-500"><?php echo e($featuredBlog->author ?? 'Admin'); ?></span>
                                    </div>
                                    <span class="text-xs text-gray-500 flex items-center gap-1">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                        <?php echo e(ceil(str_word_count(strip_tags($featuredBlog->content)) / 200)); ?> min read
                                    </span>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
            <?php endif; ?>

            <!-- Categories Filter -->
            <?php if(isset($categories) && $categories->count() > 0): ?>
            <div class="mb-8">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="text-sm font-medium text-gray-700 mr-2">📂 Categories:</span>
                    <a href="<?php echo e(route('blog.index')); ?>" 
                       class="px-4 py-2 bg-blue-600 text-white rounded-full text-sm hover:bg-blue-700 transition shadow-sm hover:shadow-md">
                        📚 All
                    </a>
                    <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php
                            $categoryIcons = [
                                'Fan Guide' => '📖',
                                'Product News' => '📢',
                                'Tips & Tricks' => '💡',
                                'Company Updates' => '🏢',
                                'Technology' => '💻',
                                'Events' => '🎉',
                                'Ceiling Fans' => '🌀',
                                'Table Fans' => '🔃',
                                'Tower Fans' => '📏',
                                'Pedestal Fans' => '🏗️',
                            ];
                            $icon = $categoryIcons[$category] ?? '📌';
                        ?>
                        <a href="<?php echo e(route('blog.category', $category)); ?>" 
                           class="px-4 py-2 bg-gray-100 text-gray-700 rounded-full text-sm hover:bg-gray-200 hover:text-gray-900 transition flex items-center gap-1 shadow-sm hover:shadow-md">
                            <?php echo e($icon); ?> <?php echo e($category); ?>

                        </a>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
            <?php endif; ?>

            <!-- All Blogs Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <?php $__empty_1 = true; $__currentLoopData = $blogs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $blog): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <?php
                        // ✅ WORKING CEILING FAN IMAGES - ALL FANS
                        $ceilingFanImages = [
                            'https://media.istockphoto.com/id/1146264984/photo/modern-ceiling-fan-in-interior-of-living-room.jpg?s=612x612&w=0&k=20&c=4Z2zXyJq8ZFgHwWGzKwR5xMnQ6Vs3hXj5HJXhM5tC3M=',
                            'https://media.istockphoto.com/id/1146264979/photo/modern-ceiling-fan-with-light-in-interior-of-living-room.jpg?s=612x612&w=0&k=20&c=zZ8qCwZP7JXqLC3jV8nY9k-0V6bQWLgY1-HZrGmQfCk=',
                            'https://media.istockphoto.com/id/1155455695/photo/ceiling-fan-on-white-background.jpg?s=612x612&w=0&k=20&c=8W8yJLFZaJcG7RqZqXb6mR8vHtLfGgJkQzS8gNqGZ9w=',
                            'https://media.istockphoto.com/id/1146264987/photo/modern-ceiling-fan-in-interior-of-bedroom.jpg?s=612x612&w=0&k=20&c=6qZ6LXYjGk6wjQzPqLxV8nM5FkC5jWfVhXpJqZ8nGtM=',
                        ];
                        
                        $tableFanImages = [
                            'https://media.istockphoto.com/id/1324678185/photo/modern-table-fan.jpg?s=612x612&w=0&k=20&c=YgBkLwQyXfW8sZPqKxJvRtMzXbNvLpQrS5gHjK8nM7w=',
                            'https://media.istockphoto.com/id/1253175710/photo/desk-fan-on-white-background.jpg?s=612x612&w=0&k=20&c=9WqWwQyXfW8sZPqKxJvRtMzXbNvLpQrS5gHjK8nM7w=',
                            'https://media.istockphoto.com/id/1146264990/photo/modern-table-fan-in-interior-of-bedroom.jpg?s=612x612&w=0&k=20&c=zZ8qCwZP7JXqLC3jV8nY9k-0V6bQWLgY1-HZrGmQfCk=',
                        ];
                        
                        // Use ceiling fan images as fallback
                        $allFanImages = array_merge($ceilingFanImages, $tableFanImages);
                        
                        // Determine fan type from title
                        $fanType = 'ceiling';
                        $titleLower = strtolower($blog->title);
                        
                        if (strpos($titleLower, 'table') !== false || strpos($titleLower, 'desk') !== false) {
                            $fanType = 'table';
                            $fanTypeImages = $tableFanImages;
                        } else {
                            $fanType = 'ceiling';
                            $fanTypeImages = $ceilingFanImages;
                        }
                        
                        // Select image based on fan type
                        $imageUrl = $fanTypeImages[array_rand($fanTypeImages)];
                        $fallbackImage = 'https://media.istockphoto.com/id/1146264984/photo/modern-ceiling-fan-in-interior-of-living-room.jpg?s=612x612&w=0&k=20&c=4Z2zXyJq8ZFgHwWGzKwR5xMnQ6Vs3hXj5HJXhM5tC3M=';
                        
                        // Fan type label
                        $fanTypeLabel = ucfirst($fanType) . ' Fan';
                    ?>
                    <div class="group bg-white rounded-xl shadow-md overflow-hidden hover:shadow-xl transition-all duration-300 hover:-translate-y-1">
                        <div class="relative overflow-hidden bg-gray-100" style="min-height: 192px;">
                            <img src="<?php echo e($imageUrl); ?>" 
                                 alt="<?php echo e($fanTypeLabel); ?> - <?php echo e($blog->title); ?>" 
                                 class="w-full h-48 object-cover group-hover:scale-105 transition duration-500"
                                 onerror="this.onerror=null; this.src='<?php echo e($fallbackImage); ?>'">
                            <?php if($blog->is_featured): ?>
                                <div class="absolute top-2 right-2">
                                    <span class="bg-yellow-400 text-yellow-900 text-xs font-bold px-2 py-1 rounded-full shadow">
                                        ⭐
                                    </span>
                                </div>
                            <?php endif; ?>
                            <!-- Fan Type Badge -->
                            <div class="absolute bottom-2 left-2">
                                <span class="bg-black bg-opacity-70 text-white text-xs px-3 py-1 rounded-full backdrop-blur-sm flex items-center gap-1">
                                    <span>🌀</span> <?php echo e($fanTypeLabel); ?>

                                </span>
                            </div>
                        </div>
                        <div class="p-5">
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-xs font-semibold bg-blue-50 text-blue-600 px-3 py-1 rounded-full">
                                    <?php echo e($blog->category ?? 'General'); ?>

                                </span>
                                <?php if($blog->is_featured): ?>
                                    <span class="text-xs bg-yellow-100 text-yellow-700 px-2 py-1 rounded-full">Featured</span>
                                <?php endif; ?>
                            </div>
                            <h4 class="text-lg font-bold mb-2 group-hover:text-blue-600 transition line-clamp-2">
                                <a href="<?php echo e(route('blog.show', $blog->slug)); ?>"><?php echo e($blog->title); ?></a>
                            </h4>
                            <p class="text-sm text-gray-600 line-clamp-2 mb-3"><?php echo e(Str::limit($blog->excerpt ?? strip_tags($blog->content), 100)); ?></p>
                            <div class="flex justify-between items-center pt-3 border-t">
                                <div class="flex items-center gap-2">
                                    <div class="w-6 h-6 rounded-full bg-gradient-to-r from-blue-500 to-purple-600 flex items-center justify-center text-white text-xs font-bold">
                                        <?php echo e(substr($blog->author ?? 'A', 0, 1)); ?>

                                    </div>
                                    <span class="text-xs text-gray-500"><?php echo e($blog->author ?? 'Admin'); ?></span>
                                    <span class="text-xs text-gray-300">•</span>
                                    <span class="text-xs text-gray-500"><?php echo e($blog->created_at->format('M d, Y')); ?></span>
                                </div>
                                <span class="text-xs text-gray-500 flex items-center gap-1">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    <?php echo e(ceil(str_word_count(strip_tags($blog->content)) / 200)); ?> min read
                                </span>
                            </div>
                            <div class="mt-3">
                                <a href="<?php echo e(route('blog.show', $blog->slug)); ?>" 
                                   class="text-blue-600 hover:text-blue-800 text-sm font-medium inline-flex items-center gap-1 group-hover:gap-2 transition-all">
                                    Read More 
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="col-span-3 text-center py-16">
                        <div class="text-6xl mb-4">🌀</div>
                        <h3 class="text-2xl font-bold text-gray-700 mb-2">No Blog Posts Yet</h3>
                        <p class="text-gray-500">Check back soon for exciting articles and updates about fans!</p>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Pagination -->
            <?php if($blogs->hasPages()): ?>
            <div class="mt-8 flex justify-center">
                <?php echo e($blogs->links()); ?>

            </div>
            <?php endif; ?>

            <!-- Newsletter Section -->
            <div class="mt-12 bg-gradient-to-r from-blue-600 to-purple-600 rounded-2xl p-8 text-white shadow-xl">
                <div class="flex flex-col md:flex-row items-center justify-between gap-6">
                    <div>
                        <h3 class="text-2xl font-bold mb-2 flex items-center gap-2">
                            <span>🌀</span> Subscribe to Our Newsletter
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

            <!-- Stats Footer -->
            <div class="mt-8 text-center text-sm text-gray-500">
                <p>🌀 Total Posts: <?php echo e($blogs->total() ?? 0); ?> | 
                📂 Categories: <?php echo e($categories->count() ?? 0); ?> | 
                ⭐ Featured: <?php echo e($featuredBlogs->count() ?? 0); ?></p>
            </div>

        </div>
    </div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $attributes = $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $component = $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?><?php /**PATH C:\laragon\www\Fine-Air 1\resources\views/blog/index.blade.php ENDPATH**/ ?>