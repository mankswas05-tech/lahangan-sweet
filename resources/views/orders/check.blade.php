<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cek Pesanan | Lahangan Sweet</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>body{font-family:'DM Sans',sans-serif}</style>
</head>
<body class="min-h-screen bg-[#f5f4ee] text-gray-800">
    @include('partials.public-header')
    <main class="mx-auto max-w-5xl px-4 py-4 md:px-6 md:py-5">
        <div class="mx-auto w-full max-w-sm">
            @if(session('notice'))
                <div class="mb-3 rounded-xl border border-amber-200 bg-amber-50 p-3 text-xs text-amber-950 shadow-sm" role="status">{{ session('notice') }}</div>
            @endif
            @if($errors->any())
                <div class="mb-3 rounded-xl border border-red-200 bg-red-50 p-3 text-red-900 shadow-sm" role="alert">
                    <p class="text-xs font-bold">Data belum dapat diperiksa.</p>
                    <div class="mt-1 space-y-0.5 text-[11px]">@foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>
                </div>
            @endif

            <div class="text-center">
                <p class="text-[9px] font-medium uppercase tracking-[.3em] text-[#b8924f]">Status Pesanan</p>
                <h1 class="mt-1.5 text-xl font-bold leading-tight text-[#183c32]">Cek Status</h1>
            </div>

            <section class="mt-3 rounded-2xl bg-white p-4 shadow-sm">
                <form method="POST" action="{{ route('orders.search') }}" class="grid gap-3">
                    @csrf
                    <label class="text-[10px] font-bold leading-3 text-[#183c32]">Kode booking
                        <input name="kode_booking" value="{{ old('kode_booking') }}" placeholder="LS-1A2B3C" required aria-invalid="{{ $errors->has('kode_booking') ? 'true' : 'false' }}" class="mt-1 w-full rounded-xl border {{ $errors->has('kode_booking') ? 'border-red-500 ring-2 ring-red-100' : 'border-stone-200' }} px-3 py-2 text-[11px] font-normal text-stone-700 outline-none transition placeholder:text-stone-400 focus:border-[#183c32] focus:ring-2 focus:ring-[#183c32]/10">
                        @error('kode_booking')<span class="mt-0.5 block text-[10px] font-normal text-red-700">{{ $message }}</span>@enderror
                    </label>
                    <label class="text-[10px] font-bold leading-3 text-[#183c32]">No. HP saat memesan
                        <input name="no_telepon" value="{{ old('no_telepon') }}" placeholder="08xxxxxxxxxx" inputmode="tel" required aria-invalid="{{ $errors->has('no_telepon') ? 'true' : 'false' }}" class="mt-1 w-full rounded-xl border {{ $errors->has('no_telepon') ? 'border-red-500 ring-2 ring-red-100' : 'border-stone-200' }} px-3 py-2 text-[11px] font-normal text-stone-700 outline-none transition placeholder:text-stone-400 focus:border-[#183c32] focus:ring-2 focus:ring-[#183c32]/10">
                        @error('no_telepon')<span class="mt-0.5 block text-[10px] font-normal text-red-700">{{ $message }}</span>@enderror
                    </label>
                    <button class="mt-0.5 w-full rounded-full bg-[#183c32] px-6 py-2.5 text-[11px] font-bold text-white transition hover:bg-[#10291f]">Cek Status</button>
                </form>
            </section>

            @if($searched && ! $reservation)
                <div class="mt-3 flex items-center gap-3 rounded-2xl border border-red-200 bg-red-50 p-3 text-left text-red-900 shadow-sm" role="alert">
                    <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-red-100 text-xs font-bold text-red-800">!</span>
                    <div>
                        <p class="text-xs font-bold">Pesanan tidak ditemukan</p>
                        <p class="text-[11px] leading-4">Pastikan kode booking dan nomor WhatsApp sesuai dengan data reservasi.</p>
                    </div>
                </div>
            @endif

            @if($reservation)
                @php
                    $latestPayment = $reservation->pembayarans->sortByDesc('id_pembayaran')->first();
                    $canUpload = in_array($reservation->status_reservasi, ['Menunggu DP', 'Bukti Ditolak'], true)
                        && (! $latestPayment || $latestPayment->status_verifikasi === 'Bukti Ditolak');
                    $reservationStatusLabel = $reservation->status_reservasi === 'Menunggu DP' && $reservation->opsi_pembayaran === 'full'
                        ? 'Menunggu Pembayaran'
                        : $reservation->status_reservasi;
                @endphp
                <section class="mt-3 rounded-2xl bg-[#183c32] p-4 text-white shadow-xl">
                    <div class="flex items-center justify-between gap-3">
                        <p class="text-sm font-bold tracking-wide text-white">{{ $reservation->kode_booking }}</p>
                        <span class="rounded-full border px-2.5 py-0.5 text-[8px] font-semibold uppercase tracking-wide {{ $reservation->status_reservasi === 'Dibatalkan' || $reservation->status_reservasi === 'Bukti Ditolak' ? 'border-red-300 text-red-200' : ($reservation->status_reservasi === 'Selesai' || $reservation->status_reservasi === 'Terverifikasi' ? 'border-emerald-300 text-emerald-200' : ($reservation->status_reservasi === 'Menunggu Verifikasi' ? 'border-sky-300 text-sky-200' : 'border-[#c9a96e] text-[#d9bd82]')) }}">{{ $reservationStatusLabel }}</span>
                    </div>
                    <div class="mt-3 space-y-1.5 text-[10px] leading-4 text-white/80">
                        <p>Check-in {{ $reservation->tanggal_checkin->format('d M Y') }} · Check-out {{ $reservation->tanggal_checkout->format('d M Y') }}</p>
                        <p>{{ $reservation->jumlah_tenda_sewa }} tenda · {{ $reservation->jumlah_pengunjung }} orang</p>
                        <p>Total Rp{{ number_format((float) $reservation->total_biaya, 0, ',', '.') }} · {{ $reservation->label_pembayaran_awal }} Rp{{ number_format($reservation->jumlah_tagihan_awal, 0, ',', '.') }}</p>
                        <p>Pembayaran: {{ $latestPayment?->status_verifikasi ?? 'Belum ada bukti transfer' }}</p>
                        @if($latestPayment?->status_verifikasi === 'Bukti Ditolak' && $latestPayment->alasan_penolakan)
                            <p><strong>Alasan penolakan bukti:</strong> {{ $latestPayment->alasan_penolakan }}</p>
                        @endif
                        @if($reservation->status_reservasi === 'Dibatalkan' && $reservation->alasan_pembatalan)
                            <p class="rounded-lg bg-white/10 p-2 text-white"><strong>Alasan pembatalan:</strong> {{ $reservation->alasan_pembatalan }}</p>
                        @endif
                    </div>
                    @if($canUpload)
                        <a href="{{ route('reservasi.payment.create', $reservation) }}" class="mt-3 inline-flex items-center justify-center rounded-full bg-[#c9a96e] px-4 py-1.5 text-center text-[10px] font-bold text-[#183c32] transition hover:bg-[#dfc58e]">Unggah Bukti Transfer</a>
                    @endif
                    <button type="button" data-open-ticket data-ticket-url="{{ route('camping.ticket', $reservation) }}" data-booking-code="{{ $reservation->kode_booking }}" class="mt-3 inline-flex items-center justify-center rounded-full border border-white/30 px-4 py-1.5 text-center text-[10px] font-bold text-white transition hover:bg-white/10">Cetak Tiket</button>
                </section>
            @endif
        </div>
    </main>
    @if($reservation)
        @include('reservasi.partials.ticket-modal')
    @endif
</body>
</html>
