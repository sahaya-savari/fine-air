<?php
use Illuminate\Support\Facades\Storage;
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
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            <?php echo e(__('Product Details')); ?>

        </h2>
     <?php $__env->endSlot(); ?>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- 🔥 FIXED: Image Section with Better Fallback -->
                        <div>
                            <?php if($product->image && Storage::disk('public')->exists($product->image)): ?>
                                <img src="<?php echo e(asset('storage/' . $product->image)); ?>" 
                                     alt="<?php echo e($product->name); ?>" 
                                     class="w-full h-64 object-cover rounded">
                            <?php else: ?>
                                <div class="w-full h-64 bg-gradient-to-br from-gray-100 to-gray-200 rounded flex flex-col items-center justify-center">
                                    <span class="text-6xl mb-2">🌀</span>
                                    <span class="text-gray-400">No Image Available</span>
                                </div>
                            <?php endif; ?>
                        </div>
                        
                        <!-- Product Details -->
                        <div>
                            <h1 class="text-2xl font-bold"><?php echo e($product->name); ?></h1>
                            <p class="text-gray-600 mt-4"><?php echo e($product->description ?? 'No description available.'); ?></p>
                            
                            <div class="mt-6 space-y-2">
                                <div class="flex justify-between border-b pb-2">
                                    <span class="font-medium">Price:</span>
                                    <span class="text-xl font-bold text-blue-600"><?php echo e($product->formatted_price); ?></span>
                                </div>
                                <?php if($product->sale_price): ?>
                                <div class="flex justify-between border-b pb-2">
                                    <span class="font-medium">Sale Price:</span>
                                    <span class="text-xl font-bold text-red-600"><?php echo e($product->formatted_sale_price); ?></span>
                                </div>
                                <?php endif; ?>
                                <div class="flex justify-between border-b pb-2">
                                    <span class="font-medium">Stock:</span>
                                    <span><?php echo e($product->stock); ?></span>
                                </div>
                                <div class="flex justify-between border-b pb-2">
                                    <span class="font-medium">Fan Type:</span>
                                    <span><?php echo e($product->fan_type_label); ?></span>
                                </div>
                                <?php if($product->brand): ?>
                                <div class="flex justify-between border-b pb-2">
                                    <span class="font-medium">Brand:</span>
                                    <span><?php echo e($product->brand); ?></span>
                                </div>
                                <?php endif; ?>
                                <div class="flex justify-between border-b pb-2">
                                    <span class="font-medium">Created:</span>
                                    <span><?php echo e($product->created_at->format('M d, Y H:i')); ?></span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="font-medium">Last Updated:</span>
                                    <span><?php echo e($product->updated_at->format('M d, Y H:i')); ?></span>
                                </div>
                            </div>
                            
                            <div class="mt-6 flex space-x-2">
                                <a href="<?php echo e(route('products.edit', $product)); ?>" 
                                   class="bg-yellow-500 hover:bg-yellow-700 text-white font-bold py-2 px-4 rounded">Edit</a>
                                <a href="<?php echo e(route('products.index')); ?>" 
                                   class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">Back</a>
                            </div>
                        </div>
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
<?php endif; ?><?php /**PATH C:\laragon\www\Fine-Air 1\resources\views/products/show.blade.php ENDPATH**/ ?>