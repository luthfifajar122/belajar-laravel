

<?php $__env->startSection('content'); ?>

<h1 class="mb-4">Dashboard</h1>

<div class="card p-4">

    <h3>Selamat Datang</h3>

    <p>
        Ini adalah dashboard aplikasi mahasiswa.
    </p>

    <a href="/mahasiswa" class="btn btn-primary">
        Kelola Mahasiswa
    </a>

</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layout.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\firstweb\firstweb\resources\views/dashboard.blade.php ENDPATH**/ ?>