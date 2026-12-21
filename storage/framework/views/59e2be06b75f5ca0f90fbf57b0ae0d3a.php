

<?php $__env->startSection('title', 'Dashboard'); ?>
<?php $__env->startSection('page-description', 'Ringkasan aktivitas ' . $periodLabel); ?>

<?php $__env->startSection('content'); ?>
    <section class="overflow-hidden rounded-2xl border border-white bg-white shadow-[0_8px_30px_rgba(27,56,43,0.04)]" aria-label="Ringkasan reservasi">
        <div class="grid grid-cols-1 divide-y divide-stone-100 sm:grid-cols-2 sm:divide-y-0 xl:grid-cols-4 xl:divide-x xl:divide-y-0">
            <article class="flex items-start gap-4 p-5 sm:p-6">
                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-[#EAF0EA] text-[#1B382B]">
                    <svg viewBox="0 0 24 24" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 10h18"/></svg>
                </span>
                <div>
                    <p class="text-sm text-stone-500">Reservasi hari ini</p>
                    <p class="mt-2 text-3xl font-bold tracking-tight text-[#1B382B]"><?php echo e($todayReservations); ?></p>
                    <p class="mt-1 text-xs text-stone-400">Check-in terjadwal hari ini</p>
                </div>
            </article>
            <article class="flex items-start gap-4 p-5 sm:p-6">
                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-[#EAF0EA] text-[#1B382B]">
                    <svg viewBox="0 0 24 24" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="10" cy="7" r="4"/><path d="M20 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                </span>
                <div>
                    <p class="text-sm text-stone-500">Pengunjung</p>
                    <p class="mt-2 text-3xl font-bold tracking-tight text-[#1B382B]"><?php echo e($guestsStaying); ?></p>
                    <p class="mt-1 text-xs text-stone-400">Sedang berada di lokasi</p>
                </div>
            </article>
            <article class="flex items-start gap-4 p-5 sm:p-6">
                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-[#EAF0EA] text-[#1B382B]">
                    <svg viewBox="0 0 24 24" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 21h18M5 21V8l7-5 7 5v13M9 21v-6h6v6"/></svg>
                </span>
                <div>
                    <p class="text-sm text-stone-500">Okupansi lokasi</p>
                    <p class="mt-2 text-3xl font-bold tracking-tight text-[#1B382B]"><?php echo e($occupancyRate); ?><span class="text-xl">%</span></p>
                    <p class="mt-1 text-xs text-stone-400">Tenda terpakai dari kapasitas aktif</p>
                </div>
            </article>
            <article class="flex items-start gap-4 p-5 sm:p-6">
                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-[#EAF0EA] text-[#1B382B]">
                    <svg viewBox="0 0 24 24" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 2v20m5-15H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                </span>
                <div>
                    <p class="text-sm text-stone-500">Pendapatan bulan ini</p>
                    <p class="mt-2 whitespace-nowrap text-2xl font-bold tracking-tight text-[#1B382B] sm:text-3xl">Rp<?php echo e(number_format((float) $monthlyRevenue, 0, ',', '.')); ?></p>
                    <p class="mt-1 text-xs text-stone-400">Total pemasukan <?php echo e(explode(' ', $periodLabel)[0]); ?></p>
                </div>
            </article>
        </div>
    </section>

    <div class="mt-6 grid gap-6 lg:grid-cols-[0.95fr_1.25fr]">
        <section class="rounded-2xl border border-white bg-white p-5 shadow-[0_8px_30px_rgba(27,56,43,0.04)] sm:p-6">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <h2 class="text-lg font-bold text-[#1B382B]">Reservasi 7 hari terakhir</h2>
                    <p class="mt-1 text-sm text-stone-500">Tren reservasi mingguan</p>
                </div>
                <span class="rounded-full bg-[#EAF0EA] px-3 py-1 text-xs font-semibold text-[#1B382B]">7 hari terakhir</span>
            </div>
            <div class="mt-8 flex h-64 items-end justify-between gap-2 border-b border-stone-100 px-1 sm:gap-4 sm:px-3" role="img" aria-label="Grafik jumlah reservasi berdasarkan tanggal dibuat dalam tujuh hari terakhir">
                <?php $__currentLoopData = $weeklyReservations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $day): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="group flex h-full flex-1 flex-col items-center justify-end gap-3">
                        <div class="relative flex h-full w-full items-end justify-center">
                            <span title="<?php echo e($day['value']); ?> reservasi pada hari <?php echo e($day['day']); ?>" class="w-full max-w-10 rounded-t-lg bg-[#1B382B] transition duration-200 group-hover:bg-[#78917A] group-hover:shadow-lg" style="height: <?php echo e($day['height']); ?>%"></span>
                            <span class="pointer-events-none absolute -top-8 rounded-md bg-[#1B382B] px-2 py-1 text-xs font-semibold text-white opacity-0 shadow transition group-hover:opacity-100"><?php echo e($day['value']); ?></span>
                        </div>
                        <span class="pb-3 text-xs font-medium text-stone-500"><?php echo e($day['day']); ?></span>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
            <div class="mt-4 flex items-center justify-between text-xs text-stone-400">
                <span>Jumlah reservasi per hari</span>
                <span>Data 7 hari terakhir</span>
            </div>
        </section>

        <section class="overflow-hidden rounded-2xl border border-white bg-white shadow-[0_8px_30px_rgba(27,56,43,0.04)]">
            <div class="flex flex-wrap items-center justify-between gap-3 px-5 pb-4 pt-5 sm:px-6 sm:pt-6">
                <div>
                    <h2 class="text-lg font-bold text-[#1B382B]">Reservasi terbaru</h2>
                    <p class="mt-1 text-sm text-stone-500">Aktivitas reservasi yang baru masuk</p>
                </div>
                <a href="<?php echo e(route('admin.reservasi.index')); ?>" class="rounded-lg px-3 py-2 text-sm font-semibold text-[#1B382B] transition hover:bg-[#EAF0EA]">Lihat semua <span aria-hidden="true">→</span></a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full min-w-[560px] text-left text-sm">
                    <thead class="border-y border-stone-100 bg-[#FBFBF9] text-xs uppercase tracking-wide text-stone-500">
                        <tr>
                            <th scope="col" class="px-5 py-3 font-semibold sm:px-6">Kode</th>
                            <th scope="col" class="px-4 py-3 font-semibold">Nama</th>
                            <th scope="col" class="px-4 py-3 font-semibold">Tanggal</th>
                            <th scope="col" class="px-5 py-3 font-semibold sm:px-6">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100">
                        <?php $__empty_1 = true; $__currentLoopData = $latestReservations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $reservation): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <?php
                                $checkinMonth = $monthNames[(int) $reservation->tanggal_checkin->format('n') - 1];
                                $checkoutMonth = $monthNames[(int) $reservation->tanggal_checkout->format('n') - 1];
                            ?>
                            <tr title="Reservasi <?php echo e($reservation->kode_booking); ?> oleh <?php echo e($reservation->pengunjung?->nama ?? 'Pengunjung'); ?>">
                                <td class="whitespace-nowrap px-5 py-4 font-semibold text-[#1B382B] sm:px-6"><?php echo e($reservation->kode_booking); ?></td>
                                <td class="whitespace-nowrap px-4 py-4 text-stone-700"><?php echo e($reservation->pengunjung?->nama ?? '—'); ?></td>
                                <td class="whitespace-nowrap px-4 py-4 text-stone-500"><?php echo e($reservation->tanggal_checkin->format('d')); ?> <?php echo e($checkinMonth); ?> – <?php echo e($reservation->tanggal_checkout->format('d')); ?> <?php echo e($checkoutMonth); ?></td>
                                <td class="whitespace-nowrap px-5 py-4 sm:px-6">
                                    <span class="<?php echo \Illuminate\Support\Arr::toCssClasses([
                                        'rounded-full px-2.5 py-1 text-xs font-semibold',
                                        'bg-[#EAF0EA] text-[#31553F]' => in_array($reservation->status_reservasi, ['Terverifikasi', 'Selesai'], true),
                                        'bg-amber-50 text-amber-700' => in_array($reservation->status_reservasi, ['Menunggu DP', 'Menunggu Verifikasi'], true),
                                        'bg-red-50 text-red-700' => in_array($reservation->status_reservasi, ['Bukti Ditolak', 'Dibatalkan'], true),
                                        'bg-stone-100 text-stone-600' => ! in_array($reservation->status_reservasi, ['Terverifikasi', 'Selesai', 'Menunggu DP', 'Menunggu Verifikasi', 'Bukti Ditolak', 'Dibatalkan'], true),
                                    ]); ?>"><?php echo e($reservation->status_reservasi); ?></span>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="4" class="px-5 py-10 text-center text-stone-500">Belum ada reservasi.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            <div class="border-t border-stone-100 px-5 py-3 text-xs text-stone-400 sm:px-6">Menampilkan <?php echo e($latestReservations->count()); ?> reservasi terbaru</div>
        </section>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\lahangan-sweet\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>