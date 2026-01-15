<?php if (isset($component)) { $__componentOriginal93de8e0a087f04fe46c2e97bf2f4abc9 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal93de8e0a087f04fe46c2e97bf2f4abc9 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.landing-layout','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('landing-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
    <div class="min-h-screen bg-slate-950 text-slate-50">
        <div class="mx-auto max-w-6xl px-4 py-8 lg:py-10">
            <header class="flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div
                        class="flex h-9 w-9 items-center justify-center rounded-full bg-slate-900 border border-slate-700 text-xs font-semibold">
                        SN
                    </div>
                    <span class="text-sm font-semibold tracking-wide text-slate-100">
                        Studio Nexa
                    </span>
                </div>

                <nav class="flex items-center gap-8 text-sm">
                    <a href="<?php echo e(route('home')); ?>" class="text-slate-300 hover:text-white">
                        Home
                    </a>
                    <a href="<?php echo e(route('pricing')); ?>" class="text-slate-300 hover:text-white">
                        Pricing
                    </a>

                    <?php if(auth()->guard()->check()): ?>
                        <?php if(auth()->user()->role === 'admin'): ?>
                            <a href="<?php echo e(route('admin.dashboard')); ?>" class="text-slate-100 hover:text-white">
                                Admin
                            </a>
                            <a href="<?php echo e(route('projects.index')); ?>">Portal Project</a>
                        <?php else: ?>
                            <a href="<?php echo e(route('projects.index')); ?>" class="text-slate-100 hover:text-white">
                                Portal Project
                            </a>
                            <a href="<?php echo e(route('login')); ?>">Log in</a>
                            <a href="<?php echo e(route('register')); ?>">Get Started</a>
                        <?php endif; ?>

                        <form action="<?php echo e(route('logout')); ?>" method="POST" class="inline">
                            <?php echo csrf_field(); ?>
                            <button class="ml-4 text-slate-400 hover:text-white">
                                Logout
                            </button>
                        </form>
                    <?php else: ?>
                        <a href="<?php echo e(route('login')); ?>"
                           class="px-4 py-2 rounded-full text-sm bg-slate-800 hover:bg-slate-700 text-slate-100">
                            Log in
                        </a>
                        <a href="<?php echo e(route('register')); ?>"
                           class="px-4 py-2 rounded-full text-sm bg-indigo-500 hover:bg-indigo-400 text-white">
                            Get Started
                        </a>
                    <?php endif; ?>
                </nav>
            </header>

            
            <main class="mt-16 grid gap-12 lg:grid-cols-[minmax(0,1.4fr)_minmax(0,1fr)] items-start">

                
                <section>
                    <p class="text-xs font-semibold tracking-[0.25em] text-indigo-300 uppercase">
                        Studio Nexa · Next Gen Creative Studio
                    </p>

                    <h1 class="mt-5 text-4xl sm:text-5xl lg:text-6xl font-bold leading-tight text-slate-50">
                        Bikin brand kamu <span class="text-indigo-400">naik kelas</span>
                        dengan konten next-gen.
                    </h1>

                    <p class="mt-5 max-w-xl text-base text-slate-400">
                        Studio Nexa bantu UMKM, kreator, dan brand muda punya identitas visual yang rapi,
                        konten konsisten, dan strategi digital yang relevan buat Gen Z.
                    </p>

                    
                    <div class="mt-10 flex flex-wrap gap-4">
                        <a href="<?php echo e(route('pricing')); ?>"
                           class="px-8 py-3 rounded-full text-sm font-semibold bg-indigo-500 hover:bg-indigo-400 text-white shadow-lg shadow-indigo-500/30">
                            Lihat paket layanan
                        </a>

                        <a href="<?php echo e(route('register')); ?>"
                           class="px-8 py-3 rounded-full text-sm font-semibold border border-slate-600 text-slate-100 hover:bg-slate-800/60">
                            Daftar akun client
                        </a>
                    </div>

                    <div class="mt-6 flex flex-wrap gap-4 text-xs text-slate-500">
                        <span>• Social-media-first design</span>
                        <span>• Konten short-form siap upload</span>
                        <span>• Support friendly & cepat</span>
                    </div>
                </section>

                
                <aside
                    class="rounded-3xl bg-slate-900/60 border border-slate-800 px-6 py-6 lg:px-8 lg:py-8 shadow-xl shadow-indigo-500/20">
                    <p class="text-xs font-semibold tracking-[0.22em] text-slate-400 uppercase">
                        Sample Paket Studio Nexa
                    </p>

                    <div class="mt-4 space-y-4">
                        <?php $__currentLoopData = $packages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $package): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div
                                class="rounded-2xl bg-slate-900/80 border border-slate-800 px-4 py-4 hover:border-indigo-500/70 transition">
                                <div class="flex items-start justify-between gap-3">
                                    <div>
                                        <p class="text-sm font-semibold text-slate-100">
                                            <?php echo e($package->name); ?>

                                        </p>
                                        <p class="mt-1 text-xs text-slate-400">
                                            <?php echo e($package->short_description); ?>

                                        </p>
                                    </div>
                                    <p class="text-sm font-semibold text-indigo-300 whitespace-nowrap">
                                        Rp <?php echo e(number_format($package->price_monthly, 0, ',', '.')); ?>/bln
                                    </p>
                                </div>

                                <?php if(is_array($package->features)): ?>
                                    <ul class="mt-3 space-y-1 text-xs text-slate-500">
                                        <?php $__currentLoopData = $package->features; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $feature): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <li>• <?php echo e($feature); ?></li>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </ul>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>

                    <p class="mt-4 text-xs text-slate-500">
                        Studio Nexa menggabungkan studio kreatif + academy. Kamu bisa pesan konten sambil belajar
                        cara bikin konten sendiri.
                    </p>
                </aside>
            </main>

            
            <footer class="mt-16 border-t border-slate-800/60 pt-6 text-sm text-slate-400">
                <p>Studio Nexa &copy; <?php echo e(date('Y')); ?>. All rights reserved.</p>
            </footer>
        </div>
    </div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal93de8e0a087f04fe46c2e97bf2f4abc9)): ?>
<?php $attributes = $__attributesOriginal93de8e0a087f04fe46c2e97bf2f4abc9; ?>
<?php unset($__attributesOriginal93de8e0a087f04fe46c2e97bf2f4abc9); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal93de8e0a087f04fe46c2e97bf2f4abc9)): ?>
<?php $component = $__componentOriginal93de8e0a087f04fe46c2e97bf2f4abc9; ?>
<?php unset($__componentOriginal93de8e0a087f04fe46c2e97bf2f4abc9); ?>
<?php endif; ?>
<?php /**PATH C:\WebProjects\StudioNexaWeb\laravel\resources\views/landing/home.blade.php ENDPATH**/ ?>