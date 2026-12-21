

<?php $__env->startSection('title', 'Laporan'); ?>

<?php $__env->startSection('content'); ?>
    <p class="mb-6 text-sm text-stone-600">Ringkasan reservasi dan pembayaran Lahangan Sweet.</p>

    <div class="grid gap-5 sm:grid-cols-2 xl:grid-cols-3">
        <article class="rounded-xl bg-white p-6 shadow-sm">
            <p class="text-sm text-stone-500">Total reservasi</p>
            <p class="mt-3 text-3xl font-bold text-green-950"><?php echo e($totalReservasi); ?></p>
        </article>
        <article class="rounded-xl bg-white p-6 shadow-sm">
            <p class="text-sm text-stone-500">Reservasi bulan ini</p>
            <p class="mt-3 text-3xl font-bold text-green-950"><?php echo e($reservasiBulanIni); ?></p>
        </article>
        <article class="rounded-xl bg-white p-6 shadow-sm">
            <p class="text-sm text-stone-500">Total pengunjung</p>
            <p class="mt-3 text-3xl font-bold text-green-950"><?php echo e($totalPengunjung); ?></p>
        </article>
        <article class="rounded-xl bg-white p-6 shadow-sm">
            <p class="text-sm text-stone-500">Pembayaran menunggu verifikasi</p>
            <p class="mt-3 text-3xl font-bold text-amber-600"><?php echo e($pembayaranMenunggu); ?></p>
        </article>
        <article class="rounded-xl bg-white p-6 shadow-sm sm:col-span-2">
            <p class="text-sm text-stone-500">Pembayaran terverifikasi</p>
            <p class="mt-3 text-3xl font-bold text-green-950">Rp<?php echo e(number_format((float) $pembayaranTerverifikasi, 0, ',', '.')); ?></p>
        </article>
    </div>

    <a href="<?php echo e(route('admin.pembayaran.index')); ?>" class="mt-6 inline-flex rounded-lg bg-green-900 px-5 py-3 font-semibold text-white hover:bg-green-800">
        Buka verifikasi pembayaran
    </a>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\lahangan-sweet\resources\views\admin\data\laporan.blade.php ENDPATH**/ ?>