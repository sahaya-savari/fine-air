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
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                <?php echo e($blog->title); ?>

            </h2>
            <div class="flex items-center gap-3">
                <a href="<?php echo e(route('blog.index')); ?>" 
                   class="text-sm text-gray-600 hover:text-blue-600 flex items-center gap-1">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Back to Blog
                </a>
            </div>
        </div>
     <?php $__env->endSlot(); ?>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
                
                <!-- Featured Image -->
                <?php
                    // ✅ REAL FAN IMAGES - Using direct working URLs
                    $fanImages = [
                        'Top 5 Ceiling Fans for Summer 2026' => 'https://images.pexels.com/photos/2764510/pexels-photo-2764510.jpeg?w=800&h=500&fit=crop&crop=center',
                        'How to Choose the Right Fan for Your Room' => 'https://images.pexels.com/photos/2764514/pexels-photo-2764514.jpeg?w=800&h=500&fit=crop&crop=center',
                        'Fine Air Launches New Eco-Friendly Fan Series' => 'https://images.pexels.com/photos/2764512/pexels-photo-2764512.jpeg?w=800&h=500&fit=crop&crop=center',
                        '5 Tips to Maintain Your Ceiling Fan' => 'https://images.pexels.com/photos/2764511/pexels-photo-2764511.jpeg?w=800&h=500&fit=crop&crop=center',
                        'Fine Air Celebrates 10 Years of Excellence' => 'https://images.pexels.com/photos/3183198/pexels-photo-3183198.jpeg?w=800&h=500&fit=crop&crop=center',
                        'Smart Fans: The Future of Home Cooling' => 'https://images.pexels.com/photos/2764513/pexels-photo-2764513.jpeg?w=800&h=500&fit=crop&crop=center',
                        'Summer Sale: Up to 40% Off on All Fans' => 'https://images.pexels.com/photos/2764515/pexels-photo-2764515.jpeg?w=800&h=500&fit=crop&crop=center',
                    ];
                    
                    $fallbackImages = [
                        'https://images.pexels.com/photos/2764510/pexels-photo-2764510.jpeg?w=800&h=500&fit=crop&crop=center',
                        'https://images.pexels.com/photos/2764514/pexels-photo-2764514.jpeg?w=800&h=500&fit=crop&crop=center',
                    ];
                    
                    $imageUrl = $fanImages[$blog->title] ?? $fallbackImages[0];
                ?>

                <div class="relative bg-gray-100">
                    <img src="<?php echo e($imageUrl); ?>" 
                         alt="<?php echo e($blog->title); ?>" 
                         class="w-full h-[400px] object-cover"
                         onerror="this.src='<?php echo e($fallbackImages[0]); ?>'">
                    <?php if($blog->is_featured): ?>
                        <div class="absolute top-4 right-4 bg-yellow-500 text-white px-4 py-2 rounded-lg font-semibold shadow-lg">
                            ⭐ Featured
                        </div>
                    <?php endif; ?>
                </div>

                <div class="p-8 md:p-12">
                    <!-- Meta Info -->
                    <div class="flex flex-wrap items-center gap-2 text-sm text-gray-500 mb-6">
                        <span class="bg-blue-100 text-blue-700 px-4 py-1.5 rounded-full font-medium">
                            <?php echo e($blog->category ?? 'General'); ?>

                        </span>
                        <span class="text-gray-300">•</span>
                        <span class="flex items-center gap-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                            <?php echo e($blog->created_at->format('M d, Y')); ?>

                        </span>
                        <span class="text-gray-300">•</span>
                        <span class="flex items-center gap-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                            </svg>
                            <?php echo e(ceil(str_word_count(strip_tags($blog->content)) / 200)); ?> min read
                        </span>
                        <span class="text-gray-300">•</span>
                        <span class="flex items-center gap-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                            </svg>
                            <?php echo e($blog->views); ?> views
                        </span>
                    </div>

                    <!-- Title -->
                    <h1 class="text-4xl md:text-5xl font-bold text-gray-900 mb-6 leading-tight">
                        <?php echo e($blog->title); ?>

                    </h1>

                    <!-- Author -->
                    <div class="flex items-center gap-4 mb-8 p-4 bg-gray-50 rounded-xl">
                        <div class="w-14 h-14 bg-gradient-to-r from-blue-500 to-purple-600 rounded-full flex items-center justify-center text-white text-xl font-bold">
                            <?php echo e(substr($blog->author ?? 'Admin', 0, 1)); ?>

                        </div>
                        <div>
                            <p class="font-semibold text-gray-800"><?php echo e($blog->author ?? 'Admin'); ?></p>
                            <p class="text-sm text-gray-500">Published on <?php echo e($blog->created_at->format('F d, Y')); ?></p>
                        </div>
                    </div>

                    <!-- Content -->
                    <div class="prose prose-lg max-w-none prose-headings:text-gray-800 prose-a:text-blue-600 prose-img:rounded-xl">
                        <?php echo $blog->content; ?>

                    </div>

                    <!-- Share Buttons -->
                    <div class="mt-10 pt-8 border-t">
                        <p class="text-sm font-semibold text-gray-700 mb-4">Share this article:</p>
                        <div class="flex flex-wrap gap-3">
                            <a href="https://twitter.com/intent/tweet?text=<?php echo e(urlencode($blog->title)); ?>&url=<?php echo e(urlencode(url()->current())); ?>" 
                               target="_blank" 
                               class="bg-[#1DA1F2] hover:bg-[#1a8cd8] text-white px-5 py-2.5 rounded-lg text-sm font-medium transition flex items-center gap-2">
                                🐦 Twitter
                            </a>
                            <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo e(urlencode(url()->current())); ?>" 
                               target="_blank" 
                               class="bg-[#1877F2] hover:bg-[#166fe5] text-white px-5 py-2.5 rounded-lg text-sm font-medium transition flex items-center gap-2">
                                📘 Facebook
                            </a>
                            <a href="https://www.linkedin.com/sharing/share-offsite/?url=<?php echo e(urlencode(url()->current())); ?>" 
                               target="_blank" 
                               class="bg-[#0A66C2] hover:bg-[#0958a8] text-white px-5 py-2.5 rounded-lg text-sm font-medium transition flex items-center gap-2">
                                💼 LinkedIn
                            </a>
                            <a href="https://api.whatsapp.com/send?text=<?php echo e(urlencode($blog->title . ' - ' . url()->current())); ?>" 
                               target="_blank" 
                               class="bg-[#25D366] hover:bg-[#20bd5a] text-white px-5 py-2.5 rounded-lg text-sm font-medium transition flex items-center gap-2">
                                💬 WhatsApp
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Related Posts -->
            <?php if(isset($relatedBlogs) && $relatedBlogs->count() > 0): ?>
            <div class="mt-12">
                <h3 class="text-2xl font-bold text-gray-800 mb-6 flex items-center gap-2">
                    <span>📚</span> Related Articles
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <?php $__currentLoopData = $relatedBlogs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $related): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php
                            $relatedFanImages = [
                                'Top 5 Ceiling Fans for Summer 2026' => 'https://images.pexels.com/photos/2764510/pexels-photo-2764510.jpeg?w=400&h=250&fit=crop&crop=center',
                                'How to Choose the Right Fan for Your Room' => 'https://images.pexels.com/photos/2764514/pexels-photo-2764514.jpeg?w=400&h=250&fit=crop&crop=center',
                                'Fine Air Launches New Eco-Friendly Fan Series' => 'https://images.pexels.com/photos/2764512/pexels-photo-2764512.jpeg?w=400&h=250&fit=crop&crop=center',
                                '5 Tips to Maintain Your Ceiling Fan' => 'https://images.pexels.com/photos/2764511/pexels-photo-2764511.jpeg?w=400&h=250&fit=crop&crop=center',
                                'Fine Air Celebrates 10 Years of Excellence' => 'https://images.pexels.com/photos/3183198/pexels-photo-3183198.jpeg?w=400&h=250&fit=crop&crop=center',
                                'Smart Fans: The Future of Home Cooling' => 'https://images.pexels.com/photos/2764513/pexels-photo-2764513.jpeg?w=400&h=250&fit=crop&crop=center',
                                'Summer Sale: Up to 40% Off on All Fans' => 'https://images.pexels.com/photos/2764515/pexels-photo-2764515.jpeg?w=400&h=250&fit=crop&crop=center',
                            ];
                            $relatedImage = $relatedFanImages[$related->title] ?? 'https://images.pexels.com/photos/2764510/pexels-photo-2764510.jpeg?w=400&h=250&fit=crop&crop=center';
                        ?>
                        <div class="group bg-white rounded-xl shadow-md overflow-hidden hover:shadow-xl transition">
                            <img src="<?php echo e($relatedImage); ?>" 
                                 alt="<?php echo e($related->title); ?>" 
                                 class="w-full h-40 object-cover group-hover:scale-105 transition duration-500"
                                 onerror="this.src='https://images.pexels.com/photos/2764510/pexels-photo-2764510.jpeg?w=400&h=250&fit=crop&crop=center'">
                            <div class="p-4">
                                <h4 class="font-bold group-hover:text-blue-600 transition">
                                    <a href="<?php echo e(route('blog.show', $related->slug)); ?>"><?php echo e($related->title); ?></a>
                                </h4>
                                <p class="text-xs text-gray-500 mt-1"><?php echo e($related->created_at->format('M d, Y')); ?></p>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
            <?php endif; ?>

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
<?php endif; ?><?php /**PATH C:\laragon\www\Fine-Air-fixed\resources\views/blog/show.blade.php ENDPATH**/ ?>