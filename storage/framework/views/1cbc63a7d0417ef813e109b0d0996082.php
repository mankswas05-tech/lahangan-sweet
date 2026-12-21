

<?php $__env->startSection('title', 'Dashboard Admin'); ?>

<?php $__env->startSection('content'); ?>
    <p class="mb-6 text-stone-600">Selamat datang di panel pengelolaan Lahangan Sweet.</p>

    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-4">
        <article class="rounded-xl bg-white p-6 shadow-sm">
            <p class="text-sm text-stone-500">Total Camping</p>
            <p class="mt-3 text-3xl font-bold text-green-900"><?php echo e($totalCamping); ?></p>
        </article>
        <article class="rounded-xl bg-white p-6 shadow-sm">
            <p class="text-sm text-stone-500">Total Reservasi</p>
            <p class="mt-3 text-3xl font-bold text-green-900"><?php echo e($totalReservasi); ?></p>
        </article>
        <article class="rounded-xl bg-white p-6 shadow-sm">
            <p class="text-sm text-stone-500">Total Pengunjung</p>
            <p class="mt-3 text-3xl font-bold text-green-900"><?php echo e($totalPengunjung); ?></p>
        </article>
        <article class="rounded-xl bg-white p-6 shadow-sm">
            <p class="text-sm text-stone-500">Reservasi Menunggu</p>
            <p class="mt-3 text-3xl font-bold text-orange-600"><?php echo e($reservasiMenunggu); ?></p>
        </article>
    </div>

    <section class="mt-8 rounded-xl bg-white p-6 shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h2 class="text-lg font-bold text-gray-800">Pembayaran menunggu verifikasi</h2>
                <p class="mt-1 text-sm text-stone-600"><?php echo e($pembayaranMenunggu); ?> bukti transfer perlu diperiksa.</p>
            </div>
            <a href="<?php echo e(route('admin.pembayaran.index')); ?>" class="rounded-lg bg-green-900 px-5 py-3 font-semibold text-white hover:bg-green-800">
                Buka verifikasi pembayaran
            </a>
        </div>
    </section>

    <section class="mt-5 rounded-xl bg-white p-6 shadow-sm">
        <h2 class="text-lg font-bold text-gray-800">Akses cepat</h2>
        <div class="mt-4 flex flex-wrap gap-3">
            <a href="<?php echo e(route('admin.reservasi.index')); ?>" class="rounded-lg border border-green-900 px-4 py-2 font-semibold text-green-950 hover:bg-green-50">Lihat reservasi</a>
            <a href="<?php echo e(route('admin.camping.index')); ?>" class="rounded-lg border border-green-900 px-4 py-2 font-semibold text-green-950 hover:bg-green-50">Data camping</a>
            <a href="<?php echo e(route('admin.pengunjung.index')); ?>" class="rounded-lg border border-green-900 px-4 py-2 font-semibold text-green-950 hover:bg-green-50">Data pengunjung</a>
            <a href="<?php echo e(route('admin.laporan.index')); ?>" class="rounded-lg border border-green-900 px-4 py-2 font-semibold text-green-950 hover:bg-green-50">Lihat laporan</a>
        </div>
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\lahangan-sweet\resources\views\admin\dashboard.blade.php ENDPATH**/ ?>