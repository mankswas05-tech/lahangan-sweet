<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Camping;
use App\Models\Pembayaran;
use App\Models\Pengunjung;
use App\Models\Reservasi;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class OverviewController extends Controller
{
    public function dashboard(): View
    {
        $now = now();
        $today = $now->copy()->startOfDay();

        $todayReservations = Reservasi::query()
            ->whereDate('tanggal_checkin', $today->toDateString())
            ->where('status_reservasi', '!=', 'Dibatalkan')
            ->count();

        $currentStays = Reservasi::query()
            ->whereDate('tanggal_checkin', '<=', $today->toDateString())
            ->whereDate('tanggal_checkout', '>', $today->toDateString())
            ->where('status_reservasi', '!=', 'Dibatalkan');

        $guestsStaying = (clone $currentStays)->sum('jumlah_pengunjung');
        $occupiedTents = (clone $currentStays)->sum('jumlah_tenda_sewa');
        $availableTentCapacity = Camping::query()
            ->where('status', 'Aktif')
            ->sum('kapasitas_tenda');
        $occupancyRate = $availableTentCapacity > 0
            ? (int) round($occupiedTents / $availableTentCapacity * 100)
            : 0;

        $monthlyRevenue = Pembayaran::query()
            ->where('status_verifikasi', 'Terverifikasi')
            ->whereBetween('tanggal_pembayaran', [
                $now->copy()->startOfMonth(),
                $now->copy()->endOfMonth(),
            ])
            ->sum('jumlah_bayar');

        $weekStart = $today->copy()->subDays(6);
        $dailyReservationCounts = Reservasi::query()
            ->where('status_reservasi', '!=', 'Dibatalkan')
            ->whereBetween('created_at', [$weekStart, $now->copy()->endOfDay()])
            ->selectRaw('DATE(created_at) as reservation_date, COUNT(*) as total')
            ->groupBy('reservation_date')
            ->pluck('total', 'reservation_date');
        $dayNames = ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'];
        $maxDailyReservations = max(1, (int) $dailyReservationCounts->max());
        $weeklyReservations = collect(range(0, 6))->map(function (int $dayOffset) use (
            $weekStart,
            $dayNames,
            $dailyReservationCounts,
            $maxDailyReservations
        ): array {
            $date = $weekStart->copy()->addDays($dayOffset);
            $value = (int) $dailyReservationCounts->get($date->toDateString(), 0);

            return [
                'day' => $dayNames[$date->dayOfWeek],
                'value' => $value,
                'height' => $value > 0 ? max(8, (int) round($value / $maxDailyReservations * 100)) : 0,
            ];
        });

        $latestReservations = Reservasi::query()
            ->with('pengunjung:id_pengunjung,nama')
            ->latest('created_at')
            ->latest('id_reservasi')
            ->limit(3)
            ->get();

        $monthNames = [
            'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember',
        ];
        $periodLabel = $monthNames[(int) $now->format('n') - 1] . ' ' . $now->format('Y');

        return view('admin.dashboard', compact(
            'todayReservations',
            'guestsStaying',
            'occupancyRate',
            'monthlyRevenue',
            'weeklyReservations',
            'latestReservations',
            'periodLabel',
            'monthNames',
        ));
    }

    public function reservasi(Request $request): View
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'status' => [
                'nullable',
                Rule::in([
                    'Menunggu DP',
                    'Menunggu Pembayaran',
                    'Menunggu Verifikasi',
                    'Terverifikasi',
                    'Bukti Ditolak',
                    'Dibatalkan',
                ]),
            ],
        ]);
        $search = trim($validated['search'] ?? '');
        $selectedStatus = $validated['status'] ?? '';
        $today = now()->toDateString();

        $reservationQuery = Reservasi::query()
            ->with([
                'camping:id_camping,nama_paket',
                'pengunjung:id_pengunjung,nama,no_telepon',
                'pembayarans' => static fn (HasMany $query) => $query->latest('id_pembayaran'),
            ])
            ->when($search !== '', static fn (Builder $query) => $query->where(
                static fn (Builder $query) => $query
                    ->where('kode_reservasi', 'like', '%' . $search . '%')
                    ->orWhereHas('pengunjung', static fn (Builder $query) => $query
                        ->where('nama', 'like', '%' . $search . '%'))
            ))
            ->when($selectedStatus !== '', static function (Builder $query) use ($selectedStatus): void {
                if ($selectedStatus === 'Menunggu Pembayaran') {
                    $query->where('status_reservasi', 'Menunggu DP')
                        ->where('opsi_pembayaran', 'full');

                    return;
                }

                $query->where('status_reservasi', $selectedStatus);

                if ($selectedStatus === 'Menunggu DP') {
                    $query->where('opsi_pembayaran', 'dp_50');
                }
            });

        $reservations = $reservationQuery
            ->latest('id_reservasi')
            ->paginate(15)
            ->withQueryString();

        $currentReservations = Reservasi::query()
            ->whereDate('tanggal_checkin', '<=', $today)
            ->whereDate('tanggal_checkout', '>', $today)
            ->where('status_reservasi', '!=', 'Dibatalkan');

        $occupiedTents = (clone $currentReservations)->sum('jumlah_tenda_sewa');
        $tentCapacity = Camping::query()
            ->where('status', 'Aktif')
            ->sum('kapasitas_tenda');
        $monthNames = [
            'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember',
        ];

        return view('admin.data.reservasi', [
            'reservations' => $reservations,
            'search' => $search,
            'selectedStatus' => $selectedStatus,
            'reservationCount' => Reservasi::query()->count(),
            'waitingDpCount' => Reservasi::query()
                ->where('status_reservasi', 'Menunggu DP')
                ->where('opsi_pembayaran', 'dp_50')
                ->count(),
            'occupiedTents' => $occupiedTents,
            'tentCapacity' => $tentCapacity,
            'verifiedRevenue' => Pembayaran::query()
                ->where('status_verifikasi', 'Terverifikasi')
                ->sum('jumlah_bayar'),
            'monthNames' => $monthNames,
        ]);
    }

    public function pengunjung(Request $request): View
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'status' => [
                'nullable',
                Rule::in([
                    'Menginap',
                    'Selesai',
                    'Terkonfirmasi',
                    'Menunggu DP',
                    'Menunggu Verifikasi',
                    'Bukti Ditolak',
                    'Dibatalkan',
                    'Belum berkunjung',
                ]),
            ],
        ]);
        $search = trim($validated['search'] ?? '');
        $selectedStatus = $validated['status'] ?? '';
        $today = now()->toDateString();
        $currentStay = static fn (Builder $query) => $query
            ->whereDate('tanggal_checkin', '<=', $today)
            ->whereDate('tanggal_checkout', '>', $today)
            ->where('status_reservasi', '!=', 'Dibatalkan');

        $visitorQuery = Pengunjung::query()
            ->with(['latestReservasi', 'latestKunjungan'])
            ->withCount([
                'reservasies as visit_count' => static fn (Builder $query) => $query
                    ->whereDate('tanggal_checkin', '<=', $today)
                    ->where('status_reservasi', '!=', 'Dibatalkan'),
            ])
            ->withExists(['reservasies as is_staying' => $currentStay])
            ->when($search !== '', static fn (Builder $query) => $query->where(
                static fn (Builder $query) => $query
                    ->where('nama', 'like', '%' . $search . '%')
                    ->orWhere('no_telepon', 'like', '%' . $search . '%')
            ));

        if ($selectedStatus === 'Menginap') {
            $visitorQuery->whereHas('reservasies', $currentStay);
        } elseif ($selectedStatus === 'Selesai') {
            $visitorQuery
                ->whereDoesntHave('reservasies', $currentStay)
                ->whereHas('latestReservasi', static fn (Builder $query) => $query
                    ->where('status_reservasi', 'Terverifikasi')
                    ->whereDate('tanggal_checkout', '<=', $today));
        } elseif ($selectedStatus === 'Terkonfirmasi') {
            $visitorQuery
                ->whereDoesntHave('reservasies', $currentStay)
                ->whereHas('latestReservasi', static fn (Builder $query) => $query
                    ->where('status_reservasi', 'Terverifikasi')
                    ->whereDate('tanggal_checkin', '>', $today));
        } elseif ($selectedStatus === 'Dibatalkan') {
            $visitorQuery->whereHas('latestReservasi', static fn (Builder $query) => $query
                ->where('status_reservasi', 'Dibatalkan'));
        } elseif ($selectedStatus === 'Belum berkunjung') {
            $visitorQuery->whereDoesntHave('reservasies');
        } elseif ($selectedStatus !== '') {
            $visitorQuery->whereHas('latestReservasi', static fn (Builder $query) => $query
                ->where('status_reservasi', $selectedStatus));
        }

        $visitors = $visitorQuery
            ->latest('id_pengunjung')
            ->paginate(15)
            ->withQueryString();

        $totalVisitors = Pengunjung::query()->count();
        $currentlyStaying = Pengunjung::query()->whereHas('reservasies', $currentStay)->count();
        $returningVisitors = Pengunjung::query()
            ->whereHas(
                'reservasies',
                static fn (Builder $query) => $query
                    ->whereDate('tanggal_checkin', '<=', $today)
                    ->where('status_reservasi', '!=', 'Dibatalkan'),
                '>=',
                2
            )
            ->count();
        $monthNames = [
            'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember',
        ];

        return view('admin.data.pengunjung', compact(
            'visitors',
            'totalVisitors',
            'currentlyStaying',
            'returningVisitors',
            'search',
            'selectedStatus',
            'today',
            'monthNames',
        ));
    }

    public function laporan(Request $request): View
    {
        $validated = $request->validate([
            'month' => ['nullable', 'date_format:Y-m'],
        ]);
        $selectedMonth = $validated['month'] ?? now()->format('Y-m');
        $monthStart = Carbon::createFromFormat('Y-m', $selectedMonth)->startOfMonth();
        $monthEnd = $monthStart->copy()->endOfMonth();

        $reservationsForMonth = Reservasi::query()
            ->whereBetween('created_at', [$monthStart, $monthEnd]);

        $monthNames = [
            'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember',
        ];

        return view('admin.data.laporan', [
            'selectedMonth' => $selectedMonth,
            'periodLabel' => $monthNames[(int) $monthStart->format('n') - 1] . ' ' . $monthStart->format('Y'),
            'monthNames' => $monthNames,
            'totalReservasi' => (clone $reservationsForMonth)->count(),
            'reservasiTerkonfirmasi' => (clone $reservationsForMonth)
                ->where('status_reservasi', 'Terverifikasi')
                ->count(),
            'reservasiDibatalkan' => (clone $reservationsForMonth)
                ->where('status_reservasi', 'Dibatalkan')
                ->count(),
            'pendapatan' => Pembayaran::query()
                ->where('status_verifikasi', 'Terverifikasi')
                ->whereBetween('tanggal_pembayaran', [$monthStart, $monthEnd])
                ->sum('jumlah_bayar'),
            'reservations' => (clone $reservationsForMonth)
                ->with('pengunjung:id_pengunjung,nama')
                ->latest('created_at')
                ->latest('id_reservasi')
                ->paginate(15)
                ->withQueryString(),
        ]);
    }

    public function downloadLaporan(Request $request): Response
    {
        $validated = $request->validate([
            'month' => ['nullable', 'date_format:Y-m'],
        ]);
        $selectedMonth = $validated['month'] ?? now()->format('Y-m');
        $monthStart = Carbon::createFromFormat('Y-m', $selectedMonth)->startOfMonth();
        $monthEnd = $monthStart->copy()->endOfMonth();
        $reservationsForMonth = Reservasi::query()
            ->whereBetween('created_at', [$monthStart, $monthEnd]);
        $monthNames = [
            'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember',
        ];
        $periodLabel = $monthNames[(int) $monthStart->format('n') - 1] . ' ' . $monthStart->format('Y');
        $reservations = (clone $reservationsForMonth)
            ->with('pengunjung:id_pengunjung,nama')
            ->latest('created_at')
            ->latest('id_reservasi')
            ->get();

        return Pdf::loadView('admin.data.laporan-pdf', [
            'selectedMonth' => $selectedMonth,
            'periodLabel' => $periodLabel,
            'monthNames' => $monthNames,
            'totalReservasi' => (clone $reservationsForMonth)->count(),
            'reservasiTerkonfirmasi' => (clone $reservationsForMonth)
                ->where('status_reservasi', 'Terverifikasi')
                ->count(),
            'reservasiDibatalkan' => (clone $reservationsForMonth)
                ->where('status_reservasi', 'Dibatalkan')
                ->count(),
            'pendapatan' => Pembayaran::query()
                ->where('status_verifikasi', 'Terverifikasi')
                ->whereBetween('tanggal_pembayaran', [$monthStart, $monthEnd])
                ->sum('jumlah_bayar'),
            'reservations' => $reservations,
            'generatedAt' => now(),
        ])
            ->setPaper('a4', 'landscape')
            ->download('laporan-reservasi-' . $selectedMonth . '.pdf');
    }
}
