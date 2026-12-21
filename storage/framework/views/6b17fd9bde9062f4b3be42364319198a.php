<div id="admin-sidebar-overlay" class="fixed inset-0 z-40 hidden bg-black/50 md:hidden"></div>
<aside id="admin-sidebar" class="fixed inset-y-0 left-0 z-50 flex w-64 -translate-x-full flex-col bg-green-950 text-white transition-transform duration-200 md:translate-x-0">
    <div class="border-b border-white/10 px-6 py-6">
        <a href="<?php echo e(route('admin.dashboard')); ?>" class="text-lg font-bold tracking-wide">LAHANGAN SWEET</a>
        <p class="mt-1 text-sm text-green-300">Admin Panel</p>
    </div>

    <nav class="flex-1 space-y-1 overflow-y-auto px-3 py-5">
        <?php
            $navigation = [
                ['label' => 'Dashboard', 'route' => 'admin.dashboard', 'active' => 'admin.dashboard'],
                ['label' => 'Reservasi', 'route' => 'admin.reservasi.index', 'active' => 'admin.reservasi.*'],
                ['label' => 'Verifikasi Pembayaran', 'route' => 'admin.pembayaran.index', 'active' => 'admin.pembayaran.*'],
                ['label' => 'Data Camping', 'route' => 'admin.camping.index', 'active' => 'admin.camping.*'],
                ['label' => 'Data Pengunjung', 'route' => 'admin.pengunjung.index', 'active' => 'admin.pengunjung.*'],
                ['label' => 'Laporan', 'route' => 'admin.laporan.index', 'active' => 'admin.laporan.*'],
                ['label' => 'Beranda - Mode Edit', 'route' => 'admin.beranda.preview', 'active' => 'admin.beranda.*'],
            ];
        ?>

        <?php $__currentLoopData = $navigation; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <a href="<?php echo e(route($item['route'])); ?>"
               class="<?php echo \Illuminate\Support\Arr::toCssClasses([
                   'block rounded-lg px-4 py-3 text-sm font-medium transition',
                   'bg-green-800 text-white' => request()->routeIs($item['active']),
                   'text-green-100 hover:bg-green-900' => ! request()->routeIs($item['active']),
               ]); ?>">
                <?php echo e($item['label']); ?>

            </a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

        <a href="<?php echo e(route('homepage.lihat-website')); ?>" target="_blank" rel="noopener"
           class="block rounded-lg px-4 py-3 text-sm font-medium text-green-100 transition hover:bg-green-900">
            Lihat Website <span aria-hidden="true">↗</span>
        </a>
    </nav>

    <form action="<?php echo e(route('admin.logout')); ?>" method="POST" class="border-t border-white/10 p-4">
        <?php echo csrf_field(); ?>
        <button type="submit" class="w-full rounded-lg bg-red-700 px-4 py-3 text-left text-sm font-semibold hover:bg-red-800">
            Keluar
        </button>
    </form>
</aside>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const sidebar = document.getElementById('admin-sidebar');
        const overlay = document.getElementById('admin-sidebar-overlay');
        const closeSidebar = () => {
            sidebar.classList.add('-translate-x-full');
            overlay.classList.add('hidden');
        };

        document.querySelectorAll('[data-admin-sidebar-toggle]').forEach((button) => {
            button.addEventListener('click', () => {
                sidebar.classList.toggle('-translate-x-full');
                overlay.classList.toggle('hidden');
            });
        });

        overlay.addEventListener('click', closeSidebar);
        sidebar.querySelectorAll('a').forEach((link) => link.addEventListener('click', closeSidebar));
    });
</script>
<?php /**PATH C:\xampp\htdocs\lahangan-sweet\resources\views\admin\partials\sidebar.blade.php ENDPATH**/ ?>