<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'Admin'); ?> | Lahangan Sweet</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-[#F6F5F0] text-gray-800">
    <?php echo $__env->make('admin.partials.sidebar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <div class="min-h-screen md:pl-60">
        <?php echo $__env->make('admin.partials.header', ['pageTitle' => trim($__env->yieldContent('title', 'Admin'))], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

        <main class="mx-auto w-full max-w-[1440px] p-5 md:px-8 md:py-9">
            <?php echo $__env->yieldContent('content'); ?>
        </main>
    </div>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\lahangan-sweet\resources\views/admin/layouts/app.blade.php ENDPATH**/ ?>