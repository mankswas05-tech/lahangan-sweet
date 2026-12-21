<?php

namespace App\Http\Controllers;

use App\Http\Requests\CheckPesananRequest;
use App\Models\Reservasi;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CekPesananController extends Controller
{
    public function check(): View
    {
        return view('orders.check', [
            'reservation' => null,
            'searched' => false,
        ]);
    }

    public function search(CheckPesananRequest $request): View|RedirectResponse
    {
        $values = $request->validated();
        $bookingCode = strtoupper(trim($values['kode_booking']));

        if (ctype_digit($bookingCode)) {
            $reservationId = (int) $bookingCode;
        } elseif (preg_match('/^LS-(\d+)$/', $bookingCode, $matches)) {
            $reservationId = (int) $matches[1];
        } else {
            $reservationId = 0;
        }

        $reservation = Reservasi::query()
            ->with(['camping', 'pengunjung', 'pembayarans'])
            ->where(function ($query) use ($bookingCode, $reservationId) {
                $query->where('kode_reservasi', $bookingCode);

                if ($reservationId > 0) {
                    $query->orWhereKey($reservationId);
                }
            })
            ->whereHas('pengunjung', fn ($query) => $query->where('no_telepon', $values['no_telepon']))
            ->first();

        if ($reservation) {
            $request->session()->put([
                'authorized_reservation_id' => $reservation->id_reservasi,
                'authorized_phone' => $values['no_telepon'],
            ]);
        }

        return view('orders.check', [
            'reservation' => $reservation,
            'searched' => true,
        ]);
    }
}
