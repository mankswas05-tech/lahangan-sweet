@extends('admin.layouts.app')

@section('title', 'Data Reservasi')
@section('page-description', 'Kelola reservasi dan kapasitas camping')

@section('content')
    @if(session('success'))
        <div class="mb-5 rounded-xl border border-green-200 bg-green-50 p-4 text-sm font-medium text-green-900">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="mb-5 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-900">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <article class="rounded-2xl border border-stone-200/80 bg-white p-5 shadow-sm sm:p-6">
            <p class="text-sm font-medium text-stone-500">Reservasi</p>
            <p class="mt-3 text-3xl font-bold tracking-tight text-[#1B382B]">{{ number_format($reservationCount, 0, ',', '.') }}</p>
            <p class="mt-1 text-xs text-stone-400">Semua reservasi</p>
        </article>
        <article class="rounded-2xl border border-stone-200/80 bg-white p-5 shadow-sm sm:p-6">
            <p class="text-sm font-medium text-stone-500">Menunggu DP</p>
            <p class="mt-3 text-3xl font-bold tracking-tight text-[#1B382B]">{{ number_format($waitingDpCount, 0, ',', '.') }}</p>
            <p class="mt-1 text-xs text-stone-400">Menunggu pembayaran awal</p>
        </article>
        <article class="rounded-2xl border border-stone-200/80 bg-white p-5 shadow-sm sm:p-6">
            <p class="text-sm font-medium text-stone-500">Tenda terpakai hari ini</p>
            <p class="mt-3 text-3xl font-bold tracking-tight text-[#1B382B]">{{ number_format($occupiedTents, 0, ',', '.') }}<span class="text-xl font-semibold text-stone-400"> / {{ number_format($tentCapacity, 0, ',', '.') }}</span></p>
            <p class="mt-1 text-xs text-stone-400">Dari kapasitas paket aktif</p>
        </article>
        <article class="rounded-2xl border border-stone-200/80 bg-white p-5 shadow-sm sm:p-6">
            <p class="text-sm font-medium text-stone-500">Pendapatan</p>
            <p class="mt-3 whitespace-nowrap text-2xl font-bold tracking-tight text-[#1B382B] sm:text-3xl">Rp{{ number_format((float) $verifiedRevenue, 0, ',', '.') }}</p>
            <p class="mt-1 text-xs text-stone-400">Pembayaran terverifikasi</p>
        </article>
    </div>

    <section class="mt-6 overflow-hidden rounded-2xl border border-stone-200/80 bg-white shadow-sm">
        <form method="GET" action="{{ route('admin.reservasi.index') }}" class="grid gap-3 border-b border-stone-100 p-5 sm:grid-cols-[minmax(0,1fr)_220px_auto] sm:items-end sm:px-6">
            <div>
                <label for="reservation-search" class="mb-1.5 block text-sm font-semibold text-[#1B382B]">Pencarian</label>
                <input id="reservation-search" type="search" name="search" value="{{ $search }}" placeholder="Cari kode atau nama" class="w-full rounded-xl border border-stone-200 bg-white px-4 py-3 text-sm text-stone-700 outline-none transition placeholder:text-stone-400 focus:border-[#1B382B] focus:ring-2 focus:ring-[#1B382B]/10">
            </div>
            <div>
                <label for="reservation-status" class="mb-1.5 block text-sm font-semibold text-[#1B382B]">Status</label>
                <select id="reservation-status" name="status" class="w-full rounded-xl border border-stone-200 bg-white px-4 py-3 text-sm text-stone-700 outline-none transition focus:border-[#1B382B] focus:ring-2 focus:ring-[#1B382B]/10">
                    <option value="">Semua status</option>
                    @foreach(['Menunggu DP', 'Menunggu Pembayaran', 'Menunggu Verifikasi', 'Terverifikasi', 'Bukti Ditolak', 'Dibatalkan'] as $status)
                        <option value="{{ $status }}" @selected($selectedStatus === $status)>{{ $status === 'Terverifikasi' ? 'Terkonfirmasi' : $status }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#1B382B] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#294C3A] focus:outline-none focus:ring-2 focus:ring-[#1B382B]/30">
                <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/></svg>
                Cari
            </button>
        </form>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[1050px] text-left text-sm">
                <thead class="border-b border-stone-100 bg-[#FBFBF9] text-xs uppercase tracking-wide text-stone-500">
                    <tr>
                        <th scope="col" class="px-5 py-4 font-semibold sm:px-6">Kode / Nama</th>
                        <th scope="col" class="px-4 py-4 font-semibold">Tanggal</th>
                        <th scope="col" class="px-4 py-4 font-semibold">Tenda</th>
                        <th scope="col" class="px-4 py-4 font-semibold">Total / DP</th>
                        <th scope="col" class="px-4 py-4 font-semibold">Status</th>
                        <th scope="col" class="px-5 py-4 font-semibold sm:px-6">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    @forelse($reservations as $reservation)
                        @php
                            $checkinMonth = $monthNames[(int) $reservation->tanggal_checkin->format('n') - 1];
                            $checkoutMonth = $monthNames[(int) $reservation->tanggal_checkout->format('n') - 1];
                            $latestPayment = $reservation->pembayarans->first();
                            $statusLabel = match (true) {
                                $reservation->status_reservasi === 'Terverifikasi' => 'TERKONFIRMASI',
                                $reservation->status_reservasi === 'Menunggu DP' && $reservation->opsi_pembayaran === 'full' => 'MENUNGGU PEMBAYARAN',
                                default => strtoupper($reservation->status_reservasi),
                            };
                        @endphp
                        <tr class="transition hover:bg-[#FBFBF9]">
                            <td class="px-5 py-4 sm:px-6">
                                <span class="block whitespace-nowrap font-bold text-[#1B382B]">{{ $reservation->kode_booking }}</span>
                                <span class="mt-1 block whitespace-nowrap text-stone-500">{{ $reservation->pengunjung?->nama ?? '—' }}</span>
                            </td>
                            <td class="whitespace-nowrap px-4 py-4 text-stone-600">
                                @if($checkinMonth === $checkoutMonth)
                                    {{ $reservation->tanggal_checkin->format('d') }} – {{ $reservation->tanggal_checkout->format('d') }} {{ $checkoutMonth }}
                                @else
                                    {{ $reservation->tanggal_checkin->format('d') }} {{ $checkinMonth }} – {{ $reservation->tanggal_checkout->format('d') }} {{ $checkoutMonth }}
                                @endif
                            </td>
                            <td class="whitespace-nowrap px-4 py-4 text-stone-600">
                                <span class="block font-medium text-stone-700">{{ $reservation->jenis_tenda === 'sewa' ? $reservation->jumlah_tenda_sewa . ' sewa' : 'Tenda sendiri' }}</span>
                                <span class="mt-1 block text-xs text-stone-500">{{ $reservation->jumlah_pengunjung }} orang</span>
                            </td>
                            <td class="whitespace-nowrap px-4 py-4">
                                <span class="block font-semibold text-stone-700">Rp{{ number_format((float) $reservation->total_biaya, 0, ',', '.') }}</span>
                                <span class="mt-1 block text-xs text-stone-500">{{ $reservation->label_pembayaran_awal }} Rp{{ number_format($reservation->jumlah_tagihan_awal, 0, ',', '.') }}</span>
                            </td>
                            <td class="whitespace-nowrap px-4 py-4">
                                <span @class([
                                    'inline-flex rounded-full px-2.5 py-1 text-[11px] font-bold tracking-wide',
                                    'bg-amber-50 text-amber-700' => in_array($reservation->status_reservasi, ['Menunggu DP', 'Menunggu Verifikasi'], true),
                                    'bg-[#EAF0EA] text-[#31553F]' => $reservation->status_reservasi === 'Terverifikasi',
                                    'bg-red-50 text-red-700' => in_array($reservation->status_reservasi, ['Bukti Ditolak', 'Dibatalkan'], true),
                                ])>{{ $statusLabel }}</span>
                                @if($reservation->status_reservasi === 'Dibatalkan' && $reservation->alasan_pembatalan)
                                    <span class="mt-1 block max-w-xs whitespace-normal text-xs text-red-700">Alasan: {{ $reservation->alasan_pembatalan }}</span>
                                @endif
                            </td>
                            <td class="px-5 py-4 sm:px-6">
                                <div class="flex min-w-[190px] flex-wrap gap-2">
                                    @if($latestPayment?->bukti_transfer)
                                        <a
                                            href="{{ route('admin.reservasi.proof', $reservation) }}"
                                            class="inline-flex items-center rounded-lg border border-[#1B382B]/20 px-3 py-2 text-xs font-semibold text-[#1B382B] transition hover:bg-[#EAF0EA] focus:outline-none focus:ring-2 focus:ring-[#1B382B] focus:ring-offset-2"
                                        >Lihat Bukti</a>
                                    @else
                                        <button type="button" disabled title="Belum ada bukti pembayaran" class="inline-flex cursor-not-allowed items-center rounded-lg border border-stone-200 px-3 py-2 text-xs font-semibold text-stone-400">Lihat Bukti</button>
                                    @endif
                                    @if($reservation->status_reservasi !== 'Dibatalkan')
                                        <button type="button" data-reservation-action="cancel" data-cancel-url="{{ route('admin.reservasi.cancel', $reservation) }}" data-booking-code="{{ $reservation->kode_booking }}" class="inline-flex items-center rounded-lg border border-red-200 px-3 py-2 text-xs font-semibold text-red-700 transition hover:bg-red-50">Batalkan</button>
                                    @else
                                        <button type="button" disabled title="Reservasi sudah dibatalkan" class="inline-flex cursor-not-allowed items-center rounded-lg border border-stone-200 px-3 py-2 text-xs font-semibold text-stone-400">Batalkan</button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-12 text-center text-stone-500">
                                @if($search !== '' || $selectedStatus !== '')
                                    Tidak ada reservasi yang cocok dengan pencarian atau status.
                                @else
                                    Belum ada reservasi.
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($reservations->hasPages())
            <div class="border-t border-stone-100 px-5 py-4 sm:px-6">{{ $reservations->links() }}</div>
        @endif
    </section>

    @include('reservasi.partials.ticket-modal')

    <dialog id="reservation-cancel-dialog" aria-labelledby="reservation-cancel-title" class="m-auto w-[min(94vw,520px)] max-w-none rounded-2xl bg-white p-0 text-stone-800 shadow-2xl backdrop:bg-black/70">
        <form id="reservation-cancel-form" method="POST" class="p-5 sm:p-6">
            @csrf
            <div class="flex items-start justify-between gap-4">
                <div>
                    <h2 id="reservation-cancel-title" class="text-lg font-bold text-[#1B382B]">Batalkan reservasi</h2>
                    <p class="mt-1 text-sm text-stone-500">Kode booking: <span data-cancel-booking-code class="font-semibold text-stone-700"></span></p>
                </div>
                <button type="button" data-close-reservation-cancel aria-label="Tutup form pembatalan" class="rounded-lg px-3 py-1 text-2xl leading-none text-stone-500 hover:bg-stone-100">&times;</button>
            </div>
            <label for="cancellation-reason" class="mt-5 block text-sm font-semibold text-[#1B382B]">Alasan pembatalan</label>
            <textarea id="cancellation-reason" name="alasan_pembatalan" rows="4" maxlength="1000" required placeholder="Contoh: Bukti DP tidak sesuai dengan nominal reservasi." class="mt-2 w-full resize-y rounded-xl border border-stone-200 px-4 py-3 text-sm text-stone-700 outline-none transition placeholder:text-stone-400 focus:border-[#1B382B] focus:ring-2 focus:ring-[#1B382B]/10"></textarea>
            <p class="mt-1 text-xs text-stone-500">Alasan ini akan disimpan dan dapat dilihat pengunjung.</p>
            <div class="mt-5 flex justify-end gap-3">
                <button type="button" data-close-reservation-cancel class="rounded-lg border border-stone-200 px-4 py-2 text-sm font-semibold text-stone-700 hover:bg-stone-50">Kembali</button>
                <button type="submit" class="rounded-lg bg-red-700 px-4 py-2 text-sm font-semibold text-white transition hover:bg-red-800">Batalkan reservasi</button>
            </div>
        </form>
    </dialog>

    <script>
        (() => {
            const dialog = document.getElementById('reservation-cancel-dialog');
            const form = document.getElementById('reservation-cancel-form');
            const reason = document.getElementById('cancellation-reason');
            const bookingCode = dialog.querySelector('[data-cancel-booking-code]');

            document.querySelectorAll('[data-reservation-action="cancel"]').forEach((button) => {
                button.addEventListener('click', () => {
                    form.action = button.dataset.cancelUrl;
                    bookingCode.textContent = button.dataset.bookingCode;
                    reason.value = '';
                    dialog.showModal();
                    reason.focus();
                });
            });

            dialog.querySelectorAll('[data-close-reservation-cancel]').forEach((button) => {
                button.addEventListener('click', () => dialog.close());
            });
            dialog.addEventListener('click', (event) => {
                if (event.target === dialog) {
                    dialog.close();
                }
            });
        })();
    </script>
@endsection
