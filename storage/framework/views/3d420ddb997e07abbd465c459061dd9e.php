<?php $__env->startSection('content'); ?>
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1">Pengaturan Beranda</h1>
            <p class="text-muted mb-0">Kelola konten yang tampil pada halaman utama Lahangan Sweet.</p>
        </div>
        <a href="<?php echo e(url('/')); ?>" target="_blank" class="btn btn-outline-secondary">Lihat Website ↗</a>
    </div>

    <?php if(session('success')): ?>
        <div class="alert alert-success"><?php echo e(session('success')); ?></div>
    <?php endif; ?>
    <?php if($errors->any()): ?>
        <div class="alert alert-danger"><strong>Periksa kembali input:</strong><ul class="mb-0"><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($error); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></ul></div>
    <?php endif; ?>

    <?php $__empty_1 = true; $__currentLoopData = $sections; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $section): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="card shadow-sm mb-4" id="<?php echo e($section->section_key); ?>">
            <div class="card-header d-flex justify-content-between align-items-center">
                <strong><?php echo e($section->label); ?></strong>
                <span class="badge <?php echo e($section->is_active ? 'bg-success' : 'bg-secondary'); ?>">
                    <?php echo e($section->is_active ? 'Aktif' : 'Disembunyikan'); ?>

                </span>
            </div>
            <div class="card-body">
                <form method="POST" action="<?php echo e(route('admin.homepage.update', $section)); ?>" enctype="multipart/form-data">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('PUT'); ?>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Label kecil / Eyebrow</label>
                            <input name="eyebrow" class="form-control" value="<?php echo e(old('eyebrow', $section->eyebrow)); ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Urutan tampil</label>
                            <input type="number" min="0" name="sort_order" class="form-control" required value="<?php echo e(old('sort_order', $section->sort_order)); ?>">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Judul</label>
                            <input name="title" class="form-control" value="<?php echo e(old('title', $section->title)); ?>">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Subjudul</label>
                            <input name="subtitle" class="form-control" value="<?php echo e(old('subtitle', $section->subtitle)); ?>">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Deskripsi / Isi</label>
                            <textarea name="body" rows="3" class="form-control"><?php echo e(old('body', $section->body)); ?></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Teks tombol</label>
                            <input name="button_label" class="form-control" value="<?php echo e(old('button_label', $section->button_label)); ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Link tombol</label>
                            <input name="button_url" class="form-control" value="<?php echo e(old('button_url', $section->button_url)); ?>" placeholder="/reservasi atau #reservasi">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Konten tambahan (JSON, untuk kartu pengalaman)</label>
                            <textarea name="extra_json" rows="5" class="form-control font-monospace" placeholder='{"cards":[{"title":"Camping","body":"Deskripsi"}]}'><?php echo e(old('extra_json', $section->extra ? json_encode($section->extra, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) : '')); ?></textarea>
                            <small class="text-muted">Gunakan JSON valid. Untuk bagian Pengalaman Wisata, ubah judul dan deskripsi kartu di sini.</small>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Gambar (JPG, PNG, WEBP maks. 5 MB)</label>
                            <input type="file" name="image" accept="image/jpeg,image/png,image/webp" class="form-control">
                            <?php if($section->image_url): ?>
                                <img src="<?php echo e($section->image_url); ?>" alt="Gambar <?php echo e($section->label); ?>" class="img-fluid rounded mt-2" style="max-height:150px">
                            <?php endif; ?>
                        </div>
                        <div class="col-md-6 d-flex flex-column justify-content-center">
                            <div class="form-check form-switch mb-3">
                                <input type="checkbox" class="form-check-input" role="switch" id="active-<?php echo e($section->id); ?>" name="is_active" value="1" <?php echo e($section->is_active ? 'checked' : ''); ?>>
                                <label class="form-check-label" for="active-<?php echo e($section->id); ?>">Tampilkan bagian ini di beranda</label>
                            </div>
                            <button class="btn btn-success align-self-start">Simpan <?php echo e($section->label); ?></button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <div class="alert alert-info">Belum ada bagian beranda. Jalankan HomepageSectionSeeder terlebih dahulu.</div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\lahangan-sweet\resources\views\admin\homepage\index.blade.php ENDPATH**/ ?>