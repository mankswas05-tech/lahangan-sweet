<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBuktiTransferRequest;
use App\Models\Reservasi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Throwable;

class ReservasiPembayaranController extends Controller
{
    public function create(Request $request, Reservasi $reservasi): View|RedirectResponse
    {
        if (! $this->isAuthorized($request, $reservasi)) {
            return redirect()->route('orders.check')
                ->with('notice', 'Cek pesanan terlebih dahulu sebelum mengunggah bukti pembayaran.');
        }

        $reservasi->load(['camping', 'pengunjung']);
        $payment = $reservasi->pembayarans()->latest('id_pembayaran')->first();

        return view('reservasi.payment', compact('reservasi', 'payment'));
    }

    public function store(StoreBuktiTransferRequest $request, Reservasi $reservasi): RedirectResponse
    {
        if (! $this->isAuthorized($request, $reservasi)) {
            return redirect()->route('orders.check')
                ->with('notice', 'Cek pesanan terlebih dahulu sebelum mengunggah bukti pembayaran.');
        }

        $path = $request->file('bukti_transfer')->store('bukti-transfer', 'public');
        $oldPath = null;

        try {
            DB::transaction(function () use ($reservasi, $path, &$oldPath) {
                $lockedReservation = Reservasi::query()
                    ->whereKey($reservasi->id_reservasi)
                    ->lockForUpdate()
                    ->firstOrFail();
                $payment = $lockedReservation->pembayarans()
                    ->latest('id_pembayaran')
                    ->lockForUpdate()
                    ->first();

                if ($payment && in_array($payment->status_verifikasi, ['Menunggu Verifikasi', 'Terverifikasi'], true)) {
                    throw ValidationException::withMessages([
                        'bukti_transfer' => 'Bukti pembayaran sedang diverifikasi atau sudah terverifikasi.',
                    ]);
                }

                if (! in_array($lockedReservation->status_reservasi, ['Menunggu DP', 'Bukti Ditolak'], true)) {
                    throw ValidationException::withMessages([
                        'bukti_transfer' => 'Reservasi ini tidak dapat menerima bukti pembayaran baru.',
                    ]);
                }

                $attributes = [
                    'id_admin' => null,
                    'jenis_pembayaran' => $lockedReservation->opsi_pembayaran === 'full' ? 'Pelunasan' : 'DP',
                    'jumlah_bayar' => $lockedReservation->jumlah_tagihan_awal,
                    'metode_pembayaran' => 'Transfer Bank',
                    'bukti_transfer' => $path,
                    'status_verifikasi' => 'Menunggu Verifikasi',
                    'alasan_penolakan' => null,
                    'tanggal_pembayaran' => now(),
                ];

                if ($payment && $payment->status_verifikasi === 'Bukti Ditolak') {
                    $oldPath = $payment->bukti_transfer;
                    $payment->update($attributes);
                } else {
                    $lockedReservation->pembayarans()->create($attributes);
                }

                $lockedReservation->update([
                    'status_reservasi' => 'Menunggu Verifikasi',
                ]);
            });
        } catch (Throwable $exception) {
            Storage::disk('public')->delete($path);

            throw $exception;
        }

        if ($oldPath) {
            Storage::disk('public')->delete($oldPath);
        }

        return redirect()->route('reservasi.payment.create', $reservasi)
            ->with('success', 'Bukti transfer berhasil dikirim dan sedang diverifikasi.');
    }

    private function isAuthorized(Request $request, Reservasi $reservasi): bool
    {
        return (int) $request->session()->get('authorized_reservation_id') === $reservasi->id_reservasi
            && hash_equals($reservasi->pengunjung()->value('no_telepon') ?? '', (string) $request->session()->get('authorized_phone', ''));
    }
}
