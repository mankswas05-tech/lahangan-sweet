

<?php $__env->startSection('title', 'Data Pengunjung'); ?>

<?php $__env->startSection('content'); ?>
    <p class="mb-6 text-sm text-stone-600">Pengunjung yang pernah membuat reservasi.</p>

    <div class="overflow-x-auto rounded-xl bg-white shadow-sm">
        <table class="w-full min-w-[650px] text-left text-sm">
            <thead class="bg-green-50 text-green-950">
                <tr>
                    <th class="px-5 py-4">Nama</th>
                    <th class="px-5 py-4">Email</th>
                    <th class="px-5 py-4">No. Telepon</th>
                    <th class="px-5 py-4">Jumlah Reservasi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-stone-100">
                <?php $__empty_1 = true; $__currentLoopData = $visitors; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $visitor): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td class="px-5 py-4 font-semibold"><?php echo e($visitor->nama); ?></td>
                        <td class="px-5 py-4"><?php echo e($visitor->email); ?></td>
                        <td class="px-5 py-4"><?php echo e($visitor->no_telepon); ?></td>
                        <td class="px-5 py-4"><?php echo e($visitor->reservasies_count); ?></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="4" class="px-5 py-12 text-center text-stone-500">Belum ada data pengunjung.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <div class="mt-5"><?php echo e($visitors->links()); ?></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\lahangan-sweet\resources\views\admin\data\pengunjung.blade.php ENDPATH**/ ?>