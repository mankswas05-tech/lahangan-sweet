<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reservasi Berhasil | Lahangan Sweet</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
    <style>body{font-family:'DM Sans',sans-serif}.serif{font-family:'Playfair Display',serif}</style>
</head>
<body class="min-h-screen bg-[#f7f5ef] text-gray-800">
    <?php echo $__env->make('partials.public-header', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <main class="mx-auto max-w-5xl px-5 py-10 md:px-8 md:py-14">
        <div class="mb-8 text-center">
            <span class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-emerald-100 text-emerald-800 ring-8 ring-white">
                <svg class="h-8 w-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m5 12 4 4L19 6" />
                </svg>
            </span>
            <p class="mt-6 text-xs font-bold uppercase tracking-[.3em] text-[#a7864c]">Reservasi berhasil</p>
            <h1 class="serif mt-2 text-4xl text-[#183c32] md:text-5xl">Sampai jumpa di Lahangan Sweet.</h1>
            <p class="mt-3 text-stone-600">Simpan kode booking ini untuk mengecek status pesanan dan pembayaran.</p>
        </div>

        <section class="overflow-hidden rounded-3xl bg-[#183c32] text-white shadow-xl">
            <div class="flex flex-col gap-5 border-b border-white/10 p-6 md:flex-row md:items-center md:justify-between md:p-8">
                <div>
                    <p class="text-sm font-medium text-white/65">Kode booking</p>
                    <p class="mt-1 text-2xl font-bold tracking-[.12em] text-[#e1c68b]"><?php echo e($reservation->kode_booking); ?></p>
                </div>
                <span class="inline-flex w-fit items-center gap-2 rounded-full bg-white/10 px-4 py-2 text-sm font-semibold text-white">
                    <span class="h-2 w-2 rounded-full bg-[#d9bd82]"></span><?php echo e($reservation->status_reservasi); ?>

                </span>
            </div>
            <div class="grid gap-8 p-6 md:grid-cols-[1fr_auto] md:p-8">
                <div>
                    <h2 class="serif text-2xl">Ringkasan reservasi</h2>
                    <dl class="mt-5 grid gap-x-8 gap-y-5 sm:grid-cols-2">
                        <div><dt class="text-sm text-white/60">Nama</dt><dd class="mt-1 font-semibold"><?php echo e($reservation->pengunjung->nama); ?></dd></div>
                        <div><dt class="text-sm text-white/60">Paket</dt><dd class="mt-1 font-semibold"><?php echo e($reservation->camping->nama_paket); ?></dd></div>
                        <div><dt class="text-sm text-white/60">Tanggal</dt><dd class="mt-1 font-semibold"><?php echo e($reservation->tanggal_checkin->format('d M Y')); ?> – <?php echo e($reservation->tanggal_checkout->format('d M Y')); ?></dd></div>
                        <div><dt class="text-sm text-white/60">Jenis tenda</dt><dd class="mt-1 font-semibold"><?php echo e($reservation->jenis_tenda === 'sewa' ? 'Sewa tenda' : 'Membawa tenda sendiri'); ?></dd></div>
                        <div><dt class="text-sm text-white/60">Jumlah orang / tenda</dt><dd class="mt-1 font-semibold"><?php echo e($reservation->jumlah_pengunjung); ?> orang / <?php echo e($reservation->jumlah_tenda_sewa); ?> tenda</dd></div>
                    </dl>
                </div>
                <div class="rounded-2xl border border-white/10 bg-white/5 p-5 md:min-w-64">
                    <p class="text-sm text-white/65">Total reservasi</p>
                    <p class="mt-1 text-xl font-bold">Rp<?php echo e(number_format((float) $reservation->total_biaya, 0, ',', '.')); ?></p>
                    <div class="my-4 border-t border-white/10"></div>
                    <p class="text-sm text-white/65">DP 50% yang perlu dibayar</p>
                    <p class="mt-1 text-2xl font-bold text-[#e1c68b]">Rp<?php echo e(number_format((float) $reservation->jumlah_dp, 0, ',', '.')); ?></p>
                </div>
            </div>
        </section>

        <section class="mt-6 rounded-2xl border border-[#e6d5ad] bg-[#fbf6e9] p-6 text-[#44351f] md:p-7">
            <div class="flex gap-4">
                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-[#ead9b4] text-[#725625]">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l2.5 2.5M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>
                </span>
                <div class="min-w-0">
                    <h2 class="font-bold">Langkah berikutnya: pembayaran DP</h2>
                    <?php if(config('payment.bank_name') && config('payment.account_number') && config('payment.account_holder')): ?>
                        <p class="mt-2 text-sm leading-6">Transfer ke <?php echo e(config('payment.bank_name')); ?> · <?php echo e(config('payment.account_number')); ?> · a.n. <?php echo e(config('payment.account_holder')); ?>.</p>
                    <?php else: ?>
                        <p class="mt-2 text-sm leading-6">Informasi rekening belum diatur oleh pengelola. Silakan hubungi admin untuk mendapatkan rekening tujuan sebelum transfer.</p>
                    <?php endif; ?>
                    <?php if($payment): ?>
                        <p class="mt-3 inline-flex rounded-full bg-white px-3 py-1.5 text-sm font-semibold">Status pembayaran: <?php echo e($payment->status_verifikasi); ?></p>
                    <?php else: ?>
                        <p class="mt-3 inline-flex rounded-full bg-white px-3 py-1.5 text-sm font-semibold">Status pembayaran: Belum ada bukti transfer.</p>
                    <?php endif; ?>
                </div>
            </div>
        </section>

        <div class="mt-7 flex flex-col gap-3 sm:flex-row sm:justify-center">
            <?php if(! $payment || $payment->status_verifikasi === 'Bukti Ditolak'): ?>
                <a href="<?php echo e(route('reservasi.payment.create', $reservation)); ?>" class="inline-flex items-center justify-center rounded-full bg-[#c9a96e] px-6 py-3.5 text-center font-bold text-[#183c32] shadow-sm transition hover:bg-[#dfc58e]">Unggah Bukti Transfer</a>
            <?php endif; ?>
            <a href="<?php echo e(route('orders.check')); ?>" class="inline-flex items-center justify-center rounded-full border border-[#183c32] px-6 py-3.5 text-center font-semibold text-[#183c32] transition hover:bg-[#183c32] hover:text-white">Cek Status Pesanan</a>
            <a href="<?php echo e(route('home')); ?>" class="inline-flex items-center justify-center rounded-full border border-stone-300 bg-white px-6 py-3.5 text-center font-semibold text-stone-700 transition hover:border-stone-400 hover:bg-stone-50">Kembali ke Beranda</a>
        </div>
    </main>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\lahangan-sweet\resources\views\reservasi\success.blade.php ENDPATH**/ ?>