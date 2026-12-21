<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cek Pesanan | Lahangan Sweet</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
    <style>body{font-family:'DM Sans',sans-serif}.serif{font-family:'Playfair Display',serif}</style>
</head>
<body class="min-h-screen bg-[#f7f5ef] text-gray-800">
    <?php echo $__env->make('partials.public-header', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <main class="mx-auto max-w-7xl px-5 py-10 md:px-8 md:py-14">
        <div class="mb-8 max-w-3xl">
            <p class="mb-3 text-xs font-bold uppercase tracking-[.3em] text-[#a7864c]">Cek Pesanan</p>
            <h1 class="serif text-4xl text-[#183c32] md:text-5xl">Lihat status reservasi</h1>
            <p class="mt-3 leading-7 text-stone-600">Masukkan kode booking atau ID reservasi beserta nomor WhatsApp yang digunakan saat pemesanan.</p>
        </div>

            <?php if(session('notice')): ?>
                <div class="mb-5 rounded-xl border border-amber-200 bg-amber-50 p-4 text-amber-950 shadow-sm" role="status"><?php echo e(session('notice')); ?></div>
            <?php endif; ?>
            <?php if($errors->any()): ?>
                <div class="mb-5 rounded-xl border border-red-200 bg-red-50 p-5 text-red-900 shadow-sm" role="alert">
                    <p class="font-bold">Data belum dapat diperiksa.</p>
                    <div class="mt-2 space-y-1 text-sm"><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><p><?php echo e($error); ?></p><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></div>
                </div>
            <?php endif; ?>

        <div class="grid items-start gap-6 lg:grid-cols-[minmax(0,1fr)_minmax(320px,.8fr)]">
            <section class="rounded-2xl border border-stone-200 bg-white p-6 shadow-sm md:p-8">
                <div class="mb-6 flex items-center gap-4">
                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-[#183c32] text-white">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <circle cx="10.8" cy="10.8" r="6.8" /><path stroke-linecap="round" d="m16 16 4 4" />
                        </svg>
                    </span>
                    <div>
                        <h2 class="serif text-2xl text-[#183c32]">Temukan reservasi</h2>
                        <p class="mt-1 text-sm text-stone-500">Gunakan detail yang sama saat pemesanan.</p>
                    </div>
                </div>
                <form method="POST" action="<?php echo e(route('orders.search')); ?>" class="grid gap-5">
                    <?php echo csrf_field(); ?>
                    <label class="text-sm font-semibold text-stone-700">Kode booking / ID reservasi
                        <input name="kode_booking" value="<?php echo e(old('kode_booking')); ?>" placeholder="LS-000001 atau 1" required aria-invalid="<?php echo e($errors->has('kode_booking') ? 'true' : 'false'); ?>" class="mt-2 w-full rounded-xl border <?php echo e($errors->has('kode_booking') ? 'border-red-500 ring-2 ring-red-100' : 'border-stone-200'); ?> px-4 py-3 font-normal outline-none transition focus:border-[#183c32] focus:ring-2 focus:ring-[#183c32]/10">
                        <?php $__errorArgs = ['kode_booking'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="mt-1 block font-normal text-red-700"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </label>
                    <label class="text-sm font-semibold text-stone-700">No. HP / WhatsApp
                        <input name="no_telepon" value="<?php echo e(old('no_telepon')); ?>" inputmode="tel" required aria-invalid="<?php echo e($errors->has('no_telepon') ? 'true' : 'false'); ?>" class="mt-2 w-full rounded-xl border <?php echo e($errors->has('no_telepon') ? 'border-red-500 ring-2 ring-red-100' : 'border-stone-200'); ?> px-4 py-3 font-normal outline-none transition focus:border-[#183c32] focus:ring-2 focus:ring-[#183c32]/10">
                        <?php $__errorArgs = ['no_telepon'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="mt-1 block font-normal text-red-700"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </label>
                    <button class="mt-1 rounded-full bg-[#c9a96e] px-6 py-3.5 font-bold text-[#183c32] transition hover:bg-[#dfc58e]">Cari Pesanan</button>
                </form>
            </section>

            <aside class="rounded-2xl bg-[#183c32] p-6 text-white shadow-lg md:p-8">
                <p class="text-xs font-bold uppercase tracking-[.24em] text-[#d9bd82]">Informasi status</p>
                <h2 class="serif mt-2 text-2xl">Pantau perjalanan pesanan</h2>
                <p class="mt-3 text-sm leading-6 text-white/70">Siapkan kode booking dan nomor WhatsApp yang terdaftar agar reservasi dapat ditemukan dengan tepat.</p>
                <div class="mt-6 space-y-3 border-t border-white/10 pt-5 text-sm">
                    <p class="flex items-center gap-3"><span class="h-2 w-2 rounded-full bg-[#d9bd82]"></span>Menunggu DP</p>
                    <p class="flex items-center gap-3"><span class="h-2 w-2 rounded-full bg-sky-300"></span>Menunggu Verifikasi</p>
                    <p class="flex items-center gap-3"><span class="h-2 w-2 rounded-full bg-emerald-300"></span>Terverifikasi / Selesai</p>
                </div>
            </aside>
        </div>

            <?php if($searched && ! $reservation): ?>
                <div class="mt-6 flex gap-4 rounded-2xl border border-red-200 bg-red-50 p-5 text-red-900 shadow-sm" role="alert">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-red-100 font-bold text-red-800">!</span>
                    <div>
                        <p class="font-bold">Pesanan tidak ditemukan</p>
                        <p class="mt-1 text-sm leading-6">Pastikan kode booking dan nomor WhatsApp sesuai dengan data reservasi.</p>
                    </div>
                </div>
            <?php endif; ?>

            <?php if($reservation): ?>
                <?php
                    $latestPayment = $reservation->pembayarans->sortByDesc('id_pembayaran')->first();
                    $canUpload = in_array($reservation->status_reservasi, ['Menunggu DP', 'Bukti Ditolak'], true)
                        && (! $latestPayment || $latestPayment->status_verifikasi === 'Bukti Ditolak');
                ?>
                <section class="mt-6 overflow-hidden rounded-3xl bg-[#183c32] text-white shadow-xl">
                    <div class="flex flex-wrap items-start justify-between gap-4 border-b border-white/10 p-6 md:p-8">
                        <div>
                            <p class="text-sm text-white/60">Kode booking</p>
                            <p class="mt-1 text-xl font-bold tracking-wide text-[#e1c68b]"><?php echo e($reservation->kode_booking); ?></p>
                        </div>
                        <span class="rounded-full px-4 py-2 text-sm font-bold <?php echo e($reservation->status_reservasi === 'Dibatalkan' || $reservation->status_reservasi === 'Bukti Ditolak' ? 'bg-red-100 text-red-800' : ($reservation->status_reservasi === 'Selesai' || $reservation->status_reservasi === 'Terverifikasi' ? 'bg-emerald-100 text-emerald-800' : ($reservation->status_reservasi === 'Menunggu Verifikasi' ? 'bg-sky-100 text-sky-800' : 'bg-[#f3e8cb] text-[#6c5224]'))); ?>"><?php echo e($reservation->status_reservasi); ?></span>
                    </div>
                    <dl class="grid gap-5 p-6 sm:grid-cols-2 md:p-8">
                        <div><dt class="text-sm text-white/60">Nama</dt><dd class="mt-1 font-semibold"><?php echo e($reservation->pengunjung->nama); ?></dd></div>
                        <div><dt class="text-sm text-white/60">Paket camping</dt><dd class="mt-1 font-semibold"><?php echo e($reservation->camping->nama_paket); ?></dd></div>
                        <div><dt class="text-sm text-white/60">Tanggal</dt><dd class="mt-1 font-semibold"><?php echo e($reservation->tanggal_checkin->format('d M Y')); ?> – <?php echo e($reservation->tanggal_checkout->format('d M Y')); ?></dd></div>
                        <div><dt class="text-sm text-white/60">Tenda / orang</dt><dd class="mt-1 font-semibold"><?php echo e($reservation->jenis_tenda === 'sewa' ? 'Sewa tenda' : 'Tenda sendiri'); ?> · <?php echo e($reservation->jumlah_tenda_sewa); ?> tenda · <?php echo e($reservation->jumlah_pengunjung); ?> orang</dd></div>
                        <div><dt class="text-sm text-white/60">Total</dt><dd class="mt-1 text-lg font-bold">Rp<?php echo e(number_format((float) $reservation->total_biaya, 0, ',', '.')); ?></dd></div>
                        <div><dt class="text-sm text-white/60">DP</dt><dd class="mt-1 text-lg font-bold text-[#e1c68b]">Rp<?php echo e(number_format((float) $reservation->jumlah_dp, 0, ',', '.')); ?></dd></div>
                        <div class="sm:col-span-2"><dt class="text-sm text-white/60">Status pembayaran</dt><dd class="mt-1 font-semibold"><?php echo e($latestPayment?->status_verifikasi ?? 'Belum ada bukti transfer'); ?></dd></div>
                    </dl>
                    <?php if($canUpload): ?>
                        <div class="border-t border-white/10 px-6 py-5 md:px-8">
                            <a href="<?php echo e(route('reservasi.payment.create', $reservation)); ?>" class="inline-flex w-full items-center justify-center rounded-full bg-[#c9a96e] px-6 py-3.5 text-center font-bold text-[#183c32] transition hover:bg-[#dfc58e] sm:w-auto">Unggah Bukti Transfer</a>
                        </div>
                    <?php endif; ?>
                </section>
            <?php endif; ?>
    </main>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\lahangan-sweet\resources\views\orders\check.blade.php ENDPATH**/ ?>