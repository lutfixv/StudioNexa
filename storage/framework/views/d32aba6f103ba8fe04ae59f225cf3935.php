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
        <h2 class="font-semibold text-xl text-gray-100 leading-tight">
            <?php echo e(__('Project Studio Nexa Kamu')); ?>

        </h2>
     <?php $__env->endSlot(); ?>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="bg-slate-900 border border-slate-800 shadow-sm sm:rounded-3xl p-6">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <p class="text-sm font-semibold text-slate-100">Portal Project</p>
                        <p class="text-xs text-slate-400">
                            Di sini kamu bisa pantau semua project yang berjalan di Studio Nexa.
                        </p>
                    </div>
                    <a href="<?php echo e(route('projects.create')); ?>"
                       class="inline-flex items-center px-4 py-2 rounded-full bg-indigo-500 text-xs font-semibold">
                        + Buat project baru
                    </a>
                </div>

                <?php if(session('status')): ?>
                    <div class="mb-4 text-xs text-emerald-300 bg-emerald-900/30 border border-emerald-700 rounded-xl px-3 py-2">
                        <?php echo e(session('status')); ?>

                    </div>
                <?php endif; ?>

                <?php if($projects->isEmpty()): ?>
                    <p class="text-xs text-slate-500">
                        Belum ada project. Yuk mulai dengan klik tombol <span class="font-semibold">"Buat project baru"</span>.
                    </p>
                <?php else: ?>
                    <div class="space-y-3 text-sm">
                        <?php $__currentLoopData = $projects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $project): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <a href="<?php echo e(route('projects.show', $project)); ?>"
                               class="flex items-center justify-between px-4 py-3 rounded-2xl bg-slate-800/70 hover:bg-slate-800 border border-slate-700">
                                <div>
                                    <p class="font-semibold text-slate-100"><?php echo e($project->title); ?></p>
                                    <p class="text-[11px] text-slate-400">
                                        Status: <span class="uppercase"><?php echo e($project->status); ?></span>
                                        <?php if($project->package): ?>
                                            · Paket <?php echo e($project->package->name); ?>

                                        <?php endif; ?>
                                    </p>
                                </div>
                                <div class="text-right text-[11px] text-slate-400">
                                    <?php if($project->deadline): ?>
                                        Deadline: <?php echo e($project->deadline->format('d M Y')); ?><br>
                                    <?php endif; ?>
                                    <span>Dibuat: <?php echo e($project->created_at->format('d M Y')); ?></span>
                                </div>
                            </a>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                <?php endif; ?>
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
<?php /**PATH C:\WebProjects\StudioNexaWeb\laravel\resources\views/portal/projects/index.blade.php ENDPATH**/ ?>