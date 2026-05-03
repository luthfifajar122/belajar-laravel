

<?php $__env->startSection('content'); ?>

<h1>Edit Mahasiswa</h1>

<form action="/update/<?php echo e($mahasiswa->id); ?>" method="POST">
    <?php echo csrf_field(); ?>
    <?php echo method_field('PUT'); ?>

    <p>Nama:</p>
    <input type="text" name="nama" value="<?php echo e($mahasiswa->nama); ?>">

    <p>Jurusan:</p>
    <input type="text" name="jurusan" value="<?php echo e($mahasiswa->jurusan); ?>">

    <br><br>
    <button type="submit">Update</button>
</form>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layout.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\firstweb\firstweb\resources\views/edit.blade.php ENDPATH**/ ?>