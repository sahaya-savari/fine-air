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
        <div class="flex items-center gap-3">
            <a href="<?php echo e(route('products.index')); ?>" class="text-gray-400 hover:text-gray-600 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Product Details</h2>
        </div>
     <?php $__env->endSlot(); ?>

    <div class="py-10">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-3xl shadow-md overflow-hidden">
                <div class="flex flex-col lg:flex-row">

                    
                    <div class="lg:w-2/5 bg-gradient-to-br from-slate-50 to-blue-50 flex flex-col items-center justify-center p-10 min-h-[420px]">
                        <?php if($product->image): ?>
                            <img src="<?php echo e(asset('storage/' . $product->image)); ?>"
                                 alt="<?php echo e($product->name); ?>"
                                 class="max-h-80 max-w-full object-contain drop-shadow-md"
                                 onerror="this.replaceWith(document.getElementById('no-img').content.cloneNode(true))">
                            <template id="no-img">
                                <div class="flex flex-col items-center text-slate-300">
                                    <svg class="w-24 h-24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                    <p class="mt-3 text-sm">No image available</p>
                                </div>
                            </template>
                        <?php else: ?>
                            <div class="flex flex-col items-center text-slate-300">
                                <svg class="w-24 h-24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                <p class="mt-3 text-sm">No image available</p>
                            </div>
                        <?php endif; ?>

                        
                        <?php
                            $badges = [];
                            if($product->is_featured)    $badges[] = ['label'=>'Featured',    'bg'=>'bg-amber-100',   'text'=>'text-amber-700'];
                            if($product->is_on_sale)     $badges[] = ['label'=>'On Sale',     'bg'=>'bg-red-100',     'text'=>'text-red-700'];
                            if($product->has_remote)     $badges[] = ['label'=>'Remote',      'bg'=>'bg-blue-100',    'text'=>'text-blue-700'];
                            if($product->has_light)      $badges[] = ['label'=>'With Light',  'bg'=>'bg-purple-100',  'text'=>'text-purple-700'];
                            if($product->is_energy_star) $badges[] = ['label'=>'Energy Star', 'bg'=>'bg-green-100',   'text'=>'text-green-700'];
                        ?>
                        <?php if(count($badges)): ?>
                            <div class="mt-8 flex flex-wrap justify-center gap-2">
                                <?php $__currentLoopData = $badges; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $badge): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <span class="px-3 py-1 rounded-full text-xs font-semibold <?php echo e($badge['bg']); ?> <?php echo e($badge['text']); ?>">
                                        <?php echo e($badge['label']); ?>

                                    </span>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    
                    <div class="flex-1 p-8 lg:p-10 flex flex-col justify-between">
                        <div>
                            
                            <div class="flex items-start justify-between">
                                <div>
                                    <p class="text-xs font-semibold uppercase tracking-widest text-blue-500 mb-1"><?php echo e($product->fan_type_label); ?></p>
                                    <h1 class="text-3xl font-bold text-slate-900"><?php echo e($product->name); ?></h1>
                                    <?php if($product->brand): ?>
                                        <p class="mt-1 text-sm text-slate-400">by <?php echo e($product->brand); ?></p>
                                    <?php endif; ?>
                                </div>
                                <span class="px-3 py-1 rounded-full text-xs font-semibold <?php echo e($product->status == 0 ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-600'); ?>">
                                    <?php echo e($product->status == 0 ? 'Active' : 'Inactive'); ?>

                                </span>
                            </div>

                            <?php if($product->description): ?>
                                <p class="mt-4 text-sm text-slate-500 leading-relaxed"><?php echo e($product->description); ?></p>
                            <?php endif; ?>

                            
                            <div class="mt-6 flex items-baseline gap-3">
                                <?php if($product->is_on_sale): ?>
                                    <span class="text-lg text-slate-400 line-through"><?php echo e($product->formatted_price); ?></span>
                                    <span class="text-4xl font-extrabold text-red-600"><?php echo e($product->formatted_sale_price); ?></span>
                                    <span class="text-sm text-slate-400">/unit</span>
                                    <span class="ml-1 px-2 py-0.5 bg-red-100 text-red-600 text-xs font-bold rounded-full">
                                        <?php echo e(round((1 - $product->sale_price / $product->price) * 100)); ?>% OFF
                                    </span>
                                <?php else: ?>
                                    <span class="text-4xl font-extrabold text-blue-600"><?php echo e($product->formatted_price); ?></span>
                                    <span class="text-sm text-slate-400">/unit</span>
                                <?php endif; ?>
                            </div>

                            
                            <div class="mt-8 grid grid-cols-2 gap-4">
                                <?php
                                    $specs = [
                                        ['label' => 'Stock',        'value' => $product->stock . ' units',          'show' => $product->stock !== null],
                                        ['label' => 'Blade Size',   'value' => $product->blade_size . '"',          'show' => $product->blade_size],
                                        ['label' => 'RPM',          'value' => $product->rpm,                       'show' => $product->rpm],
                                        ['label' => 'Wattage',      'value' => $product->wattage . 'W',             'show' => $product->wattage],
                                        ['label' => 'Voltage',      'value' => $product->voltage . 'V',             'show' => $product->voltage],
                                        ['label' => 'Blades',       'value' => $product->number_of_blades,          'show' => $product->number_of_blades],
                                        ['label' => 'Color',        'value' => $product->color,                     'show' => $product->color],
                                        ['label' => 'Material',     'value' => $product->material,                  'show' => $product->material],
                                        ['label' => 'Warranty',     'value' => $product->warranty_years . ' yr(s)', 'show' => $product->warranty_years],
                                        ['label' => 'Model',        'value' => $product->model_number,              'show' => $product->model_number],
                                    ];
                                ?>
                                <?php $__currentLoopData = $specs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $spec): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <?php if($spec['show']): ?>
                                        <div class="bg-slate-50 rounded-xl px-4 py-3">
                                            <p class="text-xs text-slate-400 font-medium uppercase tracking-wide"><?php echo e($spec['label']); ?></p>
                                            <p class="mt-0.5 text-sm font-semibold text-slate-800"><?php echo e($spec['value']); ?></p>
                                        </div>
                                    <?php endif; ?>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        </div>

                        
                        <div class="mt-8 pt-6 border-t border-slate-100 flex items-center justify-between">
                            <p class="text-xs text-slate-400">Added <?php echo e($product->created_at->format('d M Y')); ?></p>
                            <div class="flex gap-3">
                                <a href="<?php echo e(route('products.index')); ?>"
                                   class="px-5 py-2 rounded-xl border border-slate-200 text-sm font-medium text-slate-600 hover:bg-slate-50 transition">
                                    ← Back
                                </a>
                                <?php if(auth()->guard()->check()): ?>
                                <a href="<?php echo e(route('products.edit', $product)); ?>"
                                   class="px-5 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold transition shadow-sm">
                                    Edit Product
                                </a>
                                <?php endif; ?>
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
<?php endif; ?><?php /**PATH C:\laragon\www\Fine-Air-fixed\resources\views/products/show.blade.php ENDPATH**/ ?>