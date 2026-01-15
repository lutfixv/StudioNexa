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
        <section class="max-w-5xl mx-auto px-4 pt-16 pb-10 text-center">
            <h1 class="text-3xl md:text-4xl font-extrabold mb-3">
                Pilih paket Studio Nexa<br>
                yang cocok buat perjalanan brand kamu.
            </h1>
            <p class="text-slate-400 max-w-2xl mx-auto">
                Semua paket fokus ke konten social media, dengan gaya visual modern dan relevan untuk Gen Z.
            </p>
        </section>

        <section class="max-w-5xl mx-auto px-4 pb-16 grid md:grid-cols-3 gap-6">
            <?php $__currentLoopData = $packages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $package): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="bg-slate-900 border border-slate-700 rounded-3xl p-6 flex flex-col">
                    <p class="text-xs uppercase tracking-widest text-indigo-300 mb-2">
                        <?php echo e($package->name); ?>

                    </p>
                    <p class="text-sm text-left text-slate-300 mb-3">
                        <?php echo e($package->short_description); ?>

                    </p>
                    <p class="text-left mb-4">
                        <span class="text-2xl font-extrabold">
                            Rp <?php echo e(number_format($package->price_monthly, 0, ',', '.')); ?>

                        </span>
                        <span class="text-xs text-slate-400"> / bulan</span>
                    </p>

                    <?php if($package->features): ?>
                        <ul class="text-xs text-slate-300 space-y-2 mb-4 flex-1 text-left">
                            <?php $__currentLoopData = $package->features; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $feature): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li class="flex gap-2">
                                    <span class="mt-[3px] w-1.5 h-1.5 rounded-full bg-indigo-400"></span>
                                    <span><?php echo e($feature); ?></span>
                                </li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                    <?php endif; ?>

                    <?php if(auth()->guard()->check()): ?>
                        <a href="<?php echo e(route('projects.create', ['package_id' => $package->id])); ?>"
                           class="mt-2 inline-flex justify-center px-4 py-2 rounded-full bg-indigo-500 hover:bg-indigo-400 text-xs font-semibold">
                            Mulai brief dengan paket ini
                        </a>
                    <?php else: ?>
                        <a href="<?php echo e(route('register')); ?>"
                           class="mt-2 inline-flex justify-center px-4 py-2 rounded-full border border-indigo-400 text-xs font-semibold">
                            Buat akun client dulu
                        </a>
                    <?php endif; ?>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </section>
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
<?php /**PATH C:\WebProjects\StudioNexaWeb\laravel\resources\views/landing/pricing.blade.php ENDPATH**/ ?>