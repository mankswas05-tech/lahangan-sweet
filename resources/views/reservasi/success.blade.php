<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reservasi Berhasil | Lahangan Sweet</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>body{font-family:'DM Sans',sans-serif}</style>
</head>
<body class="min-h-screen bg-[#f5f4ee] text-gray-800">
    @include('partials.public-header')
    <main class="mx-auto max-w-md px-4 py-4 md:py-5">
        <div class="text-center">
            <span class="mx-auto flex h-11 w-11 items-center justify-center rounded-full bg-[#183c32] text-[#c9a96e]">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m5 12 4 4L19 6" />
                </svg>
            </span>
            <h1 class="mt-3 text-xl font-bold text-[#183c32]">Reservasi Berhasil</h1>
            <p class="mt-1.5 text-[11px] text-stone-600">Simpan kode booking ini untuk mengecek status pesanan dan pembayaran.</p>
        </div>

        <section class="mt-4 rounded-2xl bg-[#183c32] p-4 text-white shadow-xl">
            <p class="text-[9px] font-medium uppercase tracking-[.3em] text-[#d9bd82]">Kode booking</p>
            <p class="text-[11px] font-medium tracking-wide text-white">{{ $reservation->kode_booking }}</p>

            <dl class="mt-1.5 text-[11px]">
                <div class="flex items-center justify-between gap-4 border-b border-white/10 py-1.5 text-white/85">
                    <dt>Check-in / Check-out</dt>
                    <dd class="font-bold text-white">{{ $reservation->tanggal_checkin->format('d M Y') }} – {{ $reservation->tanggal_checkout->format('d M Y') }}</dd>
                </div>
                <div class="flex items-center justify-between gap-4 border-b border-white/10 py-1.5 text-white/85">
                    <dt>{{ $reservation->jenis_tenda === 'sewa' ? 'Sewa tenda' : 'Membawa tenda sendiri' }}</dt>
                    <dd class="font-bold text-white">{{ $reservation->jumlah_tenda_sewa }} tenda · {{ $reservation->jumlah_pengunjung }} orang</dd>
                </div>
                <div class="flex items-center justify-between gap-4 border-b border-white/10 py-1.5 text-white/85">
                    <dt>Total biaya</dt>
                    <dd class="font-bold text-white">Rp{{ number_format((float) $reservation->total_biaya, 0, ',', '.') }}</dd>
                </div>
                <div class="flex items-center justify-between gap-4 border-b border-white/10 py-1.5 text-white/85">
                    <dt>Pilihan pembayaran</dt>
                    <dd class="font-bold text-white">{{ $reservation->label_pembayaran_awal }}</dd>
                </div>
                <div class="flex items-center justify-between gap-4 py-1.5 text-white/85">
                    <dt>Bayar sekarang</dt>
                    <dd class="font-bold text-[#d9bd82]">Rp{{ number_format($reservation->jumlah_tagihan_awal, 0, ',', '.') }}</dd>
                </div>
            </dl>

            <p class="mt-2.5 text-[10px] leading-4 text-white/75">Status: <strong class="text-white">{{ $reservation->status_reservasi === 'Menunggu DP' && $reservation->opsi_pembayaran === 'full' ? 'Menunggu Pembayaran' : $reservation->status_reservasi }}</strong>. @if($reservation->status_reservasi === 'Dibatalkan') Reservasi ini telah dibatalkan oleh pengelola.@else Silakan bayar sesuai pilihan pembayaran agar reservasi dapat diproses.@endif</p>
            @if($reservation->status_reservasi === 'Dibatalkan' && $reservation->alasan_pembatalan)
                <p class="mt-2 rounded-lg bg-white/10 p-2 text-[10px] leading-4 text-white"><strong>Alasan pembatalan:</strong> {{ $reservation->alasan_pembatalan }}</p>
            @endif
        </section>

        <section class="mt-3 rounded-xl border border-stone-200 bg-white p-3 text-[10px] leading-4 text-stone-700">
            <h2 class="text-[10px] font-bold text-[#183c32]">Cara pembayaran</h2>
            @if(config('payment.bank_name') && config('payment.account_number') && config('payment.account_holder'))
                <p class="mt-1">Transfer Rp{{ number_format($reservation->jumlah_tagihan_awal, 0, ',', '.') }} ke {{ config('payment.bank_name') }} {{ config('payment.account_number') }} a.n. {{ config('payment.account_holder') }}, lalu unggah bukti transfer. Atau bayar tunai saat tiba.</p>
            @else
                <p class="mt-1">Siapkan pembayaran Rp{{ number_format($reservation->jumlah_tagihan_awal, 0, ',', '.') }}. Informasi rekening belum diatur; silakan hubungi pengelola sebelum transfer.</p>
            @endif
            @if($payment)
                <p class="mt-1 font-semibold text-[#183c32]">Status pembayaran: {{ $payment->status_verifikasi }}</p>
            @else
                <p class="mt-1 font-semibold text-[#183c32]">Status pembayaran: Belum ada bukti transfer.</p>
            @endif
        </section>

        <div class="mt-3 flex flex-wrap items-center justify-center gap-2">
            @if(! $payment || $payment->status_verifikasi === 'Bukti Ditolak')
                <a href="{{ route('reservasi.payment.create', $reservation) }}" class="inline-flex items-center justify-center rounded-full bg-[#c9a96e] px-5 py-2.5 text-center text-[11px] font-bold text-[#183c32] shadow-sm transition hover:bg-[#dfc58e]">Unggah Bukti Transfer</a>
            @endif
            <button type="button" data-open-ticket data-ticket-url="{{ route('camping.ticket', $reservation) }}" data-booking-code="{{ $reservation->kode_booking }}" class="inline-flex items-center justify-center rounded-full border border-[#183c32]/20 bg-white px-5 py-2.5 text-center text-[11px] font-bold text-[#183c32] transition hover:bg-stone-50">Cetak Tiket Reservasi</button>
            <a href="{{ route('orders.check') }}" class="inline-flex items-center justify-center rounded-full bg-[#183c32] px-5 py-2.5 text-center text-[11px] font-bold text-white transition hover:bg-[#10291f]">Cek Status Pesanan</a>
        </div>
    </main>
    @include('reservasi.partials.ticket-modal')
</body>
</html>
