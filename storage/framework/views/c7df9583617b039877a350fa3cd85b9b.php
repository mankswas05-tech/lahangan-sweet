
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
        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'DM Sans', sans-serif;
        }

        .hero-overlay {
            background: linear-gradient(
                90deg,
                rgba(12, 30, 23, .72),
                rgba(12, 30, 23, .20)
            );
        }

        .section-title {
            font-family: 'Playfair Display', serif;
        }
    </style>
</head>

<body class="bg-cream text-gray-800">

<?php
    $hero = $sections->get('hero');
    $about = $sections->get('about');
    $experience = $sections->get('experience');
    $gallery = $sections->get('gallery');
    $location = $sections->get('location');
?>


<nav class="fixed top-0 left-0 right-0 z-50 bg-white/95 backdrop-blur shadow-sm">
    <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">

        <a href="<?php echo e(route('home')); ?>" class="text-2xl font-serif font-bold text-forest">
            Lahangan Sweet<span class="text-gold">.</span>
        </a>

        <div class="hidden md:flex items-center gap-8 text-sm font-semibold">
            <a href="#home" class="hover:text-gold">Beranda</a>
            <a href="#about" class="hover:text-gold">Tentang</a>
            <a href="#experience" class="hover:text-gold">Pengalaman</a>
            <a href="#gallery" class="hover:text-gold">Galeri</a>
            <a href="#location" class="hover:text-gold">Lokasi</a>
        </div>


    </div>
</nav>


<section id="home" class="relative min-h-screen flex items-center">

    <?php if($hero?->image_path): ?>
        <img
            src="<?php echo e(asset('storage/' . $hero->image_path)); ?>"
            class="absolute inset-0 w-full h-full object-cover"
            alt="<?php echo e($hero->title ?? 'Lahangan Sweet'); ?>"
        >
    <?php else: ?>
        <div class="absolute inset-0 bg-forest"></div>
    <?php endif; ?>

    <div class="absolute inset-0 hero-overlay"></div>

    <div class="relative z-10 max-w-7xl mx-auto px-6 py-32 w-full">

        <div class="max-w-3xl text-white">

            <?php if($hero?->eyebrow): ?>
                <p class="uppercase tracking-[.35em] text-gold text-sm mb-6">
                    <?php echo e($hero->eyebrow); ?>

                </p>
            <?php endif; ?>

            <h1 class="section-title text-5xl md:text-7xl leading-tight mb-7">
                <?php echo e($hero->title ?? 'Discover the Beauty of Nature'); ?>

            </h1>

            <p class="text-lg md:text-xl text-white/85 leading-relaxed max-w-2xl mb-10">
                <?php echo e($hero->subtitle ?? 'Temukan pesona alam dan panorama menakjubkan di Lahangan Sweet.'); ?>

            </p>

            <?php if($hero?->button_label): ?>
                <a href="<?php echo e($hero->button_url ?? '#about'); ?>"
                   class="inline-block bg-gold text-white px-9 py-4 rounded-full font-semibold hover:bg-white hover:text-forest transition">
                    <?php echo e($hero->button_label); ?>

                </a>
            <?php endif; ?>

        </div>
    </div>

    <div class="absolute bottom-10 left-1/2 -translate-x-1/2 text-white text-sm tracking-widest">
        SCROLL TO EXPLORE ↓
    </div>

</section>


<section id="about" class="py-24 md:py-32">
    <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-2 gap-16 items-center">

        <div class="relative">
            <?php if($about?->image_path): ?>
                <img
                    src="<?php echo e(asset('storage/' . $about->image_path)); ?>"
                    alt="<?php echo e($about->title ?? 'Tentang Lahangan Sweet'); ?>"
                    class="w-full h-[480px] object-cover rounded-2xl shadow-xl"
                >
            <?php else: ?>
                <div class="w-full h-[480px] bg-gray-200 rounded-2xl"></div>
            <?php endif; ?>

            <div class="absolute -bottom-6 -right-4 md:-right-6 bg-white p-6 shadow-lg rounded-xl">
                <p class="text-gold text-3xl font-serif">Nature</p>
                <p class="text-xs tracking-widest text-gray-500 uppercase">Experience</p>
            </div>
        </div>

        <div>
            <p class="text-gold uppercase tracking-[.3em] text-sm mb-5">
                <?php echo e($about->eyebrow ?? 'About Our Destination'); ?>

            </p>

            <h2 class="section-title text-4xl md:text-5xl text-forest leading-tight mb-7">
                <?php echo e($about->title ?? 'Keindahan Alam yang Memukau'); ?>

            </h2>

            <h3 class="text-xl text-gray-600 mb-5">
                <?php echo e($about->subtitle ?? ''); ?>

            </h3>

            <div class="text-gray-600 leading-8">
                <?php echo nl2br(e($about->body ?? '')); ?>

            </div>

            <?php if($about?->button_label): ?>
                <a href="<?php echo e($about->button_url ?? '#experience'); ?>"
                   class="inline-block mt-8 border border-forest text-forest px-8 py-3 rounded-full hover:bg-forest hover:text-white transition">
                    <?php echo e($about->button_label); ?>

                </a>
            <?php endif; ?>
        </div>

    </div>
</section>


<section id="experience" class="py-24 bg-forest text-white">
    <div class="max-w-7xl mx-auto px-6">

        <div class="text-center max-w-2xl mx-auto mb-16">

            <p class="text-gold uppercase tracking-[.3em] text-sm mb-5">
                <?php echo e($experience->eyebrow ?? 'Unforgettable Moments'); ?>

            </p>

            <h2 class="section-title text-4xl md:text-5xl mb-6">
                <?php echo e($experience->title ?? 'Experience the Extraordinary'); ?>

            </h2>

            <p class="text-white/70 leading-7">
                <?php echo e($experience->subtitle ?? 'Nikmati pengalaman alam yang tidak terlupakan.'); ?>

            </p>

        </div>

        <div class="grid md:grid-cols-2 gap-10 items-center">

            <?php if($experience?->image_path): ?>
                <img
                    src="<?php echo e(asset('storage/' . $experience->image_path)); ?>"
                    alt="<?php echo e($experience->title); ?>"
                    class="w-full h-[400px] object-cover rounded-2xl"
                >
            <?php endif; ?>

            <div>
                <div class="text-white/80 leading-8">
                    <?php echo nl2br(e($experience->body ?? '')); ?>

                </div>

                <?php if($experience?->button_label): ?>
                    <a href="<?php echo e($experience->button_url ?? '#location'); ?>"
                       class="inline-block mt-8 bg-gold text-white px-8 py-3 rounded-full hover:bg-white hover:text-forest transition">
                        <?php echo e($experience->button_label); ?>

                    </a>
                <?php endif; ?>
            </div>

        </div>

    </div>
</section>


<section id="gallery" class="py-24">
    <div class="max-w-7xl mx-auto px-6">

        <div class="text-center mb-14">

            <p class="text-gold uppercase tracking-[.3em] text-sm mb-5">
                <?php echo e($gallery->eyebrow ?? 'Our Gallery'); ?>

            </p>

            <h2 class="section-title text-4xl md:text-5xl text-forest mb-5">
                <?php echo e($gallery->title ?? 'Moments of Beauty'); ?>

            </h2>

            <p class="text-gray-500">
                <?php echo e($gallery->subtitle ?? 'Abadikan momen terbaik Anda bersama kami.'); ?>

            </p>

        </div>

        <?php if($gallery?->image_path): ?>
            <div class="grid md:grid-cols-2 gap-6">
                <img
                    src="<?php echo e(asset('storage/' . $gallery->image_path)); ?>"
                    alt="<?php echo e($gallery->title); ?>"
                    class="w-full h-[420px] object-cover rounded-2xl md:col-span-2"
                >
            </div>
        <?php else: ?>
            <div class="bg-white rounded-2xl p-12 text-center text-gray-400">
                Galeri foto akan segera hadir.
            </div>
        <?php endif; ?>

        <?php if($gallery?->body): ?>
            <p class="text-center text-gray-500 mt-8">
                <?php echo e($gallery->body); ?>

            </p>
        <?php endif; ?>

    </div>
</section>


<section id="location" class="py-24 bg-white">
    <div class="max-w-7xl mx-auto px-6 text-center">

        <p class="text-gold uppercase tracking-[.3em] text-sm mb-5">
            <?php echo e($location->eyebrow ?? 'Find Us'); ?>

        </p>

        <h2 class="section-title text-4xl md:text-5xl text-forest mb-6">
            <?php echo e($location->title ?? 'Visit Lahangan Sweet'); ?>

        </h2>

        <p class="text-gray-500 max-w-2xl mx-auto leading-8 mb-10">
            <?php echo e($location->subtitle ?? 'Kunjungi destinasi wisata alam Lahangan Sweet dan nikmati panorama indah Bali.'); ?>

        </p>

        <?php if($location?->body): ?>
            <p class="text-gray-600 mb-8">
                <?php echo e($location->body); ?>

            </p>
        <?php endif; ?>

        <?php if($location?->button_label): ?>
            <a href="<?php echo e($location->button_url ?? '#'); ?>"
               target="_blank"
               class="inline-block bg-forest text-white px-9 py-4 rounded-full hover:bg-gold transition">
                <?php echo e($location->button_label); ?>

            </a>
        <?php endif; ?>

    </div>
</section>


<footer class="bg-[#102A23] text-white py-12">
    <div class="max-w-7xl mx-auto px-6 text-center">

        <h2 class="section-title text-3xl mb-4">
            Lahangan Sweet<span class="text-gold">.</span>
        </h2>

        <p class="text-white/60 text-sm mb-8">
            Discover Nature, Experience Beauty.
        </p>

        <div class="border-t border-white/10 pt-8 text-white/40 text-sm">
            © <?php echo e(date('Y')); ?> Lahangan Sweet. All Rights Reserved.
        </div>

    </div>
</footer>

</body>
</html>
<?php /**PATH C:\xampp\htdocs\lahangan-sweet\resources\views\homepage\lihat-website.blade.php ENDPATH**/ ?>