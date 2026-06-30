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
    <?php
        $fanTypes = [
        'ceiling' => 'Ceiling Fan',
        'table' => 'Table Fan',
        'wall' => 'Wall Fan',
        'pedestal' => 'Pedestal Fan',
        'exhaust' => 'Exhaust Fan',
        'tower' => 'Tower Fan'
        ];
    ?>

     <?php $__env->slot('header', null, []); ?> 
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            <?php echo e(__('Add New Fan Product')); ?>

        </h2>
     <?php $__env->endSlot(); ?>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <form action="<?php echo e(route('products.store')); ?>" method="POST"
                        enctype="multipart/form-data">
                        <?php echo csrf_field(); ?>

                        <!-- Basic Information -->
                        <div class="border-b pb-4 mb-4">
                            <h3 class="text-lg font-semibold mb-4">Basic Information</h3>

                            <div class="mb-4">
                                <label for="name" class="block text-sm font-medium text-gray-700">Product Name *</label>
                                <input type="text" name="name" id="name"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200"
                                    value="<?php echo e(old('name')); ?>" required>
                                <blade
                                    error|(%26%2339%3Bname%26%2339%3B)%20%3Cp%20class%3D%26%2334%3Btext-red-500%20text-sm%20mt-1%26%2334%3B%3E%7B%7B%2524message%7D%7D%3C%2Fp%3E%20%40enderror%0D>
                            </div>

                            <div class="mb-4">
                                <label for="description"
                                    class="block text-sm font-medium text-gray-700">Description</label>
                                <textarea name="description" id="description" rows="4"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200"><?php echo e(old('description')); ?></textarea>
                                <blade
                                    error|(%26%2339%3Bdescription%26%2339%3B)%20%3Cp%20class%3D%26%2334%3Btext-red-500%20text-sm%20mt-1%26%2334%3B%3E%7B%7B%2524message%7D%7D%3C%2Fp%3E%20%40enderror%0D>
                            </div>

                            <!-- Price fields with INR label -->
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div class="mb-4">
                                    <label for="price" class="block text-sm font-medium text-gray-700">Price (₹)
                                        *</label>
                                    <input type="number" name="price" id="price" step="0.01"
                                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200"
                                        value="<?php echo e(old('price')); ?>" required>
                                    <blade
                                        error|(%26%2339%3Bprice%26%2339%3B)%20%3Cp%20class%3D%26%2334%3Btext-red-500%20text-sm%20mt-1%26%2334%3B%3E%7B%7B%2524message%7D%7D%3C%2Fp%3E%20%40enderror%0D>
                                </div>

                                <div class="mb-4">
                                    <label for="sale_price" class="block text-sm font-medium text-gray-700">Sale Price
                                        (₹)</label>
                                    <input type="number" name="sale_price" id="sale_price" step="0.01"
                                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200"
                                        value="<?php echo e(old('sale_price')); ?>">
                                    <blade
                                        error|(%26%2339%3Bsale_price%26%2339%3B)%20%3Cp%20class%3D%26%2334%3Btext-red-500%20text-sm%20mt-1%26%2334%3B%3E%7B%7B%2524message%7D%7D%3C%2Fp%3E%20%40enderror%0D>
                                </div>

                                <div class="mb-4">
                                    <label for="stock" class="block text-sm font-medium text-gray-700">Stock *</label>
                                    <input type="number" name="stock" id="stock"
                                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200"
                                        value="<?php echo e(old('stock')); ?>" required>
                                    <blade
                                        error|(%26%2339%3Bstock%26%2339%3B)%20%3Cp%20class%3D%26%2334%3Btext-red-500%20text-sm%20mt-1%26%2334%3B%3E%7B%7B%2524message%7D%7D%3C%2Fp%3E%20%40enderror%0D>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label for="stock" class="block text-sm font-medium text-gray-700">Stock *</label>
                                <input type="number" name="stock" id="stock"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200"
                                    value="<?php echo e(old('stock')); ?>" required>
                                <blade
                                    error|(%26%2339%3Bstock%26%2339%3B)%20%3Cp%20class%3D%26%2334%3Btext-red-500%20text-sm%20mt-1%26%2334%3B%3E%7B%7B%2524message%7D%7D%3C%2Fp%3E%20%40enderror%0D>
                            </div>
                        </div>
                </div>

                <!-- Fan Specifications -->
                <div class="border-b pb-4 mb-4">
                    <h3 class="text-lg font-semibold mb-4">Fan Specifications</h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="mb-4">
                            <label for="fan_type" class="block text-sm font-medium text-gray-700">Fan Type *</label>
                            <select name="fan_type" id="fan_type"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200"
                                required>
                                <option value="">Select Fan Type</option>
                                <?php $__currentLoopData = $fanTypes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($value); ?>"
                                        <?php echo e(old('fan_type') == $value ? 'selected' : ''); ?>>
                                        <?php echo e($label); ?>

                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                            <blade
                                error|(%26%2339%3Bfan_type%26%2339%3B)%20%3Cp%20class%3D%26%2334%3Btext-red-500%20text-sm%20mt-1%26%2334%3B%3E%7B%7B%2524message%7D%7D%3C%2Fp%3E%20%40enderror%0D>
                        </div>

                        <div class="mb-4">
                            <label for="brand" class="block text-sm font-medium text-gray-700">Brand</label>
                            <input type="text" name="brand" id="brand"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200"
                                value="<?php echo e(old('brand')); ?>">
                            <blade
                                error|(%26%2339%3Bbrand%26%2339%3B)%20%3Cp%20class%3D%26%2334%3Btext-red-500%20text-sm%20mt-1%26%2334%3B%3E%7B%7B%2524message%7D%7D%3C%2Fp%3E%20%40enderror%0D>
                        </div>

                        <div class="mb-4">
                            <label for="model_number" class="block text-sm font-medium text-gray-700">Model
                                Number</label>
                            <input type="text" name="model_number" id="model_number"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200"
                                value="<?php echo e(old('model_number')); ?>">
                            <blade
                                error|(%26%2339%3Bmodel_number%26%2339%3B)%20%3Cp%20class%3D%26%2334%3Btext-red-500%20text-sm%20mt-1%26%2334%3B%3E%7B%7B%2524message%7D%7D%3C%2Fp%3E%20%40enderror%0D>
                        </div>

                        <div class="mb-4">
                            <label for="color" class="block text-sm font-medium text-gray-700">Color</label>
                            <input type="text" name="color" id="color"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200"
                                value="<?php echo e(old('color')); ?>">
                            <blade
                                error|(%26%2339%3Bcolor%26%2339%3B)%20%3Cp%20class%3D%26%2334%3Btext-red-500%20text-sm%20mt-1%26%2334%3B%3E%7B%7B%2524message%7D%7D%3C%2Fp%3E%20%40enderror%0D>
                        </div>

                        <div class="mb-4">
                            <label for="material" class="block text-sm font-medium text-gray-700">Material</label>
                            <input type="text" name="material" id="material"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200"
                                value="<?php echo e(old('material')); ?>">
                            <blade
                                error|(%26%2339%3Bmaterial%26%2339%3B)%20%3Cp%20class%3D%26%2334%3Btext-red-500%20text-sm%20mt-1%26%2334%3B%3E%7B%7B%2524message%7D%7D%3C%2Fp%3E%20%40enderror%0D>
                        </div>

                        <div class="mb-4">
                            <label for="number_of_blades" class="block text-sm font-medium text-gray-700">Number of
                                Blades</label>
                            <select name="number_of_blades" id="number_of_blades"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200">
                                <option value="">Select</option>
                                <?php for($i = 2; $i <= 6; $i++): ?>
                                    <option value="<?php echo e($i); ?>"
                                        <?php echo e(old('number_of_blades') == $i ? 'selected' : ''); ?>>
                                        <?php echo e($i); ?> Blades
                                    </option>
                                <?php endfor; ?>
                            </select>
                            <blade
                                error|(%26%2339%3Bnumber_of_blades%26%2339%3B)%20%3Cp%20class%3D%26%2334%3Btext-red-500%20text-sm%20mt-1%26%2334%3B%3E%7B%7B%2524message%7D%7D%3C%2Fp%3E%20%40enderror%0D>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="mb-4">
                            <label for="blade_size" class="block text-sm font-medium text-gray-700">Blade Size
                                (inches)</label>
                            <input type="number" name="blade_size" id="blade_size"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200"
                                value="<?php echo e(old('blade_size')); ?>">
                            <blade
                                error|(%26%2339%3Bblade_size%26%2339%3B)%20%3Cp%20class%3D%26%2334%3Btext-red-500%20text-sm%20mt-1%26%2334%3B%3E%7B%7B%2524message%7D%7D%3C%2Fp%3E%20%40enderror%0D>
                        </div>

                        <div class="mb-4">
                            <label for="rpm" class="block text-sm font-medium text-gray-700">RPM</label>
                            <input type="number" name="rpm" id="rpm"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200"
                                value="<?php echo e(old('rpm')); ?>">
                            <blade
                                error|(%26%2339%3Brpm%26%2339%3B)%20%3Cp%20class%3D%26%2334%3Btext-red-500%20text-sm%20mt-1%26%2334%3B%3E%7B%7B%2524message%7D%7D%3C%2Fp%3E%20%40enderror%0D>
                        </div>

                        <div class="mb-4">
                            <label for="wattage" class="block text-sm font-medium text-gray-700">Wattage (Watts)</label>
                            <input type="number" name="wattage" id="wattage"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200"
                                value="<?php echo e(old('wattage')); ?>">
                            <blade
                                error|(%26%2339%3Bwattage%26%2339%3B)%20%3Cp%20class%3D%26%2334%3Btext-red-500%20text-sm%20mt-1%26%2334%3B%3E%7B%7B%2524message%7D%7D%3C%2Fp%3E%20%40enderror%0D>
                        </div>

                        <div class="mb-4">
                            <label for="voltage" class="block text-sm font-medium text-gray-700">Voltage</label>
                            <input type="number" name="voltage" id="voltage"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200"
                                value="<?php echo e(old('voltage')); ?>">
                            <blade
                                error|(%26%2339%3Bvoltage%26%2339%3B)%20%3Cp%20class%3D%26%2334%3Btext-red-500%20text-sm%20mt-1%26%2334%3B%3E%7B%7B%2524message%7D%7D%3C%2Fp%3E%20%40enderror%0D>
                        </div>

                        <div class="mb-4">
                            <label for="warranty_years" class="block text-sm font-medium text-gray-700">Warranty
                                (Years)</label>
                            <input type="number" name="warranty_years" id="warranty_years"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200"
                                value="<?php echo e(old('warranty_years', 1)); ?>" min="0" max="10">
                            <blade
                                error|(%26%2339%3Bwarranty_years%26%2339%3B)%20%3Cp%20class%3D%26%2334%3Btext-red-500%20text-sm%20mt-1%26%2334%3B%3E%7B%7B%2524message%7D%7D%3C%2Fp%3E%20%40enderror%0D>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="mb-4 flex items-center">
                            <input type="checkbox" name="has_remote" value="1"
                                <?php echo e(old('has_remote') ? 'checked' : ''); ?>

                                class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200">
                            <label class="ml-2 text-sm text-gray-700">Has Remote Control</label>
                        </div>

                        <div class="mb-4 flex items-center">
                            <input type="checkbox" name="has_light" value="1"
                                <?php echo e(old('has_light') ? 'checked' : ''); ?>

                                class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200">
                            <label class="ml-2 text-sm text-gray-700">Has Light</label>
                        </div>

                        <div class="mb-4 flex items-center">
                            <input type="checkbox" name="is_energy_star" value="1"
                                <?php echo e(old('is_energy_star') ? 'checked' : ''); ?>

                                class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200">
                            <label class="ml-2 text-sm text-gray-700">Energy Star Certified</label>
                        </div>
                    </div>
                </div>

                <!-- Images -->
                <div class="border-b pb-4 mb-4">
                    <h3 class="text-lg font-semibold mb-4">Images</h3>

                    <div class="mb-4">
                        <label for="image" class="block text-sm font-medium text-gray-700">Main Product Image</label>
                        <input type="file" name="image" id="image" class="mt-1 block w-full" accept="image/*">
                        <p class="text-xs text-gray-500 mt-1">Supported formats: JPG, PNG, WEBP (Max: 2MB)</p>
                        <blade
                            error|(%26%2339%3Bimage%26%2339%3B)%20%3Cp%20class%3D%26%2334%3Btext-red-500%20text-sm%20mt-1%26%2334%3B%3E%7B%7B%2524message%7D%7D%3C%2Fp%3E%20%40enderror%0D>
                    </div>

                    <div class="mb-4">
                        <label for="gallery_images" class="block text-sm font-medium text-gray-700">Gallery Images
                            (Multiple)</label>
                        <input type="file" name="gallery_images[]" id="gallery_images" class="mt-1 block w-full"
                            accept="image/*" multiple>
                        <p class="text-xs text-gray-500 mt-1">You can select multiple images</p>
                        <blade
                            error|(%26%2339%3Bgallery_images%26%2339%3B)%20%3Cp%20class%3D%26%2334%3Btext-red-500%20text-sm%20mt-1%26%2334%3B%3E%7B%7B%2524message%7D%7D%3C%2Fp%3E%20%40enderror%0D>
                    </div>
                </div>

                <!-- Status -->
                <div class="border-b pb-4 mb-4">
                    <h3 class="text-lg font-semibold mb-4">Status</h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="mb-4 flex items-center">
                            <input type="checkbox" name="is_featured" value="1"
                                <?php echo e(old('is_featured') ? 'checked' : ''); ?>

                                class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200">
                            <label class="ml-2 text-sm text-gray-700">Featured Product</label>
                        </div>

                        <div class="mb-4 flex items-center">
                            <input type="checkbox" name="is_active" value="1"
                                <?php echo e(old('is_active', true) ? 'checked' : ''); ?>

                                class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200">
                            <label class="ml-2 text-sm text-gray-700">Active</label>
                        </div>
                    </div>
                </div>

                <!-- ✅ SUBMIT BUTTONS - FIXED -->
                <div class="flex justify-end space-x-2 mt-6">
                    <a href="<?php echo e(route('products.index')); ?>"
                        class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                        Cancel
                    </a>
                    <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                        Create Fan Product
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
<?php /**PATH C:\laragon\www\Fine-Air 1\resources\views/products/create.blade.php ENDPATH**/ ?>