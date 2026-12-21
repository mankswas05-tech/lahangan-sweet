<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Lahangan Sweet</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center bg-[#132c23] px-4 py-8">

    <div class="w-full max-w-md flex flex-col items-center">
        <!-- Wadah Logo -->
        <div class="bg-white px-6 py-3 rounded-2xl shadow-md mb-6 flex items-center justify-center">
            <img
                src="<?php echo e(asset('images/logo1.png')); ?>"
                alt="Logo Lahangan Sweet"
                class="h-14 w-auto object-contain"
            >
        </div>

        <!-- Login Card -->
        <div class="w-full bg-[#fbf9f4] rounded-[28px] shadow-2xl px-8 pt-7 pb-8 border border-[#eae5d8]">
            <div class="text-center mb-5">
                <span class="text-[10px] tracking-[0.25em] font-bold text-[#b49268] uppercase block mb-1">
                    PANEL PENGELOLA
                </span>
                <h1 class="text-2xl font-extrabold text-[#1a382d] tracking-tight">
                    Login Admin
                </h1>
            </div>

            <?php if($errors->any()): ?>
                <div class="bg-[#fdf0ee] border border-[#e5a096] text-[#b33a2b] px-4 py-3 rounded-xl mb-4 text-xs leading-relaxed">
                    <?php echo e($errors->first()); ?>

                </div>
            <?php endif; ?>

            <form action="<?php echo e(route('admin.login.process')); ?>" method="POST" class="space-y-4">
                <?php echo csrf_field(); ?>

                <div>
                    <label class="block text-xs font-bold text-[#1a382d] mb-1.5 ml-0.5">Email</label>
                    <input
                        type="email"
                        name="email"
                        value="<?php echo e(old('email')); ?>"
                        required
                        autofocus
                        class="w-full bg-white border <?php echo e($errors->any() ? 'border-[#d97365]' : 'border-[#dcd6c7]'); ?> rounded-xl px-4 py-3.5 text-sm text-[#1a382d] placeholder-[#b8b2a5] focus:outline-none focus:ring-2 focus:ring-[#1a382d] focus:border-[#1a382d] transition-all shadow-sm"
                        placeholder="Masukkan email admin"
                    >
                </div>

                <div>
                    <label class="block text-xs font-bold text-[#1a382d] mb-1.5 ml-0.5">Password</label>
                    <div class="relative">
                        <input
                            id="admin-password"
                            type="password"
                            name="password"
                            required
                            autocomplete="current-password"
                            class="w-full bg-white border <?php echo e($errors->any() ? 'border-[#d97365]' : 'border-[#dcd6c7]'); ?> rounded-xl px-4 py-3.5 pr-12 text-sm text-[#1a382d] placeholder-[#b8b2a5] focus:outline-none focus:ring-2 focus:ring-[#1a382d] focus:border-[#1a382d] transition-all shadow-sm"
                            placeholder="Masukkan password"
                        >
                        <button
                            type="button"
                            data-password-toggle
                            aria-label="Tampilkan password"
                            aria-pressed="false"
                            class="absolute inset-y-0 right-0 flex items-center px-4 text-[#617166] transition hover:text-[#1a382d] focus:outline-none focus:ring-2 focus:ring-inset focus:ring-[#1a382d]"
                        >
                            <svg data-eye-icon viewBox="0 0 24 24" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M2.5 12s3.4-6 9.5-6 9.5 6 9.5 6-3.4 6-9.5 6-9.5-6-9.5-6Z"/>
                                <circle cx="12" cy="12" r="2.5"/>
                            </svg>
                            <svg data-eye-off-icon viewBox="0 0 24 24" class="hidden h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="m3 3 18 18M10.6 6.2A10.7 10.7 0 0 1 12 6c6.1 0 9.5 6 9.5 6a16.6 16.6 0 0 1-3.1 3.5M6.2 6.2C3.9 7.7 2.5 12 2.5 12s3.4 6 9.5 6a10 10 0 0 0 3-.5"/>
                                <path d="M9.9 9.9a3 3 0 0 0 4.2 4.2"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <label for="admin-agreement" class="flex cursor-pointer items-start gap-2.5 pt-1 text-xs leading-relaxed text-[#526258]">
                    <input
                        id="admin-agreement"
                        type="checkbox"
                        name="agreement"
                        value="1"
                        required
                        <?php if(old('agreement')): echo 'checked'; endif; ?>
                        class="mt-0.5 h-4 w-4 shrink-0 rounded border-[#c7c1b4] text-[#183a2d] focus:ring-[#183a2d]"
                    >
                    <span>Saya setuju menggunakan panel admin hanya untuk keperluan pengelolaan Lahangan Sweet.</span>
                </label>

                <div class="pt-2">
                    <button
                        type="submit"
                        class="w-full bg-[#183a2d] hover:bg-[#122b22] text-white font-bold py-3.5 rounded-2xl transition duration-200 text-sm shadow-md tracking-wide"
                    >
                        Masuk
                    </button>
                </div>
            </form>
        </div>

        <!-- Tombol Kembali -->
        <div class="text-center mt-6">
            <a href="<?php echo e(route('home')); ?>" class="text-xs font-semibold text-[#b49268] hover:text-[#d3b48c] hover:underline tracking-wide transition">
                Kembali ke Beranda
            </a>
        </div>
    </div>

    <script>
        (() => {
            const passwordInput = document.getElementById('admin-password');
            const toggleButton = document.querySelector('[data-password-toggle]');
            const eyeIcon = toggleButton.querySelector('[data-eye-icon]');
            const eyeOffIcon = toggleButton.querySelector('[data-eye-off-icon]');

            toggleButton.addEventListener('click', () => {
                const isVisible = passwordInput.type === 'text';
                passwordInput.type = isVisible ? 'password' : 'text';
                toggleButton.setAttribute('aria-pressed', String(!isVisible));
                toggleButton.setAttribute('aria-label', isVisible ? 'Tampilkan password' : 'Sembunyikan password');
                eyeIcon.classList.toggle('hidden', !isVisible);
                eyeOffIcon.classList.toggle('hidden', isVisible);
            });
        })();
    </script>
</body>
</html><?php /**PATH C:\xampp\htdocs\lahangan-sweet\resources\views/admin/login.blade.php ENDPATH**/ ?>