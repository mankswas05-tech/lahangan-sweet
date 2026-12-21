

<?php $__env->startSection('title', 'Data Camping'); ?>

<?php $__env->startSection('content'); ?>
    <?php if(session('success')): ?>
        <div class="mb-5 rounded-xl bg-green-100 p-4 text-green-900"><?php echo e(session('success')); ?></div>
    <?php endif; ?>
    <?php if(session('error')): ?>
        <div class="mb-5 rounded-xl bg-red-100 p-4 text-red-900"><?php echo e(session('error')); ?></div>
    <?php endif; ?>

    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <p class="text-sm text-stone-600">Tambah dan kelola paket camping, tarif, serta kapasitas tendanya.</p>
        <a href="<?php echo e(route('admin.camping.create')); ?>" class="rounded-lg bg-green-900 px-5 py-3 font-semibold text-white hover:bg-green-800">
            Tambah Paket Camping
        </a>
    </div>

    <div class="overflow-x-auto rounded-xl bg-white shadow-sm">
        <table class="w-full min-w-[1050px] text-left text-sm">
            <thead class="bg-green-50 text-green-950">
                <tr>
                    <th class="px-5 py-4">Paket</th>
                    <th class="px-5 py-4">Tenda sendiri / orang / malam</th>
                    <th class="px-5 py-4">Sewa / tenda / malam</th>
                    <th class="px-5 py-4">Kapasitas tenda</th>
                    <th class="px-5 py-4">Reservasi</th>
                    <th class="px-5 py-4">Status</th>
                    <th class="px-5 py-4">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-stone-100">
                <?php $__empty_1 = true; $__currentLoopData = $campingOptions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $camping): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td class="px-5 py-4">
                            <strong><?php echo e($camping->nama_paket); ?></strong>
                            <span class="mt-1 block text-stone-500"><?php echo e($camping->deskripsi); ?></span>
                        </td>
                        <td class="px-5 py-4">Rp<?php echo e(number_format((float) $camping->tarif, 0, ',', '.')); ?></td>
                        <td class="px-5 py-4">Rp<?php echo e(number_format((float) $camping->tarif_sewa_tenda, 0, ',', '.')); ?></td>
                        <td class="px-5 py-4"><?php echo e($camping->kapasitas_tenda); ?> tenda</td>
                        <td class="px-5 py-4"><?php echo e($camping->reservasies_count); ?></td>
                        <td class="px-5 py-4"><?php echo e($camping->status); ?></td>
                        <td class="px-5 py-4">
                            <div class="flex items-center gap-2">
                                <a href="<?php echo e(route('admin.camping.edit', $camping)); ?>" class="rounded-lg border border-green-800 px-3 py-2 font-semibold text-green-900 hover:bg-green-50">
                                    Edit
                                </a>
                                <form method="POST" action="<?php echo e(route('admin.camping.destroy', $camping)); ?>" onsubmit="return confirm('Hapus paket camping ini?')">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button type="submit" class="rounded-lg border border-red-700 px-3 py-2 font-semibold text-red-700 hover:bg-red-50">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="7" class="px-5 py-12 text-center text-stone-500">Belum ada paket camping.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <div class="mt-5"><?php echo e($campingOptions->links()); ?></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\lahangan-sweet\resources\views\admin\data\camping.blade.php ENDPATH**/ ?>