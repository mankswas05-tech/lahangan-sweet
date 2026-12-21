

<?php $__env->startSection('title', 'Data Camping'); ?>
<?php $__env->startSection('page-description', 'Kelola paket camping, tarif, dan kapasitas'); ?>

<?php $__env->startSection('content'); ?>
    <?php if(session('success')): ?>
        <div class="mb-5 rounded-xl border border-green-200 bg-green-50 p-4 text-sm font-medium text-green-900"><?php echo e(session('success')); ?></div>
    <?php endif; ?>
    <?php if(session('error')): ?>
        <div class="mb-5 rounded-xl border border-red-200 bg-red-50 p-4 text-sm font-medium text-red-900"><?php echo e(session('error')); ?></div>
    <?php endif; ?>

    <div class="camping-actions flex flex-col gap-4 rounded-2xl border border-stone-200/80 bg-white p-5 shadow-sm sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h2 class="text-lg font-bold text-[#1B382B]">Kelola paket camping</h2>
            <p class="mt-1 text-sm text-stone-500">Atur paket, tarif, serta kapasitas tenda yang tersedia.</p>
        </div>
        <a href="<?php echo e(route('admin.camping.create')); ?>" class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#1B382B] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#294C3A] focus:outline-none focus:ring-2 focus:ring-[#1B382B]/30">
            <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>
            Tambah Paket Camping
        </a>
    </div>

    <div class="mt-5 grid grid-cols-1 gap-4 sm:grid-cols-3">
        <article class="rounded-2xl border border-stone-200/80 bg-white p-5 shadow-sm sm:p-6">
            <p class="text-sm font-medium text-stone-500">Total paket camping</p>
            <p class="mt-3 text-3xl font-bold tracking-tight text-[#1B382B]"><?php echo e(number_format($totalPackages, 0, ',', '.')); ?></p>
            <p class="mt-1 text-xs text-stone-400">Semua paket terdaftar</p>
        </article>
        <article class="rounded-2xl border border-stone-200/80 bg-white p-5 shadow-sm sm:p-6">
            <p class="text-sm font-medium text-stone-500">Paket aktif</p>
            <p class="mt-3 text-3xl font-bold tracking-tight text-[#1B382B]"><?php echo e(number_format($activePackages, 0, ',', '.')); ?></p>
            <p class="mt-1 text-xs text-stone-400">Tersedia untuk reservasi</p>
        </article>
        <article class="rounded-2xl border border-stone-200/80 bg-white p-5 shadow-sm sm:p-6">
            <p class="text-sm font-medium text-stone-500">Kapasitas tenda aktif</p>
            <p class="mt-3 text-3xl font-bold tracking-tight text-[#1B382B]"><?php echo e(number_format($activeTentCapacity, 0, ',', '.')); ?></p>
            <p class="mt-1 text-xs text-stone-400">Total kapasitas dari paket aktif</p>
        </article>
    </div>

    <section class="mt-5 overflow-hidden rounded-2xl border border-stone-200/80 bg-white shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-3 px-5 py-5 sm:px-6">
            <div>
                <h2 class="text-lg font-bold text-[#1B382B]">Daftar paket camping</h2>
                <p class="mt-1 text-sm text-stone-500">Tarif dan kapasitas setiap paket.</p>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[1050px] text-left text-sm">
                <thead class="border-y border-stone-100 bg-[#FBFBF9] text-xs uppercase tracking-wide text-stone-500">
                    <tr>
                        <th scope="col" class="px-5 py-4 font-semibold sm:px-6">Paket</th>
                        <th scope="col" class="px-4 py-4 font-semibold">Tenda sendiri / orang / malam</th>
                        <th scope="col" class="px-4 py-4 font-semibold">Sewa / tenda / malam</th>
                        <th scope="col" class="px-4 py-4 font-semibold">Kapasitas</th>
                        <th scope="col" class="px-4 py-4 text-center font-semibold">Reservasi</th>
                        <th scope="col" class="px-4 py-4 font-semibold">Status</th>
                        <th scope="col" class="px-5 py-4 font-semibold sm:px-6">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    <?php $__empty_1 = true; $__currentLoopData = $campingOptions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $camping): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr class="transition hover:bg-[#FBFBF9]">
                            <td class="max-w-sm px-5 py-4 sm:px-6">
                                <span class="block font-semibold text-[#1B382B]"><?php echo e($camping->nama_paket); ?></span>
                                <span class="mt-1 block whitespace-normal text-xs leading-5 text-stone-500"><?php echo e($camping->deskripsi); ?></span>
                            </td>
                            <td class="whitespace-nowrap px-4 py-4 font-medium text-stone-700">Rp<?php echo e(number_format((float) $camping->tarif, 0, ',', '.')); ?></td>
                            <td class="whitespace-nowrap px-4 py-4 font-medium text-stone-700">Rp<?php echo e(number_format((float) $camping->tarif_sewa_tenda, 0, ',', '.')); ?></td>
                            <td class="whitespace-nowrap px-4 py-4 text-stone-600"><?php echo e(number_format($camping->kapasitas_tenda, 0, ',', '.')); ?> tenda</td>
                            <td class="whitespace-nowrap px-4 py-4 text-center font-medium text-stone-700"><?php echo e(number_format($camping->reservasies_count, 0, ',', '.')); ?></td>
                            <td class="whitespace-nowrap px-4 py-4">
                                <span class="<?php echo \Illuminate\Support\Arr::toCssClasses([
                                    'rounded-full px-2.5 py-1 text-xs font-semibold',
                                    'bg-[#EAF0EA] text-[#31553F]' => $camping->status === 'Aktif',
                                    'bg-stone-100 text-stone-600' => $camping->status !== 'Aktif',
                                ]); ?>"><?php echo e($camping->status); ?></span>
                            </td>
                            <td class="whitespace-nowrap px-5 py-4 sm:px-6">
                                <div class="flex items-center gap-2">
                                    <a href="<?php echo e(route('admin.camping.edit', $camping)); ?>" class="rounded-lg border border-[#1B382B]/25 px-3 py-2 text-xs font-semibold text-[#1B382B] transition hover:bg-[#EAF0EA]">Edit</a>
                                    <form method="POST" action="<?php echo e(route('admin.camping.destroy', $camping)); ?>" onsubmit="return confirm('Hapus paket camping ini?')">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('DELETE'); ?>
                                        <button type="submit" class="rounded-lg border border-red-200 px-3 py-2 text-xs font-semibold text-red-700 transition hover:bg-red-50">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="7" class="px-5 py-12 text-center text-stone-500">Belum ada paket camping.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <?php if($campingOptions->hasPages()): ?>
            <div class="border-t border-stone-100 px-5 py-4 sm:px-6">
                <?php echo e($campingOptions->links()); ?>

            </div>
        <?php endif; ?>
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\lahangan-sweet\resources\views/admin/data/camping.blade.php ENDPATH**/ ?>