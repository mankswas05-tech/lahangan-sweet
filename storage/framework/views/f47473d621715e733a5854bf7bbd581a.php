<header class="sticky top-0 z-30 border-b border-stone-200/80 bg-[#F6F5F0]/95 backdrop-blur">
    <div class="flex min-h-24 items-center justify-between gap-4 px-5 py-4 md:px-8">
        <div class="flex items-center gap-3">
            <button type="button" data-admin-sidebar-toggle aria-label="Buka menu"
                    class="rounded-lg border border-stone-300 px-3 py-2 text-green-950 md:hidden">
                ☰
            </button>
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-[#1B382B] md:text-3xl"><?php echo e($pageTitle); ?></h1>
                <p class="hidden text-sm text-stone-500 sm:block"><?php echo $__env->yieldContent('page-description', 'Panel pengelolaan Lahangan Sweet'); ?></p>
            </div>
        </div>
        <div class="flex items-center gap-3">
            <div class="hidden text-right sm:block">
                <p class="text-xs text-stone-500">Masuk sebagai</p>
                <p class="font-semibold text-stone-800"><?php echo e(Auth::guard('admin')->user()->username); ?></p>
            </div>
            <div class="flex h-10 w-10 items-center justify-center rounded-full bg-[#1B382B] text-sm font-bold text-white" aria-hidden="true">
                <?php echo e(strtoupper(substr(Auth::guard('admin')->user()->username, 0, 1))); ?>

            </div>
        </div>
    </div>
</header>
<?php /**PATH C:\xampp\htdocs\lahangan-sweet\resources\views/admin/partials/header.blade.php ENDPATH**/ ?>