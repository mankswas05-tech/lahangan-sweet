@extends('admin.layouts.app')

@section('title', 'Verifikasi Pembayaran DP')
@section('page-description', 'Periksa bukti transfer dan data pesanan')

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

    <p class="mb-3 text-sm text-stone-500">
        <a href="{{ route('admin.reservasi.index') }}" class="font-semibold text-[#1B382B] underline">Data Reservasi</a>
        <span aria-hidden="true"> / </span>
        <span>{{ $reservasi->kode_booking }}</span>
    </p>
    <h2 class="mb-6 text-2xl font-bold tracking-tight text-[#1B382B]">Verifikasi Pembayaran DP</h2>

    <div class="grid items-start gap-5 xl:grid-cols-2">
        <section class="rounded-2xl border border-stone-200/80 bg-white p-4 shadow-sm sm:p-6">
            <h3 class="font-bold text-[#1B382B]">Bukti transfer dari pelanggan</h3>
            <div class="mt-4 flex min-h-[320px] items-center justify-center overflow-hidden rounded-xl bg-stone-100 p-3 sm:min-h-[420px]">
                @if(! $proofExists)
                    <p class="text-center text-sm text-stone-500">File bukti tidak ditemukan di penyimpanan.</p>
                @elseif(in_array($proofType, ['jpg', 'jpeg', 'png'], true))
                    <img src="{{ $proofUrl }}" alt="Bukti transfer pelanggan" class="max-h-[70vh] max-w-full rounded-lg object-contain">
                @elseif($proofType === 'pdf')
                    <iframe src="{{ $proofUrl }}" title="Pratinjau PDF bukti transfer" class="h-[70vh] w-full rounded-lg bg-white"></iframe>
                @else
                    <p class="text-center text-sm text-stone-500">Format bukti ini tidak dapat ditampilkan di pratinjau.</p>
                @endif
            </div>
            <p class="mt-3 break-all text-xs text-stone-600">
                {{ $proofFilename }} · {{ $proofSize }} · diunggah {{ $proofUploadedAt }}
            </p>
        </section>

        <section class="rounded-2xl border border-stone-200/80 bg-white p-4 shadow-sm sm:p-6">
            <h3 class="font-bold text-[#1B382B]">Data pesanan</h3>
            <dl class="mt-3 divide-y divide-stone-100 text-sm">
                <div class="flex justify-between gap-4 py-2.5"><dt class="text-stone-500">Nama</dt><dd class="text-right font-semibold text-stone-800">{{ $reservasi->pengunjung?->nama ?? '—' }}</dd></div>
                <div class="flex justify-between gap-4 py-2.5"><dt class="text-stone-500">No. HP</dt><dd class="text-right font-semibold text-stone-800">{{ $reservasi->pengunjung?->no_telepon ?? '—' }}</dd></div>
                <div class="flex justify-between gap-4 py-2.5"><dt class="text-stone-500">Paket camping</dt><dd class="text-right font-semibold text-stone-800">{{ $reservasi->camping?->nama_paket ?? '—' }}</dd></div>
                <div class="flex justify-between gap-4 py-2.5"><dt class="text-stone-500">Tanggal</dt><dd class="text-right font-semibold text-stone-800">{{ $reservationDate }}</dd></div>
                <div class="flex justify-between gap-4 py-2.5"><dt class="text-stone-500">Sewa tenda</dt><dd class="text-right font-semibold text-stone-800">{{ $tentSummary }}</dd></div>
                <div class="flex justify-between gap-4 py-2.5"><dt class="text-stone-500">Total biaya</dt><dd class="text-right font-semibold text-stone-800">Rp{{ number_format((float) $reservasi->total_biaya, 0, ',', '.') }}</dd></div>
                <div class="flex justify-between gap-4 py-2.5">
                    <dt class="text-stone-500">{{ $reservasi->label_pembayaran_awal }} yang harus dibayar</dt>
                    <dd class="text-right font-bold text-amber-700">Rp{{ number_format($reservasi->jumlah_tagihan_awal, 0, ',', '.') }}</dd>
                </div>
                <div class="flex justify-between gap-4 py-2.5"><dt class="text-stone-500">Jenis pembayaran</dt><dd class="text-right font-semibold text-stone-800">{{ $payment->jenis_pembayaran }}</dd></div>
                <div class="flex justify-between gap-4 py-2.5"><dt class="text-stone-500">Status bukti</dt><dd class="text-right font-semibold text-stone-800">{{ $payment->status_verifikasi }}</dd></div>
            </dl>

            <p class="mt-3 text-xs leading-5 text-stone-500">Waktu unggah dicatat otomatis oleh sistem. Cocokkan nominal pada foto bukti dengan tagihan di atas.</p>

            @if($canReview)
                <form method="POST" action="{{ route('admin.pembayaran.update', $payment) }}" class="mt-5">
                    @csrf
                    <input type="hidden" name="status_verifikasi" value="Bukti Ditolak">
                    <label for="proof-rejection-reason" class="block text-sm font-semibold text-[#1B382B]">Alasan penolakan (wajib diisi jika ditolak)</label>
                    <textarea id="proof-rejection-reason" name="alasan_penolakan" rows="3" maxlength="1000" required placeholder="Contoh: nominal tidak sesuai" class="mt-2 w-full resize-y rounded-xl border border-stone-200 px-3 py-2 text-sm text-stone-700 outline-none transition placeholder:text-stone-400 focus:border-[#1B382B] focus:ring-2 focus:ring-[#1B382B]/10">{{ old('alasan_penolakan') }}</textarea>
                    @error('alasan_penolakan')
                        <p class="mt-1 text-xs font-medium text-red-700">{{ $message }}</p>
                    @enderror
                    <div class="mt-3 grid gap-3 sm:grid-cols-2">
                        <button type="submit" class="rounded-xl border border-red-300 px-4 py-3 text-sm font-bold text-red-800 transition hover:bg-red-50">Tolak Bukti</button>
                        <button type="submit" form="proof-accept-form" class="rounded-xl bg-[#1B382B] px-4 py-3 text-sm font-bold text-white transition hover:bg-[#294C3A]">Terima dan Konfirmasi DP</button>
                    </div>
                </form>
                <form id="proof-accept-form" method="POST" action="{{ route('admin.pembayaran.update', $payment) }}" class="hidden">
                    @csrf
                    <input type="hidden" name="status_verifikasi" value="Terverifikasi">
                </form>
            @else
                <p class="mt-5 rounded-xl bg-stone-100 p-4 text-sm text-stone-600">
                    Pembayaran ini sudah diproses dengan status <strong>{{ $payment->status_verifikasi }}</strong>.
                    @if($payment->alasan_penolakan)
                        <span class="mt-1 block">Alasan penolakan: {{ $payment->alasan_penolakan }}</span>
                    @endif
                </p>
            @endif

            <p class="mt-3 text-xs leading-5 text-stone-500">Diterima: status menjadi Terkonfirmasi. Ditolak: status Bukti Ditolak, pelanggan diminta unggah ulang.</p>

            <div class="mt-5 flex flex-wrap gap-2 border-t border-stone-100 pt-4">
                <button type="button" data-open-ticket data-ticket-url="{{ route('camping.ticket', $reservasi) }}" data-booking-code="{{ $reservasi->kode_booking }}" class="rounded-lg border border-[#1B382B]/20 px-4 py-2.5 text-sm font-semibold text-[#1B382B] transition hover:bg-[#EAF0EA]">Cetak tiket</button>
                @if($whatsappUrl)
                    <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener noreferrer" class="rounded-lg bg-[#25D366] px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-[#1DA851]">Kirim Tiket WA</a>
                @endif
            </div>
        </section>
    </div>

    @include('reservasi.partials.ticket-modal')
@endsection
