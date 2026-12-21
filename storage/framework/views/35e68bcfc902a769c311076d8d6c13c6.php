<div id="admin-sidebar-overlay" class="fixed inset-0 z-40 hidden bg-black/50 md:hidden"></div>
<aside id="admin-sidebar" class="fixed inset-y-0 left-0 z-50 flex w-60 -translate-x-full flex-col bg-[#1B382B] text-white transition-transform duration-200 md:translate-x-0">
    <div class="px-5 pb-6 pt-7">
        <a href="<?php echo e(route('admin.dashboard')); ?>" class="flex min-h-16 items-center justify-center rounded-2xl bg-white px-3 py-2 shadow-sm">
            <img src="<?php echo e(asset('images/logo1.png')); ?>" alt="Logo Lahangan Sweet" class="h-12 w-full object-contain">
        </a>
        <p class="mt-6 px-2 text-[11px] font-bold uppercase tracking-[.18em] text-green-200/70">Panel Pengelola</p>
    </div>

    <nav class="flex-1 space-y-1 overflow-y-auto px-3 pb-5" aria-label="Navigasi utama">
        <?php
            $navigation = [
                ['label' => 'Dashboard', 'route' => 'admin.dashboard', 'active' => 'admin.dashboard', 'icon' => 'dashboard'],
                ['label' => 'Reservasi', 'route' => 'admin.reservasi.index', 'active' => 'admin.reservasi.*', 'icon' => 'calendar', 'notification' => true],
                ['label' => 'Data Camping', 'route' => 'admin.camping.index', 'active' => 'admin.camping.*', 'icon' => 'tent'],
                ['label' => 'Data Pengunjung', 'route' => 'admin.pengunjung.index', 'active' => 'admin.pengunjung.*', 'icon' => 'users'],
                ['label' => 'Laporan', 'route' => 'admin.laporan.index', 'active' => 'admin.laporan.*', 'icon' => 'chart'],
            ];
        ?>

        <?php $__currentLoopData = $navigation; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <a href="<?php echo e(route($item['route'])); ?>"
               title="<?php echo e($item['label']); ?>"
               class="<?php echo \Illuminate\Support\Arr::toCssClasses([
                   'flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-medium transition',
                   'bg-[#31553F] text-white shadow-sm' => request()->routeIs($item['active']),
                   'text-green-100/85 hover:bg-white/10 hover:text-white' => ! request()->routeIs($item['active']),
               ]); ?>">
                <svg viewBox="0 0 24 24" class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <?php switch($item['icon']):
                        case ('dashboard'): ?>
                            <rect x="3" y="3" width="8" height="8" rx="2"/><rect x="13" y="3" width="8" height="5" rx="2"/><rect x="13" y="10" width="8" height="11" rx="2"/><rect x="3" y="13" width="8" height="8" rx="2"/>
                            <?php break; ?>
                        <?php case ('calendar'): ?>
                            <rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 10h18"/>
                            <?php break; ?>
                        <?php case ('wallet'): ?>
                            <rect x="3" y="5" width="18" height="15" rx="2"/><path d="M3 9h18m-5 5h2"/>
                            <?php break; ?>
                        <?php case ('tent'): ?>
                            <path d="m3 20 9-16 9 16H3Z"/><path d="m12 4 2.5 16M12 15l-3 5"/>
                            <?php break; ?>
                        <?php case ('users'): ?>
                            <path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="10" cy="7" r="4"/><path d="M20 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/>
                            <?php break; ?>
                        <?php case ('chart'): ?>
                            <path d="M4 20V10m5 10V4m5 16v-7m5 7V7"/><path d="M2 20h20"/>
                            <?php break; ?>
                    <?php endswitch; ?>
                </svg>
                <span><?php echo e($item['label']); ?></span>
                <?php if(($item['notification'] ?? false) && $reservationNotificationCount > 0): ?>
                    <span aria-label="<?php echo e($reservationNotificationCount); ?> reservasi perlu ditindaklanjuti" class="ml-auto inline-flex h-6 min-w-6 items-center justify-center rounded-full bg-[#D9BD82] px-2 text-xs font-bold text-[#1B382B]">
                        <?php echo e($reservationNotificationCount > 99 ? '99+' : $reservationNotificationCount); ?>

                    </span>
                <?php endif; ?>
            </a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

        <div class="my-4 border-t border-white/10"></div>
        <a href="<?php echo e(route('admin.beranda.preview')); ?>" title="Beranda"
           class="<?php echo \Illuminate\Support\Arr::toCssClasses([
               'flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-medium transition',
               'bg-[#31553F] text-white shadow-sm' => request()->routeIs('admin.beranda.*'),
               'text-green-100/85 hover:bg-white/10 hover:text-white' => ! request()->routeIs('admin.beranda.*'),
           ]); ?>">
            <svg viewBox="0 0 24 24" class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1h-6v-7h-4v7H4a1 1 0 0 1-1-1V10Z"/></svg>
            <span>Beranda</span>
        </a>
    </nav>

    <form action="<?php echo e(route('admin.logout')); ?>" method="POST" class="border-t border-white/10 p-4">
        <?php echo csrf_field(); ?>
        <button type="submit" title="Keluar" class="flex w-full items-center gap-3 rounded-xl px-3 py-3 text-left text-sm font-semibold text-green-100/85 transition hover:bg-red-900/40 hover:text-white">
            <svg viewBox="0 0 24 24" class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 17l5-5-5-5m5 5H3"/><path d="M12 3h7a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-7"/></svg>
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
<?php /**PATH C:\xampp\htdocs\lahangan-sweet\resources\views/admin/partials/sidebar.blade.php ENDPATH**/ ?>