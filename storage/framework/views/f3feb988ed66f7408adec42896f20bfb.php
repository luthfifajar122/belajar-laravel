

<?php $__env->startSection('content'); ?>

<h1>Form Mahasiswa</h1>

<form action="/simpan" method="POST">
    <?php echo csrf_field(); ?>

    <p>Nama:</p>
    <input type="text" name="nama">

    <p>Jurusan:</p>
    <input type="text" name="jurusan">

    <br><br>
    <button type="submit">Kirim</button>
</form>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layout.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\firstweb\firstweb\resources\views/form.blade.php ENDPATH**/ ?>