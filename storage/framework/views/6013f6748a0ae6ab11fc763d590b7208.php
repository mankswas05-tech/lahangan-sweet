

<?php $__env->startSection('title', $camping->exists ? 'Edit Paket Camping' : 'Tambah Paket Camping'); ?>

<?php $__env->startSection('content'); ?>
    <div class="mx-auto max-w-3xl">
        <p class="mb-6 text-sm text-stone-600">Atur harga tiket tenda sendiri dan harga sewa tenda. Tarif berlaku sama pada hari biasa dan akhir pekan.</p>

        <?php if($errors->any()): ?>
            <div class="mb-5 rounded-xl bg-red-100 p-4 text-red-900">
                <p class="font-semibold">Periksa kembali data paket.</p>
                <ul class="mt-2 list-inside list-disc">
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><?php echo e($error); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="POST"
              action="<?php echo e($camping->exists ? route('admin.camping.update', $camping) : route('admin.camping.store')); ?>"
              class="space-y-5 rounded-xl bg-white p-6 shadow-sm md:p-8">
            <?php echo csrf_field(); ?>
            <?php if($camping->exists): ?>
                <?php echo method_field('PUT'); ?>
            <?php endif; ?>

            <div>
                <label for="nama_paket" class="mb-2 block text-sm font-semibold">Nama Paket</label>
                <input id="nama_paket" name="nama_paket" required maxlength="100"
                       value="<?php echo e(old('nama_paket', $camping->nama_paket)); ?>"
                       class="w-full rounded-lg border border-stone-300 px-4 py-3 focus:border-green-800 focus:outline-none">
                <?php $__errorArgs = ['nama_paket'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="mt-1 text-sm text-red-700"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <div>
                <label for="deskripsi" class="mb-2 block text-sm font-semibold">Deskripsi</label>
                <textarea id="deskripsi" name="deskripsi" rows="5" maxlength="10000" required
                          class="w-full rounded-lg border border-stone-300 px-4 py-3 focus:border-green-800 focus:outline-none"><?php echo e(old('deskripsi', $camping->deskripsi)); ?></textarea>
                <?php $__errorArgs = ['deskripsi'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="mt-1 text-sm text-red-700"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label for="tarif" class="mb-2 block text-sm font-semibold">Tenda sendiri / orang / malam (Rp)</label>
                    <input id="tarif" name="tarif" type="number" min="0" max="99999999.99" step="0.01" required
                           value="<?php echo e(old('tarif', $camping->tarif)); ?>"
                           class="w-full rounded-lg border border-stone-300 px-4 py-3 focus:border-green-800 focus:outline-none">
                    <?php $__errorArgs = ['tarif'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="mt-1 text-sm text-red-700"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <div>
                    <label for="tarif_sewa_tenda" class="mb-2 block text-sm font-semibold">Sewa tenda / tenda / malam (Rp)</label>
                    <input id="tarif_sewa_tenda" name="tarif_sewa_tenda" type="number" min="0" max="99999999.99" step="0.01" required
                           value="<?php echo e(old('tarif_sewa_tenda', $camping->tarif_sewa_tenda ?? 300000)); ?>"
                           class="w-full rounded-lg border border-stone-300 px-4 py-3 focus:border-green-800 focus:outline-none">
                    <p class="mt-1 text-xs text-stone-500">Termasuk maksimal <?php echo e(\App\Models\Camping::RENTAL_TENT_CAPACITY); ?> orang per tenda.</p>
                    <?php $__errorArgs = ['tarif_sewa_tenda'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="mt-1 text-sm text-red-700"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <div>
                    <label for="kapasitas_tenda" class="mb-2 block text-sm font-semibold">Kapasitas tenda</label>
                    <input id="kapasitas_tenda" name="kapasitas_tenda" type="number" min="1" step="1" required
                           value="<?php echo e(old('kapasitas_tenda', $camping->kapasitas_tenda)); ?>"
                           class="w-full rounded-lg border border-stone-300 px-4 py-3 focus:border-green-800 focus:outline-none">
                    <?php $__errorArgs = ['kapasitas_tenda'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="mt-1 text-sm text-red-700"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
            </div>

            <div>
                <label for="status" class="mb-2 block text-sm font-semibold">Status</label>
                <select id="status" name="status" required
                        class="w-full rounded-lg border border-stone-300 bg-white px-4 py-3 focus:border-green-800 focus:outline-none">
                    <option value="Aktif" <?php if(old('status', $camping->status ?? 'Aktif') === 'Aktif'): echo 'selected'; endif; ?>>Aktif</option>
                    <option value="Tidak Aktif" <?php if(old('status', $camping->status) === 'Tidak Aktif'): echo 'selected'; endif; ?>>Tidak Aktif</option>
                </select>
                <?php $__errorArgs = ['status'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="mt-1 text-sm text-red-700"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <div class="flex flex-wrap justify-end gap-3 border-t border-stone-100 pt-5">
                <a href="<?php echo e(route('admin.camping.index')); ?>" class="rounded-lg border border-stone-300 px-5 py-3 font-semibold text-stone-700 hover:bg-stone-50">
                    Batal
                </a>
                <button type="submit" class="rounded-lg bg-green-900 px-5 py-3 font-semibold text-white hover:bg-green-800">
                    <?php echo e($camping->exists ? 'Simpan Perubahan' : 'Tambah Paket'); ?>

                </button>
            </div>
        </form>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\lahangan-sweet\resources\views/admin/data/camping-form.blade.php ENDPATH**/ ?>