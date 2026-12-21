<?php if($adminMode && $content): ?>
    <?php
        $imageEditable = in_array($content->section_key, ['hero', 'about', 'experience.heading'], true)
            || str_starts_with($content->section_key, 'gallery.photo.');
        $hasOldValues = (string) old('_content_id') === (string) $content->id_konten;
    ?>
    <?php if($content->status_tampil !== 'Tampil'): ?>
        <span class="mb-2 inline-flex rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-800">Disembunyikan dari pengunjung</span>
    <?php endif; ?>
    <div class="edit-controls mt-4">
        <button type="button" data-open-editor="content-editor-<?php echo e($content->id_konten); ?>" class="rounded-lg border border-white/50 bg-black/20 px-4 py-2 text-sm font-semibold text-white hover:bg-black/40">
            Edit <?php echo e($label); ?>

        </button>

        <dialog id="content-editor-<?php echo e($content->id_konten); ?>" class="w-[min(94vw,36rem)] rounded-2xl p-0 shadow-2xl backdrop:bg-black/60">
            <form method="POST" action="<?php echo e(route('admin.beranda.update', $content)); ?>" enctype="multipart/form-data" class="space-y-5 p-6">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PUT'); ?>
                <input type="hidden" name="_content_id" value="<?php echo e($content->id_konten); ?>">

                <div class="flex items-start justify-between gap-4">
                    <div>
                        <h2 class="text-xl font-bold text-forest">Edit <?php echo e($label); ?></h2>
                        <p class="mt-1 text-sm text-gray-500">Perubahan disimpan ke konten beranda.</p>
                    </div>
                    <button type="button" data-close-editor class="rounded-lg px-3 py-1 text-2xl leading-none text-gray-500 hover:bg-gray-100" aria-label="Tutup">&times;</button>
                </div>

                <div>
                    <label for="judul-<?php echo e($content->id_konten); ?>" class="mb-1 block font-medium">Judul</label>
                    <input id="judul-<?php echo e($content->id_konten); ?>" name="judul" maxlength="150" required value="<?php echo e($hasOldValues ? old('judul') : $content->judul); ?>" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-gray-900">
                </div>

                <?php if (! (str_starts_with($content->section_key, 'gallery.photo.'))): ?>
                    <div>
                        <label for="isi-<?php echo e($content->id_konten); ?>" class="mb-1 block font-medium">Isi / deskripsi</label>
                        <textarea id="isi-<?php echo e($content->id_konten); ?>" name="isi_konten" rows="5" maxlength="10000" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-gray-900"><?php echo e($hasOldValues ? old('isi_konten') : $content->isi_konten); ?></textarea>
                    </div>
                <?php endif; ?>

                <?php if($imageEditable): ?>
                    <div>
                        <label for="gambar-<?php echo e($content->id_konten); ?>" class="mb-1 block font-medium">Ganti gambar (JPG, PNG, atau WEBP; maks. 5 MB)</label>
                        <input id="gambar-<?php echo e($content->id_konten); ?>" type="file" name="gambar" accept="image/jpeg,image/png,image/webp" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-gray-900">
                        <?php if($content->gambar): ?>
                            <img src="<?php echo e(asset('storage/' . $content->gambar)); ?>" alt="Gambar <?php echo e($content->judul); ?>" class="mt-3 max-h-40 rounded-lg object-cover">
                            <label class="mt-3 flex items-center gap-2 text-sm text-red-700">
                                <input type="checkbox" name="hapus_gambar" value="1">
                                Hapus gambar saat ini
                            </label>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>

                <?php if($content->section_key === 'gallery.heading'): ?>
                    <div>
                        <label for="gallery-images-<?php echo e($content->id_konten); ?>" class="mb-1 block font-medium">Tambah foto galeri (JPG, PNG, atau WEBP; maks. 5 MB per foto)</label>
                        <input id="gallery-images-<?php echo e($content->id_konten); ?>" type="file" name="gallery_images[]" accept="image/jpeg,image/png,image/webp" multiple class="w-full rounded-lg border border-gray-300 px-3 py-2 text-gray-900">
                        <p class="mt-1 text-sm text-gray-500">Pilih satu atau beberapa foto sekaligus.</p>
                    </div>
                <?php endif; ?>

                <div>
                    <label for="status-<?php echo e($content->id_konten); ?>" class="mb-1 block font-medium">Status tampilan</label>
                    <select id="status-<?php echo e($content->id_konten); ?>" name="status_tampil" required class="w-full rounded-lg border border-gray-300 px-3 py-2 text-gray-900">
                        <option value="Tampil" <?php if(($hasOldValues ? old('status_tampil') : $content->status_tampil) === 'Tampil'): echo 'selected'; endif; ?>>Tampilkan di beranda</option>
                        <option value="Disembunyikan" <?php if(($hasOldValues ? old('status_tampil') : $content->status_tampil) === 'Disembunyikan'): echo 'selected'; endif; ?>>Sembunyikan dari pengunjung</option>
                    </select>
                </div>

                <div class="flex justify-end gap-3 border-t border-gray-100 pt-4">
                    <button type="button" data-close-editor class="rounded-lg border border-gray-300 px-4 py-2 text-gray-700 hover:bg-gray-50">Batal</button>
                    <button type="submit" class="rounded-lg bg-forest px-5 py-2 font-semibold text-white hover:bg-green-900">Simpan Perubahan</button>
                </div>
            </form>
        </dialog>
    </div>
<?php endif; ?>
<?php /**PATH C:\xampp\htdocs\lahangan-sweet\resources\views/beranda/partials/content-editor.blade.php ENDPATH**/ ?>