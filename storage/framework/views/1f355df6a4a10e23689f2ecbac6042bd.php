

<?php $__env->startSection('title', 'Data Reservasi'); ?>

<?php $__env->startSection('content'); ?>
    <p class="mb-6 text-sm text-stone-600">Daftar reservasi dan paket camping yang dipilih.</p>

    <div class="overflow-x-auto rounded-xl bg-white shadow-sm">
        <table class="w-full min-w-[900px] text-left text-sm">
            <thead class="bg-green-50 text-green-950">
                <tr>
                    <th class="px-5 py-4">Kode</th>
                    <th class="px-5 py-4">Pengunjung</th>
                    <th class="px-5 py-4">Paket</th>
                    <th class="px-5 py-4">Tanggal</th>
                    <th class="px-5 py-4">Jumlah</th>
                    <th class="px-5 py-4">Total</th>
                    <th class="px-5 py-4">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-stone-100">
                <?php $__empty_1 = true; $__currentLoopData = $reservations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $reservation): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td class="px-5 py-4 font-semibold"><?php echo e($reservation->kode_booking); ?></td>
                        <td class="px-5 py-4">
                            <?php echo e($reservation->pengunjung->nama); ?>

                            <span class="mt-1 block text-stone-500"><?php echo e($reservation->pengunjung->no_telepon); ?></span>
                        </td>
                        <td class="px-5 py-4"><?php echo e($reservation->camping->nama_paket); ?></td>
                        <td class="px-5 py-4">
                            <?php echo e($reservation->tanggal_checkin->format('d M Y')); ?>

                            <span class="block text-stone-500">s.d. <?php echo e($reservation->tanggal_checkout->format('d M Y')); ?></span>
                        </td>
                        <td class="px-5 py-4"><?php echo e($reservation->jumlah_pengunjung); ?> orang · <?php echo e($reservation->jumlah_tenda_sewa); ?> tenda</td>
                        <td class="px-5 py-4">Rp<?php echo e(number_format((float) $reservation->total_biaya, 0, ',', '.')); ?></td>
                        <td class="px-5 py-4"><?php echo e($reservation->status_reservasi); ?></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="7" class="px-5 py-12 text-center text-stone-500">Belum ada reservasi.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <div class="mt-5"><?php echo e($reservations->links()); ?></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\lahangan-sweet\resources\views\admin\data\reservasi.blade.php ENDPATH**/ ?>