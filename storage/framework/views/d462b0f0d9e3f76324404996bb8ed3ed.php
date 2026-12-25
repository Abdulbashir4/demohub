 <?php $__env->startSection('content'); ?>
<main>
    <section class="wrap hero">
        <div>
            <div class="eyebrow">Digital products · live demos · ready to launch</div>
            <h1>Show your best work. Let clients experience it.</h1>
            <p>A premium showcase and marketplace for your websites, SaaS builds and digital products. Browse, launch a live demo, order a project and leave a verified review.</p>
            <div class="hero-actions">
                <a class="btn primary" href="#projects">Explore projects</a>
                <a class="btn ghost" href="<?php echo e(route('admin.login')); ?>">Admina</a>
            
            </div></div><div class="orb"><div class="mini"><div class="eyebrow">Live showcase</div><h3 style="font:600 28px 'Space Grotesk';margin:12px 0">Built to convert.</h3><p class="muted">Beautiful project cards, live previews, checkout-ready ordering and verified reviews.</p><div class="chips"><span class="tag">Laravel</span><span class="tag">E-commerce</span><span class="tag">SaaS</span></div></div></div></section>
<section class="wrap section" id="projects"><div class="section-head"><div><div class="eyebrow">Collection</div><h2>Featured projects</h2></div><span class="muted"><?php echo e($projects->count()); ?> projects</span></div><div class="grid"><?php $__empty_1 = true; $__currentLoopData = $projects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $project): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><article class="card"><div class="thumb"><?php if($project->preview_image): ?><img src="<?php echo e(asset('storage/'.$project->preview_image)); ?>" alt="<?php echo e($project->title); ?>"><?php endif; ?></div><div class="card-body"><span class="tag"><?php echo e($project->category ?: 'Website'); ?></span><h3><?php echo e($project->title); ?></h3><p class="muted"><?php echo e($project->short_description); ?></p><div class="row"><span class="price">৳<?php echo e(number_format($project->price,2)); ?></span><a class="btn ghost" href="<?php echo e(route('projects.show',$project)); ?>">View</a></div></div></article><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><div class="card"><div class="card-body"><h3>Your showcase is ready.</h3><p class="muted">Sign in to the admin panel and upload your first project.</p></div></div><?php endif; ?></div></section></main>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH E:\Laravel Project\DemoHub\resources\views/home/index.blade.php ENDPATH**/ ?>