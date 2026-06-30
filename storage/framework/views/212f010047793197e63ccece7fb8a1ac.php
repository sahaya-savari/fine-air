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
        <div class="flex justify-between items-center">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    <?php echo e(__('Dashboard')); ?>

                </h2>
                <p class="text-sm text-gray-500 mt-1">Welcome back, <?php echo e(Auth::user()->name); ?>! Here's what's happening with your store.</p>
            </div>
            <div class="flex space-x-2">
                <a href="<?php echo e(route('products.create')); ?>" 
                   class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-lg shadow-lg hover:shadow-xl transition duration-200 flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    Add New Fan
                </a>
                <a href="<?php echo e(route('blog.index')); ?>" 
                   class="bg-purple-600 hover:bg-purple-700 text-white font-semibold py-2 px-4 rounded-lg shadow-lg hover:shadow-xl transition duration-200 flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25"></path>
                    </svg>
                    View Blog
                </a>
            </div>
        </div>
     <?php $__env->endSlot(); ?>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <!-- Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
                <!-- Total Products -->
                <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-blue-500 hover:shadow-xl transition duration-300">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-500 font-medium">Total Products</p>
                            <p class="text-3xl font-bold text-gray-800 mt-1"><?php echo e($stats['total_products'] ?? 0); ?></p>
                            <p class="text-xs text-green-500 mt-1">
                                <span class="inline-flex items-center">
                                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"></path>
                                    </svg>
                                    <?php echo e($stats['new_products'] ?? 0); ?> this month
                                </span>
                            </p>
                        </div>
                        <div class="bg-blue-100 rounded-full p-3">
                            <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10"></path>
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- Total Blogs -->
                <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-purple-500 hover:shadow-xl transition duration-300">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-500 font-medium">Blog Posts</p>
                            <p class="text-3xl font-bold text-gray-800 mt-1"><?php echo e($stats['total_blogs'] ?? 0); ?></p>
                            <p class="text-xs text-green-500 mt-1">
                                <span class="inline-flex items-center">
                                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"></path>
                                    </svg>
                                    <?php echo e($stats['published_blogs'] ?? 0); ?> published
                                </span>
                            </p>
                        </div>
                        <div class="bg-purple-100 rounded-full p-3">
                            <svg class="w-8 h-8 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25"></path>
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- Total Users -->
                <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-green-500 hover:shadow-xl transition duration-300">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-500 font-medium">Total Users</p>
                            <p class="text-3xl font-bold text-gray-800 mt-1"><?php echo e($stats['total_users'] ?? 0); ?></p>
                            <p class="text-xs text-green-500 mt-1">
                                <span class="inline-flex items-center">
                                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"></path>
                                    </svg>
                                    <?php echo e($stats['new_users'] ?? 0); ?> new this month
                                </span>
                            </p>
                        </div>
                        <div class="bg-green-100 rounded-full p-3">
                            <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zm-4 7a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- Low Stock Alert -->
                <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-red-500 hover:shadow-xl transition duration-300">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-500 font-medium">Low Stock Alert</p>
                            <p class="text-3xl font-bold text-red-600 mt-1"><?php echo e($stats['low_stock'] ?? 0); ?></p>
                            <p class="text-xs text-red-500 mt-1">
                                <span class="inline-flex items-center">
                                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                                    </svg>
                                    <?php echo e($stats['out_of_stock'] ?? 0); ?> out of stock
                                </span>
                            </p>
                        </div>
                        <div class="bg-red-100 rounded-full p-3">
                            <svg class="w-8 h-8 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
                <a href="<?php echo e(route('products.create')); ?>" 
                   class="bg-white rounded-xl shadow-lg p-4 hover:shadow-xl transition duration-300 text-center group">
                    <div class="text-3xl mb-2 group-hover:scale-110 transition">🌀</div>
                    <p class="font-medium text-gray-700">Add New Fan</p>
                    <p class="text-xs text-gray-500">Create a new product</p>
                </a>
                
                <a href="<?php echo e(route('products.index')); ?>" 
                   class="bg-white rounded-xl shadow-lg p-4 hover:shadow-xl transition duration-300 text-center group">
                    <div class="text-3xl mb-2 group-hover:scale-110 transition">📦</div>
                    <p class="font-medium text-gray-700">Manage Products</p>
                    <p class="text-xs text-gray-500">View all products</p>
                </a>
                
                <a href="<?php echo e(route('blog.index')); ?>" 
                   class="bg-white rounded-xl shadow-lg p-4 hover:shadow-xl transition duration-300 text-center group">
                    <div class="text-3xl mb-2 group-hover:scale-110 transition">📝</div>
                    <p class="font-medium text-gray-700">View Blog</p>
                    <p class="text-xs text-gray-500">Read blog posts</p>
                </a>
                
                <a href="<?php echo e(route('admin.blogs.create')); ?>" 
                   class="bg-white rounded-xl shadow-lg p-4 hover:shadow-xl transition duration-300 text-center group">
                    <div class="text-3xl mb-2 group-hover:scale-110 transition">✍️</div>
                    <p class="font-medium text-gray-700">Write Blog</p>
                    <p class="text-xs text-gray-500">Create new blog post</p>
                </a>
            </div>

            <!-- Low Stock Items -->
            <?php if(isset($lowStockItems) && $lowStockItems->count() > 0): ?>
            <div class="bg-white rounded-xl shadow-lg p-6 mb-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-semibold text-gray-800">⚠️ Low Stock Items</h3>
                    <a href="<?php echo e(route('products.index')); ?>" class="text-sm text-blue-600 hover:text-blue-800">View All</a>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    <?php $__currentLoopData = $lowStockItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="flex items-center justify-between border-b pb-2 last:border-b-0">
                            <div>
                                <p class="font-medium text-gray-800"><?php echo e($item->name); ?></p>
                                <p class="text-sm text-gray-500"><?php echo e($item->fan_type_label ?? 'Fan'); ?></p>
                            </div>
                            <div class="text-right">
                                <span class="text-sm font-bold <?php echo e($item->stock == 0 ? 'text-red-600' : 'text-yellow-600'); ?>">
                                    Stock: <?php echo e($item->stock); ?>

                                </span>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
            <?php endif; ?>

            <!-- Welcome Banner -->
            <div class="bg-gradient-to-r from-blue-500 to-purple-600 rounded-xl shadow-lg p-6 text-white">
                <div class="flex flex-col md:flex-row items-center justify-between">
                    <div>
                        <h3 class="text-xl font-bold mb-2">🎉 Welcome to Fine Air Dashboard!</h3>
                        <p class="text-blue-100">Manage your fan products, blog posts, and grow your business.</p>
                    </div>
                    <div class="flex space-x-2 mt-4 md:mt-0">
                        <a href="<?php echo e(route('products.create')); ?>" 
                           class="bg-white text-blue-600 px-6 py-2 rounded-lg font-semibold hover:bg-blue-50 transition duration-200">
                            Add New Fan
                        </a>
                        <a href="<?php echo e(route('admin.blogs.create')); ?>" 
                           class="bg-transparent border border-white text-white px-6 py-2 rounded-lg font-semibold hover:bg-white hover:text-blue-600 transition duration-200">
                            Write Blog
                        </a>
                    </div>
                </div>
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
<?php endif; ?><?php /**PATH C:\laragon\www\Fine-Air 1\resources\views/dashboard.blade.php ENDPATH**/ ?>