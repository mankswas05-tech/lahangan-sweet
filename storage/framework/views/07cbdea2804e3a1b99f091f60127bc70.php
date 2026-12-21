<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Unggah Bukti Transfer | Lahangan Sweet</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
    <style>body{font-family:'DM Sans',sans-serif}.serif{font-family:'Playfair Display',serif}</style>
</head>
<body class="min-h-screen bg-[#f7f5ef] text-gray-800">
    <?php echo $__env->make('partials.public-header', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <main class="mx-auto max-w-7xl px-5 py-10 md:px-8 md:py-14">
        <div class="mb-8 max-w-3xl">
            <p class="mb-3 text-xs font-bold uppercase tracking-[.3em] text-[#a7864c]">Pembayaran Reservasi</p>
            <h1 class="serif text-4xl text-[#183c32] md:text-5xl">Unggah bukti transfer</h1>
            <p class="mt-3 text-stone-600">Kode booking <strong class="text-[#183c32]"><?php echo e($reservasi->kode_booking); ?></strong></p>
        </div>

            <?php if(session('success')): ?>
                <div class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-emerald-900 shadow-sm" role="status"><?php echo e(session('success')); ?></div>
            <?php endif; ?>
            <?php if($errors->any()): ?>
                <div class="mb-5 rounded-xl border border-red-200 bg-red-50 p-5 text-red-900 shadow-sm" role="alert">
                    <p class="font-bold">Bukti transfer belum dapat dikirim.</p>
                    <div class="mt-2 space-y-1 text-sm"><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><p><?php echo e($error); ?></p><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></div>
                </div>
            <?php endif; ?>

        <div class="grid items-start gap-6 lg:grid-cols-[minmax(0,1.1fr)_minmax(320px,.9fr)]">
            <div class="space-y-6">
                <section class="overflow-hidden rounded-3xl bg-[#183c32] text-white shadow-xl">
                    <div class="border-b border-white/10 p-6 md:p-7">
                        <p class="text-xs font-bold uppercase tracking-[.22em] text-[#d9bd82]">Ringkasan reservasi</p>
                        <dl class="mt-5 grid gap-5 sm:grid-cols-2">
                            <div><dt class="text-sm text-white/60">Nama</dt><dd class="mt-1 font-semibold"><?php echo e($reservasi->pengunjung->nama); ?></dd></div>
                            <div><dt class="text-sm text-white/60">No. HP</dt><dd class="mt-1 font-semibold"><?php echo e($reservasi->pengunjung->no_telepon); ?></dd></div>
                            <div><dt class="text-sm text-white/60">Jenis tenda</dt><dd class="mt-1 font-semibold"><?php echo e($reservasi->jenis_tenda === 'sewa' ? 'Sewa tenda' : 'Membawa tenda sendiri'); ?></dd></div>
                            <div><dt class="text-sm text-white/60">Jumlah DP</dt><dd class="mt-1 text-lg font-bold text-[#e1c68b]">Rp<?php echo e(number_format((float) $reservasi->jumlah_dp, 0, ',', '.')); ?></dd></div>
                        </dl>
                    </div>

                    <?php if($payment && in_array($payment->status_verifikasi, ['Menunggu Verifikasi', 'Terverifikasi'], true)): ?>
                        <div class="flex gap-4 bg-sky-100 p-5 text-sky-950" role="status">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-sky-200 font-bold">2</span>
                            <div>
                                <p class="font-bold">Menunggu Verifikasi</p>
                                <p class="mt-1 text-sm leading-6">Bukti transfer sebelumnya berstatus <strong><?php echo e($payment->status_verifikasi); ?></strong>.</p>
                            </div>
                        </div>
                    <?php elseif(in_array($reservasi->status_reservasi, ['Menunggu DP', 'Bukti Ditolak'], true)): ?>
                        <?php if($payment?->status_verifikasi === 'Bukti Ditolak'): ?>
                            <div class="flex gap-4 border-t border-red-200 bg-red-50 p-5 text-red-900" role="alert">
                                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-red-100 font-bold">3</span>
                                <div>
                                    <p class="font-bold">Bukti Ditolak</p>
                                    <p class="mt-1 text-sm leading-6">Bukti sebelumnya ditolak. Silakan periksa kembali pembayaran dan unggah bukti yang benar.</p>
                                </div>
                            </div>
                        <?php else: ?>
                            <div class="flex gap-4 border-t border-white/10 bg-white/5 p-5">
                                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-[#f3e8cb] font-bold text-[#6c5224]">1</span>
                                <div>
                                    <p class="font-bold">Menunggu DP</p>
                                    <p class="mt-1 text-sm leading-6 text-white/70">Silakan transfer sesuai nominal DP, lalu unggah bukti pembayaran.</p>
                                </div>
                            </div>
                        <?php endif; ?>
                        <form method="POST" action="<?php echo e(route('reservasi.payment.store', $reservasi)); ?>" enctype="multipart/form-data" class="p-6 md:p-7">
                            <?php echo csrf_field(); ?>
                            <label for="bukti-transfer" class="mb-3 block text-sm font-bold text-white">Bukti transfer (JPG, PNG, atau PDF; maks. 5 MB)</label>
                            <div class="rounded-2xl border-2 border-dashed <?php echo e($errors->has('bukti_transfer') ? 'border-red-300 bg-red-950/20' : 'border-white/30 bg-white/5'); ?> p-5 transition hover:border-[#d9bd82]">
                                <div class="mb-4 flex items-center gap-3">
                                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-white/10 text-[#e1c68b]">
                                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 16V4m0 0L7 9m5-5 5 5M5 15v4a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1v-4" />
                                        </svg>
                                    </span>
                                    <div>
                                        <p class="font-semibold">Pilih file bukti pembayaran</p>
                                        <p class="mt-1 text-xs text-white/60">Format JPG, PNG, atau PDF · ukuran maksimal 5 MB</p>
                                    </div>
                                </div>
                                <input id="bukti-transfer" type="file" name="bukti_transfer" accept=".jpg,.jpeg,.png,.pdf" required aria-invalid="<?php echo e($errors->has('bukti_transfer') ? 'true' : 'false'); ?>" class="block w-full cursor-pointer rounded-lg border border-white/15 bg-white/10 text-sm text-white file:mr-4 file:cursor-pointer file:border-0 file:bg-[#c9a96e] file:px-4 file:py-3 file:font-bold file:text-[#183c32] hover:file:bg-[#dfc58e]">
                                <?php $__errorArgs = ['bukti_transfer'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="mt-2 block text-sm font-semibold text-red-200"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                <div id="selected-file" class="mt-4 hidden items-center justify-between gap-3 rounded-xl bg-white/10 p-3" aria-live="polite">
                                    <div class="min-w-0">
                                        <p id="selected-file-name" class="truncate text-sm font-semibold"></p>
                                        <p id="selected-file-size" class="mt-1 text-xs text-white/60"></p>
                                    </div>
                                    <button id="remove-file" type="button" class="shrink-0 rounded-full border border-white/25 px-3 py-1.5 text-xs font-semibold text-white transition hover:bg-white/10">Hapus file</button>
                                </div>
                                <p id="no-file-selected" class="mt-3 text-xs text-white/60">Belum ada file dipilih.</p>
                            </div>
                            <button class="mt-5 w-full rounded-full bg-[#c9a96e] px-7 py-3.5 font-bold text-[#183c32] transition hover:bg-[#dfc58e]">Kirim Bukti Transfer</button>
                        </form>
                    <?php else: ?>
                        <div class="flex gap-4 bg-stone-100 p-5 text-stone-800" role="status">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-stone-200 font-bold">i</span>
                            <p class="self-center text-sm leading-6">Reservasi ini tidak sedang menunggu pembayaran DP.</p>
                        </div>
                    <?php endif; ?>
                </section>
            </div>

            <aside class="space-y-6">
                <section class="rounded-2xl border border-[#e6d5ad] bg-[#fbf6e9] p-6 text-[#44351f] shadow-sm md:p-7">
                    <p class="text-xs font-bold uppercase tracking-[.22em] text-[#8b6a30]">Transfer pembayaran</p>
                    <h2 class="serif mt-2 text-2xl">Rekening tujuan</h2>
                    <?php if(config('payment.bank_name') && config('payment.account_number') && config('payment.account_holder')): ?>
                        <div class="mt-5 rounded-xl border border-[#e6d5ad] bg-white p-4">
                            <p class="text-xs font-bold uppercase tracking-wider text-stone-500"><?php echo e(config('payment.bank_name')); ?></p>
                            <p class="mt-1 break-all text-xl font-bold tracking-wide text-[#183c32]"><?php echo e(config('payment.account_number')); ?></p>
                            <p class="mt-2 text-sm text-stone-600">Atas nama <strong class="text-stone-800"><?php echo e(config('payment.account_holder')); ?></strong></p>
                        </div>
                    <?php else: ?>
                        <p class="mt-4 rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm leading-6">Informasi rekening belum diatur. Hubungi admin untuk mendapatkan rekening tujuan sebelum melakukan transfer.</p>
                    <?php endif; ?>
                    <ol class="mt-6 space-y-4">
                        <li class="flex gap-3 text-sm leading-6"><span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-[#ead9b4] font-bold text-[#725625]">1</span><span>Pastikan jumlah transfer sesuai nominal DP pada ringkasan reservasi.</span></li>
                        <li class="flex gap-3 text-sm leading-6"><span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-[#ead9b4] font-bold text-[#725625]">2</span><span>Lakukan transfer ke rekening tujuan yang tertera di atas.</span></li>
                        <li class="flex gap-3 text-sm leading-6"><span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-[#ead9b4] font-bold text-[#725625]">3</span><span>Pilih bukti transfer yang jelas, lalu kirim untuk diverifikasi.</span></li>
                    </ol>
                </section>

                <section class="rounded-2xl border border-stone-200 bg-white p-6 shadow-sm md:p-7">
                    <h2 class="serif text-xl text-[#183c32]">Tahap status pembayaran</h2>
                    <div class="mt-4 space-y-3">
                        <div class="flex items-center gap-3 rounded-xl bg-[#fbf6e9] p-3">
                            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-[#ead9b4] text-sm font-bold text-[#725625]">1</span>
                            <span class="text-sm font-semibold text-stone-800">Menunggu DP</span>
                        </div>
                        <div class="flex items-center gap-3 rounded-xl bg-sky-50 p-3">
                            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-sky-100 text-sm font-bold text-sky-800">2</span>
                            <span class="text-sm font-semibold text-stone-800">Menunggu Verifikasi</span>
                        </div>
                        <div class="flex items-center gap-3 rounded-xl bg-red-50 p-3">
                            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-red-100 text-sm font-bold text-red-800">3</span>
                            <span class="text-sm font-semibold text-stone-800">Bukti Ditolak</span>
                        </div>
                    </div>
                </section>
            </aside>
        </div>
    </main>
    <script>
        const proofInput = document.getElementById('bukti-transfer');
        if (proofInput) {
            const selectedFile = document.getElementById('selected-file');
            const selectedFileName = document.getElementById('selected-file-name');
            const selectedFileSize = document.getElementById('selected-file-size');
            const noFileSelected = document.getElementById('no-file-selected');
            const removeFileButton = document.getElementById('remove-file');

            function updateSelectedFile() {
                const file = proofInput.files[0];
                if (!file) {
                    selectedFile.classList.add('hidden');
                    selectedFile.classList.remove('flex');
                    noFileSelected.classList.remove('hidden');
                    return;
                }

                selectedFileName.textContent = file.name;
                selectedFileSize.textContent = `${(file.size / 1024 / 1024).toFixed(2)} MB`;
                selectedFile.classList.remove('hidden');
                selectedFile.classList.add('flex');
                noFileSelected.classList.add('hidden');
            }

            proofInput.addEventListener('change', updateSelectedFile);
            removeFileButton.addEventListener('click', function () {
                proofInput.value = '';
                updateSelectedFile();
                proofInput.focus();
            });
        }
    </script>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\lahangan-sweet\resources\views\reservasi\payment.blade.php ENDPATH**/ ?>