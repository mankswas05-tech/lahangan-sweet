<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reservasi Camping | Lahangan Sweet</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
    <style>body{font-family:'DM Sans',sans-serif}.serif{font-family:'Playfair Display',serif}</style>
</head>
<body class="min-h-screen bg-[#f7f5ef] text-gray-800">
    <?php echo $__env->make('partials.public-header', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <main class="mx-auto max-w-7xl px-5 py-10 md:px-8 md:py-14">
        <div class="mb-8 max-w-3xl">
            <p class="mb-3 text-xs font-bold uppercase tracking-[.3em] text-[#a7864c]">Rencanakan Camping</p>
            <h1 class="serif text-4xl leading-tight text-[#183c32] md:text-5xl">Nikmati malam di alam Lahangan Sweet.</h1>
            <p class="mt-4 max-w-2xl leading-7 text-stone-600">Isi data pengunjung dan rencana kunjungan. Harga dihitung per malam dan DP yang perlu dibayar adalah 50%.</p>
        </div>

        <?php if(session('notice')): ?>
            <div class="mb-6 rounded-xl border border-amber-200 bg-amber-50 p-4 text-amber-950 shadow-sm" role="status"><?php echo e(session('notice')); ?></div>
        <?php endif; ?>
        <?php if($errors->any()): ?>
            <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-5 text-red-900 shadow-sm" role="alert">
                <p class="font-bold">Periksa kembali data reservasi Anda.</p>
                <ul class="mt-2 list-inside list-disc space-y-1 text-sm">
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><?php echo e($error); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        <?php endif; ?>

        <?php if($campingOptions->isEmpty()): ?>
            <div class="rounded-2xl border border-amber-200 bg-amber-50 p-6 text-amber-950 shadow-sm">
                Pilihan camping belum tersedia. Silakan hubungi pengelola atau tambahkan data area camping terlebih dahulu.
            </div>
        <?php else: ?>
            <form method="POST" action="<?php echo e(route('camping.store')); ?>" class="grid items-start gap-6 lg:grid-cols-[minmax(0,1fr)_360px]">
                <?php echo csrf_field(); ?>
                <div class="space-y-6">
                    <section class="rounded-2xl border border-stone-200 bg-white p-6 shadow-sm md:p-8">
                        <div class="mb-6 flex items-center gap-4">
                            <span class="flex h-10 w-10 items-center justify-center rounded-full bg-[#183c32] text-sm font-bold text-white">01</span>
                            <div>
                                <h2 class="serif text-2xl text-[#183c32]">Data pengunjung</h2>
                                <p class="mt-1 text-sm text-stone-500">Masukkan informasi kontak pemesan.</p>
                            </div>
                        </div>
                        <div class="grid gap-5 md:grid-cols-2">
                        <label class="text-sm font-semibold text-stone-700">Nama lengkap
                            <input name="nama" value="<?php echo e(old('nama')); ?>" required maxlength="100" autocomplete="name" aria-invalid="<?php echo e($errors->has('nama') ? 'true' : 'false'); ?>" class="mt-2 w-full rounded-xl border <?php echo e($errors->has('nama') ? 'border-red-500 ring-2 ring-red-100' : 'border-stone-200'); ?> px-4 py-3 font-normal outline-none transition focus:border-[#183c32] focus:ring-2 focus:ring-[#183c32]/10">
                            <?php $__errorArgs = ['nama'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="mt-1 block font-normal text-red-700"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </label>
                        <label class="text-sm font-semibold text-stone-700">Email
                            <input type="email" name="email" value="<?php echo e(old('email')); ?>" required maxlength="100" autocomplete="email" aria-invalid="<?php echo e($errors->has('email') ? 'true' : 'false'); ?>" class="mt-2 w-full rounded-xl border <?php echo e($errors->has('email') ? 'border-red-500 ring-2 ring-red-100' : 'border-stone-200'); ?> px-4 py-3 font-normal outline-none transition focus:border-[#183c32] focus:ring-2 focus:ring-[#183c32]/10">
                            <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="mt-1 block font-normal text-red-700"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </label>
                        <label class="text-sm font-semibold text-stone-700 md:col-span-2">No. HP / WhatsApp
                            <input name="no_telepon" value="<?php echo e(old('no_telepon')); ?>" required inputmode="tel" autocomplete="tel" aria-invalid="<?php echo e($errors->has('no_telepon') ? 'true' : 'false'); ?>" class="mt-2 w-full rounded-xl border <?php echo e($errors->has('no_telepon') ? 'border-red-500 ring-2 ring-red-100' : 'border-stone-200'); ?> px-4 py-3 font-normal outline-none transition focus:border-[#183c32] focus:ring-2 focus:ring-[#183c32]/10">
                            <span class="mt-1 block font-normal text-stone-500">Masukkan nomor yang sama saat mengecek status pesanan.</span>
                            <?php $__errorArgs = ['no_telepon'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="mt-1 block font-normal text-red-700"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </label>
                        </div>
                    </section>

                    <section class="rounded-2xl border border-stone-200 bg-white p-6 shadow-sm md:p-8">
                        <div class="mb-6 flex items-center gap-4">
                            <span class="flex h-10 w-10 items-center justify-center rounded-full bg-[#183c32] text-sm font-bold text-white">02</span>
                            <div>
                                <h2 class="serif text-2xl text-[#183c32]">Rencana kunjungan</h2>
                                <p class="mt-1 text-sm text-stone-500">Pilih paket, tanggal, dan kebutuhan tenda.</p>
                            </div>
                        </div>
                        <div class="grid gap-5 md:grid-cols-2">
                        <label class="text-sm font-semibold text-stone-700 md:col-span-2">Area camping
                            <select id="camping" name="id_camping" required aria-invalid="<?php echo e($errors->has('id_camping') ? 'true' : 'false'); ?>" class="mt-2 w-full rounded-xl border <?php echo e($errors->has('id_camping') ? 'border-red-500 ring-2 ring-red-100' : 'border-stone-200'); ?> bg-white px-4 py-3 font-normal outline-none transition focus:border-[#183c32] focus:ring-2 focus:ring-[#183c32]/10">
                                <?php $__currentLoopData = $campingOptions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $camping): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($camping->id_camping); ?>"
                                        data-ticket-price="<?php echo e($camping->tarif); ?>"
                                        data-rent-price="<?php echo e($camping->tarif_sewa_tenda); ?>"
                                        data-tent-capacity="<?php echo e($camping->kapasitas_tenda); ?>"
                                        <?php if((string) old('id_camping', $campingOptions->first()->id_camping) === (string) $camping->id_camping): echo 'selected'; endif; ?>>
                                        <?php echo e($camping->nama_paket); ?>

                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                            <?php $__errorArgs = ['id_camping'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="mt-1 block font-normal text-red-700"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </label>
                        <label class="text-sm font-semibold text-stone-700">Tanggal check-in
                            <input id="checkin" type="date" name="tanggal_checkin" min="<?php echo e(now()->toDateString()); ?>" value="<?php echo e(old('tanggal_checkin')); ?>" required aria-invalid="<?php echo e($errors->has('tanggal_checkin') ? 'true' : 'false'); ?>" class="mt-2 w-full rounded-xl border <?php echo e($errors->has('tanggal_checkin') ? 'border-red-500 ring-2 ring-red-100' : 'border-stone-200'); ?> px-4 py-3 font-normal outline-none transition focus:border-[#183c32] focus:ring-2 focus:ring-[#183c32]/10">
                            <?php $__errorArgs = ['tanggal_checkin'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="mt-1 block font-normal text-red-700"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </label>
                        <label class="text-sm font-semibold text-stone-700">Tanggal check-out
                            <input id="checkout" type="date" name="tanggal_checkout" min="<?php echo e(now()->toDateString()); ?>" value="<?php echo e(old('tanggal_checkout')); ?>" required aria-invalid="<?php echo e($errors->has('tanggal_checkout') ? 'true' : 'false'); ?>" class="mt-2 w-full rounded-xl border <?php echo e($errors->has('tanggal_checkout') ? 'border-red-500 ring-2 ring-red-100' : 'border-stone-200'); ?> px-4 py-3 font-normal outline-none transition focus:border-[#183c32] focus:ring-2 focus:ring-[#183c32]/10">
                            <?php $__errorArgs = ['tanggal_checkout'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="mt-1 block font-normal text-red-700"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </label>
                        <label class="text-sm font-semibold text-stone-700 md:col-span-2">Jenis tenda
                            <select id="tent-type" name="jenis_tenda" required aria-invalid="<?php echo e($errors->has('jenis_tenda') ? 'true' : 'false'); ?>" class="mt-2 w-full rounded-xl border <?php echo e($errors->has('jenis_tenda') ? 'border-red-500 ring-2 ring-red-100' : 'border-stone-200'); ?> bg-white px-4 py-3 font-normal outline-none transition focus:border-[#183c32] focus:ring-2 focus:ring-[#183c32]/10">
                                <option value="sendiri" <?php if(old('jenis_tenda', 'sendiri') === 'sendiri'): echo 'selected'; endif; ?>>Membawa tenda sendiri</option>
                                <option value="sewa" <?php if(old('jenis_tenda') === 'sewa'): echo 'selected'; endif; ?>>Sewa tenda</option>
                            </select>
                            <span id="tent-pricing-help" class="mt-2 block font-normal text-stone-500">
                                Tenda sendiri Rp<?php echo e(number_format((float) $campingOptions->first()->tarif, 0, ',', '.')); ?>/orang/malam;
                                sewa Rp<?php echo e(number_format((float) $campingOptions->first()->tarif_sewa_tenda, 0, ',', '.')); ?>/tenda/malam, maksimal <?php echo e(\App\Models\Camping::RENTAL_TENT_CAPACITY); ?> orang per tenda.
                            </span>
                            <?php $__errorArgs = ['jenis_tenda'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="mt-1 block font-normal text-red-700"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </label>
                        <label class="text-sm font-semibold text-stone-700">Jumlah tenda
                            <input id="tent-count" type="number" name="jumlah_tenda_sewa" value="<?php echo e(old('jumlah_tenda_sewa', 1)); ?>" required min="1" max="<?php echo e($campingOptions->first()->kapasitas_tenda); ?>" aria-invalid="<?php echo e($errors->has('jumlah_tenda_sewa') ? 'true' : 'false'); ?>" class="mt-2 w-full rounded-xl border <?php echo e($errors->has('jumlah_tenda_sewa') ? 'border-red-500 ring-2 ring-red-100' : 'border-stone-200'); ?> px-4 py-3 font-normal outline-none transition focus:border-[#183c32] focus:ring-2 focus:ring-[#183c32]/10">
                            <span id="tent-capacity-help" class="mt-1 block font-normal text-stone-500">Maksimal <?php echo e($campingOptions->first()->kapasitas_tenda); ?> tenda untuk area ini.</span>
                            <?php $__errorArgs = ['jumlah_tenda_sewa'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="mt-1 block font-normal text-red-700"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </label>
                        <label class="text-sm font-semibold text-stone-700">Jumlah orang
                            <input id="people-count" type="number" name="jumlah_pengunjung" value="<?php echo e(old('jumlah_pengunjung', 1)); ?>" required min="1" aria-invalid="<?php echo e($errors->has('jumlah_pengunjung') ? 'true' : 'false'); ?>" class="mt-2 w-full rounded-xl border <?php echo e($errors->has('jumlah_pengunjung') ? 'border-red-500 ring-2 ring-red-100' : 'border-stone-200'); ?> px-4 py-3 font-normal outline-none transition focus:border-[#183c32] focus:ring-2 focus:ring-[#183c32]/10">
                            <span id="people-capacity-help" class="mt-1 block font-normal text-stone-500">Tarif tenda sendiri dihitung per orang per malam.</span>
                            <?php $__errorArgs = ['jumlah_pengunjung'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="mt-1 block font-normal text-red-700"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </label>
                        </div>
                    </section>
                </div>

                <aside class="lg:sticky lg:top-28">
                    <div class="overflow-hidden rounded-2xl bg-[#183c32] text-white shadow-xl">
                        <div class="border-b border-white/10 p-6 md:p-7">
                            <p class="text-xs font-bold uppercase tracking-[.24em] text-[#d9bd82]">Ringkasan biaya</p>
                            <h2 class="serif mt-2 text-2xl">Rencana camping Anda</h2>
                            <p class="mt-2 text-sm leading-6 text-white/70">Perkiraan biaya akan diperbarui sesuai pilihan dan durasi kunjungan.</p>
                        </div>
                        <div class="space-y-4 p-6 md:p-7">
                            <div class="flex justify-between gap-4 text-sm text-white/75"><span>Durasi</span><strong id="nights" class="text-white">- malam</strong></div>
                            <div class="border-t border-white/10 pt-4">
                                <div class="flex justify-between gap-4 text-sm text-white/75"><span>Estimasi total</span><strong id="total" class="text-white">Rp0</strong></div>
                                <div class="mt-3 flex justify-between gap-4 text-sm text-white/75"><span>DP 50%</span><strong id="deposit" class="text-[#e1c68b]">Rp0</strong></div>
                            </div>
                            <p class="rounded-xl bg-white/10 p-3 text-xs leading-5 text-white/75">Tarif berlaku sama pada hari biasa maupun akhir pekan. Perhitungan akhir divalidasi kembali oleh server.</p>
                            <button type="submit" class="w-full rounded-full bg-[#c9a96e] px-6 py-3.5 font-bold text-[#183c32] transition hover:bg-[#dfc58e]">Buat Reservasi</button>
                            <p class="text-center text-xs text-white/60">Pastikan data dan tanggal kunjungan sudah benar.</p>
                        </div>
                    </div>
                </aside>
            </form>
        <?php endif; ?>
    </main>

    <?php if($campingOptions->isNotEmpty()): ?>
        <script>
            const campingSelect = document.getElementById('camping');
            const tentType = document.getElementById('tent-type');
            const tentCount = document.getElementById('tent-count');
            const peopleCount = document.getElementById('people-count');
            const checkin = document.getElementById('checkin');
            const checkout = document.getElementById('checkout');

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
                const rentalTentCapacity = <?php echo e(\App\Models\Camping::RENTAL_TENT_CAPACITY); ?>;
                const nights = checkin.value && checkout.value
                    ? Math.round((Date.parse(checkout.value) - Date.parse(checkin.value)) / 86400000)
                    : 0;
                const nightlyCost = type === 'sewa' ? rentPrice * tents : ticketPrice * people;
                const total = nights > 0 ? nightlyCost * nights : 0;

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
                document.getElementById('deposit').textContent = rupiah(total * 0.5);
            }

            [campingSelect, tentType, tentCount, peopleCount, checkin, checkout].forEach((input) => {
                input.addEventListener('input', updateEstimate);
                input.addEventListener('change', updateEstimate);
            });
            updateEstimate();
        </script>
    <?php endif; ?>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\lahangan-sweet\resources\views\reservasi\create.blade.php ENDPATH**/ ?>