

<?php $__env->startSection('title', 'Laporan'); ?>
<?php $__env->startSection('page-description', 'Ringkasan reservasi dan pendapatan'); ?>

<?php $__env->startSection('content'); ?>
    <div class="report-print-content space-y-6">
        <div class="report-actions flex flex-col gap-4 rounded-2xl border border-stone-200/80 bg-white p-5 shadow-sm sm:flex-row sm:items-end">
            <form method="GET" action="<?php echo e(route('admin.laporan.index')); ?>" class="flex flex-1 flex-col gap-3 sm:flex-row sm:items-end">
                <div class="w-full sm:max-w-xs">
                    <label for="report-month" class="mb-1.5 block text-sm font-semibold text-[#1B382B]">Bulan</label>
                    <input id="report-month" type="month" name="month" value="<?php echo e($selectedMonth); ?>" required class="w-full rounded-xl border border-stone-200 bg-white px-4 py-3 text-sm text-stone-700 outline-none transition focus:border-[#1B382B] focus:ring-2 focus:ring-[#1B382B]/10">
                </div>
                <button type="submit" class="inline-flex items-center justify-center rounded-xl bg-[#1B382B] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#294C3A] focus:outline-none focus:ring-2 focus:ring-[#1B382B]/30">
                    Tampilkan
                </button>
            </form>

            <a href="<?php echo e(route('admin.laporan.pdf', ['month' => $selectedMonth])); ?>" class="inline-flex items-center justify-center gap-2 rounded-xl border border-[#1B382B]/25 bg-white px-5 py-3 text-sm font-semibold text-[#1B382B] transition hover:bg-[#F6F5F0] focus:outline-none focus:ring-2 focus:ring-[#1B382B]/20">
                <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 8V3h10v5M7 17H5a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><path d="M7 14h10v7H7z"/></svg>
                Unduh PDF
            </a>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <article class="report-card rounded-2xl border border-stone-200/80 bg-white p-5 shadow-sm sm:p-6">
                <p class="text-sm font-medium text-stone-500">Total reservasi</p>
                <p class="mt-3 text-3xl font-bold tracking-tight text-[#1B382B]"><?php echo e(number_format($totalReservasi, 0, ',', '.')); ?></p>
                <p class="mt-1 text-xs text-stone-400">Dibuat pada <?php echo e($periodLabel); ?></p>
            </article>
            <article class="report-card rounded-2xl border border-stone-200/80 bg-white p-5 shadow-sm sm:p-6">
                <p class="text-sm font-medium text-stone-500">Terkonfirmasi</p>
                <p class="mt-3 text-3xl font-bold tracking-tight text-[#1B382B]"><?php echo e(number_format($reservasiTerkonfirmasi, 0, ',', '.')); ?></p>
                <p class="mt-1 text-xs text-stone-400">Pembayaran terverifikasi</p>
            </article>
            <article class="report-card rounded-2xl border border-stone-200/80 bg-white p-5 shadow-sm sm:p-6">
                <p class="text-sm font-medium text-stone-500">Dibatalkan</p>
                <p class="mt-3 text-3xl font-bold tracking-tight text-[#1B382B]"><?php echo e(number_format($reservasiDibatalkan, 0, ',', '.')); ?></p>
                <p class="mt-1 text-xs text-stone-400">Reservasi berstatus dibatalkan</p>
            </article>
            <article class="report-card rounded-2xl border border-stone-200/80 bg-white p-5 shadow-sm sm:p-6">
                <p class="text-sm font-medium text-stone-500">Pendapatan</p>
                <p class="mt-3 whitespace-nowrap text-2xl font-bold tracking-tight text-[#1B382B] sm:text-3xl">Rp<?php echo e(number_format((float) $pendapatan, 0, ',', '.')); ?></p>
                <p class="mt-1 text-xs text-stone-400">Pembayaran terverifikasi <?php echo e($periodLabel); ?></p>
            </article>
        </div>

        <section class="report-card overflow-hidden rounded-2xl border border-stone-200/80 bg-white shadow-sm">
            <div class="flex flex-col gap-1 px-5 py-5 sm:px-6">
                <h2 class="text-lg font-bold text-[#1B382B]">Rincian laporan</h2>
                <p class="text-sm text-stone-500">Reservasi yang dibuat pada <?php echo e($periodLabel); ?>.</p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[760px] text-left text-sm">
                    <thead class="border-y border-stone-100 bg-[#FBFBF9] text-xs uppercase tracking-wide text-stone-500">
                        <tr>
                            <th scope="col" class="px-5 py-4 font-semibold sm:px-6">Kode</th>
                            <th scope="col" class="px-4 py-4 font-semibold">Nama</th>
                            <th scope="col" class="px-4 py-4 font-semibold">Tanggal</th>
                            <th scope="col" class="px-4 py-4 font-semibold">Status</th>
                            <th scope="col" class="px-5 py-4 text-right font-semibold sm:px-6">Total</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100">
                        <?php $__empty_1 = true; $__currentLoopData = $reservations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $reservation): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <?php
                                $checkinMonth = $monthNames[(int) $reservation->tanggal_checkin->format('n') - 1];
                                $checkoutMonth = $monthNames[(int) $reservation->tanggal_checkout->format('n') - 1];
                                $statusLabel = $reservation->status_reservasi === 'Terverifikasi'
                                    ? 'Terkonfirmasi'
                                    : $reservation->status_reservasi;
                            ?>
                            <tr class="transition hover:bg-[#FBFBF9]">
                                <td class="whitespace-nowrap px-5 py-4 font-semibold text-[#1B382B] sm:px-6"><?php echo e($reservation->kode_booking); ?></td>
                                <td class="whitespace-nowrap px-4 py-4 text-stone-700"><?php echo e($reservation->pengunjung?->nama ?? '—'); ?></td>
                                <td class="whitespace-nowrap px-4 py-4 text-stone-500"><?php echo e($reservation->tanggal_checkin->format('d')); ?> <?php echo e($checkinMonth); ?> – <?php echo e($reservation->tanggal_checkout->format('d')); ?> <?php echo e($checkoutMonth); ?></td>
                                <td class="whitespace-nowrap px-4 py-4">
                                    <span class="<?php echo \Illuminate\Support\Arr::toCssClasses([
                                        'rounded-full px-2.5 py-1 text-xs font-semibold',
                                        'bg-[#EAF0EA] text-[#31553F]' => $reservation->status_reservasi === 'Terverifikasi',
                                        'bg-amber-50 text-amber-700' => in_array($reservation->status_reservasi, ['Menunggu DP', 'Menunggu Verifikasi'], true),
                                        'bg-red-50 text-red-700' => in_array($reservation->status_reservasi, ['Bukti Ditolak', 'Dibatalkan'], true),
                                        'bg-stone-100 text-stone-600' => ! in_array($reservation->status_reservasi, ['Terverifikasi', 'Menunggu DP', 'Menunggu Verifikasi', 'Bukti Ditolak', 'Dibatalkan'], true),
                                    ]); ?>"><?php echo e($statusLabel); ?></span>
                                </td>
                                <td class="whitespace-nowrap px-5 py-4 text-right font-semibold text-stone-700 sm:px-6">Rp<?php echo e(number_format((float) $reservation->total_biaya, 0, ',', '.')); ?></td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="5" class="px-5 py-12 text-center text-stone-500">Tidak ada reservasi pada <?php echo e($periodLabel); ?>.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <?php if($reservations->hasPages()): ?>
                <div class="report-pagination border-t border-stone-100 px-5 py-4 sm:px-6">
                    <?php echo e($reservations->links()); ?>

                </div>
            <?php endif; ?>
        </section>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\lahangan-sweet\resources\views/admin/data/laporan.blade.php ENDPATH**/ ?>