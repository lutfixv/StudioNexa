
<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo e($title ?? 'Studio Nexa – Next Gen Creative Studio'); ?></title>

    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
</head>
<body class="font-sans antialiased bg-slate-950 text-slate-50">
    <div class="min-h-screen flex flex-col">

        
        <header class="border-b border-slate-800 bg-slate-950/80 backdrop-blur">
            <div class="max-w-6xl mx-auto px-4 py-3 flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <span class="inline-flex h-8 w-8 items-center justify-center rounded-xl bg-indigo-500/10 border border-indigo-400/40">
                        <span class="text-xs font-bold tracking-tight">SN</span>
                    </span>
                    <span class="font-semibold text-sm tracking-wide">Studio Nexa</span>
                </div>

                <nav class="flex items-center gap-4 text-xs text-slate-300">
                    <a href="<?php echo e(route('home')); ?>" class="hover:text-white">Home</a>
                    <a href="<?php echo e(route('pricing')); ?>" class="hover:text-white">Pricing</a>

                    <?php if(auth()->guard()->check()): ?>
                        <a href="<?php echo e(route('projects.index')); ?>" class="hover:text-white">Portal Project</a>
                        <form method="POST" action="<?php echo e(route('logout')); ?>" class="inline">
                    <?php echo csrf_field(); ?>
                        <button type="submit">Logout</button>
                        </form>
                    <?php else: ?>
                        <a href="<?php echo e(route('login')); ?>">Log in</a>
                        <a href="<?php echo e(route('register')); ?>">Get Started</a>
                    <?php endif; ?>

                    <?php if(auth()->guard()->guest()): ?>
                        <a href="<?php echo e(route('login')); ?>"
                           class="px-3 py-1 rounded-full border border-slate-600 text-[11px] hover:bg-slate-800">
                            Log in
                        </a>
                    <?php endif; ?>
                </nav>
            </div>
        </header>

        
        <main class="flex-1">
            <?php echo e($slot); ?>

        </main>

        
        <footer class="border-t border-slate-800 bg-slate-950/90">
            <div class="max-w-6xl mx-auto px-4 py-4 text-[11px] text-slate-500 flex justify-between">
                <span>© <?php echo e(date('Y')); ?> Studio Nexa. All rights reserved.</span>
                <span>Built with Laravel & Tailwind CSS.</span>
            </div>
        </footer>
    </div>
</body>
</html>
<?php /**PATH C:\WebProjects\StudioNexaWeb\laravel\resources\views/layouts/app.blade.php ENDPATH**/ ?>