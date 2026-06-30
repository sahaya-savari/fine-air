<?php use Illuminate\Support\Facades\Storage; ?>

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
                🗑 Product Trash — Soft Deleted (status = 1)
            </h2>
            <a href="<?php echo e(route('products.index')); ?>"
               class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                ← Back to Products
            </a>
        </div>
     <?php $__env->endSlot(); ?>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <?php if(session('success')): ?>
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                    <?php echo e(session('success')); ?>

                </div>
            <?php endif; ?>

            
            <div class="bg-yellow-50 border border-yellow-300 text-yellow-800 px-4 py-3 rounded mb-6">
                <strong>These products have status = 1.</strong>
                They are hidden from customers but still exist in the database.
                You can <strong>Restore</strong> (sets status back to 0, visible again) or
                <strong>Permanently Delete</strong> (removes row from database forever).
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <?php if($products->isEmpty()): ?>
                        <div class="text-center py-12">
                            <div class="text-6xl mb-4">✅</div>
                            <p class="text-gray-500 text-lg">Trash is empty. No soft-deleted products.</p>
                        </div>
                    <?php else: ?>
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                            <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="border border-dashed border-red-300 rounded-lg p-4 bg-red-50 opacity-80">

                                    <?php if($product->image && Storage::disk('public')->exists($product->image)): ?>
                                        <img src="<?php echo e(asset('storage/' . $product->image)); ?>"
                                             alt="<?php echo e($product->name); ?>"
                                             class="w-full h-48 object-cover rounded mb-4 grayscale">
                                    <?php else: ?>
                                        <div class="w-full h-48 flex items-center justify-center rounded mb-4 bg-gray-100 text-gray-400 text-sm">
                                            No image
                                        </div>
                                    <?php endif; ?>

                                    <h3 class="text-lg font-semibold truncate text-gray-700"><?php echo e($product->name); ?></h3>
                                    <p class="text-sm text-gray-500"><?php echo e($product->fan_type_label); ?></p>

                                    <div class="mt-2">
                                        <span class="text-xl font-bold text-gray-500"><?php echo e($product->formatted_price); ?></span>
                                    </div>

                                    
                                    <div class="mt-2">
                                        <span class="px-2 py-1 text-xs rounded bg-red-100 text-red-800">
                                            Deleted (status: <?php echo e($product->status); ?>)
                                        </span>
                                    </div>

                                    
                                    <div class="mt-4 flex flex-col gap-2">
                                        
                                        <form action="<?php echo e(route('products.restore', $product)); ?>" method="POST">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('PATCH'); ?>
                                            <button type="submit"
                                                    class="w-full bg-green-500 hover:bg-green-700 text-white px-3 py-2 rounded text-sm">
                                                ✅ Restore (set status = 0)
                                            </button>
                                        </form>

                                        
                                        <form action="<?php echo e(route('products.forceDelete', $product)); ?>" method="POST">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('DELETE'); ?>
                                            <button type="submit"
                                                    class="w-full bg-gray-800 hover:bg-black text-white px-3 py-2 rounded text-sm"
                                                    onclick="return confirm('PERMANENTLY delete this product? This CANNOT be undone. The row will be removed from the database forever.')">
                                                🗑 Permanent Delete
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                        <div class="mt-6"><?php echo e($products->links()); ?></div>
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
<?php endif; ?>
<?php /**PATH C:\laragon\www\Fine-Air-fixed\resources\views/products/trash.blade.php ENDPATH**/ ?>