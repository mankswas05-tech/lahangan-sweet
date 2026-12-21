<header class="sticky top-0 z-30 border-b border-stone-200/80 bg-white/95 text-stone-900 shadow-sm backdrop-blur">
    <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-5 py-3 md:px-8">
        <a href="<?php echo e(route('home')); ?>#home" class="flex shrink-0 items-center" aria-label="Lahangan Sweet - Beranda">
            <img src="<?php echo e(asset('images/logo1.png')); ?>" alt="Logo Lahangan Sweet" class="h-10 w-auto object-contain">
        </a>

        <nav class="hidden items-center gap-6 text-sm font-semibold xl:flex" aria-label="Navigasi utama">
            <a href="<?php echo e(route('home')); ?>#home" class="transition hover:text-[#c9a96e]">Beranda</a>
            <a href="<?php echo e(route('home')); ?>#about" class="transition hover:text-[#c9a96e]">Tentang</a>
            <a href="<?php echo e(route('home')); ?>#experience" class="transition hover:text-[#c9a96e]">Pengalaman</a>
            <a href="<?php echo e(route('home')); ?>#gallery" class="transition hover:text-[#c9a96e]">Galeri</a>
            <a href="<?php echo e(route('home')); ?>#location" class="transition hover:text-[#c9a96e]">Lokasi</a>
        </nav>

        <div class="hidden shrink-0 items-center gap-2 xl:flex">
            <a href="<?php echo e(route('orders.check')); ?>" class="whitespace-nowrap rounded-full border border-stone-300 px-4 py-2.5 text-sm font-semibold transition hover:border-[#183c32] hover:text-[#183c32]">Cek Pesanan</a>
            <a href="<?php echo e(route('camping.plan')); ?>" class="whitespace-nowrap rounded-full bg-[#183c32] px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-[#245849]">Rencanakan Camping</a>
        </div>

        <details class="relative xl:hidden">
            <summary class="cursor-pointer list-none rounded-full border border-stone-300 px-4 py-2 text-sm font-semibold marker:hidden focus:outline-none focus:ring-2 focus:ring-[#c9a96e]">
                Menu
            </summary>
            <div class="absolute right-0 top-12 z-40 flex w-64 flex-col gap-1 rounded-2xl border border-stone-200 bg-white p-3 shadow-xl">
                <a href="<?php echo e(route('home')); ?>#home" class="rounded-lg px-3 py-2.5 text-sm font-semibold hover:bg-[#f7f5ef]">Beranda</a>
                <a href="<?php echo e(route('home')); ?>#about" class="rounded-lg px-3 py-2.5 text-sm font-semibold hover:bg-[#f7f5ef]">Tentang</a>
                <a href="<?php echo e(route('home')); ?>#experience" class="rounded-lg px-3 py-2.5 text-sm font-semibold hover:bg-[#f7f5ef]">Pengalaman</a>
                <a href="<?php echo e(route('home')); ?>#gallery" class="rounded-lg px-3 py-2.5 text-sm font-semibold hover:bg-[#f7f5ef]">Galeri</a>
                <a href="<?php echo e(route('home')); ?>#location" class="rounded-lg px-3 py-2.5 text-sm font-semibold hover:bg-[#f7f5ef]">Lokasi</a>
                <a href="<?php echo e(route('orders.check')); ?>" class="mt-1 rounded-lg border border-stone-300 px-3 py-2.5 text-center text-sm font-semibold hover:border-[#183c32] hover:text-[#183c32]">Cek Pesanan</a>
                <a href="<?php echo e(route('camping.plan')); ?>" class="rounded-lg bg-[#183c32] px-3 py-2.5 text-center text-sm font-semibold text-white hover:bg-[#245849]">Rencanakan Camping</a>
            </div>
        </details>
    </div>
</header>
<?php /**PATH C:\xampp\htdocs\lahangan-sweet\resources\views\partials\public-header.blade.php ENDPATH**/ ?>