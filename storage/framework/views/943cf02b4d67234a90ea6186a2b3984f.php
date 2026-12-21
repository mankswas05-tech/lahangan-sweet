
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Lahangan Sweet</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen flex items-center justify-center bg-stone-100 px-4">

    <div class="w-full max-w-md bg-white rounded-2xl shadow-xl p-8">
        <div class="text-center mb-8">
            <h1 class="text-2xl font-bold text-green-900">
                LAHANGAN SWEET
            </h1>
            <p class="text-gray-500 mt-2">Administrator Login</p>
        </div>

        <?php if($errors->any()): ?>
            <div class="bg-red-100 text-red-700 p-3 rounded-lg mb-4 text-sm">
                <?php echo e($errors->first()); ?>

            </div>
        <?php endif; ?>

        <form action="<?php echo e(route('admin.login.process')); ?>" method="POST">
            <?php echo csrf_field(); ?>

            <div class="mb-5">
                <label class="block text-sm font-medium mb-2">Email</label>
                <input
                    type="email"
                    name="email"
                    value="<?php echo e(old('email')); ?>"
                    required
                    autofocus
                    class="w-full border rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-green-700"
                    placeholder="Masukkan email admin"
                >
            </div>

            <div class="mb-6">
                <label class="block text-sm font-medium mb-2">Password</label>
                <input
                    type="password"
                    name="password"
                    required
                    class="w-full border rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-green-700"
                    placeholder="Masukkan password"
                >
            </div>

            <button
                type="submit"
                class="w-full bg-green-900 hover:bg-green-800 text-white font-semibold py-3 rounded-lg transition"
            >
                Masuk
            </button>
        </form>

        <div class="text-center mt-6">
            <a href="<?php echo e(route('home')); ?>" class="text-sm text-green-800 hover:underline">
                Kembali ke Beranda
            </a>
        </div>
    </div>

</body>
</html>
<?php /**PATH C:\xampp\htdocs\lahangan-sweet\resources\views\admin\login.blade.php ENDPATH**/ ?>