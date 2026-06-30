<?php if (isset($component)) { $__componentOriginal69dc84650370d1d4dc1b42d016d7226b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal69dc84650370d1d4dc1b42d016d7226b = $attributes; } ?>
<?php $component = App\View\Components\GuestLayout::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('guest-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\GuestLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
    <div class="min-h-screen bg-slate-50">

        <div class="flex flex-col lg:flex-row min-h-screen">

            <!-- Hero Section (Desktop Only) -->
            <!-- Hero Section -->
            <div class="w-full lg:w-1/2 bg-blue-600 relative overflow-hidden flex order-2 lg:order-1">

                <!-- Background overlays -->
                <div class="absolute inset-0 bg-black/10"></div>
                <div class="absolute -bottom-20 -right-20 w-80 h-80 rounded-full bg-white/10"></div>
                <div class="absolute top-10 right-10 w-32 h-32 rounded-full bg-white/10"></div>

                <!-- Content -->
                <div class="flex flex-col justify-center px-8 py-12 lg:px-16 text-white relative z-10">

                    <!-- Brand -->
                    <h1 class="text-5xl font-bold tracking-tight">
                        Fine Air
                    </h1>

                    <!-- Tagline -->
                    <p class="mt-5 text-xl text-blue-100 leading-8 max-w-md">
                        Cooling Every Space with Premium Air Solutions.
                    </p>

                    <!-- NEW: Description -->
                    <p class="mt-4 text-sm text-blue-100/80 max-w-md">
                        Smart platform for managing fan systems, tracking maintenance,
                        reducing energy waste, and improving operational efficiency across buildings.
                    </p>

                    <!-- Features -->
                    <div class="mt-10 space-y-4">

                        <div class="flex items-center gap-3">
                            <div class="h-2.5 w-2.5 rounded-full bg-white"></div>
                            <span>Smart Maintenance Tracking System</span>
                        </div>

                        <div class="flex items-center gap-3">
                            <div class="h-2.5 w-2.5 rounded-full bg-white"></div>
                            <span>Real-time Performance Monitoring</span>
                        </div>

                        <div class="flex items-center gap-3">
                            <div class="h-2.5 w-2.5 rounded-full bg-white"></div>
                            <span>Energy Optimization Dashboard</span>
                        </div>

                        <div class="flex items-center gap-3">
                            <div class="h-2.5 w-2.5 rounded-full bg-white"></div>
                            <span>Automated Service Alerts</span>
                        </div>

                    </div>

                    <!-- Trust line -->
                    <p class="mt-6 text-xs text-blue-100/70">
                        Trusted by 500+ buildings across India
                    </p>

                </div>

            </div>

            <!-- Login Section -->
            <div
                class="w-full lg:w-1/2 flex items-center justify-center min-h-screen px-4 sm:px-6 py-8 order-1 lg:order-2">

                <div class="w-full max-w-md">

                    <!-- Mobile Logo -->
                    <div class="mb-8 text-center lg:hidden">
                        <h1 class="text-3xl font-bold text-blue-700">
                            Fine Air
                        </h1>

                        <p class="mt-2 text-slate-500">
                            Cooling Every Space
                        </p>
                    </div>

                    <div class="rounded-3xl border border-slate-200 bg-white p-8 shadow-2xl sm:p-10">

                        <div class="text-center">

                            <h2 class="text-3xl font-bold text-slate-800">
                                Welcome Back
                            </h2>

                            <p class="mt-2 text-slate-500">
                                Sign in to your account
                            </p>

                        </div>

                        <form method="POST" action="<?php echo e(route('login')); ?>" class="mt-8 space-y-6">
                            <?php echo csrf_field(); ?>

                            <div>

                                <label class="mb-2 block text-sm font-semibold text-slate-700">
                                    Email Address
                                </label>

                                <input type="email" name="email" value="<?php echo e(old('email')); ?>" required
                                    autofocus
                                    class="w-full rounded-xl border border-slate-300 px-4 py-3 outline-none transition focus:border-blue-600 focus:ring-4 focus:ring-blue-100">

                                <?php if (isset($component)) { $__componentOriginalf94ed9c5393ef72725d159fe01139746 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf94ed9c5393ef72725d159fe01139746 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.input-error','data' => ['messages' => $errors->get('email'),'class' => 'mt-2']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('input-error'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['messages' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($errors->get('email')),'class' => 'mt-2']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalf94ed9c5393ef72725d159fe01139746)): ?>
<?php $attributes = $__attributesOriginalf94ed9c5393ef72725d159fe01139746; ?>
<?php unset($__attributesOriginalf94ed9c5393ef72725d159fe01139746); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalf94ed9c5393ef72725d159fe01139746)): ?>
<?php $component = $__componentOriginalf94ed9c5393ef72725d159fe01139746; ?>
<?php unset($__componentOriginalf94ed9c5393ef72725d159fe01139746); ?>
<?php endif; ?>

                            </div>

                            <div class="relative">

                                <label class="mb-2 block text-sm font-semibold text-slate-700">
                                    Password
                                </label>

                                <input id="password" type="password" name="password" required
                                    class="w-full rounded-xl border border-slate-300 px-4 py-3 pr-10 outline-none transition focus:border-blue-600 focus:ring-4 focus:ring-blue-100">

                                <!-- Eye Toggle Button -->
                                <button type="button" onclick="togglePassword('password', this)"
                                    class="absolute right-3 top-[42px] text-slate-500 hover:text-slate-700">

                                    <!-- Eye Closed (default) -->
                                    <svg id="eyeClosed-password" xmlns="http://www.w3.org/2000/svg" class="h-4 w-4"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path
                                            d="M17.94 17.94A10.94 10.94 0 0 1 12 20C5 20 1 12 1 12a21.77 21.77 0 0 1 5.06-6.94" />
                                        <path
                                            d="M9.9 4.24A10.94 10.94 0 0 1 12 4c7 0 11 8 11 8a21.77 21.77 0 0 1-4.22 5.67" />
                                        <line x1="1" y1="1" x2="23" y2="23" />
                                    </svg>

                                    <!-- Eye Open -->
                                    <svg id="eyeOpen-password" xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 hidden"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" />
                                        <circle cx="12" cy="12" r="3" />
                                    </svg>

                                </button>

                            </div>

                            <div class="flex items-center justify-between text-sm">

                                <label class="flex items-center gap-2 text-slate-600">

                                    <input type="checkbox" name="remember"
                                        class="rounded border-slate-300 text-blue-600">

                                    Remember me

                                </label>

                                <?php if(Route::has('password.request')): ?>
                                    <a href="<?php echo e(route('password.request')); ?>"
                                        class="font-medium text-blue-600 hover:text-blue-700">
                                        Forgot Password?
                                    </a>
                                <?php endif; ?>

                            </div>

                            <button type="submit"
                                class="w-full rounded-xl bg-blue-600 py-3 font-semibold text-white transition duration-300 hover:-translate-y-0.5 hover:bg-blue-700">

                                Sign In

                            </button>

                        </form>

                        <div class="mt-8 text-center text-sm text-slate-600">

                            Don't have an account?

                            <a href="<?php echo e(route('register')); ?>"
                                class="font-semibold text-blue-600 hover:text-blue-700">

                                Create Account

                            </a>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <script>
        function togglePassword(id) {

            const input = document.getElementById(id);
            const eyeOpen = document.getElementById("eyeOpen-" + id);
            const eyeClosed = document.getElementById("eyeClosed-" + id);

            if (input.type === "password") {
                input.type = "text";
                eyeOpen.classList.remove("hidden");
                eyeClosed.classList.add("hidden");
            } else {
                input.type = "password";
                eyeOpen.classList.add("hidden");
                eyeClosed.classList.remove("hidden");
            }
        }

    </script>

 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal69dc84650370d1d4dc1b42d016d7226b)): ?>
<?php $attributes = $__attributesOriginal69dc84650370d1d4dc1b42d016d7226b; ?>
<?php unset($__attributesOriginal69dc84650370d1d4dc1b42d016d7226b); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal69dc84650370d1d4dc1b42d016d7226b)): ?>
<?php $component = $__componentOriginal69dc84650370d1d4dc1b42d016d7226b; ?>
<?php unset($__componentOriginal69dc84650370d1d4dc1b42d016d7226b); ?>
<?php endif; ?>
<?php /**PATH C:\laragon\www\Fine-Air-fixed\resources\views/auth/login.blade.php ENDPATH**/ ?>