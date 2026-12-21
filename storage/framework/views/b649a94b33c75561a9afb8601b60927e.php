<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Unggah Bukti Transfer | Lahangan Sweet</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>body{font-family:'DM Sans',sans-serif}</style>
</head>
<body class="min-h-screen bg-[#f5f4ee] text-gray-800">
    <?php echo $__env->make('partials.public-header', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <main class="mx-auto max-w-5xl px-4 py-4 md:px-6 md:py-5">
        <div class="mb-3">
            <p class="text-[10px] font-medium uppercase tracking-[.25em] text-[#b8924f]"><?php echo e($reservasi->label_pembayaran_awal); ?></p>
            <h1 class="mt-1 text-xl font-bold leading-tight text-[#183c32]">Unggah Bukti Transfer</h1>
        </div>

        <?php if(session('success')): ?>
            <div class="mb-3 rounded-xl border border-emerald-200 bg-emerald-50 p-3 text-xs text-emerald-900 shadow-sm" role="status"><?php echo e(session('success')); ?></div>
        <?php endif; ?>
        <?php if($errors->any()): ?>
            <div class="mb-3 rounded-xl border border-red-200 bg-red-50 p-3 text-red-900 shadow-sm" role="alert">
                <p class="text-xs font-bold">Bukti transfer belum dapat dikirim.</p>
                <div class="mt-1 space-y-0.5 text-[11px]"><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><p><?php echo e($error); ?></p><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></div>
            </div>
        <?php endif; ?>

        <div class="grid items-start gap-4 lg:grid-cols-[minmax(0,1fr)_330px] lg:gap-6">
            
            <section class="rounded-2xl bg-white p-4 shadow-sm">
                <div class="grid gap-x-3 gap-y-2.5 sm:grid-cols-2">
                    <div>
                        <p class="text-[10px] font-bold leading-3 text-[#183c32]">Kode booking</p>
                        <p class="mt-0.5 rounded-xl border border-stone-200 bg-stone-100 px-3 py-1.5 text-[11px] text-stone-700"><?php echo e($reservasi->kode_booking); ?></p>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold leading-3 text-[#183c32]">Tagihan yang harus dibayar</p>
                        <p class="mt-0.5 rounded-xl border border-stone-200 bg-stone-100 px-3 py-1.5 text-[11px] text-stone-700">Rp<?php echo e(number_format($reservasi->jumlah_tagihan_awal, 0, ',', '.')); ?></p>
                    </div>
                    <div class="sm:col-span-2">
                        <p class="text-[10px] font-bold leading-3 text-[#183c32]">No. HP saat memesan</p>
                        <p class="mt-0.5 rounded-xl border border-stone-200 bg-white px-3 py-1.5 text-[11px] text-stone-700"><?php echo e($reservasi->pengunjung->no_telepon); ?></p>
                    </div>
                </div>

                <?php if($payment && in_array($payment->status_verifikasi, ['Menunggu Verifikasi', 'Terverifikasi'], true)): ?>
                    <div class="mt-3 flex items-center gap-3 rounded-xl bg-sky-100 p-3 text-sky-950" role="status">
                        <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-sky-200 text-xs font-bold">2</span>
                        <div>
                            <p class="text-xs font-bold">Menunggu Verifikasi</p>
                            <p class="text-[11px] leading-4">Bukti transfer sebelumnya berstatus <strong><?php echo e($payment->status_verifikasi); ?></strong>.</p>
                        </div>
                    </div>
                <?php elseif(in_array($reservasi->status_reservasi, ['Menunggu DP', 'Bukti Ditolak'], true)): ?>
                    <?php if($payment?->status_verifikasi === 'Bukti Ditolak'): ?>
                        <div class="mt-3 flex items-center gap-3 rounded-xl border border-red-200 bg-red-50 p-3 text-red-900" role="alert">
                            <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-red-100 text-xs font-bold">3</span>
                            <div>
                                <p class="text-xs font-bold">Bukti Ditolak</p>
                                <p class="text-[11px] leading-4">Bukti sebelumnya ditolak. Silakan periksa kembali pembayaran dan unggah bukti yang benar.</p>
                                <?php if($payment->alasan_penolakan): ?>
                                    <p class="mt-1 text-[11px] leading-4"><strong>Alasan:</strong> <?php echo e($payment->alasan_penolakan); ?></p>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="mt-3 flex items-center gap-3 rounded-xl bg-[#fbf6e9] p-3 text-[#44351f]">
                            <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-[#ead9b4] text-xs font-bold text-[#725625]">1</span>
                            <div>
                                <p class="text-xs font-bold"><?php echo e($reservasi->opsi_pembayaran === 'full' ? 'Menunggu Pembayaran' : 'Menunggu DP'); ?></p>
                                <p class="text-[11px] leading-4">Silakan transfer sesuai nominal <?php echo e($reservasi->label_pembayaran_awal); ?>, lalu unggah bukti pembayaran.</p>
                            </div>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="<?php echo e(route('reservasi.payment.store', $reservasi)); ?>" enctype="multipart/form-data" class="mt-3">
                        <?php echo csrf_field(); ?>
                        <label for="bukti-transfer" class="block text-[10px] font-bold leading-3 text-[#183c32]">Foto bukti transfer</label>
                        <div class="relative mt-0.5 rounded-xl border border-dashed <?php echo e($errors->has('bukti_transfer') ? 'border-red-400 bg-red-50' : 'border-[#c9a96e] bg-[#fbf6e9]'); ?> px-3 py-3 text-center transition hover:border-[#183c32]">
                            <p class="text-[10px] text-stone-700">Seret file ke sini atau pilih dari perangkat.</p>
                            <p class="text-[9px] text-stone-500">Format JPG, PNG, atau PDF, maksimal 5 MB.</p>
                            <span class="mt-1.5 inline-block rounded-full border border-[#183c32] bg-white px-4 py-1 text-[10px] font-bold text-[#183c32]">Pilih File</span>
                            <input id="bukti-transfer" type="file" name="bukti_transfer" accept=".jpg,.jpeg,.png,.pdf" required aria-invalid="<?php echo e($errors->has('bukti_transfer') ? 'true' : 'false'); ?>" class="absolute inset-0 h-full w-full cursor-pointer opacity-0">
                        </div>
                        <?php $__errorArgs = ['bukti_transfer'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="mt-1 block text-[10px] font-semibold text-red-700"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

                        <div id="selected-file" class="mt-2 hidden items-center justify-between gap-3 rounded-lg border border-stone-200 bg-white px-3 py-1.5" aria-live="polite">
                            <p class="min-w-0 truncate text-[10px] text-stone-700"><span id="selected-file-name"></span> · <span id="selected-file-size"></span></p>
                            <button id="remove-file" type="button" class="shrink-0 text-[10px] font-bold text-red-600 transition hover:text-red-800">Hapus</button>
                        </div>
                        <p id="no-file-selected" class="mt-2 text-[10px] text-stone-500">Belum ada file dipilih.</p>

                        <button class="mt-2.5 w-full rounded-full bg-[#183c32] px-6 py-2.5 text-[11px] font-bold text-white transition hover:bg-[#10291f]">Kirim Bukti Transfer</button>
                    </form>
                <?php else: ?>
                    <div class="mt-3 flex items-center gap-3 rounded-xl bg-stone-100 p-3 text-stone-800" role="status">
                        <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-stone-200 text-xs font-bold">i</span>
                        <p class="text-[11px] leading-4">Reservasi ini tidak sedang menunggu pembayaran DP.</p>
                    </div>
                <?php endif; ?>
            </section>

            
            <aside class="rounded-2xl bg-[#183c32] px-6 py-6 text-white shadow-xl lg:sticky lg:top-4">
                <p class="text-[10px] font-normal uppercase tracking-[.32em] text-[#c9a96e]">Rekening tujuan</p>
                <?php
                    $bankReady = config('payment.bank_name') && config('payment.account_number') && config('payment.account_holder');
                ?>
                <div class="mt-4">
                    <p class="text-[15px] font-normal leading-6 text-white"><?php echo e(config('payment.bank_name') ?: '[NAMA BANK]'); ?></p>
                    <p id="account-number" data-ready="<?php echo e($bankReady ? '1' : '0'); ?>" class="break-all text-xl font-bold leading-7 text-white"><?php echo e(config('payment.account_number') ?: '[NO. REKENING]'); ?></p>
                    <p class="text-[15px] font-normal leading-6 text-white">a.n. <?php echo e(config('payment.account_holder') ?: '[NAMA PENERIMA]'); ?></p>
                    <button id="copy-account" type="button" class="mt-4 rounded-full border border-[#c9a96e] px-6 py-2 text-xs font-semibold text-[#c9a96e] transition hover:bg-[#c9a96e] hover:text-[#183c32]">Salin nomor</button>
                    <?php if (! ($bankReady)): ?>
                        <p class="mt-2 text-[10px] leading-4 text-white/60">Informasi rekening belum diatur. Hubungi admin sebelum melakukan transfer.</p>
                    <?php endif; ?>
                </div>

                <div class="mt-5 border-t border-white/15 pt-4">
                    <p class="text-[10px] font-bold text-white">Langkah:</p>
                    <ol class="mt-2 space-y-1 text-[9px] leading-4 text-white/80">
                        <li>1. Transfer sesuai nominal tagihan</li>
                        <li>2. Isi data dan unggah bukti</li>
                        <li>3. Tunggu verifikasi admin</li>
                        <li>4. Cek status di halaman Cek Status</li>
                    </ol>
                </div>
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

        // Tombol "Salin nomor" (tambahan tampilan, tidak memengaruhi form)
        const copyButton = document.getElementById('copy-account');
        if (copyButton) {
            copyButton.addEventListener('click', async function () {
                const accountEl = document.getElementById('account-number');
                if (accountEl.dataset.ready !== '1') { return; }
                const number = accountEl.textContent.trim();
                try {
                    await navigator.clipboard.writeText(number);
                    copyButton.textContent = 'Tersalin';
                } catch (e) {
                    copyButton.textContent = 'Gagal menyalin';
                }
                setTimeout(() => { copyButton.textContent = 'Salin nomor'; }, 1500);
            });
        }
    </script>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\lahangan-sweet\resources\views/reservasi/payment.blade.php ENDPATH**/ ?>