@extends('admin.layouts.app')

@section('title', 'Verifikasi Pembayaran')

@section('content')
    @if(session('success'))
        <div class="mb-5 rounded-xl bg-green-100 p-4 text-green-900">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="mb-5 rounded-xl bg-red-100 p-4 text-red-900">
            @foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach
        </div>
    @endif

    <div class="overflow-x-auto rounded-xl bg-white shadow-sm">
        <table class="w-full min-w-[900px] text-left text-sm">
            <thead class="bg-green-50 text-green-950">
                <tr>
                    <th class="px-5 py-4">Kode booking</th>
                    <th class="px-5 py-4">Pengunjung</th>
                    <th class="px-5 py-4">Jenis / Nominal</th>
                    <th class="px-5 py-4">Status</th>
                    <th class="px-5 py-4">Bukti</th>
                    <th class="px-5 py-4">Tindakan</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-stone-100">
                @forelse($payments as $payment)
                    <tr>
                        <td class="px-5 py-4">
                            <strong>{{ $payment->reservasi->kode_booking }}</strong>
                            <span class="mt-1 block text-stone-500">{{ $payment->reservasi->camping->nama_paket }}</span>
                        </td>
                        <td class="px-5 py-4">
                            {{ $payment->reservasi->pengunjung->nama }}
                            <span class="mt-1 block text-stone-500">{{ $payment->reservasi->pengunjung->no_telepon }}</span>
                        </td>
                        <td class="px-5 py-4">
                            {{ $payment->jenis_pembayaran }}
                            <span class="mt-1 block text-stone-500">Rp{{ number_format((float) $payment->jumlah_bayar, 0, ',', '.') }}</span>
                        </td>
                        <td class="px-5 py-4">
                            {{ $payment->status_verifikasi }}
                            @if($payment->alasan_penolakan)
                                <span class="mt-1 block text-xs text-red-700">Alasan: {{ $payment->alasan_penolakan }}</span>
                            @endif
                        </td>
                        <td class="px-5 py-4">
                            <button
                                type="button"
                                data-payment-proof
                                data-proof-url="{{ asset('storage/' . $payment->bukti_transfer) }}"
                                data-proof-type="{{ strtolower(pathinfo($payment->bukti_transfer, PATHINFO_EXTENSION)) }}"
                                data-booking-code="{{ $payment->reservasi->kode_booking }}"
                                class="font-semibold text-green-800 underline hover:text-green-950 focus:outline-none focus:ring-2 focus:ring-green-700 focus:ring-offset-2"
                            >Lihat bukti</button>
                            <span class="mt-1 block text-xs text-stone-500">{{ $payment->tanggal_pembayaran->format('d M Y H:i') }}</span>
                        </td>
                        <td class="px-5 py-4">
                            @if($payment->status_verifikasi === 'Menunggu Verifikasi')
                                <div class="flex flex-wrap gap-2">
                                    <form method="POST" action="{{ route('admin.pembayaran.update', $payment) }}">
                                        @csrf
                                        <input type="hidden" name="status_verifikasi" value="Terverifikasi">
                                        <button class="rounded-lg bg-green-800 px-3 py-2 font-semibold text-white hover:bg-green-900">Verifikasi</button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.pembayaran.update', $payment) }}">
                                        @csrf
                                        <input type="hidden" name="status_verifikasi" value="Bukti Ditolak">
                                        <label class="sr-only" for="rejection-reason-{{ $payment->id_pembayaran }}">Alasan penolakan</label>
                                        <textarea id="rejection-reason-{{ $payment->id_pembayaran }}" name="alasan_penolakan" required rows="2" maxlength="1000" placeholder="Alasan penolakan wajib diisi" class="mb-2 w-full rounded-lg border border-stone-200 px-3 py-2 text-xs"></textarea>
                                        <button class="rounded-lg bg-red-700 px-3 py-2 font-semibold text-white hover:bg-red-800">Tolak</button>
                                    </form>
                                </div>
                            @else
                                <span class="text-stone-500">Sudah diproses</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-5 py-12 text-center text-stone-500">Belum ada pembayaran masuk.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-5">{{ $payments->links() }}</div>

    <dialog id="payment-proof-dialog" aria-labelledby="payment-proof-title" class="m-auto w-[min(96vw,900px)] max-w-none rounded-2xl bg-white p-0 text-stone-800 shadow-2xl backdrop:bg-black/70">
        <div class="flex items-center justify-between gap-4 border-b border-stone-200 px-5 py-4">
            <h2 id="payment-proof-title" class="font-semibold text-[#1B382B]">Bukti pembayaran</h2>
            <button type="button" data-close-payment-proof aria-label="Tutup pratinjau bukti" class="rounded-lg px-3 py-1 text-2xl leading-none text-stone-500 hover:bg-stone-100 hover:text-stone-800 focus:outline-none focus:ring-2 focus:ring-green-700">&times;</button>
        </div>
        <div class="bg-stone-100 p-3 sm:p-5">
            <img data-proof-image alt="Bukti pembayaran" class="mx-auto hidden max-h-[75vh] max-w-full rounded-lg object-contain">
            <iframe data-proof-pdf title="Pratinjau PDF bukti pembayaran" class="hidden h-[75vh] w-full rounded-lg bg-white"></iframe>
            <p data-proof-unsupported class="hidden p-8 text-center text-sm text-stone-600">Format bukti ini tidak dapat ditampilkan di pratinjau.</p>
        </div>
    </dialog>

    <script>
        (() => {
            const dialog = document.getElementById('payment-proof-dialog');
            const image = dialog.querySelector('[data-proof-image]');
            const pdf = dialog.querySelector('[data-proof-pdf]');
            const unsupported = dialog.querySelector('[data-proof-unsupported]');
            const title = dialog.querySelector('#payment-proof-title');

            document.querySelectorAll('[data-payment-proof]').forEach((button) => {
                button.addEventListener('click', () => {
                    const url = button.dataset.proofUrl;
                    const type = button.dataset.proofType.toLowerCase();

                    image.classList.add('hidden');
                    pdf.classList.add('hidden');
                    unsupported.classList.add('hidden');
                    image.removeAttribute('src');
                    pdf.removeAttribute('src');
                    title.textContent = `Bukti pembayaran - ${button.dataset.bookingCode}`;

                    if (['jpg', 'jpeg', 'png'].includes(type)) {
                        image.src = url;
                        image.classList.remove('hidden');
                    } else if (type === 'pdf') {
                        pdf.src = url;
                        pdf.classList.remove('hidden');
                    } else {
                        unsupported.classList.remove('hidden');
                    }

                    dialog.showModal();
                });
            });

            dialog.querySelector('[data-close-payment-proof]').addEventListener('click', () => dialog.close());
            dialog.addEventListener('click', (event) => {
                if (event.target === dialog) {
                    dialog.close();
                }
            });
        })();
    </script>
@endsection
