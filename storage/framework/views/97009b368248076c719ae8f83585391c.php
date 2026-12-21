

<?php $__env->startSection('title', 'Verifikasi Pembayaran'); ?>

<?php $__env->startSection('content'); ?>
    <?php if(session('success')): ?>
        <div class="mb-5 rounded-xl bg-green-100 p-4 text-green-900"><?php echo e(session('success')); ?></div>
    <?php endif; ?>
    <?php if($errors->any()): ?>
        <div class="mb-5 rounded-xl bg-red-100 p-4 text-red-900">
            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><p><?php echo e($error); ?></p><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    <?php endif; ?>

    <div class="overflow-x-auto rounded-xl bg-white shadow-sm">
        <table class="w-full min-w-[900px] text-left text-sm">
            <thead class="bg-green-50 text-green-950">
                <tr>
                    <th class="px-5 py-4">Kode booking</th>
                    <th class="px-5 py-4">Pengunjung</th>
                    <th class="px-5 py-4">DP</th>
                    <th class="px-5 py-4">Status</th>
                    <th class="px-5 py-4">Bukti</th>
                    <th class="px-5 py-4">Tindakan</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-stone-100">
                <?php $__empty_1 = true; $__currentLoopData = $payments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $payment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td class="px-5 py-4">
                            <strong><?php echo e($payment->reservasi->kode_booking); ?></strong>
                            <span class="mt-1 block text-stone-500"><?php echo e($payment->reservasi->camping->nama_paket); ?></span>
                        </td>
                        <td class="px-5 py-4">
                            <?php echo e($payment->reservasi->pengunjung->nama); ?>

                            <span class="mt-1 block text-stone-500"><?php echo e($payment->reservasi->pengunjung->no_telepon); ?></span>
                        </td>
                        <td class="px-5 py-4">Rp<?php echo e(number_format((float) $payment->jumlah_bayar, 0, ',', '.')); ?></td>
                        <td class="px-5 py-4"><?php echo e($payment->status_verifikasi); ?></td>
                        <td class="px-5 py-4">
                            <a href="<?php echo e(asset('storage/' . $payment->bukti_transfer)); ?>" target="_blank" rel="noopener" class="font-semibold text-green-800 underline">Lihat bukti</a>
                            <span class="mt-1 block text-xs text-stone-500"><?php echo e($payment->tanggal_pembayaran->format('d M Y H:i')); ?></span>
                        </td>
                        <td class="px-5 py-4">
                            <?php if($payment->status_verifikasi === 'Menunggu Verifikasi'): ?>
                                <div class="flex flex-wrap gap-2">
                                    <form method="POST" action="<?php echo e(route('admin.pembayaran.update', $payment)); ?>">
                                        <?php echo csrf_field(); ?>
                                        <input type="hidden" name="status_verifikasi" value="Terverifikasi">
                                        <button class="rounded-lg bg-green-800 px-3 py-2 font-semibold text-white hover:bg-green-900">Verifikasi</button>
                                    </form>
                                    <form method="POST" action="<?php echo e(route('admin.pembayaran.update', $payment)); ?>" onsubmit="return confirm('Tolak bukti transfer ini?')">
                                        <?php echo csrf_field(); ?>
                                        <input type="hidden" name="status_verifikasi" value="Bukti Ditolak">
                                        <button class="rounded-lg bg-red-700 px-3 py-2 font-semibold text-white hover:bg-red-800">Tolak</button>
                                    </form>
                                </div>
                            <?php else: ?>
                                <span class="text-stone-500">Sudah diproses</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="6" class="px-5 py-12 text-center text-stone-500">Belum ada pembayaran masuk.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <div class="mt-5"><?php echo e($payments->links()); ?></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\lahangan-sweet\resources\views\admin\pembayaran\index.blade.php ENDPATH**/ ?>