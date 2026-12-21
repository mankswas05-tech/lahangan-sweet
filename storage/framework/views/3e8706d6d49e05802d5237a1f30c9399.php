<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cek Pesanan | Lahangan Sweet</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>body{font-family:'DM Sans',sans-serif}</style>
</head>
<body class="min-h-screen bg-[#f5f4ee] text-gray-800">
    <?php echo $__env->make('partials.public-header', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <main class="mx-auto max-w-5xl px-4 py-4 md:px-6 md:py-5">
        <div class="mx-auto w-full max-w-sm">
            <?php if(session('notice')): ?>
                <div class="mb-3 rounded-xl border border-amber-200 bg-amber-50 p-3 text-xs text-amber-950 shadow-sm" role="status"><?php echo e(session('notice')); ?></div>
            <?php endif; ?>
            <?php if($errors->any()): ?>
                <div class="mb-3 rounded-xl border border-red-200 bg-red-50 p-3 text-red-900 shadow-sm" role="alert">
                    <p class="text-xs font-bold">Data belum dapat diperiksa.</p>
                    <div class="mt-1 space-y-0.5 text-[11px]"><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><p><?php echo e($error); ?></p><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></div>
                </div>
            <?php endif; ?>

            <div class="text-center">
                <p class="text-[9px] font-medium uppercase tracking-[.3em] text-[#b8924f]">Status Pesanan</p>
                <h1 class="mt-1.5 text-xl font-bold leading-tight text-[#183c32]">Cek Status</h1>
            </div>

            <section class="mt-3 rounded-2xl bg-white p-4 shadow-sm">
                <form method="POST" action="<?php echo e(route('orders.search')); ?>" class="grid gap-3">
                    <?php echo csrf_field(); ?>
                    <label class="text-[10px] font-bold leading-3 text-[#183c32]">Kode booking
                        <input name="kode_booking" value="<?php echo e(old('kode_booking')); ?>" placeholder="LS-1A2B3C" required aria-invalid="<?php echo e($errors->has('kode_booking') ? 'true' : 'false'); ?>" class="mt-1 w-full rounded-xl border <?php echo e($errors->has('kode_booking') ? 'border-red-500 ring-2 ring-red-100' : 'border-stone-200'); ?> px-3 py-2 text-[11px] font-normal text-stone-700 outline-none transition placeholder:text-stone-400 focus:border-[#183c32] focus:ring-2 focus:ring-[#183c32]/10">
                        <?php $__errorArgs = ['kode_booking'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="mt-0.5 block text-[10px] font-normal text-red-700"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </label>
                    <label class="text-[10px] font-bold leading-3 text-[#183c32]">No. HP saat memesan
                        <input name="no_telepon" value="<?php echo e(old('no_telepon')); ?>" placeholder="08xxxxxxxxxx" inputmode="tel" required aria-invalid="<?php echo e($errors->has('no_telepon') ? 'true' : 'false'); ?>" class="mt-1 w-full rounded-xl border <?php echo e($errors->has('no_telepon') ? 'border-red-500 ring-2 ring-red-100' : 'border-stone-200'); ?> px-3 py-2 text-[11px] font-normal text-stone-700 outline-none transition placeholder:text-stone-400 focus:border-[#183c32] focus:ring-2 focus:ring-[#183c32]/10">
                        <?php $__errorArgs = ['no_telepon'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="mt-0.5 block text-[10px] font-normal text-red-700"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </label>
                    <button class="mt-0.5 w-full rounded-full bg-[#183c32] px-6 py-2.5 text-[11px] font-bold text-white transition hover:bg-[#10291f]">Cek Status</button>
                </form>
            </section>

            <?php if($searched && ! $reservation): ?>
                <div class="mt-3 flex items-center gap-3 rounded-2xl border border-red-200 bg-red-50 p-3 text-left text-red-900 shadow-sm" role="alert">
                    <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-red-100 text-xs font-bold text-red-800">!</span>
                    <div>
                        <p class="text-xs font-bold">Pesanan tidak ditemukan</p>
                        <p class="text-[11px] leading-4">Pastikan kode booking dan nomor WhatsApp sesuai dengan data reservasi.</p>
                    </div>
                </div>
            <?php endif; ?>

            <?php if($reservation): ?>
                <?php
                    $latestPayment = $reservation->pembayarans->sortByDesc('id_pembayaran')->first();
                    $canUpload = in_array($reservation->status_reservasi, ['Menunggu DP', 'Bukti Ditolak'], true)
                        && (! $latestPayment || $latestPayment->status_verifikasi === 'Bukti Ditolak');
                    $reservationStatusLabel = $reservation->status_reservasi === 'Menunggu DP' && $reservation->opsi_pembayaran === 'full'
                        ? 'Menunggu Pembayaran'
                        : $reservation->status_reservasi;
                ?>
                <section class="mt-3 rounded-2xl bg-[#183c32] p-4 text-white shadow-xl">
                    <div class="flex items-center justify-between gap-3">
                        <p class="text-sm font-bold tracking-wide text-white"><?php echo e($reservation->kode_booking); ?></p>
                        <span class="rounded-full border px-2.5 py-0.5 text-[8px] font-semibold uppercase tracking-wide <?php echo e($reservation->status_reservasi === 'Dibatalkan' || $reservation->status_reservasi === 'Bukti Ditolak' ? 'border-red-300 text-red-200' : ($reservation->status_reservasi === 'Selesai' || $reservation->status_reservasi === 'Terverifikasi' ? 'border-emerald-300 text-emerald-200' : ($reservation->status_reservasi === 'Menunggu Verifikasi' ? 'border-sky-300 text-sky-200' : 'border-[#c9a96e] text-[#d9bd82]'))); ?>"><?php echo e($reservationStatusLabel); ?></span>
                    </div>
                    <div class="mt-3 space-y-1.5 text-[10px] leading-4 text-white/80">
                        <p>Check-in <?php echo e($reservation->tanggal_checkin->format('d M Y')); ?> · Check-out <?php echo e($reservation->tanggal_checkout->format('d M Y')); ?></p>
                        <p><?php echo e($reservation->jumlah_tenda_sewa); ?> tenda · <?php echo e($reservation->jumlah_pengunjung); ?> orang</p>
                        <p>Total Rp<?php echo e(number_format((float) $reservation->total_biaya, 0, ',', '.')); ?> · <?php echo e($reservation->label_pembayaran_awal); ?> Rp<?php echo e(number_format($reservation->jumlah_tagihan_awal, 0, ',', '.')); ?></p>
                        <p>Pembayaran: <?php echo e($latestPayment?->status_verifikasi ?? 'Belum ada bukti transfer'); ?></p>
                        <?php if($latestPayment?->status_verifikasi === 'Bukti Ditolak' && $latestPayment->alasan_penolakan): ?>
                            <p><strong>Alasan penolakan bukti:</strong> <?php echo e($latestPayment->alasan_penolakan); ?></p>
                        <?php endif; ?>
                        <?php if($reservation->status_reservasi === 'Dibatalkan' && $reservation->alasan_pembatalan): ?>
                            <p class="rounded-lg bg-white/10 p-2 text-white"><strong>Alasan pembatalan:</strong> <?php echo e($reservation->alasan_pembatalan); ?></p>
                        <?php endif; ?>
                    </div>
                    <?php if($canUpload): ?>
                        <a href="<?php echo e(route('reservasi.payment.create', $reservation)); ?>" class="mt-3 inline-flex items-center justify-center rounded-full bg-[#c9a96e] px-4 py-1.5 text-center text-[10px] font-bold text-[#183c32] transition hover:bg-[#dfc58e]">Unggah Bukti Transfer</a>
                    <?php endif; ?>
                    <button type="button" data-open-ticket data-ticket-url="<?php echo e(route('camping.ticket', $reservation)); ?>" data-booking-code="<?php echo e($reservation->kode_booking); ?>" class="mt-3 inline-flex items-center justify-center rounded-full border border-white/30 px-4 py-1.5 text-center text-[10px] font-bold text-white transition hover:bg-white/10">Cetak Tiket</button>
                </section>
            <?php endif; ?>
        </div>
    </main>
    <?php if($reservation): ?>
        <?php echo $__env->make('reservasi.partials.ticket-modal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php endif; ?>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\lahangan-sweet\resources\views/orders/check.blade.php ENDPATH**/ ?>