<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreReservasiRequest;
use App\Models\Camping;
use App\Models\Pengunjung;
use App\Models\Reservasi;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ReservasiController extends Controller
{
    public function create(): View
    {
        $campingOptions = Camping::query()
            ->where('status', 'Aktif')
            ->orderBy('nama_paket')
            ->get();

        return view('reservasi.create', compact('campingOptions'));
    }

    public function store(StoreReservasiRequest $request): RedirectResponse
    {
        $values = $request->validated();
        $checkin = Carbon::parse($values['tanggal_checkin'])->startOfDay();
        $checkout = Carbon::parse($values['tanggal_checkout'])->startOfDay();
        $nights = (int) $checkin->diffInDays($checkout, false);

        $reservation = DB::transaction(function () use ($values, $checkin, $checkout, $nights) {
            $camping = Camping::query()
                ->whereKey($values['id_camping'])
                ->where('status', 'Aktif')
                ->lockForUpdate()
                ->firstOrFail();

            $tentCount = (int) $values['jumlah_tenda_sewa'];
            $peopleCount = (int) $values['jumlah_pengunjung'];

            if ($tentCount > $camping->kapasitas_tenda) {
                throw ValidationException::withMessages([
                    'jumlah_tenda_sewa' => 'Jumlah tenda melebihi kapasitas area camping.',
                ]);
            }

            if ($values['jenis_tenda'] === 'sewa'
                && $peopleCount > $tentCount * Camping::RENTAL_TENT_CAPACITY) {
                throw ValidationException::withMessages([
                    'jumlah_pengunjung' => 'Sewa tenda maksimal '.Camping::RENTAL_TENT_CAPACITY.' orang per tenda.',
                ]);
            }

            $overlappingReservations = Reservasi::query()
                ->where('id_camping', $camping->id_camping)
                ->where('status_reservasi', '!=', 'Dibatalkan')
                ->where('tanggal_checkin', '<', $checkout->toDateString())
                ->where('tanggal_checkout', '>', $checkin->toDateString())
                ->get(['tanggal_checkin', 'tanggal_checkout', 'jumlah_tenda_sewa']);

            $tentEvents = [];

            foreach ($overlappingReservations as $existingReservation) {
                $start = max($checkin->toDateString(), $existingReservation->tanggal_checkin->toDateString());
                $end = min($checkout->toDateString(), $existingReservation->tanggal_checkout->toDateString());
                $tentCountForReservation = (int) $existingReservation->jumlah_tenda_sewa;

                $tentEvents[$start] = ($tentEvents[$start] ?? 0) + $tentCountForReservation;
                $tentEvents[$end] = ($tentEvents[$end] ?? 0) - $tentCountForReservation;
            }

            ksort($tentEvents);
            $occupiedTents = 0;
            $maximumOccupiedTents = 0;

            foreach ($tentEvents as $tentChange) {
                $occupiedTents += $tentChange;
                $maximumOccupiedTents = max($maximumOccupiedTents, $occupiedTents);
            }

            if ($maximumOccupiedTents + $tentCount > $camping->kapasitas_tenda) {
                throw ValidationException::withMessages([
                    'jumlah_tenda_sewa' => 'Kapasitas tenda pada tanggal tersebut sudah tidak mencukupi.',
                ]);
            }

            $emailVisitor = Pengunjung::query()
                ->where('email', $values['email'])
                ->lockForUpdate()
                ->first();
            $phoneVisitor = Pengunjung::query()
                ->where('no_telepon', $values['no_telepon'])
                ->lockForUpdate()
                ->first();

            if ($emailVisitor && $phoneVisitor && (int) $emailVisitor->id_pengunjung !== (int) $phoneVisitor->id_pengunjung) {
                throw ValidationException::withMessages([
                    'email' => 'Email dan nomor WhatsApp terdaftar pada akun pengunjung yang berbeda.',
                ]);
            }

            $visitor = $emailVisitor ?? $phoneVisitor;

            if ($visitor && (
                strtolower(trim($visitor->email)) !== $values['email']
                || preg_replace('/\D+/', '', $visitor->no_telepon) !== $values['no_telepon']
            )) {
                throw ValidationException::withMessages([
                    'email' => 'Email dan nomor WhatsApp harus cocok dengan data pengunjung yang sudah terdaftar.',
                ]);
            }

            if (! $visitor) {
                $visitor = Pengunjung::query()->firstOrCreate(
                    ['email' => $values['email']],
                    [
                        'nama' => $values['nama'],
                        'no_telepon' => $values['no_telepon'],
                    ]
                );
            }

            $nightlyCost = $values['jenis_tenda'] === 'sewa'
                ? (float) $camping->tarif_sewa_tenda * $tentCount
                : (float) $camping->tarif * $peopleCount;
            $total = round($nightlyCost * $nights, 2);

            if ($total > 99999999.99) {
                throw ValidationException::withMessages([
                    'tanggal_checkout' => 'Rentang atau jumlah reservasi terlalu besar untuk diproses.',
                ]);
            }

            $reservation = Reservasi::query()->create([
                'id_pengunjung' => $visitor->id_pengunjung,
                'id_camping' => $camping->id_camping,
                'tanggal_checkin' => $checkin->toDateString(),
                'tanggal_checkout' => $checkout->toDateString(),
                'jenis_tenda' => $values['jenis_tenda'],
                'opsi_pembayaran' => $values['opsi_pembayaran'],
                'jumlah_tenda_sewa' => $tentCount,
                'jumlah_pengunjung' => $peopleCount,
                'status_reservasi' => 'Menunggu DP',
                'total_biaya' => $total,
            ]);

            $reservation->update([
                'kode_reservasi' => 'LS-'.str_pad((string) $reservation->id_reservasi, 6, '0', STR_PAD_LEFT),
            ]);

            return $reservation;
        });

        $request->session()->put([
            'authorized_reservation_id' => $reservation->id_reservasi,
            'authorized_phone' => $values['no_telepon'],
        ]);

        return redirect()->route('camping.success', $reservation);
    }

    public function success(int $id): View|RedirectResponse
    {
        if ((int) session('authorized_reservation_id') !== $id) {
            return redirect()->route('orders.check')
                ->with('notice', 'Silakan cek pesanan menggunakan kode booking dan nomor WhatsApp.');
        }

        $reservation = Reservasi::query()
            ->with(['camping', 'pengunjung', 'pembayarans'])
            ->findOrFail($id);

        if (! hash_equals($reservation->pengunjung->no_telepon, (string) session('authorized_phone', ''))) {
            return redirect()->route('orders.check')
                ->with('notice', 'Silakan cek pesanan menggunakan kode booking dan nomor WhatsApp.');
        }

        $payment = $reservation->pembayarans()->latest('id_pembayaran')->first();

        return view('reservasi.success', compact('reservation', 'payment'));
    }

    public function ticket(Request $request, int $id): View|RedirectResponse
    {
        $isAdmin = Auth::guard('admin')->check();
        $hasSignedAccess = $request->hasValidSignature();

        if (! $isAdmin && ! $hasSignedAccess && (int) session('authorized_reservation_id') !== $id) {
            return redirect()->route('orders.check')
                ->with('notice', 'Silakan cek pesanan menggunakan kode booking dan nomor WhatsApp.');
        }

        $reservation = Reservasi::query()
            ->with(['camping', 'pengunjung'])
            ->findOrFail($id);

        if (! $isAdmin && ! $hasSignedAccess && ! hash_equals($reservation->pengunjung->no_telepon, (string) session('authorized_phone', ''))) {
            return redirect()->route('orders.check')
                ->with('notice', 'Silakan cek pesanan menggunakan kode booking dan nomor WhatsApp.');
        }

        $payment = $reservation->pembayarans()->latest('id_pembayaran')->first();

        return view('reservasi.ticket', compact('reservation', 'payment'));
    }
}
