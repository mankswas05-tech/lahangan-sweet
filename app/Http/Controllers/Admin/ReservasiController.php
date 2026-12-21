<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reservasi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ReservasiController extends Controller
{
    public function proof(Reservasi $reservasi): View|RedirectResponse
    {
        $reservasi->load([
            'camping:id_camping,nama_paket',
            'pengunjung:id_pengunjung,nama,no_telepon',
        ]);
        $payment = $reservasi->pembayarans()->latest('id_pembayaran')->first();

        if (! $payment?->bukti_transfer) {
            return redirect()
                ->route('admin.reservasi.index')
                ->withErrors(['bukti_transfer' => 'Bukti pembayaran belum tersedia untuk reservasi ini.']);
        }

        $proofPath = $payment->bukti_transfer;
        $proofDisk = Storage::disk('public');
        $proofExists = $proofDisk->exists($proofPath);
        $proofSize = $proofExists
            ? number_format($proofDisk->size($proofPath) / 1024, 0) . ' KB'
            : 'Ukuran tidak tersedia';
        $monthNames = [
            'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember',
        ];
        $formatDate = static fn ($date): string => $date->format('d') . ' '
            . $monthNames[(int) $date->format('n') - 1] . ' ' . $date->format('Y');
        $reservationDate = $formatDate($reservasi->tanggal_checkin)
            . ' – ' . $formatDate($reservasi->tanggal_checkout);
        $tentSummary = ($reservasi->jenis_tenda === 'sewa'
            ? $reservasi->jumlah_tenda_sewa . ' tenda sewa'
            : 'Tenda sendiri')
            . ' · ' . $reservasi->jumlah_pengunjung . ' orang';
        $whatsappPhone = preg_replace('/\D+/', '', $reservasi->pengunjung?->no_telepon ?? '');

        if (str_starts_with($whatsappPhone, '0')) {
            $whatsappPhone = '62' . substr($whatsappPhone, 1);
        } elseif (str_starts_with($whatsappPhone, '8')) {
            $whatsappPhone = '62' . $whatsappPhone;
        }

        $ticketExpiry = $reservasi->tanggal_checkout->copy()->endOfDay()->addDays(7);
        $minimumTicketExpiry = now()->addDays(30);
        if ($ticketExpiry->lessThan($minimumTicketExpiry)) {
            $ticketExpiry = $minimumTicketExpiry;
        }
        $sharedTicketUrl = URL::temporarySignedRoute(
            'camping.ticket',
            $ticketExpiry,
            ['reservasi' => $reservasi->id_reservasi]
        );
        $visitorName = $reservasi->pengunjung?->nama ?? 'Pengunjung';
        $whatsappMessage = "Halo {$visitorName}, berikut tiket reservasi Lahangan Sweet.\n"
            . "Kode booking: {$reservasi->kode_booking}\n"
            . 'Tanggal: ' . $reservasi->tanggal_checkin->format('d-m-Y') . ' - ' . $reservasi->tanggal_checkout->format('d-m-Y') . "\n"
            . "Buka tiket: {$sharedTicketUrl}";
        $whatsappUrl = $whatsappPhone !== ''
            ? 'https://wa.me/' . $whatsappPhone . '?text=' . rawurlencode($whatsappMessage)
            : '';

        return view('admin.data.reservasi-proof', [
            'reservasi' => $reservasi,
            'payment' => $payment,
            'proofUrl' => asset('storage/' . $proofPath),
            'proofType' => strtolower(pathinfo($proofPath, PATHINFO_EXTENSION)),
            'proofFilename' => basename($proofPath),
            'proofExists' => $proofExists,
            'proofSize' => $proofSize,
            'proofUploadedAt' => $payment->tanggal_pembayaran?->format('d M Y, H.i') ?? '—',
            'reservationDate' => $reservationDate,
            'tentSummary' => $tentSummary,
            'canReview' => $payment->status_verifikasi === 'Menunggu Verifikasi'
                && $reservasi->status_reservasi !== 'Dibatalkan',
            'whatsappUrl' => $whatsappUrl,
        ]);
    }

    public function cancel(Request $request, Reservasi $reservasi): RedirectResponse
    {
        $values = $request->validate([
            'alasan_pembatalan' => ['required', 'string', 'max:1000'],
        ]);
        $adminId = $request->user('admin')->id_admin;

        DB::transaction(function () use ($reservasi, $values, $adminId): void {
            $lockedReservation = Reservasi::query()
                ->whereKey($reservasi->id_reservasi)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedReservation->status_reservasi === 'Dibatalkan') {
                throw ValidationException::withMessages([
                    'alasan_pembatalan' => 'Reservasi ini sudah dibatalkan.',
                ]);
            }

            $lockedReservation->update([
                'id_admin' => $adminId,
                'status_reservasi' => 'Dibatalkan',
                'alasan_pembatalan' => trim($values['alasan_pembatalan']),
            ]);

            $lockedReservation->pembayarans()
                ->where('status_verifikasi', 'Menunggu Verifikasi')
                ->update([
                    'id_admin' => $adminId,
                    'status_verifikasi' => 'Bukti Ditolak',
                ]);
        });

        return back()->with('success', 'Reservasi berhasil dibatalkan. Alasan pembatalan telah disimpan.');
    }
}
