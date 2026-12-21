<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reservasi Camping | Lahangan Sweet</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>body{font-family:'DM Sans',sans-serif}</style>
</head>
<body class="min-h-screen bg-[#f5f4ee] text-gray-800">
    @include('partials.public-header')

    <main class="mx-auto max-w-5xl px-4 py-3 md:px-6 md:py-4">
        <div class="grid items-start gap-3 lg:grid-cols-[minmax(0,1fr)_320px] lg:gap-5">

            {{-- KOLOM KIRI: judul + form --}}
            <section>
                <p class="text-[10px] font-medium uppercase tracking-[.25em] text-[#b8924f]">Reservasi Camping</p>
                <h1 class="mt-1 text-xl font-bold leading-tight text-[#183c32]">Rencanakan Camping</h1>
                <p class="mt-1 max-w-xl text-[11px] leading-4 text-stone-700">
                    Isi data berikut. Bawa tenda sendiri tidak perlu memesan. Sudah punya kode booking?
                    <a href="#" class="font-bold text-[#183c32] underline underline-offset-2">Cek status pesanan</a>
                </p>

                @if(session('notice'))
                    <div class="mt-3 rounded-xl border border-amber-200 bg-amber-50 p-3 text-xs text-amber-950 shadow-sm" role="status">{{ session('notice') }}</div>
                @endif

                @if($errors->any())
                    <div class="mt-3 rounded-xl border border-[#e5a9a2] bg-[#fdf1ef] px-4 py-2.5 text-xs leading-relaxed text-[#8f2d22]" role="alert">
                        <strong class="font-bold text-[#6e1f16]">Reservasi belum bisa dikirim.</strong>
                        Perbaiki isian bertanda merah.
                        @if($errors->count() > 1)
                            <span class="mt-0.5 block text-[11px] text-[#a63a2e]">{{ $errors->first() }}</span>
                        @endif
                    </div>
                @endif

                @if($campingOptions->isEmpty())
                    <div class="mt-5 rounded-2xl border border-amber-200 bg-amber-50 p-6 text-sm text-amber-950 shadow-sm">
                        Pilihan camping belum tersedia. Silakan hubungi pengelola atau tambahkan data area camping terlebih dahulu.
                    </div>
                @else
                    <form id="reservation-form" method="POST" action="{{ route('camping.store') }}" novalidate class="mt-2.5 rounded-2xl bg-white p-3.5 shadow-sm">
    @csrf
    <div class="grid gap-x-3 gap-y-2 md:grid-cols-2">
        <label class="text-[10px] font-bold leading-3 text-[#183c32]">Nama lengkap
            <input name="nama" value="{{ old('nama') }}" maxlength="100" autocomplete="name" placeholder="Nama sesuai identitas" aria-invalid="{{ $errors->has('nama') ? 'true' : 'false' }}" class="mt-0.5 w-full rounded-xl border {{ $errors->has('nama') ? 'border-[#b93829] bg-white focus:border-[#b93829] focus:ring-2 focus:ring-[#b93829]/15' : 'border-stone-200 focus:border-[#183c32] focus:ring-2 focus:ring-[#183c32]/10' }} px-3 py-1.5 text-[11px] font-normal text-stone-700 outline-none transition placeholder:text-stone-400">
            @error('nama')<span class="mt-1 block text-[10px] font-medium leading-3.5 text-[#a63225]">{{ $message }}</span>@enderror
        </label>
        <label class="text-[10px] font-bold leading-3 text-[#183c32]">No. HP / WhatsApp
            <input name="no_telepon" value="{{ old('no_telepon') }}" inputmode="tel" autocomplete="tel" placeholder="08xxxxxxxxxx" aria-invalid="{{ $errors->has('no_telepon') ? 'true' : 'false' }}" class="mt-0.5 w-full rounded-xl border {{ $errors->has('no_telepon') ? 'border-[#b93829] bg-white focus:border-[#b93829] focus:ring-2 focus:ring-[#b93829]/15' : 'border-stone-200 focus:border-[#183c32] focus:ring-2 focus:ring-[#183c32]/10' }} px-3 py-1.5 text-[11px] font-normal text-stone-700 outline-none transition placeholder:text-stone-400">
            @error('no_telepon')<span class="mt-1 block text-[10px] font-medium leading-3.5 text-[#a63225]">{{ $message }}</span>@enderror
        </label>
        <label class="text-[10px] font-bold leading-3 text-[#183c32] md:col-span-2">Email
            <input type="email" name="email" value="{{ old('email') }}" maxlength="100" autocomplete="email" placeholder="nama@email.com" aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}" class="mt-0.5 w-full rounded-xl border {{ $errors->has('email') ? 'border-[#b93829] bg-white focus:border-[#b93829] focus:ring-2 focus:ring-[#b93829]/15' : 'border-stone-200 focus:border-[#183c32] focus:ring-2 focus:ring-[#183c32]/10' }} px-3 py-1.5 text-[11px] font-normal text-stone-700 outline-none transition placeholder:text-stone-400">
            @error('email')<span class="mt-1 block text-[10px] font-medium leading-3.5 text-[#a63225]">{{ $message }}</span>@enderror
        </label>
        <label class="text-[10px] font-bold leading-3 text-[#183c32] md:col-span-2">Area camping
            <select id="camping" name="id_camping" aria-invalid="{{ $errors->has('id_camping') ? 'true' : 'false' }}" class="mt-0.5 w-full rounded-xl border {{ $errors->has('id_camping') ? 'border-[#b93829] bg-white focus:border-[#b93829] focus:ring-2 focus:ring-[#b93829]/15' : 'border-stone-200 bg-white focus:border-[#183c32] focus:ring-2 focus:ring-[#183c32]/10' }} px-3 py-1.5 text-[11px] font-normal text-stone-700 outline-none transition">
                @foreach($campingOptions as $camping)
                    <option value="{{ $camping->id_camping }}"
                        data-ticket-price="{{ $camping->tarif }}"
                        data-rent-price="{{ $camping->tarif_sewa_tenda }}"
                        data-tent-capacity="{{ $camping->kapasitas_tenda }}"
                        @selected((string) old('id_camping', $campingOptions->first()->id_camping) === (string) $camping->id_camping)>
                        {{ $camping->nama_paket }}
                    </option>
                @endforeach
            </select>
            @error('id_camping')<span class="mt-1 block text-[10px] font-medium leading-3.5 text-[#a63225]">{{ $message }}</span>@enderror
        </label>
        <label class="text-[10px] font-bold leading-3 text-[#183c32]">Check-in
            <input id="checkin" type="date" name="tanggal_checkin" min="{{ now()->toDateString() }}" value="{{ old('tanggal_checkin') }}" aria-invalid="{{ $errors->has('tanggal_checkin') ? 'true' : 'false' }}" class="mt-0.5 w-full rounded-xl border {{ $errors->has('tanggal_checkin') ? 'border-[#b93829] bg-white focus:border-[#b93829] focus:ring-2 focus:ring-[#b93829]/15' : 'border-stone-200 focus:border-[#183c32] focus:ring-2 focus:ring-[#183c32]/10' }} px-3 py-1.5 text-[11px] font-normal text-stone-700 outline-none transition">
            @error('tanggal_checkin')<span class="mt-1 block text-[10px] font-medium leading-3.5 text-[#a63225]">{{ $message }}</span>@enderror
        </label>
        <label class="text-[10px] font-bold leading-3 text-[#183c32]">Check-out
            <input id="checkout" type="date" name="tanggal_checkout" min="{{ now()->toDateString() }}" value="{{ old('tanggal_checkout') }}" aria-invalid="{{ $errors->has('tanggal_checkout') ? 'true' : 'false' }}" class="mt-0.5 w-full rounded-xl border {{ $errors->has('tanggal_checkout') ? 'border-[#b93829] bg-white focus:border-[#b93829] focus:ring-2 focus:ring-[#b93829]/15' : 'border-stone-200 focus:border-[#183c32] focus:ring-2 focus:ring-[#183c32]/10' }} px-3 py-1.5 text-[11px] font-normal text-stone-700 outline-none transition">
            @error('tanggal_checkout')<span class="mt-1 block text-[10px] font-medium leading-3.5 text-[#a63225]">{{ $message }}</span>@enderror
        </label>

        <fieldset class="mt-2 md:col-span-2">
            <legend class="text-[10px] font-bold leading-3 text-[#183c32]">Pilihan pembayaran</legend>
            <div class="mt-1.5 grid gap-2 sm:grid-cols-2">
                <label class="cursor-pointer">
                    <input type="radio" name="opsi_pembayaran" value="full" @checked(old('opsi_pembayaran', 'dp_50') === 'full') class="peer sr-only">
                    <span class="flex items-center justify-between gap-3 rounded-xl border border-stone-200 px-3 py-2.5 transition peer-checked:border-[#183c32] peer-checked:bg-[#f3f6f2] peer-focus-visible:ring-2 peer-focus-visible:ring-[#183c32]/20">
                        <span>
                            <span class="block text-[11px] font-bold text-[#183c32]">Bayar full</span>
                            <span class="block text-[9px] text-stone-500">Lunasi seluruh biaya di awal</span>
                        </span>
                        <strong id="full-payment-amount" class="whitespace-nowrap text-[11px] text-[#183c32]">Rp0</strong>
                    </span>
                </label>
                <label class="cursor-pointer">
                    <input type="radio" name="opsi_pembayaran" value="dp_50" @checked(old('opsi_pembayaran', 'dp_50') === 'dp_50') class="peer sr-only">
                    <span class="flex items-center justify-between gap-3 rounded-xl border border-stone-200 px-3 py-2.5 transition peer-checked:border-[#183c32] peer-checked:bg-[#f3f6f2] peer-focus-visible:ring-2 peer-focus-visible:ring-[#183c32]/20">
                        <span>
                            <span class="block text-[11px] font-bold text-[#183c32]">DP 50%</span>
                            <span class="block text-[9px] text-stone-500">Bayar setengah biaya di awal</span>
                        </span>
                        <strong id="half-payment-amount" class="whitespace-nowrap text-[11px] text-[#183c32]">Rp0</strong>
                    </span>
                </label>
            </div>
            @error('opsi_pembayaran')<span class="mt-1 block text-[10px] font-medium leading-3.5 text-[#a63225]">{{ $message }}</span>@enderror
        </fieldset>

        {{-- Baris 3 kolom: Jenis tenda | Tenda sewa | Jumlah orang --}}
        <div class="grid gap-x-3 gap-y-2 md:col-span-2 md:grid-cols-[minmax(0,1.6fr)_minmax(0,1fr)_minmax(0,1fr)]">
            <label class="text-[10px] font-bold leading-3 text-[#183c32]">Jenis tenda
                <select id="tent-type" name="jenis_tenda" aria-invalid="{{ $errors->has('jenis_tenda') ? 'true' : 'false' }}" class="mt-0.5 w-full rounded-xl border {{ $errors->has('jenis_tenda') ? 'border-[#b93829] bg-white focus:border-[#b93829] focus:ring-2 focus:ring-[#b93829]/15' : 'border-stone-200 bg-white focus:border-[#183c32] focus:ring-2 focus:ring-[#183c32]/10' }} px-3 py-1.5 text-[11px] font-normal text-stone-700 outline-none transition">
                    <option value="sendiri" @selected(old('jenis_tenda', 'sendiri') === 'sendiri')>Membawa tenda sendiri</option>
                    <option value="sewa" @selected(old('jenis_tenda') === 'sewa')>Sewa tenda di lokasi</option>
                </select>
                <span id="tent-pricing-help" class="hidden">
                    Tenda sendiri Rp{{ number_format((float) $campingOptions->first()->tarif, 0, ',', '.') }}/orang/malam;
                    sewa Rp{{ number_format((float) $campingOptions->first()->tarif_sewa_tenda, 0, ',', '.') }}/tenda/malam, maksimal {{ \App\Models\Camping::RENTAL_TENT_CAPACITY }} orang per tenda.
                </span>
                @error('jenis_tenda')<span class="mt-1 block text-[10px] font-medium leading-3.5 text-[#a63225]">{{ $message }}</span>@enderror
            </label>
            <label class="text-[10px] font-bold leading-3 text-[#183c32]">Tenda sewa
                <input id="tent-count" type="number" name="jumlah_tenda_sewa" value="{{ old('jumlah_tenda_sewa', 1) }}" min="1" max="{{ $campingOptions->first()->kapasitas_tenda }}" aria-invalid="{{ $errors->has('jumlah_tenda_sewa') ? 'true' : 'false' }}" class="mt-0.5 w-full rounded-xl border {{ $errors->has('jumlah_tenda_sewa') ? 'border-[#b93829] bg-white focus:border-[#b93829] focus:ring-2 focus:ring-[#b93829]/15' : 'border-stone-200 focus:border-[#183c32] focus:ring-2 focus:ring-[#183c32]/10' }} px-3 py-1.5 text-[11px] font-normal text-stone-700 outline-none transition">
                <span id="tent-capacity-help" class="hidden">Maksimal {{ $campingOptions->first()->kapasitas_tenda }} tenda untuk area ini.</span>
                @error('jumlah_tenda_sewa')<span class="mt-1 block text-[10px] font-medium leading-3.5 text-[#a63225]">{{ $message }}</span>@enderror
            </label>
            <label class="text-[10px] font-bold leading-3 text-[#183c32]">Jumlah orang
                <input id="people-count" type="number" name="jumlah_pengunjung" value="{{ old('jumlah_pengunjung', 1) }}" min="1" aria-invalid="{{ $errors->has('jumlah_pengunjung') ? 'true' : 'false' }}" class="mt-0.5 w-full rounded-xl border {{ $errors->has('jumlah_pengunjung') ? 'border-[#b93829] bg-white focus:border-[#b93829] focus:ring-2 focus:ring-[#b93829]/15' : 'border-stone-200 focus:border-[#183c32] focus:ring-2 focus:ring-[#183c32]/10' }} px-3 py-1.5 text-[11px] font-normal text-stone-700 outline-none transition">
                <span id="people-capacity-help" class="hidden">Tarif tenda sendiri dihitung per orang per malam.</span>
                @error('jumlah_pengunjung')<span class="mt-1 block text-[10px] font-medium leading-3.5 text-[#a63225]">{{ $message }}</span>@enderror
            </label>
        </div>
    </div>
</form>
                @endif
            </section>

            {{-- KOLOM KANAN: ringkasan (tombol submit memakai atribut form agar tetap mengirim form di kiri) --}}
            @if($campingOptions->isNotEmpty())
                <aside class="lg:sticky lg:top-4">
                    <div class="rounded-2xl bg-[#183c32] p-4 text-white shadow-xl">
                        <p class="text-[9px] font-medium uppercase tracking-[.3em] text-[#d9bd82]">Ringkasan</p>
                        <div class="mt-2 text-xs">
                            <div class="flex items-center justify-between gap-4 border-b border-white/10 py-2 text-white/80">
                                <span>Lama menginap</span><strong id="nights" class="font-bold text-white">- malam</strong>
                            </div>
                            <div class="flex items-center justify-between gap-4 border-b border-white/10 py-2 text-white/80">
                                <span>Total biaya</span><strong id="total" class="font-bold text-white">Rp0</strong>
                            </div>
                            <div class="flex items-center justify-between gap-4 py-2 text-white/80">
                                <span id="payment-option-label">DP 50%</span><strong id="payment-amount" class="font-bold text-[#d9bd82]">Rp0</strong>
                            </div>
                        </div>
                        <p class="mt-2 text-[10px] leading-4 text-white/70">Pilih bayar penuh atau DP 50%. Perhitungan akhir divalidasi server. Kode booking tampil setelah kirim.</p>
                        <button type="submit" form="reservation-form" class="mt-3 w-full rounded-full bg-[#c9a96e] px-4 py-2.5 text-xs font-bold text-[#183c32] transition hover:bg-[#dfc58e] focus:outline-none focus:ring-2 focus:ring-[#dfc58e] focus:ring-offset-2 focus:ring-offset-[#183c32]">Kirim Reservasi</button>
                    </div>
                </aside>
            @endif
        </div>
    </main>

    @if($campingOptions->isNotEmpty())
        <script>
            const campingSelect = document.getElementById('camping');
            const tentType = document.getElementById('tent-type');
            const tentCount = document.getElementById('tent-count');
            const peopleCount = document.getElementById('people-count');
            const checkin = document.getElementById('checkin');
            const checkout = document.getElementById('checkout');
            const paymentOptions = document.querySelectorAll('input[name="opsi_pembayaran"]');

            function rupiah(value) {
                return 'Rp' + Math.round(value).toLocaleString('id-ID');
            }

            function updateEstimate() {
                const option = campingSelect.selectedOptions[0];
                const type = tentType.value;
                const people = Number(peopleCount.value) || 0;
                const tents = Number(tentCount.value) || 0;
                const ticketPrice = Number(option.dataset.ticketPrice) || 0;
                const rentPrice = Number(option.dataset.rentPrice) || 0;
                const tentCapacity = Number(option.dataset.tentCapacity) || 0;
                const rentalTentCapacity = {{ \App\Models\Camping::RENTAL_TENT_CAPACITY }};
                const nights = checkin.value && checkout.value
                    ? Math.round((Date.parse(checkout.value) - Date.parse(checkin.value)) / 86400000)
                    : 0;
                const nightlyCost = type === 'sewa' ? rentPrice * tents : ticketPrice * people;
                const total = nights > 0 ? nightlyCost * nights : 0;
                const halfPayment = total * 0.5;
                const selectedPaymentOption = document.querySelector('input[name="opsi_pembayaran"]:checked')?.value || 'dp_50';
                const paymentAmount = selectedPaymentOption === 'full' ? total : halfPayment;

                tentCount.max = tentCapacity;
                document.getElementById('tent-capacity-help').textContent = `Maksimal ${tentCapacity} tenda untuk area ini.`;
                document.getElementById('tent-pricing-help').textContent = type === 'sewa'
                    ? `Rp${Math.round(rentPrice).toLocaleString('id-ID')}/tenda/malam, termasuk maksimal ${rentalTentCapacity} orang per tenda.`
                    : `Rp${Math.round(ticketPrice).toLocaleString('id-ID')}/orang/malam untuk tenda sendiri.`;
                document.getElementById('people-capacity-help').textContent = type === 'sewa'
                    ? `Maksimal ${tents * rentalTentCapacity} orang untuk ${tents} tenda sewa.`
                    : 'Biaya tenda sendiri dihitung per orang.';
                if (type === 'sewa') {
                    peopleCount.max = tents * rentalTentCapacity;
                } else {
                    peopleCount.removeAttribute('max');
                }
                document.getElementById('nights').textContent = nights > 0 ? `${nights} malam` : '- malam';
                document.getElementById('total').textContent = rupiah(total);
                document.getElementById('full-payment-amount').textContent = rupiah(total);
                document.getElementById('half-payment-amount').textContent = rupiah(halfPayment);
                document.getElementById('payment-option-label').textContent = selectedPaymentOption === 'full' ? 'Bayar full' : 'DP 50%';
                document.getElementById('payment-amount').textContent = rupiah(paymentAmount);
            }

            [campingSelect, tentType, tentCount, peopleCount, checkin, checkout, ...paymentOptions].forEach((input) => {
                input.addEventListener('input', updateEstimate);
                input.addEventListener('change', updateEstimate);
            });
            updateEstimate();
        </script>
    @endif
</body>
</html>