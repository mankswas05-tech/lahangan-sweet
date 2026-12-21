<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Reservasi <?php echo e($periodLabel); ?></title>
    <style>
        @page {
            size: A4 landscape;
            margin: 24px;
        }

        body {
            color: #292f2b;
            font-family: "DejaVu Sans", sans-serif;
            font-size: 9px;
        }

        .heading,
        .summary,
        .data-table {
            border-collapse: collapse;
            width: 100%;
        }

        .heading {
            margin-bottom: 16px;
        }

        .brand {
            color: #1B382B;
            font-size: 10px;
            font-weight: bold;
            letter-spacing: 1.5px;
        }

        .title {
            color: #1B382B;
            font-size: 20px;
            font-weight: bold;
            margin-top: 5px;
        }

        .period {
            color: #68716b;
            font-size: 10px;
            margin-top: 4px;
        }

        .document-info {
            color: #68716b;
            line-height: 1.7;
            text-align: right;
            vertical-align: top;
        }

        .summary {
            margin-bottom: 18px;
        }

        .summary td {
            background: #f3f5f2;
            border: 1px solid #dfe5df;
            padding: 9px 11px;
            width: 25%;
        }

        .summary-label {
            color: #68716b;
            font-size: 8px;
        }

        .summary-value {
            color: #1B382B;
            font-size: 14px;
            font-weight: bold;
            margin-top: 4px;
        }

        .section-title {
            color: #1B382B;
            font-size: 12px;
            font-weight: bold;
            margin: 0 0 8px;
        }

        .data-table {
            table-layout: fixed;
        }

        .data-table thead {
            display: table-header-group;
        }

        .data-table tr {
            page-break-inside: avoid;
        }

        .data-table th {
            background: #1B382B;
            border: 1px solid #1B382B;
            color: #fff;
            font-size: 8px;
            padding: 8px 7px;
            text-align: left;
        }

        .data-table td {
            border: 1px solid #d9dfda;
            padding: 8px 7px;
            vertical-align: middle;
            word-wrap: break-word;
        }

        .data-table tbody tr:nth-child(even) {
            background: #f7f8f6;
        }

        .number,
        .money {
            text-align: right !important;
        }

        .code {
            color: #1B382B;
            font-weight: bold;
        }

        .status-confirmed {
            color: #31553F;
            font-weight: bold;
        }

        .status-pending {
            color: #9a6b0b;
            font-weight: bold;
        }

        .status-cancelled {
            color: #a33434;
            font-weight: bold;
        }

        .empty {
            color: #68716b;
            padding: 22px !important;
            text-align: center;
        }

        .footer {
            border-top: 1px solid #d9dfda;
            color: #68716b;
            font-size: 8px;
            margin-top: 14px;
            padding-top: 7px;
        }
    </style>
</head>
<body>
    <table class="heading">
        <tr>
            <td>
                <div class="brand">LAHANGAN SWEET</div>
                <div class="title">Laporan Reservasi</div>
                <div class="period">Periode: <?php echo e($periodLabel); ?></div>
            </td>
            <td class="document-info">
                Dicetak pada<br>
                <?php echo e($generatedAt->format('d/m/Y H:i')); ?>

            </td>
        </tr>
    </table>

    <table class="summary">
        <tr>
            <td>
                <div class="summary-label">Total reservasi</div>
                <div class="summary-value"><?php echo e(number_format($totalReservasi, 0, ',', '.')); ?></div>
            </td>
            <td>
                <div class="summary-label">Terkonfirmasi</div>
                <div class="summary-value"><?php echo e(number_format($reservasiTerkonfirmasi, 0, ',', '.')); ?></div>
            </td>
            <td>
                <div class="summary-label">Dibatalkan</div>
                <div class="summary-value"><?php echo e(number_format($reservasiDibatalkan, 0, ',', '.')); ?></div>
            </td>
            <td>
                <div class="summary-label">Pendapatan terverifikasi</div>
                <div class="summary-value">Rp<?php echo e(number_format((float) $pendapatan, 0, ',', '.')); ?></div>
            </td>
        </tr>
    </table>

    <h2 class="section-title">Rincian Reservasi</h2>
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 4%;" class="number">No.</th>
                <th style="width: 15%;">Kode Booking</th>
                <th style="width: 24%;">Nama Pengunjung</th>
                <th style="width: 14%;">Check-in</th>
                <th style="width: 14%;">Check-out</th>
                <th style="width: 15%;">Status</th>
                <th style="width: 14%;" class="money">Total Biaya</th>
            </tr>
        </thead>
        <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $reservations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $reservation): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <?php
                    $statusLabel = $reservation->status_reservasi === 'Terverifikasi'
                        ? 'Terkonfirmasi'
                        : $reservation->status_reservasi;
                    $statusClass = match (true) {
                        $reservation->status_reservasi === 'Terverifikasi' => 'status-confirmed',
                        in_array($reservation->status_reservasi, ['Menunggu DP', 'Menunggu Verifikasi'], true) => 'status-pending',
                        in_array($reservation->status_reservasi, ['Bukti Ditolak', 'Dibatalkan'], true) => 'status-cancelled',
                        default => '',
                    };
                ?>
                <tr>
                    <td class="number"><?php echo e($index + 1); ?></td>
                    <td class="code"><?php echo e($reservation->kode_booking); ?></td>
                    <td><?php echo e($reservation->pengunjung?->nama ?? '—'); ?></td>
                    <td><?php echo e($reservation->tanggal_checkin->format('d/m/Y')); ?></td>
                    <td><?php echo e($reservation->tanggal_checkout->format('d/m/Y')); ?></td>
                    <td class="<?php echo e($statusClass); ?>"><?php echo e($statusLabel); ?></td>
                    <td class="money">Rp<?php echo e(number_format((float) $reservation->total_biaya, 0, ',', '.')); ?></td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="7" class="empty">Tidak ada reservasi pada periode <?php echo e($periodLabel); ?>.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <div class="footer">Laporan dibuat otomatis oleh Panel Pengelola Lahangan Sweet.</div>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\lahangan-sweet\resources\views/admin/data/laporan-pdf.blade.php ENDPATH**/ ?>