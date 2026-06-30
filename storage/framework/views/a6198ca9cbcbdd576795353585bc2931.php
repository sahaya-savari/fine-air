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
            <?php echo e(__('Edit Product')); ?>

        </h2>
     <?php $__env->endSlot(); ?>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <form action="<?php echo e(route('products.update', $product)); ?>" method="POST"
                        enctype="multipart/form-data">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('PUT'); ?>

                        <div class="mb-4">
                            <label for="name" class="block text-sm font-medium text-gray-700">Product Name *</label>
                            <input type="text" name="name" id="name"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200"
                                value="<?php echo e(old('name', $product->name)); ?>" required>
                            <blade
                                error|(%26%2339%3Bname%26%2339%3B)%20%3Cp%20class%3D%26%2334%3Btext-red-500%20text-sm%20mt-1%26%2334%3B%3E%7B%7B%2524message%7D%7D%3C%2Fp%3E%20%40enderror%0D>
                        </div>

                        <div class="mb-4">
                            <label for="description" class="block text-sm font-medium text-gray-700">Description</label>
                            <textarea name="description" id="description" rows="4"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200"><?php echo e(old('description', $product->description)); ?></textarea>
                            <blade
                                error|(%26%2339%3Bdescription%26%2339%3B)%20%3Cp%20class%3D%26%2334%3Btext-red-500%20text-sm%20mt-1%26%2334%3B%3E%7B%7B%2524message%7D%7D%3C%2Fp%3E%20%40enderror%0D>
                        </div>

                        <!-- Price fields with INR label -->
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div class="mb-4">
                                <label for="price" class="block text-sm font-medium text-gray-700">Price (₹) *</label>
                                <input type="number" name="price" id="price" step="0.01"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200"
                                    value="<?php echo e(old('price', $product->price)); ?>" required>
                                <blade
                                    error|(%26%2339%3Bprice%26%2339%3B)%20%3Cp%20class%3D%26%2334%3Btext-red-500%20text-sm%20mt-1%26%2334%3B%3E%7B%7B%2524message%7D%7D%3C%2Fp%3E%20%40enderror%0D>
                            </div>

                            <div class="mb-4">
                                <label for="sale_price" class="block text-sm font-medium text-gray-700">Sale Price
                                    (₹)</label>
                                <input type="number" name="sale_price" id="sale_price" step="0.01"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200"
                                    value="<?php echo e(old('sale_price', $product->sale_price)); ?>">
                                <blade
                                    error|(%26%2339%3Bsale_price%26%2339%3B)%20%3Cp%20class%3D%26%2334%3Btext-red-500%20text-sm%20mt-1%26%2334%3B%3E%7B%7B%2524message%7D%7D%3C%2Fp%3E%20%40enderror%0D>
                            </div>

                            <div class="mb-4">
                                <label for="stock" class="block text-sm font-medium text-gray-700">Stock *</label>
                                <input type="number" name="stock" id="stock"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200"
                                    value="<?php echo e(old('stock', $product->stock)); ?>" required>
                                <blade
                                    error|(%26%2339%3Bstock%26%2339%3B)%20%3Cp%20class%3D%26%2334%3Btext-red-500%20text-sm%20mt-1%26%2334%3B%3E%7B%7B%2524message%7D%7D%3C%2Fp%3E%20%40enderror%0D>
                            </div>
                        </div>

                        <?php if($product->image): ?>
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700">Current Image</label>
                                <img src="<?php echo e(asset('storage/' . $product->image)); ?>"
                                    alt="<?php echo e($product->name); ?>" class="w-32 h-32 object-cover rounded mt-1">
                            </div>
                        <?php endif; ?>

                        <div class="mb-4">
                            <label for="image" class="block text-sm font-medium text-gray-700">Update Image
                                (optional)</label>
                            <input type="file" name="image" id="image" class="mt-1 block w-full" accept="image/*">
                            <blade
                                error|(%26%2339%3Bimage%26%2339%3B)%20%3Cp%20class%3D%26%2334%3Btext-red-500%20text-sm%20mt-1%26%2334%3B%3E%7B%7B%2524message%7D%7D%3C%2Fp%3E%20%40enderror%0D>
                        </div>

                        <div class="flex justify-end space-x-2">
                            <a href="<?php echo e(route('products.index')); ?>"
                                class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                                Cancel
                            </a>
                            <button type="submit"
                                class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                Update Product
                            </button>
                        </div>
                    </form>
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
<?php /**PATH C:\laragon\www\Fine-Air 1\resources\views/products/edit.blade.php ENDPATH**/ ?>