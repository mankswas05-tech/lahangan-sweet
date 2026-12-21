<?php $__env->startSection('content'); ?>
<?php $__currentLoopData = $sections; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $section): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <?php if(!$section->is_active) continue; ?>

    <?php switch($section->section_key):
        case ('hero'): ?>
            <section id="beranda" class="hero" <?php if($section->image_url): ?> style="background-image:linear-gradient(90deg,rgba(10,28,20,.82),rgba(10,28,20,.18)),url('<?php echo e($section->image_url); ?>')" <?php endif; ?>>
                <div class="hero-content">
                    <?php if($section->eyebrow): ?><div class="eyebrow"><?php echo e($section->eyebrow); ?></div><?php endif; ?>
                    <h1><?php echo e($section->title); ?></h1>
                    <?php if($section->body): ?><p><?php echo e($section->body); ?></p><?php endif; ?>
                    <?php if($section->button_label): ?><a class="btn" href="<?php echo e($section->button_url ?: '#'); ?>"><?php echo e($section->button_label); ?> ↗</a><?php endif; ?>
                </div>
            </section>
            <?php break; ?>

        <?php case ('about'): ?>
            <section id="tentang" class="intro">
                <?php if($section->image_url): ?><img src="<?php echo e($section->image_url); ?>" alt="<?php echo e($section->title); ?>" class="intro-image"><?php endif; ?>
                <div>
                    <?php if($section->eyebrow): ?><div class="section-kicker"><?php echo e($section->eyebrow); ?></div><?php endif; ?>
                    <h2><?php echo e($section->title); ?></h2>
                    <p><?php echo e($section->body); ?></p>
                </div>
            </section>
            <?php break; ?>

        <?php case ('experiences'): ?>
            <section id="pengalaman" class="experiences">
                <header class="section-head">
                    <?php if($section->eyebrow): ?><div class="section-kicker"><?php echo e($section->eyebrow); ?></div><?php endif; ?>
                    <h2><?php echo e($section->title); ?></h2>
                    <p><?php echo e($section->body); ?></p>
                </header>
                <div class="cards">
                    <?php $__currentLoopData = data_get($section->extra, 'cards', []); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $card): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <article class="experience">
                            <h3><?php echo e($card['title'] ?? ''); ?></h3>
                            <p><?php echo e($card['body'] ?? ''); ?></p>
                        </article>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </section>
            <?php break; ?>

        <?php case ('quote'): ?>
            <section class="quote">
                <blockquote><?php echo e($section->title); ?></blockquote>
                <span><?php echo e($section->subtitle); ?></span>
            </section>
            <?php break; ?>

        <?php case ('booking'): ?>
            <section id="reservasi" class="booking">
                <div>
                    <?php if($section->eyebrow): ?><div class="section-kicker"><?php echo e($section->eyebrow); ?></div><?php endif; ?>
                    <h2><?php echo e($section->title); ?></h2>
                    <p><?php echo e($section->body); ?></p>
                </div>
                <?php if($section->button_label): ?><a class="btn" href="<?php echo e($section->button_url ?: route('reservasi.index')); ?>"><?php echo e($section->button_label); ?> ↗</a><?php endif; ?>
            </section>
            <?php break; ?>

        <?php case ('footer'): ?>
            <footer>
                <strong><?php echo e($section->title); ?></strong>
                <p><?php echo e($section->body); ?></p>
                <small><?php echo e($section->subtitle); ?></small>
            </footer>
            <?php break; ?>
    <?php endswitch; ?>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.public', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\lahangan-sweet\resources\views\homepage\dynamic.blade.php ENDPATH**/ ?>