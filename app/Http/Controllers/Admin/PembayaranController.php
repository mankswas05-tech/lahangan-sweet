<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pembayaran;
use App\Models\Reservasi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PembayaranController extends Controller
{
    public function index(): View
    {
        $payments = Pembayaran::query()
            ->with(['reservasi.pengunjung', 'reservasi.camping'])
            ->latest('id_pembayaran')
            ->paginate(15);

        return view('admin.pembayaran.index', compact('payments'));
    }

    public function update(Request $request, Pembayaran $pembayaran): RedirectResponse
    {
        $values = $request->validate([
            'status_verifikasi' => ['required', Rule::in(['Terverifikasi', 'Bukti Ditolak'])],
            'alasan_penolakan' => [
                Rule::requiredIf($request->input('status_verifikasi') === 'Bukti Ditolak'),
                'nullable',
                'string',
                'max:1000',
            ],
        ]);

        DB::transaction(function () use ($request, $pembayaran, $values) {
            $reservation = Reservasi::query()
                ->whereKey($pembayaran->id_reservasi)
                ->lockForUpdate()
                ->firstOrFail();
            $payment = Pembayaran::query()
                ->whereKey($pembayaran->id_pembayaran)
                ->lockForUpdate()
                ->firstOrFail();

            if ($reservation->status_reservasi === 'Dibatalkan') {
                throw ValidationException::withMessages([
                    'status_verifikasi' => 'Pembayaran tidak dapat diproses karena reservasi sudah dibatalkan.',
                ]);
            }

            if ($payment->status_verifikasi !== 'Menunggu Verifikasi') {
                throw ValidationException::withMessages([
                    'status_verifikasi' => 'Pembayaran ini sudah diproses.',
                ]);
            }

            $payment->update([
                'status_verifikasi' => $values['status_verifikasi'],
                'alasan_penolakan' => $values['status_verifikasi'] === 'Bukti Ditolak'
                    ? trim($values['alasan_penolakan'])
                    : null,
                'id_admin' => $request->user('admin')->id_admin,
            ]);

            $reservation->update([
                'status_reservasi' => $values['status_verifikasi'],
            ]);
        });

        return back()->with(
            'success',
            $values['status_verifikasi'] === 'Terverifikasi'
                ? 'Pembayaran berhasil diverifikasi.'
                : 'Bukti pembayaran ditolak.'
        );
    }
}
