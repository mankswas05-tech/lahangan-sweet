

<?php $__env->startSection('title', 'Data Pengunjung'); ?>
<?php $__env->startSection('page-description', 'Ringkasan pengunjung dan riwayat kunjungan'); ?>

<?php $__env->startSection('content'); ?>
    <style>
        @media print {
            #admin-sidebar,
            #admin-sidebar-overlay,
            header,
            .visitor-actions,
            .visitor-pagination {
                display: none !important;
            }

            body,
            main {
                background: #fff !important;
            }

            .visitor-print-content {
                max-width: none !important;
                padding: 0 !important;
            }

            .visitor-card {
                break-inside: avoid;
                box-shadow: none !important;
            }
        }
    </style>

    <div class="visitor-print-content space-y-6">
        <div class="visitor-actions flex flex-col gap-4 rounded-2xl border border-stone-200/80 bg-white p-5 shadow-sm xl:flex-row xl:items-end">
            <form method="GET" action="<?php echo e(route('admin.pengunjung.index')); ?>" class="grid flex-1 gap-3 sm:grid-cols-[minmax(0,1fr)_minmax(190px,240px)_auto] sm:items-end">
                <div>
                    <label for="visitor-search" class="mb-1.5 block text-sm font-semibold text-[#1B382B]">Pencarian</label>
                    <input id="visitor-search" type="search" name="search" value="<?php echo e($search); ?>" placeholder="Cari nama atau kontak" class="w-full rounded-xl border border-stone-200 bg-white px-4 py-3 text-sm text-stone-700 outline-none transition placeholder:text-stone-400 focus:border-[#1B382B] focus:ring-2 focus:ring-[#1B382B]/10">
                </div>
                <div>
                    <label for="visitor-status" class="mb-1.5 block text-sm font-semibold text-[#1B382B]">Status</label>
                    <select id="visitor-status" name="status" class="w-full rounded-xl border border-stone-200 bg-white px-4 py-3 text-sm text-stone-700 outline-none transition focus:border-[#1B382B] focus:ring-2 focus:ring-[#1B382B]/10">
                        <option value="">Semua status</option>
                        <?php $__currentLoopData = ['Menginap', 'Selesai', 'Terkonfirmasi', 'Menunggu DP', 'Menunggu Verifikasi', 'Bukti Ditolak', 'Dibatalkan', 'Belum berkunjung']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $status): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($status); ?>" <?php if($selectedStatus === $status): echo 'selected'; endif; ?>><?php echo e($status); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#1B382B] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#294C3A] focus:outline-none focus:ring-2 focus:ring-[#1B382B]/30">
                    <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/></svg>
                    Cari
                </button>
            </form>

            <button type="button" onclick="window.print()" class="inline-flex items-center justify-center gap-2 rounded-xl border border-[#1B382B]/25 bg-white px-5 py-3 text-sm font-semibold text-[#1B382B] transition hover:bg-[#F6F5F0] focus:outline-none focus:ring-2 focus:ring-[#1B382B]/20">
                <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 8V3h10v5M7 17H5a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><path d="M7 14h10v7H7z"/></svg>
                Unduh PDF
            </button>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
            <article class="visitor-card rounded-2xl border border-stone-200/80 bg-white p-5 shadow-sm sm:p-6">
                <p class="text-sm font-medium text-stone-500">Total pengunjung</p>
                <p class="mt-3 text-3xl font-bold tracking-tight text-[#1B382B]"><?php echo e(number_format($totalVisitors, 0, ',', '.')); ?></p>
                <p class="mt-1 text-xs text-stone-400">Semua pengunjung terdaftar</p>
            </article>
            <article class="visitor-card rounded-2xl border border-stone-200/80 bg-white p-5 shadow-sm sm:p-6">
                <p class="text-sm font-medium text-stone-500">Sedang menginap</p>
                <p class="mt-3 text-3xl font-bold tracking-tight text-[#1B382B]"><?php echo e(number_format($currentlyStaying, 0, ',', '.')); ?></p>
                <p class="mt-1 text-xs text-stone-400">Pengunjung dengan reservasi aktif hari ini</p>
            </article>
            <article class="visitor-card rounded-2xl border border-stone-200/80 bg-white p-5 shadow-sm sm:p-6">
                <p class="text-sm font-medium text-stone-500">Pengunjung kembali</p>
                <p class="mt-3 text-3xl font-bold tracking-tight text-[#1B382B]"><?php echo e(number_format($returningVisitors, 0, ',', '.')); ?></p>
                <p class="mt-1 text-xs text-stone-400">Memiliki lebih dari satu kunjungan</p>
            </article>
        </div>

        <section class="visitor-card overflow-hidden rounded-2xl border border-stone-200/80 bg-white shadow-sm">
            <div class="flex flex-wrap items-center justify-between gap-3 px-5 py-5 sm:px-6">
                <div>
                    <h2 class="text-lg font-bold text-[#1B382B]">Daftar pengunjung</h2>
                    <p class="mt-1 text-sm text-stone-500">Informasi pengunjung dan riwayat kunjungan.</p>
                </div>
                <?php if($search !== '' || $selectedStatus !== ''): ?>
                    <a href="<?php echo e(route('admin.pengunjung.index')); ?>" class="rounded-lg px-3 py-2 text-sm font-semibold text-[#1B382B] transition hover:bg-[#EAF0EA]">Reset filter</a>
                <?php endif; ?>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[850px] text-left text-sm">
                    <thead class="border-y border-stone-100 bg-[#FBFBF9] text-xs uppercase tracking-wide text-stone-500">
                        <tr>
                            <th scope="col" class="px-5 py-4 font-semibold sm:px-6">Nama</th>
                            <th scope="col" class="px-4 py-4 font-semibold">Kontak</th>
                            <th scope="col" class="px-4 py-4 text-center font-semibold">Total kunjungan</th>
                            <th scope="col" class="px-4 py-4 font-semibold">Kunjungan terakhir</th>
                            <th scope="col" class="px-5 py-4 font-semibold sm:px-6">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100">
                        <?php $__empty_1 = true; $__currentLoopData = $visitors; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $visitor): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <?php
                                $lastReservation = $visitor->latestReservasi;
                                $lastVisit = $visitor->latestKunjungan;

                                if ($visitor->is_staying) {
                                    $visitorStatus = 'Menginap';
                                } elseif (! $lastReservation) {
                                    $visitorStatus = 'Belum berkunjung';
                                } elseif ($lastReservation->status_reservasi === 'Dibatalkan') {
                                    $visitorStatus = 'Dibatalkan';
                                } elseif ($lastReservation->status_reservasi === 'Terverifikasi'
                                    && $lastReservation->tanggal_checkout->toDateString() <= $today) {
                                    $visitorStatus = 'Selesai';
                                } elseif ($lastReservation->status_reservasi === 'Terverifikasi') {
                                    $visitorStatus = 'Terkonfirmasi';
                                } else {
                                    $visitorStatus = $lastReservation->status_reservasi;
                                }
                            ?>
                            <tr class="transition hover:bg-[#FBFBF9]">
                                <td class="whitespace-nowrap px-5 py-4 font-semibold text-[#1B382B] sm:px-6"><?php echo e($visitor->nama); ?></td>
                                <td class="whitespace-nowrap px-4 py-4 text-stone-600"><?php echo e($visitor->no_telepon); ?></td>
                                <td class="whitespace-nowrap px-4 py-4 text-center font-medium text-stone-700"><?php echo e(number_format($visitor->visit_count, 0, ',', '.')); ?>x</td>
                                <td class="whitespace-nowrap px-4 py-4 text-stone-500">
                                    <?php if($lastVisit): ?>
                                        <?php echo e($lastVisit->tanggal_checkin->format('d')); ?> <?php echo e($monthNames[(int) $lastVisit->tanggal_checkin->format('n') - 1]); ?>

                                        – <?php echo e($lastVisit->tanggal_checkout->format('d')); ?> <?php echo e($monthNames[(int) $lastVisit->tanggal_checkout->format('n') - 1]); ?>

                                    <?php else: ?>
                                        —
                                    <?php endif; ?>
                                </td>
                                <td class="whitespace-nowrap px-5 py-4 sm:px-6">
                                    <span class="<?php echo \Illuminate\Support\Arr::toCssClasses([
                                        'rounded-full px-2.5 py-1 text-xs font-semibold',
                                        'bg-[#EAF0EA] text-[#31553F]' => in_array($visitorStatus, ['Menginap', 'Selesai', 'Terkonfirmasi'], true),
                                        'bg-amber-50 text-amber-700' => in_array($visitorStatus, ['Menunggu DP', 'Menunggu Verifikasi'], true),
                                        'bg-red-50 text-red-700' => in_array($visitorStatus, ['Bukti Ditolak', 'Dibatalkan'], true),
                                        'bg-stone-100 text-stone-600' => in_array($visitorStatus, ['Belum berkunjung'], true),
                                    ]); ?>"><?php echo e($visitorStatus); ?></span>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="5" class="px-5 py-12 text-center text-stone-500">Tidak ada pengunjung yang cocok dengan filter.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <?php if($visitors->hasPages()): ?>
                <div class="visitor-pagination border-t border-stone-100 px-5 py-4 sm:px-6">
                    <?php echo e($visitors->links()); ?>

                </div>
            <?php endif; ?>
        </section>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\lahangan-sweet\resources\views/admin/data/pengunjung.blade.php ENDPATH**/ ?>