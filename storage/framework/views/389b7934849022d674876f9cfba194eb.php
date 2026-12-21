<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lahangan Sweet | Wisata Alam Bali</title>
    <meta name="description" content="Nikmati keindahan alam Lahangan Sweet, destinasi wisata dengan panorama Gunung Agung dan keindahan alam Bali.">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        forest: '#183C32',
                        sage: '#78917A',
                        cream: '#F7F5EF',
                        gold: '#C9A96E'
                    },
                    fontFamily: {
                        sans: ['DM Sans', 'sans-serif'],
                        serif: ['Playfair Display', 'serif']
                    }
                }
            }
        }
    </script>
    <style>
        html { scroll-behavior: smooth; }
        body { font-family: 'DM Sans', sans-serif; }
        .hero-overlay { background: linear-gradient(90deg, rgba(12, 30, 23, .72), rgba(12, 30, 23, .20)); }
        .section-title { font-family: 'Playfair Display', serif; }
        .admin-mode:not(.editing-mode) .edit-controls { display: none; }
        dialog::backdrop { background: rgba(15, 23, 42, .65); }
    </style>
</head>
<body class="<?php echo e($adminMode ? 'admin-mode' : ''); ?> <?php echo e($adminMode && (session('editing_mode') || $errors->any()) ? 'editing-mode' : ''); ?> bg-cream text-gray-800">
    <?php if($adminMode): ?>
        <div class="flex flex-col justify-between gap-3 bg-amber-100 px-4 py-3 text-sm text-amber-950 sm:flex-row sm:items-center sm:px-5 md:px-10">
            <p><strong>Mode Admin:</strong> Tampilan sama seperti yang dilihat pengunjung.</p>
            <div class="flex flex-wrap gap-2">
                <a href="<?php echo e(route('admin.dashboard')); ?>" class="rounded-lg border border-amber-900/20 bg-white px-4 py-2 font-semibold hover:bg-amber-50">Ke Panel Admin</a>
                <button id="toggle-edit-mode" type="button" class="rounded-lg bg-forest px-4 py-2 font-semibold text-white hover:bg-green-900"><?php echo e(session('editing_mode') || $errors->any() ? 'Selesai Mengedit' : 'Edit Beranda'); ?></button>
            </div>
        </div>
        <?php if(session('success')): ?>
            <div class="bg-green-100 px-5 py-3 text-center font-medium text-green-900"><?php echo e(session('success')); ?></div>
        <?php endif; ?>
        <?php if($errors->any()): ?>
            <div class="bg-red-100 px-5 py-3 text-red-900">
                <p class="font-semibold">Perubahan belum tersimpan:</p>
                <ul class="list-inside list-disc">
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><?php echo e($error); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        <?php endif; ?>
    <?php endif; ?>

    <?php
        $hero = $contents->get('hero');
        $about = $contents->get('about');
        $experience = $contents->get('experience.heading');
        $experienceCardOne = $contents->get('experience.card.1');
        $experienceCardTwo = $contents->get('experience.card.2');
        $gallery = $contents->get('gallery.heading');
        $galleryPhotos = $contents->filter(fn ($content, $sectionKey) => str_starts_with($sectionKey, 'gallery.photo.'));
        $location = $contents->get('location');
        $footer = $contents->get('footer');
    ?>

    <nav class="<?php echo e($adminMode ? 'sticky top-0' : 'fixed left-0 right-0 top-0'); ?> z-30 bg-white shadow-sm">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-3 sm:px-6 sm:py-4">
            <a href="<?php echo e(route('home')); ?>#home" class="flex shrink-0 items-center">
                <img src="<?php echo e(asset('images/logo1.png')); ?>" alt="Logo Lahangan Sweet" class="h-9 w-auto object-contain sm:h-10">
            </a>
            <div class="hidden items-center gap-8 text-sm font-semibold text-gray-800 md:flex">
                <a href="<?php echo e(route('home')); ?>#home" class="transition hover:text-gold">Beranda</a>
                <a href="<?php echo e(route('home')); ?>#about" class="transition hover:text-gold">Tentang</a>
                <a href="<?php echo e(route('home')); ?>#experience" class="transition hover:text-gold">Pengalaman</a>
                <a href="<?php echo e(route('home')); ?>#gallery" class="transition hover:text-gold">Galeri</a>
                <a href="<?php echo e(route('home')); ?>#location" class="transition hover:text-gold">Lokasi</a>
            </div>
            <div class="hidden shrink-0 items-center gap-3 md:flex">
                <a href="<?php echo e(Route::has('login') ? route('login') : url('admin/login')); ?>" class="whitespace-nowrap rounded-full border border-forest px-5 py-2.5 text-sm font-semibold text-forest transition hover:bg-forest/10">Login</a>
                <a href="<?php echo e(route('orders.check')); ?>" class="whitespace-nowrap rounded-full border border-gray-300 px-5 py-2.5 text-sm font-semibold text-gray-800 transition hover:border-forest hover:text-forest">Cek Pesanan</a>
                <a href="<?php echo e(route('camping.plan')); ?>" class="whitespace-nowrap rounded-full bg-forest px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-sage">Rencanakan Camping</a>
            </div>
            <button
                type="button"
                data-mobile-menu-toggle
                aria-controls="mobile-navigation"
                aria-expanded="false"
                aria-label="Buka menu"
                class="inline-flex h-11 w-11 items-center justify-center rounded-xl border border-gray-200 text-forest transition hover:bg-cream focus:outline-none focus:ring-2 focus:ring-forest md:hidden"
            >
                <svg data-menu-icon viewBox="0 0 24 24" class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                    <path d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
                <svg data-close-icon viewBox="0 0 24 24" class="hidden h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                    <path d="m6 6 12 12M18 6 6 18"/>
                </svg>
            </button>
        </div>
        <div id="mobile-navigation" class="hidden border-t border-gray-100 bg-white px-4 pb-5 pt-3 shadow-lg md:hidden">
            <div class="flex flex-col gap-1 text-sm font-semibold text-gray-800">
                <a href="<?php echo e(route('home')); ?>#home" class="rounded-lg px-3 py-2.5 transition hover:bg-cream hover:text-forest">Beranda</a>
                <a href="<?php echo e(route('home')); ?>#about" class="rounded-lg px-3 py-2.5 transition hover:bg-cream hover:text-forest">Tentang</a>
                <a href="<?php echo e(route('home')); ?>#experience" class="rounded-lg px-3 py-2.5 transition hover:bg-cream hover:text-forest">Pengalaman</a>
                <a href="<?php echo e(route('home')); ?>#gallery" class="rounded-lg px-3 py-2.5 transition hover:bg-cream hover:text-forest">Galeri</a>
                <a href="<?php echo e(route('home')); ?>#location" class="rounded-lg px-3 py-2.5 transition hover:bg-cream hover:text-forest">Lokasi</a>
            </div>
            <div class="mt-3 grid gap-2 border-t border-gray-100 pt-3">
                <a href="<?php echo e(Route::has('login') ? route('login') : url('admin/login')); ?>" class="rounded-full border border-forest px-4 py-2.5 text-center text-sm font-semibold text-forest transition hover:bg-forest/10">Login</a>
                <a href="<?php echo e(route('orders.check')); ?>" class="rounded-full border border-gray-300 px-4 py-2.5 text-center text-sm font-semibold text-gray-800 transition hover:border-forest hover:text-forest">Cek Pesanan</a>
                <a href="<?php echo e(route('camping.plan')); ?>" class="rounded-full bg-forest px-4 py-2.5 text-center text-sm font-semibold text-white shadow-sm transition hover:bg-sage">Rencanakan Camping</a>
            </div>
        </div>
    </nav>

    <?php if(!$hero || $hero->status_tampil === 'Tampil' || $adminMode): ?>
        <section id="home" class="relative flex min-h-screen items-center">
            <?php if($hero?->gambar): ?>
                <img src="<?php echo e(asset('storage/' . $hero->gambar)); ?>" class="absolute inset-0 h-full w-full object-cover" alt="<?php echo e($hero->judul); ?>">
            <?php else: ?>
                <div class="absolute inset-0 bg-forest"></div>
            <?php endif; ?>
            <div class="hero-overlay absolute inset-0"></div>
            <div class="relative z-10 mx-auto w-full max-w-7xl px-4 py-28 sm:px-6 sm:py-32">
                <div class="max-w-3xl text-white">
                    <p class="mb-5 text-xs uppercase tracking-[.22em] text-gold sm:mb-6 sm:text-sm sm:tracking-[.35em]">Karangasem · Bali, Indonesia</p>
                    <h1 class="section-title mb-6 text-4xl leading-tight sm:mb-7 sm:text-5xl md:text-7xl"><?php echo e($hero?->judul ?? 'Discover the Beauty of Nature'); ?></h1>
                    <p class="mb-8 max-w-2xl text-base leading-relaxed text-white/85 sm:mb-10 sm:text-lg md:text-xl"><?php echo e($hero?->isi_konten ?? 'Temukan pesona alam dan panorama menakjubkan di Lahangan Sweet.'); ?></p>
                    <a href="<?php echo e(route('camping.plan')); ?>" class="inline-block rounded-full bg-gold px-7 py-3.5 font-semibold text-white transition hover:bg-white hover:text-forest sm:px-9 sm:py-4">Rencanakan Camping</a>
                    <?php echo $__env->make('beranda.partials.content-editor', ['content' => $hero, 'label' => 'Hero'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                </div>
            </div>
            <div class="absolute bottom-5 left-1/2 -translate-x-1/2 whitespace-nowrap text-[10px] tracking-[.2em] text-white sm:bottom-8 sm:text-xs sm:tracking-widest">SCROLL TO EXPLORE ↓</div>
        </section>
    <?php endif; ?>

    <?php if(!$about || $about->status_tampil === 'Tampil' || $adminMode): ?>
        <section id="about" class="py-16 sm:py-20 md:py-32">
            <div class="mx-auto grid max-w-7xl items-center gap-12 px-4 sm:px-6 md:grid-cols-2 md:gap-16">
                <div class="relative">
                    <?php if($about?->gambar): ?>
                        <img src="<?php echo e(asset('storage/' . $about->gambar)); ?>" alt="<?php echo e($about->judul); ?>" class="h-[320px] w-full rounded-2xl object-cover shadow-xl sm:h-[400px] md:h-[480px]">
                    <?php else: ?>
                        <div class="h-[320px] w-full rounded-2xl bg-gray-200 sm:h-[400px] md:h-[480px]"></div>
                    <?php endif; ?>
                    <div class="absolute -bottom-4 right-2 rounded-xl bg-white p-4 shadow-lg sm:-bottom-6 sm:right-0 sm:p-6 md:-right-6">
                        <p class="section-title text-2xl text-gold sm:text-3xl">Nature</p>
                        <p class="text-xs uppercase tracking-widest text-gray-500">Experience</p>
                    </div>
                    <?php echo $__env->make('beranda.partials.content-editor', ['content' => $about, 'label' => 'Tentang'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                </div>
                <div class="pt-4 md:pt-0">
                    <p class="mb-5 text-sm uppercase tracking-[.3em] text-gold">About Our Destination</p>
                    <h2 class="section-title mb-6 text-3xl leading-tight text-forest sm:mb-7 sm:text-4xl md:text-5xl"><?php echo e($about?->judul ?? 'Keindahan Alam yang Memukau'); ?></h2>
                    <div class="leading-7 text-gray-600 sm:leading-8"><?php echo nl2br(e($about?->isi_konten ?? '')); ?></div>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <?php if(!$experience || $experience->status_tampil === 'Tampil' || $adminMode): ?>
        <section id="experience" class="bg-forest py-16 text-white sm:py-20 md:py-24">
            <div class="mx-auto max-w-7xl px-4 sm:px-6">
                <div class="mx-auto mb-12 max-w-2xl text-center sm:mb-16">
                    <p class="mb-5 text-sm uppercase tracking-[.3em] text-gold">Unforgettable Moments</p>
                    <h2 class="section-title mb-6 text-3xl sm:text-4xl md:text-5xl"><?php echo e($experience?->judul ?? 'Experience the Extraordinary'); ?></h2>
                </div>
                <div class="grid items-center gap-8 sm:gap-10 md:grid-cols-2">
                    <?php if($experience?->gambar): ?>
                        <img src="<?php echo e(asset('storage/' . $experience->gambar)); ?>" alt="<?php echo e($experience->judul); ?>" class="h-64 w-full rounded-2xl object-cover sm:h-80 md:h-[400px]">
                    <?php endif; ?>
                    <div class="text-sm leading-7 text-white/80 sm:text-base sm:leading-8">
                        <?php if($experienceCardOne && ($experienceCardOne->status_tampil === 'Tampil' || $adminMode)): ?>
                            <h3 class="section-title mb-2 text-2xl"><?php echo e($experienceCardOne->judul); ?></h3>
                            <p class="leading-8"><?php echo e($experienceCardOne->isi_konten); ?></p>
                            <?php echo $__env->make('beranda.partials.content-editor', ['content' => $experienceCardOne, 'label' => 'Pengalaman 1'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                        <?php endif; ?>
                        <?php if($experienceCardTwo && ($experienceCardTwo->status_tampil === 'Tampil' || $adminMode)): ?>
                            <h3 class="section-title mb-2 mt-6 text-2xl"><?php echo e($experienceCardTwo->judul); ?></h3>
                            <p class="leading-8"><?php echo e($experienceCardTwo->isi_konten); ?></p>
                            <?php echo $__env->make('beranda.partials.content-editor', ['content' => $experienceCardTwo, 'label' => 'Pengalaman 2'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                        <?php endif; ?>
                        <?php echo $__env->make('beranda.partials.content-editor', ['content' => $experience, 'label' => 'Judul Pengalaman'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                    </div>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <?php if(!$gallery || $gallery->status_tampil === 'Tampil' || $adminMode): ?>
        <section id="gallery" class="py-16 sm:py-20 md:py-24">
            <div class="mx-auto max-w-7xl px-4 sm:px-6">
                <div class="mb-10 text-center sm:mb-14">
                    <p class="mb-5 text-sm uppercase tracking-[.3em] text-gold">Our Gallery</p>
                    <h2 class="section-title mb-5 text-3xl text-forest sm:text-4xl md:text-5xl"><?php echo e($gallery?->judul ?? 'Moments of Beauty'); ?></h2>
                    <p class="mx-auto max-w-2xl text-sm leading-6 text-gray-500 sm:text-base sm:leading-7"><?php echo e($gallery?->isi_konten ?? 'Abadikan momen terbaik Anda bersama kami.'); ?></p>
                    <?php echo $__env->make('beranda.partials.content-editor', ['content' => $gallery, 'label' => 'Galeri'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                </div>
                <?php if($galleryPhotos->contains(fn ($photo) => $photo->gambar && ($photo->status_tampil === 'Tampil' || $adminMode))): ?>
                    <div class="grid gap-4 sm:grid-cols-2 sm:gap-6 lg:grid-cols-3">
                        <?php $__currentLoopData = $galleryPhotos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $photo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php if($photo->gambar && ($photo->status_tampil === 'Tampil' || $adminMode)): ?>
                                <div>
                                    <img src="<?php echo e(asset('storage/' . $photo->gambar)); ?>" alt="<?php echo e($photo->judul); ?>" class="h-64 w-full rounded-2xl object-cover sm:h-[280px] lg:h-[320px]">
                                    <?php echo $__env->make('beranda.partials.content-editor', ['content' => $photo, 'label' => $photo->judul], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                                </div>
                            <?php endif; ?>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                <?php else: ?>
                    <div class="rounded-2xl bg-white p-12 text-center text-gray-400">Galeri foto akan segera hadir.</div>
                <?php endif; ?>
            </div>
        </section>
    <?php endif; ?>

    <?php if(!$location || $location->status_tampil === 'Tampil' || $adminMode): ?>
        <section id="location" class="bg-white py-16 sm:py-20 md:py-24">
            <div class="mx-auto max-w-7xl px-4 text-center sm:px-6">
                <p class="mb-5 text-sm uppercase tracking-[.3em] text-gold">Find Us</p>
                <h2 class="section-title mb-6 text-3xl text-forest sm:text-4xl md:text-5xl"><?php echo e($location?->judul ?? 'Visit Lahangan Sweet'); ?></h2>
                <p class="mx-auto mb-8 max-w-2xl text-sm leading-7 text-gray-500 sm:mb-10 sm:text-base sm:leading-8"><?php echo e($location?->isi_konten ?? 'Kunjungi destinasi wisata alam Lahangan Sweet dan nikmati panorama indah Bali.'); ?></p>
                <?php if($location?->gambar): ?>
                    <img src="<?php echo e(asset('storage/' . $location->gambar)); ?>" alt="<?php echo e($location->judul); ?>" class="mx-auto mb-8 max-h-96 w-full rounded-2xl object-cover sm:w-auto">
                <?php endif; ?>
                <?php echo $__env->make('beranda.partials.content-editor', ['content' => $location, 'label' => 'Lokasi'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            </div>
        </section>
    <?php endif; ?>

    <?php if(!$footer || $footer->status_tampil === 'Tampil' || $adminMode): ?>
        <footer class="bg-[#102A23] py-10 text-white sm:py-12">
            <div class="mx-auto max-w-7xl px-4 text-center sm:px-6">
                <h2 class="section-title mb-4 text-3xl"><?php echo e($footer?->judul ?? 'Lahangan Sweet.'); ?></h2>
                <p class="mb-8 text-sm text-white/60"><?php echo e($footer?->isi_konten ?? 'Discover Nature, Experience Beauty.'); ?></p>
                <?php echo $__env->make('beranda.partials.content-editor', ['content' => $footer, 'label' => 'Footer'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                <div class="border-t border-white/10 pt-8 text-sm text-white/40">© <?php echo e(date('Y')); ?> Lahangan Sweet. All Rights Reserved.</div>
            </div>
        </footer>
    <?php endif; ?>

    <script>
        (() => {
            const menuButton = document.querySelector('[data-mobile-menu-toggle]');
            const mobileNavigation = document.getElementById('mobile-navigation');
            const menuIcon = menuButton.querySelector('[data-menu-icon]');
            const closeIcon = menuButton.querySelector('[data-close-icon]');

            const setMenuOpen = (isOpen) => {
                mobileNavigation.classList.toggle('hidden', !isOpen);
                menuButton.setAttribute('aria-expanded', String(isOpen));
                menuButton.setAttribute('aria-label', isOpen ? 'Tutup menu' : 'Buka menu');
                menuIcon.classList.toggle('hidden', isOpen);
                closeIcon.classList.toggle('hidden', !isOpen);
            };

            menuButton.addEventListener('click', () => {
                setMenuOpen(menuButton.getAttribute('aria-expanded') !== 'true');
            });
            mobileNavigation.querySelectorAll('a').forEach((link) => {
                link.addEventListener('click', () => setMenuOpen(false));
            });
            document.addEventListener('keydown', (event) => {
                if (event.key === 'Escape') {
                    setMenuOpen(false);
                }
            });
        })();
    </script>

    <?php if($adminMode): ?>
        <script>
            const toggleButton = document.getElementById('toggle-edit-mode');
            toggleButton.addEventListener('click', function () {
                const editing = document.body.classList.toggle('editing-mode');
                toggleButton.textContent = editing ? 'Selesai Mengedit' : 'Edit Beranda';
            });

            document.addEventListener('click', function (event) {
                const openButton = event.target.closest('[data-open-editor]');
                if (openButton) {
                    document.getElementById(openButton.dataset.openEditor).showModal();
                }

                const closeButton = event.target.closest('[data-close-editor]');
                if (closeButton) {
                    closeButton.closest('dialog').close();
                }
            });
        </script>
    <?php endif; ?>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\lahangan-sweet\resources\views/beranda.blade.php ENDPATH**/ ?>