<?php
use Illuminate\Support\Facades\Storage;

// Only keep products that actually have a usable image on disk
$visibleProducts = $products->filter(function ($product) {
    return $product->image && Storage::disk('public')->exists($product->image);
});
?>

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
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                <?php echo e(__('Fan Products')); ?>

            </h2>
            <div class="flex space-x-2">
                <a href="<?php echo e(route('products.create')); ?>" 
                   class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                    Add New Fan
                </a>
            </div>
        </div>
     <?php $__env->endSlot(); ?>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <?php if(session('success')): ?>
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                    <?php echo e(session('success')); ?>

                </div>
            <?php endif; ?>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <?php if($visibleProducts->isEmpty()): ?>
                        <div class="text-center py-12">
                            <div class="text-6xl mb-4">🌀</div>
                            <p class="text-gray-500 text-lg">No fan products with images found.</p>
                            <p class="text-gray-400">Add a photo to a ceiling fan, table fan, or other fan product to see it here.</p>
                        </div>
                    <?php else: ?>
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                            <?php $__currentLoopData = $visibleProducts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="border rounded-lg p-4 hover:shadow-lg transition">
                                    <!-- Product Image -->
                                    <div class="relative">
                                        <img src="<?php echo e(asset('storage/' . $product->image)); ?>" 
                                             alt="<?php echo e($product->name); ?>" 
                                             class="w-full h-48 object-cover rounded mb-4">
                                    </div>

                                    <!-- Product Info -->
                                    <h3 class="text-lg font-semibold truncate"><?php echo e($product->name); ?></h3>
                                    <p class="text-sm text-gray-500"><?php echo e($product->fan_type_label); ?></p>
                                    
                                    <!-- Price -->
                                    <div class="mt-2">
                                        <?php if($product->is_on_sale): ?>
                                            <span class="text-sm text-gray-400 line-through"><?php echo e($product->formatted_price); ?></span>
                                            <span class="text-xl font-bold text-red-600"><?php echo e($product->formatted_sale_price); ?></span>
                                        <?php else: ?>
                                            <span class="text-xl font-bold text-blue-600"><?php echo e($product->formatted_price); ?></span>
                                        <?php endif; ?>
                                    </div>

                                    <!-- Specifications -->
                                    <div class="mt-2 text-sm text-gray-600">
                                        <span class="inline-block bg-gray-100 px-2 py-1 rounded mr-1">
                                            <?php echo e($product->blade_size ?? 'N/A'); ?>" 
                                        </span>
                                        <span class="inline-block bg-gray-100 px-2 py-1 rounded mr-1">
                                            <?php echo e($product->wattage ?? 'N/A'); ?>W
                                        </span>
                                        <span class="inline-block bg-gray-100 px-2 py-1 rounded">
                                            Stock: <?php echo e($product->stock); ?>

                                        </span>
                                    </div>

                                    <!-- Status Badges -->
                                    <div class="mt-2 flex flex-wrap gap-1">
                                        <?php if($product->is_featured): ?>
                                            <span class="px-2 py-1 text-xs rounded bg-yellow-100 text-yellow-800">Featured</span>
                                        <?php endif; ?>
                                        <?php if($product->is_on_sale): ?>
                                            <span class="px-2 py-1 text-xs rounded bg-red-100 text-red-800">Sale</span>
                                        <?php endif; ?>
                                        <?php if($product->has_remote): ?>
                                            <span class="px-2 py-1 text-xs rounded bg-blue-100 text-blue-800">Remote</span>
                                        <?php endif; ?>
                                        <?php if($product->has_light): ?>
                                            <span class="px-2 py-1 text-xs rounded bg-purple-100 text-purple-800">Light</span>
                                        <?php endif; ?>
                                        <?php if($product->is_energy_star): ?>
                                            <span class="px-2 py-1 text-xs rounded bg-green-100 text-green-800">Energy Star</span>
                                        <?php endif; ?>
                                        <span class="px-2 py-1 text-xs rounded <?php echo e($product->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'); ?>">
                                            <?php echo e($product->is_active ? 'Active' : 'Inactive'); ?>

                                        </span>
                                    </div>

                                    <!-- Actions -->
                                    <div class="mt-4 flex space-x-2">
                                        <a href="<?php echo e(route('products.show', $product)); ?>" 
                                           class="bg-gray-500 hover:bg-gray-700 text-white px-3 py-1 rounded text-sm flex-1 text-center">
                                            View
                                        </a>
                                        <a href="<?php echo e(route('products.edit', $product)); ?>" 
                                           class="bg-yellow-500 hover:bg-yellow-700 text-white px-3 py-1 rounded text-sm flex-1 text-center">
                                            Edit
                                        </a>
                                        <form action="<?php echo e(route('products.destroy', $product)); ?>" method="POST" class="flex-1">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('DELETE'); ?>
                                            <button type="submit" 
                                                    class="w-full bg-red-500 hover:bg-red-700 text-white px-3 py-1 rounded text-sm"
                                                    onclick="return confirm('Are you sure you want to delete this fan product?')">
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                        <div class="mt-6">
                            <?php echo e($products->links()); ?>

                        </div>
                    <?php endif; ?>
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
<?php endif; ?><?php /**PATH C:\laragon\www\Fine-Air 1\resources\views/products/index.blade.php ENDPATH**/ ?>