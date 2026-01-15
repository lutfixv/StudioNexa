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
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-slate-100 leading-tight">
                Detail Project
            </h2>

            <div class="flex items-center gap-3">
                <form action="<?php echo e(route('projects.destroy', $project)); ?>"
          method="POST"
          onsubmit="return confirm('Yakin hapus project ini?')">
        <?php echo csrf_field(); ?>
        <?php echo method_field('DELETE'); ?>

        <button type="submit"
                class="text-sm rounded-lg bg-red-600 px-4 py-2 text-white hover:bg-red-500">
            Hapus Project
        </button>
    </form>
                <a href="<?php echo e(route('projects.index')); ?>"
                   class="text-sm text-slate-300 hover:text-white">
                    ← Kembali
                </a>    
            </div>
        </div>
     <?php $__env->endSlot(); ?>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-slate-950 border border-slate-800 sm:rounded-xl">
                <div class="p-6 text-slate-50 space-y-4">
                    <div>
                        <p class="text-xs text-slate-400">Judul</p>
                        <p class="text-lg font-semibold"><?php echo e($project->title); ?></p>
                    </div>

                    <div>
                        <p class="text-xs text-slate-400">Paket</p>
                        <p class="text-sm"><?php echo e($project->package?->name ?? '-'); ?></p>
                    </div>

                    <div>
                        <p class="text-xs text-slate-400">Status</p>
                        <p class="text-sm"><?php echo e(\Illuminate\Support\Str::headline($project->status)); ?></p>
                    </div>

                    <div>
                        <p class="text-xs text-slate-400">Brief</p>
                        <p class="text-sm text-slate-200 whitespace-pre-line">
                            <?php echo e($project->brief ?? '-'); ?>

                        </p>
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
<?php endif; ?>
<?php /**PATH C:\WebProjects\StudioNexaWeb\laravel\resources\views/client/projects/show.blade.php ENDPATH**/ ?>