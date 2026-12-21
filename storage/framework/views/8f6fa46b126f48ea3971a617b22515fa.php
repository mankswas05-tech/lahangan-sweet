<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php
        $ticketFilenameName = trim(str_replace(
            ['\\', '/', ':', '*', '?', '"', '<', '>', '|', ','],
            '-',
            $reservation->pengunjung?->nama ?? 'Pengunjung'
        ));
        $ticketFilenameName = preg_replace('/\s+/', ' ', $ticketFilenameName);
    ?>
    <title><?php echo e($reservation->kode_booking); ?>, <?php echo e($ticketFilenameName); ?>, <?php echo e($reservation->tanggal_checkin->format('d-m-Y')); ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            @page {
                size: A5 portrait;
                margin: 12mm;
            }

            body {
                background: #fff !important;
            }

            .ticket-header {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            .print-controls {
                display: none !important;
            }

            .ticket {
                max-width: none !important;
                border: 1px solid #d6d3d1 !important;
                box-shadow: none !important;
            }
        }
    </style>
</head>
<body class="min-h-screen bg-[#F6F5F0] px-4 py-8 text-stone-800">
    <?php
        $reservationStatus = $reservation->status_reservasi === 'Menunggu DP' && $reservation->opsi_pembayaran === 'full'
            ? 'Menunggu Pembayaran'
            : $reservation->status_reservasi;
    ?>

    <main class="mx-auto max-w-2xl">
        <section class="ticket overflow-hidden rounded-2xl border border-stone-200 bg-white shadow-sm">
            <header class="ticket-header bg-[#1B382B] px-6 py-6 text-center text-white sm:px-8">
                <div class="mx-auto mb-4 w-fit rounded-xl bg-white p-2 shadow-sm">
                    <img src="<?php echo e(asset('images/logo1.png')); ?>" alt="Logo Lahangan Sweet" class="h-12 w-40 object-contain">
                </div>
                <h1 class="text-2xl font-bold">Tiket Reservasi Camping</h1>
                <p class="mt-1 text-sm text-white/75">Tunjukkan tiket ini kepada pengelola saat kedatangan.</p>
            </header>

            <div class="p-6 sm:p-8">
                <div class="flex flex-wrap items-start justify-between gap-4 border-b border-dashed border-stone-300 pb-5">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-stone-500">Kode booking</p>
                        <p class="mt-1 text-xl font-bold tracking-wide text-[#1B382B]"><?php echo e($reservation->kode_booking); ?></p>
                    </div>
                    <div class="text-left sm:text-right">
                        <p class="text-xs font-semibold uppercase tracking-wide text-stone-500">Status reservasi</p>
                        <p class="mt-1 font-bold text-[#1B382B]"><?php echo e($reservationStatus); ?></p>
                    </div>
                </div>

                <dl class="mt-5 grid gap-x-8 gap-y-4 sm:grid-cols-2">
                    <div>
                        <dt class="text-xs font-medium text-stone-500">Nama pengunjung</dt>
                        <dd class="mt-1 font-semibold"><?php echo e($reservation->pengunjung?->nama ?? '—'); ?></dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium text-stone-500">Kontak</dt>
                        <dd class="mt-1 font-semibold"><?php echo e($reservation->pengunjung?->no_telepon ?? '—'); ?></dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium text-stone-500">Paket camping</dt>
                        <dd class="mt-1 font-semibold"><?php echo e($reservation->camping?->nama_paket ?? '—'); ?></dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium text-stone-500">Tanggal menginap</dt>
                        <dd class="mt-1 font-semibold"><?php echo e($reservation->tanggal_checkin->format('d M Y')); ?> – <?php echo e($reservation->tanggal_checkout->format('d M Y')); ?></dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium text-stone-500">Tenda</dt>
                        <dd class="mt-1 font-semibold"><?php echo e($reservation->jenis_tenda === 'sewa' ? $reservation->jumlah_tenda_sewa . ' tenda sewa' : 'Membawa tenda sendiri'); ?></dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium text-stone-500">Jumlah pengunjung</dt>
                        <dd class="mt-1 font-semibold"><?php echo e($reservation->jumlah_pengunjung); ?> orang</dd>
                    </div>
                </dl>

                <div class="mt-6 rounded-xl bg-[#F6F5F0] p-4">
                    <dl class="space-y-2 text-sm">
                        <div class="flex justify-between gap-4">
                            <dt class="text-stone-600">Total biaya</dt>
                            <dd class="font-semibold">Rp<?php echo e(number_format((float) $reservation->total_biaya, 0, ',', '.')); ?></dd>
                        </div>
                        <div class="flex justify-between gap-4">
                            <dt class="text-stone-600"><?php echo e($reservation->label_pembayaran_awal); ?></dt>
                            <dd class="font-semibold">Rp<?php echo e(number_format($reservation->jumlah_tagihan_awal, 0, ',', '.')); ?></dd>
                        </div>
                        <div class="flex justify-between gap-4 border-t border-stone-200 pt-2">
                            <dt class="text-stone-600">Status pembayaran</dt>
                            <dd class="text-right font-semibold"><?php echo e($payment?->status_verifikasi ?? 'Belum ada pembayaran'); ?></dd>
                        </div>
                        <?php if($payment): ?>
                            <div class="flex justify-between gap-4">
                                <dt class="text-stone-600">Pembayaran terakhir</dt>
                                <dd class="font-semibold"><?php echo e($payment->jenis_pembayaran); ?> · Rp<?php echo e(number_format((float) $payment->jumlah_bayar, 0, ',', '.')); ?></dd>
                            </div>
                        <?php endif; ?>
                    </dl>
                </div>

                <p class="mt-5 text-xs leading-5 text-stone-500">Simpan tiket ini sebagai bukti reservasi. Pembayaran DP atau pelunasan dapat dikonfirmasi bersama pengelola.</p>
                <?php if($reservation->status_reservasi === 'Dibatalkan' && $reservation->alasan_pembatalan): ?>
                    <p class="mt-2 rounded-lg bg-red-50 p-3 text-xs leading-5 text-red-800"><strong>Alasan pembatalan:</strong> <?php echo e($reservation->alasan_pembatalan); ?></p>
                <?php endif; ?>
            </div>
        </section>

        <div class="print-controls mt-5 flex justify-center">
            <button type="button" onclick="window.print()" class="rounded-xl bg-[#1B382B] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#294C3A]">Cetak tiket</button>
        </div>
    </main>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\lahangan-sweet\resources\views/reservasi/ticket.blade.php ENDPATH**/ ?>