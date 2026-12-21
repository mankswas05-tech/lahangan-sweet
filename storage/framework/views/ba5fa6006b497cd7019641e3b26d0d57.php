<header class="sticky top-0 z-30 border-b border-stone-200 bg-white/95 backdrop-blur">
    <div class="flex min-h-20 items-center justify-between gap-4 px-5 py-4 md:px-8">
        <div class="flex items-center gap-3">
            <button type="button" data-admin-sidebar-toggle aria-label="Buka menu"
                    class="rounded-lg border border-stone-300 px-3 py-2 text-green-950 md:hidden">
                ☰
            </button>
            <div>
                <h1 class="text-lg font-bold text-green-950 md:text-xl"><?php echo e($pageTitle); ?></h1>
                <p class="hidden text-sm text-stone-500 sm:block">Panel pengelolaan Lahangan Sweet</p>
            </div>
        </div>
        <div class="text-right">
            <p class="text-xs text-stone-500">Masuk sebagai</p>
            <p class="font-semibold text-stone-800"><?php echo e(Auth::guard('admin')->user()->username); ?></p>
        </div>
    </div>
</header>
<?php /**PATH C:\xampp\htdocs\lahangan-sweet\resources\views\admin\partials\header.blade.php ENDPATH**/ ?>